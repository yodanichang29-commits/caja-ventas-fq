<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ticket #{{ $venta->id }}</title>
   <style>
    @page{size:80mm auto;margin:0}
    @media print{body{margin:0;padding:0}}
    *{margin:0;padding:0;box-sizing:border-box}
    body{font-family:monospace;font-size:12px;line-height:1.3}
    
    .ticket{
        width:64mm;
        margin:0 auto;
        padding:6mm 3mm 6mm 3mm;
    }
    
    .center{text-align:center}
    .bold{font-weight:bold}
    .title{font-size:18px;font-weight:bold;margin-bottom:2px}
    .subtitle{font-size:11px;margin-bottom:6px}
   .fecha{font-size:15px;font-weight:bold;margin-bottom:8px}
    .linea{border-top:1px dashed #000;margin:5px 0}
    
    /* ✅ Configuración general de tabla */
    .fila{
        width:100%;
        border-collapse:collapse;
        margin-bottom:3px;
    }
    .fila td{
        padding:1px 0;
        vertical-align:top;
    }
    
    /* ✅ Para productos (nombres largos) */
    .fila .izq{
        text-align:left;
        width:60%;
    }
    .fila .der{
        text-align:right;
        width:40%;
        padding-right:2mm;
    }
    
    /* ✅ Para totales (palabras cortas: Total, Efectivo, Cambio) */
    .totales .izq{
        text-align:left;
        width:45%;
    }
    .totales .der{
        text-align:right;
        width:55%;
        padding-right:2mm;
    }
    
    .producto{font-size:14px;font-weight:bold}
    .detalle{font-size:13px}
    .totales{font-size:15px;font-weight:bold}
    .mensaje{margin-top:12px;font-size:14px;font-weight:bold}
</style>
</head>
<body>

<div class="ticket">
    {{-- TÍTULO --}}
    @if(!empty($esCopia) && $esCopia)
        <div class="center title">TICKET COPIA</div>
        <div class="center title">(No Válido para entrega)</div>
        <div class="center subtitle">(Ticket original #{{ $venta->id }})</div>
    @else
        <div class="center title">PC 2P</div>
        <div class="center title">TICKET #{{ $venta->id }}</div>
    @endif

    {{-- FECHA Y HORA --}}
    <div class="center fecha">
        {{ $venta->created_at->format('d/m/Y') }} • {{ $venta->created_at->format('h:i A') }}
    </div>

    {{-- NOMBRE DEL CLIENTE --}}
    @if(!empty($venta->nombre_cliente))
        <div class="center" style="font-size:13px;font-weight:bold;margin:4px 0;">
            Cliente: {{ $venta->nombre_cliente }}
        </div>
    @endif

    <div class="linea"></div>

    {{-- DETALLES DE PRODUCTOS (CON TABLA) --}}
    @foreach ($venta->detalles as $d)
        {{-- Nombre  --}}
        <table class="fila">
            <tr>
                <td class="izq producto">{{ $d->descripcion }}</td>

            </tr>
        </table>
        
        {{-- Cantidad x Precio = Subtotal --}}
        <table class="fila detalle">
            <tr>
                <td class="izq">{{ number_format($d->cantidad, 2) }} x L {{ number_format($d->precio_unitario, 2) }}</td>
                <td class="der bold">L {{ number_format($d->subtotal, 2) }}</td>
            </tr>
        </table>
        
        <div class="linea"></div>
    @endforeach

    {{-- TOTALES (CON TABLA) --}}
    <table class="fila totales">
        <tr>
            <td class="izq">Total:</td>
            <td class="der">L {{ number_format($venta->total, 2) }}</td>
        </tr>
    </table>
    
    <table class="fila totales">
        <tr>
            <td class="izq">Efectivo:</td>
            <td class="der">L {{ number_format($venta->efectivo_recibido, 2) }}</td>
        </tr>
    </table>
    
    <table class="fila totales">
        <tr>
            <td class="izq">Cambio:</td>
            <td class="der">L {{ number_format($venta->cambio, 2) }}</td>
        </tr>
    </table>

    {{-- MENSAJE FINAL --}}
    <div class="center mensaje">
        ¡Gracias por su compra!<br>
        ¡Vuelva pronto!
    </div>
</div>

<script>
// Impresión automática
window.onload = function() {
    setTimeout(() => {
        window.print();
    }, 200);
};

// Redirección inmediata
window.onafterprint = function() {
    window.location.href = "{{ route('caja') }}";
};

// Atajos de teclado
document.addEventListener('keydown', function(e) {
    if (e.key === 'Enter') {
        window.print();
    }
    if (e.key === 'Escape') {
        window.location.href = "{{ route('caja') }}";
    }
});
</script>

</body>
</html>