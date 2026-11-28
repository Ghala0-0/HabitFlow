<?php
$currentPage = 'progress';
$pageTitle = 'Progress & Insights';
require_once __DIR__ . '/session_helper.php';
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/habit_helper.php';

requireLogin();

$uid = $_SESSION['uid'];

// 1. Fetch recent activity (last 7 days)
$sql = "SELECT p.progress_date, h.habit_name, h.habit_category, p.progress_status
        FROM progress p
        JOIN habits h ON p.hid = h.hid
        WHERE p.uid = ?
          AND p.progress_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
        ORDER BY p.progress_date DESC, p.pid DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $uid);
$stmt->execute();
$result = $stmt->get_result();

$records = [];
$totalDoneWeek = 0;
while ($row = $result->fetch_assoc()) {
    if ($row['progress_status'] === 'Done') {
        $totalDoneWeek++;
    }
    $records[] = $row;
}
$stmt->close();

// 2. Fetch all user habits to calculate best current streak
$hSql = "SELECT hid FROM habits WHERE uid = ?";
$hStmt = $conn->prepare($hSql);
$hStmt->bind_param("i", $uid);
$hStmt->execute();
$hRes = $hStmt->get_result();
$bestStreak = 0;
while ($hRow = $hRes->fetch_assoc()) {
    $curStreak = getHabitStreak($conn, $uid, (int)$hRow['hid']);
    if ($curStreak > $bestStreak) {
        $bestStreak = $curStreak;
    }
}
$hStmt->close();

// 3. Single Aggregation Query for 7-Day Chart
$chartSql = "SELECT progress_date, COUNT(*) AS totalDone 
             FROM progress 
             WHERE uid = ? 
               AND progress_status = 'Done'
               AND progress_date >= DATE_SUB(CURDATE(), INTERVAL 6 DAY)
             GROUP BY progress_date";

$chartStmt = $conn->prepare($chartSql);
$chartStmt->bind_param("i", $uid);
$chartStmt->execute();
$chartRes = $chartStmt->get_result();

$countsByDate = [];
while ($c = $chartRes->fetch_assoc()) {
    $countsByDate[$c['progress_date']] = (int)$c['totalDone'];
}
$chartStmt->close();
$conn->close();

// Build consecutive 7-day array
$labels = [];
$data = [];
for ($i = 6; $i >= 0; $i--) {
    $dateKey = date("Y-m-d", strtotime("-$i days"));
    $labels[] = date("D, M j", strtotime($dateKey));
    $data[] = $countsByDate[$dateKey] ?? 0;
}

include 'header.php';
?>

