@extends('layouts.app')

@section('content')
<section class="brand-gradient text-white">
    <div class="max-w-7xl mx-auto px-4 py-10">
        <h1 class="text-3xl font-bold">{{ $product->name }}</h1>
        <p class="mt-1 text-white/90">Estado: {{ $product->stock_status }}</p>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 py-10 grid md:grid-cols-2 gap-10">
    <div>
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full rounded shadow"/>
    </div>
    <div>
        <p class="text-gray-700 leading-relaxed">{{ $product->description }}</p>
        <div class="mt-6">
            <div class="text-3xl font-bold text-green-600">$ {{ number_format($product->price, 2) }}</div>
            <div class="mt-2 text-sm text-gray-500">SKU: {{ $product->sku ?? 'N/D' }}</div>
        </div>
        <form action="{{ route('checkout.start', $product) }}" method="GET" class="mt-8">
            <button class="px-6 py-3 bg-cyan-600 hover:bg-cyan-700 text-white rounded font-semibold" {{ $product->stock <= 0 ? 'disabled' : '' }}>
                {{ $product->stock <= 0 ? 'Agotado' : 'Comprar' }}
            </button>
        </form>
        <ul class="mt-6 text-sm text-gray-600 list-disc pl-5">
            <li>Envío seguro: hasta 5 días hábiles</li>
            <li>Garantía oficial del fabricante</li>
            <li>Atención personalizada por WhatsApp</li>
        </ul>
    </div>
</div>
@endsection