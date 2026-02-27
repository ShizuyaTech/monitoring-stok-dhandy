@extends('layouts.sidebar')

@section('title', 'Daftar Kategori')
@section('page-title', 'Daftar Kategori')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-3xl font-bold text-gray-800">Daftar Kategori</h2>
    @can('create-categories')
    <a href="{{ route('categories.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
        <i class="fas fa-plus mr-2"></i>Tambah Kategori
    </a>
    @endcan
</div>

<div class="bg-white rounded-lg shadow overflow-hidden">
    @if($categories->count() > 0)
    <div class="overflow-x-auto">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Nama</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Deskripsi</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Jumlah Produk</th>
                    <th class="text-left py-3 px-4 font-semibold text-gray-700">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $category)
                <tr class="border-b hover:bg-gray-50">
                    <td class="py-3 px-4 font-medium">{{ $category->name }}</td>
                    <td class="py-3 px-4">{{ $category->description ?? '-' }}</td>
                    <td class="py-3 px-4">{{ $category->products_count }}</td>
                    <td class="py-3 px-4">
                        <div class="flex space-x-2">
                            @can('edit-categories')
                            <a href="{{ route('categories.edit', $category) }}" class="text-yellow-600 hover:text-yellow-800">
                                <i class="fas fa-edit"></i>
                            </a>
                            @endcan
                            @can('delete-categories')
                            <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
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
        {{ $categories->links() }}
    </div>
    @else
    <div class="p-6 text-center text-gray-500">
        Belum ada kategori. Silakan tambah kategori baru.
    </div>
    @endif
</div>
@endsection
