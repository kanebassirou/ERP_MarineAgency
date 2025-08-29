@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Factures Avoir</h1>
    <a href="{{ route('facture_avoirs.create') }}" class="btn btn-primary mb-3">Nouvelle facture avoir</a>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Numéro</th>
                <th>Facture liée</th>
                <th>Montant</th>
                <th>Motif</th>
                <th>Date</th>
                <th>Utilisateur</th>
            </tr>
        </thead>
        <tbody>
            @foreach($avoirs as $avoir)
            <tr>
                <td>{{ $avoir->id }}</td>
                <td>{{ $avoir->numero_avoir }}</td>
                <td>{{ $avoir->facture->numero_facture ?? '-' }}</td>
                <td>{{ number_format($avoir->montant, 2, ',', ' ') }} €</td>
                <td>{{ $avoir->motif }}</td>
                <td>{{ $avoir->date_avoir }}</td>
                <td>{{ $avoir->user->name ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $avoirs->links() }}
</div>
@endsection
