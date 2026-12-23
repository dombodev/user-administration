<?php

require __DIR__ . '/config/bootstrap.php';

use Classes\Auth;
use Classes\Avatar;
use Classes\Database;

// Database Instance
$db = new Database();

// Compare the session vs DB record
$user_exist_db = Auth::requireLogin($db);
$csrf_token = Auth::csrfToken();
$profile_image = Avatar::url($user_exist_db['image']) ?? '/public/images/users/default.png';
$delete_failed = ($_GET['url_action'] ?? '') === 'unableToDelete';
?>

<?php require_once 'resources/views/profile/header.php'; ?>

  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
  <script>
      //Home
    $('#homeButton').on('click', function(){
      window.location.href= "index.php";
    });
    //Exit
    $('#exitButton').on('click', function(){
      window.location.href= "logout.php";
    });
    // Deleting a profile can't be undone, so ask first
    $('#delete_form').on('submit', function(){
      return window.confirm('Delete your profile? This cannot be undone.');
    });
  </script>

  </body>
</html>
