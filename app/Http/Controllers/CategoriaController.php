<?php

namespace App\Http\Controllers;

use App\Models\Categoria; // Importa el modelo Categoria
use Illuminate\Http\Request; // Importa la clase Request para manejar las peticiones HTTP

class CategoriaController extends Controller
{
    /**
     * Muestra una lista de todas las categorías.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Obtiene todas las categorías de la base de datos y las pagina (10 por página)
        $categorias = Categoria::paginate(10);
        // Retorna la vista 'categorias.index' y le pasa las categorías
        return view('categorias.index', compact('categorias'));
    }

    /**
     * Muestra el formulario para crear una nueva categoría.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        // Retorna la vista 'categorias.create' que contendrá el formulario
        return view('categorias.create');
    }

    /**
     * Almacena una nueva categoría en la base de datos.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Valida los datos de la petición.
        // 'nombre' es requerido, debe ser una cadena, máximo 255 caracteres y único en la tabla 'categorias'.
        // 'descripcion' es opcional y debe ser una cadena.
        $request->validate([
            'nombre' => 'required|string|max:255|unique:categorias',
            'descripcion' => 'nullable|string',
        ]);

        // Crea una nueva categoría en la base de datos con los datos validados.
        Categoria::create($request->all());

        // Redirige al usuario a la ruta 'categorias.index' (lista de categorías)
        // y añade un mensaje de éxito a la sesión.
        return redirect()->route('categorias.index')
                         ->with('success', 'Categoría creada exitosamente.');
    }

    /**
     * Muestra los detalles de una categoría específica.
     *
     * @param  \App\Models\Categoria  $categoria // Inyección de modelo: Laravel busca la categoría por ID
     * @return \Illuminate\View\View
     */
    public function show(Categoria $categoria)
    {
        // Retorna la vista 'categorias.show' y le pasa la categoría encontrada
        return view('categorias.show', compact('categoria'));
    }

    /**
     * Muestra el formulario para editar una categoría existente.
     *
     * @param  \App\Models\Categoria  $categoria
     * @return \Illuminate\View\View
     */
    public function edit(Categoria $categoria)
    {
        // Retorna la vista 'categorias.edit' y le pasa la categoría para pre-llenar el formulario
        return view('categorias.edit', compact('categoria'));
    }

    /**
     * Actualiza una categoría existente en la base de datos.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Categoria  $categoria
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Categoria $categoria)
    {
        // Valida los datos de la petición para la actualización.
        // 'nombre' es requerido, único en la tabla 'categorias' excepto para la categoría actual ($categoria->id).
        $request->validate([
            'nombre' => 'required|string|max:255|unique:categorias,nombre,' . $categoria->id,
            'descripcion' => 'nullable|string',
        ]);

        // Actualiza la categoría con los datos validados.
        $categoria->update($request->all());

        // Redirige al usuario a la ruta 'categorias.index'
        // y añade un mensaje de éxito a la sesión.
        return redirect()->route('categorias.index')
                         ->with('success', 'Categoría actualizada exitosamente.');
    }

    /**
     * Elimina una categoría de la base de datos.
     *
     * @param  \App\Models\Categoria  $categoria
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Categoria $categoria)
    {
        // Elimina la categoría de la base de datos.
        $categoria->delete();

        // Redirige al usuario a la ruta 'categorias.index'
        // y añade un mensaje de éxito a la sesión.
        return redirect()->route('categorias.index')
                         ->with('success', 'Categoría eliminada exitosamente.');
    }
}
