<?php
define('CAREPOINT_PUBLIC_API', true);
require __DIR__ . '/../../includes/bootstrap.php';
require __DIR__ . '/../../includes/hospital.php';

require_method('GET');
$path = safe_doctor_photo_path($_GET['path'] ?? null);
$published = $path !== null && hospital_rows('SELECT 1 FROM Doctor WHERE PhotoPath = ? LIMIT 1', [$path]);
$file = $published ? @fopen(doctor_photo_file($path), 'rb') : null;
if (!$file) {
    respond(404, ['message' => 'Photo not found.']);
}

header('Content-Type: ' . DOCTOR_PHOTO_TYPES[pathinfo($path, PATHINFO_EXTENSION)]);
header("Content-Security-Policy: default-src 'none'; sandbox");
header('Content-Length: ' . fstat($file)['size']);
fpassthru($file);
fclose($file);
