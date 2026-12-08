<?php
require_once 'db.php';
if (is_logged_in()) { redirect('dashboard.php'); }
$pageTitle = 'Login';
$error = '';
$email = '';

if (isset($_GET['logged_out'])) {
    set_flash('info', 'You have been logged out.');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Please enter both email and password.';
    } else {
        $user = db_one($conn, 'SELECT id, full_name, password FROM users WHERE email = ?', 's', [$email]);
        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id']   = (int)$user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            redirect('dashboard.php');
        }
        $error = 'Invalid email or password.';
    }
}
require 'header.php';
?>
<div class="form-card">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h3 class="mb-3 text-center">Login</h3>
            <?php if ($error): ?>
                <div class="alert alert-danger py-2"><?= e($error) ?></div>
            <?php endif; ?>
            <form method="post" novalidate>
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?= e($email) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>
            <p class="text-center mt-3 mb-0">New here? <a href="register.php">Create an account</a></p>
        </div>
    </div>
</div>
<?php require 'footer.php'; ?>
