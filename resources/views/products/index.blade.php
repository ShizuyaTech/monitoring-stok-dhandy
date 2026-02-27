@extends('layouts.sidebar')

@section('title', 'Daftar Produk')
@section('page-title', 'Daftar Produk')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div class="flex space-x-3">
        <a href="{{ route('products.export.excel') }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded inline-flex items-center">
            <i class="fas fa-file-excel mr-2"></i>Export Excel
        </a>
        <a href="{{ route('products.export.pdf') }}" class="bg-red-600 hover:bg-red-700 text-white font-bold py-2 px-4 rounded inline-flex items-center">
            <i class="fas fa-file-pdf mr-2"></i>Export PDF
        </a>
    </div>
    @can('create-products')
    <a href="{{ route('products.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded inline-flex items-center">
        <i class="fas fa-plus mr-2"></i>Tambah Produk
    </a>
    @endcan
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    @if($products->count() > 0)
    <div class="overflow-x-auto">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Kode</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Nama</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Kategori</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Stok</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Harga</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Status</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr class="border-b hover:bg-gray-50">
                    <td class="py-3 px-4">{{ $product->code }}</td>
                    <td class="py-3 px-4 font-medium">{{ $product->name }}</td>
                    <td class="py-3 px-4">{{ $product->category->name }}</td>
                    <td class="py-3 px-4">{{ $product->stock }} {{ $product->unit }}</td>
                    <td class="py-3 px-4">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td class="py-3 px-4">
                        @if($product->isLowStock())
                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-sm">Stok Menipis</span>
                        @else
                        <span class="bg-green-100 text-green-800 px-2 py-1 rounded text-sm">Normal</span>
                        @endif
                    </td>
                    <td class="py-3 px-4">
                        <div class="flex space-x-2">
                            <a href="{{ route('products.show', $product) }}" class="text-blue-600 hover:text-blue-800">
                                <i class="fas fa-eye"></i>
                            </a>
                            @can('edit-products')
                            <a href="{{ route('products.edit', $product) }}" class="text-yellow-600 hover:text-yellow-800">
                                <i class="fas fa-edit"></i>
                            </a>
                            @endcan
                            @can('delete-products')
                            <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600 hover:text-red-800">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            @endcan
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="p-4">
        {{ $products->links() }}
    </div>
    @else
    <div class="p-6 text-center text-gray-500">
        Belum ada produk. Silakan tambah produk baru.
    </div>
    @endif
</div>
@endsection
