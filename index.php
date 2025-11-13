<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Signup System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <div class="container">
        <!-- Signup Form -->
        <div id="signupForm" class="form-container">
            <h2>Create Account</h2>
            <p class="subtitle">Sign up to get started</p>
            
            <form id="signup" action = "signup.php" method = "POST" >
                <div class="input-group">
                    <label for="signup-name">Full Name</label>
                    <input name="signup-name" type="text" id="signup-name" required>
                    <div class="error" id="name-error">Please enter your name</div>
                </div>

                <div class="input-group">
                    <label for="signup-email">Email Address</label>
                    <input name="signup-email" type="email" id="signup-email" required>
                    <div class="error" id="signup-email-error">Please enter a valid email</div>
                </div>

                <div class="input-group">
                    <label for="signup-password">Password</label>
                    <input name="signup-password" type="password" id="signup-password" required>
                    <p class="password-requirements">Minimum 8 characters, include number, </p>
                    <div class="error" id="signup-password-error">Password doesn't meet requirements</div>
                </div>

                <div class="input-group">
                    <label for="signup-confirm-password">Confirm Password</label>
                    <input name="signup-confirm-password" type="password" id="signup-confirm-password" required>
                    <div class="error" id="confirm-password-error">Passwords don't match</div>
                </div>

                <button type="submit">Sign Up</button>
            </form>

            <div class="switch-form">
                Already have an account? <a id="showLogin">Login here</a>
            </div>
        </div>

        <!-- Login Form -->
        <div id="loginForm" class="form-container hidden">
            <h2>Welcome Back</h2>
            <p class="subtitle">Login to your account</p>
            
            <form id="login" action = "login.php" method = "POST">
                <div class="input-group">
                    <label for="login-email">Email Address</label>
                    <input name="login-email" type="email" id="login-email" required>
                    <div class="error" id="login-email-error">Please enter your email</div>
                </div>

                <div class="input-group">
                    <label for="login-password">Password</label>
                    <input name="login-password" type="password" id="login-password" required>
                    <div class="error" id="login-password-error">Please enter your password</div>
                </div>

                <div class="error" id="login-error">Invalid email or password</div>

                <button type="submit">Login</button>
            </form>

            <div class="switch-form">
                Don't have an account? <a id="showSignup">Sign up here</a>
            </div>
        </div>
    </div>

    <script src="script.js"></script>
</body>
</html>