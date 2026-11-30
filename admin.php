<?php
require_once __DIR__ . '/includes/functions.php';
require_admin();
$pdo = db();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_ok()) {
        flash('error', 'Your session expired. Refresh the page and try again.');
        redirect('admin.php');
    }
    $action = $_POST['action'] ?? '';
    if ($action === 'event') {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $date = trim($_POST['event_date'] ?? '');
        if ($title && $description && $location && $date && strtotime($date) > time()) {
            $stmt = $pdo->prepare('INSERT INTO events (title, description, location, event_date) VALUES (?, ?, ?, ?)');
            $stmt->execute([$title, $description, $location, date('Y-m-d H:i:s', strtotime($date))]);
            flash('success', 'The event has been published.');
        } else flash('error', 'Complete all event fields and choose a future date.');
    } elseif ($action === 'resource') {
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $url = trim($_POST['resource_url'] ?? '');
        if ($title && $description && $category && filter_var($url, FILTER_VALIDATE_URL) && in_array(strtolower((string)parse_url($url, PHP_URL_SCHEME)), ['http', 'https'], true)) {
            $stmt = $pdo->prepare('INSERT INTO resources (title, description, category, resource_url) VALUES (?, ?, ?, ?)');
            $stmt->execute([$title, $description, $category, $url]);
            flash('success', 'The learning resource has been published.');
        } else flash('error', 'Enter all resource details and a valid http or https link.');
    } elseif ($action === 'delete') {
        $allowed = ['events' => 'events', 'resources' => 'resources', 'posts' => 'community_posts'];
        $kind = $_POST['kind'] ?? '';
        $id = filter_input(INPUT_POST, 'item_id', FILTER_VALIDATE_INT);
        if (isset($allowed[$kind], $id)) {
            $stmt = $pdo->prepare('DELETE FROM ' . $allowed[$kind] . ' WHERE id = ?');
            $stmt->execute([$id]);
            flash('success', 'The selected item has been removed.');
        }
    } elseif ($action === 'role') {
        $userId = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);
        $role = $_POST['role'] ?? '';
        if ($userId && $userId !== (int)$_SESSION['user_id'] && in_array($role, ['admin', 'member'], true)) {
            $stmt = $pdo->prepare('UPDATE users SET role = ? WHERE id = ?');
            $stmt->execute([$role, $userId]);
            flash('success', 'Member access has been updated.');
        } else flash('error', 'You cannot change your own administrator access.');
    }
    redirect('admin.php');
}
$members = $pdo->query('SELECT id, full_name, username, email, district, role, created_at FROM users ORDER BY created_at DESC')->fetchAll();
$events = $pdo->query('SELECT id, title, event_date FROM events ORDER BY event_date DESC')->fetchAll();
$resources = $pdo->query('SELECT id, title, category FROM resources ORDER BY created_at DESC')->fetchAll();
$posts = $pdo->query('SELECT p.id, p.title, p.created_at, u.full_name FROM community_posts p JOIN users u ON u.id = p.user_id ORDER BY p.created_at DESC LIMIT 30')->fetchAll();
$pageTitle = 'Administration';
require __DIR__ . '/includes/header.php';
?>
<section class="page-intro admin-intro"><span class="eyebrow dark">SMA OPERATIONS</span><h1>Portal administration</h1><p>Publish community events and learning materials, support members, and keep the conversation welcoming.</p></section>
<section class="admin-wrap">
  <div class="admin-stat-row"><div class="admin-stat"><b><?= count($members) ?></b><span>Members</span></div><div class="admin-stat"><b><?= count($events) ?></b><span>Events</span></div><div class="admin-stat"><b><?= count($resources) ?></b><span>Resources</span></div><div class="admin-stat"><b><?= count($posts) ?></b><span>Recent posts</span></div></div>
  <div class="admin-grid">
    <section class="admin-panel"><span class="eyebrow dark">PUBLISH AN EVENT</span><h2>Events & workshops</h2><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="event"><label>Event title<input name="title" maxlength="160" required></label><label>About this event<textarea name="description" rows="3" required></textarea></label><label>Location<input name="location" maxlength="160" required></label><label>Date and time<input type="datetime-local" name="event_date" required></label><button class="btn btn-primary">Publish event</button></form></section>
    <section class="admin-panel"><span class="eyebrow dark">GROW THE LEARNING SHELF</span><h2>Add a resource</h2><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="resource"><label>Resource title<input name="title" maxlength="160" required></label><label>Short description<textarea name="description" rows="3" required></textarea></label><label>Collection<input name="category" maxlength="60" placeholder="Road safety, licensing..." required></label><label>Resource link<input type="url" name="resource_url" maxlength="500" placeholder="https://" required></label><button class="btn btn-primary">Publish resource</button></form></section>
  </div>
  <section class="admin-panel admin-table"><span class="eyebrow dark">MEMBER DIRECTORY</span><h2>Members & access</h2><div class="table-scroll"><table><thead><tr><th>Member</th><th>District</th><th>Joined</th><th>Access</th></tr></thead><tbody><?php foreach ($members as $member): ?><tr><td><b><?= e($member['full_name']) ?></b><small><?= e($member['email']) ?></small></td><td><?= e($member['district']) ?></td><td><?= e(date('j M Y', strtotime($member['created_at']))) ?></td><td><?php if ((int)$member['id'] === (int)$_SESSION['user_id']): ?><span class="badge">Administrator (you)</span><?php else: ?><form method="post" class="role-form"><?= csrf_field() ?><input type="hidden" name="action" value="role"><input type="hidden" name="user_id" value="<?= (int)$member['id'] ?>"><select name="role" aria-label="Access for <?= e($member['full_name']) ?>"><option value="member" <?= $member['role'] === 'member' ? 'selected' : '' ?>>Member</option><option value="admin" <?= $member['role'] === 'admin' ? 'selected' : '' ?>>Administrator</option></select><button class="btn btn-outline" type="submit">Save</button></form><?php endif; ?></td></tr><?php endforeach; ?></tbody></table></div></section>
  <div class="admin-grid">
    <section class="admin-panel"><span class="eyebrow dark">EVENT CALENDAR</span><h2>Manage events</h2><?php if (!$events): ?><p class="muted">No events yet.</p><?php endif; ?><?php foreach ($events as $event): ?><div class="manage-row"><span><b><?= e($event['title']) ?></b><small><?= e(date('j M Y', strtotime($event['event_date']))) ?></small></span><form method="post" onsubmit="return confirm('Remove this event and its RSVPs?')"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="kind" value="events"><input type="hidden" name="item_id" value="<?= (int)$event['id'] ?>"><button class="text-danger">Remove</button></form></div><?php endforeach; ?></section>
    <section class="admin-panel"><span class="eyebrow dark">LEARNING LIBRARY</span><h2>Manage resources</h2><?php if (!$resources): ?><p class="muted">No resources yet.</p><?php endif; ?><?php foreach ($resources as $resource): ?><div class="manage-row"><span><b><?= e($resource['title']) ?></b><small><?= e($resource['category']) ?></small></span><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="kind" value="resources"><input type="hidden" name="item_id" value="<?= (int)$resource['id'] ?>"><button class="text-danger">Remove</button></form></div><?php endforeach; ?></section>
  </div>
  <section class="admin-panel admin-table"><span class="eyebrow dark">COMMUNITY CARE</span><h2>Moderate recent conversations</h2><?php if (!$posts): ?><p class="muted">No posts to moderate.</p><?php endif; ?><?php foreach ($posts as $post): ?><div class="manage-row"><span><b><?= e($post['title']) ?></b><small>By <?= e($post['full_name']) ?> · <?= e(date('j M Y', strtotime($post['created_at']))) ?></small></span><form method="post" onsubmit="return confirm('Remove this conversation and its replies?')"><?= csrf_field() ?><input type="hidden" name="action" value="delete"><input type="hidden" name="kind" value="posts"><input type="hidden" name="item_id" value="<?= (int)$post['id'] ?>"><button class="text-danger">Remove</button></form></div><?php endforeach; ?></section>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
