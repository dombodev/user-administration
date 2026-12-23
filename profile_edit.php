<?php

require __DIR__ . '/config/bootstrap.php';

use Classes\Auth;
use Classes\Database;

// New db-object
$db = new Database();

// Compare the session vs DB record
$current_user = Auth::requireLogin($db);

$page_title = 'Edit profile';

require_once 'resources/views/header.php';
require_once 'resources/views/profile/edit.php';
require_once 'resources/views/footer.php';
