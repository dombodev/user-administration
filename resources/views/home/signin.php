<form action="logged.php" method="post" class="signin" id="formLogin">
    <h2>Log in</h2>
    <div class="form-group">
        <label for="email_login">Email</label>
        <input type="email" class="form-control" id="email_login" name="email_login" autocomplete="username" required>
    </div>
    <div class="form-group">
        <label for="password_login">Password</label>
        <input type="password" class="form-control" id="password_login" name="password_login"
            autocomplete="current-password" required>
    </div>
    <div class="form-actions">
        <button type="submit" class="btn btn-main">Log in</button>
        <a href="forgot_password.php">Forgot your password?</a>
    </div>
</form>
