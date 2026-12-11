<?php
session_start();

/*
  لاحقًا:
  - إذا كان المستخدم مسجّل دخول → redirect
  if (isset($_SESSION['manager_id'])) {
      header("Location: dashboard.php");
      exit;
  }
*/
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manager Login | Vase</title>
    <link rel="stylesheet" href="signup.css">
</head>
<body>

<!-- ========== LOADING SCREEN ========== -->
<div id="loading-screen">
    <div class="dots">
        <span></span>
        <span></span>
        <span></span>
    </div>
</div>

<div class="dropdown-overlay"></div>
<div id="auth-popup" class="auth-overlay">
    <div class="auth-popup-inner auth-root">


        <div class="container">

            <div class="form-box Login">

                <!-- ===== LOGIN VIEW ===== -->
                <div class="login-view active">
                    <h2>Login</h2>

                    <div class="input-box">
                        <input type="text" name="username" required>
                        <label>Username</label>
                    </div>

                    <div class="input-box">
                        <input type="password" name="password" required>
                        <label>Password</label>
                    </div>

                    <div class="forgot-password">
                        <a href="#" class="ForgotLink">Forgot password?</a>
                    </div>

                    <button class="btn">Login</button>
                </div>


                <!-- ===== FORGOT PASSWORD VIEW ===== -->
                <div class="forgot-view">
                    <h2>Forgot Password?</h2>
                    <p>Enter your email and we’ll send you a code.</p>

                    <div class="success-message" id="emailSuccess">
                        Verification code sent successfully.
                    </div>

                    <div class="input-box">
                        <input type="email" name="email" required>
                        <label>Email Address</label>
                    </div>

                    <div class="input-box code-box">
                        <input type="text" name="code" maxlength="6">
                        <label>Verification Code</label>
                    </div>

                    <button class="btn forgot-btn">Send Code</button>

                    <a href="#" class="BackToLogin">← Back to Login</a>
                </div>


                <!-- ===== RESET PASSWORD VIEW ===== -->
                <div class="reset-view">
                    <h2>Reset Password</h2>

                    <div class="input-box">
                        <input type="password" name="new_password" required>
                        <label>New Password</label>
                    </div>

                    <div class="input-box">
                        <input type="password" name="confirm_password" required>
                        <label>Confirm Password</label>
                    </div>

                    <button class="btn reset-btn">Reset Password</button>

                    <div class="success-message" id="resetSuccess" style="display:none;">
                        Password updated successfully.
                    </div>

                    <a href="#" class="BackToLogin">← Back to Login</a>
                </div>
                <div class="regi-link animation">
                    <p>
                        Don't have an account? <br>
                        <a href="#" class="SignUpLink">Sign Up</a>
                    </p>
                </div>

            </div>


            <div class="info-content Login">

                <!-- الصورة -->
                <div class="image-layer"></div>

                <!-- النص -->
                <div class="text">
                    <h2>WELCOME BACK!</h2>
                    <p>
                        We are happy to have you with us again.
                        If you need anything, we are here to help.
                    </p>
                </div>

            </div>


            <div class="form-box Register">
                <h2 class="animation">Register</h2>

                <form id="registerForm">
                    <div class="input-box">
                        <input type="text" name="name" id="regName" required>
                        <label>Username</label>
                    </div>

                    <div class="input-box">
                        <input type="email" name="email" id="regEmail" required>
                        <label>Email</label>
                    </div>

                    <div class="input-box">
                        <input type="password" name="password" id="regPassword" required>
                        <label>Password</label>
                    </div>

                    <div class="input-box">
                        <button type="submit" class="btn">Register</button>
                    </div>

                    <div class="success-message" id="registerMsg"></div>

                    <div class="regi-link">
                        <p>Already have an account?
                            <a href="#" class="SignInLink">Sign In</a>
                        </p>
                    </div>
                </form>
            </div>



            <div class="info-content Register">
                <div class="image-layer"></div>
                <div class="text">
                <h2 class="animation" style="--li:17; --S:0">WELCOME!</h2>
                <p class="animation" style="--li:18; --S:1">
                    We’re delighted to have you here. If you need any assistance, feel free to reach out.
                </p>
            </div>
            </div>
            <!-- ========== FORGOT PASSWORD ========== -->

            <div class="form-box Forgot">

                <h2>Forgot Password?</h2>
                <p>Enter your email to receive a verification code.</p>

                <!-- SUCCESS MESSAGE -->
                <div class="success-message" id="emailSuccess">
                    A verification code has been sent to your email.
                </div>

                <!-- EMAIL -->
                <div class="input-box">
                    <input type="email" required>
                    <label>Email Address</label>
                </div>

                <!-- CODE (مخفي بالبداية) -->
                <div class="input-box code-box">
                    <input type="text" maxlength="6">
                    <label>Verification Code</label>
                </div>

                <!-- BUTTON -->
                <button class="btn forgot-btn">Send Code</button>

                <div class="regi-link">
                    <a href="#" class="BackToLogin">← Back to Login</a>
                </div>
            </div>
            <div class="form-box Reset">
                <h2>Reset Password</h2>

                <div class="input-box">
                    <input type="password" required>
                    <label>New Password</label>
                </div>

                <div class="input-box">
                    <input type="password" required>
                    <label>Confirm Password</label>
                </div>

                <button class="btn reset-btn">Reset Password</button>

                <div class="success-message" id="resetSuccess">
                    Your password has been updated successfully.
                </div>
            </div>




        </div>
    </div>
</div>



<script src="signup.js"></script>
</body>
</html>
