<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<style>
    * { margin: 0; padding: 0; }

    body {
        font-family: 'Courier New', Courier, monospace;
        font-size: 9pt;
        color: #000000;
        background: #ffffff;
        width: 210pt; /* 80mm usable area ≈ ~210pt after margins */
        padding: 4pt 6pt;
    }

    /* ─── Header central ─── */
    .header {
        text-align: center;
        border-top: 2pt solid #000;
        border-bottom: 2pt solid #000;
        padding: 5pt 2pt;
        margin-bottom: 6pt;
    }
    .store-name {
        font-size: 14pt;
        font-weight: bold;
        letter-spacing: 2pt;
        text-transform: uppercase;
    }
    .store-sub {
        font-size: 7.5pt;
        margin-top: 2pt;
    }
    .store-addr {
        font-size: 7pt;
        margin-top: 1pt;
    }

    /* ─── Líneas decorativas ─── */
    .line-single { border-top: 1pt solid #000; margin: 5pt 0; }
    .line-double { border-top: 2pt double #000; margin: 5pt 0; }
    .line-dash   { border-top: 1pt dashed #000; margin: 5pt 0; }

    /* ─── Info del ticket ─── */
    .info-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 8.5pt;
        margin-bottom: 2pt;
    }
    .info-table td {
        padding: 1.5pt 2pt;
    }
    .info-lbl {
        font-weight: bold;
        text-transform: uppercase;
        font-size: 7.5pt;
        letter-spacing: 0.5pt;
        width: 32%;
    }
    .info-val {
        text-align: right;
        width: 68%;
    }

    /* ─── Encabezado de artículos ─── */
    .items-header {
        text-align: center;
        font-size: 8pt;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 0.4pt;
        padding: 2pt 0;
    }

    /* ─── Tabla artículos ─── */
    table.items {
        width: 100%;
        border-collapse: collapse;
        font-size: 8.5pt;
    }
    table.items th {
        border-top: 1pt solid #000;
        border-bottom: 1pt solid #000;
        padding: 3pt 2pt;
        font-size: 7.5pt;
        text-transform: uppercase;
        letter-spacing: 0.3pt;
    }
    table.items td {
        padding: 3.5pt 2pt;
        border-bottom: 0.5pt dotted #888;
    }
    table.items tr:last-child td {
        border-bottom: none;
    }

    .col-cant  { width: 10%; text-align: center; font-weight: bold; }
    .col-art   { width: 46%; }
    .col-pu    { width: 20%; text-align: right; font-size: 7.5pt; color: #444; }
    .col-total { width: 24%; text-align: right; font-weight: bold; }

    /* ─── Subtotal y total ─── */
    .subtotal-row td {
        padding: 3pt 2pt;
        font-size: 8pt;
        text-align: right;
    }
    .subtotal-lbl { font-style: italic; color: #444; }

    .total-section {
        border: 2pt solid #000;
        padding: 6pt;
        text-align: center;
        margin: 6pt 0;
    }
    .total-label {
        font-size: 9pt;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 1pt;
    }
    .total-amount {
        font-size: 18pt;
        font-weight: bold;
        letter-spacing: 1pt;
        margin-top: 2pt;
    }
    .total-currency {
        font-size: 8pt;
        font-weight: bold;
    }

    /* ─── Footer ─── */
    .footer {
        text-align: center;
        padding-top: 4pt;
    }
    .thanks {
        font-size: 11pt;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 1pt;
        margin-bottom: 4pt;
    }
    .policy {
        font-size: 7pt;
        color: #333;
        margin-bottom: 4pt;
        line-height: 1.4;
    }
    .url {
        font-size: 8pt;
        font-weight: bold;
    }
    .folio-small {
        font-size: 7pt;
        color: #555;
        margin-top: 5pt;
    }
</style>
</head>
<body>

<!-- === ENCABEZADO === -->
<div class="header">
    <div class="store-name">MoveOn Sport</div>
    <div class="store-sub">Tu tienda deportiva de confianza</div>
    <div class="store-addr">Tuxtla Gutiérrez, Chiapas · México</div>
</div>

<!-- === DATOS DEL TICKET === -->
<table class="info-table">
    <tr>
        <td class="info-lbl">Fecha</td>
        <td class="info-val">{{ now()->format('d/m/Y') }} — {{ now()->format('H:i') }}</td>
    </tr>
    <tr>
        <td class="info-lbl">Folio</td>
        <td class="info-val" style="font-weight:bold;"># {{ $folio }}</td>
    </tr>
    <tr>
        <td class="info-lbl">Cliente</td>
        <td class="info-val" style="font-weight:bold;">{{ $cliente }}</td>
    </tr>
</table>

<div class="line-double"></div>

<!-- === ARTÍCULOS === -->
<table class="items">
    <thead>
        <tr>
            <th class="col-cant">Cant</th>
            <th style="text-align:left; width:46%;">Artículo</th>
            <th style="text-align:right; width:20%; font-size:7.5pt;">P/U</th>
            <th style="text-align:right; width:24%;">Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach($items as $item)
        <tr>
            <td class="col-cant">{{ $item['quantity'] }}x</td>
            <td class="col-art">{{ $item['name'] }}</td>
            <td class="col-pu">${{ number_format($item['subtotal'] / $item['quantity'], 2) }}</td>
            <td class="col-total">${{ number_format($item['subtotal'], 2) }}</td>
        </tr>
        @endforeach
        <tr class="subtotal-row">
            <td colspan="2"></td>
            <td class="subtotal-lbl">Subtotal</td>
            <td style="text-align:right; font-weight:bold; font-size:8.5pt;">${{ number_format($total, 2) }}</td>
        </tr>
    </tbody>
</table>

<!-- === TOTAL === -->
<div class="line-double"></div>
<div class="total-section">
    <div class="total-label">Total a pagar</div>
    <div class="total-amount">${{ number_format($total, 2) }}</div>
    <div class="total-currency">MXN</div>
</div>

<!-- === SEPARADOR TIPO CÓDIGO DE BARRAS === -->
<div style="text-align:center; font-size:14pt; letter-spacing:-1.5pt; font-family: monospace; color:#000; margin: 4pt 0;">
    ||||||&nbsp;||&nbsp;||||&nbsp;|&nbsp;|||||||&nbsp;||&nbsp;||||
</div>

<div class="line-single"></div>

<!-- === FOOTER === -->
<div class="footer">
    <div class="thanks">¡Gracias por tu compra!</div>
    <div class="policy">
        Comprobante válido para cambios y devoluciones<br>dentro de los 30 días posteriores a la compra.
    </div>
    <div class="url">www.moveon-sport.com</div>
    <div class="folio-small">Folio: {{ $folio }}</div>
</div>

<div class="line-single"></div>

</body>
</html>
