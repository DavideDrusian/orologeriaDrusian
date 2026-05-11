<?php
if (!isset($_SESSION)) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="it">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="view/css/bootstrap.min.css">
    <link rel="stylesheet" href="view/css/miocss.css">
    <link href="https://fonts.googleapis.com/css?family=Questrial" rel="stylesheet">
    <title>Orologeria Franco Drusian</title>
</head>

<body data-spy="scroll" data-target="#navbarex">
    <?php include("view/navbarindex.php") ?>

    <section id="header" class="head">
        <div class="row">
            <div class="col-md-10 offset-1">
                <h1 class="title-index">Franco Drusian</h1>
                <h4 class="title-index2"> Laboratorio di Orologeria </h4>
            </div>
        </div>
    </section>

    <section id="laboratorio" class="lab">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 col-md-7 col-sm-12">
                    <img src="view/img/negozio.JPG" class="img-fluid" alt="Negozio" />
                </div>
                <div class="col-lg-5 col-md-5 col-sm-12 text-center">
                    <h4>Laboratorio di Orologeria Drusian Franco</h4>
                    <h6>Riparazioni di orologi a Pontestura.</h6>
                    <hr class="dividing_element">
                    <p class="lead">
                        Il negozio è aperto dal 1970, il papà Germano aveva aperto l'attività in Via Vittorio Veneto 48
                        nella sua abitazione. Dal 2013 il negozio si è trasferito in Corso Italia sempre a Pontestura
                        dove il figlio Franco continua l'attività di famiglia. Da sempre si effettuano riparazioni di
                        qualità su orologi e pendole sia antichi che moderni. <br />
                        All'interno del negozio è possibile trovare una vasta scelta di orologi o gioielli.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section id="sfondo1" class="sfondo">
    </section>

    <section id="contatti" class="contatti">
        <div class="row">
            <div class="col-md-8 offset-0 align-content-left">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2814.226184106951!2d8.330976215577456!3d45.14201437909845!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4787b9e3eb4d5aab%3A0x10b763ef438e8152!2sOrologeria%20Oreficeria%20Drusian!5e0!3m2!1sit!2sit!4v1568736678041!5m2!1sit!2sit"
                    frameborder="0" class="map-iframe" allowfullscreen="" title="Google Maps Embed"
                    aria-label="Map showing the location of Laboratorio di Orologeria Drusian Franco">
                </iframe>
            </div>
            <div class="col-md-4 offset-0">
                <br><br>
                <div class="address text-center">
                    <p class="lead">Laboratorio di Orologeria Drusian Franco</p>
                    <br><br>
                    <p class="lead">Corso Italia 40, 15027 Pontestura AL</p>
                    <p class="lead">Tel: 0142466312</p>
                </div>
            </div>
        </div>
    </section>

    <section id="sfondo2" class="sfondofinale"></section>

    <?php include("view/footer.html") ?>

    
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="view/vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="view/js/bootstrap.min.js"></script>
    <script src="view/js/grayscale.js"></script>

    <script>
        $('body').scrollspy({ target: '#mainNav' });
        $(".navbar-collapse ul li a[href^='#'], .scroll-animate").on('click', function (e) {
            const target = this.hash;
            e.preventDefault();

            $('html, body').animate({
                scrollTop: $(target).offset().top
            }, 600, function () {
                window.location.hash = target;
            });

            $(".navbar-collapse").collapse('hide');
        });
    </script>
</body>

</html>
