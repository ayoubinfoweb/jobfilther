<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "les_artisans";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Erreur de connexion : " . mysqli_connect_error());
}

?>








