<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin') — Library Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    @stack('head')
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">

    {{-- ── Sidebar ── --}}
    <aside class="w-72 bg-slate-900 text-white shadow-2xl flex flex-col flex-shrink-0">

        {{-- Logo --}}
        <div class="flex items-center gap-3 px-8 py-6 border-b border-slate-700">
            <div class="bg-blue-600 w-12 h-12 rounded-xl flex items-center justify-center text-xl text-white">
                    <i class="fas fa-book-open"></i>
                </div>
            <div>
                <h1 class="text-xl font-bold">Library</h1>
                <p class="text-gray-400 text-sm">Management System</p>
            </div>
        </div>

        {{-- Navigation --}}
        <nav class="mt-6 flex-1 overflow-y-auto">
            <p class="px-8 text-xs uppercase tracking-widest text-gray-500 mb-2">Main Menu</p>

            @php
                $navLinks = [
                    ['route' => 'admin.dashboard', 'icon' => 'fa-house',           'label' => 'Dashboard',     'match' => 'admin.dashboard'],
                    ['route' => 'books.index',     'icon' => 'fa-book',            'label' => 'Books',         'match' => 'books.*'],
                    ['route' => 'authors.index',   'icon' => 'fa-pen-nib',         'label' => 'Authors',       'match' => 'authors.*'],
                    ['route' => 'categories.index','icon' => 'fa-tag',             'label' => 'Categories',    'match' => 'categories.*'],
                    ['route' => 'users.index',     'icon' => 'fa-users',           'label' => 'Users',         'match' => 'users.*'],
                    ['route' => 'issue.create',    'icon' => 'fa-inbox',           'label' => 'Book Requests', 'match' => 'issue.create'],
                    ['route' => 'issued.index',    'icon' => 'fa-clipboard-list',  'label' => 'Issued Books',  'match' => 'issued.index'],
                    ['route' => 'due.books',       'icon' => 'fa-clock',           'label' => 'Due Books',     'match' => 'due.books'],
                    ['route' => 'returned.books',  'icon' => 'fa-rotate-left',     'label' => 'Returned Books','match' => 'returned.books'],
                ];
            @endphp

            @foreach($navLinks as $link)
                <a href="{{ route($link['route']) }}"
                   class="flex items-center gap-4 px-8 py-3 transition-colors
                          {{ request()->routeIs($link['match'])
                             ? 'bg-blue-600 text-white font-semibold'
                             : 'text-gray-300 hover:bg-slate-800 hover:text-white' }}">
                    <i class="fas {{ $link['icon'] }} w-5 text-center"></i>
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        {{-- Logout --}}
        <div class="px-4 py-6">
            <a href="{{ route('admin.logout') }}"
               class="flex items-center justify-center gap-2 w-full bg-gradient-to-r from-red-500 to-red-700
                      text-white font-semibold py-3 rounded-xl shadow-lg
                      hover:from-red-600 hover:to-red-800 transition duration-200">
                <i class="fas fa-right-from-bracket"></i> <span>Logout</span>
            </a>
        </div>
    </aside>

    {{-- ── Main Area ── --}}
    <div class="flex-1 flex flex-col min-w-0">

        {{-- Top Navbar --}}
        <header class="bg-white shadow px-10 py-5 flex justify-between items-center flex-shrink-0">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">@yield('page-title', 'Dashboard')</h1>
                <p class="text-gray-500 text-sm mt-0.5">@yield('page-subtitle', '')</p>
            </div>
            <div class="flex items-center gap-3">
                <div class="text-right">
                    <p class="font-bold text-gray-800">{{ session('admin_name', 'Admin') }}</p>
                    <p class="text-sm text-gray-500">Administrator</p>
                </div>
                <div class="w-11 h-11 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-lg">
                    {{ strtoupper(substr(session('admin_name', 'A'), 0, 1)) }}
                </div>
            </div>
        </header>

        {{-- Flash Messages --}}
        @if(session('success') || session('error') || $errors->any())
        <div class="px-8 pt-4 space-y-2">
            @if(session('success'))
            <div class="flex items-center justify-between bg-green-50 border border-green-300 text-green-800 px-4 py-3 rounded-lg">
                <span><i class="fas fa-circle-check mr-1"></i>{{ session('success') }}</span>
                <button onclick="this.parentElement.remove()" class="text-green-500 font-bold text-xl leading-none ml-4">&times;</button>
            </div>
            @endif
            @if(session('error'))
            <div class="flex items-center justify-between bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-lg">
                <span><i class="fas fa-circle-exclamation mr-1"></i>{{ session('error') }}</span>
                <button onclick="this.parentElement.remove()" class="text-red-500 font-bold text-xl leading-none ml-4">&times;</button>
            </div>
            @endif
            @if($errors->any())
            <div class="bg-red-50 border border-red-300 text-red-800 px-4 py-3 rounded-lg">
                <ul class="list-disc list-inside space-y-1 text-sm">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
        </div>
        @endif

        {{-- Page Content --}}
        <main class="flex-1 p-8 overflow-auto">
            @yield('content')
        </main>

        {{-- Footer --}}
        <footer class="bg-white border-t px-8 py-4 flex justify-between items-center flex-shrink-0">
            <p class="text-gray-500 text-sm">© {{ date('Y') }} Library Management System</p>
            <span id="lms-clock" class="text-gray-500 text-sm"></span>
        </footer>
    </div>
</div>

<script>
    (function tick() {
        const el = document.getElementById('lms-clock');
        if (el) el.textContent = new Date().toLocaleDateString() + ' | ' + new Date().toLocaleTimeString();
        setTimeout(tick, 1000);
    })();
</script>
@stack('scripts')
</body>
</html>
