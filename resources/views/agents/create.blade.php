@extends('layouts.app')

@section('content')
    <div class="container mt-4">

        <h2 class="mb-4">Créer un nouvel agent</h2>

        {{-- Affichage erreurs --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card">
            <div class="card-body">

                <form action="{{ route('agents.store') }}" method="POST" id="agentForm">
                    @csrf

                    {{-- Informations personnelles --}}
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label>Nom</label>
                            <input type="text" name="nom" id="nom" class="form-control" value="{{ old('nom') }}" required>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Prénom</label>
                            <input type="text" name="prenom" id="prenom" class="form-control" value="{{ old('prenom') }}" required>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Date de naissance</label>
                            <input type="date" name="date_naissance" class="form-control" value="{{ old('date_naissance') }}" required>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Lieu de naissance</label>
                            <input type="text" name="lieu_naissance" class="form-control" value="{{ old('lieu_naissance') }}" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label>Date d'embauche</label>
                            <input type="date" name="date_embauche" class="form-control" value="{{ old('date_embauche') }}" required>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Téléphone</label>
                            <input type="text" name="telephone" class="form-control" value="{{ old('telephone') }}">
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}">
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Fonction</label>
                            <select name="fonction_id" class="form-control" required>
                                <option value="">Sélectionner une fonction</option>
                                @foreach($fonctions as $fonction)
                                    <option value="{{ $fonction->id }}"
                                        {{ old('fonction_id') == $fonction->id ? 'selected' : '' }}>
                                        {{ $fonction->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Statut, Direction, Service --}}
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label>Statut</label>
                            <select name="statut" class="form-control" required>
                                <option value="Actif" {{ old('statut') == 'Actif' ? 'selected' : '' }}>Actif</option>
                                <option value="Retraite" {{ old('statut') == 'Retraite' ? 'selected' : '' }}>Retraite</option>
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>Direction</label>
                            <select name="direction_id" class="form-control" required>
                                <option value="">Sélectionner</option>
                                @foreach($directions as $direction)
                                    <option value="{{ $direction->id }}" {{ old('direction_id') == $direction->id ? 'selected' : '' }}>
                                        {{ $direction->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>Service</label>
                            <select name="service_id" class="form-control" required>
                                <option value="">Sélectionner</option>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}" {{ old('service_id') == $service->id ? 'selected' : '' }}>
                                        {{ $service->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Boutons --}}
                    <button type="submit" class="btn btn-success mt-3">Créer l'agent</button>
                    <a href="{{ route('agents.index') }}" class="btn btn-secondary mt-3">Retour</a>

                </form>
            </div>
        </div>
    </div>

    {{-- Script JS pour formatage noms/prénoms --}}
    <script>
        const nomInput = document.getElementById('nom');
        const prenomInput = document.getElementById('prenom');

        // Forcer majuscules pour le nom et interdire chiffres/caractères spéciaux
        nomInput.addEventListener('input', function() {
            this.value = this.value.replace(/[^a-zA-Z\s]/g, '').toUpperCase();
        });

        // Forcer première lettre majuscule pour le prénom et interdire chiffres/caractères spéciaux
        prenomInput.addEventListener('input', function() {
            this.value = this.value.replace(/[^a-zA-Z\s]/g, '');
            this.value = this.value.charAt(0).toUpperCase() + this.value.slice(1).toLowerCase();
        });
    </script>
@endsection
