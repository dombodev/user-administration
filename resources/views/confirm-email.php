<section class="container single-form">
    <h1>Confirm your email</h1>
    <p>You registered with <?php echo $user['email']; ?>.</p>
    <form method="post" action="confirm_email.php">
        <input type="hidden" name="token" value="<?php echo htmlspecialchars($confirm_string, ENT_QUOTES); ?>">
        <button type="submit" class="btn btn-main">Confirm email</button>
    </form>
</section>
