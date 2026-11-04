@extends('layouts.app', ['title' => 'Mes emprunts'])

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Mes emprunts</h1>

    @if($emprunts->isEmpty())
        <div class="alert alert-info">Vous n'avez aucun emprunt en cours.</div>
    @else
        <ul class="list-group">
            @foreach($emprunts as $emprunt)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span>{{ $emprunt->livre->titre }}</span>
                    <small>Retour prévu le {{ $emprunt->retour_prevu_le->format('d/m/Y') }}</small>
                </li>
            @endforeach
        </ul>
    @endif
</div>
@endsection
