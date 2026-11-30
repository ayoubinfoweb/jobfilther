<?php
session_start();
include 'connexion.php';

if (isset($_POST['update'])) {

    $idc = $_SESSION['idc'];
    $nom = $_POST['nomc'];
    $email = $_POST['emailc'];
    $mdp = $_POST['mdpc'];
    $mdpa_hache = password_hash($mdp, PASSWORD_BCRYPT);


    $update_query = "UPDATE client SET nomc='$nom',mdpc='$mdpa_hache',emailc='$email' WHERE idc=$idc";

    if (mysqli_query($conn, $update_query)) {
        echo "<script>
        alert('Profile updated successfully');
        window.location.href='profile_client.php';
        </script>";
    } else {
        echo "<script>
        alert('Error updating profile: " . mysqli_error($conn) . "');
        window.location.href='profile_client.php';
        </script>";
    }
}

?>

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
            <?php
            $idc = $_SESSION['idc'];
            $row = mysqli_fetch_assoc(
                mysqli_query($conn, "SELECT * FROM client WHERE idc ='$idc'")
            );
            ?>


            <form action="" method="post" class="signup-form">

                <h2 class="login-label">Modifier le compte</h2>

                <p>Modifiez vos informations.</p>

                <input type="text" name="nomc" value="<?php echo $row['nomc']; ?>" required>

                <input type="email" name="emailc" value="<?php echo $row['emailc']; ?>" required>

                <input type="password" name="mdpc" placeholder="Nouveau mot de passe">

                <button type="submit" name="update">Mettre à jour</button>
                
                <div class="form-text">
                    <p>Already have an account? <a href="index.php" class="login-btn">Annuler</a></p>

                </div>

            </form>
        </div>
    </main>

    <!-- Script JS -->
    <script src="assets\js\scriptLogin.js"></script>
</body>

</html>