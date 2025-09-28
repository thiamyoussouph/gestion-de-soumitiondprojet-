@extends('layouts.app')
@section('title', 'Régions')
@section('content')
<div class="container">
    <h2 class="mb-4">Gestion des Régions</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Bouton Ajouter -->
    <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addRegionModal">Ajouter une région</button>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($regions as $region)
                <tr>
                    <td>{{ $region->nom }}</td>
                    <td>
                        <!-- Modifier -->
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editRegionModal{{ $region->id }}">Modifier</button>
                        <!-- Supprimer -->
                        <form action="{{ route('regions.destroy', $region) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">Supprimer</button>
                        </form>

                        <!-- Modal Modifier -->
                        <div class="modal fade" id="editRegionModal{{ $region->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Modifier la région</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="{{ route('regions.update', $region) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <input type="text" name="nom" class="form-control" value="{{ $region->nom }}" required>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                            <button type="submit" class="btn btn-primary">Enregistrer</button>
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
<div class="modal fade" id="addRegionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ajouter une région</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('regions.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <input type="text" name="nom" class="form-control" placeholder="Nom de la région" required>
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