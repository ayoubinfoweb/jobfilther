<?php
session_start();
include '../connexion.php';

if (!isset($_SESSION['idad'])) {
    header("Location: login_admin.php");
    exit();
}

// Blocker/Débloquer
if (isset($_GET['bloquer'])) {
    $idc = $_GET['bloquer'];
    $block = $_GET['block'];
    mysqli_query($conn, "UPDATE client SET blockc='$block' WHERE idc=$idc");
    header("Location: gerer_clients.php");
    exit();
}

// Supprimer
if (isset($_GET['supprimer'])) {
    $idc = $_GET['supprimer'];
    mysqli_query($conn, "DELETE FROM client WHERE idc=$idc");
    header("Location: gerer_clients.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM client ORDER BY idc DESC");
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Gérer Clients</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>

<body class="bg-light">

    <div class="container-fluid">
        <div class="row">
            <?php include("Sidebar.php") ?>
            <div class="col-md-9 col-lg-10 p-4">
                <div class="d-flex justify-content-between">
                    <h2><i class="bi bi-people text-warning"></i> Gestion des clients</h2>
                    <span class="badge bg-primary fs-6 p-2">Total: <?= mysqli_num_rows($result) ?></span>
                </div>

                <div class="card shadow mt-3">
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Nom</th>
                                    <th>Email</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td><?= $row['idc'] ?></td>
                                        <td><strong><?= htmlspecialchars($row['nomc']) ?></strong></td>
                                        <td><?= htmlspecialchars($row['emailc']) ?></td>
                                        <td>
                                            <?php if ($row['blockc'] == 'non'): ?>
                                                <span class="badge bg-success">Actif</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Bloqué</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if ($row['blockc'] == 'non'): ?>
                                                <a href="?bloquer=<?= $row['idc'] ?>&block=oui" class="btn btn-sm btn-warning"
                                                    onclick="return confirm('Bloquer ce client ?')">
                                                    <i class="bi bi-lock"></i>
                                                </a>
                                            <?php else: ?>
                                                <a href="?bloquer=<?= $row['idc'] ?>&block=non" class="btn btn-sm btn-success"
                                                    onclick="return confirm('Débloquer ce client ?')">
                                                    <i class="bi bi-unlock"></i>
                                                </a>
                                            <?php endif; ?>
                                            <a href="?supprimer=<?= $row['idc'] ?>" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Supprimer ce client ?')">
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