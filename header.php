<?php
if (!isset($currentPage)) {
    $currentPage = '';
}
require_once __DIR__ . '/session_helper.php';
require_once __DIR__ . '/db.php';
$isLoggedIn = isLoggedIn();
$username = $isLoggedIn ? ($_SESSION['username'] ?? '') : '';
$flash = getFlash();

$todayCompletedCount = 0;
if ($isLoggedIn && isset($_SESSION['uid'])) {
    try {
        $hudConn = getDbConnection();
        $hudSql = "SELECT COUNT(*) as c FROM progress WHERE uid = ? AND progress_date = CURDATE() AND progress_status = 'Done'";
        $hudStmt = $hudConn->prepare($hudSql);
        if ($hudStmt) {
            $hudStmt->bind_param("i", $_SESSION['uid']);
            $hudStmt->execute();
            $hudRes = $hudStmt->get_result()->fetch_assoc();
            $todayCompletedCount = (int)($hudRes['c'] ?? 0);
            $hudStmt->close();
        }
        $hudConn->close();
    } catch (Throwable $e) {
        $todayCompletedCount = 0;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <meta name="author" content="Ghala Bin Salim, Iqra Fatma, Farh Bukhari" />
  <title><?php echo isset($pageTitle) ? htmlspecialchars($pageTitle) . ' — HabitFlow' : 'HabitFlow — Small Wins Today. Habits Tomorrow.'; ?></title>
  <link rel="stylesheet" href="./assets/css/style.css" />
</head>
<body>
  <!-- Inline SVG Gradient & Icon Sprite -->
  <svg class="sprite" aria-hidden="true" focusable="false">
    <defs>
      <linearGradient id="g-ico-blue" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#3B82F6"/><stop offset="1" stop-color="#1D4ED8"/></linearGradient>
      <linearGradient id="g-ico-pink" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#2563EB"/><stop offset="1" stop-color="#0F172A"/></linearGradient>
      <linearGradient id="g-ico-gold" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#FB923C"/><stop offset="1" stop-color="#EA580C"/></linearGradient>
      <linearGradient id="g-ico-mint" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="#34D399"/><stop offset="1" stop-color="#059669"/></linearGradient>
      <linearGradient id="g-star" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#FB923C"/><stop offset="1" stop-color="#EA580C"/></linearGradient>
      <linearGradient id="g-flame" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#FB923C"/><stop offset="1" stop-color="#DC2626"/></linearGradient>
    </defs>
    <symbol id="i-hf-logo" viewBox="0 0 24 24">
      <path d="M4.5 14.5C7 14.5 8.5 9.5 11.5 9.5C14 9.5 14.5 14.5 17 14.5C19 14.5 20 11 20.5 7.5" fill="none" stroke="url(#g-ico-blue)" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/>
      <circle cx="20.5" cy="7.5" r="2.2" fill="#F97316"/>
      <path d="M4.5 18.5H19.5" fill="none" stroke="rgba(255,255,255,0.28)" stroke-width="1.8" stroke-linecap="round"/>
    </symbol>
    <symbol id="i-star-g" viewBox="0 0 24 24"><path d="M12 2.6l2.76 6.2 6.75.71-5.04 4.54 1.41 6.64L12 17.3l-5.88 3.39 1.41-6.64-5.04-4.54 6.75-.71z" stroke="url(#g-star)" stroke-width="2.2" stroke-linejoin="round" fill="url(#g-star)"/></symbol>
    <symbol id="i-sparkle" viewBox="0 0 24 24"><path d="M12 1.5c.7 6.6 3.9 9.8 10.5 10.5-6.6.7-9.8 3.9-10.5 10.5-.7-6.6-3.9-9.8-10.5-10.5C8.1 11.3 11.3 8.1 12 1.5z" fill="currentColor"/></symbol>
    <symbol id="i-check" viewBox="0 0 24 24"><path d="M5 12.6l4.4 4.4L19 7.4" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"/></symbol>
    <symbol id="i-chev" viewBox="0 0 24 24"><path d="M14.5 5.5L8 12l6.5 6.5" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></symbol>
    <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5V12l3.5 2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round"/></symbol>
    <symbol id="i-cal" viewBox="0 0 24 24"><rect x="3" y="4.5" width="18" height="16" rx="3.5" fill="none" stroke="currentColor" stroke-width="2"/><path d="M3 9.5h18M8 3v3M16 3v3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/><circle cx="8" cy="14" r="1.2" fill="currentColor"/><circle cx="12" cy="14" r="1.2" fill="currentColor"/><circle cx="16" cy="14" r="1.2" fill="currentColor"/></symbol>
    <symbol id="i-ball" viewBox="0 0 24 24"><g fill="none" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3v18M5.8 5.6c3.4 3.6 3.4 9.2 0 12.8M18.2 5.6c-3.4 3.6-3.4 9.2 0 12.8"/></g></symbol>
    <symbol id="i-pencil" viewBox="0 0 24 24"><g fill="none" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M15.6 4.4l4 4L9 19l-5 1 1-5z"/><path d="M13.4 6.6l4 4"/></g></symbol>
    <symbol id="i-cap" viewBox="0 0 24 24"><g fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 9.5L12 5l10 4.5L12 14z"/><path d="M6 11.6V16c0 1.4 2.7 3 6 3s6-1.6 6-3v-4.4M22 9.5V15"/></g></symbol>
    <symbol id="i-home" viewBox="0 0 24 24"><g fill="none" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M3.5 11L12 4l8.5 7"/><path d="M5.5 9.5V20h13V9.5M10 20v-5h4v5"/></g></symbol>
    <symbol id="i-palette" viewBox="0 0 24 24"><path d="M12 3.2c-5 0-9 3.9-9 8.8s4 8.8 9 8.8c1 0 1.6-.7 1.6-1.5 0-.4-.2-.8-.4-1.1-.3-.3-.4-.7-.4-1.1 0-.8.7-1.5 1.5-1.5h1.8c2.8 0 5.1-2.3 5.1-5.1 0-4.6-4.1-7.3-9.2-7.3z" fill="none" stroke-width="2" stroke-linejoin="round"/><g stroke="none"><circle cx="7.4" cy="11.6" r="1.3"/><circle cx="10" cy="7.6" r="1.3"/><circle cx="14.6" cy="7.6" r="1.3"/><circle cx="17.2" cy="11.2" r="1.3"/></g></symbol>
    <symbol id="i-book" viewBox="0 0 24 24"><g fill="none" stroke-width="2" stroke-linejoin="round"><path d="M12 6.6C10.5 5 8.2 4.5 3.5 4.5v13.2c4.7 0 7 .5 8.5 2 1.5-1.5 3.8-2 8.5-2V4.5c-4.7 0-7 .5-8.5 2.1z"/><path d="M12 6.6v13"/></g></symbol>
    <symbol id="i-gift" viewBox="0 0 24 24"><g fill="none" stroke-width="2" stroke-linejoin="round"><path d="M4.5 11h15v9.5h-15zM3 7.5h18V11H3zM12 7.5v13"/><path d="M12 7.5C10.5 4 7 3.6 7 5.6c0 1.9 3 1.9 5 1.9zm0 0c1.5-3.5 5-3.9 5-1.9 0 1.9-3 1.9-5 1.9z"/></g></symbol>
    <symbol id="i-trophy" viewBox="0 0 24 24"><g fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 4h10v5a5 5 0 01-10 0z"/><path d="M7 6H4v1.5A3.5 3.5 0 007.5 11M17 6h3v1.5a3.5 3.5 0 01-3.5 3.5M12 14v3.5M8 20.5h8M9.5 20.5l.6-3h3.8l.6 3"/></g></symbol>
    <symbol id="i-flame" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12 22c4.2 0 7-2.9 7-6.9 0-3.4-2.2-5.6-3.8-7.6-.5 1.8-1.5 2.9-2.9 3.4.4-2.9-.6-5.8-3.1-7.9C9.1 6.3 5 9.3 5 15.1 5 19.1 7.8 22 12 22zm0-2.4c-1.6 0-2.8-1.1-2.8-2.7 0-1.9 1.4-3 2.4-4.6.5 1.4 1.4 2 2.3 2.4.6.6.9 1.3.9 2.2 0 1.6-1.2 2.7-2.8 2.7z"/></symbol>
    <symbol id="i-drop" viewBox="0 0 24 24"><path d="M12 2.8C12 2.8 5.5 10.2 5.5 14.8a6.5 6.5 0 0013 0C18.5 10.2 12 2.8 12 2.8z" fill="none" stroke-width="2.1" stroke-linejoin="round"/></symbol>
    <symbol id="i-leaf" viewBox="0 0 24 24"><path d="M19.5 4.5C11 4.5 5 9.5 5 16.5c0 1.2.3 2.2.8 3 3.2-3.5 7.2-6 11.7-7.5-3.2 2.2-6.2 4.8-8.2 7.5 1 .3 2 .5 3.2.5 5.8 0 9.5-4.5 9.5-11.5 0-1.5-.8-3.2-2.5-4z" fill="none" stroke-width="2" stroke-linejoin="round"/></symbol>
    <symbol id="i-shield" viewBox="0 0 24 24"><path d="M12 3l7.5 3v5.5c0 4.5-3.1 8.2-7.5 9.5-4.4-1.3-7.5-5-7.5-9.5V6z" fill="none" stroke-width="2" stroke-linejoin="round"/><path d="M9.5 12l1.8 1.8 3.5-3.6" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></symbol>
    <symbol id="i-user" viewBox="0 0 24 24"><circle cx="12" cy="8.5" r="3.5" fill="none" stroke-width="2"/><path d="M5 19.5c0-3.5 3.1-5.5 7-5.5s7 2 7 5.5" fill="none" stroke-width="2" stroke-linecap="round"/></symbol>
    <symbol id="i-trash" viewBox="0 0 24 24"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 002 2h6a2 2 0 002-2l1-12M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></symbol>
    <symbol id="i-tab-home" viewBox="0 0 24 24"><path d="M12 3.2l9 7.2v9.6a1.6 1.6 0 01-1.6 1.6H15v-6.4H9V21.6H4.6A1.6 1.6 0 013 20V10.4z" fill="currentColor"/></symbol>
    <symbol id="i-tab-insights" viewBox="0 0 24 24"><g fill="currentColor"><rect x="3" y="11" width="4" height="10" rx="1.2"/><rect x="10" y="4" width="4" height="17" rx="1.2"/><rect x="17" y="8" width="4" height="13" rx="1.2"/></g></symbol>
    <symbol id="i-tab-control" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M3 7h18M3 12h18M3 17h18"/><circle cx="15" cy="7" r="2.2" fill="#fff"/><circle cx="8" cy="12" r="2.2" fill="#fff"/><circle cx="13" cy="17" r="2.2" fill="#fff"/></g></symbol>
    <symbol id="i-tab-settings" viewBox="0 0 24 24"><g fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="3"/><path d="M12 3.5v5.5M12 15v5.5M3.5 12H9M15 12h5.5M6 6l3.9 3.9M14.1 14.1L18 18M18 6l-3.9 3.9M9.9 14.1L6 18" stroke-width="1.6"/></g></symbol>
    <symbol id="i-status" viewBox="0 0 64 24"><g fill="currentColor"><rect x="0" y="14" width="3.4" height="5" rx="1"/><rect x="5.2" y="11" width="3.4" height="8" rx="1"/><rect x="10.4" y="8" width="3.4" height="11" rx="1"/><rect x="15.6" y="5" width="3.4" height="14" rx="1"/><path d="M31 7.5c3 0 5.7 1.1 7.8 3l-1.6 1.7A8.9 8.9 0 0031 9.9a8.9 8.9 0 00-6.2 2.3l-1.6-1.7c2.1-1.9 4.8-3 7.8-3zm0 4.3c1.8 0 3.4.7 4.7 1.8l-1.6 1.7A4.5 4.5 0 0031 14.1c-1.2 0-2.3.5-3.1 1.2l-1.6-1.7c1.3-1.1 2.9-1.8 4.7-1.8zm0 4.3c.7 0 1.3.3 1.8.7L31 18.6l-1.8-1.8c.5-.4 1.1-.7 1.8-.7z"/><rect x="43" y="6" width="17" height="11" rx="3.2" fill="none" stroke="currentColor" stroke-width="1.4" opacity=".55"/><rect x="45" y="8" width="13" height="7" rx="1.8"/><path d="M61.6 9.6v3.8c.8-.3 1.4-1 1.4-1.9s-.6-1.6-1.4-1.9z" opacity=".55"/></g></symbol>
  </svg>

  <header class="header">
    <div class="container">
      <nav class="nav">
        <a class="brand" href="index.php" aria-label="HabitFlow Home">
          <div class="brand-icon-wrapper">
            <svg style="width:22px;height:22px;"><use href="#i-hf-logo"/></svg>
          </div>
          <span>HabitFlow</span>
        </a>

        <?php if ($isLoggedIn): ?>
          <div class="nav-hud" title="Habits completed today">
            <svg style="width:16px;height:16px;"><use href="#i-star-g"/></svg>
            <span><?php echo $todayCompletedCount; ?> completed today</span>
          </div>
        <?php endif; ?>

        <div class="nav-right">
          <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation" type="button">☰</button>
          <div class="nav-links" id="navLinks">
            <a href="index.php" class="<?php echo ($currentPage === 'home') ? 'active' : ''; ?>">Home</a>
            <a href="habits.php" class="<?php echo ($currentPage === 'habits') ? 'active' : ''; ?>">Habits</a>
            <a href="add-habit.php" class="<?php echo ($currentPage === 'add-habit') ? 'active' : ''; ?>">Add Habit</a>
            <a href="progress.php" class="<?php echo ($currentPage === 'progress') ? 'active' : ''; ?>">Progress</a>
            <a href="about.php" class="<?php echo ($currentPage === 'about') ? 'active' : ''; ?>">About</a>
            <?php if ($isLoggedIn): ?>
              <span style="font-weight: 600; padding: 6px 12px; color: var(--ink-2); font-size: 0.9rem;">
                Hi, <?php echo htmlspecialchars($username); ?>
              </span>
              <a class="btn danger sm" href="logout.php">Logout</a>
            <?php else: ?>
              <a href="signup.php" class="<?php echo ($currentPage === 'signup') ? 'active' : ''; ?>">Sign Up</a>
              <a class="cta <?php echo ($currentPage === 'sign-in') ? 'active' : ''; ?>" href="sign-in.php">Sign In</a>
            <?php endif; ?>
          </div>
        </div>
      </nav>
    </div>
  </header>

  <?php if ($flash): ?>
    <div class="container" style="margin-top: 20px;">
      <div class="alert alert-<?php echo htmlspecialchars($flash['type']); ?>">
        <span class="alert-icon"><?php echo ($flash['type'] === 'success' ? '✓' : ($flash['type'] === 'danger' ? '⚠' : 'ℹ')); ?></span>
        <span><?php echo htmlspecialchars($flash['message']); ?></span>
      </div>
    </div>
  <?php endif; ?>
