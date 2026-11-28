<?php
$currentPage = 'home';
$pageTitle = 'Small Wins Today. Habits Tomorrow.';
require_once __DIR__ . '/session_helper.php';

include 'header.php';
?>

<main class="container">
  <!-- 01 — HERO SECTION (3D iPhone + Floating Depth Cards) -->
  <section class="hero hero-layout">
    <div class="hero-text">
      <h1 class="hero__title">
        <span class="hl hl--1">Wins</span>
        <span class="hl hl--2 serif gold">Today.</span>
        <span class="hl hl--3">Habits</span>
        <span class="hl hl--4 serif violet">Tomorrow.</span>
      </h1>

      <p>
        HabitFlow turns everyday routines into milestones you can see, collect, and be proud of — and, little by little, into lifelong habits that stick.
      </p>

      <div class="hero-actions">
        <?php if (isLoggedIn()): ?>
          <a class="btn dark" href="habits.php">Open Dashboard</a>
          <a class="btn ghost-sparkle" href="#how-it-works">See how it works ↓</a>
        <?php else: ?>
          <a class="btn dark" href="signup.php">Start Free Today</a>
          <a class="btn ghost-sparkle" href="#how-it-works">See how it works ↓</a>
        <?php endif; ?>
      </div>

      <ul class="hero-facts">
        <li>Free forever</li>
        <li>No ads, ever</li>
        <li>Real-time streaks</li>
        <li>Weekly insights</li>
      </ul>
    </div>

    <!-- Interactive 3D iPhone & Floating Cards -->
    <div class="hero__visual" id="heroVisual">
      <div class="hero__halo" id="heroHalo" aria-hidden="true"></div>

      <div class="depth">
        <div class="iphone iphone--hero" role="group" aria-label="Interactive HabitFlow preview. Tap a habit to complete it.">
          <div class="iphone__screen app app--sky">
            <div class="app-status" aria-hidden="true">
              <span>9:41</span>
              <svg><use href="#i-status"/></svg>
            </div>
            <div class="app-island" aria-hidden="true"></div>

            <div class="app-toast" id="heroToast" aria-hidden="true">
              <span class="app-toast__ico"><svg><use href="#i-star-g"/></svg></span>
              <span>
                <b>Nice one!</b>
                <small id="heroToastText">+3 stars for Morning Movement</small>
              </span>
            </div>

            <div class="app-topbar" aria-hidden="true">
              <span class="app-circle"><svg><use href="#i-chev"/></svg></span>
              <span class="app-circle app-circle--gold"><svg><use href="#i-sparkle"/></svg></span>
            </div>

            <div class="app-profile" aria-hidden="true">
              <div class="app-avatar">
                <div class="app-avatar-inner">
                  <svg style="width:1em;height:1em;stroke:#fff;"><use href="#i-user"/></svg>
                </div>
              </div>
              <div class="app-profile__meta">
                <b class="app-name"><?php echo isLoggedIn() ? htmlspecialchars($username) : 'Ghala'; ?></b>
                <div class="app-pills">
                  <span class="app-pill" id="heroStarPill">
                    <svg><use href="#i-star-g"/></svg>
                    <b id="heroStars">90</b>
                  </span>
                  <span class="app-pill app-pill--week" id="heroWeekPill">
                    <svg><use href="#i-cal"/></svg>
                    <b id="heroWeek">15</b><small>this week</small>
                  </span>
                </div>
                <div class="app-level"><i id="heroLevelBar" style="--v: 0.42"></i></div>
                <small class="app-level__label"><span id="heroToGo">58</span> points to Pathfinder</small>
              </div>
            </div>

            <div class="app-tabs" aria-hidden="true">
              <span class="is-active"><svg><use href="#i-check"/></svg>Habits</span>
              <span><svg><use href="#i-gift"/></svg>Milestones</span>
              <span><svg><use href="#i-trophy"/></svg>Streaks</span>
            </div>

            <ul class="app-list">
              <li>
                <button class="app-task" type="button" data-stars="3" data-name="Morning Movement" onclick="tapPhoneTask(this)">
                  <span class="ico ico--blue"><svg><use href="#i-ball"/></svg></span>
                  <span class="app-task__txt">
                    <b>Morning Movement</b>
                    <small>30 minutes of walk, run, or yoga…</small>
                    <em><svg><use href="#i-clock"/></svg>30 min</em>
                  </span>
                  <span class="star-pill"><svg><use href="#i-star-g"/></svg>3</span>
                  <span class="app-task__done"><svg><use href="#i-check"/></svg></span>
                </button>
              </li>
              <li>
                <button class="app-task" type="button" data-stars="4" data-name="Daily Journal" onclick="tapPhoneTask(this)">
                  <span class="ico ico--blue"><svg><use href="#i-pencil"/></svg></span>
                  <span class="app-task__txt">
                    <b>Daily Journal</b>
                    <small>Write one page of reflection…</small>
                  </span>
                  <span class="star-pill"><svg><use href="#i-star-g"/></svg>4</span>
                  <span class="app-task__done"><svg><use href="#i-check"/></svg></span>
                </button>
              </li>
              <li>
                <button class="app-task" type="button" data-stars="5" data-name="Deep Study" onclick="tapPhoneTask(this)">
                  <span class="ico ico--blue"><svg><use href="#i-cap"/></svg></span>
                  <span class="app-task__txt">
                    <b>Deep Study</b>
                    <small>Focus session without phone…</small>
                    <em><svg><use href="#i-clock"/></svg>25 min</em>
                  </span>
                  <span class="star-pill"><svg><use href="#i-star-g"/></svg>5</span>
                  <span class="app-task__done"><svg><use href="#i-check"/></svg></span>
                </button>
              </li>
              <li>
                <button class="app-task" type="button" data-stars="4" data-name="Creative Hour" onclick="tapPhoneTask(this)">
                  <span class="ico ico--blue"><svg><use href="#i-palette"/></svg></span>
                  <span class="app-task__txt">
                    <b>Creative Hour</b>
                    <small>Sketch, code, or build something…</small>
                  </span>
                  <span class="star-pill"><svg><use href="#i-star-g"/></svg>4</span>
                  <span class="app-task__done"><svg><use href="#i-check"/></svg></span>
                </button>
              </li>
            </ul>

            <div class="app-tabbar" aria-hidden="true">
              <span class="is-active"><svg><use href="#i-tab-home"/></svg>Home</span>
              <span><svg><use href="#i-tab-insights"/></svg>Insights</span>
              <span><svg><use href="#i-tab-control"/></svg>Habits</span>
              <span><svg><use href="#i-tab-settings"/></svg>Settings</span>
            </div>
          </div>
        </div>
      </div>

      <!-- Floating Reward Ring Card -->
      <div class="float float--reward" aria-hidden="true">
        <div class="fcard reward-card" id="heroRewardCard">
          <span class="ico ico--pink ico--lg"><svg><use href="#i-book"/></svg></span>
          <div class="reward-card__txt">
            <small>Weekly Milestone</small>
            <b>Unstoppable Focus</b>
            <span class="reward-card__state"><em id="heroRewardLabel">Tap habits to fill</em></span>
          </div>
          <div class="ring" id="heroRing">
            <svg viewBox="0 0 48 48">
              <circle class="ring__track" cx="24" cy="24" r="20"/>
              <circle class="ring__fill" id="heroRingFill" cx="24" cy="24" r="20"/>
            </svg>
            <span class="ring__label"><b id="heroRingCount">0</b>/4</span>
            <span class="ring__done"><svg><use href="#i-check"/></svg></span>
          </div>
        </div>
      </div>

      <!-- Floating Streak Chip -->
      <div class="float float--streak" aria-hidden="true">
        <div class="fcard streak-chip">
          <span class="streak-chip__flame"><svg><use href="#i-flame"/></svg></span>
          <span><b>5</b><small>day streak</small></span>
        </div>
      </div>

      <!-- Floating 3D Character -->
      <div class="float float--girl" aria-hidden="true">
        <img src="assets/img/hero-character.png" alt="HabitFlow character holding a golden star" class="hero-char-img">
      </div>
    </div>
  </section>

  <!-- 02 — TASKS BECOME HABITS -->
  <section class="scene-section" id="how-it-works">
    <div class="tasks-story-grid">
      <div>
        <p class="chapter"><b>02</b><span>Tasks become habits</span></p>
        <h2 style="font-size: clamp(28px, 4vw, 42px); font-weight: 800; line-height: 1.15; letter-spacing: -0.025em; margin-bottom: 16px;">
          Everyday routines become <em class="serif gold">achievements.</em>
        </h2>
        <p style="font-size: 1.05rem; color: var(--ink-2); line-height: 1.65;">
          Hydration, reading, movement, or mindfulness — you choose the routines that matter. Every checkoff builds visible momentum you can see and feel proud of.
        </p>

        <div class="dock">
          <span class="dock__label">Today</span>
          <div class="dock__chips" id="dockChips">
            <span class="dock__chip" data-dock-idx="0"><svg><use href="#i-check"/></svg>Move</span>
            <span class="dock__chip" data-dock-idx="1"><svg><use href="#i-check"/></svg>Write</span>
            <span class="dock__chip" data-dock-idx="2"><svg><use href="#i-check"/></svg>Study</span>
            <span class="dock__chip" data-dock-idx="3"><svg><use href="#i-check"/></svg>Create</span>
          </div>
          <span class="dock__count"><b id="dockCount">0</b>/4</span>
        </div>
      </div>

      <div class="tcard-deck">
        <article class="tcard" data-tcard-idx="0" onclick="toggleTCard(this)">
          <span class="tcard__check"><svg><use href="#i-check"/></svg></span>
          <span class="ico ico--blue ico--xl"><svg><use href="#i-ball"/></svg></span>
          <div class="tcard__body">
            <h3>Morning Movement</h3>
            <p>30 minutes of movement — walk, run, or stretch.</p>
            <span class="tcard__meta"><svg><use href="#i-clock"/></svg>30 min</span>
          </div>
          <span class="star-pill star-pill--lg"><svg><use href="#i-star-g"/></svg>3</span>
        </article>

        <article class="tcard" data-tcard-idx="1" onclick="toggleTCard(this)">
          <span class="tcard__check"><svg><use href="#i-check"/></svg></span>
          <span class="ico ico--blue ico--xl"><svg><use href="#i-pencil"/></svg></span>
          <div class="tcard__body">
            <h3>Daily Journal</h3>
            <p>One page about today. Capture a thought or gratitude.</p>
            <span class="tcard__meta"><svg><use href="#i-clock"/></svg>15 min</span>
          </div>
          <span class="star-pill star-pill--lg"><svg><use href="#i-star-g"/></svg>4</span>
        </article>

        <article class="tcard" data-tcard-idx="2" onclick="toggleTCard(this)">
          <span class="tcard__check"><svg><use href="#i-check"/></svg></span>
          <span class="ico ico--blue ico--xl"><svg><use href="#i-cap"/></svg></span>
          <div class="tcard__body">
            <h3>Deep Study</h3>
            <p>Focused learning session with zero distractions.</p>
            <span class="tcard__meta"><svg><use href="#i-clock"/></svg>25 min</span>
          </div>
          <span class="star-pill star-pill--lg"><svg><use href="#i-star-g"/></svg>5</span>
        </article>

        <article class="tcard" data-tcard-idx="3" onclick="toggleTCard(this)">
          <span class="tcard__check"><svg><use href="#i-check"/></svg></span>
          <span class="ico ico--blue ico--xl"><svg><use href="#i-palette"/></svg></span>
          <div class="tcard__body">
            <h3>Creative Hour</h3>
            <p>Draw, build, code, or invent something new.</p>
            <span class="tcard__meta"><svg><use href="#i-sparkle"/></svg>Free flow</span>
          </div>
          <span class="star-pill star-pill--lg"><svg><use href="#i-star-g"/></svg>4</span>
        </article>
      </div>
    </div>
  </section>

  <!-- 03 — MILESTONE ROAD -->
  <section class="road-section" id="progress-story">
    <div style="text-align: center; max-width: 640px; margin: 0 auto;">
      <p class="chapter" style="justify-content: center;"><b>03</b><span>Stars become progress</span></p>
      <h2 style="font-size: clamp(28px, 4vw, 44px); font-weight: 800; line-height: 1.12; letter-spacing: -0.025em; margin-bottom: 14px;">
        Watch your consistency <em class="serif violet">compound.</em>
      </h2>
      <p style="font-size: 1.05rem; color: var(--ink-2);">
        Every consecutive day builds a stronger neural pathway. HabitFlow tracks your timeline from Day 1 all the way to automatic mastery.
      </p>
    </div>

    <div class="road-grid">
      <div class="milestone-node">
        <span class="milestone-day">Day 1 · Spark</span>
        <h3>The First Step</h3>
        <p>Define one clear, achievable daily action and check it off in seconds.</p>
      </div>
      <div class="milestone-node">
        <span class="milestone-day">Day 7 · Momentum</span>
        <h3>One Week Strong</h3>
        <p>Your 7-day velocity chart lights up with your first full week of wins.</p>
      </div>
      <div class="milestone-node">
        <span class="milestone-day">Day 21 · Routine</span>
        <h3>Identity Shift</h3>
        <p>Daily check-ins feel natural. Your streak flame burns bright without effort.</p>
      </div>
      <div class="milestone-node is-gold">
        <span class="milestone-day">★ Day 66 · Mastery</span>
        <h3>Automatic Habit</h3>
        <p>What used to take willpower is now simply who you are every single day.</p>
      </div>
    </div>
  </section>

  <!-- 04 — BUILT FOR EVERY ROUTINE (Categories Showcase) -->
  <section class="scene-section" id="categories-story">
    <div style="text-align: center; max-width: 660px; margin: 0 auto;">
      <p class="chapter" style="justify-content: center;"><b>04</b><span>Designed for real life</span></p>
      <h2 style="font-size: clamp(28px, 4vw, 44px); font-weight: 800; line-height: 1.12; letter-spacing: -0.025em; margin-bottom: 14px;">
        One calm space for <em class="serif gold">every goal.</em>
      </h2>
      <p style="font-size: 1.05rem; color: var(--ink-2);">
        Organize your daily life into clear, focused categories with visual icons and custom frequencies.
      </p>
    </div>

    <div class="grid" style="margin-top: 32px;">
      <article class="card-feature">
        <span class="ico ico--blue ico--lg" style="margin-bottom: 16px;"><svg><use href="#i-drop"/></svg></span>
        <h3>Health &amp; Hydration</h3>
        <p>Track water intake, vitamins, and nourishing meals so taking care of your body becomes effortless.</p>
      </article>

      <article class="card-feature">
        <span class="ico ico--gold ico--lg" style="margin-bottom: 16px;"><svg><use href="#i-ball"/></svg></span>
        <h3>Fitness &amp; Movement</h3>
        <p>Daily walks, gym sessions, or stretching—keep your movement streak alive even on busy days.</p>
      </article>

      <article class="card-feature">
        <span class="ico ico--pink ico--lg" style="margin-bottom: 16px;"><svg><use href="#i-book"/></svg></span>
        <h3>Deep Study &amp; Reading</h3>
        <p>Carve out focused minutes for books, languages, or coursework without digital distractions.</p>
      </article>

      <article class="card-feature">
        <span class="ico ico--blue ico--lg" style="margin-bottom: 16px; background: radial-gradient(circle at 30% 25%, #ecfdf5, #d1fae5 70%); border-color: rgba(16,185,129,0.25);"><svg style="stroke: url(#g-ico-mint); fill: none;"><use href="#i-leaf"/></svg></span>
        <h3>Self-Care &amp; Mindfulness</h3>
        <p>Journaling, breathing exercises, and evening wind-down rituals to protect your peace of mind.</p>
      </article>

      <article class="card-feature">
        <span class="ico ico--pink ico--lg" style="margin-bottom: 16px;"><svg style="fill: url(#g-ico-pink); stroke: none;"><use href="#i-tab-insights"/></svg></span>
        <h3>Weekly Velocity Charts</h3>
        <p>Spot your strongest days at a glance with clean bar analytics powered by real-time database logs.</p>
      </article>

      <article class="card-feature">
        <span class="ico ico--blue ico--lg" style="margin-bottom: 16px;"><svg><use href="#i-shield"/></svg></span>
        <h3>Private &amp; Ad-Free</h3>
        <p>Zero trackers, zero ads, and secure bcrypt-hashed accounts. Your personal routines stay yours.</p>
      </article>
    </div>
  </section>

  <!-- 05 — REAL STORIES & DAILY MOTIVATION -->
  <section class="scene-section">
    <div class="card" style="text-align: center; background: rgba(255, 255, 255, 0.88); border: 1px solid rgba(124, 93, 250, 0.2); margin-bottom: 36px;">
      <span style="font-size: 0.85rem; font-weight: 700; color: var(--violet); letter-spacing: 0.05em; text-transform: uppercase;">Daily Motivation</span>
      <p id="quoteBox" style="font-family: var(--serif); font-size: 1.45rem; font-style: italic; color: var(--ink); margin-top: 8px; line-height: 1.4;">
        "Small steps every day lead to extraordinary results."
      </p>
    </div>

    <div class="grid">
      <div class="card-feature">
        <p class="testimonial-quote">“Seeing my streak flame climb past 14 days completely changed how I approach my morning routine. Zero clutter, just pure focus.”</p>
        <div class="testimonial-author">
          <div class="testimonial-avatar"><svg style="width:18px;height:18px;stroke:var(--violet);"><use href="#i-user"/></svg></div>
          <span>Sarah K. · Product Designer</span>
        </div>
      </div>

      <div class="card-feature">
        <p class="testimonial-quote">“I used to abandon habit apps after three days. HabitFlow's warm design and simple one-tap checkoffs actually make me want to open it.”</p>
        <div class="testimonial-author">
          <div class="testimonial-avatar"><svg style="width:18px;height:18px;stroke:var(--rose);"><use href="#i-user"/></svg></div>
          <span>Lina A. · Computer Science Student</span>
        </div>
      </div>

      <div class="card-feature">
        <p class="testimonial-quote">“The weekly velocity chart showed me I always skip Thursdays—adjusting my frequency to weekdays saved my consistency.”</p>
        <div class="testimonial-author">
          <div class="testimonial-avatar"><svg style="width:18px;height:18px;stroke:var(--mint);"><use href="#i-user"/></svg></div>
          <span>Elena M. · Educator</span>
        </div>
      </div>
    </div>
  </section>

  <!-- 06 — FREQUENTLY ASKED QUESTIONS -->
  <section class="scene-section" id="faq">
    <div style="text-align: center; max-width: 620px; margin: 0 auto;">
      <p class="chapter" style="justify-content: center;"><b>05</b><span>Questions &amp; Answers</span></p>
      <h2 style="font-size: clamp(28px, 4vw, 42px); font-weight: 800; line-height: 1.15; letter-spacing: -0.025em;">
        Everything you need to <em class="serif violet">know.</em>
      </h2>
    </div>

    <div class="faq-list">
      <div class="faq-item is-open">
        <button class="faq-q" type="button" onclick="toggleFaq(this)">
          <span>Is HabitFlow really free to use?</span>
          <span class="faq-icon">+</span>
        </button>
        <div class="faq-a">
          Yes. HabitFlow is 100% free with no paywalls, no ads, and no hidden subscriptions. Create an account and start tracking unlimited habits right away.
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-q" type="button" onclick="toggleFaq(this)">
          <span>How are consecutive streaks calculated?</span>
          <span class="faq-icon">+</span>
        </button>
        <div class="faq-a">
          Streaks are calculated directly from your verified database logs. Each consecutive day you mark a habit as "Done" extends your streak flame automatically—and if you haven't logged today yet, yesterday's streak stays intact until midnight.
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-q" type="button" onclick="toggleFaq(this)">
          <span>Can I edit or pause a habit without losing its history?</span>
          <span class="faq-icon">+</span>
        </button>
        <div class="faq-a">
          Yes! You can update your habit's name, daily goal, category, or frequency anytime from the Habits dashboard without resetting your historical progress.
        </div>
      </div>

      <div class="faq-item">
        <button class="faq-q" type="button" onclick="toggleFaq(this)">
          <span>Is my personal habit data private and secure?</span>
          <span class="faq-icon">+</span>
        </button>
        <div class="faq-a">
          Absolutely. Passwords are encrypted using modern bcrypt hashing, all mutating actions are protected by CSRF tokens, and your routines are strictly isolated to your authenticated account.
        </div>
      </div>
    </div>
  </section>
