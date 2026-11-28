# HabitFlow

HabitFlow is a personal habit and streak tracking web application built with PHP, MariaDB/MySQL, and vanilla JavaScript. It helps you turn small daily intentions into lasting routines through one-tap check-ins, real-time consecutive streak tracking, and weekly progress analytics.

---

## Visual Tour

### Home Page
The landing page pairs a warm studio alabaster canvas with editorial typography, an interactive 3D phone preview, and our custom 3D mascot. Visitors can tap habits directly inside the phone preview to test the streak and milestone ring mechanics before signing up.

![HabitFlow Home Page](docs/screenshots/home.png)

### Habits Dashboard
Logged-in users manage all their routines from a clean card grid. Each habit displays its category icon, target goal, frequency, consecutive day streak, and today's status (`Done`, `Missed`, or `Pending`), along with quick category filters.

![HabitFlow Habits Dashboard](docs/screenshots/habits.png)

### Progress & Weekly Analytics
The Progress page aggregates your completed habits over the last 7 days into summary metric cards, a Chart.js completion velocity bar chart, and a chronological activity log.

![HabitFlow Progress Page](docs/screenshots/progress.png)

### Creating & Editing Habits
Focused, distraction-free forms make adding and updating routines straightforward on both desktop and mobile viewports.

| Add New Habit | Edit Habit |
| :---: | :---: |
| ![Add Habit Form](docs/screenshots/add-habit.png) | ![Edit Habit Form](docs/screenshots/edit-habit.png) |

### Authentication & About
Clean onboarding and account access paired with an overview of the project's consistency philosophy and architecture.

| Sign In | Sign Up |
| :---: | :---: |
| ![Sign In Page](docs/screenshots/signin.png) | ![Sign Up Page](docs/screenshots/signup.png) |

### About Page
![HabitFlow About Page](docs/screenshots/about.png)

---

## Key Features

- **Habit Management (CRUD):** Create, edit, and delete daily, weekday, weekly, or custom habits with notes and motivation reminders.
- **One-Tap Daily Logging:** Mark any habit as `Done` or `Missed` for today with instant visual feedback and idempotent database upserts (no duplicate entries per day).
- **Consecutive Streak Engine:** Server-side streak calculation reads your actual historical logs in MySQL to count consecutive completed days accurately.
- **Weekly Velocity Chart:** Single-query SQL aggregation powers a 7-day completion chart via Chart.js.
- **Responsive Design:** Adapts from wide desktop screens down to mobile viewports with a collapsible navigation menu.
- **Security Built In:**
  - Passwords hashed with `password_hash()` (bcrypt) with transparent auto-upgrade support for legacy accounts.
  - CSRF token protection on every form and state-changing POST endpoint.
  - Session authentication guards protecting all private routes (`habits.php`, `add-habit.php`, `edit-habit.php`, `progress.php`, `log-today.php`, `delete-habit.php`).
  - Parameterized MySQLi prepared statements throughout to prevent SQL injection.

---

## Tech Stack

- **Frontend:** Semantic HTML5, CSS3 Custom Properties, Google Fonts (`Plus Jakarta Sans` and `Newsreader`), custom inline SVG icon sprite, Chart.js
- **Backend:** PHP 8.2 (MySQLi prepared statements, session management, CSRF protection)
- **Database:** MariaDB / MySQL (`users`, `habits`, `progress` tables with foreign key cascades and composite unique constraints)

---

## Quick Start (Recommended)

1. Extract the `HabitFlow` folder anywhere on your computer.
2. Make sure XAMPP (or Laragon / PHP and MySQL) is installed.
3. Open a PowerShell terminal inside the extracted `HabitFlow` folder.
4. Open [RUN_PROJECT.txt](RUN_PROJECT.txt), copy the entire code block, paste it into PowerShell, and press **Enter**.

The script automatically locates PHP and MySQL, starts MariaDB if it is not running, imports `webhabit.sql` on first run, selects a free local port, opens your browser, and starts the server.

---

## Manual Setup (Alternative)

If you prefer to configure the environment manually:

1. Start **Apache** and **MySQL** from the XAMPP Control Panel.
2. Open phpMyAdmin (`http://localhost/phpmyadmin`) or the MySQL CLI and import `webhabit.sql`. It automatically creates the `webhabit` database and its tables.
3. Start the PHP development server from inside the `HabitFlow` directory:
   ```powershell
   php -S 127.0.0.1:8000
   ```
   *(If `php` is not in your Windows PATH, run `C:\xampp\php\php.exe -S 127.0.0.1:8000`)*
4. Open `http://127.0.0.1:8000/index.php` in your browser and create an account on the Sign Up page.

> **Note on Database Ports:** `db.php` automatically probes common local MySQL ports (`3306`, `3406`, `3307`) and caches the active port in your system temp directory, so it works out of the box even if your local MySQL runs on a non-default port.

---

## Project Structure

```text
HabitFlow/
├── assets/
│   ├── css/style.css          # Design tokens and responsive component styles
│   ├── img/                   # 3D mascot and graphic assets
│   └── js/                    # Chart.js setup and motivational quote helper
├── docs/screenshots/          # Application screenshots for documentation
├── about.php                  # Project philosophy and architecture overview
├── add-habit.php              # Create a new habit form
├── db.php                     # Auto-port database connection factory
├── delete-habit.php           # CSRF-protected POST habit deletion
├── edit-habit.php             # Edit existing habit details
├── footer.php                 # Shared footer and mobile nav toggle
├── habit_helper.php           # Consecutive streak calculation logic
├── habits.php                 # Main habit cards dashboard and category filters
├── header.php                 # Shared navigation, HUD counter, and SVG sprite
├── index.php                  # Landing page with interactive 3D phone preview
├── log-today.php              # Idempotent daily progress upsert endpoint
├── logout.php                 # Session teardown and cookie cleanup
├── progress.php               # 7-day analytics chart and activity log
├── RUN_PROJECT.txt            # One-shot PowerShell launch script
├── session_helper.php         # Session, auth guards, CSRF, and flash helpers
├── sign-in.php                # User authentication
├── signup.php                 # User registration
└── webhabit.sql               # Database schema, triggers, and seed data
```

---

## Authors (CS2111 Final Project)

- **Ghala Bin Salim** - Frontend & UI Design
- **Iqra Fatma** - Backend & Database Architecture
- **Farh Bukhari** - JavaScript & Interactivity

