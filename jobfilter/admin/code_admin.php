<?php
session_start();
include "../connexion.php";

$user = $_POST['user'];
$mdpad = $_POST['mdpad'];

// Vérifier si l'email existe déjà
$verifier = mysqli_query($conn, "SELECT * FROM admin WHERE user='$user'");
$row = mysqli_fetch_assoc($verifier);

if (mysqli_num_rows($verifier) == 0) {


    echo "<script>
        alert('Email ou mot de pass incorect');
        window.location.href='admin.php';
        </script>";

} elseif (!password_verify($mdpad, $row['mdpad'])) {

    echo "<script>
    alert('Email ou mot de passe incorrect1');
    window.location.href='admin.php';
    </script>";

} else {
    echo "<script>
        alert('bonjour');
        window.location.href='dashboard.php';
        </script>";
}

$_SESSION['idad'] = $row['idad'];
$_SESSION['user'] = $row['user'];
