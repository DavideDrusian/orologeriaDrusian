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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <title>Orologeria Franco Drusian</title>
   
</head>

<body data-spy="scroll" data-target="#navbarex">
    <?php include("../navbar.php") ?>
    <section id="header" class="header-c"></section>
    <div id="body" class="body-c" id="iniziopagina">

        <div class="row">
            <?php if (isset($_SESSION["mail"])) { ?>
                <div class="col-md-10 offset-1">
                    <h2>
                        Ciao <?php
                                print " ";
                                if (isset($_SESSION["name"])) {
                                    print($_SESSION["name"]);
                                }
                                ?>, ecco la tua area clienti
                    </h2><br />
                    <p>In questa pagina potrai gestire il tuo account, vedere i tuoi ordini passati o richiedere un preventivo di riparazione al nostro negozio. </p>
                    <hr />
                </div>

            <?php } ?>
        </div>

        <div class="row">
            <div class="container">
                <?php if (!isset($_SESSION["mail"])) { ?>
                    <!-- Not logged-in -->
                    <div class="row align-items-center">
                        <div class="col-md-5 offset-1">

                            <h2>
                                Ciao <?php
                                        print " ";
                                        if (isset($_SESSION["nome"])) {
                                            print($_SESSION["nome"]);
                                        }
                                        ?>, benvenuto nell'area clienti
                            </h2><br />
                            <p>In questa pagina potrai trovare tutte le informazioni riguardanti i tuoi ordini o le tue riparazioni. Effettua il login per accedere a tutte le funzioni del sito. Se non sei registrato, clicca su "Registrami ora"</p>


                        </div>
                        <div class="col-md-5 offset-1">
                            <!--inizio login-->
                            <div class="card text-center">
                                <h2 class="titolologin">login</h2>
                                <hr class="dividing_element" />
                                <!--messaggio errore login-->
                                <div id="message"></div>

                                <form class="needs-validation text-center" id="loginForm" method="POST">
                                    <div class="form-row">
                                        <div class="col-md-8 mb-3 offset-2">
                                            <label for="validationTooltipUsername">Indirizzo mail</label>
                                            <input type="email" class="form-control" id="validationTooltipUsername" name="mail" placeholder="Mail" aria-describedby="validationTooltipUsernamePrepend" required>
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="col-md-8 mb-3 offset-2">
                                            <label for="validationTooltip04">Password</label>
                                            <input type="password" class="form-control" id="validationTooltip04" name="password" placeholder="Password" required>
                                        </div>
                                    </div>
                                    <br />
                                    <button class="btn  btncolor" type="submit">Login</button>
                                    <a class="btn btncolor" href="registrazione.php">Registrati</a>
                                </form>
                                <br />


                                <?php if (isset($_GET['message']) && $_GET['message'] == 'logout_successful') : ?>
                                    <div id="message" class="alert alert-success">
                                        Logout effettuato con successo.
                                    </div>
                                <?php endif; ?>


                            </div><!-- fine login-->




                        </div>
                    </div>
                <?php } else { ?>
                    <!-- Logged in -->

                    <div class="row">
                        <div class="col-md-3">
                            <section id="serviziCliente" class="mt-4">
                                <div class="service_container">
                                    <div class="col-md-3 service_box">
                                        <a href="#iniziopagina" class="servizi" id="myOrders">
                                            <div>
                                                <i class="material-icons md-48 color">list</i>
                                                <h6>I tuoi acquisti</h6>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-md-3 service_box mx-2">
                                        <a href="#iniziopagina" class="servizi" id="estimate">
                                            <div>
                                                <i class="material-icons md-48 color">message</i>
                                                <h6>Preventivo</h6>
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-md-3 service_box mx-2">
                                        <a href="#iniziopagina" class="servizi" id="accountDetails">
                                            <div>
                                                <i class="material-icons md-48 color">account_circle</i>
                                                <h6>Dettagli account</h6>
                                            </div>
                                        </a>
                                    </div>
                                    <?php if ($_SESSION["role"] === "admin") {
                                    ?>
                                        <div class="col-md-3 service_box mx-2">
                                            <a href="#iniziopagina" class="servizi" id="insertProduct">
                                                <div>
                                                    <i class="material-icons md-48 color">upload</i>
                                                    <h6>Carica prodotto</h6>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-md-3 service_box mx-2">
                                            <a href="#iniziopagina" class="servizi" id="manageProducts">
                                                <div>
                                                    <i class="material-icons md-48 color">upload</i>
                                                    <h6>Gestisci prodotti</h6>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-md-3 service_box mx-2">
                                            <a href="#iniziopagina" class="servizi" id="manageOrders">
                                                <div>
                                                    <i class="material-icons md-48 color">assignment</i>
                                                    <h6>Gestisci ordini</h6>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="col-md-3 service_box mx-2">
                                            <a href="#iniziopagina" class="servizi" id="manageUsers">
                                                <div>
                                                    <i class="material-icons md-48 color">person</i>
                                                    <h6>Gestisci Utenti</h6>
                                                </div>
                                            </a>
                                        </div>
                                    <?php }
                                    ?>
                                    <div class="col-md-3 service_box mx-2">


                                        <!-- <a href="#logout" class="servizi" onclick="document.getElementById('logoutForm').submit();">-->
                                        <div id="logoutButton" style="cursor: pointer;">
                                            <i class="material-icons md-48 color">exit_to_app</i>
                                            <h6>Log Out</h6>
                                        </div>


                                        <!--  </a>
                                        <form id="logoutForm" name="form" action="logout.php" method="post" style="display: none;">
                                        </form>-->
                                    </div>
                                </div>
                            </section>
                        </div><!-- col md2-->
                        <div class="col-md-9">
                            <div class="service_container2">

                                <div class=" corpoareaclienti" id="corpoareaclienti">
                                    <!-- Contenuto caricato tramite AJAX -->
                                </div>

                            </div>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </div>
    </section>
    <section id="sfondo" class="sfondo-c"></section>
    <?php include("../footer.html") ?>
   
    <?php if (!isset($_SESSION["mail"])) { ?>
        <script src="login.js" type="text/javascript"></script>
    <?php } ?>
   <!--  <script src="https://ajax.googleapis.com/ajax/libs/prototype/1.7.0.0/prototype.js" type="text/javascript"></script>
   --> <script src="../js/ajax_util.js" type="text/javascript"></script>
  <!--   <script src="http://ajax.googleapis.com/ajax/libs/scriptaculous/1.9.0/scriptaculous.js" type="text/javascript"></script>
    -->
    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <!-- <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script> -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="../js/bootstrap.min.js"></script>
    <script src="../js/grayscale.js"></script>

    <?php if (isset($_SESSION["mail"])) { ?>
        <script src="areaclientiscript.js" type="text/javascript"></script>
        <script src="logout.js" type="text/javascript"></script>
    <?php } ?>


    <script>
        const messageElement = document.getElementById('message');
        if (messageElement) {
            // Mostra il messaggio (assicurati che sia visibile inizialmente, se necessario)
            messageElement.style.display = 'block';

            // Nascondi il messaggio dopo 3 secondi
            setTimeout(() => {
                console.log('Nascondo il messaggio'); // Debug per vedere se il timeout viene eseguito
                messageElement.style.display = 'none'; // Imposta display a 'none' per nascondere l'elemento
            }, 3000);
        }


        $('body').scrollspy({
            target: '#mainNav'
        });
        $(".navbar-collapse ul li a[href^='#'], .scroll-animate").on('click', function(e) {
            e.preventDefault();
            $('html,body').animate({
                scrollTop: $(this.hash).offset().top
            }, 600);
            $(".navbar-collapse").collapse('hide');
        });
    </script>

</body>

</html>