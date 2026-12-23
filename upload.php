<?php

require __DIR__ . '/config/bootstrap.php';

use Classes\Auth;
use Classes\Database;
use Classes\Flash;
use Classes\Picture;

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

if ($file['error'] !== UPLOAD_ERR_OK || $file['size'] > 1900000 || $file['size'] == 0) {
    $msg_upload = 'img_size_err';
} elseif (!Picture::isSupported($file['tmp_name'])) {
    $msg_upload = 'img_type_err';
} else {
    $image = Picture::store($file['tmp_name'], (int) $user['id']);

    if ($image !== null) {
        // Upload the img-path
        $db->saveImg($image, $user['email']);
        Picture::deleteUploads((int) $user['id'], $image);
        $msg_upload = 'img_success';
    } else {
        $msg_upload = 'img_fail';
    }
}

Flash::set($msg_upload);
header('Location: profile_edit.php');
exit();
