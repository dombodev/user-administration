<section class="container single-form">
    <h1>Edit <?php echo $user['firstName'] . ' ' . $user['lastName']; ?></h1>
    <p><?php echo $user['email']; ?></p>

    <form action="admin_edit.php" method="POST">
        <input type="hidden" name="csrf_token" value="<?php echo Classes\Auth::csrfToken(); ?>">
        <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
        <div class="form-group">
            <label for="firstname_edit">First name</label>
            <input type="text" class="form-control" id="firstname_edit" name="firstName" maxlength="40"
                value="<?php echo $user['firstName']; ?>" autocomplete="off" required>
        </div>
        <div class="form-group">
            <label for="lastname_edit">Last name</label>
            <input type="text" class="form-control" id="lastname_edit" name="lastName" maxlength="40"
                value="<?php echo $user['lastName']; ?>" autocomplete="off" required>
        </div>
        <?php if ($is_self) { ?>
            <p class="form-hint">This is you. Another administrator can change your role.</p>
        <?php } else { ?>
            <div class="form-group form-choice">
                <input type="checkbox" id="is_admin" name="is_admin" value="1"
                    <?php echo $user['is_admin'] ? 'checked' : ''; ?>>
                <label for="is_admin">Administrator: can edit and delete any member</label>
            </div>
        <?php } ?>
        <div class="form-actions">
            <button type="submit" class="btn btn-main">Save member</button>
            <a href="admin.php">Back to all members</a>
        </div>
    </form>

    <?php if (!$is_self) { ?>
        <form action="admin_delete.php" method="POST" id="delete_member_form" class="danger">
            <input type="hidden" name="csrf_token" value="<?php echo Classes\Auth::csrfToken(); ?>">
            <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
            <p>Deleting a member also removes the votes they cast and received. It can't be undone.</p>
            <button type="submit" class="btn btn-danger-quiet">Delete member</button>
        </form>
    <?php } ?>
</section>
