<?php

require __DIR__ . '/config/bootstrap.php';

use Classes\Auth;
use Classes\Flash;

Auth::endSession();
Flash::set('logout');
header('Location: index.php');
exit();
