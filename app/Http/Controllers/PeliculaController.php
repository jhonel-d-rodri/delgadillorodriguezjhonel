<?php

namespace App\Http\Controllers;

use App\Models\Pelicula;
use Illuminate\Http\Request;

class PeliculaController extends Controller
{
    public function index()
    {
        $peliculas = Pelicula::all();
        return view('peliculas.index', compact('peliculas'));
    }

    public function create()
    {
        return view('peliculas.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'genero' => 'required',
            'duracion' => 'required|numeric'
        ]);

        Pelicula::create($request->all());

        return redirect('/peliculas');
    }

    public function edit($id)
    {
        $pelicula = Pelicula::findOrFail($id);
        return view('peliculas.edit', compact('pelicula'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required',
            'genero' => 'required',
            'duracion' => 'required|numeric'
        ]);

        $pelicula = Pelicula::findOrFail($id);
        $pelicula->update($request->all());

        return redirect('/peliculas');
    }

    public function destroy($id)
    {
        Pelicula::destroy($id);
        return redirect('/peliculas');
    }
}