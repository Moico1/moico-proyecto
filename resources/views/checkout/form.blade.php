@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold">Finalizar compra</h1>
    <p class="mt-1 text-sm text-gray-600">Importante: La entrega puede tardar hasta 5 días hábiles. Para iPhone y productos Apple, verifica que tus datos sean correctos.</p>

    <div class="mt-6 p-4 bg-white rounded shadow">
        <div class="flex items-center gap-4">
            <img src="{{ $product->image_url }}" class="w-24 h-24 object-cover rounded" alt="{{ $product->name }}"/>
            <div>
                <div class="font-semibold">{{ $product->name }}</div>
                <div class="text-green-600 font-bold">$ {{ number_format($product->price, 2) }}</div>
            </div>
        </div>
    </div>

    <form action="{{ route('checkout.submit', $product) }}" method="POST" class="mt-6 space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium">Nombre completo</label>
            <input name="fullname" value="{{ old('fullname') }}" class="w-full mt-1 rounded border px-3 py-2" required />
            @error('fullname')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium">CI/NIT</label>
            <input name="document" value="{{ old('document') }}" class="w-full mt-1 rounded border px-3 py-2" required />
            @error('document')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
        </div>
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="w-full mt-1 rounded border px-3 py-2" required />
                @error('email')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium">Teléfono</label>
                <input name="phone" value="{{ old('phone') }}" class="w-full mt-1 rounded border px-3 py-2" required />
                @error('phone')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium">Dirección</label>
            <input name="address" value="{{ old('address') }}" class="w-full mt-1 rounded border px-3 py-2" required />
            @error('address')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium">Notas</label>
            <textarea name="notes" class="w-full mt-1 rounded border px-3 py-2" rows="3" placeholder="Detalles de entrega, color/modelo, etc.">{{ old('notes') }}</textarea>
            @error('notes')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
        </div>

        <button class="px-6 py-3 bg-cyan-600 hover:bg-cyan-700 text-white rounded font-semibold">Generar factura</button>
    </form>
</div>
@endsection