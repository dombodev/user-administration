<section class="container admin">
    <h1>Manage members</h1>

    <form action="admin.php" method="GET" class="admin-search" role="search">
        <label for="search">Name or email</label>
        <input type="search" class="form-control" id="search" name="search" value="<?php echo $search; ?>">
        <button type="submit" class="btn btn-main">Search</button>
    </form>

    <?php if (!$users) { ?>
        <p>No member matches "<?php echo $search; ?>". <a href="admin.php">Show all members</a></p>
    <?php } else { ?>
        <table class="admin-table">
            <thead>
                <tr>
                    <th scope="col">Member</th>
                    <th scope="col">Email</th>
                    <th scope="col">Votes</th>
                    <th scope="col">Role</th>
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
                        <td data-label="Role"><?php echo $user['is_admin'] ? 'Administrator' : 'Member'; ?></td>
                        <td><a href="admin_edit.php?id=<?php echo $user['id']; ?>">Edit<span class="sr-only"> <?php
                            echo $user['firstName'] . ' ' . $user['lastName'];
                        ?></span></a></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
        <?php if (count($users) === Classes\Database::SEARCH_LIMIT) { ?>
            <p class="form-hint">Only the first <?php echo count($users); ?> are shown. Search to find the others.</p>
        <?php } ?>
    <?php } ?>
</section>
