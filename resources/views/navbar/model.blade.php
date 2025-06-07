<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>WanderWorld</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('css/acceuil.css') }}">
    <link rel="stylesheet" href="{{ asset('css/lieux.css') }}">
    <link rel="stylesheet" href="{{ asset('css/services.css') }}">
    <link rel="stylesheet" href="{{ asset('css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('css/baguetteBox.min.css') }}">
    {{-- <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}"> --}}
    <link rel="stylesheet" href="{{ asset('css/classic.css') }}">
    <link rel="stylesheet" href="{{ asset('css/classic.date.css') }}">
    <link rel="stylesheet" href="{{ asset('css/classic.time.css') }}">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    <link rel="stylesheet" href="{{ asset('css/font-awesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/superslides.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">

    <link href="{{ asset('https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css') }}" rel="stylesheet" />
    <link rel="stylesheet"href="{{ asset('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css') }}">
    <script src="{{ asset('https://kit.fontawesome.com/100c67582d.js') }}" crossorigin="anonymous"></script>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet"href="{{ asset('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css') }}">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">


    <!-- Site Icons -->
    <link rel="shortcut icon" href="{{ asset('images/favicon.ico') }}" type="image/x-icon">
    <link rel="apple-touch-icon" href="images/apple-touch-icon.png">
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.14.0/css/all.min.css'>
    
    <link href="{{ asset('css/billet.css') }}" rel="stylesheet" />
    <link rel="icon" type="image/x-icon" href="{{ asset('img/favicon.ico') }}" />
    <!-- Bootstrap icons-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>


    <script src="{{ asset('js/jquery.min.js') }}"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>

    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    <link rel="stylesheet" href="{{ asset('css/signup.css') }}">



    <style>
      

        div .icone {
            width: 25px;
            /* Définir la largeur de l'image */
            height: 25px;
            /* Définir la hauteur de l'image */
            border-radius: 50%;
            /* Rendre l'image circulaire */
        }


        .monBouton {
            background-color:#fff9cf;
            /* couleur de fond */
            color: white;
            /* couleur du texte */
            padding: 15px 18px;
            /* taille du bouton */
            margin: 8px 0;
            /* marge autour du bouton */
            border: none;
            /* pas de bordure */
            cursor: pointer;
            /* change le curseur en main quand vous survolez */
            width: 90%;
            /* largeur du bouton */
            border-radius: 60px;
        }

        .monBouton:hover {
            opacity: 0.8;
            /* réduit l'opacité quand vous survolez */
        }
    </style>
</head>
<!-- partial:index.partial.html -->

<body>


    <div>
        <header class="navigation"style="background-color:  #ffddc9 ">
          <a href="#">
            <img src="https://github.com/ecemgo/today-i-learned-app/assets/13468728/4f2923ea-9eca-4221-8b18-7198f78fd04e"
                alt="logo" class="logo" />WanderWorld</a>
            <nav class="navbar">
                <a href="{{ url('/acceuil') }}" class="nav-item" style="--i: 0">Home</a>
                <a href="{{ url('/reservation') }}" class="nav-item" style="--i: 1">Reservation</a>
                <a href="#lieux" class="nav-item" style="--i: 2">Magical Places</a>
                <a href="{{ url('/inscription') }}" class="nav-item" style="--i: 3">s'inscrire</a>
                <a href="{{ url('/option') }}" class="nav-item" style="--i: 3">Se connecter</a>
                <a href="#footer" class="nav-item" style="--i: 3">contact</a>
            </nav>
        </header>
    </div>

    @yield('content')


    <!-- partial -->
    <script src='https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js'></script>
    <script src='https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js'></script>
    <script src="./script.js"></script>
    <script>
        const modalOpenBtns = document.querySelectorAll(".modal-open");
        const modalCloseBtns = document.querySelectorAll(".modal-close");
        const body = document.querySelector("body");

        modalOpenBtns.forEach((btn) => {
            btn.addEventListener("click", (e) => {
                let modal = btn.getAttribute("data-modal");
                document.getElementById(modal).style.display = "block";
                body.classList.add("prevent-background-scroll");
            });
        });

        modalCloseBtns.forEach((btn) => {
            btn.addEventListener("click", (e) => {
                let modal = (btn.closest(".modal").style.display = "none");
                body.classList.remove("prevent-background-scroll");
            });
        });

        document.addEventListener("click", (e) => {
            if (e.target.classList.contains("modal")) {
                e.target.style.display = "none";
                body.classList.remove("prevent-background-scroll");
            }
        });
    </script>
    <script src="{{ asset('js/lieu.js') }}"></script>

    <style>
      /*CSS destination favorite*/
        /* CONTENT */

        #content {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 50px;
            padding: 60px 40px;
            min-height: 100dvh;
            overflow: hidden;
        }

        .card {
            position: relative;
            display: grid;
            grid-template-columns: 1fr;
            grid-template-rows: 50% 50%;
            border: 1px solid #000;
            width: 300px;
            aspect-ratio: 1/1;
            color: #fff;
            border-radius: 20px;
            box-shadow: 0 6.7px 5.3px rgba(0, 0, 0, 0.03),
                0 22.3px 17.9px rgba(0, 0, 0, 0.05);
        }

        a:link,
        a:visited,
        a:hover,
        a:active {
            background-color: transparent;
        }

        .title {
            display: flex;
            justify-content: center;
            align-items: center;
            color: #fff;
            background: #000;
            border-radius: 20px 20px 0 0;
            text-align: center;
        }

        .more {
            display: grid;
            grid-template-columns: 1fr 1fr;
            place-items: center;
            background-color: #fff;
            border-radius: 0 0 20px 20px;
        }

        .open-icon {
            font-size: 1.25rem;
            color: #000;
            transform: translateY(3px);
            margin-left: 3px;
            z-index: 1;
        }

        .modal-open {
            text-transform: uppercase;
            color: #000;
            background-color: transparent;
            outline: none;
            border: none;
            cursor: pointer;
            grid-area: 1 / 2 / span 1 / span 1;
        }

        .card-img {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border-radius: 20px;
            object-fit: cover;
            object-position: 50% 50%;
            z-index: 2;
        }

        .card:hover>.card-img {
            animation: hovereffect 0.6s ease 1 normal forwards;
        }

        @keyframes hovereffect {
            0% {
                width: 100%;
                height: 100%;
                top: 0;
                border-radius: 20px;
            }

            100% {
                width: 50%;
                height: 50%;
                top: 50%;
                border-radius: 0 0 0 20px;
            }
        }

        /* ------ */
        /* MODAL */

        body.prevent-background-scroll {
            min-height: 100dvh;
            overflow-y: hidden;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 20;
            animation: openModal 0.5s ease 1 normal;
        }

        @keyframes openModal {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .modal-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: #fff;
            width: 50%;
            border-radius: 4px;
            z-index: 30;
        }

        .modal-header {
            position: relative;
            display: flex;
            flex-direction: row;
            justify-content: space-between;
            align-items: center;
            font-weight: 600;
            padding: 15px 20px 10px;
            font-size: 1.2rem;
        }

        .modal-header::after {
            content: "";
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
            height: 1px;
            background: #d1d5db;
        }

        .modal-header .modal-close {
            background: #efefef;
            border: 0;
            outline: 0;
            transform: translateY(3px);
            background-color: transparent;
            cursor: pointer;
        }

        .close-icon {
            font-size: 1.6rem;
            color: #000;
        }

        .modal-body {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 30px 50px 10px;
            height: 70vh;
            overflow-y: auto;
        }

        .modal-one {
            padding: 70px 50px 10px;
        }

        .modal-body>img {
            max-width: 100%;
            width: 300px;
            aspect-ratio: 1/1;
            object-fit: cover;
            border-radius: 15px;
            margin-bottom: 20px;
        }

        .modal-footer {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 10px 0 20px;
        }

      

        /* ------ */
        /* MEDIA QUERIES */

        @media (max-width: 1100px) {
            .beer {
                width: 200px;
            }

            #content {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 800px) {
            #intro {
                padding: 30px;
            }

            .beer {
                width: 150px;
            }

            .info {
                gap: 20px;
                padding: 30px 30px;
            }

            .info h1 {
                font-size: 2.5rem;
            }

            .info p {
                font-size: 1rem;
            }

            #content {
                gap: 30px;
                padding: 60px 20px;
            }

            .card {
                width: 250px;
            }

            .modal-content {
                width: 80%;
            }

            footer {
                padding: 20px 80px 60px;
            }

            footer>p {
                font-size: 1.1rem;
            }
        }

        @media (max-width: 550px) {
            #intro {
                grid-template-columns: repeat(1, 1fr);
                grid-template-areas:
                    "split-beer"
                    "info";
            }

            .info {
                grid-area: info;
            }

            .split-beer {
                grid-area: split-beer;
                margin: 20px auto;
            }

            .beer {
                width: 100px;
            }

            #content {
                grid-template-columns: repeat(1, 1fr);
                padding: 40px 40px;
            }

            footer {
                padding: 20px 30px 60px;
            }

            footer>p {
                font-size: 1rem;
            }
        }  
    </style>
    <!-- css de nos service -->
    <style>
        .wrapper {
            width: 90%;
            margin: 0 auto;
            max-width: 80rem;
        }

        .cols {
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
            -ms-flex-wrap: wrap;
            flex-wrap: wrap;
            -webkit-box-pack: center;
            -ms-flex-pack: center;
            justify-content: center;
        }

        .col {
            width: calc(25% - 2rem);
            margin: 1rem;
            cursor: pointer;
        }

        .container {
            -webkit-transform-style: preserve-3d;
            transform-style: preserve-3d;
            -webkit-perspective: 1000px;
            perspective: 1000px;
        }

        .front,
        .back {
            background-size: cover;
            border-radius: 10px;
            box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.25);
            background-position: center;
            backface-visibility: hidden;
            -webkit-transition: -webkit-transform .7s cubic-bezier(0.4, 0.2, 0.2, 1);
            transition: -webkit-transform .7s cubic-bezier(0.4, 0.2, 0.2, 1);
            -o-transition: transform .7s cubic-bezier(0.4, 0.2, 0.2, 1);
            transition: transform .7s cubic-bezier(0.4, 0.2, 0.2, 1);
            transition: transform .7s cubic-bezier(0.4, 0.2, 0.2, 1),
                -webkit-transform .7s cubic-bezier(0.4, 0.2, 0.2, 1);
            -webkit-backface-visibility: hidden;
            text-align: center;
            min-height: 280px;
            box-shadow: 0 0 10px solid blue;
            font-size: 1.5rem;
            height: auto;
            border-radius: 10px;
            color: #fff;
        }

        .back {
            background: #cedce7;
            background: -webkit-linear-gradient(45deg, #cedce7 0%, #596a72 100%);
            background: -o-linear-gradient(45deg, #cedce7 0%, #596a72 100%);
            background: linear-gradient(45deg, #cedce7 0%, #596a72 100%);
        }

        .front:after {
            position: absolute;
            top: 0;
            left: 0;
            z-index: 1;
            width: 100%;
            height: 100%;
            content: '';
            border-radius: 10px;
            display: block;
            opacity: .6;
            background-color: #000;
            -webkit-backface-visibility: hidden;
            backface-visibility: hidden;

        }

        .container:hover .front,
        .container:hover .back {
            -webkit-transition: -webkit-transform .7s cubic-bezier(0.4, 0.2, 0.2, 1);
            transition: -webkit-transform .7s cubic-bezier(0.4, 0.2, 0.2, 1);
            -o-transition: transform .7s cubic-bezier(0.4, 0.2, 0.2, 1);
            transition: transform .7s cubic-bezier(0.4, 0.2, 0.2, 1);
            transition: transform .7s cubic-bezier(0.4, 0.2, 0.2, 1),
                -webkit-transform .7s cubic-bezier(0.4, 0.2, 0.2, 1);
        }

        .back {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
        }

        .inner {
            -webkit-transform: translateY(-50%) translateZ(60px) scale(0.94);
            transform: translateY(-50%) translateZ(60px) scale(0.94);
            top: 50%;
            position: absolute;
            left: 0;
            width: 100%;
            padding: 2rem;
            -webkit-box-sizing: border-box;
            box-sizing: border-box;
            outline: 1px solid transparent;
            -webkit-perspective: inherit;
            perspective: inherit;
            z-index: 2;
        }

        .container .back {
            -webkit-transform: rotateY(180deg);
            transform: rotateY(180deg);
            -webkit-transform-style: preserve-3d;
            transform-style: preserve-3d;
        }

        .container .front {
            -webkit-transform: rotateY(0deg);
            transform: rotateY(0deg);
            -webkit-transform-style: preserve-3d;
            transform-style: preserve-3d;
        }

        .container:hover .back {
            -webkit-transform: rotateY(0deg);
            transform: rotateY(0deg);
            -webkit-transform-style: preserve-3d;
            transform-style: preserve-3d;
        }

        .container:hover .front {
            -webkit-transform: rotateY(-180deg);
            transform: rotateY(-180deg);
            -webkit-transform-style: preserve-3d;
            transform-style: preserve-3d;
        }

        .front .inner p {
            font-size: 2rem;
            margin-bottom: 2rem;
            position: relative;
        }

        .front .inner p:after {
            content: '';
            width: 4rem;
            height: 2px;
            position: absolute;
            background: #C6D4DF;
            display: block;
            left: 0;
            right: 0;
            margin: 0 auto;
            bottom: -.75rem;
        }

        .front .inner span {
            color: rgba(255, 255, 255, 0.7);
            font-family: 'Montserrat';
            font-weight: 300;
        }

        @media screen and (max-width: 64rem) {
            .col {
                width: calc(33.333333% - 2rem);
            }
        }

        @media screen and (max-width: 48rem) {
            .col {
                width: calc(50% - 2rem);
            }
        }

        @media screen and (max-width: 32rem) {
            .col {
                width: 100%;
                margin: 0 0 2rem 0;
            }
        }
    </style>
   <style>
        /* Contact info */

        .contact-imfo-box {
            background: #b59d7d;
            padding: 30px 0;
        }

        .overflow-hidden {
            overflow: hidden;
        }

        .contact-imfo-box i {
            display: block;
            float: left;
            width: 60px;
            height: 60px;
            line-height: 60px;
            text-align: center;
            background: #fff;
            color: #d0a772;
            font-size: 30px;
            -webkit-border-radius: 50%;
            -moz-border-radius: 50%;
            -ms-border-radius: 50%;
            border-radius: 50%;
            margin-right: 20px;
        }

        .contact-imfo-box h4 {
            margin: 0px;
            margin-top: 5px;
            color: #ffffff;
            font-size: 20px;
            padding: 0px;
            font-weight: 500;
            line-height: 24px;
        }

        .contact-imfo-box p {
            margin: 0px;
            color: #ffffff;
            font-weight: 300;
        }

        /*------------------------------------------------------------------
    Footer
-------------------------------------------------------------------*/

        .footer-area {
            padding-top: 50px;
            padding-bottom: 0px;
        }

        .bg-f {
            background-image: url("../images/footer-bg.jpg");
            background-attachment: scroll;
            background-clip: initial;
            background-color: rgba(0, 0, 0, 0);
            background-origin: initial;
            background-position: center center;
            background-repeat: no-repeat;
            background-size: cover;
            position: relative;
        }

        .bg-f::before {
            background: #010101;
            content: "";
            height: 100%;
            left: 0;
            position: absolute;
            top: 0;
            width: 100%;
            z-index: 1;
            opacity: 0.8;
        }

        .footer-area .container {
            position: relative;
            z-index: 1;
        }

        .footer-area h3 {
            color: #ffffff;
            text-transform: uppercase;
            font-size: 24px;
            border-bottom: 1px dashed rgba(207, 166, 113, 0.5);
            margin-bottom: 10px;
        }

        .footer-area p {
            font-size: 15px;
            color: rgba(255, 255, 255, 0.8);
            margin: 0;
            padding-bottom: 10px;
        }

        .footer-area p.lead {
            font-size: 19px;
            color: #ffffff;
            margin-bottom: 15px;
        }

        .footer-area p.lead a {
            color: #ffffff;
            margin-bottom: 15px;
        }

        .footer-area p.lead a:hover {
            color: #d0a772;
        }

        .footer-area p a {
            font-size: 18px;
            color: #ffffff;
        }

        .footer-area p a:hover {
            color: #d0a772;
        }

        .subscribe_form {
            display: block;
            text-align: center;
            padding: 5px 0;
        }

        .subscribe_form .form_input {
            display: block;
            background-color: rgba(0, 0, 0, 0.7);
            color: #fff;
            border: none;
            font-size: 19px;
            line-height: 50px;
            padding: 0 10px;
            float: left;
            width: 100%;
            transition: all 0.5s ease-in-out;
        }

        .subscribe_form .submit {
            background-color: #d0a772;
            color: #fff;
            font-size: 16px;
            font-weight: 600;
            line-height: 50px;
            display: inline-block;
            padding: 0 10px;
            float: left;
            width: 100%;
            border: none;
            cursor: pointer;
            transition: all 0.5s ease-in-out;
        }

        .subscribe_form .submit:hover {
            background: #010101;
        }

        .f-social {
            padding-bottom: 10px;
            margin: 0px;
            margin-top: 20px;
        }

        .f-social li a {
            font-size: 25px;
            color: rgba(255, 255, 255, 0.9);
            margin-right: 10px;
        }

        .copyright {
            margin-top: 20px;
            position: relative;
            display: block;
            background-color: #010101;
            border-top: 1px dashed rgba(207, 166, 113);
            padding: 30px 0;
            z-index: 1;
        }

        .copyright .company-name {
            font-size: 16px;
            text-align: center;
        }

        .copyright .company-name a {
            font-size: 16px;
        }
    </style>


    </div>

    <h1 id="footer"></h1>
    <!-- Start Footer -->
    <footer class="footer-area bg-f">
        <div class="container">
            <div class="row">
                <div class="col-lg-3 col-md-6">
                    <h3>About Us</h3>
                    <p>
                        Avec nous vivez la decouverte autrement et faites vous des souvenir inoubliables...rasurez vous
                        votre satisfaction et votre securites demeures notre prioriter!</p>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h3>Opening hours</h3>
                    <p><span class="text-color">Mon-Fri : </span> 8:Am - 09Pm</p>
                    <p><span class="text-color">Saturday :</span> 8:AM - 15Pm</p>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h3>Contact information</h3>
                    <p class="lead">Djagble, BP 1414 TOGO</p>
                    <p class="lead"><a href="#">+228 98083321</a></p>
                    <p><a href="#"> reservation@WonderWorld.com</a></p>
                </div>
                <div class="col-lg-3 col-md-6">
                    <h3>Subscribe</h3>
                    <div class="subscribe_form">
                        <form class="subscribe_form">
                            <input name="EMAIL" id="subs-email" class="form_input" placeholder="Email Address..."
                                type="email">
                            <button type="submit" class="submit">SUBSCRIBE</button>
                            <div class="clearfix"></div>
                        </form>
                    </div>
                    <ul class="list-inline f-social">
                        <li class="list-inline-item"><a href="#"><img
                                    class="icone" src="{{ asset('img/facebook.png') }}" /></a></li>
                        <li class="list-inline-item"><a href="#"><img class="icone"
                                    src="{{ asset('img/twitter.avif') }}" /></a></li>
                        <li class="list-inline-item"><a href="#"><img class="icone"
                                    src="{{ asset('img/linkedin2.png') }}" /></a></li>
                        <li class="list-inline-item"><a href="#"><img
                                    class="icone" src="{{ asset('img/wasap.png') }}" /></a></li>
                        <li class="list-inline-item"><a href="#"><img
                                    class="icone" src="{{ asset('img/instagram.png') }}" /></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>
    </section>
    <!-- End Footer -->

    <a href="#" id="back-to-top" title="Back to top" style="display: none;">&uarr;</a>

    <!-- ALL JS FILES -->
    <script src="{{ asset('js/jquery-3.2.1.min.js') }}"></script>
    <script src="{{ asset('js/popper.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <!-- ALL PLUGINS -->
    <script src="{{ asset('js/jquery.superslides.min.js') }}"></script>
    <script src="{{ asset('js/images-loded.min.js') }}"></script>
    <script src="{{ asset('js/isotope.min.js') }}"></script>
    <script src="{{ asset('js/baguetteBox.min.js') }}"></script>
    <script src="{{ asset('js/form-validator.min.js') }}"></script>
    <script src="{{ asset('js/contact-form-script.js') }}"></script>
    <script src="{{ asset('js/custom.js') }}"></script>
</body>
</html>
