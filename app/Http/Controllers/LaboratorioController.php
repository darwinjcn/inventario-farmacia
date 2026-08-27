<?php
namespace App\Http\Controllers;
use App\Models\Laboratorio;
use Illuminate\Http\Request;

class LaboratorioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $laboratorios = Laboratorio::paginate(10); // Obtener todos los laboratorios, paginados
        return view('laboratorios.index', compact('laboratorios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('laboratorios.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255|unique:laboratorios', // Nombre es requerido y único
            'direccion' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:255',
        ]);

        Laboratorio::create($request->all()); // Crear un nuevo laboratorio con los datos validados
        return redirect()->route('laboratorios.index') // Redirigir a la lista de laboratorios
                         ->with('success', 'Laboratorio creado exitosamente.'); // Mensaje de éxito
    }

    /**
     * Display the specified resource.
     */
    public function show(Laboratorio $laboratorio) // Inyección de modelo: Laravel encuentra el laboratorio por ID
    {
        return view('laboratorios.show', compact('laboratorio'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Laboratorio $laboratorio)
    {
        return view('laboratorios.edit', compact('laboratorio'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Laboratorio $laboratorio)
    {
        $request->validate([
            'nombre' => 'required|string|max:255|unique:laboratorios,nombre,' . $laboratorio->id, // Unique excepto para sí mismo
            'direccion' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:255',
        ]);

        $laboratorio->update($request->all()); // Actualizar el laboratorio con los datos validados
        return redirect()->route('laboratorios.index')
                         ->with('success', 'Laboratorio actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Laboratorio $laboratorio)
    {
        $laboratorio->delete(); // Eliminar el laboratorio
        return redirect()->route('laboratorios.index')
                         ->with('success', 'Laboratorio eliminado exitosamente.');
    }
}