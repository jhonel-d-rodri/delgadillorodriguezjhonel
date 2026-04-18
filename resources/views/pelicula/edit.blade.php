<form action="/peliculas/{{ $pelicula->id }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="nombre" value="{{ $pelicula->nombre }}">
    <input type="text" name="genero" value="{{ $pelicula->genero }}">
    <input type="number" name="duracion" value="{{ $pelicula->duracion }}">

    <button>Actualizar</button>
</form>