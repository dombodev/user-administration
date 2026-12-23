<section class="container single-form">
    <h1>Forgot your password?</h1>
    <p>Enter the email you registered with. You'll get a link to set a new password. It works for one hour.</p>
    <form method="POST" action="reset_email.php">
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" class="form-control" id="email" name="email" autocomplete="email" required>
        </div>
        <div class="form-actions">
            <button type="submit" class="btn btn-main">Send reset link</button>
            <a href="index.php#formLogin">Back to log in</a>
        </div>
    </form>
</section>
