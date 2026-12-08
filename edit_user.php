<?php
require_once 'db.php';
require_login();
$pageTitle = 'Edit User';
$id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
$user = $id > 0 ? db_one($conn, 'SELECT id, full_name, email FROM users WHERE id = ?', 'i', [$id]) : null;
if (!$user) {
    set_flash('danger', 'User not found.');
    redirect('user_management.php');
}

$errors = [];
$name  = $user['full_name'];
$email = $user['email'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $name  = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');

    if ($name === '' || mb_strlen($name) > 100) { $errors[] = 'Full name is required (max 100 characters).'; }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) { $errors[] = 'Enter a valid email address.'; }
    if (!$errors && db_one($conn, 'SELECT id FROM users WHERE email = ? AND id <> ?', 'si', [$email, $id])) {
        $errors[] = 'That email is already used by another user.';
    }
    if (!$errors) {
        try {
            db_exec($conn, 'UPDATE users SET full_name = ?, email = ? WHERE id = ?', 'ssi', [$name, $email, $id]);
            if ($id === (int)$_SESSION['user_id']) { $_SESSION['user_name'] = $name; }
            set_flash('success', 'User updated successfully.');
            redirect('user_management.php');
        } catch (mysqli_sql_exception $ex) {
            $errors[] = ($ex->getCode() == 1062) ? 'That email is already used by another user.' : 'Could not update the user.';
        }
    }
}
require 'header.php';
?>
<div class="form-card">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h3 class="mb-3">Edit User #<?= (int)$id ?></h3>
            <?php foreach ($errors as $err): ?>
                <div class="alert alert-danger py-2"><?= e($err) ?></div>
            <?php endforeach; ?>
            <form method="post" novalidate>
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int)$id ?>">
                <div class="mb-3">
                    <label class="form-label" for="full_name">Full Name</label>
                    <input type="text" class="form-control" id="full_name" name="full_name" value="<?= e($name) ?>" required>
                </div>
                <div class="mb-4">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?= e($email) ?>" required>
                </div>
                <button type="submit" class="btn btn-primary">Update User</button>
                <a href="user_management.php" class="btn btn-outline-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
<?php require 'footer.php'; ?>
