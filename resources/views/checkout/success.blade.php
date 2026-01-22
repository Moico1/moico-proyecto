@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-16 text-center">
    <h1 class="text-2xl font-bold">¡Factura generada!</h1>
    <p class="mt-2 text-gray-600">Tu pedido fue registrado. Recibirás tu producto en hasta 5 días hábiles.</p>

    <div class="mt-6 p-6 bg-white rounded shadow">
        <div class="text-sm text-gray-500">Número de factura</div>
        <div class="text-xl font-semibold">{{ $invoiceNo }}</div>
        <div class="mt-4 flex items-center justify-center gap-3">
            <a href="{{ $downloadUrl }}" target="_blank" class="px-5 py-3 bg-gray-800 text-white rounded">Descargar PDF</a>
            <a href="{{ $waUrl }}" target="_blank" class="px-5 py-3 bg-green-600 text-white rounded">Enviar por WhatsApp</a>
        </div>
    </div>

    <a href="/" class="inline-block mt-8 text-cyan-700">Volver a la tienda</a>
</div>
@endsection