@extends('layouts.app')

@section('content')
    <h3>Modifier la Direction</h3>

    <form action="{{ route('directions.update',$direction->id) }}"
          method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nom de la Direction</label>
            <input type="text" name="nom_direction"
                   value="{{ $direction->nom_direction }}"
                   class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description"
                      class="form-control">
            {{ $direction->description }}
        </textarea>
        </div>

        <button class="btn btn-success">Mettre à jour</button>
        <a href="{{ route('directions.index') }}"
           class="btn btn-secondary">Retour</a>
    </form>
@endsection
