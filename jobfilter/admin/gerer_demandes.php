<?php
session_start();
include '../connexion.php';

if (!isset($_SESSION['idad'])) {
    header("Location: login_admin.php");
    exit();
}



// Supprimer une demande
if (isset($_GET['supprimer'])) {
    $idd = $_GET['supprimer'];
    mysqli_query($conn, "DELETE FROM demandes WHERE idd=$idd");
    header("Location: gerer_demandes.php");
    exit();
}

$sql = "SELECT d.*, c.nomc, s.titre FROM demandes d 
        JOIN client c ON d.idc = c.idc 
        JOIN services s ON d.ids = s.ids 
        ORDER BY d.idd DESC";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Gérer Demandes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>

<body class="bg-light">

    <div class="container-fluid">
        <div class="row">
            <?php include("Sidebar.php") ?>
            <div class="col-md-9 col-lg-10 p-4">
                <div class="d-flex justify-content-between">
                    <h2><i class="bi bi-chat-dots text-warning"></i> Gestion des demandes</h2>
                    <span class="badge bg-primary fs-6 p-2">Total: <?= mysqli_num_rows($result) ?></span>
                </div>

                <div class="card shadow mt-3">
                    <div class="card-body p-0">
                        <table class="table table-hover mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Client</th>
                                    <th>Service</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                                    <tr>
                                        <td>#<?= $row['idd'] ?></td>
                                        <td><strong><?= htmlspecialchars($row['nomc']) ?></strong></td>
                                        <td><?= htmlspecialchars($row['titre']) ?></td>
                                        <td>
                                            <a href="?supprimer=<?= $row['idd'] ?>" class="btn btn-sm btn-danger"
                                                onclick="return confirm('Supprimer cette demande ?')">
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