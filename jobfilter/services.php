<?php
include 'connexion.php';
session_start();

$idm = $_SESSION['idm'];
$nom_metier = mysqli_query($conn, "select nom_met from metires where idm = '$idm'");
$row = mysqli_fetch_assoc($nom_metier);
?>





<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>CodePen - Email &amp; Password Validation</title>
  <link rel='stylesheet' href='https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css'>
  <link rel="stylesheet" href="assets\css\style_services.css">

</head>

<body>
  <!-- partial:index.partial.html -->
  <div class="container">
    <header>fait le service </header>
    <form action="code_services.php" method="post" enctype="multipart/form-data">
      <div class="field email-field">

      </div>
      <div class="field create-password">
        <div class="input-field">
          <input type="text" name="titre" value=" <?php echo $row['nom_met']; ?> " readonly />
        </div>
      </div>
      <div class="field confirm-password">
        <div class="input-field">
          <input type="text" name="descp" placeholder="votre description" required />
        </div>
      </div>
      <div class="field confirm-password">
        <div class="input-field">
          <input type="number" name="prix" placeholder="votre prix" min="0" step="0.01" required />
        </div>

      </div>
      <div class="field confirm-password">
        <div class="input-field">
          <input type="file" name="photo" accept="image/* " required>
        </div>
      </div>


      <div class="input-field button">
        <input type="submit" name="submit" value="Submit Now" />
      </div>

      <div class="input-field button">
        <a href="index.php">Return to Home</a>
      </div>

    </form>
  </div>
  <!-- partial -->

</body>

</html>