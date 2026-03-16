<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle de venta</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen text-slate-900">

{{-- HEADER --}}
<header class="bg-gradient-to-r from-blue-700 via-indigo-600 to-sky-500 shadow-lg">
    <div class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <img src="{{ asset('img/logo.png') }}"
                 class="h-12 w-auto"
                 alt="Logo FQ">
            <div>
                <h1 class="text-white font-semibold text-lg leading-tight">
                    Detalle de venta
                </h1>
                <p class="text-blue-100 text-xs">
                    Ticket #{{ $venta->numero_ticket ?? $venta->id }}
                </p>
            </div>
        </div>

        <a href="{{ route('ventas.historial') }}"
           class="inline-flex items-center gap-2 px-5 py-2.5 
                  bg-white/20 backdrop-blur-sm 
                  border border-white/30 
                  hover:bg-white/30 hover:border-white/40 
                  text-white text-sm font-semibold 
                  rounded-full shadow-sm transition">
            <span class="text-base">←</span>
            <span>Volver al historial</span>
        </a>
    </div>
</header>

<main class="max-w-5xl mx-auto px-4 py-6 space-y-4">

    {{-- RESUMEN DE LA VENTA --}}
    <section class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4">
        <h2 class="text-sm font-semibold text-slate-800 mb-3">Resumen</h2>

        <div class="grid sm:grid-cols-2 gap-3 text-sm">
            <div>
                <p><span class="font-medium text-slate-600">Ticket:</span>
                   <span class="ml-1">#{{ $venta->numero_ticket ?? $venta->id }}</span></p>
                <p><span class="font-medium text-slate-600">Fecha:</span>
                   <span class="ml-1">{{ $venta->created_at->format('d/m/Y') }}</span></p>
                <p><span class="font-medium text-slate-600">Hora:</span>
                   <span class="ml-1">{{ $venta->created_at->format('H:i') }}</span></p>
            </div>
            <div class="sm:text-right">
                <p><span class="font-medium text-slate-600">Total:</span>
                   <span class="ml-1">L {{ number_format($venta->total, 2) }}</span></p>
                <p><span class="font-medium text-slate-600">Efectivo:</span>
                   <span class="ml-1">L {{ number_format($venta->efectivo_recibido, 2) }}</span></p>
                <p><span class="font-medium text-slate-600">Cambio:</span>
                   <span class="ml-1">L {{ number_format($venta->cambio, 2) }}</span></p>
            </div>
        </div>
    </section>

    {{-- DETALLE DE LÍNEAS --}}
    <section class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4">
        <h2 class="text-sm font-semibold text-slate-800 mb-3">Productos de la venta</h2>

        @if($venta->detalles->count())
            <div class="overflow-x-auto">
                <table class="min-w-full text-xs">
                    <thead class="bg-slate-100 text-slate-500 uppercase text-[11px]">
                        <tr>
                            <th class="px-3 py-2 text-left">Cant.</th>
                            <th class="px-3 py-2 text-left">Descripción</th>
                            <th class="px-3 py-2 text-right">P. unitario</th>
                            <th class="px-3 py-2 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($venta->detalles as $detalle)
                            <tr>
                                <td class="px-3 py-2">
                                    {{ number_format($detalle->cantidad, 2) }}
                                </td>
                                <td class="px-3 py-2">
                                    {{ $detalle->descripcion }}
                                </td>
                                <td class="px-3 py-2 text-right">
                                    L {{ number_format($detalle->precio_unitario, 2) }}
                                </td>
                                <td class="px-3 py-2 text-right">
                                    L {{ number_format($detalle->subtotal, 2) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-xs text-slate-400">
                Esta venta no tiene productos registrados.
            </p>
        @endif
    </section>

    {{-- ZONA DE IMPRESIÓN DEL TICKET --}}
    <section class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div class="flex items-center gap-2 text-sm text-slate-700">
            <input type="checkbox" id="chk-copia"
                   class="rounded border-slate-300">
            <label for="chk-copia" class="select-none">
                Marcar como <span class="font-semibold">copia</span> al imprimir ticket
            </label>
        </div>

        <div class="flex gap-2 justify-end">
            <a id="btn-imprimir"
               href="{{ route('ventas.ticket', $venta->id) }}"
               target="_blank"
               class="inline-flex items-center px-4 py-2 text-xs font-semibold rounded-full bg-blue-600 text-white hover:bg-blue-700">
                Imprimir ticket
            </a>

            <a href="{{ route('ventas.historial') }}"
               class="inline-flex items-center px-4 py-2 text-xs font-semibold rounded-full border border-slate-300 text-slate-700 hover:bg-slate-100">
                Volver al historial
            </a>
        </div>
    </section>

</main>

<script>
    // Si marcas "copia", añadimos ?copia=1 al ticket
    const chkCopia   = document.getElementById('chk-copia');
    const btnImprimir = document.getElementById('btn-imprimir');
    const baseHref    = "{{ route('ventas.ticket', $venta->id) }}";

    chkCopia.addEventListener('change', () => {
        btnImprimir.href = chkCopia.checked
            ? baseHref + '?copia=1'
            : baseHref;
    });
</script>

</body>
</html>
