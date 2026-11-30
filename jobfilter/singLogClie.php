<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Two Sided Animated Login Form</title>

    <!-- Style CSS -->
    <link rel="stylesheet" href="assets\css\styleLogin.css">
</head>

<body>
    <main>
        <div class="signup">
            <img src="Doc\img\login.png" alt="Sign Up" class="sign-up-btn">
        </div>
        <div class="login">
            <img src="Doc\img\signup.png" alt="Login" class="login-btn">
        </div>

        <div class="back-layer">
            <form action="code_singLogClie.php" method="post" class="login-form active">
                <h2 class="login-label">Login Form</h2>
                <p>Enter your login credentials.</p>
                <input type="email" name="emailc" placeholder="Email" required />
                <input type="password" name="mdpc" placeholder="Password" required />
                <button type="submit" name="login">Login</button>
                <div class="form-text">
                    <p>Don't have an account? <a href="#" class="sign-up-btn">Sign up here</a></p>
                </div>
            </form>

            <form action="code_singLogClie.php" method="post" class="signup-form">

                <h2 class="login-label">Sign Up Form</h2>
                <p>Provide your personal details.</p>
                <input type="text" name="nomc" placeholder="nom prénom" required />
                <input type="email" name="emailc" placeholder="email" required />
                <input type="password" name="mdpc" placeholder="Password" required />
                <button type="submit" name="singup">Sign Up</button>
                <div class="form-text">
                    <p>Already have an account? <a href="#" class="login-btn">Login here</a></p>
                    <p> <a href="index.php" class="login-btn">Annuler</a></p>
                </div>
            </form>
        </div>
    </main>

    <!-- Script JS -->
    <script src="assets\js\scriptLogin.js"></script>
</body>

</html>