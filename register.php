<?php
require_once 'db.php';
if (is_logged_in()) { redirect('dashboard.php'); }
$pageTitle = 'Register';
$errors = [];
$name = $email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name     = trim($_POST['full_name'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    if ($name === '' || mb_strlen($name) > 100) { $errors[] = 'Full name is required (max 100 characters).'; }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) { $errors[] = 'Enter a valid email address.'; }
    if (strlen($password) < 6) { $errors[] = 'Password must be at least 6 characters.'; }
    if ($password !== $confirm) { $errors[] = 'Password and confirm password do not match.'; }

    if (!$errors && db_one($conn, 'SELECT id FROM users WHERE email = ?', 's', [$email])) {
        $errors[] = 'This email is already registered. Please log in.';
    }

    if (!$errors) {
        try {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            db_exec($conn, 'INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)', 'sss', [$name, $email, $hash]);
            set_flash('success', 'Registration successful! Please log in.');
            redirect('login.php');
        } catch (mysqli_sql_exception $ex) {
            $errors[] = ($ex->getCode() == 1062) ? 'This email is already registered.' : 'Could not register. Please try again.';
        }
    }
}
require 'header.php';
?>
<div class="form-card">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h3 class="mb-3 text-center">Create Account</h3>
            <?php foreach ($errors as $err): ?>
                <div class="alert alert-danger py-2"><?= e($err) ?></div>
            <?php endforeach; ?>
            <form method="post" novalidate>
                <?= csrf_field() ?>
                <div class="mb-3">
                    <label class="form-label" for="full_name">Full Name</label>
                    <input type="text" class="form-control" id="full_name" name="full_name" value="<?= e($name) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?= e($email) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" class="form-control" id="password" name="password" minlength="6" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="confirm_password">Confirm Password</label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Register</button>
            </form>
            <p class="text-center mt-3 mb-0">Already have an account? <a href="login.php">Login</a></p>
        </div>
    </div>
</div>
<?php require 'footer.php'; ?>
