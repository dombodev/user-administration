<?php

// Expects $user (with likes) and $voted_for (the member the visitor voted for, or [])
$is_your_vote = $voted_for && $voted_for['id'] === $user['id'];
$likes = (int) $user['likes'];
?>
<div class="votes">
    <span class="tally" data-votes="<?php echo $likes; ?>" aria-hidden="true"></span>
    <span class="votes-text"><span class="num_likes"><?php echo $likes; ?></span>
        <span class="votes-word"><?php echo $likes === 1 ? 'vote' : 'votes'; ?></span></span>
</div>
<button type="button" class="btn-vote liker" aria-pressed="<?php echo $is_your_vote ? 'true' : 'false'; ?>"
    data-user="<?php echo $user['id']; ?>"
    data-name="<?php echo $user['firstName']; ?>"><?php echo $is_your_vote ? 'Your vote' : 'Vote'; ?></button>
