<?php
require __DIR__ . '/bootstrap.php'; require_login();
$stmt = db()->prepare('SELECT title,score,feedback,assessed_at FROM assessments WHERE user_id = ? ORDER BY assessed_at DESC');
$stmt->execute([current_user()['id']]); $rows = $stmt->fetchAll();
page_header('My assessments');
if (!$rows) echo '<p>No assessment records are available yet. Your lecturer can add them through the approved administration process.</p>';
foreach ($rows as $row) {
 echo '<article class="panel"><h3>' . e($row['title']) . '</h3>';
 echo '<p><strong>Score:</strong> ' . e((string)$row['score']) . '</p><p>' . e($row['feedback']) . '</p>';
 echo '<small>' . e($row['assessed_at']) . '</small></article>';
}
page_footer();
