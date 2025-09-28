@extends('layouts.app')

@section('title', 'Détails du projet')
@section('content')
    <h2>{{ $projet->nom_projet }}</h2>
    <p><strong>Statut :</strong> {{ $projet->statut->libelle }}</p>
    <form method="POST" action="{{ route('admin.projets.valider', $projet) }}" class="d-inline">
        @csrf
        @method('PATCH')
        <button class="btn btn-success">Valider</button>
    </form>
    <form method="POST" action="{{ route('admin.projets.rejeter', $projet) }}" class="d-inline">
        @csrf
        @method('PATCH')
        <button class="btn btn-danger">Rejeter</button>
    </form>
    <a href="{{ route('admin.projets.index') }}" class="btn btn-secondary">Retour</a>
@endsection
