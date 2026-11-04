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
                    <span class="badge bg-danger">En retard</span>
                </li>
            @endforeach
        </ul>
    @endif
</div>
@endsection
