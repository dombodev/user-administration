<?php

require __DIR__ . '/config/bootstrap.php';

use Classes\Auth;
use Classes\Avatar;
use Classes\Database;

// Names are stored HTML-escaped, see Validator::trim()
$character = htmlspecialchars((string) ($_GET['character'] ?? ''), ENT_QUOTES);

// Database Instance
$db = new Database();

$user = $db->selectUserByName($character);

if (!$user) {
    header("Location: index.php");
    exit();
}

$current_user = Auth::user($db);
$voted_for = $current_user ? ($db->checkUserReaction((int) $current_user['id'])['user_liked'] ?? '') : '';

$page_title = $user['firstName'] . ' ' . $user['lastName'];
$member_since = $user['created_at'] ? strtotime($user['created_at']) : false;

require_once 'resources/views/header.php';
?>

<section class="container person">
    <?php echo Avatar::html($user); ?>
    <div class="member person-text">
        <h1><?php echo $user['firstName'] . ' ' . $user['lastName']; ?></h1>
        <?php if ($member_since) { ?>
            <p>Member since <?php echo date('F Y', $member_since); ?></p>
        <?php } ?>
        <?php require 'resources/views/member-votes.php'; ?>
        <p><a href="index.php#members">All members</a></p>
    </div>
</section>

<?php require_once 'resources/views/footer.php'; ?>
