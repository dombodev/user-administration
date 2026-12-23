<?php

require __DIR__ . '/config/bootstrap.php';

use Classes\Auth;
use Classes\Database;

$current_user = Auth::user(new Database());

$page_title = 'Forgot your password?';

require_once 'resources/views/header.php';
require_once 'resources/views/password/forgot.php';
require_once 'resources/views/footer.php';
