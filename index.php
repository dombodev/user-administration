<?php

require __DIR__ . '/config/bootstrap.php';

use Classes\Auth;
use Classes\Database;

// Database Instance
$db = new Database();

$all_users = $db->selectUsersAll();

$top_user = $db->selectUsersAll($topUser = true);

$current_user = Auth::user($db);
$voted_for = $current_user ? ($db->checkUserReaction((int) $current_user['id'])['user_liked'] ?? '') : '';

$page_title = 'Members';

require_once 'resources/views/header.php';
require_once 'resources/views/content.php';
require_once 'resources/views/footer.php';
