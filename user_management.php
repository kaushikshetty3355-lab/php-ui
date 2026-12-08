<?php
require_once 'db.php';
require_login();
$pageTitle = 'User Management';
$users = db_all($conn, 'SELECT id, full_name, email FROM users ORDER BY id');
require 'header.php';
?>
<h3 class="mb-3">User Management</h3>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr><th>User ID</th><th>Full Name</th><th>Email</th><th class="text-end">Actions</th></tr>
            </thead>
            <tbody>
            <?php foreach ($users as $u): ?>
                <tr>
                    <td><?= (int)$u['id'] ?></td>
                    <td><?= e($u['full_name']) ?><?= (int)$u['id'] === (int)$_SESSION['user_id'] ? ' <span class="badge text-bg-secondary">You</span>' : '' ?></td>
                    <td><?= e($u['email']) ?></td>
                    <td class="text-end text-nowrap">
                        <a href="edit_user.php?id=<?= (int)$u['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                        <?php if ((int)$u['id'] === (int)$_SESSION['user_id']): ?>
                            <button class="btn btn-sm btn-danger" disabled title="You cannot delete your own account">Delete</button>
                        <?php else: ?>
                        <form action="delete_user.php" method="post" class="d-inline"
                              onsubmit="return confirm('Delete this user? This cannot be undone.');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require 'footer.php'; ?>
