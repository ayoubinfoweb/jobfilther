<?php
session_start();
include '../connexion.php';

if(!isset($_SESSION['idad'])){
    header("Location:admin.php");
    exit();
}

// Statistiques
$total_artisans = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM artisans"))['total'];
$total_clients = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM client"))['total'];
$total_services = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM services"))['total'];
$total_demandes = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM demandes"))['total'];
$artisans_block = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM artisans WHERE blocka='oui'"))['total'];
$clients_block = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM client WHERE blockc='oui'"))['total'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">

<div class="container-fluid">
    <div class="row">
        
    <?php include ("Sidebar.php")?>
        
        <!-- Main -->
        <div class="col-md-9 col-lg-10 p-4">
            <h2><i class="bi bi-speedometer2 text-warning"></i> Tableau de bord</h2>
            
            <!-- Statistiques -->
            <div class="row g-4 mt-3">
                <div class="col-md-3">
                    <div class="card bg-primary text-white shadow">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div><h6>Artisans</h6><h2><?= $total_artisans ?></h2></div>
                                <i class="bi bi-tools fs-1 opacity-50"></i>
                            </div>
                            <small>Bloqués: <?= $artisans_block ?></small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white shadow">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div><h6>Clients</h6><h2><?= $total_clients ?></h2></div>
                                <i class="bi bi-people fs-1 opacity-50"></i>
                            </div>
                            <small>Bloqués: <?= $clients_block ?></small>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white shadow">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div><h6>Services</h6><h2><?= $total_services ?></h2></div>
                                <i class="bi bi-box fs-1 opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark shadow">
                        <div class="card-body">
                            <div class="d-flex justify-content-between">
                                <div><h6>Demandes</h6><h2><?= $total_demandes ?></h2></div>
                                <i class="bi bi-chat-dots fs-1 opacity-50"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Dernières demandes -->
            <div class="card mt-4 shadow">
                <div class="card-header bg-white">
                    <h5><i class="bi bi-clock-history"></i> Dernières demandes</h5>
                </div>
                <div class="card-body p-0">
                    <table class="table table-hover mb-0">
                        <thead class="table-dark">
                            <tr><th>ID</th><th>Client</th><th>Service</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                            <?php
                            $sql = "SELECT d.*, c.nomc, s.titre FROM demandes d 
                                    JOIN client c ON d.idc = c.idc 
                                    JOIN services s ON d.ids = s.ids 
                                    ORDER BY d.idd DESC LIMIT 5";
                            $result = mysqli_query($conn, $sql);
                            while($row = mysqli_fetch_assoc($result)):
                            ?>
                            <tr>
                                <td>#<?= $row['idd'] ?></td>
                                <td><?= htmlspecialchars($row['nomc']) ?></td>
                                <td><?= htmlspecialchars($row['titre']) ?></td>
                                <td><a href="gerer_demandes.php" class="btn btn-sm btn-primary">Voir</a></td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>