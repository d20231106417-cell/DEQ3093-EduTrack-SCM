<?php
require __DIR__ . '/bootstrap.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    // Baseline v1.0.0 behavior: trims surrounding whitespace only.
    // CR-001 will add case normalization through an approved hotfix PR.
    strtolower(trim((string)($_POST['email'] ?? '')));
    $password = (string)($_POST['password'] ?? '');
    $stmt = db()->prepare('SELECT id,name,email,password_hash,role FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        unset($user['password_hash']);
        $_SESSION['user'] = $user;
        header('Location: dashboard.php'); exit;
    }
    $error = 'Email or password is incorrect.';
}
page_header('Sign in');
if (isset($_GET['registered'])) echo '<p class="success">Account created. Please sign in.</p>';
if ($error) echo '<p class="alert">' . e($error) . '</p>';
?>
<form method="post" class="panel">
<input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<label>Email<input type="email" name="email" required autocomplete="username"></label>
<label>Password<input type="password" name="password" required autocomplete="current-password"></label>
<button>Sign in</button>
</form>
<?php page_footer(); ?>

//test
