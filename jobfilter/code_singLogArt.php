<?php
session_start();
include 'connexion.php';


if (isset($_POST['singup'])) {

    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $tele = $_POST['tele'];
    $mdpa = $_POST['mdpa'];
    $idm = $_POST['idm'];
    $idvi = $_POST['idvi'];
    $mdpa_hache = password_hash($mdpa, PASSWORD_BCRYPT);


    // Vérifier si l'email existe déjà
    $verifier = mysqli_query($conn, "SELECT * FROM artisans WHERE email='$email'");

    if (mysqli_num_rows($verifier) > 0) {

        echo "<script>
        alert('Email déjà utilisé');
        window.location.href='singLogArt.php';
        </script>";


    } else {
        $mdpa_hache = password_hash($mdpa, PASSWORD_BCRYPT);
        $sql = "INSERT INTO artisans (nom, email, tele, mdpa, idm, idvi)
                VALUES (?, ?, ?, ?, ?, ?)";

        $sgup = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $sgup,
            "ssssii",
            $nom,
            $email,
            $tele,
            $mdpa_hache,
            $idm,
            $idvi
        );
        if (mysqli_stmt_execute($sgup)) {

            echo "
            <script>
            alert('Inscription réussie');
            window.location.href='singLogArt.php';
            </script>";

        } else {

            echo "Erreur : " . mysqli_error($conn);
        }
    }
}



if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $mdpa = $_POST['mdpa'];

    // Vérifier si l'email existe déjà
    $verifier = mysqli_query($conn, "SELECT * FROM artisans WHERE email='$email'");
    $row = mysqli_fetch_assoc($verifier);

    if (mysqli_num_rows($verifier) == 0) {

        echo "<script>
    alert('Email ou mot de passe incorrect');
    window.location.href='singLogArt.php';
    </script>";

    } elseif (!password_verify($mdpa, $row['mdpa'])) {

        echo "<script>
    alert('Email ou mot de passe incorrect');
    window.location.href='singLogArt.php';
    </script>";

    } elseif ($row['blocka'] == "oui") {

        echo "<script>
    alert('Le compte est bloqué');
    window.location.href='singLogArt.php';
    </script>";

    } else {

        $_SESSION['ida'] = $row['ida'];
        $_SESSION['idm'] = $row['idm'];
        $_SESSION['nom'] = $row['nom'];
        $_SESSION['idvi'] = $row['idvi'];
        $_SESSION['email'] = $row['email'];
        $_SESSION['tele'] = $row['tele'];

        header("Location: index.php");
    }


}


























?>