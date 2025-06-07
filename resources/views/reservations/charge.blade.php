@extends('navbar.model')

@section('content')
<div class="container">
    <h1>Gestion des Réservations</h1>
    
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table">
        <thead>
            <tr>
                <th>id_reservation</th>
                <th>nom</th>
                <th>email</th>
                <th>depart</th>
                <th>destination</th>
                <th>numero</th>
                <th>option</th>
                <th>prix</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($reservations as $reservation)
                <tr>
                    <td>{{ $reservation->id_reservation }}</td>
                    <td>{{ $reservation->nom }}</td>
                    <td>{{ $reservation->email }}</td>
                    <td>{{ $reservation->depart }}</td>
                    <td>{{ $reservation->destination }}</td>
                    <td>{{ $reservation->numero }}</td>
                    <td>{{ $reservation->option }}</td>
                    <td>{{ $reservation->prix }}</td>
                    <td>
                        <a href="{{ route('reservations.edit', $reservation->id_reservation) }}" class="btn btn-warning">Modifier</a>
                        <form action="{{ route('reservations.destroy', $reservation->id_reservation) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Annuler</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<style>
h1 {
    text-align: center;
    margin-bottom: 30px;
}

.table {
    width: 100%;
    margin-bottom: 1rem;
    color: #212529;
    border-collapse: collapse;
}

.table th, .table td {
    padding: 1rem;
    vertical-align: top;
    border-top: 1px solid #dee2e6;
}

.table thead th {
    vertical-align: bottom;
    border-bottom: 2px solid #dee2e6;
}

.table tbody + tbody {
    border-top: 2px solid #dee2e6;
}

.btn {
    padding: 0.5rem 1rem;
    border: none;
    border-radius: 0.25rem;
    color: #fff;
    cursor: pointer;
}

.btn-warning {
    background-color: #ffc107;
}

.btn-danger {
    background-color: #dc3545;
}

.alert {
    padding: 0.75rem 1.25rem;
    margin-bottom: 1rem;
    border: 1px solid transparent;
    border-radius: 0.25rem;
}

.alert-success {
    color: #0f5132;
    background-color: #d1e7dd;
    border-color: #badbcc;
}
</style>
@endsection
