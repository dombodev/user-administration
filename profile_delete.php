<?php

require __DIR__ . '/config/bootstrap.php';

use Classes\Auth;
use Classes\Database;
use Classes\Flash;

// Database Instance
$db = new Database();

// Compare the session vs DB record
$user_exist = Auth::requireLogin($db);

// Deleting only happens from the profile page's own form, never from a link
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Auth::checkCsrf($_POST['csrf_token'] ?? null)) {
    Flash::set('delete_fail');
    header('Location: profile.php');
    exit();
}

// Delete the database record
$user_delete = $db->deleteUserDatabase($user_exist['email']);

if ($user_delete) {
    Auth::endSession();
    Flash::set('profile_deleted');
    header('Location: index.php#home-section');
    exit();
}

Flash::set('delete_fail');
header('Location: profile.php');
exit();
