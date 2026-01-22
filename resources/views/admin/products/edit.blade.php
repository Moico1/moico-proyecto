@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto px-4 py-10">
    <h1 class="text-2xl font-bold">Editar producto</h1>

    <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="mt-6 space-y-4 bg-white p-6 rounded shadow">
        @csrf @method('PUT')
        <div>
            <label class="block text-sm font-medium">Nombre</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}" class="w-full mt-1 rounded border px-3 py-2" required>
            @error('name')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
        </div>
        <div>
            <label class="block text-sm font-medium">Descripción</label>
            <textarea name="description" rows="4" class="w-full mt-1 rounded border px-3 py-2" required>{{ old('description', $product->description) }}</textarea>
            @error('description')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
        </div>
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium">Precio</label>
                <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}" class="w-full mt-1 rounded border px-3 py-2" required>
                @error('price')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-sm font-medium">Stock</label>
                <input type="number" name="stock" value="{{ old('stock', $product->stock) }}" class="w-full mt-1 rounded border px-3 py-2" required>
                @error('stock')<p class="text-red-600 text-sm">{{ $message }}</p>@enderror
            </div>
        </div>
        <div class="grid md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium">SKU</label>
                <input name="sku" value="{{ old('sku', $product->sku) }}" class="w-full mt-1 rounded border px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium">Marca</label>
                <input name="brand" value="{{ old('brand', $product->brand) }}" class="w-full mt-1 rounded border px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium">Categoría</label>
                <input name="category" value="{{ old('category', $product->category) }}" class="w-full mt-1 rounded border px-3 py-2">
            </div>
        </div>
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium">Tipo de Dispositivo</label>
                <select name="device_type" class="w-full mt-1 rounded border px-3 py-2">
                    <option value="">-- Seleccionar --</option>
                    <option value="pc" {{ old('device_type', $product->device_type) == 'pc' ? 'selected' : '' }}>PC</option>
                    <option value="celular" {{ old('device_type', $product->device_type) == 'celular' ? 'selected' : '' }}>Celular</option>
                    <option value="iphone" {{ old('device_type', $product->device_type) == 'iphone' ? 'selected' : '' }}>iPhone</option>
                </select>
            </div>
            <div class="flex items-center gap-2 mt-6">
                <input type="checkbox" name="is_featured" value="1" id="is_featured" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }}>
                <label for="is_featured" class="text-sm">Destacado</label>
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium">Etiquetas (separadas por coma)</label>
            <input name="tags" value="{{ old('tags', is_array($product->tags) ? implode(', ', $product->tags) : '') }}" class="w-full mt-1 rounded border px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium">Imagen</label>
            @if($product->image_path)
                <img src="{{ $product->image_url }}" class="w-24 h-24 object-cover rounded mb-2"/>
            @endif
            <input type="file" name="image" class="mt-1" accept="image/*">
        </div>
        <div class="pt-2">
            <button class="px-6 py-3 bg-cyan-600 hover:bg-cyan-700 text-white rounded">Actualizar</button>
            <a href="{{ route('admin.products.index') }}" class="ml-3 text-gray-600">Cancelar</a>
        </div>
    </form>
</div>
@endsection