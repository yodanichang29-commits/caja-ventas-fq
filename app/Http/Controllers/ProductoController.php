<?php

namespace App\Http\Controllers;

use App\Models\Producto;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    // 🔹 Listar productos
    public function index()
    {
        // Puedes filtrar solo activos si quieres:
        // $productos = Producto::where('activo', true)->orderBy('nombre')->get();
        $productos = Producto::orderBy('nombre')->get();

        return view('productos.index', compact('productos'));
    }

    // 🔹 Crear producto
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre'    => 'required|string|max:255',
            'precio_a'  => 'nullable|numeric|min:0',
            'precio_b'  => 'nullable|numeric|min:0',
            'precio_c'  => 'nullable|numeric|min:0',
            'precio_d'  => 'nullable|numeric|min:0',
        ]);

        // Checkboxes -> booleanos
        $data['favorito'] = $request->boolean('favorito');
        $data['activo']   = true; // nuevos productos activos por defecto

        Producto::create($data);

        return redirect()->route('productos.index')
            ->with('ok', 'Producto creado correctamente.');
    }

    // 🔹 Actualizar producto
    public function update(Request $request, Producto $producto)
    {
        $data = $request->validate([
            'nombre'    => 'required|string|max:255',
            'precio_a'  => 'nullable|numeric|min:0',
            'precio_b'  => 'nullable|numeric|min:0',
            'precio_c'  => 'nullable|numeric|min:0',
            'precio_d'  => 'nullable|numeric|min:0',
        ]);

        $data['favorito'] = $request->boolean('favorito');
        $data['activo']   = $request->boolean('activo');

        $producto->update($data);

        return redirect()->route('productos.index')
            ->with('ok', 'Producto actualizado.');
    }

    // 🔹 Eliminar producto
    public function destroy(Producto $producto)
    {
        $producto->delete();

        return redirect()
            ->route('productos.index')
            ->with('status', 'Producto eliminado correctamente.');
    }




public function toggleEstado(Producto $producto)
{
    // Cambiar de activo → inactivo, o al revés
    $producto->activo = ! $producto->activo;
    $producto->save();

    $mensaje = $producto->activo
        ? 'Producto habilitado nuevamente en caja.'
        : 'Producto bloqueado para la caja (ya no se puede vender).';

    // Volver a donde estaba (la caja)
    return back()->with('ok', $mensaje);
}


}
