<?php
require_once __DIR__ . '/session_helper.php';
require_once __DIR__ . '/db.php';

requireLogin();

$uid = $_SESSION['uid'];
$hid = isset($_POST['hid']) ? intval($_POST['hid']) : (isset($_GET['hid']) ? intval($_GET['hid']) : 0);
$status = isset($_POST['status']) ? trim($_POST['status']) : (isset($_GET['status']) ? trim($_GET['status']) : "Done");
$token = $_POST['csrf_token'] ?? ($_GET['csrf_token'] ?? '');

if (!in_array($status, ['Done', 'Missed'], true)) {
    $status = 'Done';
}

if ($hid > 0) {
    if (!verifyCsrfToken($token)) {
        setFlash('danger', 'Invalid security token.');
        header("Location: habits.php");
        exit();
    }

    // Verify habit belongs to user
    $check = $conn->prepare("SELECT habit_name FROM habits WHERE hid = ? AND uid = ?");
    $check->bind_param("ii", $hid, $uid);
    $check->execute();
    $habitRes = $check->get_result();
    $habit = $habitRes->fetch_assoc();
    $check->close();

    if ($habit) {
        $today = date("Y-m-d");

        // Safely upsert into progress table
        $sql = "INSERT INTO progress (uid, hid, progress_date, progress_status)
                VALUES (?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE progress_status = VALUES(progress_status)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iiss", $uid, $hid, $today, $status);
        $stmt->execute();
        $stmt->close();

        // Also update habit table status
        $updateHabit = $conn->prepare("UPDATE habits SET habit_status = ? WHERE hid = ? AND uid = ?");
        $updateHabit->bind_param("sii", $status, $hid, $uid);
        $updateHabit->execute();
        $updateHabit->close();

        $statusLabel = ($status === 'Done') ? 'marked as Done! Keep it up!' : 'marked as Missed.';
        setFlash('success', 'Habit "' . htmlspecialchars($habit['habit_name']) . '" ' . $statusLabel);
    } else {
        setFlash('danger', 'Habit not found.');
    }
}

$conn->close();

$redirectTo = (isset($_SERVER['HTTP_REFERER']) && strpos($_SERVER['HTTP_REFERER'], 'progress.php') !== false)
    ? 'progress.php'
    : 'habits.php';

header("Location: " . $redirectTo);
exit();
?>
