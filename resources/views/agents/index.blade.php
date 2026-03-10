@extends('layouts.app')

@section('content')
    <div class="container mt-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2>Liste des agents</h2>
            <a href="{{ route('agents.create') }}" class="btn btn-primary">
                Ajouter un agent
            </a>
        </div>

        {{-- Message succès --}}
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="card">
            <div class="card-body">

                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Date naissance</th>
                        <th>Date embauche</th>
                        <th>Téléphone</th>
                        <th>Fonction</th>
                        <th>Direction</th>
                        <th>Service</th>
                        <th>Statut</th>
                        <th width="220">Actions</th>
                    </tr>
                    </thead>

                    <tbody>
                    @forelse($agents as $agent)
                        <tr>
                            <td>{{ $agent->id }}</td>
                            <td>{{ $agent->nom }}</td>
                            <td>{{ $agent->prenom }}</td>
                            <td>{{ $agent->date_naissance->format('Y-m-d') }}</td>
                            <td>{{ $agent->date_embauche->format('Y-m-d') }}</td>
                            <td>{{ $agent->telephone }}</td>

                            <td>{{ $agent->fonction->nom ?? 'Non défini' }}</td>
                            <td>{{ $agent->direction->nom ?? 'Non défini' }}</td>
                            <td>{{ $agent->service->nom ?? 'Non défini' }}</td>

                            <td>
                                @if($agent->statut == 'Actif')
                                    <span class="badge bg-success">Actif</span>
                                @else
                                    <span class="badge bg-danger">Retraite</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('agents.show', $agent->id) }}" class="btn btn-info btn-sm">
                                    Voir
                                </a>

                                <a href="{{ route('agents.edit', $agent->id) }}" class="btn btn-warning btn-sm">
                                    Modifier
                                </a>


                                <form action="{{ route('agents.destroy', $agent->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cet agent ?')">
                                        Supprimer
                                    </button>
                                </form>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="11" class="text-center">
                                Aucun agent enregistré
                            </td>
                        </tr>
                    @endforelse
                    </tbody>

                </table>

            </div>
        </div>

    </div>
@endsection
