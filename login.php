<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/config/database.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare('SELECT id, name, email, password, role FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_role'] = $user['role'];
        header('Location: index.php');
        exit;
    }
    $error = 'Incorrect email or password.';
}
$pageTitle = 'Login';
require __DIR__ . '/includes/header.php';
?>
<section class="panel narrow">
<h1>Login</h1>
<?php if (isset($_GET['registered'])): ?><p class="success">Account created. You can now log in.</p><?php endif; ?>
<?php if ($error): ?><p class="alert"><?= e($error) ?></p><?php endif; ?>
<form method="post">
<input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
<label>Email<input type="email" name="email" required></label>
<label>Password<input type="password" name="password" required></label>
<button class="button" type="submit">Login</button>
</form>
<p>No account? <a href="register.php">Register</a></p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
