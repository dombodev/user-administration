<?php

require __DIR__ . '/config/bootstrap.php';

use Classes\Auth;
use Classes\Database;
use Classes\Flash;
use Classes\Picture;

$db = new Database();
$current_user = Auth::requireAdmin($db);

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Auth::checkCsrf($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('Invalid request');
}

$user = $db->selectUserById((int) ($_POST['id'] ?? 0));

// Your own profile is deleted from the profile page
if ($user && $user['id'] !== $current_user['id'] && $db->deleteUserDatabase($user['email'])) {
    Picture::deleteUploads((int) $user['id']);
    Flash::set('member_deleted');
} else {
    Flash::set('member_missing');
}

header('Location: admin.php');
exit();
