@extends('layouts.app')
@section('title', 'Quartiers')
@section('content')
<div class="container">
    <h2 class="mb-4">Gestion des Quartiers</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addQuartierModal">Ajouter un quartier</button>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Commune</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($quartiers as $q)
                <tr>
                    <td>{{ $q->nom }}</td>
                    <td>{{ $q->commune->nom }}</td>
                    <td>
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editQuartierModal{{ $q->id }}">Modifier</button>
                        <form action="{{ route('quartiers.destroy', $q) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ?')">Supprimer</button>
                        </form>

                        <!-- Modal Modifier -->
                        <div class="modal fade" id="editQuartierModal{{ $q->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Modifier le quartier</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="{{ route('quartiers.update', $q) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <input type="text" name="nom" class="form-control mb-2" value="{{ $q->nom }}" required>
                                            <select name="commune_id" class="form-control" required>
                                                @foreach($communes as $com)
                                                    <option value="{{ $com->id }}" {{ $q->commune_id == $com->id ? 'selected' : '' }}>{{ $com->nom }}</option>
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
<div class="modal fade" id="addQuartierModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ajouter un quartier</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('quartiers.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <input type="text" name="nom" class="form-control mb-2" placeholder="Nom du quartier" required>
                    <select name="commune_id" class="form-control" required>
                        <option value="">-- Sélectionnez une commune --</option>
                        @foreach($communes as $com)
                            <option value="{{ $com->id }}">{{ $com->nom }}</option>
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
