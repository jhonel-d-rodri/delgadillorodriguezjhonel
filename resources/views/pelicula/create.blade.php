<form action="/peliculas" method="POST">
    @csrf
    <input type="text" name="nombre" placeholder="Nombre">
    <input type="text" name="genero" placeholder="Género">
    <input type="number" name="duracion" placeholder="Duración">
    <button>Guardar</button>
</form>