<?php
session_start();
include 'connexion.php';
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Votre Avis</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="assets/css/avis.css">
</head>

<body>
    <a href="index.php" class="btn text-white" style="background-color: #e600a5; border-color: #e600a5;">
        Annuler
    </a>

    <div class="container-custom">

        <!-- ============ FORMULAIRE ============ -->
        <form action="insert_avis.php" method="POST" class="form-avis">

            <h3>📝 Laisser votre avis</h3>

            <input type="hidden" name="ids" value="<?php echo $_GET['ids']; ?>">

            <div class="form-group">
                <label><i class="fas fa-star" style="color:#e600a5;"></i> Votre note</label>
                <select name="not" class="form-control" required>
                    <option value="">Choisir une note</option>
                    <option value="5">⭐⭐⭐⭐⭐ Excellent</option>
                    <option value="4">⭐⭐⭐⭐ Très bien</option>
                    <option value="3">⭐⭐⭐ Bien</option>
                    <option value="2">⭐⭐ Moyen</option>
                    <option value="1">⭐ Mauvais</option>
                </select>
            </div>

            <div class="form-group">
                <label><i class="fas fa-comment" style="color:#e600a5;"></i> Votre commentaire</label>
                <textarea name="cmt" class="form-control" rows="5" placeholder="Écrivez votre commentaire..."
                    required></textarea>
            </div>

            <button type="submit" class="btn-avis">
                <i class="fas fa-paper-plane">Envoyer l'avis</i>
            </button>

        </form>

        <!-- ============ LISTE DES AVIS ============ -->
        <?php
        $ids = $_GET['ids'];
        $sql = mysqli_query($conn, "SELECT avis.*, client.nomc 
                                FROM avis 
                                JOIN client ON avis.idc = client.idc 
                                WHERE avis.ids = $ids 
                                ORDER BY avis.datev DESC");

        if (mysqli_num_rows($sql) > 0) {
            while ($avis = mysqli_fetch_assoc($sql)) { ?>
                <div class="card avis-card shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start flex-wrap">
                            <div>
                                <h5 class="avis-nom">
                                    <i class="fas fa-user-circle"></i>
                                    <?php echo htmlspecialchars($avis['nomc']); ?>
                                </h5>
                                <span class="avis-date">
                                    <i class="far fa-calendar-alt"></i>
                                    <?php echo date('d/m/Y à H:i', strtotime($avis['datev'])); ?>
                                </span>
                            </div>
                            <div class="mt-2 mt-sm-0">
                                <?php
                                for ($i = 1; $i <= 5; $i++) {
                                    if ($i <= $avis['not']) {
                                        echo '<span class="etoile">★</span>';
                                    } else {
                                        echo '<span style="color:#ddd;font-size:22px;">★</span>';
                                    }
                                }
                                ?>
                            </div>
                        </div>
                        <hr>
                        <p class="commentaire">
                            <?php echo nl2br(htmlspecialchars($avis['cmt'])); ?>
                        </p>
                    </div>
                </div>
            <?php }
        } else { ?>
            <div class="empty-avis">
                <i class="far fa-comment-dots"></i>
                <h4>Aucun avis pour le moment</h4>
                <p>Soyez le premier à donner votre avis !</p>

            </div>
        <?php } ?>

    </div>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>