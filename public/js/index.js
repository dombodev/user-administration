$(document).ready(function () {

// Menu on phones: a link in it closes it again, since most links stay on the same page
    function toggleMenu(open)
    {
        $('#site_menu').toggleClass('show', open);
        $('#menu_toggle').attr('aria-expanded', open ? 'true' : 'false');
    }

    $('#menu_toggle').on('click', function () {
        toggleMenu(!$('#site_menu').hasClass('show'));
    });
    $('#site_menu').on('click', 'a', function () {
        toggleMenu(false);
    });

// Message at the bottom of the screen: printed by header.php after a redirect, or set here after a vote
    function showNotice(text, type)
    {
        $('#notice').removeClass('notice-error notice-success').addClass('notice-' + type).prop('hidden', false);
        $('#notice_text').text(text);
    }

    $('#notice_close').on('click', function () {
        $('#notice').prop('hidden', true);
    });

// Refill the sign-in and register forms after a failed attempt (passwords are never stored)
    var remembered = ['email_login', 'firstName', 'lastName', 'email_reg'];

    if (isLogged) {
        sessionStorage.clear();
    }

    $.each(remembered, function (i, id) {
        var field = $('#' + id);

        if (field.length && sessionStorage.getItem(id)) {
            field.val(sessionStorage.getItem(id));
        }
        field.on('change', function () {
            sessionStorage.setItem(id, field.val());
        });
    });

// Function for comparing pass/repass, set msg, returns true when the form can be sent
    function passwordCompare(pass, repass)
    {
        var error = '';

        if (pass.length < 6) {
            error = 'The password needs at least 6 characters.';
        } else if (pass !== repass) {
            error = 'The two passwords don\'t match.';
        }

        $('#message').text(error || 'The passwords match.').toggleClass('is-error', error !== '');

        return error === '';
    }

// Register form and reset password form follow the same rules
    $.each({
        '#formRegister': ['#password_reg', '#repassword'],
        '#formReset': ['#resetpassword', '#reresetpassword']
    }, function (form, fields) {
        // Judge the repeated password only once it has been typed
        $(fields.join(',')).on('keyup', function () {
            if ($(fields[1]).val() !== '') {
                passwordCompare($(fields[0]).val(), $(fields[1]).val());
            }
        });
        // Check again on submit: autofill and paste never fire keyup
        $(form).on('submit', function (event) {
            if (!passwordCompare($(fields[0]).val(), $(fields[1]).val())) {
                event.preventDefault();
            }
        });
    });

// Save the name without leaving the page
    $('#formProfile').on('submit', function (event) {
        event.preventDefault();
        $.ajax({
            method: 'POST',
            url: $(this).attr('action'),
            data: $(this).serialize(),
            success: function (message) {
                showNotice(message, 'success');
            },
            error: function (xhr) {
                showNotice(
                    [401, 422].indexOf(xhr.status) !== -1 ? xhr.responseText :
                    'The name was not saved. Reload the page and try again.',
                    'error'
                );
            }
        });
    });

// Show the chosen picture before it is uploaded
    $('#fileToUpload').on('change', function () {
        var file = this.files[0];

        if (file && file.type.indexOf('image/') === 0) {
            $('#picture_preview').html($('<img class="portrait" alt="Chosen picture">').attr('src', URL.createObjectURL(file)));
        }
    });

// Deleting a profile can't be undone, so ask first
    $('#delete_form').on('submit', function () {
        return window.confirm('Delete your profile? This cannot be undone.');
    });
    $('#delete_member_form').on('submit', function () {
        return window.confirm('Delete this member? This cannot be undone.');
    });

// Votes as tally marks: four strokes, then a fifth across them. The number next to them has the full count.
    function drawTally(element, votes, isNew)
    {
        var shown = Math.min(votes, 15);
        var strokes = '';
        var x = 0;

        for (var i = 1; i <= shown; i++) {
            var newest = (isNew && i === shown) ? ' class="is-new"' : '';

            if (i % 5 === 0) {
                strokes += '<path' + newest + ' d="M' + (x - 33) + ' 21 L' + (x - 3) + ' 7"/>';
                x += 6;
            } else {
                // A slight lean that changes per stroke, so the marks look drawn by hand
                var lean = [1.5, -0.5, 1, 0][i % 4];
                strokes += '<path' + newest + ' d="M' + (x + 3 + lean) + ' 3 L' + (x + 3) + ' 25"/>';
                x += 8;
            }
        }

        $(element).html(shown ? '<svg viewBox="0 0 ' + (x + 2) + ' 28">' + strokes + '</svg>' : '');
    }

    $('.tally').each(function () {
        drawTally(this, parseInt($(this).data('votes'), 10), false);
    });

    function setVotes(member, votes, isNew)
    {
        member.find('.num_likes').text(votes);
        member.find('.votes-word').text(votes === 1 ? 'vote' : 'votes');
        drawTally(member.find('.tally'), votes, isNew);
    }

    function getVotes(member)
    {
        return parseInt(member.find('.num_likes').text(), 10);
    }

    function setPressed(button, pressed)
    {
        button.attr('aria-pressed', pressed ? 'true' : 'false').text(pressed ? 'Your vote' : 'Vote');
    }

// Keep the leader at the top of the home page right without a reload (ties go to the older member)
    function refreshLeader()
    {
        var leader = null;

        if (!$('#leader').length) {
            return;
        }
        $('.members .member').each(function () {
            if (leader === null || getVotes($(this)) > getVotes(leader)) {
                leader = $(this);
            }
        });

        var votes = getVotes(leader);
        $('#leader .portrait').replaceWith(leader.find('.portrait').clone());
        $('#leader .leader-name').text(leader.find('.member-name').text());
        $('#leader .leader-text').text(
            votes === 0 ? 'is waiting for the first vote' : 'leads with ' + votes + (votes === 1 ? ' vote' : ' votes')
        );
        drawTally($('#leader .tally'), votes, false);
    }

// Like/Dislike functionality
    $('.liker').on('click', function () {
        if (!isLogged) {
            showNotice('Log in or register to vote.', 'error');
            return;
        }

        var clickedBtn = $(this);
        var member = clickedBtn.closest('.member');
        var name = clickedBtn.data('name');
        var action = clickedBtn.attr('aria-pressed') === 'true' ? 'dislike' : 'like';

        // AJAX request, to save the data
        $.ajax({
            method: 'POST',
            url: 'ratings.php',
            data: {
                user_id: clickedBtn.data('user'),
                action: action,
                csrf_token: csrfToken
            },
            success: function (data) {
                if (action === 'like' && data === 'liked') {
                    // The one vote moves: take it from the previous member first
                    var previous = $('.liker[aria-pressed="true"]');
                    if (previous.length) {
                        setVotes(previous.closest('.member'), getVotes(previous.closest('.member')) - 1, false);
                        setPressed(previous, false);
                    }
                    setVotes(member, getVotes(member) + 1, true);
                    setPressed(clickedBtn, true);
                    showNotice('You voted for ' + name + '.', 'success');
                } else if (action === 'dislike' && data === 'unliked') {
                    setVotes(member, getVotes(member) - 1, false);
                    setPressed(clickedBtn, false);
                    showNotice('You took your vote back from ' + name + '.', 'success');
                } else {
                    showNotice('The vote was not saved. Reload the page and try again.', 'error');
                }
                refreshLeader();
            },
            error: function (xhr) {
                showNotice(
                    xhr.status === 401 ? 'You were logged out. Log in again to vote.' :
                    'The vote was not saved. Reload the page and try again.',
                    'error'
                );
            }
        });
    });

});//document ready
