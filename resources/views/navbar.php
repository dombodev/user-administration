<header class="site-header">
    <nav class="navbar navbar-expand-md container" aria-label="Main">
        <a class="site-name" href="index.php">User Administration</a>

        <button class="navbar-toggler" type="button" id="menu_toggle"
            aria-controls="site_menu" aria-expanded="false">Menu</button>

        <div class="collapse navbar-collapse" id="site_menu">
            <ul class="navbar-nav ml-auto">
                <li><a href="index.php#members">Members</a></li>
                <?php if ($current_user) { ?>
                    <?php if ($current_user['is_admin']) { ?>
                        <li><a href="admin.php">Manage members</a></li>
                    <?php } ?>
                    <li><a href="profile.php">Your profile</a></li>
                    <li><a href="logout.php">Log out</a></li>
                <?php } else { ?>
                    <li><a href="index.php#formLogin">Log in</a></li>
                    <li><a href="index.php#register">Register</a></li>
                <?php } ?>
            </ul>
        </div>
    </nav>
</header>
