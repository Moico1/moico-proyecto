<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <style>
        body{font-family: DejaVu Sans, sans-serif; font-size:12px; color:#111}
        .header{display:flex; align-items:center; justify-content:space-between; margin-bottom:20px}
        .brand{display:flex; align-items:center; gap:10px}
        .brand img{height:40px}
        .title{font-size:20px; font-weight:700}
        table{width:100%; border-collapse:collapse}
        th,td{border:1px solid #ddd; padding:8px}
        th{background:#f5f5f5; text-align:left}
    </style>
</head>
<body>
<div class="header">
    <div class="brand">
        <img src="{{ public_path('images/logo.png') }}" alt="Lo Traigo"/>
        <div>
            <div class="title">Lo Traigo</div>
            <div>WhatsApp: +591 69249186</div>
        </div>
    </div>
    <div>
        <div><strong>Factura:</strong> {{ $invoiceNo }}</div>
        <div><strong>Fecha:</strong> {{ now()->format('d/m/Y H:i') }}</div>
    </div>
</div>

<table>
    <tr>
        <th>Cliente</th><th>Documento</th><th>Email</th><th>Teléfono</th><th>Dirección</th>
    </tr>
    <tr>
        <td>{{ $data['fullname'] }}</td>
        <td>{{ $data['document'] }}</td>
        <td>{{ $data['email'] }}</td>
        <td>{{ $data['phone'] }}</td>
        <td>{{ $data['address'] }}</td>
    </tr>
</table>

<h3 style="margin-top:20px;">Detalle</h3>
<table>
    <tr>
        <th>Producto</th><th>SKU</th><th>Cantidad</th><th>Precio Unitario</th><th>Total</th>
    </tr>
    <tr>
        <td>{{ $product->name }}</td>
        <td>{{ $product->sku ?? 'N/D' }}</td>
        <td>1</td>
        <td>$ {{ number_format($product->price, 2) }}</td>
        <td>$ {{ number_format($product->price, 2) }}</td>
    </tr>
</table>

<p style="margin-top:15px; font-size:11px;">Entrega estimada hasta 5 días hábiles. Verifique que los datos sean correctos (especialmente para iPhone y Apple).</p>
</body>
</html>