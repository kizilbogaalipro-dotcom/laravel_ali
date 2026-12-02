@extends('layouts.app', ['title' => 'Retards'])

@section('content')
<div class="container py-4">
    <h1>Livres en retard</h1>

    @if($emprunts->isEmpty())
        <div class="alert alert-success">Aucun retard.</div>
    @else
        <ul class="list-group">
            @foreach($emprunts as $emprunt)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <strong>{{ $emprunt->livre->titre }}</strong><br>
                        <small>{{ $emprunt->user->name }}</small>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-danger">En retard</span>
                        <form method="POST" action="{{ route('gestion.emprunts.retour', $emprunt) }}">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-primary">Enregistrer le retour</button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
</div>
@endsection
