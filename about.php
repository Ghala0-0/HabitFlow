<?php
$currentPage = 'about';
$pageTitle = 'The Philosophy of Consistency';
require_once __DIR__ . '/session_helper.php';

include 'header.php';
?>

<main class="container">
  <section class="hero" style="text-align: center; max-width: 760px; margin: 0 auto; padding-bottom: 32px;">
    <h1>
      The philosophy of <span class="serif gold">daily consistency.</span>
    </h1>
    <p class="muted" style="margin: 0 auto; font-size: 1.15rem;">
      We built HabitFlow because lasting personal transformation doesn't come from heroic bursts of effort. It comes from tiny, intentional actions repeated until they become second nature.
    </p>
  </section>

  <!-- Core Pillars -->
  <section class="grid" style="margin-top: 10px;">
    <article class="card-feature">
      <span class="ico ico--blue ico--lg" style="margin-bottom: 16px;"><svg><use href="#i-leaf"/></svg></span>
      <h3>Micro-Steps Over Giant Leaps</h3>
      <p>Research confirms that friction is the enemy of habit formation. By lowering the daily bar to an achievable milestone (8 glasses of water, 10 minutes of reading), consistency becomes effortless.</p>
    </article>

    <article class="card-feature">
      <span class="ico ico--gold ico--lg" style="margin-bottom: 16px;"><svg style="fill:url(#g-flame);stroke:none;"><use href="#i-flame"/></svg></span>
      <h3>The Streak Psychology</h3>
      <p>Seeing your consecutive days chain together provides tangible visual proof of who you are becoming. Don't break the chain, and momentum will carry you through on low-motivation days.</p>
    </article>

    <article class="card-feature">
      <span class="ico ico--pink ico--lg" style="margin-bottom: 16px;"><svg><use href="#i-shield"/></svg></span>
      <h3>Calm, Respectful Technology</h3>
      <p>No predatory algorithmic feeds, no intrusive advertising, no data harvesting. HabitFlow is an intentional sanctuary designed solely to support your routines in peace.</p>
    </article>
  </section>

  <!-- Project Team -->
  <section class="card" style="margin-top: 36px; padding: 36px;">
    <h3 style="font-size: 1.35rem; font-weight: 800; color: var(--ink); margin-bottom: 6px;">Project Team</h3>
    <p style="font-size: 0.92rem; color: var(--ink-3); margin-bottom: 20px;">CS2111 Final Project Group</p>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 18px;">
      <div style="background: #f8fafc; border: 1px solid var(--border); border-radius: var(--radius-md); padding: 18px;">
        <strong style="color: var(--cobalt); display: block; margin-bottom: 4px;">Ghala Bin Salim</strong>
        <p style="font-size: 0.88rem; color: var(--ink-2); margin: 0;">Frontend &amp; UI Design</p>
      </div>

      <div style="background: #f8fafc; border: 1px solid var(--border); border-radius: var(--radius-md); padding: 18px;">
        <strong style="color: var(--cobalt); display: block; margin-bottom: 4px;">Iqra Fatma</strong>
        <p style="font-size: 0.88rem; color: var(--ink-2); margin: 0;">Backend &amp; Database Architecture</p>
      </div>

      <div style="background: #f8fafc; border: 1px solid var(--border); border-radius: var(--radius-md); padding: 18px;">
        <strong style="color: var(--cobalt); display: block; margin-bottom: 4px;">Farh Bukhari</strong>
        <p style="font-size: 0.88rem; color: var(--ink-2); margin: 0;">JavaScript &amp; Interactivity</p>
      </div>
    </div>
  </section>

  <!-- Project & Technology Brief -->
  <section class="card" style="margin-top: 24px; padding: 36px;">
    <div style="margin-bottom: 20px;">
      <h3 style="font-size: 1.35rem; font-weight: 800; color: var(--ink);">Engineering Architecture</h3>
      <p style="font-size: 0.9rem; color: var(--ink-3); margin: 0;">Built for CS2111 Final Project with production-grade engineering</p>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 18px; margin-top: 20px;">
      <div style="background: #f8fafc; border: 1px solid var(--border); border-radius: var(--radius-md); padding: 18px;">
        <strong style="color: var(--cobalt); display: block; margin-bottom: 6px;">Frontend</strong>
        <p style="font-size: 0.88rem; color: var(--ink-2); margin: 0;">Semantic HTML5, CSS3 Custom Properties, Chart.js, and WCAG AA accessibility compliance.</p>
      </div>

      <div style="background: #f8fafc; border: 1px solid var(--border); border-radius: var(--radius-md); padding: 18px;">
        <strong style="color: var(--cobalt); display: block; margin-bottom: 6px;">Backend</strong>
        <p style="font-size: 0.88rem; color: var(--ink-2); margin: 0;">PHP 8.2 with parameterized MySQLi prepared statements, bcrypt hashing, and strict CSRF validation.</p>
      </div>

      <div style="background: #f8fafc; border: 1px solid var(--border); border-radius: var(--radius-md); padding: 18px;">
        <strong style="color: var(--cobalt); display: block; margin-bottom: 6px;">Database</strong>
        <p style="font-size: 0.88rem; color: var(--ink-2); margin: 0;">MariaDB with foreign key cascading deletes, composite unique daily deduplication, and safe upsert triggers.</p>
      </div>
    </div>
  </section>
</main>

<?php include 'footer.php'; ?>
