<!doctype html>
<html lang="id" class="antialiased">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>@yield('title','Financial Tracker')</title>

  <!-- Tailwind Play CDN (no build) -->
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* small helper for floating FAB shadow in dark mode */
    .fab-shadow { box-shadow: 0 8px 24px rgba(15,23,42,0.2); }
  </style>
</head>
<body class="bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 transition-colors duration-200">
  <!-- NAVBAR -->
  <nav class="bg-white dark:bg-gray-800 border-b dark:border-gray-700">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between h-16">
        <div class="flex items-center space-x-4">
          <a href="{{ url('/') }}" class="text-2xl font-semibold text-indigo-600 dark:text-indigo-400">Financial Tracker</a>
        </div>

        <div class="flex items-center space-x-4">
          @auth
            <a href="{{ route('dashboard') }}" class="text-sm hover:underline">Dashboard</a>
            <a href="{{ route('transactions.index') }}" class="text-sm hover:underline">Transactions</a>
            <a href="{{ route('categories.index') }}" class="text-sm hover:underline">Categories</a>
            <a href="{{ route('logout') }}" class="text-sm hover:underline">Logout</a>
          @endauth

          @guest
            <a href="{{ route('login') }}" class="text-sm hover:underline">Login</a>
            <a href="{{ route('register') }}" class="text-sm hover:underline">Register</a>
          @endguest

          <!-- dark mode toggle -->
          <button id="themeToggle" aria-label="Toggle dark mode" class="ml-3 px-3 py-1 rounded bg-gray-100 dark:bg-gray-700">
            🌙
          </button>
        </div>
      </div>
    </div>
  </nav>

  <!-- PAGE -->
  <main class="max-w-7xl mx-auto p-6">
    @if(session('success'))
      <div class="mb-4 p-3 rounded bg-green-50 text-green-800 border border-green-100">
        {{ session('success') }}
      </div>
    @endif

    @if(session('error'))
      <div class="mb-4 p-3 rounded bg-red-50 text-red-800 border border-red-100">
        {{ session('error') }}
      </div>
    @endif

    @yield('content')
  </main>

  <!-- Floating Action Button (if needed) -->
  @yield('fab')

  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <script>
    // dark mode toggle
    const themeToggle = document.getElementById('themeToggle');
    const root = document.documentElement;
    // load saved theme
    if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
      root.classList.add('dark');
    }
    themeToggle?.addEventListener('click', () => {
      root.classList.toggle('dark');
      localStorage.theme = root.classList.contains('dark') ? 'dark' : 'light';
    });
  </script>

  @stack('scripts')
</body>
</html>
