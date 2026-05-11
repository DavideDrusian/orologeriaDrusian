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
        <link rel="stylesheet" href="css/bootstrap.min.css">
        <link rel="stylesheet" href="css/miocss.css">

        <title>Orologeria Franco Drusian</title>
    </head>
    <body data-spy="scroll" data-target="#navbarex">
        <?php include("navbar.php") ?>

        <section id="header" class="header-c">

        </section> 

        <section id="body" class="body-c">

        </section> 
        <section id="sfondo" class="sfondo-c"></section> 
        <section id="body" class="body-c">

        </section> 
       
      
    <section id="sfondo2" class="sfondofinale"></section>
   
   
   
   <?php include ("footer.html") ?>
        <!-- Optional JavaScript -->
        <!-- jQuery first, then Popper.js, then Bootstrap JS -->
        <script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script> 
        <script src="js/bootstrap.min.js" ></script>
        <script src="js/grayscale.js" ></script>
        <script src="js/mioscript.js" ></script>
        <!-- Bootstrap core JavaScript -->
        <script src="vendor/jquery/jquery.min.js"></script>
        <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
        <!-- Plugin JavaScript -->
        <script src="vendor/jquery-easing/jquery.easing.min.js"></script>
          <script>   $('body').scrollspy({target: '#mainNav'})
            $(".navbar-collapse ul li a[href^='#'], .scroll-animate").on('click', function (e) {

                target = this.hash;
                e.preventDefault();

                $('html,body').animate({
                    scrollTop: $(this.hash).offset().top
                }, 600, function () {
                    window.location.hash = target;
                });

                $(".navbar-collapse").collapse('hide');
            });
        </script>
    </body>
</html>
