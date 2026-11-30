<?php
include 'connexion.php';
session_start();

$ida = $_SESSION['ida'];
$titre = $_POST['titre'];
$descrption = $_POST['descp'];
$prix = $_POST['prix'];
$date_envoi = date("Y-m-d H:i:s");
$nomPhoto = $_FILES['photo']['name'];
$tmpPhoto = $_FILES['photo']['tmp_name'];
$chemin = "Doc/img/" . $nomPhoto;


$sql = "INSERT INTO services (ida , titre , descp , prix, image, d_envoi)
                VALUES (?, ?, ?, ?, ?, ?)";

$srv = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $srv,
    "isssss",
    $ida,
    $titre,
    $descrption,
    $prix,
    $chemin,
    $date_envoi,


);
if (move_uploaded_file($tmpPhoto, $chemin)) {
    echo "Image enregistrée avec succès.";
} else {
    echo "Erreur : l'image n'a pas été enregistrée.";
}

if (mysqli_stmt_execute($srv)) {

    echo "
            <script>
            alert(' réussie insertion service');
            window.location.href='services.php';
            </script>";


} else {

    echo "Erreur : " . mysqli_error($conn);
}













?>