<?php
$currentPage = 'add-habit';
$pageTitle = 'Create a New Habit';
require_once __DIR__ . '/session_helper.php';
require_once __DIR__ . '/db.php';

requireLogin();

$uid = $_SESSION['uid'];
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $token = $_POST['csrf_token'] ?? '';
    if (!verifyCsrfToken($token)) {
        $error = "Invalid session token. Please try again.";
    } else {
        $habitName      = trim($_POST['habitName'] ?? '');
        $habitGoal      = trim($_POST['habitGoal'] ?? '');
        $habitCategory  = trim($_POST['habitCategory'] ?? 'Health');
        $habitFrequency = trim($_POST['habitFrequency'] ?? 'Daily');
        $habitNotes     = trim($_POST['habitNotes'] ?? '');
        $habitStatus    = 'active';

        if (empty($habitName) || empty($habitGoal) || empty($habitCategory) || empty($habitFrequency)) {
            $error = "Please fill in all required fields.";
        } else {
            $sql = "INSERT INTO habits (uid, habit_name, habit_goal, habit_category, habit_status, habit_frequency, habit_notes)
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("issssss", $uid, $habitName, $habitGoal, $habitCategory, $habitStatus, $habitFrequency, $habitNotes);

            if ($stmt->execute()) {
                setFlash('success', 'Habit "' . htmlspecialchars($habitName) . '" was created successfully! Let\'s build the streak.');
                header("Location: habits.php");
                exit();
            } else {
                $error = "Failed to add habit. Please try again.";
            }
            $stmt->close();
        }
    }
}
$conn->close();
include 'header.php';
?>

<main class="container">
  <section class="hero" style="text-align: center; max-width: 680px; margin: 0 auto; padding-bottom: 24px;">
    <h1>
      Create a <span class="serif violet">Daily Habit.</span>
    </h1>
    <p class="muted" style="margin: 0 auto;">
      Small, repeatable actions compound into transformative habits. Define your intention below.
    </p>
  </section>

  <section class="card" style="max-width: 620px; margin: 0 auto;">
    <?php if (!empty($error)) : ?>
      <div class="alert alert-danger">
        <span class="alert-icon">⚠</span>
        <span><?php echo htmlspecialchars($error); ?></span>
      </div>
    <?php endif; ?>

    <form action="add-habit.php" method="post" class="form" id="addHabitForm">
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(getCsrfToken()); ?>">

      <div class="form-group">
        <label for="habitName">Habit Name *</label>
        <input type="text" id="habitName" name="habitName" required 
               placeholder="e.g., Drink water, Morning Yoga, Read 20 pages"
               value="<?php echo htmlspecialchars($_POST['habitName'] ?? ''); ?>">
      </div>

      <div class="form-group">
        <label for="habitGoal">Daily or Weekly Goal *</label>
        <input type="text" id="habitGoal" name="habitGoal" required 
               placeholder="e.g., 8 glasses daily, 30 minutes, 1 chapter"
               value="<?php echo htmlspecialchars($_POST['habitGoal'] ?? ''); ?>">
      </div>

      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
        <div class="form-group">
          <label for="habitCategory">Category *</label>
          <select id="habitCategory" name="habitCategory" required>
            <option value="Health" <?php echo (($_POST['habitCategory'] ?? '') === 'Health') ? 'selected' : ''; ?>>Health</option>
            <option value="Fitness" <?php echo (($_POST['habitCategory'] ?? '') === 'Fitness') ? 'selected' : ''; ?>>Fitness</option>
            <option value="Education" <?php echo (($_POST['habitCategory'] ?? '') === 'Education') ? 'selected' : ''; ?>>Education</option>
            <option value="Self-Care" <?php echo (($_POST['habitCategory'] ?? '') === 'Self-Care') ? 'selected' : ''; ?>>Self-Care</option>
            <option value="Other" <?php echo (($_POST['habitCategory'] ?? '') === 'Other') ? 'selected' : ''; ?>>Other</option>
          </select>
        </div>

        <div class="form-group">
          <label for="habitFrequency">Frequency *</label>
          <select id="habitFrequency" name="habitFrequency" required>
            <option value="Daily" <?php echo (($_POST['habitFrequency'] ?? '') === 'Daily') ? 'selected' : ''; ?>>Every Day</option>
            <option value="Weekdays" <?php echo (($_POST['habitFrequency'] ?? '') === 'Weekdays') ? 'selected' : ''; ?>>Weekdays (Mon-Fri)</option>
            <option value="Weekly" <?php echo (($_POST['habitFrequency'] ?? '') === 'Weekly') ? 'selected' : ''; ?>>Weekly</option>
            <option value="Custom" <?php echo (($_POST['habitFrequency'] ?? '') === 'Custom') ? 'selected' : ''; ?>>Custom</option>
          </select>
        </div>
      </div>

      <div class="form-group">
        <label for="habitNotes">Notes & Motivation (optional)</label>
        <textarea id="habitNotes" name="habitNotes" rows="3" 
                  placeholder="Why is this routine important to you? What will keep you accountable?"><?php echo htmlspecialchars($_POST['habitNotes'] ?? ''); ?></textarea>
      </div>

      <div style="display: flex; align-items: center; justify-content: flex-end; gap: 12px; margin-top: 16px;">
        <a href="habits.php" class="btn">Cancel</a>
        <button type="submit" class="btn primary">✦ Create Habit</button>
      </div>
    </form>
  </section>
</main>

<?php include 'footer.php'; ?>
