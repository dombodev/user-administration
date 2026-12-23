<?php

require __DIR__ . '/config/bootstrap.php';

use Classes\Auth;
use Classes\Database;
use Classes\Flash;

// Database Instance
$db = new Database();

$user = Auth::requireLogin($db);

if (
    $_SERVER['REQUEST_METHOD'] !== 'POST' ||
    !Auth::checkCsrf($_POST['csrf_token'] ?? null) ||
    !isset($_FILES['fileToUpload'])
) {
    Flash::set('img_fail');
    header('Location: profile_edit.php');
    exit();
}

$file = $_FILES['fileToUpload'];
$images_dir = rtrim(($_ENV['USER_IMAGES_DIR'] ?? '') ?: 'public/images/users', '/') . '/';

// The type comes from the file's own content; the name and extension sent by the browser prove nothing
$allowed_types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_GIF => 'gif'];
$image_info = $file['error'] === UPLOAD_ERR_OK ? @getimagesize($file['tmp_name']) : false;

if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 1900000 || $file['size'] == 0) {
    $msg_upload = 'img_size_err';
} elseif (!$image_info || !isset($allowed_types[$image_info[2]])) {
    $msg_upload = 'img_type_err';
} else {
    // Own file name per upload: no clashes between users, and nothing user-typed ends up in a path
    $target_file = $images_dir . 'user_' . $user['id'] . '_' . bin2hex(random_bytes(6)) .
        '.' . $allowed_types[$image_info[2]];

    if (move_uploaded_file($file['tmp_name'], __DIR__ . '/' . $target_file)) {
        // Upload the img-path
        $db->saveImg($target_file, $user['email']);
        $msg_upload = 'img_success';
    } else {
        $msg_upload = 'img_fail';
    }
}

Flash::set($msg_upload);
header('Location: profile_edit.php');
exit();
