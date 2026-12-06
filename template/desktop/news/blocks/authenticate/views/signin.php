<?php
use yii\bootstrap4\Html;
?>
<div class="row">
    <div class="col-lg-6 offset-lg-3">
        <div class="ragister-account account-login">
            <h1 class="section-title title">User Login</h1>
            <div class="login-options text-center">
                <a href="#" class="facebook-login"><i class="fa fa-facebook"></i> Login with Facebook</a>
                <a href="#" class="twitter-login"><i class="fa fa-twitter"></i> Login with Twitter</a>
            </div>
            <div class="devider text-center">Or</div>
            <form id="registation-form" name="registation-form" method="post" action="#">
                <div class="form-group">
                    <label>Username</label>
                    <input type="email" name="email" class="form-control" required="required">
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required="required">
                </div>

                <div class="checkbox">
                    <label class="pull-left"><input type="checkbox" name="signing" id="signing"> Keep Me
                        Login </label>
                    <a href="#" class="pull-right ">Forgot Password </a>
                </div>
                <div class="submit-button text-center">
                    <button type="submit" class="btn btn-primary">Account Login</button>
                </div>
            </form>
            <div class="new-user text-center">
                <p>Don't have an account ? <a href="signup.html">Register Now</a></p>
            </div>
        </div>
    </div>
</div>