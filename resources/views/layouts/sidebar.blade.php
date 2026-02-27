<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Monitoring Stok')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .sidebar-link:hover {
            background-color: rgba(59, 130, 246, 0.1);
            border-left: 4px solid #3B82F6;
        }
        .sidebar-link.active {
            background-color: rgba(59, 130, 246, 0.2);
            border-left: 4px solid #3B82F6;
            font-weight: 600;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-64 bg-gradient-to-b from-blue-800 to-blue-900 text-white flex flex-col fixed h-full z-50" id="sidebar">
            <!-- Logo -->
            <div class="p-6 border-b border-blue-700">
                <h1 class="text-2xl font-bold flex items-center">
                    <i class="fas fa-boxes mr-3"></i>
                    <span>Monitoring Stok</span>
                </h1>
            </div>

            <!-- User Info -->
            @auth
            <div class="p-4 bg-blue-700 bg-opacity-50">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="flex-1">
                        <p class="font-semibold text-sm">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-blue-200">{{ ucfirst(auth()->user()->getRoleNames()->first()) }}</p>
                    </div>
                </div>
            </div>
            @endauth

            <!-- Navigation -->
            <nav class="flex-1 overflow-y-auto px-4 py-6 space-y-2">
                <a href="{{ route('dashboard') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt w-5"></i>
                    <span>Dashboard</span>
                </a>

                @can('view-products')
                <a href="{{ route('products.index') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('products.*') ? 'active' : '' }}">
                    <i class="fas fa-box w-5"></i>
                    <span>Produk</span>
                </a>
                @endcan

                @can('view-categories')
                <a href="{{ route('categories.index') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    <i class="fas fa-tags w-5"></i>
                    <span>Kategori</span>
                </a>
                @endcan

                @can('view-stock-movements')
                <a href="{{ route('stock-movements.index') }}" class="sidebar-link flex items-center space-x-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('stock-movements.*') ? 'active' : '' }}">
                    <i class="fas fa-exchange-alt w-5"></i>
                    <span>Pergerakan Stok</span>
                </a>
                @endcan
            </nav>

            <!-- Logout -->
            <div class="p-4 border-t border-blue-700">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center space-x-3 px-4 py-3 rounded-lg hover:bg-red-600 transition">
                        <i class="fas fa-sign-out-alt w-5"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col ml-64">
            <!-- Top Bar -->
            <header class="bg-white shadow-md px-6 py-4 flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <button id="sidebarToggle" class="lg:hidden text-gray-600 hover:text-gray-900">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                    <h2 class="text-2xl font-bold text-gray-800">@yield('page-title', 'Dashboard')</h2>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-600">
                        <i class="far fa-calendar-alt mr-2"></i>
                        {{ now()->format('d M Y') }}
                    </span>
                </div>
            </header>

            <!-- Content Area -->
            <main class="flex-1 overflow-y-auto p-6">
                @if(session('success'))
                <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 rounded shadow-sm flex items-start">
                    <i class="fas fa-check-circle mt-1 mr-3"></i>
                    <span>{{ session('success') }}</span>
                </div>
                @endif

                @if(session('error'))
                <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded shadow-sm flex items-start">
                    <i class="fas fa-exclamation-circle mt-1 mr-3"></i>
                    <span>{{ session('error') }}</span>
                </div>
                @endif

                @if(session('info'))
                <div class="bg-blue-100 border-l-4 border-blue-500 text-blue-700 p-4 mb-4 rounded shadow-sm flex items-start">
                    <i class="fas fa-info-circle mt-1 mr-3"></i>
                    <span>{{ session('info') }}</span>
                </div>
                @endif

                @yield('content')
            </main>

            <!-- Footer -->
            <footer class="bg-white border-t border-gray-200 px-6 py-4">
                <p class="text-center text-gray-600 text-sm">
                    &copy; 2026 Monitoring Stok. All rights reserved.
                </p>
            </footer>
        </div>
    </div>

    <script>
        // Sidebar toggle for mobile
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', () => {
                sidebar.classList.toggle('-translate-x-full');
            });
        }
    </script>
</body>
</html>
