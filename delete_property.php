<?php
require_once 'db.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { redirect('manage_properties.php'); }
csrf_check();

$id = (int)($_POST['id'] ?? 0);
$property = $id > 0 ? db_one($conn, 'SELECT id, image FROM properties WHERE id = ?', 'i', [$id]) : null;

if ($property) {
    db_exec($conn, 'DELETE FROM properties WHERE id = ?', 'i', [$id]);
    delete_image($property['image']);
    set_flash('success', 'Property deleted successfully.');
} else {
    set_flash('danger', 'Property not found.');
}
redirect('manage_properties.php');
