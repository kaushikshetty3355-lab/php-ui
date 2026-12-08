<?php
require_once 'db.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('user_management.php'); }
csrf_check();

$id = (int)($_POST['id'] ?? 0);
if ($id === (int)$_SESSION['user_id']) {
    set_flash('warning', 'You cannot delete your own account while logged in.');
} elseif ($id > 0 && db_exec($conn, 'DELETE FROM users WHERE id = ?', 'i', [$id]) > 0) {
    set_flash('success', 'User deleted successfully.');
} else {
    set_flash('danger', 'User not found.');
}
redirect('user_management.php');
