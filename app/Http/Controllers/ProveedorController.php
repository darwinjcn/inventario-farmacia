<?php

namespace App\Http\Controllers;

use App\Models\Proveedor; // Importa el modelo Proveedor
use Illuminate\Http\Request; // Importa la clase Request

class ProveedorController extends Controller
{
    /**
     * Muestra una lista de todos los proveedores.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Obtiene todos los proveedores de la base de datos y los pagina (10 por página)
        $proveedores = Proveedor::paginate(10);
        // Retorna la vista 'proveedores.index' y le pasa los proveedores
        return view('proveedores.index', compact('proveedores'));
    }

    /**
     * Muestra el formulario para crear un nuevo proveedor.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        // Retorna la vista 'proveedores.create' que contendrá el formulario
        return view('proveedores.create');
    }

    /**
     * Almacena un nuevo proveedor en la base de datos.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // Valida los datos de la petición.
        // 'nombre' es requerido, cadena, máximo 255 caracteres y único en la tabla 'proveedores'.
        // 'email' es opcional, debe ser un email válido y único en la tabla 'proveedores'.
        $request->validate([
            'nombre' => 'required|string|max:255|unique:proveedores',
            'contacto' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:proveedores',
        ]);

        // Crea un nuevo proveedor en la base de datos con los datos validados.
        Proveedor::create($request->all());

        // Redirige al usuario a la ruta 'proveedores.index'
        // y añade un mensaje de éxito a la sesión.
        return redirect()->route('proveedores.index')
                         ->with('success', 'Proveedor creado exitosamente.');
    }

    /**
     * Muestra los detalles de un proveedor específico.
     *
     * @param  \App\Models\Proveedor  $proveedor
     * @return \Illuminate\View\View
     */
    public function show(Proveedor $proveedor)
    {
        // Retorna la vista 'proveedores.show' y le pasa el proveedor encontrado
        return view('proveedores.show', compact('proveedor'));
    }

    /**
     * Muestra el formulario para editar un proveedor existente.
     *
     * @param  \App\Models\Proveedor  $proveedor
     * @return \Illuminate\View\View
     */
    public function edit(Proveedor $proveedor)
    {
        // Retorna la vista 'proveedores.edit' y le pasa el proveedor para pre-llenar el formulario
        return view('proveedores.edit', compact('proveedor'));
    }

    /**
     * Actualiza un proveedor existente en la base de datos.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Proveedor  $proveedor
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Proveedor $proveedor)
    {
        // Valida los datos de la petición para la actualización.
        // 'nombre' es único excepto para el proveedor actual.
        // 'email' es único excepto para el proveedor actual.
        $request->validate([
            'nombre' => 'required|string|max:255|unique:proveedores,nombre,' . $proveedor->id,
            'contacto' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:proveedores,email,' . $proveedor->id,
        ]);

        // Actualiza el proveedor con los datos validados.
        $proveedor->update($request->all());

        // Redirige al usuario a la ruta 'proveedores.index'
        // y añade un mensaje de éxito a la sesión.
        return redirect()->route('proveedores.index')
                         ->with('success', 'Proveedor actualizado exitosamente.');
    }

    /**
     * Elimina un proveedor de la base de datos.
     *
     * @param  \App\Models\Proveedor  $proveedor
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Proveedor $proveedor)
    {
        // Elimina el proveedor de la base de datos.
        $proveedor->delete();

        // Redirige al usuario a la ruta 'proveedores.index'
        // y añade un mensaje de éxito a la sesión.
        return redirect()->route('proveedores.index')
                         ->with('success', 'Proveedor eliminado exitosamente.');
    }
}