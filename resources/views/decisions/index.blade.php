@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h2 class="mb-4">Agents à la retraite ou bientôt</h2>

        {{-- Tableau des agents --}}
        <table class="table table-bordered">
            <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Date de naissance</th>
                <th>Statut</th>
                <th>Décision</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            @foreach($agents as $agent)
                @php
                    // Chercher la décision existante pour cet agent
                    $decision = $decisions->firstWhere('agent_id', $agent->id);
                @endphp
                <tr>
                    <td>{{ $agent->nom }}</td>
                    <td>{{ $agent->prenom }}</td>
                    <td>{{ \Carbon\Carbon::parse($agent->date_naissance)->format('d-m-Y') }}</td>
                    <td>{{ $agent->statut }}</td>
                    <td>
                        @if($decision)
                            {{ $decision->numero_decision }} ({{ $decision->type_decision }})
                        @else
                            Aucun
                        @endif
                    </td>
                    <td>
                        {{-- Créer décision retraite si aucun traitement --}}
                        @if(!$decision && $agent->statut == 'Actif')
                            <a href="{{ route('decisions.createRetraite', $agent->id) }}" class="btn btn-success btn-sm">
                                Créer décision retraite
                            </a>
                        @else
                            <span class="text-muted">Déjà traité</span>
                        @endif

                        {{-- Boutons PDF et Certificat si décision existe --}}
                        @if($decision)
                            <a href="{{ route('decisions.pdf', $decision->id) }}" class="btn btn-danger btn-sm mt-1">
                                PDF
                            </a>
                            <a href="{{ route('decisions.certificat', $decision->id) }}" class="btn btn-primary btn-sm mt-1">
                                Certificat
                            </a>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
