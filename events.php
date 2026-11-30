<?php
require_once __DIR__ . '/includes/functions.php';
$pdo = db();
$message = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_login();
    if (!csrf_ok()) {
        $message = 'Your session expired. Refresh the page and try again.';
    } else {
        $eventId = filter_input(INPUT_POST, 'event_id', FILTER_VALIDATE_INT);
        if ($eventId) {
            $stmt = $pdo->prepare('INSERT IGNORE INTO event_rsvps (event_id, user_id) VALUES (?, ?)');
            $stmt->execute([$eventId, $_SESSION['user_id']]);
            flash('success', $stmt->rowCount() ? 'You are on the attendee list. See you there!' : 'You are already registered for this event.');
            redirect('events.php');
        }
    }
}
$sql = 'SELECT e.*, COUNT(DISTINCT r.id) AS attendees';
if (is_logged_in()) $sql .= ', MAX(r.user_id = ' . (int)$_SESSION['user_id'] . ') AS attending';
else $sql .= ', 0 AS attending';
$sql .= ' FROM events e LEFT JOIN event_rsvps r ON r.event_id = e.id WHERE e.event_date >= NOW() GROUP BY e.id ORDER BY e.event_date';
$events = $pdo->query($sql)->fetchAll();
$pageTitle = 'Events & workshops';
require __DIR__ . '/includes/header.php';
?>
<section class="page-intro"><span class="eyebrow dark">LEARN, CONNECT, TAKE PART</span><h1>Events & workshops</h1><p>Meet neighbours, build practical skills, and discover what is happening across the country.</p></section>
<?php if ($message): ?><div class="container"><div class="alert alert-error" role="alert"><?= e($message) ?></div></div><?php endif; ?>
<section class="content-list">
  <?php if (!$events): ?><article class="empty-state"><span>◷</span><h2>New dates are on the way</h2><p>Check back soon for community meetups, learning sessions, and workshops.</p></article><?php endif; ?>
  <?php foreach ($events as $event): $stamp = strtotime($event['event_date']); ?>
    <article class="event-card">
      <div class="date-tile"><b><?= e(date('d', $stamp)) ?></b><span><?= e(strtoupper(date('M', $stamp))) ?></span><small><?= e(date('Y', $stamp)) ?></small></div>
      <div class="event-copy"><span class="eyebrow dark"><?= e(date('l · g:i A', $stamp)) ?></span><h2><?= e($event['title']) ?></h2><p><?= nl2br(e($event['description'])) ?></p><span class="event-place">⌖ <?= e($event['location']) ?> <i>·</i> <?= (int)$event['attendees'] ?> attending</span></div>
      <div class="event-action">
        <?php if ($event['attending']): ?><span class="badge">You’re attending</span>
        <?php elseif (is_logged_in()): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="event_id" value="<?= (int)$event['id'] ?>"><button class="btn btn-primary" type="submit">Save my place →</button></form>
        <?php else: ?><a class="btn btn-outline" href="login.php">Sign in to join</a><?php endif; ?>
      </div>
    </article>
  <?php endforeach; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
