<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Cotizacion;
use App\Models\CotizacionItem;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CotizacionController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:cotizaciones.ver')->only(['index', 'show']);
        $this->middleware('permission:cotizaciones.crear')->only(['create', 'store']);
        $this->middleware('permission:cotizaciones.editar')->only(['edit', 'update']);
        $this->middleware('permission:cotizaciones.eliminar')->only(['destroy']);
        $this->middleware('permission:cotizaciones.aprobar')->only(['aprobar']);
    }

    public function index()
    {
        $cotizaciones = Cotizacion::with('cliente')
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('cotizaciones.index', compact('cotizaciones'));
    }

    public function create()
    {
        $clientes = Cliente::orderBy('nombre')->get();
        $productos = Producto::where('estado', true)->orderBy('nombre')->get();

        return view('cotizaciones.create', compact('clientes', 'productos'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'cliente_id' => ['required', 'exists:clientes,id'],
            'fecha' => ['required', 'date'],
            'notas' => ['nullable', 'string'],

            'producto_id' => ['required', 'array', 'min:1'],
            'producto_id.*' => ['required', 'exists:productos,id'],

            'descripcion' => ['nullable', 'array'],
            'descripcion.*' => ['nullable', 'string', 'max:255'],

            'cantidad' => ['required', 'array', 'min:1'],
            'cantidad.*' => ['required', 'numeric', 'min:0.01'],

            'precio' => ['required', 'array', 'min:1'],
            'precio.*' => ['required', 'numeric', 'min:0'],
        ]);

        return DB::transaction(function () use ($data) {
            $cotizacion = Cotizacion::create([
                'numero' => $this->generarNumero(),
                'cliente_id' => $data['cliente_id'],
                'fecha' => $data['fecha'],
                'estado' => 'borrador',
                'subtotal' => 0,
                'total' => 0,
                'notas' => $data['notas'] ?? null,
                'created_by' => Auth::id(),
            ]);

            $rows = count($data['producto_id']);

            for ($i = 0; $i < $rows; $i++) {
                $cantidad = (float) $data['cantidad'][$i];
                $precio = (float) $data['precio'][$i];

                CotizacionItem::create([
                    'cotizacion_id' => $cotizacion->id,
                    'producto_id' => $data['producto_id'][$i],
                    'descripcion' => $data['descripcion'][$i] ?? null,
                    'cantidad' => $cantidad,
                    'precio' => $precio,
                    'total_linea' => $cantidad * $precio,
                ]);
            }

            $this->recalcularTotales($cotizacion);

            return redirect()->route('cotizaciones.show', $cotizacion);
        });
    }

    public function show(Cotizacion $cotizacion)
    {
        $cotizacion->load(['cliente', 'items.producto', 'creador']);

        

        return view('cotizaciones.show', compact('cotizacion'));
    }

    public function edit(Cotizacion $cotizacion)
    {
        if ($cotizacion->estado !== 'borrador') {
            abort(403);
        }

        $cotizacion->load(['items.producto']);

        $clientes = Cliente::orderBy('nombre')->get();
        $productos = Producto::where('estado', true)->orderBy('nombre')->get();

        return view('cotizaciones.edit', compact('cotizacion', 'clientes', 'productos'));
    }

    public function update(Request $request, Cotizacion $cotizacion)
    {
        if ($cotizacion->estado !== 'borrador') {
            abort(403);
        }

        $data = $request->validate([
            'cliente_id' => ['required', 'exists:clientes,id'],
            'fecha' => ['required', 'date'],
            'notas' => ['nullable', 'string'],

            'producto_id' => ['required', 'array', 'min:1'],
            'producto_id.*' => ['required', 'exists:productos,id'],

            'descripcion' => ['nullable', 'array'],
            'descripcion.*' => ['nullable', 'string', 'max:255'],

            'cantidad' => ['required', 'array', 'min:1'],
            'cantidad.*' => ['required', 'numeric', 'min:0.01'],

            'precio' => ['required', 'array', 'min:1'],
            'precio.*' => ['required', 'numeric', 'min:0'],
        ]);

        return DB::transaction(function () use ($data, $cotizacion) {
            $cotizacion->update([
                'cliente_id' => $data['cliente_id'],
                'fecha' => $data['fecha'],
                'notas' => $data['notas'] ?? null,
            ]);

            $cotizacion->items()->delete();

            $rows = count($data['producto_id']);

            for ($i = 0; $i < $rows; $i++) {
                $cantidad = (float) $data['cantidad'][$i];
                $precio = (float) $data['precio'][$i];

                CotizacionItem::create([
                    'cotizacion_id' => $cotizacion->id,
                    'producto_id' => $data['producto_id'][$i],
                    'descripcion' => $data['descripcion'][$i] ?? null,
                    'cantidad' => $cantidad,
                    'precio' => $precio,
                    'total_linea' => $cantidad * $precio,
                ]);
            }

            $this->recalcularTotales($cotizacion);

            return redirect()->route('cotizaciones.show', $cotizacion);
        });
    }

    public function destroy(Cotizacion $cotizacion)
    {
        if ($cotizacion->estado !== 'borrador') {
            abort(403);
        }

        $cotizacion->delete();

        return redirect()->route('cotizaciones.index');
    }

    public function aprobar(Cotizacion $cotizacion)
    {
        if ($cotizacion->estado !== 'borrador') {
            abort(403);
        }

        $cotizacion->update([
            'estado' => 'aprobada',
        ]);

        return redirect()->route('cotizaciones.show', $cotizacion);
    }

    private function recalcularTotales(Cotizacion $cotizacion): void
    {
        $cotizacion->load('items');

        $subtotal = $cotizacion->items->sum('total_linea');

        $cotizacion->update([
            'subtotal' => $subtotal,
            'total' => $subtotal,
        ]);
    }

    private function generarNumero(): string
    {
        $ultimoId = (int) (Cotizacion::max('id') ?? 0);
        $siguiente = $ultimoId + 1;

        return 'COT-' . str_pad((string) $siguiente, 6, '0', STR_PAD_LEFT);
    }
}
