<?php
if (isset($_GET['ids'])) {
    $ids = $_GET['ids'];

    include 'connexion.php';

    $supprimer = mysqli_query($conn, "DELETE FROM services WHERE ids = $ids");
    if ($supprimer) {
        echo "<script>alert('Service supprimé avec succès.');</script>";
        echo "<script>window.location.href='mes_services.php';</script>";
    } else {
        echo "<script>alert('Erreur lors de la suppression du service.');</script>";
    }
} else {
    echo "<script>alert('ID de service manquant.');</script>";
}



?>