<?php
require_once __DIR__ . '/includes/functions.php';
$resources = db()->query('SELECT * FROM resources ORDER BY category, title')->fetchAll();
$categories = [];
foreach ($resources as $resource) $categories[$resource['category']][] = $resource;
$pageTitle = 'Resources & learning';
require __DIR__ . '/includes/header.php';
?>
<section class="page-intro"><span class="eyebrow dark">A LITTLE KNOWLEDGE GOES A LONG WAY</span><h1>Resources & learning</h1><p>Explore practical guides, tools, and learning materials selected for communities across Sierra Leone.</p></section>
<section class="content-list resource-list">
  <?php if (!$resources): ?><article class="empty-state"><span>▤</span><h2>Your learning shelf is getting ready</h2><p>Our team is preparing practical resources. Please check back soon.</p></article><?php endif; ?>
  <?php foreach ($categories as $category => $items): ?>
    <div class="resource-group"><div class="resource-category"><span class="eyebrow dark">LEARNING COLLECTION</span><h2><?= e($category) ?></h2></div>
      <div class="resource-grid">
        <?php foreach ($items as $resource): ?>
          <article class="resource-card"><span class="resource-icon">▤</span><span class="service-number">SMA LEARNING RESOURCE</span><h3><?= e($resource['title']) ?></h3><p><?= e($resource['description']) ?></p><a href="<?= e($resource['resource_url']) ?>" target="_blank" rel="noopener noreferrer">Open resource <span>↗</span></a></article>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endforeach; ?>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
