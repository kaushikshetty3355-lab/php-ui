<?php
require_once 'db.php';
require_login();
$pageTitle = 'Dashboard';
$properties = db_all($conn,
    'SELECT p.*, u.full_name FROM properties p LEFT JOIN users u ON u.id = p.user_id ORDER BY p.created_at DESC, p.id DESC');
require 'header.php';
?>
<div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-center mb-4 gap-3">
    <div>
        <h2 class="mb-0">Welcome, <?= e($_SESSION['user_name']) ?>!</h2>
        <p class="text-muted mb-0">Browse and manage all property listings.</p>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="add_property.php" class="btn btn-primary"><i class="bi bi-plus-circle"></i> Add Property</a>
        <a href="manage_properties.php" class="btn btn-secondary"><i class="bi bi-table"></i> Manage Properties</a>
        <a href="user_management.php" class="btn btn-dark"><i class="bi bi-people"></i> User Management</a>
        <a href="export_excel.php" class="btn btn-success"><i class="bi bi-file-earmark-excel"></i> Excel</a>
        <a href="export_pdf.php" class="btn btn-danger"><i class="bi bi-file-earmark-pdf"></i> PDF</a>
    </div>
</div>

<?php if (!$properties): ?>
    <div class="alert alert-info">No properties listed yet. <a href="add_property.php" class="alert-link">Add the first one</a>.</div>
<?php else: ?>
<div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
    <?php foreach ($properties as $p): ?>
    <div class="col">
        <div class="card h-100 shadow-sm property-card">
            <img src="<?= e($p['image']) ?>" class="card-img-top property-img" alt="<?= e($p['property_name']) ?>"
                 onerror="this.onerror=null;this.src='assets/img/placeholder.svg';">
            <div class="card-body">
                <span class="badge text-bg-primary mb-2"><?= e($p['property_type']) ?></span>
                <h5 class="card-title"><?= e($p['property_name']) ?></h5>
                <p class="card-text text-muted mb-2"><i class="bi bi-geo-alt-fill text-danger"></i> <?= e($p['location']) ?></p>
                <div class="price-tag"><?= e(format_price($p['price'])) ?></div>
            </div>
            <div class="card-footer small text-muted">
                Listed by <?= e($p['full_name'] ?? 'Unknown') ?> &middot; <?= e(date('d M Y', strtotime($p['created_at']))) ?>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
<?php require 'footer.php'; ?>
