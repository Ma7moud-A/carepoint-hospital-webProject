<?php

const DOCTOR_PHOTO_TYPES = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];
const DOCTOR_PHOTO_MAX_BYTES = 2 * 1024 * 1024;

function safe_doctor_photo_path($path): ?string
{
    return is_string($path) && preg_match('~\Adoctor-photos/[a-f0-9]{32}\.(jpg|png|webp)\z~', $path)
        ? $path : null;
}

function doctor_photo_file(string $path): string
{
    return __DIR__ . '/../storage/' . $path;
}

function save_doctor_photo(array $upload): string
{
    $error = $upload['error'] ?? null;
    if (in_array($error, [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) {
        respond(413, ['message' => 'Choose a photo no larger than 2 MiB.']);
    }
    $temp = $upload['tmp_name'] ?? null;
    if ($error !== UPLOAD_ERR_OK || !is_string($temp) || !is_uploaded_file($temp)) {
        respond(422, ['message' => 'The photo upload could not be read. Choose the file again.']);
    }
    $size = filesize($temp);
    if ($size > DOCTOR_PHOTO_MAX_BYTES) {
        respond(413, ['message' => 'Choose a photo no larger than 2 MiB.']);
    }

    $info = $size > 0 ? @getimagesize($temp) : false;
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($temp);
    $extension = array_search($mime, DOCTOR_PHOTO_TYPES, true);
    if (!$info || $extension === false || $info['mime'] !== $mime ||
        $info[0] < 1 || $info[1] < 1 || $info[0] > 4096 || $info[1] > 4096) {
        respond(422, ['message' => 'Choose a JPEG, PNG or WebP image up to 4096 pixels on each side.']);
    }

    $path = 'doctor-photos/' . bin2hex(random_bytes(16)) . '.' . $extension;
    if (!@move_uploaded_file($temp, doctor_photo_file($path))) {
        respond(503, ['message' => 'The doctor photo could not be stored. Please try again later.']);
    }
    return $path;
}

function delete_doctor_photo($path): void
{
    $safe = safe_doctor_photo_path($path);
    if ($safe !== null) @unlink(doctor_photo_file($safe));
}
