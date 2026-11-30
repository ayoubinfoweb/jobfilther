<?php
session_start();
include 'connexion.php';

if(!isset($_SESSION['idc'])){
   echo "<script>
        alert('champ pour client');
        window.location.href='singLogArt.php';
        </script>";
}
$ids = $_POST['ids'];
$ida=$_POST['ida'];
$client_id = $_SESSION['idc'];
$datd = date('Y-m-d H:i:s');


   $sql = "INSERT INTO demandes (ids, idc, datd)
                VALUES (?, ?, ?)";

        $dmd = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param(
            $dmd,
            "iii",
            $ids,
            $client_id,
            $datd
        );
        if (mysqli_stmt_execute($dmd)) {
            $datat=mysqli_fetch_assoc(mysqli_query($conn, "SELECT tele FROM artisans WHERE ida = $ida"));
            $telephone = $datat['tele'];

            echo "
            <script>
            alert('demande réussie');
            window.location.href='https://wa.me/<?php echo $telephone ?>';
            </script>";

        } else {

            echo "Erreur : " . mysqli_error($conn);
        }




?>