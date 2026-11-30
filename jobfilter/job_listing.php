<?php
include 'connexion.php';
?>


<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Job board HTML-5 Template </title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="manifest" href="site.webmanifest">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">

    <!-- CSS here -->
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
    <link rel="stylesheet" href="assets/css/price_rangs.css">
    <link rel="stylesheet" href="assets/css/flaticon.css">
    <link rel="stylesheet" href="assets/css/slicknav.css">
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/magnific-popup.css">
    <link rel="stylesheet" href="assets/css/fontawesome-all.min.css">
    <link rel="stylesheet" href="assets/css/themify-icons.css">
    <link rel="stylesheet" href="assets/css/slick.css">
    <link rel="stylesheet" href="assets/css/nice-select.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <?php include 'header.php'; ?>
    <!-- Preloader Start -->
    <div id="preloader-active">
        <div class="preloader d-flex align-items-center justify-content-center">
            <div class="preloader-inner position-relative">
                <div class="preloader-circle"></div>
                <div class="preloader-img pere-text">
                    <img src="assets/img/logo/logo.png" alt="">
                </div>
            </div>
        </div>
    </div>
    <!-- Preloader Start -->
    <main>
        <!-- Hero Area Start-->
        <div class="slider-area ">
            <div class="single-slider section-overly slider-height2 d-flex align-items-center"
                data-background="assets/img/hero/about.jpg">
                <div class="container">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="hero-cap text-center">
                                <h2>Les Services</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Hero Area End -->
        <!-- Job List Area Start -->
        <div class="job-listing-area pt-120 pb-120">
            <div class="container">
                <div class="row">
                    <!-- Left content -->
                    <div class="col-xl-3 col-lg-3 col-md-4">
                        <div class="row">
                            <div class="col-12">
                                <div class="small-section-tittle2 mb-45">
                                    <div class="ion"> <svg xmlns="http://www.w3.org/2000/svg"
                                            xmlns:xlink="http://www.w3.org/1999/xlink" width="20px" height="12px">
                                            <path fill-rule="evenodd" fill="rgb(27, 207, 107)"
                                                d="M7.778,12.000 L12.222,12.000 L12.222,10.000 L7.778,10.000 L7.778,12.000 ZM-0.000,-0.000 L-0.000,2.000 L20.000,2.000 L20.000,-0.000 L-0.000,-0.000 ZM3.333,7.000 L16.667,7.000 L16.667,5.000 L3.333,5.000 L3.333,7.000 Z" />
                                        </svg>
                                    </div>
                                    <h4>Filter Jobs</h4>
                                </div>
                            </div>
                        </div>
                        <!-- Job Category Listing start -->
                        <div class="job-category-listing mb-50">
                            <!-- single one -->
                            <div class="single-listing">
                                <div class="small-section-tittle2">
                                    <h4>Job Category</h4>
                                </div>
                                <!-- Select job items start -->
                                <div class="select-job-items2 ">
                                    <form method="get">
                                        <select name="idm" class="form-control">

                                            <option value="">All Category</option>
                                            <?php
                                            // Récupérer toutes les catégories
                                            $cat = mysqli_query($conn, "SELECT * FROM categories");


                                            while ($c = mysqli_fetch_assoc($cat)) {
                                                // Afficher le nom de la catégorie
                                            
                                                echo '<optgroup label="' . $c['nom_cat'] . '">';

                                                $idcat = $c['idcat'];
                                                // Récupérer les métiers de cette catégorie
                                                $met = mysqli_query($conn, "SELECT * FROM metires WHERE idcat = " . $c['idcat']);

                                                while ($m = mysqli_fetch_assoc($met)) {
                                                    echo '<option  value="' . $m['idm'] . '">' . $m['nom_met'] . '</option>';
                                                }
                                                echo '</optgroup>';


                                            }

                                            ?>

                                        </select>

                                        <input type="submit" value="recherche" name="metr">

                                    </form>

                                </div>
                                <!--  Select job items End-->
                                <!-- select-Categories start -->
                                <div class="select-Categories pt-40 pb-50">
                                </div>
                                <!-- select-Categories End -->
                            </div>
                            <!-- single two -->
                            <div class="single-listing">
                                <div class="small-section-tittle2">
                                    <h4>Job Location</h4>
                                </div>
                                <!-- Select job items start -->
                                <div class="select-job-items2">
                                    <form method="get">
                                        <select name="idvi" class="form-control">

                                            <option value="">Anywhere</option>

                                            <?php
                                            $location = mysqli_query($conn, "select * from villes ");
                                            while ($ln = mysqli_fetch_assoc($location)) {

                                                echo '<option  value="' . $ln['idvi'] . '"> ' . $ln['nomv'] . ' </option>';

                                            }

                                            ?>
                                        </select>

                                        <input type="submit" value="recherche" name="locn">
                                    </form>
                                </div>
                                <!--  Select job items End-->
                                <!-- select-Categories start -->
                                <div class="select-Categories pt-40 pb-50">
                                    <form method="get">
                                        <input type="submit" value="tout" name="tout">
                                    </form>


                                </div>
                                <!-- select-Categories End -->
                            </div>
                            <div class="single-listing">
                                <!-- Range Slider Start -->
                                <!-- Range Slider End -->
                            </div>
                        </div>
                        <!-- Job Category Listing End -->
                    </div>
                    <!-- Right content -->
                    <div class="col-xl-9 col-lg-9 col-md-8">
                        <!-- Featured_job_start -->
                        <section class="featured-job-area">
                            <div class="container">
                                <!-- Count of Job list Start -->
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="count-job mb-35">
                                            <!-- Select job items start -->
                                            <!--  Select job items End-->
                                        </div>
                                    </div>
                                </div>
                                <!-- Count of Job list End -->
                                <!-- single-job-content -->
                                <?php

                                $limit = 5; // Nombre de services par page
                                
                                $page = isset($_GET['page']) ? (int) $_GET['page'] : 1;

                                if ($page < 1) {
                                    $page = 1;
                                }

                                $start = ($page - 1) * $limit;

                                $countQuery = "SELECT COUNT(*) AS total
