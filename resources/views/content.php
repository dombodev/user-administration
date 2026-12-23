<?php

use Classes\Avatar;

$leader = $top_user[0] ?? null;
?>
<section class="hero">
    <div class="container">
        <div class="hero-text">
            <?php if ($current_user) { ?>
                <h1>Hello, <?php echo $current_user['firstName']; ?>.</h1>
                <p>
                    <?php if ($voted_for !== '') { ?>
                        Your vote is with <?php echo $voted_for; ?>. Vote for someone else to move it.
                    <?php } else { ?>
                        You haven't voted yet. Pick one member below.
                    <?php } ?>
                </p>
                <a class="btn btn-light-main" href="#members">See the members</a>
            <?php } else { ?>
                <h1>Everyone here gets one vote.</h1>
                <p>Register, add your picture, and give your vote to one member. You can move it whenever you like.</p>
                <a class="btn btn-light-main" href="#register">Register</a>
            <?php } ?>
        </div>

        <?php if ($leader) { ?>
            <figure class="leader">
                <?php echo Avatar::html($leader); ?>
                <figcaption>
                    <span class="leader-name"><?php echo $leader['firstName'] . ' ' . $leader['lastName']; ?></span>
                    <?php if ($leader['likes'] > 0) { ?>
                        <span class="tally" data-votes="<?php echo $leader['likes']; ?>" aria-hidden="true"></span>
                        <span>leads with <?php echo $leader['likes'] . ($leader['likes'] == 1 ? ' vote' : ' votes'); ?>
                        </span>
                    <?php } else { ?>
                        <span>is waiting for the first vote</span>
                    <?php } ?>
                </figcaption>
            </figure>
        <?php } ?>

        <?php
        if (!$current_user) {
            require __DIR__ . '/home/signin.php';
        }
        ?>
    </div>
</section>

<?php
if (!$current_user && isset($_GET['reset_password'])) {
    require __DIR__ . '/home/reset.php';
}
?>

<section class="wall" id="members">
    <div class="container">
        <h2>Members</h2>
        <ul class="members">
            <?php foreach ($all_users as $user) { ?>
                <li class="member">
                    <a class="member-link" href="course-single.php?character=<?php
                        echo urlencode(html_entity_decode($user['firstName'], ENT_QUOTES)); ?>">
                        <?php echo Avatar::html($user); ?>
                        <span class="member-name"><?php echo $user['firstName'] . ' ' . $user['lastName']; ?></span>
                    </a>
                    <?php require __DIR__ . '/member-votes.php'; ?>
                </li>
            <?php } ?>
        </ul>
    </div>
</section>

<?php
if (!$current_user && !isset($_GET['reset_password'])) {
    require __DIR__ . '/home/register.php';
}
?>
