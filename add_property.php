<?php
require_once 'db.php';
require_login();
$pageTitle = 'Add Property';
$errors = [];
$v = ['property_name' => '', 'location' => '', 'price' => '', 'property_type' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach ($v as $k => $_) { $v[$k] = trim($_POST[$k] ?? ''); }
    $errors = validate_property($v);
    $path = null;
    if (!$errors) {
        $path = save_image($_FILES['image'] ?? null, $errors, true);
    } else {
        if (empty($_FILES['image']) || $_FILES['image']['error'] === UPLOAD_ERR_NO_FILE) {
            $errors[] = 'Please upload a property image.';
        }
    }
    if (!$errors && $path) {
        try {
            db_exec($conn,
                'INSERT INTO properties (user_id, property_name, location, price, property_type, image) VALUES (?, ?, ?, ?, ?, ?)',
                'issdss',
                [$_SESSION['user_id'], $v['property_name'], $v['location'], (float)$v['price'], $v['property_type'], $path]);
            set_flash('success', 'Property added successfully.');
            redirect('dashboard.php');
        } catch (mysqli_sql_exception $ex) {
            delete_image($path);
            $errors[] = 'Could not save the property. Please try again.';
        }
    }
}
require 'header.php';
?>
<div class="form-card-wide">
    <div class="card shadow-sm">
        <div class="card-body p-4">
            <h3 class="mb-3">Add Property</h3>
            <?php foreach ($errors as $err): ?>
                <div class="alert alert-danger py-2"><?= e($err) ?></div>
            <?php endforeach; ?>
            <form method="post" enctype="multipart/form-data" novalidate>
                <?= csrf_field() ?>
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
                <div class="mb-4">
                    <label class="form-label" for="image">Upload Property Image</label>
                    <input type="file" class="form-control" id="image" name="image" accept="image/jpeg,image/png,image/webp,image/gif" required>
                    <div class="form-text">JPG, PNG, WEBP or GIF &middot; max 2 MB.</div>
                </div>
                <button type="submit" class="btn btn-primary">Save Property</button>
                <a href="dashboard.php" class="btn btn-outline-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
<?php require 'footer.php'; ?>
