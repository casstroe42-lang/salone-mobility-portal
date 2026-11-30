<?php
require_once __DIR__ . '/includes/functions.php';
if (is_logged_in()) redirect('dashboard.php');

const MAX_ATTEMPTS = 5;
const LOCK_SECONDS = 60;

$error = null;
$identity = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $locked = ($_SESSION['lock_until'] ?? 0) > time();
    if (!csrf_ok()) {
        $error = 'Your session expired. Please try again.';
    } elseif ($locked) {
        $error = 'Too many failed attempts. Please wait a minute and try again.';
    } else {
        $identity = trim($_POST['identity'] ?? '');
        $password = $_POST['password'] ?? '';

        $stmt = db()->prepare('SELECT * FROM users WHERE email = ? OR username = ? LIMIT 1');
        $stmt->execute([strtolower($identity), $identity]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);                 // prevents session fixation
            unset($_SESSION['attempts'], $_SESSION['lock_until']);
            $_SESSION['user_id']        = (int)$user['id'];
            $_SESSION['role']           = $user['role'] ?? 'member';
            $_SESSION['previous_login'] = $user['last_login'];
            db()->prepare('UPDATE users SET last_login = NOW() WHERE id = ?')->execute([$user['id']]);

            if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
                db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?')
                    ->execute([password_hash($password, PASSWORD_DEFAULT), $user['id']]);
            }
            redirect('dashboard.php');
        }

        $_SESSION['attempts'] = ($_SESSION['attempts'] ?? 0) + 1;
        if ($_SESSION['attempts'] >= MAX_ATTEMPTS) {
            $_SESSION['lock_until'] = time() + LOCK_SECONDS;
            $_SESSION['attempts'] = 0;
        }
        $error = 'Incorrect username/email or password.';   // same message for both cases
    }
}

$pageTitle = 'Log in';
require __DIR__ . '/includes/header.php';
?>
<section class="form-card">
  <h2>Log in</h2>
  <p class="muted">Welcome back. Enter your details to continue.</p>

  <?php if ($error): ?><div class="alert alert-error" role="alert"><?= e($error) ?></div><?php endif; ?>

  <form method="post" action="login.php" novalidate>
    <?= csrf_field() ?>
    <label for="identity">Username or email</label>
    <input type="text" id="identity" name="identity" value="<?= e($identity) ?>" autocomplete="username" required autofocus>

    <label for="password">Password</label>
    <input type="password" id="password" name="password" autocomplete="current-password" required>

    <button type="submit" class="btn btn-primary btn-block">Log in</button>
  </form>
  <p class="switch">New here? <a href="signup.php">Create an account</a></p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
