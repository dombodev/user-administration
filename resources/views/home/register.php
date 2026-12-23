<section class="band" id="register">
    <div class="container">
        <div class="row">
            <div class="col-lg-4">
                <h2>Register</h2>
                <p>It takes a name, an email and a password. You can add a picture afterwards.</p>
            </div>
            <form action="register.php" method="post" id="formRegister" class="col-lg-7 offset-lg-1">
                <div class="form-row">
                    <div class="form-group col-sm-6">
                        <label for="firstName">First name</label>
                        <input type="text" class="form-control" id="firstName" name="firstName" maxlength="40"
                            autocomplete="given-name" required>
                    </div>
                    <div class="form-group col-sm-6">
                        <label for="lastName">Last name</label>
                        <input type="text" class="form-control" id="lastName" name="lastName" maxlength="40"
                            autocomplete="family-name" required>
                    </div>
                </div>
                <div class="form-group">
                    <label for="email_reg">Email</label>
                    <input type="email" class="form-control" id="email_reg" name="email_reg" maxlength="40"
                        autocomplete="email" required>
                </div>
                <div class="form-row">
                    <div class="form-group col-sm-6">
                        <label for="password_reg">Password</label>
                        <input type="password" class="form-control" id="password_reg" name="password_reg"
                            minlength="6" autocomplete="new-password" aria-describedby="message" required>
                    </div>
                    <div class="form-group col-sm-6">
                        <label for="repassword">Repeat password</label>
                        <input type="password" class="form-control" id="repassword" name="repassword"
                            minlength="6" autocomplete="new-password" aria-describedby="message" required>
                    </div>
                </div>
                <p id="message" class="form-hint" aria-live="polite">At least 6 characters.</p>
                <button type="submit" class="btn btn-main">Register</button>
            </form>
        </div>
    </div>
</section>