FROM services, artisans, villes
WHERE services.ida = artisans.ida
AND artisans.idvi = villes.idvi

";

                                if (!empty($_GET['idm'])) {
                                    $idm = (int) $_GET['idm'];
                                    $countQuery .= " AND artisans.idm = $idm";
                                }

                                if (!empty($_GET['idvi'])) {
                                    $idvi = (int) $_GET['idvi'];
                                    $countQuery .= " AND artisans.idvi = $idvi";
                                }

                                $countResult = mysqli_query($conn, $countQuery);
                                $total = mysqli_fetch_assoc($countResult)['total'];
                                $total_pages = ceil($total / $limit);


                                $requete = "SELECT *
FROM services, artisans, villes
WHERE services.ida = artisans.ida
AND artisans.idvi = villes.idvi

";

                                // Filtre par métier
                                if (!empty($_GET['idm'])) {
                                    $idm = (int) $_GET['idm'];
                                    $requete .= " AND artisans.idm = $idm";
                                }

                                // Filtre par ville
                                if (!empty($_GET['idvi'])) {
                                    $idvi = (int) $_GET['idvi'];
                                    $requete .= " AND artisans.idvi = $idvi";
                                }
                                $requete .= " LIMIT $start,$limit";

                                $sql = mysqli_query($conn, $requete);

                                while ($serv = mysqli_fetch_assoc($sql)) {

                                    ?>

                                    <div class="single-job-items mb-30">
                                        <div class="job-items">
                                            <div class="company-img">
                                                <a href="#"><img src="<?php echo $serv['image']; ?>" alt="" width="50"
                                                        height="50"></a>
                                            </div>
                                            <div class="job-tittle job-tittle2">
                                                <a href="#">
                                                    <h4><?php echo $serv['nom']; ?></h4>
                                                </a>
                                                <ul>
                                                    <li><?php echo ' Mon metier : ' . $serv['titre']; ?></li>

                                                    <li><i class="fas fa-map-marker-alt"></i><?php echo $serv['nomv']; ?>
                                                    </li>

                                                    <li><?php echo $serv['prix']; ?> DH </li>
                                                </ul>
                                            </div>
                                        </div>
                                        <div class="items-link items-link2 f-right">
                                            <?php $ids = $serv['ids'];
                                            ?>

                                            <a href="job_details.php?ids=<?php echo $ids ?> ">VOIR PLUS</a>

                                            <?php $temps = time() - strtotime($serv['d_envoi']); ?>

                                            <span>
                                                <?php
                                                $datePublication = new DateTime($serv['d_envoi']);
                                                $dateActuelle = new DateTime();
                                                $diff = $datePublication->diff($dateActuelle);

                                                if ($diff->y > 0) {
                                                    echo "Il y a " . $diff->y . " an(s)";
                                                } elseif ($diff->m > 0) {
                                                    echo "Il y a " . $diff->m . " mois";
                                                } elseif ($diff->d > 0) {
                                                    echo "Il y a " . $diff->d . " jour(s)";
                                                } elseif ($diff->h > 0) {
                                                    echo "Il y a " . $diff->h . " heure(s)";
                                                } elseif ($diff->i > 0) {
                                                    echo "Il y a " . $diff->i . " minute(s)";
                                                } else {
                                                    echo "À l'instant";
                                                }
                                                ?>
                                            </span>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        </section>
                        <!-- Featured_job_end -->
                    </div>
                </div>
            </div>
        </div>
        <!-- Job List Area End -->
        <!--Pagination Start  -->
        <div class="pagination-area pb-115 text-center">
            <div class="container">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="single-wrap d-flex justify-content-center">
                            <nav aria-label="Page navigation example">
                                <ul class="pagination justify-content-start">

                                    <!-- Page précédente -->
                                    <?php if ($page > 1) { ?>
                                        <li class="page-item">
                                            <a class="page-link" href="?page=<?php echo $page - 1; ?>
                                       <?php if (isset($_GET['idm']))
                                           echo '&idm=' . $_GET['idm']; ?>
                                       <?php if (isset($_GET['idvi']))
                                           echo '&idvi=' . $_GET['idvi']; ?>">
                                                <span class="ti-angle-left"></span>
                                            </a>
                                        </li>
                                    <?php } ?>

                                    <!-- Numéros des pages -->
                                    <?php for ($i = 1; $i <= $total_pages; $i++) { ?>

                                        <li class="page-item <?php echo ($i == $page) ? 'active' : ''; ?>">
                                            <a class="page-link" href="?page=<?php echo $i; ?>
                                       <?php if (isset($_GET['idm']))
                                           echo '&idm=' . $_GET['idm']; ?>
                                       <?php if (isset($_GET['idvi']))
                                           echo '&idvi=' . $_GET['idvi']; ?>">
                                                <?php echo sprintf('%02d', $i); ?>
                                            </a>
                                        </li>

                                    <?php } ?>

                                    <!-- Page suivante -->
                                    <?php if ($page < $total_pages) { ?>
                                        <li class="page-item">
                                            <a class="page-link" href="?page=<?php echo $page + 1; ?>
                                       <?php if (isset($_GET['idm']))
                                           echo '&idm=' . $_GET['idm']; ?>
                                       <?php if (isset($_GET['idvi']))
                                           echo '&idvi=' . $_GET['idvi']; ?>">
                                                <span class="ti-angle-right"></span>
                                            </a>
                                        </li>
                                    <?php } ?>

                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--Pagination End  -->
    </main>

    <?php include 'footer.php'; ?>

    <!-- JS here -->

    <!-- All JS Custom Plugins Link Here here -->
    <script src="./assets/js/vendor/modernizr-3.5.0.min.js"></script>
    <!-- Jquery, Popper, Bootstrap -->
    <script src="./assets/js/vendor/jquery-1.12.4.min.js"></script>
    <script src="./assets/js/popper.min.js"></script>
    <script src="./assets/js/bootstrap.min.js"></script>
    <!-- Jquery Mobile Menu -->
    <script src="./assets/js/jquery.slicknav.min.js"></script>

    <!-- Jquery Slick , Owl-Carousel Range -->
    <script src="./assets/js/owl.carousel.min.js"></script>
    <script src="./assets/js/slick.min.js"></script>
    <script src="./assets/js/price_rangs.js"></script>
    <!-- One Page, Animated-HeadLin -->
    <script src="./assets/js/wow.min.js"></script>
    <script src="./assets/js/animated.headline.js"></script>
    <script src="./assets/js/jquery.magnific-popup.js"></script>

    <!-- Scrollup, nice-select, sticky -->
    <script src="./assets/js/jquery.scrollUp.min.js"></script>
    <script src="./assets/js/jquery.sticky.js"></script>

    <!-- contact js -->
    <script src="./assets/js/contact.js"></script>
    <script src="./assets/js/jquery.form.js"></script>
    <script src="./assets/js/jquery.validate.min.js"></script>
    <script src="./assets/js/mail-script.js"></script>
    <script src="./assets/js/jquery.ajaxchimp.min.js"></script>

    <!-- Jquery Plugins, main Jquery -->
    <script src="./assets/js/plugins.js"></script>
    <script src="./assets/js/main.js"></script>

</body>

</html>