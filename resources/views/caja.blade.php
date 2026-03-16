<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Caja de ventas</title>
    <link rel="icon" type="image/png" href="{{ asset('img/logo.png') }}">

    {{-- Tailwind vía CDN para no complicar con npm por ahora --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen text-slate-900">

   {{-- BARRA SUPERIOR --}}
<header class="bg-gradient-to-r from-blue-700 via-indigo-600 to-sky-500 shadow-lg">
    <div class="max-w-6xl mx-auto px-4 py-3 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">

        {{-- IZQUIERDA --}}
        <div class="flex items-center gap-3">
            <div class="flex items-center gap-3">
                <img src="{{ asset('img/logo.png') }}"
                     class="h-12 w-auto"
                     alt="Logo FQ">
            </div>

            <div>
                <h1 class="text-white font-semibold text-lg leading-tight">
                    Caja de ventas
                </h1>
                <p class="text-blue-100 text-xs">
                    Punto de venta local • Fórmulas Químicas
                </p>
            </div>
        </div>

        {{-- DERECHA --}}
        <div class="flex items-center gap-3 flex-wrap">

            {{-- ⏸️ BOTÓN "PONER EN ESPERA" (NUEVO) --}}
            <button type="button" 
                    onclick="ponerEnEspera()"
                    class="inline-flex items-center gap-2 px-5 py-2.5 
                           bg-amber-500 hover:bg-amber-600
                           border border-amber-400
                           text-white text-sm font-semibold 
                           rounded-full shadow-sm transition">
                <span class="text-base">⏸️</span>
                <span>En espera</span>
                @if(count($ventasEnEspera) > 0)
                    <span class="bg-white text-amber-600 px-1.5 py-0.5 rounded-full text-xs font-bold">
                        {{ count($ventasEnEspera) }}
                    </span>
                @endif
            </button>

            {{-- Productos --}}
            <a href="{{ route('productos.index') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 
                      bg-white/20 backdrop-blur-sm 
                      border border-white/30 
                      hover:bg-white/30 hover:border-white/40 
                      text-white text-sm font-semibold 
                      rounded-full shadow-sm transition">
                <span class="text-base">🧴</span>
                <span>Productos</span>
            </a>

            {{-- Historial --}}
            <a href="{{ route('ventas.historial') }}"
               class="px-6 py-2.5 rounded-full font-semibold text-white 
                      bg-white/10 border border-white/40 backdrop-blur 
                      hover:bg-white/20 transition flex items-center gap-2 text-sm">
                Historial
            </a>

            {{-- Ticket --}}
            <a href="#"
               class="inline-flex items-center gap-2 px-6 py-2.5 
                      bg-white/20 backdrop-blur-sm 
                      border border-white/30 
                      hover:bg-white/30 hover:border-white/40 
                      text-white text-sm font-semibold 
                      rounded-full shadow-sm transition">
                <span class="text-sm opacity-90">TICKET</span>
                <span class="text-base font-bold">#{{ $numeroTicket }}</span>
            </a>
        </div>
    </div>
</header>

    {{-- CONTENIDO --}}
    <main class="max-w-6xl mx-auto px-4 py-6 grid gap-6 md:grid-cols-[1.6fr,1.1fr]">

        {{-- IZQUIERDA: VENTA EN CURSO --}}
        <section class="bg-white rounded-2xl shadow-sm border border-slate-100 flex flex-col p-5">
            <h2 class="text-xl font-semibold mb-1">Venta en curso</h2>
            <p class="text-xs text-slate-500 mb-4">
                Agrega productos con un clic. El total y el cambio se calcularán automáticamente.
            </p>

            <form id="form-venta" method="POST" action="{{ route('ventas.guardar') }}" class="flex flex-col h-full">
                @csrf

                {{-- TABLA DE LÍNEAS --}}
                <div class="border border-slate-100 rounded-2xl overflow-hidden mb-4 bg-slate-50/60 flex-1">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-100 text-slate-500 text-xs uppercase">
                            <tr>
                                <th class="px-3 py-2 text-left w-16">Cant.</th>
                                <th class="px-3 py-2 text-left">Producto</th>
                                <th class="px-3 py-2 text-right w-24">P. unitario</th>
                                <th class="px-3 py-2 text-right w-24">Subtotal</th>
                                <th class="px-2 py-2 text-center w-10"> </th>
                            </tr>
                        </thead>
                        <tbody id="lineas-venta" class="divide-y divide-slate-100">
                            {{-- JS inyecta aquí las filas --}}
                        </tbody>
                    </table>

                    <div id="mensaje-sin-lineas" class="p-4 text-center text-xs text-slate-400">
                        No hay productos en la venta. Selecciona uno a la derecha para comenzar.
                    </div>
                </div>

                {{-- INPUT OCULTO CON LAS LÍNEAS EN JSON --}}
                <input type="hidden" name="lineas" id="input-lineas">
                <input type="hidden" name="total" id="input-total">

               {{-- TOTALES Y PAGO --}}
<div class="space-y-3 mb-4">
    
    {{-- ✨ NOMBRE DEL CLIENTE (NUEVO) --}}
    <div class="flex flex-col gap-1">
        <label for="nombre-cliente" class="text-xs font-medium text-slate-600">
            Nombre del cliente (opcional)
        </label>
        <input id="nombre-cliente" name="nombre_cliente"
               type="text"
               class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/60 focus:border-blue-500"
               placeholder="Ej: Juan Pérez">
    </div>

    <div class="grid md:grid-cols-2 gap-4">
        {{-- Total grande --}}
        <div class="bg-slate-900 rounded-2xl text-white p-4 flex flex-col justify-between">
            <span class="text-xs uppercase tracking-wide text-slate-300">Total a pagar</span>
            <div class="flex items-end justify-between mt-2">
                <span id="total-mostrado" class="text-3xl font-bold leading-none">
                    L 0.00
                </span>
                <span class="text-[11px] text-slate-400">
                    Se actualiza al agregar productos
                </span>
            </div>
        </div>

        {{-- Efectivo y cambio --}}
        <div class="space-y-3">
            <div class="flex flex-col gap-1">
                <label for="efectivo-recibido" class="text-xs font-medium text-slate-600">
                    Efectivo recibido
                </label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm">L</span>
                    <input id="efectivo-recibido" name="efectivo_recibido"
                           type="number" step="0.01" min="0"
                           class="w-full pl-7 pr-3 py-2 rounded-xl border border-slate-200 text-right text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/60 focus:border-blue-500"
                           placeholder="0.00">
                </div>
            </div>

            <div class="flex flex-col gap-1">
                <span class="text-xs font-medium text-slate-600">
                    Cambio a devolver
                </span>
                <div id="cambio"
                     class="w-full px-3 py-2 rounded-xl bg-emerald-50 border border-emerald-100 text-right text-sm font-semibold text-emerald-700">
                    L 0.00
                </div>
            </div>
        </div>
    </div>
</div>

                {{-- ERRORES --}}
                @if($errors->any())
                    <div class="mb-3 bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl p-3">
                        {{ $errors->first() }}
                    </div>
                @endif

                {{-- BOTÓN --}}
                <button type="submit" id="btn-finalizar"
                        class="mt-auto w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-semibold py-3 rounded-2xl text-base shadow-md shadow-blue-500/25 disabled:opacity-50 disabled:cursor-not-allowed transition">
                    Cobrar e imprimir ticket
                </button>
            </form>
        </section>

        {{-- DERECHA: PRODUCTOS --}}
        <section class="space-y-4">

            {{-- FAVORITOS --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-sm font-semibold text-slate-800 flex items-center gap-1">
                        ⭐ Productos favoritos
                    </h3>
                    <span class="text-[11px] text-slate-400">Acceso rápido</span>
                </div>

                <div class="flex flex-wrap gap-2 text-xs">
                    @forelse($favoritos as $prod)
                        @php
                            $favInactivo = !$prod->activo;
                        @endphp

                        <button
                            type="button"
                            @if($favInactivo) disabled @endif
                            onclick="agregarProducto({{ $prod->id }}, @js($prod->nombre), {{ $prod->precio_a ?? 0 }})"
                            class="px-3 py-1.5 rounded-full border
                                   @if($favInactivo)
                                       bg-slate-100 text-slate-400 border-slate-200 cursor-not-allowed opacity-60
                                   @else
                                       bg-blue-50 text-blue-700 border-blue-100 hover:bg-blue-100
                                   @endif">
                            {{ $prod->nombre }}
                        </button>
                    @empty
                        <p class="text-[11px] text-slate-400">
                            Aún no has marcado productos como favoritos.
                        </p>
                    @endforelse
                </div>
            </div>


            {{-- ⏸️ VENTAS EN ESPERA (NUEVO) --}}
@if(count($ventasEnEspera) > 0)
<div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4">
    <div class="flex items-center justify-between mb-2">
        <h3 class="text-sm font-semibold text-slate-800 flex items-center gap-1">
            ⏸️ Ventas en espera
        </h3>
        <span class="text-[11px] bg-amber-100 text-amber-700 px-2 py-0.5 rounded-full font-semibold">
            {{ count($ventasEnEspera) }}
        </span>
    </div>

    <div class="space-y-2 text-xs">
        @foreach($ventasEnEspera as $index => $venta)
            <div class="border border-amber-100 rounded-xl p-3 bg-amber-50/40">
                <div class="flex items-start justify-between mb-1">
                    <div class="flex-1">
                        <p class="font-semibold text-slate-800">{{ $venta['nombre_cliente'] }}</p>
                        <p class="text-[10px] text-slate-500">{{ $venta['timestamp'] }} • {{ count($venta['lineas']) }} items</p>
                    </div>
                    <span class="text-sm font-bold text-amber-700">
                        L {{ number_format($venta['total'], 2) }}
                    </span>
                </div>
                
                <div class="flex gap-1 mt-2">
                    <form method="POST" action="{{ route('caja.espera.recuperar', $index) }}" class="flex-1">
                        @csrf
                        <button type="submit" 
                                class="w-full px-3 py-1.5 bg-emerald-500 hover:bg-emerald-600 text-white rounded-lg text-[11px] font-semibold transition">
                            ▶️ Recuperar
                        </button>
                    </form>
                    
                    <form method="POST" action="{{ route('caja.espera.eliminar', $index) }}" 
                          onsubmit="return confirm('¿Eliminar esta venta en espera?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="px-3 py-1.5 bg-red-500 hover:bg-red-600 text-white rounded-lg text-[11px] font-semibold transition">
                            🗑️
                        </button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endif

                  {{-- LISTADO PRINCIPAL DE PRODUCTOS --}}
            <div class="bg-white rounded-2xl shadow-sm border border-slate-100 p-4 h-[430px] flex flex-col">

                {{-- Título --}}
                <div class="flex items-center justify-between mb-1">
                    <span class="text-[11px] text-slate-400">
                        Haz clic en un precio para agregarlo a la venta.
                    </span>
                </div>

                {{-- 🔍 Buscador en tiempo real --}}
                <div class="mb-3">
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs">🔍</span>
                        <input id="buscador-productos"
                               type="text"
                               class="w-full pl-8 pr-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500/60 focus:border-blue-500"
                               placeholder="Buscar producto por nombre">
                    </div>
                </div>

                {{-- Lista de productos --}}
                <div class="flex-1 overflow-auto space-y-2 pr-1 text-xs" id="lista-productos">
                    @foreach($productos as $prod)   {{-- 👈 ahora usamos TODOS los productos --}}
                        @php
                            $esInactivo = !$prod->activo;
                        @endphp

                        <div class="producto-item border border-slate-100 rounded-2xl p-3 bg-slate-50/40"
                             data-nombre="{{ strtolower($prod->nombre) }}">

                            <div class="flex justify-between items-start gap-2 mb-1">
                                <div>
                                    <p class="text-sm font-semibold text-slate-800">{{ $prod->nombre }}</p>
                                    <p class="text-[11px] text-slate-400">
                                        Vendidos: {{ $prod->cantidad_vendida }}
                                    </p>
                                </div>

                                {{-- 🔴 Botón "No hay / Habilitar" --}}
                                <form method="POST" action="{{ route('productos.toggle-estado', $prod) }}">
                                    @csrf
                                    <button type="submit"
                                            class="px-2 py-0.5 rounded-full text-[10px] border
                                                   @if($esInactivo)
                                                       border-emerald-200 text-emerald-600 hover:bg-emerald-50
                                                   @else
                                                       border-red-200 text-red-500 hover:bg-red-50
                                                   @endif">
                                        {{ $esInactivo ? 'Habilitar' : 'No hay' }}
                                    </button>
                                </form>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 mt-1">
                                @if($prod->precio_a)
                                    <button type="button"
                                            @if($esInactivo) disabled @endif
                                            onclick="agregarProducto({{ $prod->id }}, @js($prod->nombre), {{ $prod->precio_a }})"
                                            class="px-2 py-1 rounded-xl border text-xs
                                                   @if($esInactivo)
                                                       border-slate-200 bg-slate-100 text-slate-400 cursor-not-allowed opacity-60
                                                   @else
                                                       border-slate-200 hover:border-blue-500 hover:bg-blue-50
                                                   @endif">
                                        A: L {{ number_format($prod->precio_a, 2) }}
                                    </button>
                                @endif

                                @if($prod->precio_b)
                                    <button type="button"
                                            @if($esInactivo) disabled @endif
                                            onclick="agregarProducto({{ $prod->id }}, @js($prod->nombre), {{ $prod->precio_b }})"
                                            class="px-2 py-1 rounded-xl border text-xs
                                                   @if($esInactivo)
                                                       border-slate-200 bg-slate-100 text-slate-400 cursor-not-allowed opacity-60
                                                   @else
                                                       border-slate-200 hover:border-blue-500 hover:bg-blue-50
                                                   @endif">
                                        B: L {{ number_format($prod->precio_b, 2) }}
                                    </button>
                                @endif

                                @if($prod->precio_c)
                                    <button type="button"
                                            @if($esInactivo) disabled @endif
                                            onclick="agregarProducto({{ $prod->id }}, @js($prod->nombre), {{ $prod->precio_c }})"
                                            class="px-2 py-1 rounded-xl border text-xs
                                                   @if($esInactivo)
                                                       border-slate-200 bg-slate-100 text-slate-400 cursor-not-allowed opacity-60
                                                   @else
                                                       border-slate-200 hover:border-blue-500 hover:bg-blue-50
                                                   @endif">
                                        C: L {{ number_format($prod->precio_c, 2) }}
                                    </button>
                                @endif

                                @if($prod->precio_d)
                                    <button type="button"
                                            @if($esInactivo) disabled @endif
                                            onclick="agregarProducto({{ $prod->id }}, @js($prod->nombre), {{ $prod->precio_d }})"
                                            class="px-2 py-1 rounded-xl border text-xs
                                                   @if($esInactivo)
                                                       border-slate-200 bg-slate-100 text-slate-400 cursor-not-allowed opacity-60
                                                   @else
                                                       border-slate-200 hover:border-blue-500 hover:bg-blue-50
                                                   @endif">
                                        D: L {{ number_format($prod->precio_d, 2) }}
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>


        </section>
    </main>

    {{-- LÓGICA DE LA CAJA (JS) --}}
<script>
// ============================================================
// VARIABLES GLOBALES
// ============================================================
let lineas = [];
let totalActual = 0;
let enviando = false;

// Elementos del DOM (cacheados para no buscarlos cada vez)
const tbody = document.getElementById('lineas-venta');
const mensajeSinLineas = document.getElementById('mensaje-sin-lineas');
const totalMostrado = document.getElementById('total-mostrado');
const inputTotal = document.getElementById('input-total');
const inputLineas = document.getElementById('input-lineas');
const inputEfectivo = document.getElementById('efectivo-recibido');
const cambio = document.getElementById('cambio');
const form = document.getElementById('form-venta');
const buscador = document.getElementById('buscador-productos');

// ============================================================
// FUNCIONES DE FORMATEO
// ============================================================
function formato(valor) {
    return 'L ' + Number(valor || 0).toFixed(2);
}

// ============================================================
// FUNCIONES DE ACTUALIZACIÓN (NO REDIBUJAN LA TABLA)
// ============================================================

/**
 * Actualiza solo el total (sin redibujar tabla)
 * Se ejecuta cuando cambia cantidad o precio
 */
function actualizarTotal() {
    // Calcular total usando reduce (más eficiente que forEach)
    totalActual = lineas.reduce((sum, l) => {
        return sum + (l.cantidad * l.precio_unitario);
    }, 0);
    
    // Actualizar display del total
    totalMostrado.textContent = formato(totalActual);
    inputTotal.value = totalActual.toFixed(2);
    
    // Mostrar/ocultar mensaje de "sin productos"
    mensajeSinLineas.style.display = lineas.length === 0 ? 'block' : 'none';
    
    // Actualizar cambio
    actualizarCambio();
}

/**
 * Actualiza solo el cambio (sin redibujar tabla)
 * Se ejecuta cuando cambia el efectivo o el total
 */
function actualizarCambio() {
    const efectivo = parseFloat(inputEfectivo.value || 0);
    const baseClases = 'w-full px-3 py-2 rounded-xl text-right text-sm font-semibold border ';

    if (efectivo >= totalActual) {
        const cambioValor = efectivo - totalActual;
        cambio.textContent = formato(cambioValor);
        cambio.className = baseClases + 'bg-emerald-50 border-emerald-100 text-emerald-700';
    } else {
        const falta = totalActual - efectivo;
        cambio.textContent = 'Falta ' + formato(falta);
        cambio.className = baseClases + 'bg-red-50 border-red-200 text-red-700';
    }
}

// ============================================================
// FUNCIÓN DE RENDERIZADO (USA DOCUMENTFRAGMENT PARA VELOCIDAD)
// ============================================================

/**
 * Redibuja toda la tabla de productos
 * Usa DocumentFragment para minimizar reflows (más rápido)
 */
function renderizarTabla() {
    // Crear fragmento en memoria (no en DOM)
    const fragment = document.createDocumentFragment();

    // Crear todas las filas en memoria
    lineas.forEach((l, index) => {
        const tr = document.createElement('tr');
        
        tr.innerHTML = `
            <td class="px-3 py-2">
                <input type="number" min="1" step="1" value="${l.cantidad}"
                    class="w-14 border rounded-lg px-1 py-1 text-right text-sm"
                    onchange="cambiarCantidad(${index}, this.value)">
            </td>
            <td class="px-3 py-2">
                <input type="text"
                       value="${l.descripcion}"
                       class="w-full border rounded-lg px-2 py-1 text-sm
                              focus:outline-none focus:ring-2 focus:ring-blue-500/60 focus:border-blue-500"
                       onchange="cambiarDescripcion(${index}, this.value)">
            </td>
            <td class="px-3 py-2 text-right text-sm">
                <div class="relative inline-flex items-center">
                    <span class="absolute left-0 -translate-x-4 text-slate-400 text-xs">L</span>
                    <input type="number" min="0" step="0.01"
                           inputmode="decimal"
                           value="${l.precio_unitario}"
                           class="w-24 border rounded-lg px-2 py-1 text-right text-sm focus:outline-none focus:ring-2 focus:ring-blue-500/60 focus:border-blue-500"
                           onchange="cambiarPrecio(${index}, this.value)">
                </div>
            </td>
            <td class="px-3 py-2 text-right font-semibold text-sm">
                ${formato(l.cantidad * l.precio_unitario)}
            </td>
            <td class="px-2 py-2 text-center">
                <button type="button"
                    class="text-xs text-slate-400 hover:text-red-500"
                    onclick="eliminarLinea(${index})">
                    ✕
                </button>
            </td>
        `;
        
        // Agregar al fragmento (en memoria, no en DOM)
        fragment.appendChild(tr);
    });

    // Limpiar tabla
    tbody.innerHTML = '';
    
    // Agregar TODO el fragmento de una sola vez (1 solo reflow)
    tbody.appendChild(fragment);
}

// ============================================================
// FUNCIONES DE MANIPULACIÓN DE LÍNEAS
// ============================================================

// ============================================================
// 🔊 FUNCIÓN DE SONIDO (Web Audio API - no necesita archivos)
// ============================================================
function hacerBeep() {
    try {
        // Crear contexto de audio
        const audioContext = new (window.AudioContext || window.webkitAudioContext)();
        
        // Crear oscilador (genera el tono)
        const oscillator = audioContext.createOscillator();
        const gainNode = audioContext.createGain();
        
        // Conectar
        oscillator.connect(gainNode);
        gainNode.connect(audioContext.destination);
        
        // Configurar sonido
        oscillator.frequency.value = 1200; // Frecuencia (Hz) - tono agudo tipo supermercado
        oscillator.type = 'sine'; // Tipo de onda (suave)
        
        // Volumen (0.0 a 1.0)
        gainNode.gain.value = 0.15; // 15% - sutil, no molesto
        
        // Duración del beep
        const now = audioContext.currentTime;
        gainNode.gain.setValueAtTime(0.15, now);
        gainNode.gain.exponentialRampToValueAtTime(0.01, now + 0.1); // Fade out rápido
        
        // Reproducir
        oscillator.start(now);
        oscillator.stop(now + 0.1); // Beep de 100ms
        
    } catch (e) {
        // Si falla el audio, no importa (no rompe nada)
        console.log('Audio no disponible');
    }
}

// ============================================================
// FUNCIONES DE MANIPULACIÓN DE LÍNEAS
// ============================================================

/**
 * Agrega un producto a la venta
 * Si ya existe con el mismo precio, aumenta cantidad
 */
function agregarProducto(producto_id, nombre, precio) {
    if (!precio || precio <= 0) {
        alert('Este producto no tiene precio definido.');
        return;
    }

    // 🔍 NUEVA LÓGICA: Solo aumentar cantidad si TODO es idéntico
    // (mismo producto_id, misma descripción Y mismo precio)
    const existente = lineas.find(l => 
        l.producto_id === producto_id && 
        l.descripcion === nombre && 
        l.precio_unitario === precio
    );

    if (existente) {
        // Todo es idéntico → solo aumentar cantidad
        existente.cantidad += 1;
    } else {
        // Al menos UNA cosa es diferente → crear nueva línea
        lineas.push({
            producto_id: producto_id,
            nombre_original: nombre,
            descripcion: nombre,
            cantidad: 1,
            precio_unitario: precio,
        });
    }



    // Feedback visual en el botón
    if (window.event && window.event.target) {
        const btn = window.event.target;
        btn.classList.add('ring-2', 'ring-green-500', 'bg-green-50');
        setTimeout(() => {
            btn.classList.remove('ring-2', 'ring-green-500', 'bg-green-50');
        }, 200);
    }

    // Actualizar total y redibujar tabla
    actualizarTotal();
    renderizarTabla();
}

/**
 * Cambia la cantidad de una línea
 */
function cambiarCantidad(index, nuevaCantidad) {
    const cant = parseFloat(nuevaCantidad || 1);
    lineas[index].cantidad = cant > 0 ? cant : 1;
    
    actualizarTotal();
    renderizarTabla();
}

/**
 * Cambia el precio unitario de una línea
 */
function cambiarPrecio(index, nuevoPrecio) {
    const precio = parseFloat(nuevoPrecio || 0);
    lineas[index].precio_unitario = precio >= 0 ? precio : 0;
    
    actualizarTotal();
    renderizarTabla();
}

/**
 * Cambia la descripción de una línea
 * (No requiere recalcular ni redibujar)
 */
function cambiarDescripcion(index, nuevaDescripcion) {
    lineas[index].descripcion = nuevaDescripcion.trim() || lineas[index].descripcion;
}

/**
 * Elimina una línea del carrito
 */
function eliminarLinea(index) {
    lineas.splice(index, 1);
    
    // Si ya no hay líneas, limpiar localStorage
    if (lineas.length === 0) {
        localStorage.removeItem('ventaEnCurso');
    }
    
    actualizarTotal();
    renderizarTabla();
}


// ============================================================
// EVENT LISTENERS
// ============================================================

// Recalcular cambio cuando cambia el efectivo
inputEfectivo.addEventListener('input', actualizarCambio);

// Prevenir doble submit del formulario
form.addEventListener('submit', function (e) {
    // Validar que haya productos
    if (lineas.length === 0) {
        e.preventDefault();
        alert('La venta no tiene productos.');
        return;
    }

    // ⚠️ VERIFICAR SI HAY TOKEN CSRF (NUEVO)
    const token = document.querySelector('input[name="_token"]');
    if (!token || !token.value) {
        e.preventDefault();
        alert('⚠️ Sesión expirada. Por favor recarga la página (F5) antes de cobrar.');
        return;
    }

    // Prevenir envío múltiple
    if (enviando) {
        e.preventDefault();
        return;
    }

    // Marcar como enviando y deshabilitar botón
    enviando = true;
    const btnFinalizar = document.getElementById('btn-finalizar');
    btnFinalizar.disabled = true;
    
    // 🏷️ MARCAR QUE SE VA A COBRAR (para identificar cuando regrese)
    sessionStorage.setItem('ventaCobrada', 'true');
    
    // Guardar las líneas como JSON en el input oculto
    inputLineas.value = JSON.stringify(lineas);
});

// ============================================================
// BUSCADOR CON DEBOUNCE (espera a que el usuario termine de escribir)
// ============================================================
let timeoutBusqueda;

if (buscador) {
    buscador.addEventListener('input', function () {
        // Cancelar búsqueda anterior
        clearTimeout(timeoutBusqueda);
        
        // Esperar 150ms después de que el usuario deje de escribir
        timeoutBusqueda = setTimeout(() => {
            const termino = this.value.toLowerCase().trim();
            const items = document.querySelectorAll('.producto-item');
            
            items.forEach(item => {
                const nombre = item.dataset.nombre || '';
                item.style.display = nombre.includes(termino) ? '' : 'none';
            });
        }, 150);
    });
}

// ============================================================
// ATAJOS DE TECLADO
// ============================================================
document.addEventListener('keydown', function(e) {
    // F2 = Focus en buscador
    if (e.key === 'F2') {
        e.preventDefault();
        if (buscador) {
            buscador.focus();
            buscador.select();
        }
    }
    
    // F3 = Focus en efectivo
    if (e.key === 'F3') {
        e.preventDefault();
        inputEfectivo.focus();
        inputEfectivo.select();
    }
    
    // F9 = Cobrar (si hay productos y no está enviando)
    if (e.key === 'F9' && lineas.length > 0 && !enviando) {
        e.preventDefault();
        form.submit();
    }
    
    // ESC = Limpiar búsqueda
    if (e.key === 'Escape' && buscador) {
        if (buscador.value) {
            buscador.value = '';
            buscador.dispatchEvent(new Event('input'));
        }
    }
});





// ============================================================
// ⏸️ VENTAS EN ESPERA
// ============================================================

/**
 * Poner venta actual en espera
 */
function ponerEnEspera() {
    if (lineas.length === 0) {
        alert('No hay productos en la venta.');
        return;
    }

    if (!confirm('¿Poner esta venta en espera?')) {
        return;
    }

    // 🗑️ MARCAR QUE SE VA A PONER EN ESPERA (para que NO restaure después)
    sessionStorage.setItem('ventaEnEspera', 'true');

    // Crear formulario temporal
    const formEspera = document.createElement('form');
    formEspera.method = 'POST';
    formEspera.action = '{{ route("caja.espera.guardar") }}';

    // CSRF token
    const csrfEspera = document.createElement('input');
    csrfEspera.type = 'hidden';
    csrfEspera.name = '_token';
    csrfEspera.value = '{{ csrf_token() }}';
    formEspera.appendChild(csrfEspera);

    // Líneas
    const inputLineasEspera = document.createElement('input');
    inputLineasEspera.type = 'hidden';
    inputLineasEspera.name = 'lineas';
    inputLineasEspera.value = JSON.stringify(lineas);
    formEspera.appendChild(inputLineasEspera);

    // Nombre cliente
    const nombreClienteInput = document.getElementById('nombre-cliente');
    if (nombreClienteInput && nombreClienteInput.value) {
        const inputNombreEspera = document.createElement('input');
        inputNombreEspera.type = 'hidden';
        inputNombreEspera.name = 'nombre_cliente';
        inputNombreEspera.value = nombreClienteInput.value;
        formEspera.appendChild(inputNombreEspera);
    }

    // Submit
    document.body.appendChild(formEspera);
    formEspera.submit();
}
// ============================================================
// RECUPERAR VENTA EN ESPERA (al cargar página)
// ============================================================

@if(session('recuperar_venta'))
    // Ejecutar cuando cargue la página
    document.addEventListener('DOMContentLoaded', function() {
        const ventaRecuperada = @json(session('recuperar_venta'));
        
        if (ventaRecuperada && ventaRecuperada.lineas) {
            // Cargar líneas
            lineas = ventaRecuperada.lineas;
            
            // Cargar nombre de cliente si existe
            const nombreClienteInput = document.getElementById('nombre-cliente');
            if (nombreClienteInput && ventaRecuperada.nombre_cliente !== 'Sin nombre') {
                nombreClienteInput.value = ventaRecuperada.nombre_cliente;
            }
            
            // Actualizar interfaz
            actualizarTotal();
            renderizarTabla();
            
            // Notificación
            setTimeout(() => {
                alert('✅ Venta recuperada correctamente');
            }, 100);
        }
    });
@endif


// ============================================================
// INICIALIZACIÓN
// ============================================================

// Estado inicial (tabla vacía, total en 0)
actualizarTotal();

console.log('✅ Caja de ventas lista - Versión optimizada');
console.log('⌨️ Atajos: F2=Buscar | F3=Efectivo | F9=Cobrar | ESC=Limpiar búsqueda');



// ============================================
// 💾 GUARDAR/RESTAURAR VENTA AL CAMBIAR ESTADO DE PRODUCTO
// ============================================

// 1️⃣ Guardar la venta antes de que se recargue la página
window.addEventListener('beforeunload', function() {
    if (lineas.length > 0) {
        localStorage.setItem('ventaEnCurso', JSON.stringify({
            lineas: lineas,
            efectivo: inputEfectivo.value || 0,
            nombreCliente: document.getElementById('nombre-cliente')?.value || ''
        }));
    } else {
        // Si no hay líneas, limpiar el storage
        localStorage.removeItem('ventaEnCurso');
    }
});

// 2️⃣ Restaurar la venta cuando carga la página
window.addEventListener('DOMContentLoaded', function() {
    const ventaGuardada = localStorage.getItem('ventaEnCurso');
    const marcaCobrado = sessionStorage.getItem('ventaCobrada');
    const marcaEspera = sessionStorage.getItem('ventaEnEspera');
    
    // 🔍 Si viene de cobrar o poner en espera, NO restaurar y limpiar todo
    if (marcaCobrado === 'true' || marcaEspera === 'true') {
        localStorage.removeItem('ventaEnCurso');
        sessionStorage.removeItem('ventaCobrada');
        sessionStorage.removeItem('ventaEnEspera');
        console.log('🗑️ Venta cobrada/en espera - Storage limpiado');
        return;
    }
    
    // 📦 Si hay venta guardada, restaurarla (solo si NO viene de cobrar/espera)
    if (ventaGuardada) {
        try {
            const datos = JSON.parse(ventaGuardada);
            
            // Restaurar líneas
            if (datos.lineas && datos.lineas.length > 0) {
                lineas = datos.lineas;
            }
            
            // Restaurar efectivo
            if (datos.efectivo) {
                inputEfectivo.value = datos.efectivo;
            }
            
            // Restaurar nombre de cliente
            const nombreClienteInput = document.getElementById('nombre-cliente');
            if (nombreClienteInput && datos.nombreCliente) {
                nombreClienteInput.value = datos.nombreCliente;
            }
            
            // Actualizar la vista
            actualizarTotal();
            renderizarTabla();
            
            console.log('✅ Venta restaurada (incluso después de cerrar navegador)');
            
        } catch (e) {
            console.error('Error al restaurar venta:', e);
            localStorage.removeItem('ventaEnCurso');
        }
    }
});

</script>


<script>
// 🔄 REGENERAR TOKEN CSRF CADA 10 MINUTOS
setInterval(function() {
    fetch('{{ route("caja") }}', {
        method: 'GET',
        headers: {
            'X-Requested-With': 'XMLHttpRequest'
        }
    })
    .then(response => response.text())
    .then(html => {
        // Extraer el nuevo token CSRF del HTML
        const parser = new DOMParser();
        const doc = parser.parseFromString(html, 'text/html');
        const newToken = doc.querySelector('input[name="_token"]');
        
        if (newToken) {
            // Actualizar el token en el formulario
            const currentToken = document.querySelector('input[name="_token"]');
            if (currentToken) {
                currentToken.value = newToken.value;
                console.log('✅ Token CSRF renovado');
            }
        }
    })
    .catch(error => {
        console.log('⚠️ No se pudo renovar el token');
    });
}, 600000); // 10 minutos = 600,000 ms
</script>

</body>
</html>
