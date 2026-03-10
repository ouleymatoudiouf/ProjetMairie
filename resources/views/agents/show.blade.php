@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h2>Détails de l'Agent</h2>

        <div class="card mt-3">
            <div class="card-body">
                <div class="row mb-2">
                    <div class="col-md-3"><strong>Matricule :</strong></div>
                    <div class="col-md-9">{{ $agent->matricule }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-3"><strong>Nom :</strong></div>
                    <div class="col-md-9">{{ $agent->nom }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-3"><strong>Prénom :</strong></div>
                    <div class="col-md-9">{{ $agent->prenom }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-3"><strong>Date de naissance :</strong></div>
                    <div class="col-md-9">{{ date('d/m/Y', strtotime($agent->date_naissance)) }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-3"><strong>lieu de naissance :</strong></div>
                    <div class="col-md-9">{{ $agent->lieu_naissance }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-3"><strong>Date d'embauche :</strong></div>
                    <div class="col-md-9">{{ date('d/m/Y', strtotime($agent->date_embauche)) }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-3"><strong>Téléphone :</strong></div>
                    <div class="col-md-9">{{ $agent->telephone }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-3"><strong>Email :</strong></div>
                    <div class="col-md-9">{{ $agent->email }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-3"><strong>Fonction :</strong></div>
                    <div class="col-md-9">{{ $agent->fonction }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-3"><strong>Statut :</strong></div>
                    <div class="col-md-9">{{ $agent->statut }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-3"><strong>Direction :</strong></div>
                    <div class="col-md-9">{{ $agent->direction->nom_direction ?? 'Non renseignée' }}</div>
                </div>
                <div class="row mb-2">
                    <div class="col-md-3"><strong>Service :</strong></div>
                    <div class="col-md-9">{{ $agent->service->nom_service ?? 'Non renseigné' }}</div>
                </div>

                <a href="{{ route('agents.index') }}" class="btn btn-secondary mt-3">Retour à la liste</a>
                <a href="{{ route('agents.edit', $agent->id) }}" class="btn btn-warning mt-3">Modifier</a>
            </div>
        </div>
    </div>
@endsection
