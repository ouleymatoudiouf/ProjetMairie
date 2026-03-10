@extends('layouts.app')

@section('content')
    <h3>Liste des Directions</h3>

    <a href="{{ route('directions.create') }}" class="btn btn-primary mb-3">
        Ajouter une Direction
    </a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
        <tr>
            <th>Nom Direction</th>
            <th>Description</th>
            <th>Nombre Agents</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach($directions as $direction)
            <tr>
                <td>{{ $direction->nom_direction }}</td>
                <td>{{ $direction->description }}</td>
                <td>{{ $direction->agents->count() }}</td>
                <td>
                    <a href="{{ route('directions.edit',$direction->id) }}"
                       class="btn btn-warning btn-sm">Modifier</a>

                    <form action="{{ route('directions.destroy',$direction->id) }}"
                          method="POST"
                          style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Supprimer cette direction ?')">
                            Supprimer
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
