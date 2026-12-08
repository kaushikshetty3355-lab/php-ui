<?php
require_once 'helpers.php';
require_login();
$pageTitle = 'UI Components';
require 'header.php';
?>
<h3 class="mb-4">Bootstrap UI Components</h3>

<div class="alert alert-success d-flex align-items-center" role="alert">
    <i class="bi bi-check-circle-fill me-2"></i>
    <div>Success! This is a sample Bootstrap alert message.</div>
</div>

<h5 class="mt-4">Accordion</h5>
<div class="accordion mb-4" id="faqAccordion">
    <div class="accordion-item">
        <h2 class="accordion-header">
            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#c1" aria-expanded="true" aria-controls="c1">
                How do I list a property?
            </button>
        </h2>
        <div id="c1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
            <div class="accordion-body">Log in, open <strong>Add Property</strong>, fill in the details, upload an image and save. The new card appears on the dashboard.</div>
        </div>
    </div>
    <div class="accordion-item">
        <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#c2" aria-expanded="false" aria-controls="c2">
                Can I change a listing later?
            </button>
        </h2>
        <div id="c2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">Yes. Use <strong>Manage Properties</strong> and click Edit. You can update the details and optionally replace the image.</div>
        </div>
    </div>
    <div class="accordion-item">
        <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#c3" aria-expanded="false" aria-controls="c3">
                Which image formats are supported?
            </button>
        </h2>
        <div id="c3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">JPG, PNG, WEBP and GIF images up to 2 MB are accepted.</div>
        </div>
    </div>
</div>

<h5>Sample Property Card</h5>
<div class="row mb-4">
    <div class="col-md-6 col-lg-4">
        <div class="card shadow-sm property-card">
            <img src="assets/img/placeholder.svg" class="card-img-top property-img" alt="Sample property">
            <div class="card-body">
                <span class="badge text-bg-primary mb-2">Villa</span>
                <h5 class="card-title">Sunrise Villa</h5>
                <p class="card-text text-muted mb-2"><i class="bi bi-geo-alt-fill text-danger"></i> Pune, Maharashtra</p>
                <div class="price-tag">₹ 12,500,000.00</div>
            </div>
        </div>
    </div>
</div>

<h5>Responsive Card Layout</h5>
<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3">
    <?php foreach (['Apartment' => 'primary', 'House' => 'success', 'Office' => 'warning', 'Plot / Land' => 'danger'] as $label => $color): ?>
    <div class="col">
        <div class="card text-center h-100 border-<?= $color ?> shadow-sm">
            <div class="card-body">
                <h5 class="card-title"><?= e($label) ?></h5>
                <p class="card-text text-muted">Cards stack on small screens and flow into columns on larger ones.</p>
            </div>
            <div class="card-footer bg-<?= $color ?> bg-opacity-10"><a href="dashboard.php" class="btn btn-sm btn-<?= $color ?>">View</a></div>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php require 'footer.php'; ?>
