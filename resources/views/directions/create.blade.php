@extends('layouts.app')

@section('content')
    <h3>Ajouter une Direction</h3>

    <form action="{{ route('directions.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Nom de la Direction</label>
            <input type="text" name="nom_direction"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description"
                      class="form-control"></textarea>
        </div>

        <button class="btn btn-success">Enregistrer</button>
        <a href="{{ route('directions.index') }}"
           class="btn btn-secondary">Retour</a>
    </form>
@endsection
