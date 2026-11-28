<?php
$currentPage = 'habits';
$pageTitle = 'Your Habits & Daily Focus';
require_once __DIR__ . '/session_helper.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/habit_helper.php';

requireLogin();

$uid = $_SESSION['uid'];

// Fetch habits joined with today's progress
$sql = "SELECT h.hid, h.habit_name, h.habit_goal, h.habit_category, h.habit_frequency, h.habit_notes,
               p.progress_status AS today_status
        FROM habits h
        LEFT JOIN progress p ON h.hid = p.hid AND p.progress_date = CURDATE()
        WHERE h.uid = ?
        ORDER BY h.hid DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $uid);
$stmt->execute();
$result = $stmt->get_result();

$habits = [];
$totalDoneToday = 0;
while ($row = $result->fetch_assoc()) {
    $row['streak'] = getHabitStreak($conn, $uid, (int)$row['hid']);
    if (($row['today_status'] ?? '') === 'Done') {
        $totalDoneToday++;
    }
    $habits[] = $row;
}
$stmt->close();
$conn->close();

$csrf_token = getCsrfToken();
include 'header.php';
?>

<main class="container">
  <!-- Page Header -->
  <section class="hero" style="padding-bottom: 18px;">
    <div style="display: flex; align-items: flex-end; justify-content: space-between; flex-wrap: wrap; gap: 16px;">
      <div>
        <h1 style="margin-bottom: 6px;">
          Your Daily <span class="serif violet">Routines.</span>
        </h1>
        <p class="muted" style="margin-bottom: 0;">
          <?php if (!empty($habits)): ?>
            You've completed <strong><?php echo $totalDoneToday; ?> of <?php echo count($habits); ?></strong> habits today.
          <?php else: ?>
            Start small by creating your first daily milestone.
          <?php endif; ?>
        </p>
      </div>

      <div class="actions">
        <a class="btn primary" href="add-habit.php">+ Add New Habit</a>
        <a class="btn" href="progress.php">Weekly Analytics</a>
      </div>
    </div>
  </section>

  <!-- Empty State -->
  <?php if (empty($habits)) : ?>
    <div class="empty-state">
      <div class="empty-state-icon">
        <span class="ico ico--pink ico--xl" style="margin: 0 auto;"><svg><use href="#i-leaf"/></svg></span>
      </div>
      <h3>No Habits Created Yet</h3>
      <p>Consistency starts with a single intention. Choose a small action you want to turn into an automatic daily routine.</p>
      <a class="btn dark" href="add-habit.php">Create Your First Habit</a>
    </div>
  <?php else : ?>

    <!-- Category Filter Bar -->
    <div style="display: flex; align-items: center; gap: 8px; overflow-x: auto; padding-bottom: 12px; margin-bottom: 18px;">
      <button class="btn sm primary filter-btn" onclick="filterHabits('all', this)">All (<?php echo count($habits); ?>)</button>
      <button class="btn sm filter-btn" onclick="filterHabits('health', this)"><svg style="width:14px;height:14px;stroke:currentColor;fill:none;"><use href="#i-drop"/></svg> Health</button>
      <button class="btn sm filter-btn" onclick="filterHabits('fitness', this)"><svg style="width:14px;height:14px;stroke:currentColor;fill:none;"><use href="#i-ball"/></svg> Fitness</button>
      <button class="btn sm filter-btn" onclick="filterHabits('education', this)"><svg style="width:14px;height:14px;stroke:currentColor;fill:none;"><use href="#i-book"/></svg> Education</button>
      <button class="btn sm filter-btn" onclick="filterHabits('self-care', this)"><svg style="width:14px;height:14px;stroke:currentColor;fill:none;"><use href="#i-leaf"/></svg> Self-Care</button>
      <button class="btn sm filter-btn" onclick="filterHabits('other', this)"><svg style="width:14px;height:14px;fill:currentColor;"><use href="#i-sparkle"/></svg> Other</button>
    </div>

    <!-- Habit Cards Grid -->
    <div class="habits-container" id="habitsGrid">
      <?php foreach ($habits as $habit) : ?>
        <?php
          $cat = strtolower($habit['habit_category'] ?: 'other');
          $status = $habit['today_status'] ?? 'pending';

          // Assign custom SVG icon & gradient class
          $svgId = '#i-sparkle';
          $icoClass = 'ico--pink';
          if ($cat === 'health') {
            $svgId = '#i-drop';
            $icoClass = 'ico--blue';
          } elseif ($cat === 'fitness') {
            $svgId = '#i-ball';
            $icoClass = 'ico--gold';
          } elseif ($cat === 'education') {
            $svgId = '#i-book';
            $icoClass = 'ico--pink';
          } elseif ($cat === 'self-care' || $cat === 'mindfulness') {
            $svgId = '#i-leaf';
            $icoClass = 'ico--blue';
          }
        ?>

        <div class="habit-card" data-category="<?php echo htmlspecialchars($cat); ?>">
          <div>
            <div class="habit-card-top">
              <div class="habit-identity">
                <span class="ico <?php echo $icoClass; ?>">
                  <svg><use href="<?php echo $svgId; ?>"/></svg>
                </span>
                <div class="habit-details">
                  <h3><?php echo htmlspecialchars($habit['habit_name']); ?></h3>
                  <div class="habit-goal-pill">
                    <span><?php echo htmlspecialchars($habit['habit_goal']); ?></span>
                    <span>·</span>
                    <span><?php echo htmlspecialchars($habit['habit_frequency'] ?: 'Daily'); ?></span>
                  </div>
                </div>
              </div>

              <div class="habit-streak-badge">
                <svg style="width:14px;height:14px;fill:url(#g-flame);"><use href="#i-flame"/></svg>
                <span><?php echo (int)$habit['streak']; ?> <?php echo (int)$habit['streak'] === 1 ? 'day' : 'days'; ?></span>
              </div>
            </div>

            <?php if (!empty($habit['habit_notes'])) : ?>
              <p class="habit-notes-text">
                "<?php echo htmlspecialchars($habit['habit_notes']); ?>"
              </p>
            <?php endif; ?>
          </div>

          <div class="habit-card-bottom">
            <div>
              <?php if ($status === 'Done') : ?>
                <span class="status-badge done">
                  ✓ Done Today
                </span>
              <?php elseif ($status === 'Missed') : ?>
                <span class="status-badge missed">
                  ✗ Missed Today
                </span>
              <?php else : ?>
                <span class="status-badge pending">
                  ⏳ Pending
                </span>
              <?php endif; ?>
            </div>

            <div class="card-actions">
              <!-- Quick Mark Done (POST with CSRF) -->
              <form action="log-today.php" method="post" style="display:inline; margin:0;">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                <input type="hidden" name="hid" value="<?php echo (int)$habit['hid']; ?>">
                <input type="hidden" name="status" value="Done">
                <button type="submit" class="btn sm success" title="Mark as Done today">✓ Done</button>
              </form>

              <!-- Quick Mark Missed (POST with CSRF) -->
              <form action="log-today.php" method="post" style="display:inline; margin:0;">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                <input type="hidden" name="hid" value="<?php echo (int)$habit['hid']; ?>">
                <input type="hidden" name="status" value="Missed">
                <button type="submit" class="btn sm warn" title="Mark as Missed today">✗ Missed</button>
              </form>

              <!-- Edit -->
              <a class="btn sm" href="edit-habit.php?hid=<?php echo (int)$habit['hid']; ?>" title="Edit habit">Edit</a>

              <!-- Delete with confirmation -->
              <form action="delete-habit.php" method="post" style="display:inline; margin:0;"
                    onsubmit="return confirm('Are you sure you want to delete this habit and all its history? This action cannot be undone.');">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
                <input type="hidden" name="hid" value="<?php echo (int)$habit['hid']; ?>">
                <button type="submit" class="btn sm danger" title="Delete habit" aria-label="Delete habit">
                  <svg style="width:14px;height:14px;"><use href="#i-trash"/></svg>
                </button>
              </form>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</main>

<script>
  function filterHabits(category, btn) {
    document.querySelectorAll('.filter-btn').forEach(b => {
      b.classList.remove('primary');
    });
    btn.classList.add('primary');

    const cards = document.querySelectorAll('.habit-card');
    cards.forEach(card => {
      const cardCat = card.getAttribute('data-category');
      if (category === 'all' || cardCat === category) {
        card.style.display = 'flex';
      } else {
        card.style.display = 'none';
      }
    });
  }
</script>

<?php include 'footer.php'; ?>
