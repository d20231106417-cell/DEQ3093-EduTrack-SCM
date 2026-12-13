
<?php
require __DIR__ . '/bootstrap.php';
require_login();

$user = current_user();
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $title = trim((string)($_POST['title'] ?? ''));
    $description = trim((string)($_POST['description'] ?? ''));

    if ($title !== '' && $description !== '') {
        $stmt = db()->prepare('INSERT INTO portfolio_items (user_id,title,description) VALUES (?,?,?)');
        $stmt->execute([$user['id'], $title, $description]);
        $message = 'Portfolio entry saved.';
    } else {
        $message = 'Complete both fields.';
    }
}

$stmt = db()->prepare('SELECT title,description,created_at FROM portfolio_items WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$user['id']]);
$items = $stmt->fetchAll();

page_header('My portfolio');

if ($message) {
    echo '<p class="success">' . e($message) . '</p>';
}
?>

<button type="button" onclick="window.print()" class="print-btn">
    Print / Save as PDF
</button>

<form method="post" class="panel">
    <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <label>Entry title
        <input name="title" maxlength="160" required>
    </label>
    <label>Description
        <textarea name="description" rows="4" required></textarea>
    </label>
    <button>Add portfolio entry</button>
</form>

<h2>Saved entries</h2>

<?php foreach ($items as $item): ?>
    <article class="panel">
        <h3><?= e($item['title']) ?></h3>
        <p><?= nl2br(e($item['description'])) ?></p>
        <small><?= e($item['created_at']) ?></small>
    </article>
<?php endforeach; ?>

<?php
if (!$items) {
    echo '<p>No entries yet.</p>';
}
page_footer();
?>
