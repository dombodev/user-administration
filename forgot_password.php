<?php

require_once 'resources/views/forgot-password/header.php'; ?>

    <div id="forgotten-container">
        <h1>Forgot Password ?</h1>
        <form method="POST" action="reset_email.php">
            <input type="email" name="email" placeholder="E-mail" required>
            <a href="index.php" class="green-btn">Home</a>
            <input type="submit" class="btn btn-primary py-3 px-5 btn-block btn-pill red-btn" value="Reset password">
        </form>
    </div>
</body>
</html>
