@extends('layouts.app')
@section('title', 'Départements')
@section('content')
<div class="container">
    <h2 class="mb-4">Gestion des Départements</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addDepartementModal">Ajouter un département</button>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Région</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($departements as $dep)
                <tr>
                    <td>{{ $dep->nom }}</td>
                    <td>{{ $dep->region->nom }}</td>
                    <td>
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editDepartementModal{{ $dep->id }}">Modifier</button>
                        <form action="{{ route('departements.destroy', $dep) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">Supprimer</button>
                        </form>

                        <!-- Modal Modifier -->
                        <div class="modal fade" id="editDepartementModal{{ $dep->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Modifier le département</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="{{ route('departements.update', $dep) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <input type="text" name="nom" class="form-control mb-2" value="{{ $dep->nom }}" required>
                                            <select name="region_id" class="form-control" required>
                                                @foreach($regions as $reg)
                                                    <option value="{{ $reg->id }}" {{ $dep->region_id == $reg->id ? 'selected' : '' }}>{{ $reg->nom }}</option>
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
<div class="modal fade" id="addDepartementModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ajouter un département</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('departements.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <input type="text" name="nom" class="form-control mb-2" placeholder="Nom du département" required>
                    <select name="region_id" class="form-control" required>
                        <option value="">-- Sélectionnez une région --</option>
                        @foreach($regions as $region)
                            <option value="{{ $region->id }}">{{ $region->nom }}</option>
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
