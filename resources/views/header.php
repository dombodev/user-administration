<?php

use Classes\Flash;

// Every page sets $page_title and $current_user (the logged-in user's row, or an empty array)
$flash = Flash::pull();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo $page_title; ?> | User Administration</title>
    <meta name="description" content="A member directory where everyone gets one vote.">
    <link rel="stylesheet" href="/public/css/bootstrap.min.css">
    <link rel="stylesheet" href="/public/css/app.css">
    <link rel="icon" type="image/png" href="/public/images/logo.png">
</head>
<body>
<a class="skip-link" href="#main">Skip to content</a>

<?php require __DIR__ . '/navbar.php'; ?>

<div class="notice<?php echo $flash ? ' notice-' . $flash['type'] : ''; ?>"
    id="notice" role="status" <?php echo $flash ? '' : 'hidden'; ?>>
    <span id="notice_text"><?php echo $flash ? htmlspecialchars($flash['text'], ENT_QUOTES) : ''; ?></span>
    <button type="button" class="notice-close" id="notice_close" aria-label="Close message">&times;</button>
</div>

<main id="main">
