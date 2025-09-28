@extends('layouts.app')
@section('title', 'Communes')
@section('content')
<div class="container">
    <h2 class="mb-4">Gestion des Communes</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addCommuneModal">Ajouter une commune</button>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Département</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($communes as $c)
                <tr>
                    <td>{{ $c->nom }}</td>
                    <td>{{ $c->departement->nom }}</td>
                    <td>
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editCommuneModal{{ $c->id }}">Modifier</button>
                        <form action="{{ route('communes.destroy', $c) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">Supprimer</button>
                        </form>

                        <!-- Modal Modifier -->
                        <div class="modal fade" id="editCommuneModal{{ $c->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Modifier la commune</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="{{ route('communes.update', $c) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <input type="text" name="nom" class="form-control mb-2" value="{{ $c->nom }}" required>
                                            <select name="departement_id" class="form-control" required>
                                                @foreach($departements as $dep)
                                                    <option value="{{ $dep->id }}" {{ $c->departement_id == $dep->id ? 'selected' : '' }}>{{ $dep->nom }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                            <button type="submit" class="btn btn-primary">Mettre à jour</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Modal Ajouter -->
<div class="modal fade" id="addCommuneModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ajouter une commune</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('communes.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <input type="text" name="nom" class="form-control mb-2" placeholder="Nom de la commune" required>
                    <select name="departement_id" class="form-control" required>
                        <option value="">-- Sélectionnez un département --</option>
                        @foreach($departements as $dep)
                            <option value="{{ $dep->id }}">{{ $dep->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success">Ajouter</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection