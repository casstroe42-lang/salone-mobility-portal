<?php
require_once __DIR__ . '/includes/functions.php';
if (is_logged_in()) redirect('dashboard.php');

$errors = [];
$old = ['full_name' => '', 'username' => '', 'email' => '', 'district' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) {
        $errors[] = 'Your session expired. Please try again.';
    } else {
        $old['full_name'] = trim($_POST['full_name'] ?? '');
        $old['username']  = trim($_POST['username'] ?? '');
        $old['email']     = strtolower(trim($_POST['email'] ?? ''));
        $old['district']  = $_POST['district'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';

        if (mb_strlen($old['full_name']) < 3 || mb_strlen($old['full_name']) > 100) $errors[] = 'Enter your full name (3-100 characters).';
        if (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $old['username'])) $errors[] = 'Username must be 3-30 letters, numbers or underscores.';
        if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Enter a valid email address.';
        if (!in_array($old['district'], districts(), true)) $errors[] = 'Select your district.';
        if (strlen($password) < 8 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/\d/', $password))
            $errors[] = 'Password must be at least 8 characters and include a letter and a number.';
        if ($password !== $confirm) $errors[] = 'Passwords do not match.';

        if (!$errors) {
            $stmt = db()->prepare('SELECT 1 FROM users WHERE email = ? OR username = ?');
            $stmt->execute([$old['email'], $old['username']]);
            if ($stmt->fetch()) {
                $errors[] = 'That email or username is already registered.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);   // bcrypt, salted automatically
                db()->prepare('INSERT INTO users (full_name, username, email, district, password_hash) VALUES (?,?,?,?,?)')
                    ->execute([$old['full_name'], $old['username'], $old['email'], $old['district'], $hash]);
                flash('success', 'Account created successfully. You can now log in.');
                redirect('login.php');
            }
        }
    }
}

$pageTitle = 'Sign up';
require __DIR__ . '/includes/header.php';
?>
<section class="form-card">
  <h2>Create your account</h2>
  <p class="muted">All fields are required.</p>

  <?php if ($errors): ?>
    <div class="alert alert-error" role="alert"><ul><?php foreach ($errors as $err): ?><li><?= e($err) ?></li><?php endforeach; ?></ul></div>
  <?php endif; ?>

  <form method="post" action="signup.php" novalidate>
    <?= csrf_field() ?>
    <label for="full_name">Full name</label>
    <input type="text" id="full_name" name="full_name" value="<?= e($old['full_name']) ?>" autocomplete="name" required>

    <label for="username">Username</label>
    <input type="text" id="username" name="username" value="<?= e($old['username']) ?>" autocomplete="username" required>

    <label for="email">Email address</label>
    <input type="email" id="email" name="email" value="<?= e($old['email']) ?>" autocomplete="email" required>

    <label for="district">District</label>
    <select id="district" name="district" required>
      <option value="">Select your district</option>
      <?php foreach (districts() as $d): ?>
        <option value="<?= e($d) ?>" <?= $old['district'] === $d ? 'selected' : '' ?>><?= e($d) ?></option>
      <?php endforeach; ?>
    </select>

    <label for="password">Password</label>
    <input type="password" id="password" name="password" autocomplete="new-password" required>
    <small class="muted">At least 8 characters, with a letter and a number.</small>

    <label for="confirm_password">Confirm password</label>
    <input type="password" id="confirm_password" name="confirm_password" autocomplete="new-password" required>

    <button type="submit" class="btn btn-primary btn-block">Sign up</button>
  </form>
  <p class="switch">Already registered? <a href="login.php">Log in</a></p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
