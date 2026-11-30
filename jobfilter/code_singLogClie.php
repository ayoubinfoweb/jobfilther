<?php
session_start();
include 'connexion.php';


if (isset($_POST['singup'])) {

    $nomc = $_POST['nomc'];
    $emailc = $_POST['emailc'];
    $mdpc = $_POST['mdpc'];
    $mdpc_hache = password_hash($mdpc, PASSWORD_BCRYPT);



    // Vérifier si l'email existe déjà
    $verifier = mysqli_query($conn, "SELECT * FROM client WHERE emailc='$emailc'");

    if (mysqli_num_rows($verifier) > 0) {

        echo "<script>
        alert('Email déjà utilisé');
        window.location.href='singLogClie.php';
        </script>";


    } else {
        $sql = "INSERT INTO client (nomc, emailc, mdpc)
                VALUES (?, ?, ?)";

        $sgup = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $sgup,
            "sss",
            $nomc,
            $emailc,
            $mdpc_hache,
        );
        if (mysqli_stmt_execute($sgup)) {

            echo "
            <script>
            alert('Inscription réussie');
            window.location.href='singLogClie.php';
            </script>";

        } else {

            echo "Erreur : " . mysqli_error($conn);
        }
    }
}



if (isset($_POST['login'])) {

    $emailc = $_POST['emailc'];
    $mdpc = $_POST['mdpc'];

    // Vérifier si l'email existe déjà
    $verifier = mysqli_query($conn, "SELECT * FROM client WHERE emailc ='$emailc'");
    $row = mysqli_fetch_assoc($verifier);

    if (mysqli_num_rows($verifier) == 0) {

        echo "<script>
    alert('Email ou mot de passe incorrect');
    window.location.href='singLogClie.php';
    </script>";

    } elseif (!password_verify($mdpc, $row['mdpc'])) {

        echo "<script>
    alert('Email ou mot de passe incorrect');
    window.location.href='singLogClie.php';
    </script>";

    } elseif ($row['blocka'] == "oui") {

        echo "<script>
    alert('Le compte est bloqué');
    window.location.href='singLogClie.php';
    </script>";

    } else {

        $_SESSION['idc'] = $row['idc'];
        $_SESSION['nomc'] = $row['nomc'];
        $_SESSION['emailc'] = $row['emailc'];

        header("Location: index.php");
    }


}



























?>