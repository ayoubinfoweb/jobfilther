<?php
session_start();
include 'connexion.php';

if (isset(($_POST['update']))) {

    $ida = $_SESSION['ida'];
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $tele = $_POST['tele'];
    $mdpa = $_POST['mdpa'];
    $idm = $_POST['idm'];
    $idvi = $_POST['idvi'];
    $mdpa_hache = password_hash($mdpa, PASSWORD_BCRYPT);


    $update_query = "UPDATE artisans SET nom='$nom', email='$email', tele='$tele', mdpa='$mdpa_hache', idm='$idm', idvi='$idvi' 
    WHERE ida=$ida";

    if (mysqli_query($conn, $update_query)) {
        echo "<script>
        alert('Profile updated successfully');
        window.location.href='singLogArt.php';
        </script>";
    } else {
        echo "<script>
        alert('Error updating profile: " . mysqli_error($conn) . "');
        window.location.href='profile_artisan.php';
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

            <?php

            $ida = $_SESSION['ida'];

            $row = mysqli_fetch_assoc(
                mysqli_query($conn, "SELECT * FROM artisans WHERE ida ='$ida'")
            );
            ?>

            <form action="" method="post" class="signup-form">

                <h2 class="login-label">Sign Up Form</h2>
                <p>Provide your personal details.</p>
                <input type="text" name="nom" value="<?php echo $row['nom'] ?>" required />
                <input type="email" name="email" value="<?php echo $row['email'] ?>" required />
                <input type="text" name="tele" value="<?php echo $row['tele'] ?>" required />
                <input type="password" name="mdpa" placeholder="Nouveau mot de passe">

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

                <button type="submit" name="update">update</button>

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