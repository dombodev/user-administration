<section class="container single-form">
    <h1>Set a new password</h1>
    <form method="post" action="reset_password.php" id="formReset">
        <input type="hidden" name="reset_password" value="<?php echo htmlspecialchars($reset_string, ENT_QUOTES); ?>">
        <div class="form-group">
            <label for="resetpassword">New password</label>
            <input type="password" class="form-control" id="resetpassword" name="resetpassword"
                minlength="6" autocomplete="new-password" aria-describedby="message" required>
        </div>
        <div class="form-group">
            <label for="reresetpassword">Repeat new password</label>
            <input type="password" class="form-control" id="reresetpassword" name="reresetpassword"
                minlength="6" autocomplete="new-password" aria-describedby="message" required>
        </div>
        <p id="message" class="form-hint" aria-live="polite">At least 6 characters.</p>
        <button type="submit" class="btn btn-main">Set password</button>
    </form>
</section>
