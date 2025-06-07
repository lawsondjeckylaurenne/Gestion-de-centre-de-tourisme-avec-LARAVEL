@extends('navbar.model')
@section('content')

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }
        h1 {
            text-align: center;
        }
        .payment-logos {
            display: flex;
            justify-content: center;
            margin-bottom: 20px;
        }
        .payment-logo {
            width: 100px;
            margin: 0 10px;
        }
        .form-container {
            display: none;
        }
        .form-container.active {
            display: block;
        }
        form {
            max-width: 400px;
            margin: 0 auto;
            border: 1px solid #ccc;
            padding: 20px;
            border-radius: 5px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }
        input[type="text"],
        input[type="email"],
        input[type="number"] {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }
        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
    </style>

<script>
    // Afficher l'alerte lors du chargement de la page
    window.onload = function() {
        alert('Reservation en cours de traitement... Veuillez finaliser avec le paiement');
    };
</script>



    <h1>Page de Paiement</h1>

    <div class="payment-logos">  
        <img src= {{asset('img/money.jpg')}}  class="payment-logo">
        <img src={{asset('img/visaMoney.jpg')}}  class="payment-logo">
        <img src={{asset('img/westernunion.png')}}  class="payment-logo">
        <!-- Ajoutez d'autres logos d'agences de paiement ici -->
    </div>

    <label for="different_form">veuillez cocher pour payer par mobile money</label>
    <input type="checkbox" id="different_form">

    <div class="form-container" id="form1">
        <form action="/process_payment_1" method="post">
            <div class="form-group">
                <label for="card_number">Numéro de Carte</label>
                <input type="text" id="card_number" name="card_number" placeholder="1234 5678 9012 3456" required>
            </div>
            <div class="form-group">
                <label for="expiry_date">Date d'expiration</label>
                <input type="text" id="expiry_date" name="expiry_date" placeholder="MM/YY" required>
            </div>
            <div class="form-group">
                <label for="cvv">CVV</label>
                <input type="number" id="cvv" name="cvv" placeholder="123" required>
            </div>
            <div class="form-group">
                <input type="submit" value="Payer">
            </div>
        </form>
    </div>

    <div class="form-container" id="form2">
        <form action="/process_payment_2" method="post">
            <div class="form-group">
                <label for="numero">Numero</label>
                <input type="tel" id="numero" name="numero" placeholder="+228 93953658" required>
            </div>
            <div class="form-group">
                <label for="password">Code secret</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <input type="submit" value="Payer">
            </div>
        </form>
    </div>

    <script>
        var checkbox = document.getElementById('different_form');
        var form1 = document.getElementById('form1');
        var form2 = document.getElementById('form2');

        checkbox.addEventListener('change', function() {
            if (checkbox.checked) {
                form1.classList.remove('active');
                form2.classList.add('active');
            } else {
                form1.classList.add('active');
                form2.classList.remove('active');
            }
        });

        // Afficher le premier formulaire par défaut
        form1.classList.add('active');
    </script>

@endsection