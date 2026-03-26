<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ticket de Compra</title>
    <style>
        @page {
            /* 58mm = ~164pt wide. Set margin close to 0 */
            margin: 5pt;
        }
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 8pt;
            margin: 0;
            padding: 0;
            width: 154pt; /* 164 - 10 margin */
            line-height: 1.2;
            color: #000;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .bold { font-weight: bold; }
        
        .header {
            margin-bottom: 5pt;
        }
        .header h1 {
            margin: 0;
            font-size: 11pt;
            font-weight: bold;
        }
        .header p {
            margin: 2pt 0;
        }
        
        .divider {
            border-top: 1px dashed #000;
            margin: 5pt 0;
        }
        
        .info-row {
            margin-bottom: 2pt;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }
        table th {
            border-bottom: 1px dashed #000;
            padding-bottom: 2pt;
            margin-bottom: 2pt;
        }
        table td {
            vertical-align: top;
            padding: 2pt 0;
        }
        .col-qty { width: 15%; }
        .col-desc { width: 55%; overflow: hidden; }
        .col-price { width: 30%; }
        
        .totals {
            margin-top: 5pt;
        }
        .totals table {
            width: 100%;
        }
        .totals table td {
            padding: 1pt 0;
        }
        
        .footer {
            margin-top: 5pt;
            text-align: center;
            font-size: 7.5pt;
        }
        /* Utileria para cortar el nombre largo del producto */
        .truncate {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            display: inline-block;
            max-width: 100%;
        }
    </style>
</head>
<body>

    <div class="header text-center">
        <h1>MOVE ON SPORT</h1>
        <p>Tu tienda de artículos deportivos</p>
        <p>Tuxtla Gutiérrez, Chiapas</p>
    </div>

    <div class="divider"></div>

    <div class="info-row">
        <span class="bold">Fecha:</span> {{ now()->format('d/m/Y H:i') }}
    </div>
    <div class="info-row">
        <span class="bold">Folio:</span> {{ $folio }}
    </div>
    <div class="info-row">
        <span class="bold">Cliente:</span> {{ $cliente }}
    </div>

    <div class="divider"></div>

    <table>
        <thead>
            <tr>
                <th class="col-qty text-left">CANT</th>
                <th class="col-desc text-left">ARTICULO</th>
                <th class="col-price text-right">IMPORTE</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
            <tr>
                <td class="col-qty text-left">{{ $item['quantity'] }}</td>
                <td class="col-desc text-left">
                    <span class="truncate">{{ $item['name'] }}</span>
                </td>
                <td class="col-price text-right">${{ number_format($item['subtotal'], 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="divider"></div>

    <div class="totals text-right">
        <table style="width: 100%">
            <tr>
                <td class="text-right" style="width: 70%">Subtotal:</td>
                <td class="text-right" style="width: 30%">${{ number_format($total, 2) }}</td>
            </tr>
            <tr>
                <td class="text-right bold" style="font-size: 10pt;">TOTAL:</td>
                <td class="text-right bold" style="font-size: 10pt;">${{ number_format($total, 2) }}</td>
            </tr>
        </table>
    </div>

    <div class="divider"></div>

    <div class="footer">
        <p class="bold" style="font-size: 9pt;">¡GRACIAS POR TU COMPRA!</p>
        <p>Este comprobante es válido para cambios dentro de los primeros 30 días.</p>
        <p>Visítanos en la página web</p>
    </div>

</body>
</html>