<main class="container">
  <section class="hero" style="padding-bottom: 16px;">
    <h1>
      Track your <span class="serif gold">progress.</span><br>
      Celebrate every <span class="serif violet">small win.</span>
    </h1>
    <p class="muted">
      Visual proof of your daily dedication. Review completion patterns and keep your streaks alive.
    </p>
  </section>

  <!-- Metric Summary Strip -->
  <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 18px; margin-bottom: 28px;">
    <div class="card" style="padding: 20px; display: flex; align-items: center; gap: 16px; margin: 0;">
      <span class="ico ico--blue"><svg><use href="#i-star-g"/></svg></span>
      <div>
        <small style="font-weight: 700; color: var(--ink-3); text-transform: uppercase; letter-spacing: 0.04em;">Completed This Week</small>
        <h3 style="font-size: 1.6rem; font-weight: 800; color: var(--ink); margin-top: 2px;">
          <?php echo $totalDoneWeek; ?> <?php echo $totalDoneWeek === 1 ? 'Habit' : 'Habits'; ?>
        </h3>
      </div>
    </div>

    <div class="card" style="padding: 20px; display: flex; align-items: center; gap: 16px; margin: 0;">
      <span class="ico ico--gold"><svg style="fill:url(#g-flame);stroke:none;"><use href="#i-flame"/></svg></span>
      <div>
        <small style="font-weight: 700; color: var(--ink-3); text-transform: uppercase; letter-spacing: 0.04em;">Longest Active Streak</small>
        <h3 style="font-size: 1.6rem; font-weight: 800; color: var(--ink); margin-top: 2px;">
          <?php echo $bestStreak; ?> <?php echo $bestStreak === 1 ? 'Day' : 'Days'; ?>
        </h3>
      </div>
    </div>

    <div class="card" style="padding: 20px; display: flex; align-items: center; gap: 16px; margin: 0;">
      <span class="ico ico--pink"><svg style="fill:url(#g-ico-pink);stroke:none;"><use href="#i-tab-insights"/></svg></span>
      <div>
        <small style="font-weight: 700; color: var(--ink-3); text-transform: uppercase; letter-spacing: 0.04em;">Daily Average</small>
        <h3 style="font-size: 1.6rem; font-weight: 800; color: var(--ink); margin-top: 2px;">
          <?php echo number_format($totalDoneWeek / 7, 1); ?> / day
        </h3>
      </div>
    </div>
  </div>

  <!-- Weekly Velocity Chart -->
  <section class="card" style="margin-bottom: 28px;">
    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px; margin-bottom: 20px;">
      <div>
        <h3 style="font-size: 1.25rem; font-weight: 800; color: var(--ink);">Weekly Completion Velocity</h3>
        <p style="font-size: 0.88rem; color: var(--ink-3); margin: 0;">Total habits checked off per day over the last 7 days</p>
      </div>
      Last 7 Days
      </span>
    </div>
    <div style="position: relative; width: 100%; height: 290px;">
      <canvas id="progressChart"></canvas>
    </div>
  </section>

  <!-- Recent Log Activity Table -->
  <section class="card">
    <h3 style="font-size: 1.25rem; font-weight: 800; margin-bottom: 16px; color: var(--ink);">Recent Daily Activity</h3>
    <?php if (empty($records)) : ?>
      <div class="empty-state" style="margin: 0; padding: 40px 16px;">
        <div class="empty-state-icon">
          <span class="ico ico--pink ico--xl" style="margin: 0 auto;"><svg style="fill:url(#g-ico-pink);stroke:none;"><use href="#i-tab-insights"/></svg></span>
        </div>
        <h3>No Progress Logged This Week</h3>
        <p>You haven't checked off any habits in the past week. Visit your habits list to start building your streak!</p>
        <a class="btn dark" href="habits.php">Go to Habits Dashboard</a>
      </div>
    <?php else : ?>
      <div class="table-wrapper">
        <table class="table" aria-label="Progress Table">
          <thead>
            <tr>
              <th>Date</th>
              <th>Habit Name</th>
              <th>Category</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($records as $row) : ?>
              <?php
                $cat = strtolower($row['habit_category'] ?? '');
                $svgId = ($cat === 'health') ? '#i-drop' : (($cat === 'fitness') ? '#i-ball' : (($cat === 'education') ? '#i-book' : (($cat === 'self-care' || $cat === 'mindfulness') ? '#i-leaf' : '#i-sparkle')));
              ?>
              <tr>
                <td><strong><?php echo htmlspecialchars(date("F j, Y", strtotime($row['progress_date']))); ?></strong></td>
                <td><?php echo htmlspecialchars($row['habit_name']); ?></td>
                <td>
                  <span style="display: inline-flex; align-items: center; gap: 6px;">
                    <svg style="width:16px;height:16px;stroke:var(--violet);fill:none;"><use href="<?php echo $svgId; ?>"/></svg>
                    <span><?php echo htmlspecialchars($row['habit_category'] ?: 'General'); ?></span>
                  </span>
                </td>
                <td>
                  <?php if ($row['progress_status'] === "Done") : ?>
                    <span class="status-badge done">
                      ✓ Done
                    </span>
                  <?php elseif ($row['progress_status'] === "Missed") : ?>
                    <span class="status-badge missed">
                      ✗ Missed
                    </span>
                  <?php else : ?>
                    <span class="status-badge pending">
                      <?php echo htmlspecialchars($row['progress_status']); ?>
                    </span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const chartLabels = <?php echo json_encode($labels); ?>;
  const chartData   = <?php echo json_encode($data); ?>;
</script>
<script src="assets/js/charts.js"></script>
<script>
  if (typeof loadProgressChart === 'function') {
    loadProgressChart(chartLabels, chartData);
  }
</script>

<?php include 'footer.php'; ?>
