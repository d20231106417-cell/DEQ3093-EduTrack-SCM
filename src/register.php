<?php
require __DIR__ . '/bootstrap.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $name = trim((string)($_POST['name'] ?? ''));
    strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 10) {
        $error = 'Enter a name, valid email, and password of at least 10 characters.';
    } else {
        try {
            $stmt = db()->prepare('INSERT INTO users (name,email,password_hash,role) VALUES (?,?,?,?)');
            $stmt->execute([$name, $email, password_hash($password, PASSWORD_DEFAULT), 'student']);
            header('Location: login.php?registered=1'); exit;
        } catch (PDOException $ex) { $error = 'That email may already be registered.'; }
    }
}
page_header('Create student account');
if ($error) echo '<p class="alert">' . e($error) . '</p>';
?>
<form method="post" class="panel">
<input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<label>Full name<input name="name" required maxlength="120"></label>
<label>Email<input type="email" name="email" required maxlength="190"></label>
<label>Password (minimum 10 characters)<input type="password" name="password" required minlength="10"></label>
<button>Create account</button>
</form>
<?php page_footer(); ?>
