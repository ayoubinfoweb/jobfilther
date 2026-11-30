<?php include 'connexion.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Two Sided Animated Login Form</title>

    <!-- Style CSS -->
    <link rel="stylesheet" href="assets\css\styleLogin.css">
    <link rel="stylesheet" href="assets\css\responsive.css">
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
            <form action="code_singLogArt.php" method="post" class="login-form active">
                <h2 class="login-label">Login Form</h2>
                <p>Enter your login credentials.</p>
                <input type="email" name="email" placeholder="Email" required />
                <input type="password" name="mdpa" placeholder="Password" required />
                <button type="submit" name="login">Login</button>
                <div class="form-text">
                    <p>Don't have an account? <a href="#" class="sign-up-btn">Sign up here</a></p>
                </div>
            </form>


            <form action="code_singLogArt.php" method="post" class="signup-form">

                <h2 class="login-label">Sign Up Form</h2>
                <p>Provide your personal details.</p>
                <input type="text" name="nom" placeholder="nom prénom" required />
                <input type="email" name="email" placeholder="Email" required />
                <input type="text" name="tele" placeholder="telephone" required />
                <input type="password" name="mdpa" placeholder="Password" required />

                <select name="idm" aria-label="Default select" required>
                    <option>choisir métier</option>
                    <?php
                    $met = mysqli_query($conn, "select*from metires");
                    while ($data_met = mysqli_fetch_assoc($met)) {
                        ?>
                        <option value="<?php echo $data_met['idm'] ?>"> <?php echo $data_met['nom_met'] ?> </option>
                    <?php } ?>
                </select>

                <select name="idvi">

                    <option>choisir votre ville </option>

                    <?php
                    $ville = mysqli_query($conn, "select * from villes");

                    while ($data_ville = mysqli_fetch_assoc($ville)) {
                        ?>
                        <option value="<?php echo $data_ville['idvi'] ?>"> <?php echo $data_ville['nomv'] ?> </option>
                    <?php } ?>

                </select>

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