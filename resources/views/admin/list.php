<?php

$sort_labels = [
    'name'       => 'Name, A to Z',
    'name-desc'  => 'Name, Z to A',
    'email'      => 'Email, A to Z',
    'email-desc' => 'Email, Z to A',
    'votes-desc' => 'Most votes first',
    'votes'      => 'Fewest votes first',
    'role-desc'  => 'Administrators first',
    'role'       => 'Administrators last',
];
// Votes and roles are more useful from the top down, so their first click sorts that way
$columns = ['name' => 'Member', 'email' => 'Email', 'votes-desc' => 'Votes', 'role-desc' => 'Role'];
?>
<section class="container admin">
    <h1>Manage members</h1>

    <form action="admin.php" method="GET" class="admin-search" role="search">
        <label for="search">Name or email</label>
        <input type="search" class="form-control" id="search" name="search" value="<?php echo $search; ?>">
        <div class="admin-sort">
            <label for="sort">Sort by</label>
            <select class="form-control" id="sort" name="sort">
                <?php foreach ($sort_labels as $value => $label) { ?>
                    <option value="<?php echo $value; ?>"<?php echo $value === $sort ? ' selected' : ''; ?>><?php
                        echo $label;
                    ?></option>
                <?php } ?>
            </select>
        </div>
        <button type="submit" class="btn btn-main">Search</button>
    </form>

    <?php if (!$users) { ?>
        <p>No member matches "<?php echo $search; ?>". <a href="admin.php">Show all members</a></p>
    <?php } else { ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <?php foreach ($columns as $first_sort => $label) {
                        $column = strtok($first_sort, '-');
                        $is_sorted = strtok($sort, '-') === $column;
                        $descending = str_ends_with($sort, '-desc');
                        $direction = $descending ? 'descending' : 'ascending';
                        $aria_sort = $is_sorted ? ' aria-sort="' . $direction . '"' : '';
                        $opposite = $descending ? $column : $column . '-desc';
                        $next_sort = $is_sorted ? $opposite : $first_sort;
                        ?>
                        <th scope="col"<?php echo $aria_sort; ?>>
                            <a href="<?php echo $list_url($next_sort, 1); ?>"><?php echo $label; ?></a>
                        </th>
                    <?php } ?>
                    <th scope="col"><span class="sr-only">Actions</span></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user) { ?>
                    <tr>
                        <th scope="row">
                            <?php echo Classes\Avatar::html($user); ?>
                            <a href="user.php?id=<?php echo $user['id']; ?>"><?php
                                echo $user['firstName'] . ' ' . $user['lastName'];
                            ?></a>
                        </th>
                        <td data-label="Email"><?php echo $user['email']; ?></td>
                        <td data-label="Votes"><?php echo $user['likes']; ?></td>
                        <td data-label="Role"><?php
                            echo $user['is_admin'] ? 'Administrator' : 'Member';
                            echo $user['email_confirmed_at'] ? '' : ', email not confirmed';
                        ?></td>
                        <td><a href="admin_edit.php?id=<?php echo $user['id']; ?>">Edit<span class="sr-only"> <?php
                            echo $user['firstName'] . ' ' . $user['lastName'];
                        ?></span></a></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
        <nav class="pager" aria-label="Pages">
            <p><?php
                echo $total . ($total === 1 ? ' member' : ' members');
                echo $pages > 1 ? ', page ' . $page . ' of ' . $pages : '';
            ?></p>
            <?php if ($page > 1) { ?>
                <a href="<?php echo $list_url($sort, $page - 1); ?>" rel="prev">Previous</a>
            <?php } ?>
            <?php if ($page < $pages) { ?>
                <a href="<?php echo $list_url($sort, $page + 1); ?>" rel="next">Next</a>
            <?php } ?>
        </nav>
    <?php } ?>
</section>
