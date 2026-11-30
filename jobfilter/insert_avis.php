<?php
session_start();
include 'connexion.php';
if(!isset($_SESSION['idc'])){
   echo "<script>
        alert('champ pour client');
        window.location.href='singLogArt.php';
        </script>";
}

$idc = $_SESSION['idc'];
$ids = $_POST['ids'];
$cmt = $_POST['cmt'];
$not = $_POST['not'];
$datev = date('Y-m-d H:i:s');

// Préparer la requête
$stmt = mysqli_prepare($conn, "INSERT INTO avis (idc, ids, cmt, `not`, datev)
                               VALUES (?, ?, ?, ?, ?)");

// Associer les paramètres
mysqli_stmt_bind_param($stmt, "iisis", $idc, $ids, $cmt, $not, $datev);

// Exécuter la requête
if (mysqli_stmt_execute($stmt)) {
    echo "<script>
        window.location.href='avis.php?ids=" . $ids . "';
        </script>";
} else {
    echo "Erreur : " . mysqli_stmt_error($stmt);
}


?>