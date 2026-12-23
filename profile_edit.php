<?php

require __DIR__ . '/config/bootstrap.php';

use Classes\Auth;
use Classes\Avatar;
use Classes\Database;

// New db-object
$db = new Database();

// Compare the session vs DB record
$user_exist = Auth::requireLogin($db);
$csrf_token = Auth::csrfToken();
$profile_image = Avatar::url($user_exist['image']) ?? '/public/images/users/default.png';

// Only these known codes ever reach the page; anything else in ?msg= is ignored
$upload_messages = [
    'img_size_err' => 'Sorry, only valid files up to 2MB for image is allowed!',
    'img_type_err' => 'Sorry, only JPG, JPEG, PNG & GIF files are allowed!',
    'img_success' => 'Your profile picture was updated!',
    'img_fail' => 'Sorry, there was an error uploading the file on server!',
];
$upload_message = $upload_messages[$_GET['msg'] ?? ''] ?? '';
?>

<?php require_once 'resources/views/profile/edit/header.php'; ?>

  <!-- scripts -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
  <script>
   $(document).ready(function() {
    $('#message').text(<?php echo json_encode($upload_message, JSON_HEX_TAG | JSON_HEX_AMP); ?>);

    //Home
    $('#homeButton').on('click', function(){
        window.location.href= "index.php";
    });

    //Exit
    $('#exitButton').on('click', function(){
        window.location.href= "logout.php";
    });

    // save data
    $('#save_btn').on('click', function(e) {
        var firstName_input = $.trim($('#firstname_edit').text());
        var lastName_input = $.trim($('#lastname_edit').text());
        $.ajax({
        data: {
            firstName: firstName_input,
            lastName: lastName_input,
            csrf_token: <?php echo json_encode($csrf_token); ?>
        },
        method: "POST",
        url: "profile_edit_save_db.php",
        success: function(msg){
            $('#message').text('Profile Updated');
        },
        error: function(xhr){
            $('#message').text(xhr.status === 422 ? xhr.responseText : 'Error occured, unable to update.');
        }
        });//ajax
    });//on click save_btn
   });
  </script>

  </body>
</html>
