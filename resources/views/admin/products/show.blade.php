@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto px-4 py-10">
    <div class="flex items-start gap-8">
        <img src="{{ $product->image_url }}" class="w-64 h-64 object-cover rounded shadow"/>
        <div class="flex-1">
            <h1 class="text-2xl font-bold">{{ $product->name }}</h1>
            <p class="mt-2 text-gray-700">{{ $product->description }}</p>
            <div class="mt-4 text-2xl text-green-600 font-bold">$ {{ number_format($product->price,2) }}</div>
            <div class="text-sm text-gray-500">Stock: {{ $product->stock }} ({{ $product->stock_status }})</div>
            <div class="mt-6 flex gap-2">
                <a href="{{ route('admin.products.edit', $product) }}" class="px-4 py-2 bg-yellow-500 text-white rounded">Editar</a>
                <a href="{{ route('admin.products.index') }}" class="px-4 py-2 bg-gray-700 text-white rounded">Volver</a>
            </div>
        </div>
    </div>
</div>
@endsection
