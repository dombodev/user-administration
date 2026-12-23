<?php

require __DIR__ . '/config/bootstrap.php';

use Classes\Auth;
use Classes\Database;
use Classes\Validator;

$db = new Database();
$current_user = Auth::requireAdmin($db);

// Escaped like the stored names, so O'Brien finds O'Brien; printing it back is safe too
$search = Validator::trim((string) ($_GET['search'] ?? ''));
$users = $db->searchUsers($search);

$page_title = 'Manage members';

require_once 'resources/views/header.php';
require_once 'resources/views/admin/list.php';
require_once 'resources/views/footer.php';
