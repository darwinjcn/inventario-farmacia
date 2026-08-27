<?php
namespace App\Http\Controllers;
use App\Models\MovimientoInventario;
use App\Models\Medicamento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Para transacciones

class MovimientoInventarioController extends Controller
{
    /**
     * Muestra el historial de movimientos de inventario.
     */
    public function index()
    {
        $movimientos = MovimientoInventario::with('medicamento')->latest()->paginate(10);
        return view('movimientos.index', compact('movimientos'));
    }

    /**
     * Muestra el formulario para registrar una entrada de medicamento.
     */
    public function createEntrada()
    {
        $medicamentos = Medicamento::all();
        return view('movimientos.entrada', compact('medicamentos'));
    }

    /**
     * Almacena una nueva entrada de medicamento y actualiza el stock.
     */
    public function storeEntrada(Request $request)
    {
        $request->validate([
            'medicamento_id' => 'required|exists:medicamentos,id',
            'cantidad' => 'required|integer|min:1',
            'descripcion' => 'nullable|string',
        ]);

        // Usar una transacción para asegurar que ambos cambios (movimiento y stock) se hagan o ninguno
        DB::transaction(function () use ($request) {
            $medicamento = Medicamento::findOrFail($request->medicamento_id);

            MovimientoInventario::create([
                'medicamento_id' => $request->medicamento_id,
                'tipo_movimiento' => 'entrada',
                'cantidad' => $request->cantidad,
                'descripcion' => $request->descripcion,
                'user_id' => auth()->id() // Asumiendo que el usuario está autenticado
            ]);

            $medicamento->increment('stock_actual', $request->cantidad); // Aumenta el stock
        });

        return redirect()->route('movimientos-inventario.index')
                         ->with('success', 'Entrada de medicamento registrada exitosamente.');
    }

    /**
     * Muestra el formulario para registrar una salida de medicamento.
     */
    public function createSalida()
    {
        $medicamentos = Medicamento::all();
        return view('movimientos.salida', compact('medicamentos'));
    }

    /**
     * Almacena una nueva salida de medicamento y actualiza el stock.
     */
    public function storeSalida(Request $request)
    {
        $request->validate([
            'medicamento_id' => 'required|exists:medicamentos,id',
            'cantidad' => 'required|integer|min:1',
            'descripcion' => 'nullable|string',
        ]);

        DB::transaction(function () use ($request) {
            $medicamento = Medicamento::findOrFail($request->medicamento_id);

            // Validar que haya suficiente stock antes de la salida
            if ($medicamento->stock_actual < $request->cantidad) {
                throw new \Exception('No hay suficiente stock para esta salida.');
            }

            MovimientoInventario::create([
                'medicamento_id' => $request->medicamento_id,
                'tipo_movimiento' => 'salida',
                'cantidad' => $request->cantidad,
                'descripcion' => $request->descripcion,
                'user_id' => auth()->id() // Asumiendo que el usuario está autenticado
            ]);

            $medicamento->decrement('stock_actual', $request->cantidad); // Disminuye el stock
        });

        return redirect()->route('movimientos-inventario.index')
                         ->with('success', 'Salida de medicamento registrada exitosamente.');
    }
}