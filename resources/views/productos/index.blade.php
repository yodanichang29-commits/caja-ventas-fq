<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos - Caja de ventas</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-100 min-h-screen text-slate-900">

{{-- HEADER --}}
<header class="bg-gradient-to-r from-blue-700 via-indigo-600 to-sky-500 shadow-lg">
    <div class="max-w-5xl mx-auto flex items-center justify-between px-4 py-3 gap-4">

        {{-- Logo + Título --}}
        <div class="flex items-center gap-3">
            <img src="{{ asset('img/logo.png') }}"
                 class="h-12 w-auto"
                 alt="Logo FQ">

            <div>
                <h1 class="text-white font-semibold text-lg leading-tight">
                    Productos
                </h1>
                <p class="text-blue-100 text-xs">
                    Gestiona nombres, precios y favoritos.
                </p>
            </div>
        </div>

        {{-- Botón volver --}}
        <a href="{{ route('caja') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 
                  bg-white/20 backdrop-blur-sm 
                  border border-white/30 
                  hover:bg-white/30 hover:border-white/40 
                  text-white text-sm font-semibold 
                  rounded-full shadow-sm transition">
            <span class="text-base">←</span>
            <span>Volver a caja</span>
        </a>

    </div>
</header>



{{-- CONTENIDO --}}
<main class="max-w-5xl mx-auto px-4 py-6 space-y-6">

    {{-- Mensaje OK --}}
    @if(session('ok'))
        <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm rounded-xl px-4 py-2">
            {{ session('ok') }}
        </div>
    @endif



    {{-- FORM NUEVO PRODUCTO --}}
    <section class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4">
        <h2 class="text-sm font-semibold text-slate-800 mb-3">Agregar producto</h2>

        <form method="POST" action="{{ route('productos.store') }}" class="grid md:grid-cols-5 gap-3 items-end text-xs">
            @csrf

            {{-- Nombre --}}
            <div class="md:col-span-2">
                <label class="block mb-1 text-[11px] font-medium text-slate-600">Nombre *</label>
                <input type="text" name="nombre" required
                       class="w-full border rounded-xl px-3 py-1.5 text-xs">
            </div>

            {{-- Precios A,B,C,D --}}
            @foreach(['a','b','c','d'] as $letra)
                <div>
                    <label class="block mb-1 text-[11px] font-medium text-slate-600">Precio {{ strtoupper($letra) }}</label>
                    <input type="number" step="0.01" min="0" name="precio_{{ $letra }}"
                           class="w-full border rounded-xl px-3 py-1.5 text-xs">
                </div>
            @endforeach

            {{-- Favorito --}}
            <div class="flex items-center gap-2 md:col-span-1 mt-4">
                <label class="text-[11px] font-medium text-slate-600">
                    <input type="checkbox" name="favorito" value="1" class="mr-1">
                    Favorito
                </label>
            </div>

            {{-- Botón --}}
            <div class="md:col-span-5 flex justify-end">
                <button type="submit"
                        class="px-4 py-2 rounded-xl bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700">
                    Guardar
                </button>
            </div>
        </form>
    </section>





    {{-- LISTADO DE PRODUCTOS --}}
    <section class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4">

        {{-- Título + Buscador --}}
        <div class="flex items-center justify-between mb-3">
            <h2 class="text-sm font-semibold text-slate-800">
                Listado de productos
            </h2>

            {{-- Buscador --}}
            <div class="relative w-64">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs">🔍</span>
                <input id="buscador-productos"
                       type="text"
                       class="w-full pl-8 pr-3 py-2 rounded-xl border border-slate-200 text-xs
                              focus:outline-none focus:ring-2 focus:ring-blue-500/60 focus:border-blue-500"
                       placeholder="Buscar producto por nombre">
            </div>
        </div>


        <div class="overflow-x-auto">
            <table class="min-w-full text-xs">
                <thead class="bg-slate-100 text-slate-500 uppercase text-[11px]">
                    <tr>
                        <th class="px-3 py-2 text-left">Nombre</th>
                        <th class="px-3 py-2 text-right">A</th>
                        <th class="px-3 py-2 text-right">B</th>
                        <th class="px-3 py-2 text-right">C</th>
                        <th class="px-3 py-2 text-right">D</th>
                        <th class="px-3 py-2 text-center">Fav</th>
                        <th class="px-3 py-2 text-center">Activo</th>
                        <th class="px-3 py-2 text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">

                @foreach($productos as $prod)
                    <tr class="producto-row" data-nombre="{{ strtolower($prod->nombre) }}">
                        {{-- Form de actualización --}}
                        <form method="POST" action="{{ route('productos.update', $prod) }}">
                            @csrf

                            {{-- Nombre --}}
                            <td class="px-3 py-2">
                                <input type="text" name="nombre" value="{{ $prod->nombre }}"
                                       class="w-full border rounded-lg px-2 py-1 text-xs">
                            </td>

                            {{-- Precios --}}
                            @foreach(['a','b','c','d'] as $letra)
                                @php $campo = 'precio_'.$letra; @endphp
                                <td class="px-3 py-2 text-right">
                                    <input type="number" step="0.01" min="0"
                                           name="precio_{{ $letra }}"
                                           value="{{ $prod->$campo }}"
                                           class="w-20 border rounded-lg px-2 py-1 text-xs text-right">
                                </td>
                            @endforeach

                            {{-- Favorito --}}
                            <td class="px-3 py-2 text-center">
                                <input type="hidden" name="favorito" value="0">
                                <input type="checkbox" name="favorito" value="1" @checked($prod->favorito)>
                            </td>

                            {{-- Activo --}}
                            <td class="px-3 py-2 text-center">
                                <input type="hidden" name="activo" value="0">
                                <input type="checkbox" name="activo" value="1" @checked($prod->activo ?? true)>
                            </td>

                            {{-- Botones --}}
                            <td class="px-3 py-2 text-center space-x-1">
                                <button type="submit"
                                        class="px-3 py-1 rounded-lg bg-slate-900 text-white text-[11px] hover:bg-slate-800">
                                    Guardar
                                </button>
                        </form>

                                {{-- Form de eliminación --}}
                                <form method="POST" action="{{ route('productos.destroy', $prod) }}"
                                      class="inline"
                                      onsubmit="return confirm('¿Eliminar este producto?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1 rounded-lg bg-red-500 text-white text-[11px] hover:bg-red-600">
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                    </tr>
                @endforeach

                </tbody>
            </table>
        </div>

    </section>

</main>



{{-- SCRIPT BUSCADOR --}}
<script>
    const buscador = document.getElementById('buscador-productos');

    if (buscador) {
        buscador.addEventListener('input', function () {
            const term = this.value.toLowerCase().trim();
            const filas = document.querySelectorAll('.producto-row');

            filas.forEach(row => {
                const nombre = (row.dataset.nombre || '').toLowerCase();
                row.style.display = nombre.includes(term) ? '' : 'none';
            });
        });
    }
</script>


</body>
</html>
