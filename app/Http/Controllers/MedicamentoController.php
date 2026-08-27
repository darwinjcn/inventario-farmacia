<?php
namespace App\Http\Controllers;
use App\Models\Medicamento;
use App\Models\Laboratorio;
use App\Models\Categoria;
use Illuminate\Http\Request;

class MedicamentoController extends Controller
{
    public function index()
    {
        // Carga las relaciones 'laboratorio' y 'categoria' para evitar N+1 query problem
        $medicamentos = Medicamento::with(['laboratorio', 'categoria'])->paginate(10);
        return view('medicamentos.index', compact('medicamentos'));
    }

    public function create()
    {
        $laboratorios = Laboratorio::all(); // Necesitas todos los laboratorios
        $categorias = Categoria::all();     // Necesitas todas las categorías
        return view('medicamentos.create', compact('laboratorios', 'categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'lote' => 'required|string|max:255|unique:medicamentos',
            'fecha_vencimiento' => 'required|date',
            'precio_unitario' => 'required|numeric|min:0',
            'stock_actual' => 'required|integer|min:0',
            'laboratorio_id' => 'required|exists:laboratorios,id', // Verifica que el ID exista en la tabla laboratorios
            'categoria_id' => 'required|exists:categorias,id',     // Verifica que el ID exista en la tabla categorias
        ]);

        Medicamento::create($request->all());
        return redirect()->route('medicamentos.index')
                         ->with('success', 'Medicamento creado exitosamente.');
    }

    public function show(Medicamento $medicamento)
    {
        return view('medicamentos.show', compact('medicamento'));
    }

    public function edit(Medicamento $medicamento)
    {
        $laboratorios = Laboratorio::all();
        $categorias = Categoria::all();
        return view('medicamentos.edit', compact('medicamento', 'laboratorios', 'categorias'));
    }

    public function update(Request $request, Medicamento $medicamento)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'descripcion' => 'nullable|string',
            'lote' => 'required|string|max:255|unique:medicamentos,lote,' . $medicamento->id, // Único, excepto el lote actual
            'fecha_vencimiento' => 'required|date',
            'precio_unitario' => 'required|numeric|min:0',
            'stock_actual' => 'required|integer|min:0',
            'laboratorio_id' => 'required|exists:laboratorios,id',
            'categoria_id' => 'required|exists:categorias,id',
        ]);

        $medicamento->update($request->all());
        return redirect()->route('medicamentos.index')
                         ->with('success', 'Medicamento actualizado exitosamente.');
    }

    public function destroy(Medicamento $medicamento)
    {
        $medicamento->delete();
        return redirect()->route('medicamentos.index')
                         ->with('success', 'Medicamento eliminado exitosamente.');
    }
}