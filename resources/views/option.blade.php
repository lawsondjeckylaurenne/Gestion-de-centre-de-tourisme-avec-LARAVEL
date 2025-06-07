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
            background-color: skyblue;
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



    <div>
        <header class="navigation"style="background-color: rgb(168, 239, 255, 1)">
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

<style>
    body {
        font-family: Arial, sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        background-color: #f0f0f0;
        margin: 0;
    }

    .button-container {
        text-align: center;
    }

    .button-container form {
        display: inline-block;
        margin: 0 10px;
    }

    button {
        background-color: #007bff;
        color: white;
        border: none;
        padding: 15px 30px;
        font-size: 16px;
        cursor: pointer;
        border-radius: 5px;
        transition: background-color 0.3s ease;
    }

    button:hover {
        background-color: #0056b3;
    }
</style>
<body>
    <div style="text-align: center; margin-top: 50px;">
        <form action="{{ url('/login2') }}" method="get" style="display: inline;">
            <button type="submit">Se connecter en tant qu'utilisateur</button>
        </form>

        <form action="{{ url('/user') }}" method="get" style="display: inline;">
            <button type="submit">Se connecter en tant qu'administrateur</button>
        </form>
    </div>
</body>

