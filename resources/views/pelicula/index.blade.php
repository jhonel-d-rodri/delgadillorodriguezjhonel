@extends('adminlte::page')

@section('title', 'Películas')

@section('content')
    <a href="{{ url('peliculas/create') }}" class="btn btn-primary">Nueva Película</a>

    <table class="table mt-3">
        <tr>
            <th>Nombre</th>
            <th>Género</th>
            <th>Duración</th>
            <th>Acciones</th>
        </tr>

        @foreach($peliculas as $p)
        <tr>
            <td>{{ $p->nombre }}</td>
            <td>{{ $p->genero }}</td>
            <td>{{ $p->duracion }}</td>
            <td>
                <a href="{{ url('peliculas/'.$p->id.'/edit') }}" class="btn btn-warning">Editar</a>

                <form action="{{ url('peliculas/'.$p->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
@stop