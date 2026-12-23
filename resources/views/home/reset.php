<section class="band" id="contact-section">
    <div class="container">
        <form method="post" action="reset_password.php" id="formReset" class="form-narrow">
            <h2>Set a new password</h2>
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
            <input type="hidden" name="reset_password"
                value="<?php echo htmlspecialchars((string) $_GET['reset_password'], ENT_QUOTES); ?>">
            <button type="submit" class="btn btn-main">Set password</button>
        </form>
    </div>
</section>
