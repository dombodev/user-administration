</main>

<footer class="site-footer">
    <div class="container">
        <p>Hand-written PHP by Doychin Borisov, since 2020.</p>
        <ul>
            <li><a href="https://github.com/dombodev/user-administration">Source on GitHub</a></li>
            <li><a href="https://www.linkedin.com/in/doychin-borisov/">LinkedIn</a></li>
        </ul>
    </div>
</footer>

<script>
    var csrfToken = <?php echo json_encode(Classes\Auth::csrfToken()); ?>;
    var isLogged = <?php echo json_encode((bool) $current_user); ?>;
</script>
<script src="/public/js/jquery-3.5.0.min.js"></script>
<script src="/public/js/index.js"></script>
</body>
</html>
