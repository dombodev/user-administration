<section class="container person">
    <?php echo Classes\Avatar::html($current_user); ?>
    <div>
        <h1><?php echo $current_user['firstName'] . ' ' . $current_user['lastName']; ?></h1>
        <dl class="details">
            <dt>Email</dt>
            <dd><?php echo $current_user['email']; ?></dd>
            <dt>Your vote</dt>
            <dd>
                <?php if ($voted_for) { ?>
                    <a href="user.php?id=<?php echo $voted_for['id']; ?>"><?php
                        echo $voted_for['firstName'] . ' ' . $voted_for['lastName'];
                    ?></a>
                <?php } else { ?>
                    Not cast yet. <a href="index.php#members">Pick a member</a>
                <?php } ?>
            </dd>
            <dt>Last updated</dt>
            <dd><?php echo $updated_at ? date('j F Y, H:i', $updated_at) : 'Never'; ?></dd>
        </dl>
        <a class="btn btn-main" href="profile_edit.php">Edit profile</a>

        <form action="profile_delete.php" method="POST" id="delete_form" class="danger">
            <input type="hidden" name="csrf_token" value="<?php echo Classes\Auth::csrfToken(); ?>">
            <p>Deleting your profile also removes the vote you cast. It can't be undone.</p>
            <button type="submit" class="btn btn-danger-quiet">Delete profile</button>
        </form>
    </div>
</section>
