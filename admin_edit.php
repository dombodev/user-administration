<?php

require __DIR__ . '/config/bootstrap.php';

use Classes\Auth;
use Classes\Database;
use Classes\Flash;
use Classes\Validator;

$db = new Database();
$current_user = Auth::requireAdmin($db);
$user = $db->selectUserById((int) ($_POST['id'] ?? $_GET['id'] ?? 0));

if (!$user) {
    Flash::set('member_missing');
    header('Location: admin.php');
    exit();
}

// Nobody changes their own role or deletes themselves here, so an administrator always remains
$is_self = $user['id'] === $current_user['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!Auth::checkCsrf($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit('Invalid request');
    }

    $firstName = Validator::trim((string) ($_POST['firstName'] ?? ''));
    $lastName = Validator::trim((string) ($_POST['lastName'] ?? ''));

    if ($firstName === '' || $lastName === '' || mb_strlen($firstName) > 40 || mb_strlen($lastName) > 40) {
        Flash::set('name_invalid');
        header('Location: admin_edit.php?id=' . $user['id']);
        exit();
    }

    $db->updateUserDatabase($firstName, $lastName, date('Y-m-d H:i:s'), $user['email']);

    if (!$is_self) {
        $db->setAdmin((int) $user['id'], isset($_POST['is_admin']));
    }

    Flash::set('member_saved');
    header('Location: admin.php');
    exit();
}

$page_title = 'Edit member';

require_once 'resources/views/header.php';
require_once 'resources/views/admin/edit.php';
require_once 'resources/views/footer.php';
