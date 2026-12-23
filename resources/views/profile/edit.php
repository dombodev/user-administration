<section class="container edit">
    <h1>Edit profile</h1>

    <form action="upload.php" method="POST" enctype="multipart/form-data" class="edit-picture">
        <h2>Picture</h2>
        <div id="picture_preview"><?php echo Classes\Avatar::html($current_user); ?></div>
        <input type="hidden" name="csrf_token" value="<?php echo Classes\Auth::csrfToken(); ?>">
        <div class="form-group">
            <label for="fileToUpload">Choose a picture</label>
            <input type="file" class="form-control-file" id="fileToUpload" name="fileToUpload"
                accept="image/jpeg,image/png,image/gif" aria-describedby="picture_hint" required>
            <p id="picture_hint" class="form-hint">JPG, PNG or GIF, up to 1.9 MB.</p>
        </div>
        <button type="submit" class="btn btn-main">Upload picture</button>
    </form>

    <form action="profile_edit_save_db.php" method="POST" id="formProfile" class="edit-names">
        <h2>Name</h2>
        <input type="hidden" name="csrf_token" value="<?php echo Classes\Auth::csrfToken(); ?>">
        <div class="form-group">
            <label for="firstname_edit">First name</label>
            <input type="text" class="form-control" id="firstname_edit" name="firstName" maxlength="40"
                value="<?php echo $current_user['firstName']; ?>" autocomplete="given-name" required>
        </div>
        <div class="form-group">
            <label for="lastname_edit">Last name</label>
            <input type="text" class="form-control" id="lastname_edit" name="lastName" maxlength="40"
                value="<?php echo $current_user['lastName']; ?>" autocomplete="family-name" required>
        </div>
        <p class="form-hint">You log in with <?php echo $current_user['email']; ?>. The email can't be changed.</p>
        <div class="form-actions">
            <button type="submit" class="btn btn-main">Save name</button>
            <a href="profile.php">Back to your profile</a>
        </div>
    </form>
</section>