</main>

<!-- FULL-BLEED COLOR-BLOCKED FINALE -->
<section class="finale-band" id="finale">
  <div class="container">
    <h2>
      Tonight's intention.<br>
      <em class="serif gold">Tomorrow's</em> <em class="serif" style="color: #60a5fa;">habit.</em>
    </h2>
    <p>
      Private, distraction-free, and engineered to turn your daily goals into lasting momentum.
    </p>
    <div style="display: flex; justify-content: center; gap: 14px; flex-wrap: wrap;">
      <?php if (isLoggedIn()): ?>
        <a class="btn cobalt" href="habits.php">Open Dashboard</a>
      <?php else: ?>
        <a class="btn cobalt" href="signup.php">Create Account</a>
        <a class="btn" style="background: rgba(255,255,255,0.08); color: #fff; border-color: rgba(255,255,255,0.2);" href="sign-in.php">Sign In</a>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- Floating Bottom Story Rail -->
<div class="rail" aria-hidden="true">
  <ol class="rail__steps">
    <li class="is-now" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">Focus</li>
    <li onclick="document.getElementById('how-it-works').scrollIntoView({behavior: 'smooth'})">Habits</li>
    <li onclick="document.getElementById('progress-story').scrollIntoView({behavior: 'smooth'})">Progress</li>
    <li onclick="document.getElementById('categories-story').scrollIntoView({behavior: 'smooth'})">Routines</li>
    <li onclick="document.getElementById('faq').scrollIntoView({behavior: 'smooth'})">FAQ</li>
  </ol>
