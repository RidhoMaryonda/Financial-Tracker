<!DOCTYPE html>
<html lang="en" x-data="{ dark: localStorage.getItem('dark') === 'true' }"
      x-init="$watch('dark', val => localStorage.setItem('dark', val))"
      :class="dark ? 'dark' : ''">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Financial Tracker</title>

    <!-- Tailwind -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- AlpineJS for dark mode -->
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <style>
        .floating-btn {
            position: fixed;
            bottom: 25px;
            right: 25px;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: #6366F1;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 28px;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.4);
            cursor: pointer;
        }
        .floating-btn:hover {
            background: #4F46E5;
        }
    </style>
</head>

<body class="bg-gray-100 dark:bg-gray-900 dark:text-white min-h-screen">

    <!-- NAVBAR -->
    <nav class="bg-white dark:bg-gray-800 shadow-md px-6 py-4 flex justify-between items-center">
        <h1 class="text-xl font-semibold">💰 Financial Tracker</h1>

        <div class="flex items-center gap-4">

            <!-- Dark Mode Toggle -->
            <button @click="dark = !dark"
                class="px-3 py-2 text-sm bg-gray-200 dark:bg-gray-700 rounded-md">
                <span x-show="!dark">🌙 Dark</span>
                <span x-show="dark">☀️ Light</span>
            </button>

            <!-- Logout -->
            <a href="/logout" class="px-3 py-2 bg-red-500 hover:bg-red-600 text-white rounded-md">
                Logout
            </a>
        </div>
    </nav>

    <!-- CONTENT WRAPPER -->
    <div class="p-6">
        @yield('content')
    </div>

</body>
</html>
