<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']) ? true : false;
?>
<!DOCTYPE html>
<!--
To change this license header, choose License Headers in Project Properties.
To change this template file, choose Tools | Templates
and open the template in the editor.
-->
<!doctype html>
<html lang="it">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/miocss.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

    <title>Orologeria Franco Drusian</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">


</head>

<body data-spy="scroll" data-target="#navbarex">
    <?php
    include("../navbar.php");
    ?>

    <section id="header" class="header-c">

    </section>

    <section id="body" class="body-c">

        <div class="row">
            <div class="col-md-10 offset-1">
                <h2>Benvenuto nel nostro e-commerce </h2><br />
                <p>In questa pagina potrai vedere i prodotti del nostro cataologo online. Se sei interessato fai click
                    su "compra ora" per aggiungere il prodotto al carrello e procedre all'acquisto. Ricorda che per
                    poter procedere con l'acquisto devi essere registrato</p><br />
            </div>

            <div class="container">
                <nav class="navbar navbar-expand-lg navbar-light bg-light rounded shadow-sm custom-navbar">
                    <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
                        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav custom-nav-left">
                            <?php if (isset($_SESSION["name"])) { ?>
                                <!-- Nome utente con dropdown allineato -->
                                <li class="nav-item dropdown d-flex align-items-center">
                                    <a class="nav-link dropdown-toggle font-weight-bold" href="#" id="userDropdown" role="button"
                                        data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <?php echo $_SESSION["name"]; ?>
                                    </a>
                                    <!-- Aggiunta della classe 'dropdown-menu-right' per allineamento -->
                                    <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                                        <a class="dropdown-item" href="../user/areaclienti.php">Profilo</a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" id="logoutButton">Logout</a>
                                    </div>
                                </li>

                                <!-- Separatore -->
                                <li class="nav-item custom-separator d-none d-md-block">
                                    <span class="navbar-text mx-2">|</span>
                                </li>

                                <!-- Carrello -->
                                <li class="nav-item d-flex align-items-center">
                                    <a class="nav-link font-weight-bold" id="button-cart" href="#">
                                        <i class="fas fa-shopping-cart"></i>
                                        <span class="ml-2">Carrello</span>
                                    </a>
                                </li>



                                <!-- Wishlist (visibile solo se loggato) -->
                                <li class="nav-item d-flex align-items-center">
                                    <a class="nav-link" id="button-wishlist" href="#">
                                        <i class="fas fa-heart"></i>
                                        <span class="ml-2">Wishlist</span>
                                    </a>
                                </li>

                            <?php } else { ?>
                                <!-- Login -->
                                <li class="nav-item d-flex align-items-center">
                                    <a class="nav-link font-weight-bold" id="login" href="../user/areaClienti.php">
                                        <i class="fas fa-sign-in-alt"></i>
                                        <span class="ml-2">Login / Registrati</span>
                                    </a>
                                </li>

                            <?php } ?>
                        </ul>

                        <ul class="navbar-nav ml-auto">
                            <!-- Catalogo -->
                            <li class="nav-item">
                                <a class="nav-link font-weight-bold" id="button-catalogue" href="#">
                                    <i class="fas fa-th-list"></i>
                                    <span class="ml-2">Catalogo</span>
                                </a>
                            </li>

                            <!-- Categoria -->
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button"
                                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    Categoria
                                </a>
                                <div class="dropdown-menu dropdown-menu-right custom-dropdown" aria-labelledby="navbarDropdown">
                                    <button class="dropdown-item custom-dropdown-item" id="button-category-orologeria" value="orologeria" name="orologeria" href="#body>
                                        <i class="fas fa-clock"></i> Orologeria
                                    </button>
                                    <button class="dropdown-item custom-dropdown-item" id="button-category-gioielleria" value="gioielleria" name="gioielleria" href="#body>
                                        <i class="fas fa-gem"></i> Gioielleria
                                    </button>
                                    <div class="dropdown-divider"></div>
                                    <button class="dropdown-item custom-dropdown-item" id="button-category-tutte" value="all" name="tutte" href="#body>
                                        <i class="fas fa-th-large"></i> Visualizza tutte
                                    </button>
                                </div>
                            </li>

                            <!-- Barra di ricerca -->
                            <li class="nav-item">
                                <form class="form-inline my-2 my-lg-0 custom-search-form" id="searchForm">
                                    <input class="form-control custom-search-input" type="search" id="cercanomeprodotto" name="cercanomeprodotto" placeholder="Cerca prodotto" aria-label="Search">
                                    <button class="btn btn-outline-success custom-search-button" type="submit">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </nav>

                <br /><br />

                <div id="titlecard"></div>
                <!-- Inizio catalogo-->
                <div class="card-columns" id="card-coloumns"></div>
                <!-- Fine catalogo -->
                <!-- Inizio carrello-->
                <div id="tabellacarrello"></div>
                <!-- Fine carrello -->

            </div>
        </div>
    </section>
    <section id="sfondo" class="sfondo-c"></section>
    <?php include("../footer.html") ?>

    <script src="../js/ajax_util.js" type="text/javascript"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="../js/grayscale.js"></script>
    <script>
        var isLoggedIn = <?php echo json_encode($isLoggedIn); ?>;
    </script>
    <script src="ecommercescript.js" type="text/javascript"></script>
    <script src="../user/logout.js"></script>
    <!-- <script src="../js/prototype.js" type="text/javascript"></script> -->

    <!-- <script src="http://ajax.googleapis.com/ajax/libs/scriptaculous/1.9.0/scriptaculous.js"
        type="text/javascript"></script> -->



    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script> -->



    <!-- Bootstrap core JavaScript -->
    <!-- <script src="../vendor/jquery/jquery.min.js"></script>
    <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script> -->
    <!-- Plugin JavaScript -->
    <!-- <script src="../vendor/jquery-easing/jquery.easing.min.js"></script> -->
    <!-- <script>
        $('body').scrollspy({
            target: '#mainNav'
        })
        $(".navbar-collapse ul li a[href^='#'], .scroll-animate").on('click', function(e) {

            target = this.hash;
            e.preventDefault();

            $('html,body').animate({
                scrollTop: $(this.hash).offset().top
            }, 600, function() {
                window.location.hash = target;
            });

            $(".navbar-collapse").collapse('hide');
        });
    </script> -->


</body>

</html>