@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-10">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold">Productos</h1>
        <a href="{{ route('admin.products.create') }}" class="px-4 py-2 bg-cyan-600 text-white rounded">Nuevo</a>
    </div>

    @if(session('success'))
        <div class="mt-4 p-3 bg-green-100 text-green-700 rounded">{{ session('success') }}</div>
    @endif

    <div class="mt-6 overflow-x-auto bg-white rounded shadow">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="p-3 text-left">Producto</th>
                    <th class="p-3 text-left">Precio</th>
                    <th class="p-3 text-left">Stock</th>
                    <th class="p-3 text-left">Categoria</th>
                    <th class="p-3">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr class="border-t">
                    <td class="p-3 flex items-center gap-3">
                        <img src="{{ $product->image_url }}" class="w-12 h-12 object-cover rounded"/>
                        <div>
                            <div class="font-medium">{{ $product->name }}</div>
                            <div class="text-xs text-gray-500">SKU: {{ $product->sku ?? 'N/D' }}</div>
                        </div>
                    </td>
                    <td class="p-3">$ {{ number_format($product->price,2) }}</td>
                    <td class="p-3">{{ $product->stock }} ({{ $product->stock_status }})</td>
                    <td class="p-3">{{ $product->category ?? '-' }}</td>
                    <td class="p-3 text-right">
                        <a href="{{ route('admin.products.edit', $product) }}" class="px-3 py-1 bg-yellow-500 text-white rounded">Editar</a>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar producto?');">
                            @csrf @method('DELETE')
                            <button class="px-3 py-1 bg-red-600 text-white rounded">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $products->links() }}</div>
</div>
@endsection