<?php
require_once __DIR__ . '/includes/functions.php';
require_login();

$stmt = db()->prepare('SELECT full_name, username, email, district, created_at FROM users WHERE id = ?');
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();
if (!$user) { session_destroy(); redirect('login.php'); }   // account removed

$hour = (int)date('G');
$greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
$firstName = explode(' ', $user['full_name'])[0];
$prev = $_SESSION['previous_login'] ?? null;
$pdo = db();
$eventCount = (int)$pdo->query('SELECT COUNT(*) FROM events WHERE event_date >= NOW()')->fetchColumn();
$postCount = (int)$pdo->query('SELECT COUNT(*) FROM community_posts')->fetchColumn();

$pageTitle = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>
<section class="welcome">
  <h2><?= $greeting ?>, <?= e($firstName) ?>!</h2>
  <p>You are signed in to the <?= e(ORG_NAME) ?> <?= e(ORG_TAGLINE) ?>.</p>
</section>

<section class="cards four">
  <article class="card stat"><span class="label">Username</span><strong>@<?= e($user['username']) ?></strong></article>
  <article class="card stat"><span class="label">District</span><strong><?= e($user['district']) ?></strong></article>
  <article class="card stat"><span class="label">Member since</span><strong><?= e(date('j M Y', strtotime($user['created_at']))) ?></strong></article>
  <article class="card stat"><span class="label">Last login</span><strong><?= $prev ? e(date('j M Y, H:i', strtotime($prev))) : 'First visit' ?></strong></article>
</section>

<section class="dashboard-tools">
  <div class="section-heading compact"><div><span class="eyebrow dark">YOUR SMA SPACE</span><h2>Your community hub.</h2></div><p>Events, useful learning, and local voices, all in one place.</p></div>
  <div class="portal-links">
    <a class="portal-link" href="events.php"><span class="portal-symbol">◷</span><span><b>Events & workshops</b><small><?= $eventCount ?> upcoming opportunities</small></span><i>→</i></a>
    <a class="portal-link" href="resources.php"><span class="portal-symbol">▤</span><span><b>Resources & learning</b><small>Guides and practical materials</small></span><i>→</i></a>
    <a class="portal-link" href="community.php"><span class="portal-symbol">◎</span><span><b>Community board</b><small><?= $postCount ?> conversations started</small></span><i>→</i></a>
    <?php if (is_admin()): ?><a class="portal-link admin-link" href="admin.php"><span class="portal-symbol">⚙</span><span><b>Administration</b><small>Manage members and portal content</small></span><i>→</i></a><?php endif; ?>
  </div>
</section>

<section class="card profile">
  <h3>Your profile</h3>
  <dl>
    <dt>Full name</dt><dd><?= e($user['full_name']) ?></dd>
    <dt>Email</dt><dd><?= e($user['email']) ?></dd>
    <dt>District</dt><dd><?= e($user['district']) ?></dd>
    <dt>Account status</dt><dd><span class="badge">Active</span></dd>
  </dl>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
