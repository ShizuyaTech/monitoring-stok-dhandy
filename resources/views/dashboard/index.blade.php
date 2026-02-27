@extends('layouts.sidebar')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="mb-6">
    <p class="text-gray-600 text-lg">Selamat datang, <span class="font-semibold text-gray-800">{{ auth()->user()->name }}</span>!</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Produk</p>
                <p class="text-3xl font-bold text-blue-600">{{ $totalProducts }}</p>
            </div>
            <div class="bg-blue-100 p-3 rounded-full">
                <i class="fas fa-box text-blue-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Kategori</p>
                <p class="text-3xl font-bold text-green-600">{{ $totalCategories }}</p>
            </div>
            <div class="bg-green-100 p-3 rounded-full">
                <i class="fas fa-tags text-green-600 text-2xl"></i>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Stok Menipis</p>
                <p class="text-3xl font-bold text-red-600">{{ $lowStockProducts }}</p>
            </div>
            <div class="bg-red-100 p-3 rounded-full">
                <i class="fas fa-exclamation-triangle text-red-600 text-2xl"></i>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow">
    <div class="p-6 border-b">
        <h3 class="text-xl font-bold text-gray-800">Pergerakan Stok Terbaru</h3>
    </div>
    <div class="p-6">
        @if($recentMovements->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full">
                <thead>
                    <tr class="border-b">
                        <th class="text-left py-3 px-4">Tanggal</th>
                        <th class="text-left py-3 px-4">Produk</th>
                        <th class="text-left py-3 px-4">Tipe</th>
                        <th class="text-left py-3 px-4">Jumlah</th>
                        <th class="text-left py-3 px-4">User</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentMovements as $movement)
                    <tr class="border-b hover:bg-gray-50">
                        <td class="py-3 px-4">{{ $movement->movement_date->format('d/m/Y H:i') }}</td>
                        <td class="py-3 px-4">{{ $movement->product->name }}</td>
                        <td class="py-3 px-4">
                            @if($movement->type === 'in')
                            <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">Masuk</span>
                            @else
                            <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-sm">Keluar</span>
                            @endif
                        </td>
                        <td class="py-3 px-4">{{ $movement->quantity }}</td>
                        <td class="py-3 px-4">{{ $movement->user->name }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <p class="text-gray-500 text-center py-4">Belum ada pergerakan stok.</p>
        @endif
    </div>
</div>
@endsection
