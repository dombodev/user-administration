<?php

require __DIR__ . '/config/bootstrap.php';

use Classes\Auth;
use Classes\Database;

$db = new Database();

// The voter is always the logged-in user from the session, never an id sent by the browser
$voter = Auth::user($db);

if (!$voter) {
    http_response_code(401);
    exit('Only registered users are allowed to vote');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Auth::checkCsrf($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('Invalid request');
}

$action = $_POST['action'] ?? '';
$name = trim((string) ($_POST['name'] ?? ''));
$voter_id = (int) $voter['id'];

switch ($action) {
    case 'like':
        if ($name === '' || !$db->selectUserByName($name)) {
            http_response_code(422);
            exit('Unknown user');
        }
        if ($db->likeUser($name, $voter_id) == 1) {
            echo 'liked';
        }
        break;
    case 'dislike':
        if ($db->unLikeUser($name, $voter_id) == 1) {
            echo 'unliked';
        }
        break;
    case 'current':
        // Who the logged-in user currently likes
        echo $db->checkUserReaction($voter_id)['user_liked'] ?? '';
        break;
    default:
        http_response_code(400);
        exit('Missing rating action');
}
