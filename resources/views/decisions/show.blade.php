@extends('layouts.app')

@section('content')
    <div class="container mt-4">

        <h2 class="mb-4">Détails de la décision</h2>

        <div class="card">
            <div class="card-body">

                <div class="mb-3">
                    <strong>Agent :</strong>
                    {{ $decision->agent->nom ?? '' }} {{ $decision->agent->prenom ?? '' }}
                </div>

                <div class="mb-3">
                    <strong>Matricule :</strong>
                    {{ $decision->agent->matricule ?? '' }}
                </div>

                <div class="mb-3">
                    <strong>Type de décision :</strong>
                    {{ $decision->type_decision }}
                </div>

                <div class="mb-3">
                    <strong>Date de décision :</strong>
                    {{ $decision->date_decision }}
                </div>

                <div class="mb-3">
                    <strong>Motif :</strong>
                    {{ $decision->motif }}
                </div>

            </div>
        </div>

        <a href="{{ route('decisions.index') }}" class="btn btn-secondary mt-3">
            Retour
        </a>

    </div>
@endsection
