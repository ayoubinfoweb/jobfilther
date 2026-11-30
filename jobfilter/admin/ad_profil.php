<?php
session_start();
include "../connexion.php";

if(!isset($_SESSION['idad'])){
    header("Location:admin.php");
    exit();
}

if (isset($_POST['update'])) {

    $idad = $_SESSION['idad'] ;
    $user = $_POST['user'];
    $mdpad = $_POST['mdpad'];
    $mdpad_hache = password_hash($mdpad, PASSWORD_BCRYPT);

    


    $update_query = "UPDATE admin SET user='$user',mdpad='$mdpad_hache' WHERE  idad = '$idad'";

    if (mysqli_query($conn, $update_query)) {
        echo "<script>
        alert('Profile updated successfully');
        window.location.href='admin.php';
        </script>";
    } else {
        echo "<script>
        alert('Error updating profile: " . mysqli_error($conn) . "');
        window.location.href='admin.php';
        </script>";
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Animated Glassmorphism Login Page | @codingstella</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <section>
        <div class="leaves">
            <div class="set">
                <div><img src="leaf_01.png"></div>
                <div><img src="leaf_02.png"></div>
                <div><img src="leaf_03.png"></div>
                <div><img src="leaf_04.png"></div>
                <div><img src="leaf_01.png"></div>
                <div><img src="leaf_02.png"></div>
                <div><img src="leaf_03.png"></div>
                <div><img src="leaf_04.png"></div>
            </div>
        </div>
        <img src="bg.jpg" class="bg">
        <img src="girl.png" class="girl">
        <img src="trees.png" class="trees">
        <div class="login">
            <h2>Mettre à jour</h2>
            <form action="" method="post">
                <div class="inputBox">
                    <input type="text" name="user" placeholder="<?php echo $_SESSION['user'] ?>">
                </div>
                <div class="inputBox">
                    <input type="password" name="mdpad" placeholder="Password">
                </div>
                <div class="inputBox">
                    <input type="submit" value="Mettre à jour" name="update" id="btn">
                </div>
            </form>
        </div>

    </section>
</body>

</html>