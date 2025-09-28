@extends('layouts.app')
@section('title', 'Paramétrage')

@section('content')
<div class="container">
    <h2 class="mb-4">Paramétrage</h2>
    <ul class="list-group">
        <li class="list-group-item"><a href="{{ route('regions.index') }}">Régions</a></li>
        <li class="list-group-item"><a href="{{ route('departements.index') }}">Départements</a></li>
        <li class="list-group-item"><a href="{{ route('communes.index') }}">Communes</a></li>
        <li class="list-group-item"><a href="{{ route('quartiers.index') }}">Quartiers</a></li>
        <li class="list-group-item"><a href="{{ route('type-responsables.index') }}">Types de Responsable</a></li>
    </ul>
</div>
@endsection
