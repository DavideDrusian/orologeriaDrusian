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
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/miocss.css">
    <link rel="stylesheet" href="../css/form-validation.css"> <!-- Stile di validazione -->

    <?php error_reporting(null); ?>
    <title>Orologeria Franco Drusian</title>
</head>

<body data-spy="scroll" data-target="#navbarex">
    <?php include("../navbar.php") ?>

    <section id="header" class="header-c"></section>

    <section id="body" class="body-c">
        <div class="row">
            <div class="col-md-10 offset-1">
                <h2> Registrazione Cliente </h2>
                <p class="lead">Inserisci i tuoi dati per entrare nella nostra area clienti</p>
            </div>
        </div>
        <hr />

        <div class="row">
            <div class="col-md-8 offset-2">
                <div class="card text-center">
                    <h2 class="titolologin">registrazione</h2>

                    <hr class="dividing_element" />

                    <!-- Spazio per il messaggio di errore -->
                        <div class="col-md-12">
                            <div id="flash">
                            </div>
                        </div>
                    
                    <!-- Form di registrazione -->
                    <form class="needs-validation" name="form-registrazione" action="../../controller/user/register.php" method="POST" novalidate>
                        <div class="form-row">
                            <div class="col-md-4 mb-3 offset-1">
                                <label for="validationTooltip01">Nome</label>
                                <input type="text" class="form-control" name="name" placeholder="Inserisci il tuo nome" required>

                            </div>
                            <div class="col-md-4 mb-3 offset-2">
                                <label for="validationTooltip02">Cognome</label>
                                <input type="text" class="form-control" name="surname" placeholder="Inserisci il tuo cognome" required>

                            </div>
                        </div>
                        <div class="form-row">
                            <div class="col-md-4 mb-3 offset-1">
                                <label for="validationTooltip03">Indirizzo abitazione</label>
                                <input type="text" class="form-control" name="address" placeholder="Inserisci il tuo indirizzo">

                            </div>
                            <div class="col-md-4 mb-3 offset-2">
                                <label for="validationTooltip04">Telefono</label>
                                <input type="text" class="form-control" name="phone" placeholder="Inserisci il tuo numero di telefono">

                            </div>
                        </div>
                        <div class="form-row">
                            <div class="col-md-4 mb-3 offset-1">
                                <label for="validationTooltipUsername">Indirizzo mail</label>
                                <input type="email" class="form-control" name="mail" placeholder="Inserisci la tua mail" required>
                            </div>
                            <div class="col-md-4 mb-3 offset-2">
                                <label for="validationTooltip05">Password</label>
                                <input type="password" class="form-control" name="password" placeholder="Inserisci una password" required>
                            </div>
                        </div>
                        <br />
                        <button class="btn btncolor" type="submit" name="action" value="register">Registrati</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section id="sfondo2" class="sfondofinale"></section>
    <?php include("../footer.html") ?>

    <!-- Optional JavaScript -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="../js/grayscale.js"></script>
    <script src="registration.js"></script>

    <!-- Scroll animato e altre funzionalità -->
    <script src="../vendor/jquery/jquery.min.js"></script>
    <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../vendor/jquery-easing/jquery.easing.min.js"></script>
    <script>
        $('body').scrollspy({
            target: '#mainNav'
        });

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
    </script>
</body>

</html>