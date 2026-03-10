@extends('layouts.app')

@section('content')
    <div class="container mt-4">

        <h2 class="mb-4">Modifier l'agent : {{ $agent->nom }} {{ $agent->prenom }}</h2>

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

                <form action="{{ route('agents.update', $agent->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Informations personnelles --}}
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label>Nom</label>
                            <input type="text" name="nom" class="form-control" value="{{ old('nom', $agent->nom) }}" required>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Prénom</label>
                            <input type="text" name="prenom" class="form-control" value="{{ old('prenom', $agent->prenom) }}" required>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Date de naissance</label>
                            <input type="date" name="date_naissance" class="form-control" value="{{ old('date_naissance', $agent->date_naissance->format('Y-m-d')) }}" required>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Lieu de naissance</label>
                            <input type="text" name="lieu_naissance" class="form-control" value="{{ old('lieu_naissance', $agent->lieu_naissance) }}" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <label>Date d'embauche</label>
                            <input type="date" name="date_embauche" class="form-control" value="{{ old('date_embauche', $agent->date_embauche->format('Y-m-d')) }}" required>
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Téléphone</label>
                            <input type="text" name="telephone" class="form-control" value="{{ old('telephone', $agent->telephone) }}">
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $agent->email) }}">
                        </div>

                        <div class="col-md-3 mb-3">
                            <label>Fonction</label>
                            <select name="fonction_id" class="form-control" required>
                                <option value="">Sélectionner une fonction</option>
                                @foreach($fonctions as $fonction)
                                    <option value="{{ $fonction->id }}"
                                        {{ old('fonction_id', $agent->fonction_id) == $fonction->id ? 'selected' : '' }}>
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
                                <option value="Actif" {{ old('statut', $agent->statut) == 'Actif' ? 'selected' : '' }}>Actif</option>
                                <option value="Retraite" {{ old('statut', $agent->statut) == 'Retraite' ? 'selected' : '' }}>Retraite</option>
                            </select>
                        </div>

                        <div class="col-md-4 mb-3">
                            <label>Direction</label>
                            <select name="direction_id" class="form-control" required>
                                <option value="">Sélectionner</option>
                                @foreach($directions as $direction)
                                    <option value="{{ $direction->id }}" {{ old('direction_id', $agent->direction_id) == $direction->id ? 'selected' : '' }}>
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
                                    <option value="{{ $service->id }}" {{ old('service_id', $agent->service_id) == $service->id ? 'selected' : '' }}>
                                        {{ $service->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Boutons --}}
                    <button type="submit" class="btn btn-primary mt-3">Mettre à jour</button>
                    <a href="{{ route('agents.index') }}" class="btn btn-secondary mt-3">Retour</a>

                </form>
            </div>
        </div>
    </div>
@endsection
