<?php
require_once 'db.php';
require_login();
$pageTitle = 'Manage Properties';
$properties = db_all($conn, 'SELECT id, property_name, location, price, property_type FROM properties ORDER BY id DESC');
require 'header.php';
?>
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3 gap-2">
    <h3 class="mb-0">Manage Properties</h3>
    <div class="d-flex flex-wrap gap-2">
        <a href="add_property.php" class="btn btn-primary btn-sm"><i class="bi bi-plus-circle"></i> Add Property</a>
        <a href="export_excel.php" class="btn btn-success btn-sm"><i class="bi bi-file-earmark-excel"></i> Excel</a>
        <a href="export_pdf.php" class="btn btn-danger btn-sm"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
    </div>
</div>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle mb-0">
            <thead class="table-dark">
                <tr>
                    <th>ID</th><th>Property Name</th><th>Location</th><th>Price</th><th>Property Type</th><th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php if (!$properties): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">No properties found.</td></tr>
            <?php endif; ?>
            <?php foreach ($properties as $p): ?>
                <tr>
                    <td><?= (int)$p['id'] ?></td>
                    <td><?= e($p['property_name']) ?></td>
                    <td><?= e($p['location']) ?></td>
                    <td><?= e(format_price($p['price'])) ?></td>
                    <td><?= e($p['property_type']) ?></td>
                    <td class="text-end text-nowrap">
                        <a href="edit_property.php?id=<?= (int)$p['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                        <form action="delete_property.php" method="post" class="d-inline"
                              onsubmit="return confirm('Delete this property and its image? This cannot be undone.');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require 'footer.php'; ?>
