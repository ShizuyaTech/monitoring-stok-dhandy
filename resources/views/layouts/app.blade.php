<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Monitoring Stok')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-4">
                    <h1 class="text-2xl font-bold">Monitoring Stok</h1>
                    @auth
                    <div class="hidden md:flex space-x-4">
                        <a href="{{ route('dashboard') }}" class="hover:bg-blue-700 px-3 py-2 rounded">Dashboard</a>
                        @can('view-products')
                        <a href="{{ route('products.index') }}" class="hover:bg-blue-700 px-3 py-2 rounded">Produk</a>
                        @endcan
                        @can('view-categories')
                        <a href="{{ route('categories.index') }}" class="hover:bg-blue-700 px-3 py-2 rounded">Kategori</a>
                        @endcan
                        @can('view-stock-movements')
                        <a href="{{ route('stock-movements.index') }}" class="hover:bg-blue-700 px-3 py-2 rounded">Pergerakan Stok</a>
                        @endcan
                    </div>
                    @endauth
                </div>
                @auth
                <div class="flex items-center space-x-4">
                    <span class="text-sm">{{ auth()->user()->name }} ({{ auth()->user()->getRoleNames()->first() }})</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-red-500 hover:bg-red-600 px-4 py-2 rounded">Logout</button>
                    </form>
                </div>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container mx-auto px-4 py-8">
        @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
        @endif

        @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
        @endif

        @if(session('info'))
        <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded mb-4">
            {{ session('info') }}
        </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-gray-800 text-white text-center py-4 mt-8">
        <p>&copy; 2026 Monitoring Stok. All rights reserved.</p>
    </footer>
</body>
</html>
