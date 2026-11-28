<?php
$currentPage = 'habits';
$pageTitle = 'Edit Routine';
require_once __DIR__ . '/session_helper.php';
require_once __DIR__ . '/db.php';

requireLogin();

$uid = $_SESSION['uid'];
$hid = isset($_GET['hid']) ? intval($_GET['hid']) : (isset($_POST['hid']) ? intval($_POST['hid']) : 0);

if ($hid <= 0) {
    setFlash('danger', 'Invalid habit selected.');
    header("Location: habits.php");
    exit();
}

$error = "";

// Handle Update POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $token = $_POST['csrf_token'] ?? '';
    if (!verifyCsrfToken($token)) {
        $error = "Invalid session token. Please try again.";
    } else {
        $name      = trim($_POST['habit_name'] ?? '');
        $goal      = trim($_POST['habit_goal'] ?? '');
        $category  = trim($_POST['habit_category'] ?? '');
        $status    = trim($_POST['habit_status'] ?? 'active');
        $frequency = trim($_POST['habit_frequency'] ?? 'Daily');
        $notes     = trim($_POST['habit_notes'] ?? '');

        if (empty($name) || empty($goal) || empty($category)) {
            $error = "Name, Goal, and Category are required.";
        } else {
            $sql_update = "UPDATE habits 
                           SET habit_name = ?, habit_goal = ?, habit_category = ?, habit_status = ?, habit_frequency = ?, habit_notes = ? 
                           WHERE hid = ? AND uid = ?";
            $stmt_update = $conn->prepare($sql_update);
            $stmt_update->bind_param("ssssssii", $name, $goal, $category, $status, $frequency, $notes, $hid, $uid);
            if ($stmt_update->execute()) {
                $stmt_update->close();
                $conn->close();
                setFlash('success', 'Habit "' . htmlspecialchars($name) . '" updated successfully!');
                header("Location: habits.php");
                exit();
            } else {
                $error = "Failed to update habit. Please try again.";
            }
            $stmt_update->close();
        }
    }
}

// Fetch habit details
$sql = "SELECT habit_name, habit_goal, habit_category, habit_status, habit_frequency, habit_notes 
        FROM habits WHERE hid = ? AND uid = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $hid, $uid);
$stmt->execute();
$result = $stmt->get_result();
$habit = $result->fetch_assoc();
$stmt->close();
$conn->close();

if (!$habit) {
    setFlash('danger', 'Habit not found or access denied.');
    header("Location: habits.php");
    exit();
}

include 'header.php';
?>

<main class="container">
  <section class="hero" style="text-align: center; max-width: 680px; margin: 0 auto; padding-bottom: 24px;">
    <h1>
      Edit <span class="serif violet">Habit Details.</span>
    </h1>
    <p class="muted" style="margin: 0 auto;">
      Update targets, frequencies, or motivation notes for "<?php echo htmlspecialchars($habit['habit_name']); ?>".
    </p>
  </section>

  <section class="card" style="max-width: 620px; margin: 0 auto;">
    <?php if (!empty($error)) : ?>
      <div class="alert alert-danger">
        <span class="alert-icon">⚠</span>
        <span><?php echo htmlspecialchars($error); ?></span>
      </div>
    <?php endif; ?>

    <form action="edit-habit.php?hid=<?php echo $hid; ?>" method="post" class="form">
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(getCsrfToken()); ?>">
      <input type="hidden" name="hid" value="<?php echo $hid; ?>">

      <div class="form-group">
        <label for="habit_name">Habit Name *</label>
        <input type="text" id="habit_name" name="habit_name" required 
               value="<?php echo htmlspecialchars($habit['habit_name']); ?>">
      </div>

      <div class="form-group">
        <label for="habit_goal">Goal Target *</label>
        <input type="text" id="habit_goal" name="habit_goal" required 
               value="<?php echo htmlspecialchars($habit['habit_goal']); ?>">
      </div>

      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
        <div class="form-group">
          <label for="habit_category">Category *</label>
          <select id="habit_category" name="habit_category" required>
            <option value="Health" <?php if ($habit['habit_category'] === 'Health') echo "selected"; ?>>Health</option>
            <option value="Fitness" <?php if ($habit['habit_category'] === 'Fitness') echo "selected"; ?>>Fitness</option>
            <option value="Education" <?php if ($habit['habit_category'] === 'Education') echo "selected"; ?>>Education</option>
            <option value="Self-Care" <?php if ($habit['habit_category'] === 'Self-Care') echo "selected"; ?>>Self-Care</option>
            <option value="Other" <?php if ($habit['habit_category'] === 'Other') echo "selected"; ?>>Other</option>
          </select>
        </div>

        <div class="form-group">
          <label for="habit_frequency">Frequency *</label>
          <select id="habit_frequency" name="habit_frequency" required>
            <option value="Daily" <?php if ($habit['habit_frequency'] === 'Daily') echo "selected"; ?>>Every Day</option>
            <option value="Weekdays" <?php if ($habit['habit_frequency'] === 'Weekdays') echo "selected"; ?>>Weekdays (Mon-Fri)</option>
            <option value="Weekly" <?php if ($habit['habit_frequency'] === 'Weekly') echo "selected"; ?>>Weekly</option>
            <option value="Custom" <?php if ($habit['habit_frequency'] === 'Custom') echo "selected"; ?>>Custom</option>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label for="habit_notes">Notes & Motivation</label>
        <textarea id="habit_notes" name="habit_notes" rows="3"><?php echo htmlspecialchars($habit['habit_notes']); ?></textarea>
      </div>

      <div style="display: flex; align-items: center; justify-content: flex-end; gap: 12px; margin-top: 16px;">
        <a href="habits.php" class="btn">Cancel</a>
        <button type="submit" class="btn primary">Save Changes</button>
      </div>
    </form>
  </section>
</main>

<?php include 'footer.php'; ?>
