<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Historial de ventas</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen text-slate-900">

<header class="bg-gradient-to-r from-blue-700 via-indigo-600 to-sky-500 shadow-lg">
    <div class="max-w-6xl mx-auto px-4 py-3 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <div class="flex items-center gap-3">
                <img src="{{ asset('img/logo.png') }}"
                     class="h-12 w-auto"
                     alt="Logo FQ">
            </div>
            <div>
                <h1 class="text-white font-semibold text-lg leading-tight">
                    Historial de ventas
                </h1>
                <p class="text-blue-100 text-xs">
                    Punto de venta local • Fórmulas Químicas
                </p>
            </div>
        </div>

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

<main class="max-w-6xl mx-auto px-4 py-6">
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-5">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-semibold">Historial de ventas</h2>
            <p class="text-xs text-slate-400">
                Últimas ventas realizadas (clic en ticket para reimprimir).
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-slate-100 text-slate-500 text-xs uppercase">
                    <tr>
                        <th class="px-3 py-2 text-left">Ticket</th>
                         <th class="px-3 py-2 text-left">Cliente</th>
                        <th class="px-3 py-2 text-left">Fecha</th>
                        <th class="px-3 py-2 text-right">Total</th>
                        <th class="px-3 py-2 text-right">Efectivo</th>
                        <th class="px-3 py-2 text-right">Cambio</th>
                        <th class="px-3 py-2 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($ventas as $venta)
                        @php
                            // Fecha en zona horaria de Honduras
                            $fecha = $venta->created_at->timezone('America/Tegucigalpa');
                        @endphp

                        <tr>
                            {{-- NÚMERO DE TICKET --}}
                            <td class="px-3 py-2 font-semibold text-slate-800">
                                #{{ $venta->id }}
                            </td>
                              <td>
                                {{ $venta->nombre_cliente ?? '-' }}
                            </td> {{-- ← NUEVA COLUMNA --}}

                            {{-- FECHA + HORA --}}
                            <td class="px-3 py-2 text-slate-600">
                              {{ $fecha->format('d/m/Y h:i A') }}
                            </td>

                            <td class="px-3 py-2 text-right">
                                L {{ number_format($venta->total, 2) }}
                            </td>
                            <td class="px-3 py-2 text-right">
                                L {{ number_format($venta->efectivo_recibido, 2) }}
                            </td>
                            <td class="px-3 py-2 text-right">
                                L {{ number_format($venta->cambio, 2) }}
                            </td>
                            <td class="px-3 py-2 text-center">
    <form method="GET"
          action="{{ route('ventas.ticket', $venta->id) }}"
          target="_blank"
          class="inline-flex items-center gap-2">

        {{-- Checkbox para marcar como copia --}}
        <label class="inline-flex items-center gap-1 text-xs text-slate-500">
            <input type="checkbox"
                   name="copia"
                   value="1"
                   class="rounded border-slate-300">
            <span>Copia</span>
        </label>

        {{-- Botón de reimpresión --}}
        <button type="submit"
                class="inline-flex items-center px-3 py-1.5 text-xs rounded-full bg-blue-600 text-white hover:bg-blue-700">
            Reimprimir ticket
        </button>

         <a href="{{ route('ventas.detalle', $venta->id) }}"
       class="inline-flex items-center px-3 py-1.5 text-xs rounded-full border border-slate-300 text-slate-700 hover:bg-slate-100 mr-2">
        Ver detalle
    </a>
    </form>
</td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-3 py-6 text-center text-slate-400 text-sm">
                                Aún no hay ventas registradas.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $ventas->links() }}
        </div>
    </div>
</main>

</body>
</html>
