<?php
session_start();
include 'connexion.php';
?>
<div class="header-area header-transparrent">
    <div class="headder-top header-sticky">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-3 col-md-2">
                    <!-- Logo -->
                    <div class="logo">
                        <a href="index.php"><img src="assets/img/logo/logo.png" alt=""></a>
                    </div>
                </div>
                <div class="col-lg-9 col-md-9">
                    <div class="menu-wrapper">
                        <!-- Main-menu -->
                        <div class="main-menu">
                            <nav class="d-none d-lg-block">
                                <ul id="navigation">
                                    <li><a href="index.php">Home</a></li>
                                    <li><a href="#">Page</a>
                                        <ul class="submenu">
                                            <?php if (!isset($_SESSION['ida'])) { ?>
                                                <li><a href="job_listing.php">Find a Jobs </a></li>
                                            <?php } ?>
                                            <?php if (isset($_SESSION['ida'])) { ?>
                                                <li><a href="services.php">Ajouter service</a></li>
                                                <li><a href="mes_services.php">Mes services</a></li>
                                                <?php $ids = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM services WHERE ida = $_SESSION[ida]")) ?>
                                                <?php if (isset($ids['ids'])) { ?>
                                                    <li><a href="artisan_orders.php">Orders</a></li>
                                                <?php } ?>
                                            <?php } ?>

                                        </ul>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                        <div class="main-menu">
                            <nav class="d-none d-lg-block">
                                <ul id="navigation">
                                    <?php if (isset($_SESSION['idc'])) { ?>
                                        <li><a href="#"> <i class="fa fa-user"> bon jour :
                                                    <?php echo $_SESSION['nomc'] ?> </a></i>
                                        <?php } ?>

                                        <?php if (isset($_SESSION['ida'])) { ?>
                                        <li><a href="#"> <i class="fa fa-user"> bon jour :
                                                    <?php echo $_SESSION['nom'] ?> </a></i>
                                        <?php } ?>
                                        <ul class="submenu">
                                            <li><a href="deconnecter.php">deconnection</a></li>
                                            <?php if (isset($_SESSION['idc'])) { ?>
                                                <li><a href="profile_client.php">profile</a></li>
                                            <?php } ?>
                                            <?php if (isset($_SESSION['ida'])) { ?>
                                                <li><a href="profile_artisan.php">profile</a></li>
                                            <?php } ?>
                                        </ul>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                        <!-- Header-btn -->
                        <?php if (!isset($_SESSION['ida']) && !isset($_SESSION['idc'])) { ?>
                            <div class="header-btn">
                                <i class="mr-2">Choisissez votre type de compte :</i>
                                <a href="singLogArt.php" class="btn head-btn1">Artisan</a>
                                <a href="singLogClie.php" class="btn head-btn1">Client</a>
                            </div>
                        <?php } ?>
                    </div>
                </div>

                <!-- Mobile Menu -->
                <div class="col-12">
                    <div class="mobile_menu d-block d-lg-none"></div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Header End -->
</header>