<?php
$currentPage = 'sign-in';
$pageTitle = 'Sign In';
require_once __DIR__ . '/session_helper.php';
require_once __DIR__ . '/db.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header("Location: habits.php");
    exit();
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $token = $_POST['csrf_token'] ?? '';
    if (!verifyCsrfToken($token)) {
        $error = "Invalid session token. Please refresh and try again.";
    } else {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $error = "Please enter both email and password.";
        } else {
            $sql = "SELECT uid, username, email, password FROM users WHERE email = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($row = $result->fetch_assoc()) {
                $authenticated = false;

                // Modern bcrypt/Argon2 check
                if (password_verify($password, $row['password'])) {
                    $authenticated = true;
                }
                // Backwards-compatible check for legacy SHA-1 users
                elseif (sha1($password) === $row['password']) {
                    $authenticated = true;
                    // Transparently upgrade legacy hash to modern password_hash
                    $new_hash = password_hash($password, PASSWORD_DEFAULT);
                    $upgrade_stmt = $conn->prepare("UPDATE users SET password = ? WHERE uid = ?");
                    $upgrade_stmt->bind_param("si", $new_hash, $row['uid']);
                    $upgrade_stmt->execute();
                    $upgrade_stmt->close();
                }

                if ($authenticated) {
                    $_SESSION['uid'] = $row['uid'];
                    $_SESSION['email'] = $row['email'];
                    $_SESSION['username'] = $row['username'];

                    setFlash('success', 'Welcome back, ' . htmlspecialchars($row['username']) . '! Ready for today\'s wins?');
                    header("Location: habits.php");
                    exit();
                } else {
                    $error = "Invalid email or password.";
                }
            } else {
                $error = "Invalid email or password.";
            }
            $stmt->close();
        }
    }
}
$conn->close();
include 'header.php';
?>

<main class="container">
  <section class="hero" style="text-align: center; max-width: 560px; margin: 0 auto; padding-bottom: 24px;">
    <h1>
      Sign in to <span class="serif violet">HabitFlow.</span>
    </h1>
    <p class="muted" style="margin: 0 auto;">
      Pick up right where you left off and keep your active streaks going.
    </p>
  </section>

  <section class="card" style="max-width: 480px; margin: 0 auto; padding: 36px 32px;">
    <?php if (!empty($error)) : ?>
      <div class="alert alert-danger">
        <span class="alert-icon">⚠</span>
        <span><?php echo htmlspecialchars($error); ?></span>
      </div>
    <?php endif; ?>

    <form class="form" id="loginForm" action="sign-in.php" method="post">
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars(getCsrfToken()); ?>">

      <div class="form-group">
        <label for="email">Email Address</label>
        <input id="email" name="email" type="email" placeholder="name@example.com" required
               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" placeholder="••••••••" required>
      </div>

      <div style="margin-top: 10px;">
        <button type="submit" class="btn primary" style="width: 100%; padding: 13px;">Sign In to Dashboard →</button>
      </div>

      <p style="margin-top: 20px; text-align: center; font-size: 0.9rem; color: var(--ink-3);">
        Don't have an account yet? <a href="signup.php" style="color: var(--violet); font-weight: 700;">Create free account</a>
      </p>
    </form>
  </section>
</main>

<?php include 'footer.php'; ?>
