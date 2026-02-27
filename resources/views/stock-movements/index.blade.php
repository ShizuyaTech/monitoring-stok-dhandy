@extends('layouts.sidebar')

@section('title', 'Pergerakan Stok')
@section('page-title', 'Pergerakan Stok')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div class="flex space-x-3">
        <a href="{{ route('stock-movements.export.excel') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded inline-flex items-center">
            <i class="fas fa-file-excel mr-2"></i>Export Excel
        </a>
        <a href="{{ route('stock-movements.export.pdf') }}" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded inline-flex items-center">
            <i class="fas fa-file-pdf mr-2"></i>Export PDF
        </a>
    </div>
    @can('create-stock-movements')
    <a href="{{ route('stock-movements.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded inline-flex items-center">
        <i class="fas fa-plus mr-2"></i>Catat Pergerakan
    </a>
    @endcan
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    @if($movements->count() > 0)
    <div class="overflow-x-auto">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Tanggal</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Produk</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Tipe</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Jumlah</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Catatan</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-700">User</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($movements as $movement)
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
                    <td class="py-3 px-4">{{ $movement->quantity }} {{ $movement->product->unit }}</td>
                    <td class="py-3 px-4">{{ $movement->notes ?? '-' }}</td>
                    <td class="py-3 px-4">{{ $movement->user->name }}</td>
                    <td class="py-3 px-4">
                        @can('delete-products')
                        <form action="{{ route('stock-movements.destroy', $movement) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus pergerakan stok ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-800">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                        @endcan
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-4">
        {{ $movements->links() }}
    </div>
    @else
    <div class="p-6 text-center text-gray-500">
        Belum ada pergerakan stok.
    </div>
    @endif
</div>
@endsection
