@extends('layouts.app')

@section('content')
<section class="brand-gradient text-white">
    <div class="max-w-7xl mx-auto px-4 py-16">
        <div class="max-w-3xl">
            <h1 class="text-4xl font-extrabold">Tecnología que llega a tu puerta</h1>
            <p class="mt-3 text-white/90">Compra celulares y computadoras con confianza. Entrega en hasta 5 días hábiles.</p>
            <form method="GET" action="/" class="mt-6 flex gap-2">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Buscar productos..." class="flex-1 rounded px-4 py-3 text-gray-900"/>
                <button class="px-5 py-3 bg-black/40 hover:bg-black/60 rounded">Buscar</button>
            </form>
            <div class="mt-4 flex gap-3 text-sm">
                <a class="px-3 py-1 bg-black/40 hover:bg-black/60 rounded" href="/?category=pc">PCs</a>
                <a class="px-3 py-1 bg-black/40 hover:bg-black/60 rounded" href="/?category=celular">Celulares</a>
                <a class="px-3 py-1 bg-black/40 hover:bg-black/60 rounded" href="/?category=iphone">iPhone</a>
            </div>
        </div>
    </div>
</section>

<div class="max-w-7xl mx-auto px-4 py-12">
    @if($products->count() > 0)
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($products as $product)
                <div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden">
                    <a href="{{ route('products.show', $product) }}" class="block">
                        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-56 object-cover"/>
                        <div class="p-5">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-semibold">{{ $product->name }}</h3>
                                @if($product->is_featured)
                                <span class="text-xs bg-cyan-100 text-cyan-700 px-2 py-1 rounded">Destacado</span>
                                @endif
                            </div>
                            <p class="mt-2 text-sm text-gray-600">{{ Str::limit($product->description, 100) }}</p>
                            <div class="mt-4 flex items-center justify-between">
                                <span class="text-2xl font-bold text-green-600">$ {{ number_format($product->price, 2) }}</span>
                                <span class="text-xs text-gray-500">{{ $product->stock_status }}</span>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
        <div class="mt-10">{{ $products->links() }}</div>
    @else
        <p class="text-gray-500">No hay productos disponibles en este momento.</p>
    @endif
</div>
@endsection
