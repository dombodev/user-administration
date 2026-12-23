<?php

require __DIR__ . '/config/bootstrap.php';

use Classes\Auth;
use Classes\Database;
use Classes\Validator;

$db = new Database();
$current_user = Auth::requireAdmin($db);

// Escaped like the stored names, so O'Brien finds O'Brien; printing it back is safe too
$search = Validator::trim((string) ($_GET['search'] ?? ''));

$sort = (string) ($_GET['sort'] ?? 'name');
if (!isset(Database::SORTS[$sort])) {
    $sort = 'name';
}

$total = $db->countUsers($search);
$pages = max(1, (int) ceil($total / Database::PAGE_SIZE));
$page = min(max(1, (int) ($_GET['page'] ?? 1)), $pages);
$users = $db->searchUsers($search, $sort, $page);

// Address of this list with another order or page; the search text goes back to how it was typed
$list_url = fn (string $to_sort, int $to_page): string => 'admin.php?' . htmlspecialchars(http_build_query([
    'search' => html_entity_decode($search, ENT_QUOTES),
    'sort' => $to_sort,
    'page' => $to_page,
]));

$page_title = 'Manage members';

require_once 'resources/views/header.php';
require_once 'resources/views/admin/list.php';
require_once 'resources/views/footer.php';
