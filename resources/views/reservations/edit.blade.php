@extends('navbar.model')

@section('content')
<div class="container">
    <h1>Modifier la Réservation</h1>
    
    <form action="{{ route('reservations.update', $reservation->id_reservation) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" class="form-control" id="nom" name="nom" value="{{ $reservation->nom }}">
        </div>
        
        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="{{ $reservation->email }}">
        </div>
        
        <div class="mb-3">
            <label for="depart" class="form-label">Départ</label>
            <input type="text" class="form-control" id="depart" name="depart" value="{{ $reservation->depart }}">
        </div>

        <div class="mb-3">
            <label for="destination" class="form-label">Destination</label>
            <input type="text" class="form-control" id="destination" name="destination" value="{{ $reservation->destination }}">
        </div>

        <div class="mb-3">
            <label for="telephone" class="form-label">Téléphone</label>
            <input type="text" class="form-control" id="telephone" name="telephone" value="{{ $reservation->numero }}">
        </div>
        
        <div class="mb-3">
            <label for="option" class="form-label">Option</label>
            <input type="text" class="form-control" id="option" name="option" value="{{ $reservation->option }}">
        </div>

        <div class="mb-3">
            <label for="prix" class="form-label">Prix</label>
            <input type="text" class="form-control" id="prix" name="prix" value="{{ $reservation->prix }}">
        </div>
        
        <button type="submit" class="btn btn-primary">Mettre à jour</button>
    </form>
</div>
@endsection
