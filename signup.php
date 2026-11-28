<?php
$currentPage = 'signup';
$pageTitle = 'Create Your Free Account';
require_once __DIR__ . '/session_helper.php';
require_once __DIR__ . '/db.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header("Location: habits.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!verifyCsrfToken($token)) {
        $error = "Invalid session token. Please try again.";
    } else {
        $username = trim($_POST['username'] ?? '');
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($username) || empty($email) || empty($password)) {
            $error = "All fields are required.";
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = "Please enter a valid email address.";
        } elseif (strlen($password) < 6) {
            $error = "Password must be at least 6 characters long.";
        } else {
            // Check if email or username already exists
            $sql_check = "SELECT uid FROM users WHERE email = ? OR username = ?";
            $stmt_check = $conn->prepare($sql_check);
            $stmt_check->bind_param("ss", $email, $username);
            $stmt_check->execute();
            $stmt_check->store_result();

            if ($stmt_check->num_rows > 0) {
                $error = "An account with that email or username already exists.";
            } else {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $sql = "INSERT INTO users (username, email, password) VALUES (?, ?, ?)";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sss", $username, $email, $hashed_password);
                if ($stmt->execute()) {
                    setFlash('success', 'Account created successfully! Please sign in to begin tracking.');
                    header('Location: sign-in.php');
                    exit();
                } else {
                    $error = "Account creation failed. Please try again.";
                }
                $stmt->close();
            }
            $stmt_check->close();
        }
    }
}
$conn->close();
include 'header.php';
?>

<main class="container">
  <section class="hero" style="text-align: center; max-width: 560px; margin: 0 auto; padding-bottom: 24px;">
    <h1>
      Begin your <span class="serif gold">streak</span> <span class="serif violet">today.</span>
    </h1>
    <p class="muted" style="margin: 0 auto;">
      Create a free account to track routines, celebrate milestones, and build lasting consistency.
    </p>
  </section>

  <section class="card" style="max-width: 480px; margin: 0 auto; padding: 36px 32px;">
    <?php if (!empty($error)) : ?>
      <div class="alert alert-danger">
        <span class="alert-icon">⚠</span>
        <span><?php echo htmlspecialchars($error); ?></span>
      </div>
    <?php endif; ?>

    <form class="form" id="signupForm" action="signup.php" method="post">
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(getCsrfToken()); ?>">

      <div class="form-group">
        <label for="username">Username</label>
        <input id="username" name="username" type="text"
               required placeholder="Choose a username"
               value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
      </div>

      <div class="form-group">
        <label for="email">Email Address</label>
        <input id="email" name="email" type="email"
               required placeholder="name@example.com"
               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
      </div>

      <div class="form-group">
        <label for="password">Password (minimum 6 characters)</label>
        <input id="password" name="password" type="password"
               required placeholder="••••••••" minlength="6">
      </div>

      <div style="margin-top: 10px;">
        <button type="submit" class="btn primary" style="width: 100%; padding: 13px;">Create Free Account →</button>
      </div>

      <p style="margin-top: 20px; text-align: center; font-size: 0.9rem; color: var(--ink-3);">
        Already registered? <a href="sign-in.php" style="color: var(--violet); font-weight: 700;">Sign in here</a>
      </p>
    </form>
  </section>
</main>

<?php include 'footer.php'; ?>
