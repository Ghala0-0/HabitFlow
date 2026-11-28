<?php
require_once __DIR__ . '/session_helper.php';
require_once __DIR__ . '/db.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!verifyCsrfToken($token)) {
        setFlash('danger', 'Invalid security token.');
        header("Location: habits.php");
        exit();
    }

    $uid = $_SESSION['uid'];
    $hid = isset($_POST['hid']) ? intval($_POST['hid']) : 0;

    if ($hid > 0) {
        $sql = "DELETE FROM habits WHERE hid = ? AND uid = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $hid, $uid);
        if ($stmt->execute()) {
            setFlash('success', 'Habit was deleted successfully.');
        } else {
            setFlash('danger', 'Failed to delete habit.');
        }
        $stmt->close();
    }
}
$conn->close();

header("Location: habits.php");
exit();
?>
