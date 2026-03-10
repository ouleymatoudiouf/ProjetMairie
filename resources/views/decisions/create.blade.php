@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h2>Décision de retraite pour : {{ $selectedAgent->nom }} {{ $selectedAgent->prenom }}</h2>

        <form action="{{ route('decisions.storeRetraite', $selectedAgent->id) }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>Agent</label>
                <input type="text" class="form-control" value="{{ $selectedAgent->nom }} {{ $selectedAgent->prenom }}" readonly>
            </div>

            <div class="mb-3">
                <label>Date de naissance</label>
                <input type="text" class="form-control" value="{{ \Carbon\Carbon::parse($selectedAgent->date_naissance)->format('d/m/Y') }}" readonly>
            </div>

            <div class="mb-3">
                <label>Date de retraite prévue</label>
                <input type="text" class="form-control" value="{{ \Carbon\Carbon::parse($dateRetraite)->format('d/m/Y') }}" readonly>
            </div>

            <div class="mb-3">
                <label>Date décision</label>
                <input type="date" name="date_decision" class="form-control" value="{{ date('Y-m-d') }}" required>
            </div>

            <div class="mb-3">
                <label>Date effet (date exacte de retraite)</label>
                <input type="date" name="date_effet" class="form-control" value="{{ $dateRetraite }}" required>
            </div>

            <button type="submit" class="btn btn-success">Enregistrer la décision</button>
            <a href="{{ route('decisions.index') }}" class="btn btn-secondary">Retour à la liste</a>
        </form>
    </div>
@endsection
