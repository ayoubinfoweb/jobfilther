<?php
session_start();
include '../connexion.php';

if (!isset($_SESSION['idad'])) {
    header("Location: login_admin.php");
    exit();
}

// Blocker/Débloquer
if (isset($_GET['bloquer'])) {
    $ida = $_GET['bloquer'];
    $block = $_GET['block'];
    mysqli_query($conn, "UPDATE artisans SET blocka='$block' WHERE ida=$ida");
    header("Location: gerer_artisans.php");
    exit();
}

// Supprimer
if (isset($_GET['supprimer'])) {
    $ida = $_GET['supprimer'];
    mysqli_query($conn, "DELETE FROM artisans WHERE ida=$ida");
    header("Location: gerer_artisans.php");
    exit();
}

$sql = "SELECT a.*, m.nom_met, v.nomv FROM artisans a 
        JOIN metires m ON a.idm = m.idm 
        JOIN villes v ON a.idvi = v.idvi 
        ORDER BY a.ida DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Gérer Artisans</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>

<body class="bg-light">

    <div class="container-fluid">
        <div class="row">
            <?php include("Sidebar.php") ?>


            <div class="col-md-9 col-lg-10 p-4">
                <div class="d-flex justify-content-between">
                    <h2><i class="bi bi-tools text-warning"></i> Gestion des artisans</h2>
                    <span class="badge bg-primary fs-6 p-2">Total: <?= mysqli_num_rows($result) ?></span>
                </div>

                <div class="card shadow mt-3">
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Nom</th>
                                    <th>Métier</th>
                                    <th>Ville</th>
                                    <th>Email</th>
                                    <th>Téléphone</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td><?= $row['ida'] ?></td>
                                        <td><strong><?= htmlspecialchars($row['nom']) ?></strong></td>
                                        <td><?= htmlspecialchars($row['nom_met']) ?></td>
                                        <td><?= htmlspecialchars($row['nomv']) ?></td>
                                        <td><?= htmlspecialchars($row['email']) ?></td>
                                        <td><?= htmlspecialchars($row['tele']) ?></td>
                                        <td>
                                            <?php if ($row['blocka'] == 'non'): ?>
                                                <span class="badge bg-success">Actif</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Bloqué</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($row['blocka'] == 'non'): ?>
                                                <a href="?bloquer=<?= $row['ida'] ?>&block=oui" class="btn btn-sm btn-warning"
                                                    onclick="return confirm('Bloquer cet artisan ?')">
                                                    <i class="bi bi-lock"></i>
                                                </a>
                                            <?php else: ?>
                                                <a href="?bloquer=<?= $row['ida'] ?>&block=non" class="btn btn-sm btn-success"
                                                    onclick="return confirm('Débloquer cet artisan ?')">
                                                    <i class="bi bi-unlock"></i>
                                                </a>
                                            <?php endif; ?>
                                            <a href="?supprimer=<?= $row['ida'] ?>" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Supprimer cet artisan ?')">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </td>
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