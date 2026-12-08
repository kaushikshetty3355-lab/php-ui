<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

const MAX_IMAGE_SIZE = 2 * 1024 * 1024;
const UPLOAD_DIR     = 'uploads/';

function e($value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function is_logged_in(): bool
{
    return !empty($_SESSION['user_id']);
}

function require_login(): void
{
    if (!is_logged_in()) {
        redirect('login.php');
    }
}

function set_flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function get_flash(): ?array
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_check(): void
{
    $sent = $_POST['csrf'] ?? '';
    if (!hash_equals($_SESSION['csrf'] ?? '', $sent)) {
        http_response_code(400);
        die('Invalid or expired form submission. Please go back and try again.');
    }
}

function nav_active(string $file, string $current): string
{
    return $file === $current ? ' active' : '';
}

function property_types(): array
{
    return ['Apartment', 'Villa', 'House', 'Plot / Land', 'Commercial', 'Office', 'Studio'];
}

function format_price($price): string
{
    return '₹ ' . number_format((float)$price, 2);
}

function save_image(?array $file, array &$errors, bool $required): ?string
{
    if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        if ($required) {
            $errors[] = 'Please upload a property image.';
        }
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $errors[] = 'The image could not be uploaded (error code ' . (int)$file['error'] . ').';
        return null;
    }
    if ($file['size'] > MAX_IMAGE_SIZE) {
        $errors[] = 'Image is too large. Maximum allowed size is 2 MB.';
        return null;
    }
    if (!is_uploaded_file($file['tmp_name'])) {
        $errors[] = 'Invalid upload.';
        return null;
    }

    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($file['tmp_name']);
    if (!isset($allowed[$mime]) || @getimagesize($file['tmp_name']) === false) {
        $errors[] = 'Only real JPG, PNG, WEBP or GIF images are allowed.';
        return null;
    }

    $dir = __DIR__ . '/' . UPLOAD_DIR;
    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }
    $name = 'prop_' . bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], $dir . $name)) {
        $errors[] = 'Could not save the uploaded image. Check folder permissions on uploads/.';
        return null;
    }
    return UPLOAD_DIR . $name;
}

function delete_image(?string $path): void
{
    if (!$path || strpos($path, UPLOAD_DIR) !== 0) {
        return;
    }
    $full = __DIR__ . '/' . UPLOAD_DIR . basename($path);
    if (is_file($full)) {
        @unlink($full);
    }
}

function validate_property(array $v): array
{
    $errors = [];
    if ($v['property_name'] === '' || mb_strlen($v['property_name']) > 200) {
        $errors[] = 'Property name is required (max 200 characters).';
    }
    if ($v['location'] === '' || mb_strlen($v['location']) > 200) {
        $errors[] = 'Location is required (max 200 characters).';
    }
    if ($v['price'] === '' || !is_numeric($v['price']) || (float)$v['price'] <= 0) {
        $errors[] = 'Price must be a positive number.';
    } elseif ((float)$v['price'] >= 10000000000) {
        $errors[] = 'Price is too large.';
    }
    if (!in_array($v['property_type'], property_types(), true)) {
        $errors[] = 'Please choose a valid property type.';
    }
    return $errors;
}
