<?php
require __DIR__ . '/bootstrap.php';
require_login();
$user = current_user();
$stmt = db()->prepare('SELECT COUNT(*) FROM portfolio_items WHERE user_id = ?');
$stmt->execute([$user['id']]); $portfolioCount = (int)$stmt->fetchColumn();
$stmt = db()->prepare('SELECT COUNT(*) FROM assessments WHERE user_id = ?');
$stmt->execute([$user['id']]); $assessmentCount = (int)$stmt->fetchColumn();
page_header('Welcome, ' . $user['name']);
?>
<section class="grid">
 <article><p class="eyebrow">PORTFOLIO ENTRIES</p><p class="metric"><?= $portfolioCount ?></p><a href="portfolio.php">View portfolio</a></article>
 <article><p class="eyebrow">ASSESSMENTS</p><p class="metric"><?= $assessmentCount ?></p><a href="assessments.php">View assessments</a></article>
</section>
<p>Use your portfolio to document projects, achievements and skills.</p>
<?php page_footer(); ?>
