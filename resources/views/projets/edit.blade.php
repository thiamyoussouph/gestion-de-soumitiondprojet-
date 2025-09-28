@extends('layouts.app')

@section('title', 'Modifier le projet')
@section('content')
    <h2>Modifier le projet</h2>
    <form method="POST" action="{{ route('projets.update', $projet) }}">
        @csrf
        @method('PUT')
        @include('projets.partials.form')
        <button class="btn btn-primary">Mettre à jour</button>
    </form>
@endsection