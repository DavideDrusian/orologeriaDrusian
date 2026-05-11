<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-light fixed-top" id="mainNav">
    <div class="container">
        <a class="navbar-brand js-scroll-trigger" href="#header">Orologeria Drusian</a>
        <button class="navbar-toggler navbar-toggler-right" type="button" data-toggle="collapse" data-target="#navbarex"
            aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
            Menu
            <i class="fas fa-bars"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarex">
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link js-scroll-trigger" href="#laboratorio">Il laboratorio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link js-scroll-trigger" href="#sfondo1">Contatti</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link js-scroll-trigger" href="view/user/areaClienti.php">
                        <p id="navclienti"><?php if (isset($_SESSION["mail"])) { ?>
                                Area clienti <?php } else { ?>Login<?php } ?></p>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link js-scroll-trigger" href="view/shop/ecommerce.php">Shop</a>
                </li>

            </ul>
        </div>
    </div>
</nav>