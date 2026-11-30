<?php
require_once __DIR__ . '/includes/functions.php';
$pdo = db();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_login();
    if (!csrf_ok()) {
        flash('error', 'Your session expired. Please refresh and try again.');
        redirect('community.php');
    }
    if (($_POST['action'] ?? '') === 'post') {
        $title = trim($_POST['title'] ?? '');
        $body = trim($_POST['body'] ?? '');
        if (mb_strlen($title) < 4 || mb_strlen($title) > 160 || mb_strlen($body) < 10 || mb_strlen($body) > 4000) {
            flash('error', 'Give your post a title (4–160 characters) and a message (10–4,000 characters).');
        } else {
            $stmt = $pdo->prepare('INSERT INTO community_posts (user_id, title, body) VALUES (?, ?, ?)');
            $stmt->execute([$_SESSION['user_id'], $title, $body]);
            flash('success', 'Your conversation has been shared with the community.');
        }
        redirect('community.php');
    }
    if (($_POST['action'] ?? '') === 'comment') {
        $postId = filter_input(INPUT_POST, 'post_id', FILTER_VALIDATE_INT);
        $body = trim($_POST['body'] ?? '');
        if ($postId && mb_strlen($body) >= 2 && mb_strlen($body) <= 2000) {
            $stmt = $pdo->prepare('INSERT INTO community_comments (post_id, user_id, body) SELECT id, ?, ? FROM community_posts WHERE id = ?');
            $stmt->execute([$_SESSION['user_id'], $body, $postId]);
            flash('success', 'Your reply has been added.');
        } else {
            flash('error', 'Replies must be between 2 and 2,000 characters.');
        }
        redirect('community.php');
    }
}
$posts = $pdo->query('SELECT p.*, u.full_name, u.district, COUNT(c.id) AS reply_count FROM community_posts p JOIN users u ON u.id = p.user_id LEFT JOIN community_comments c ON c.post_id = p.id GROUP BY p.id ORDER BY p.created_at DESC LIMIT 50')->fetchAll();
$commentQuery = $pdo->prepare('SELECT c.*, u.full_name FROM community_comments c JOIN users u ON u.id = c.user_id WHERE c.post_id = ? ORDER BY c.created_at LIMIT 30');
$pageTitle = 'Community';
require __DIR__ . '/includes/header.php';
?>
<section class="page-intro"><span class="eyebrow dark">LOCAL KNOWLEDGE. SHARED PROGRESS.</span><h1>Community board</h1><p>Ask a question, share a useful idea, or learn from people moving their communities forward.</p></section>
<section class="community-layout">
  <aside class="community-compose card"><span class="eyebrow dark">START A CONVERSATION</span><h2>Your voice belongs here.</h2><p>Keep it respectful, useful, and welcoming to members from every district.</p>
    <?php if (is_logged_in()): ?><form method="post"><?= csrf_field() ?><input type="hidden" name="action" value="post"><label for="post-title">Topic</label><input id="post-title" name="title" maxlength="160" placeholder="What would you like to discuss?" required><label for="post-body">Your message</label><textarea id="post-body" name="body" rows="5" maxlength="4000" required></textarea><button class="btn btn-primary" type="submit">Share with community →</button></form>
    <?php else: ?><p><a class="btn btn-primary" href="login.php">Sign in to join the conversation</a></p><?php endif; ?>
  </aside>
  <div class="community-feed">
    <?php if (!$posts): ?><article class="empty-state"><span>◎</span><h2>Be the first to speak up</h2><p>Start a conversation and bring your community into the room.</p></article><?php endif; ?>
    <?php foreach ($posts as $post): ?>
      <article class="post-card"><div class="post-author"><span class="post-avatar"><?= e(strtoupper(substr($post['full_name'], 0, 1))) ?></span><span><b><?= e($post['full_name']) ?></b><small><?= e($post['district']) ?> · <?= e(date('j M Y, g:i A', strtotime($post['created_at']))) ?></small></span></div><h2><?= e($post['title']) ?></h2><p><?= nl2br(e($post['body'])) ?></p>
        <?php $commentQuery->execute([$post['id']]); $comments = $commentQuery->fetchAll(); ?>
        <?php if ($comments): ?><div class="comment-list"><?php foreach ($comments as $comment): ?><div class="comment"><b><?= e($comment['full_name']) ?></b><p><?= nl2br(e($comment['body'])) ?></p></div><?php endforeach; ?></div><?php endif; ?>
        <?php if (is_logged_in()): ?><form method="post" class="reply-form"><?= csrf_field() ?><input type="hidden" name="action" value="comment"><input type="hidden" name="post_id" value="<?= (int)$post['id'] ?>"><label class="sr-only" for="reply-<?= (int)$post['id'] ?>">Write a reply</label><input id="reply-<?= (int)$post['id'] ?>" name="body" maxlength="2000" placeholder="Add a thoughtful reply..." required><button type="submit" aria-label="Post reply">↗</button></form><?php else: ?><small><a href="login.php">Sign in</a> to reply · <?= (int)$post['reply_count'] ?> replies</small><?php endif; ?>
      </article>
    <?php endforeach; ?>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
