<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use App\Models\Venta;
use App\Models\DetalleVenta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VentaController extends Controller
{
    // Muestra la pantalla de la caja
public function crear()
{
    $favoritos = Producto::select('id', 'nombre', 'precio_a', 'activo', 'favorito')
        ->where('favorito', true)
        ->orderBy('nombre')
        ->get();

    $productos = Producto::select('id', 'nombre', 'precio_a', 'precio_b', 'precio_c', 'precio_d', 'activo', 'cantidad_vendida')
        ->orderBy('nombre')
        ->get();

    $ultimoId = Venta::max('id') ?? 0;
    $numeroTicket = $ultimoId + 1;

    // ✅ Cargar ventas en espera
    $ventasEnEspera = session('ventas_en_espera', []);

    return view('caja', compact('favoritos', 'productos', 'numeroTicket', 'ventasEnEspera'));
}







    // Guarda la venta que viene del frontend
    public function guardar(Request $request)
    {
        $request->validate([
            'lineas' => 'required|string',           // JSON con las líneas de la venta
            'efectivo_recibido' => 'nullable|numeric|min:0',
            'total' => 'required|numeric|min:0.01',
        ], [
            'lineas.required' => 'La venta no tiene productos.',
            'total.min' => 'El total debe ser mayor a cero.',
        ]);

        // Decodificar las líneas de venta (vienen como JSON desde un input oculto)
        $lineas = json_decode($request->input('lineas'), true);

        if (!is_array($lineas) || count($lineas) === 0) {
            return back()->withErrors('No se recibieron productos en la venta.');
        }

        $efectivo = $request->input('efectivo_recibido') ?? 0;
        $total = $request->input('total');
        $cambio = max($efectivo - $total, 0);

        DB::beginTransaction();

        try {
            // Crear la venta
            $venta = Venta::create([
                'nombre_cliente'    => $request->input('nombre_cliente'), // ← AGREGAR ESTA LÍNEA
                'total'             => $total,
                'efectivo_recibido' => $efectivo,
                'cambio'            => $cambio,
            ]);

            // Crear cada línea de detalle
            foreach ($lineas as $linea) {
                // Esperamos algo como: ['producto_id' => ?, 'descripcion' => ?, 'cantidad' => ?, 'precio' => ?]

                $cantidad = (float)($linea['cantidad'] ?? 0);
                $precio   = (float)($linea['precio_unitario'] ?? 0);
                $subtotal = $cantidad * $precio;

                $detalle = DetalleVenta::create([
                    'venta_id'       => $venta->id,
                    'producto_id'    => $linea['producto_id'] ?? null,
                    'descripcion'    => $linea['descripcion'] ?? 'Producto',
                    'cantidad'       => $cantidad,
                    'precio_unitario'=> $precio,
                    'subtotal'       => $subtotal,
                ]);

                // Actualizar contador de "cantidad_vendida" si tiene producto asociado
                if (!empty($linea['producto_id'])) {
                    Producto::where('id', $linea['producto_id'])
                        ->increment('cantidad_vendida', $cantidad);
                }
            }

            DB::commit();

            // Redirigir al ticket
            return redirect()->route('ventas.ticket', $venta->id);

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withErrors('Ocurrió un error al guardar la venta: ' . $e->getMessage());
        }
    }

    // Muestra el ticket de una venta
  public function ticket(Venta $venta, Request $request)
{
    $venta->load('detalles');

    // viene de ?copia=1 en la URL
    $esCopia = $request->boolean('copia');

    return view('ticket', compact('venta', 'esCopia'));
}



    public function historial()
{
    $ventas = Venta::orderByDesc('created_at')->paginate(20);

    return view('ventas.historial', compact('ventas'));
}


public function detalle(Venta $venta)
{
    // Cargar también sus líneas de detalle
    $venta->load('detalles');

    return view('ventas.detalle', compact('venta'));
}



/**
 * Guardar venta en espera (en sesión)
 */
public function guardarEnEspera(Request $request)
{
    $request->validate([
        'lineas' => 'required|string',
        'nombre_cliente' => 'nullable|string',
    ]);

    $lineas = json_decode($request->input('lineas'), true);

    if (!is_array($lineas) || count($lineas) === 0) {
        return back()->withErrors('No hay productos para poner en espera.');
    }

    // Obtener ventas en espera de la sesión
    $enEspera = session('ventas_en_espera', []);

    // Agregar nueva venta
    $enEspera[] = [
        'timestamp' => now()->format('H:i:s'),
        'nombre_cliente' => $request->input('nombre_cliente') ?: 'Sin nombre',
        'lineas' => $lineas,
        'total' => array_sum(array_map(fn($l) => $l['cantidad'] * $l['precio_unitario'], $lineas)),
    ];

    // Guardar en sesión
    session(['ventas_en_espera' => $enEspera]);

    return back()->with('ok', 'Venta puesta en espera correctamente.');
}

/**
 * Recuperar venta en espera
 */
public function recuperarEspera(Request $request, $index)
{
    $enEspera = session('ventas_en_espera', []);

    if (!isset($enEspera[$index])) {
        return back()->withErrors('Venta en espera no encontrada.');
    }

    $venta = $enEspera[$index];

    // Eliminar de la lista de espera
    unset($enEspera[$index]);
    $enEspera = array_values($enEspera); // Reindexar
    session(['ventas_en_espera' => $enEspera]);

    // Devolver los datos para que JS los cargue
    return back()->with('recuperar_venta', $venta);
}

/**
 * Eliminar venta en espera
 */
public function eliminarEspera($index)
{
    $enEspera = session('ventas_en_espera', []);

    if (isset($enEspera[$index])) {
        unset($enEspera[$index]);
        $enEspera = array_values($enEspera); // Reindexar
        session(['ventas_en_espera' => $enEspera]);
    }

    return back()->with('ok', 'Venta eliminada de espera.');
}

    // (Más adelante haremos historial)
}
