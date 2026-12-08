<?php
require_once 'db.php';
require_login();
$pageTitle = 'Edit Property';
$id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);
$property = $id > 0 ? db_one($conn, 'SELECT * FROM properties WHERE id = ?', 'i', [$id]) : null;
if (!$property) {
    set_flash('danger', 'Property not found.');
    redirect('manage_properties.php');
}

$errors = [];
$v = [
    'property_name' => $property['property_name'],
    'location'      => $property['location'],
    'price'         => $property['price'],
    'property_type' => $property['property_type'],
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach ($v as $k => $_) { $v[$k] = trim($_POST[$k] ?? ''); }
    $errors = validate_property($v);
    $newPath = null;
    if (!$errors) {
        $newPath = save_image($_FILES['image'] ?? null, $errors, false);
    }
    if (!$errors) {
        $image = $newPath ?: $property['image'];
        try {
            db_exec($conn,
                'UPDATE properties SET property_name = ?, location = ?, price = ?, property_type = ?, image = ? WHERE id = ?',
                'ssdssi',
                [$v['property_name'], $v['location'], (float)$v['price'], $v['property_type'], $image, $id]);
            if ($newPath) { delete_image($property['image']); }
            set_flash('success', 'Property updated successfully.');
            redirect('manage_properties.php');
        } catch (mysqli_sql_exception $ex) {
            if ($newPath) { delete_image($newPath); }
            $errors[] = 'Could not update the property. Please try again.';
        }
    }
}
require 'header.php';
?>
<div class="form-card-wide">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h3 class="mb-3">Edit Property #<?= (int)$id ?></h3>
            <?php foreach ($errors as $err): ?>
                <div class="alert alert-danger py-2"><?= e($err) ?></div>
            <?php endforeach; ?>
            <form method="post" enctype="multipart/form-data" novalidate>
                <?= csrf_field() ?>
                <input type="hidden" name="id" value="<?= (int)$id ?>">
                <div class="mb-3">
                    <label class="form-label" for="property_name">Property Name</label>
                    <input type="text" class="form-control" id="property_name" name="property_name" value="<?= e($v['property_name']) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="location">Location</label>
                    <input type="text" class="form-control" id="location" name="location" value="<?= e($v['location']) ?>" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="price">Price (₹)</label>
                        <input type="number" step="0.01" min="0.01" class="form-control" id="price" name="price" value="<?= e($v['price']) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label" for="property_type">Property Type</label>
                        <select class="form-select" id="property_type" name="property_type" required>
                            <option value="">-- Select type --</option>
                            <?php foreach (property_types() as $t): ?>
                                <option value="<?= e($t) ?>" <?= $v['property_type'] === $t ? 'selected' : '' ?>><?= e($t) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label d-block">Current Image</label>
                    <img src="<?= e($property['image']) ?>" class="edit-preview img-thumbnail" alt="Current image"
                         onerror="this.onerror=null;this.src='assets/img/placeholder.svg';">
                </div>
                <div class="mb-4">
                    <label class="form-label" for="image">Replace Image (optional)</label>
                    <input type="file" class="form-control" id="image" name="image" accept="image/jpeg,image/png,image/webp,image/gif">
                    <div class="form-text">Leave empty to keep the current image.</div>
                </div>
                <button type="submit" class="btn btn-primary">Update Property</button>
                <a href="manage_properties.php" class="btn btn-outline-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
<?php require 'footer.php'; ?>
