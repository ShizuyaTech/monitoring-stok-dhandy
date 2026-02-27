@extends('layouts.sidebar')

@section('title', 'Detail Produk')
@section('page-title', 'Detail Produk')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-3xl font-bold text-gray-800">Detail Produk</h2>
        <a href="{{ route('products.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2 px-4 rounded">
            Kembali
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <div class="grid grid-cols-2 gap-4">
            <div>
                <p class="text-gray-600 text-sm">Kode Produk</p>
                <p class="font-bold text-lg">{{ $product->code }}</p>
            </div>
            <div>
                <p class="text-gray-600 text-sm">Nama Produk</p>
                <p class="font-bold text-lg">{{ $product->name }}</p>
            </div>
            <div>
                <p class="text-gray-600 text-sm">Kategori</p>
                <p class="font-bold">{{ $product->category->name }}</p>
            </div>
            <div>
                <p class="text-gray-600 text-sm">Harga</p>
                <p class="font-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            </div>
            <div>
                <p class="text-gray-600 text-sm">Stok Saat Ini</p>
                <p class="font-bold text-2xl {{ $product->isLowStock() ? 'text-red-600' : 'text-green-600' }}">
                    {{ $product->stock }} {{ $product->unit }}
                </p>
            </div>
            <div>
                <p class="text-gray-600 text-sm">Stok Minimum</p>
                <p class="font-bold">{{ $product->minimum_stock }} {{ $product->unit }}</p>
            </div>
        </div>
        @if($product->description)
        <div class="mt-4">
            <p class="text-gray-600 text-sm">Deskripsi</p>
            <p>{{ $product->description }}</p>
        </div>
        @endif
    </div>

    <div class="bg-white rounded-lg shadow">
        <div class="p-6 border-b">
            <h3 class="text-xl font-bold text-gray-800">Riwayat Pergerakan Stok</h3>
        </div>
        <div class="p-6">
            @if($product->stockMovements->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="border-b">
                            <th class="text-left py-3 px-4">Tanggal</th>
                            <th class="text-left py-3 px-4">Tipe</th>
                            <th class="text-left py-3 px-4">Jumlah</th>
                            <th class="text-left py-3 px-4">Catatan</th>
                            <th class="text-left py-3 px-4">User</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($product->stockMovements as $movement)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-3 px-4">{{ $movement->movement_date->format('d/m/Y H:i') }}</td>
                            <td class="py-3 px-4">
                                @if($movement->type === 'in')
                                <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">Masuk</span>
                                @else
                                <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-sm">Keluar</span>
                                @endif
                            </td>
                            <td class="py-3 px-4">{{ $movement->quantity }}</td>
                            <td class="py-3 px-4">{{ $movement->notes ?? '-' }}</td>
                            <td class="py-3 px-4">{{ $movement->user->name }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <p class="text-gray-500 text-center py-4">Belum ada pergerakan stok untuk produk ini.</p>
            @endif
        </div>
    </div>
</div>
@endsection
