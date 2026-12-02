<?php
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/hospital.php';

$module = $_GET['module'] ?? '';
if (!is_string($module) || !isset(hospital_modules()[$module])) {
    respond(404, ['message' => 'Page not found.']);
}
$user = require_user(module_roles($module));
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if (!isset($_GET['search'])) respond(200, ['data' => module_data($module, $user)]);
    foreach ($_GET as $value) {
        if (!is_string($value) || strlen($value) > 255) invalid_field('search or filter');
    }
    respond(200, ['ids' => array_column(module_rows($module, $user, $_GET), 'id')]);
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: GET, POST');
    respond(405, ['message' => 'Request method not allowed.']);
}
require_csrf();
$type = strtolower(trim(explode(';', $_SERVER['CONTENT_TYPE'] ?? '')[0]));
$upload = null;
$removePhoto = false;
if ($module === 'doctors' && $type === 'multipart/form-data') {
    if ($user['Role'] !== 'Administrator') {
        respond(403, ['message' => 'You do not have permission for this action.']);
    }
    if (!$_POST && !$_FILES && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > DOCTOR_PHOTO_MAX_BYTES) {
        respond(413, ['message' => 'Choose a photo no larger than 2 MiB.']);
    }
    $payload = $_POST['record'] ?? null;
    $body = is_string($payload) && strlen($payload) <= 65536 ? json_decode($payload, true) : null;
    if (!is_array($body) || !str_starts_with(ltrim($payload), '{') ||
        !in_array($body['action'] ?? '', ['create', 'update'], true)) {
        respond(400, ['message' => 'Send a doctor create or update record.']);
    }
    $upload = $_FILES['photo'] ?? null;
    $removePhoto = ($_POST['removePhoto'] ?? '') === '1';
    if ($upload !== null && $removePhoto) {
        respond(422, ['message' => 'Choose either a replacement photo or removal.']);
    }
} else {
    $body = read_json();
}
respond(($body['action'] ?? '') === 'create' ? 201 : 200,
    change_module($module, $user, $body, $upload, $removePhoto));
