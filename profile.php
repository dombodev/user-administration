<?php

require __DIR__ . '/config/bootstrap.php';

use Classes\Auth;
use Classes\Database;

// Database Instance
$db = new Database();

// Compare the session vs DB record
$current_user = Auth::requireLogin($db);
$voted_for = $db->checkUserReaction((int) $current_user['id'])['user_liked'] ?? '';
$updated_at = $current_user['updated_at'] ? strtotime($current_user['updated_at']) : false;

$page_title = 'Your profile';

require_once 'resources/views/header.php';
require_once 'resources/views/profile/show.php';
require_once 'resources/views/footer.php';