</div>

<script src="assets/js/quotes.js"></script>
<script>
  if (typeof displayQuote === 'function') {
    displayQuote();
  }

  let toastTimer = null;
  function tapPhoneTask(btn) {
    const isDone = btn.classList.toggle('is-done');
    const stars = parseInt(btn.getAttribute('data-stars') || '3', 10);
    const name = btn.getAttribute('data-name') || 'Habit';

    // Ripple
    btn.classList.remove('is-tapped');
    void btn.offsetWidth;
    btn.classList.add('is-tapped');

    // Update counts
    const allTasks = document.querySelectorAll('.app-task');
    const doneTasks = document.querySelectorAll('.app-task.is-done');
    const doneCount = doneTasks.length;

    let earnedStars = 0;
    doneTasks.forEach(t => earnedStars += parseInt(t.getAttribute('data-stars') || '0', 10));

    const starsEl = document.getElementById('heroStars');
    const weekEl = document.getElementById('heroWeek');
    const toGoEl = document.getElementById('heroToGo');
    const levelBar = document.getElementById('heroLevelBar');
    const levelChipBar = document.getElementById('heroLevelChipBar');
    const starPill = document.getElementById('heroStarPill');

    if (starsEl) starsEl.textContent = 90 + earnedStars;
    if (weekEl) weekEl.textContent = 15 + doneCount;
    if (toGoEl) toGoEl.textContent = Math.max(0, 58 - earnedStars);

    const progressFrac = Math.min(1, 0.42 + (doneCount / allTasks.length) * 0.58);
    if (levelBar) levelBar.style.setProperty('--v', progressFrac);
    if (levelChipBar) levelChipBar.style.setProperty('--v', progressFrac);

    if (starPill) {
      starPill.classList.remove('is-bump');
      void starPill.offsetWidth;
      starPill.classList.add('is-bump');
    }

    // Update SVG Ring on floating reward card (circumference = 2 * PI * 20 = 125.66)
    const ringFill = document.getElementById('heroRingFill');
    const ringCount = document.getElementById('heroRingCount');
    const rewardCard = document.getElementById('heroRewardCard');
    const rewardLabel = document.getElementById('heroRewardLabel');
    const heroHalo = document.getElementById('heroHalo');

    if (ringFill) {
      const offset = 125.66 - (doneCount / allTasks.length) * 125.66;
      ringFill.style.strokeDashoffset = offset.toFixed(2);
    }
    if (ringCount) ringCount.textContent = doneCount;

    if (doneCount === allTasks.length) {
      if (rewardCard) rewardCard.classList.add('is-unlocked');
      if (rewardLabel) rewardLabel.textContent = 'Milestone Unlocked!';
      if (heroHalo) {
        heroHalo.classList.remove('is-flash');
        void heroHalo.offsetWidth;
        heroHalo.classList.add('is-flash');
      }
    } else {
      if (rewardCard) rewardCard.classList.remove('is-unlocked');
      if (rewardLabel) rewardLabel.textContent = doneCount === 0 ? 'Tap habits to fill' : 'Building momentum...';
    }

    // Show Toast inside Dynamic Island
    if (isDone) {
      const toast = document.getElementById('heroToast');
      const toastText = document.getElementById('heroToastText');
      if (toast && toastText) {
        toastText.textContent = `+${stars} stars for ${name}`;
        toast.classList.add('is-on');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => toast.classList.remove('is-on'), 2400);
      }
    }
  }

  function toggleTCard(card) {
    card.classList.toggle('is-checked');
    const idx = card.getAttribute('data-tcard-idx');
    const chip = document.querySelector(`.dock__chip[data-dock-idx="${idx}"]`);
    if (chip) {
      chip.classList.toggle('is-lit', card.classList.contains('is-checked'));
    }
    const checkedCount = document.querySelectorAll('.tcard.is-checked').length;
    const dockCount = document.getElementById('dockCount');
    if (dockCount) dockCount.textContent = checkedCount;
  }

  function toggleFaq(btn) {
    const item = btn.closest('.faq-item');
    if (!item) return;
    const wasOpen = item.classList.contains('is-open');
    document.querySelectorAll('.faq-item').forEach(el => el.classList.remove('is-open'));
    if (!wasOpen) {
      item.classList.add('is-open');
    }
  }
</script>

<?php include 'footer.php'; ?>
