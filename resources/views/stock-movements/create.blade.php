@extends('layouts.sidebar')

@section('title', 'Catat Pergerakan Stok')
@section('page-title', 'Catat Pergerakan Stok')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h2 class="text-3xl font-bold text-gray-800">Catat Pergerakan Stok</h2>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        @if($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul>
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('stock-movements.store') }}">
            @csrf

            <div class="mb-4">
                <label for="product_id" class="block text-gray-700 font-bold mb-2">Produk *</label>
                <select name="product_id" id="product_id" required class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500">
                    <option value="">Pilih Produk</option>
                    @foreach($products as $product)
                    <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                        {{ $product->name }} (Stok: {{ $product->stock }} {{ $product->unit }})
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label for="type" class="block text-gray-700 font-bold mb-2">Tipe Pergerakan *</label>
                <select name="type" id="type" required class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500">
                    <option value="">Pilih Tipe</option>
                    <option value="in" {{ old('type') == 'in' ? 'selected' : '' }}>Barang Masuk</option>
                    <option value="out" {{ old('type') == 'out' ? 'selected' : '' }}>Barang Keluar</option>
                </select>
            </div>

            <div class="mb-4">
                <label for="quantity" class="block text-gray-700 font-bold mb-2">Jumlah *</label>
                <input type="number" name="quantity" id="quantity" value="{{ old('quantity') }}" required min="1"
                    class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500">
            </div>

            <div class="mb-4">
                <label for="movement_date" class="block text-gray-700 font-bold mb-2">Tanggal Pergerakan *</label>
                <input type="datetime-local" name="movement_date" id="movement_date" value="{{ old('movement_date', now()->format('Y-m-d\TH:i')) }}" required
                    class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500">
            </div>

            <div class="mb-4">
                <label for="notes" class="block text-gray-700 font-bold mb-2">Catatan</label>
                <textarea name="notes" id="notes" rows="3"
                    class="w-full px-3 py-2 border border-gray-300 rounded focus:outline-none focus:border-blue-500">{{ old('notes') }}</textarea>
            </div>

            <div class="flex justify-between">
                <a href="{{ route('stock-movements.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">
                    Batal
                </a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Simpan Pergerakan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
