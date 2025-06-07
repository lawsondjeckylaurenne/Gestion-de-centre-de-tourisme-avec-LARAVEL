@extends('navbar.model')
@section('content')

    <div class="sign">
        <p class="heading">Sign-up</p>
        <form method="POST" action="{{ route('signup.submit') }}" class="signup-form">
            @csrf
            <div class="form-group">
                <label for="nom">Nom</label>
                <input type="text" name="nom" id="nom" placeholder="Enter Your Name">
            </div>
            <div class="form-group">
                <label for="mail">Email</label>
                <input type="email" name="mail" id="mail" placeholder="Enter Your Email">
            </div>
            <div class="form-group">
                <label for="numero">Numéro</label>
                <input type="text" name="numero" id="numero" placeholder="Enter Your Number">
            </div>
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" name="password" id="password" placeholder="Enter Your Password">
            </div>
            <div class="form-group">
                <label for="password_confirmation">Confirmer le mot de passe</label>
                <input type="password" name="password_confirmation" id="password_confirmation" placeholder="Confirm Your Password">
            </div>
            <button class="loginBtn" type="submit">Sign-up</button>
            <p class="text">Already have an account? <a href="{{ url('/inscription') }}">Login</a></p>
        </form>
    </div>



@endsection