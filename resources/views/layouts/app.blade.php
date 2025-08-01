<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Split Bill - Easily track and split expenses with friends">
    <title>Split Bill - {{ $title ?? 'Home' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Typography and Base */
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(to bottom, #f3f4f6, #e5e7eb);
        }

        /* Card Styling */
        .card {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 6px 24px rgba(0, 0, 0, 0.1);
        }

        /* Button Styling */
        .btn-primary {
            background: linear-gradient(to right, #0d9488, #14b8a6);
            border: none;
            border-radius: 8px;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            transition: background 0.3s ease, transform 0.2s ease;
        }
        .btn-primary:hover {
            background: linear-gradient(to right, #0f766e, #10b981);
            transform: scale(1.05);
        }
        .btn-secondary {
            background: #f3f4f6;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
            transition: background 0.3s ease, transform 0.2s ease;
        }
        .btn-secondary:hover {
            background: #e5e7eb;
            transform: scale(1.05);
        }

        /* Input and Label Styling */
        .input-container {
            position: relative;
        }
        .input-container input,
        .input-container select {
            border: 2px solid #d1d5db;
            border-radius: 8px;
            padding: 0.75rem 1rem;
            transition: border-color 0.3s ease, transform 0.3s ease;
            background: #ffffff;
        }
        .input-container input:focus,
        .input-container select:focus {
            border-color: #0d9488;
            outline: none;
            transform: scale(1.02);
            box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.2);
        }
        .input-container label {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #6b7280;
            font-size: 1rem;
            transition: all 0.2s ease;
            pointer-events: none;
            background: transparent;
        }
        .input-container input:focus + label,
        .input-container input:not(:placeholder-shown) + label,
        .input-container select:focus + label,
        .input-container select:not(:placeholder-shown) + label {
            top: -8px;
            left: 10px;
            font-size: 0.75rem;
            color: #0d9488;
            background: #ffffff;
            padding: 0 4px;
        }
        .input-error {
            border-color: #ef4444 !important;
            animation: shake 0.3s ease-in-out;
        }

        /* Animations */
        .error-message {
            animation: fadeIn 0.3s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            20%, 60% { transform: translateX(-4px); }
            40%, 80% { transform: translateX(4px); }
        }

        /* Navigation */
        .nav-link {
            transition: color 0.3s ease, transform 0.2s ease;
        }
        .nav-link:hover, .nav-link:focus {
            color: #14b8a6;
            transform: scale(1.05);
        }
    </style>
</head>
<body class="min-h-screen">
    <header class="bg-gray-900 text-white shadow-lg">
        <nav class="container mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ route('bills.index') }}" class="text-2xl font-bold tracking-tight" aria-label="SplitBill Home">SplitBill</a>
            <button id="menu-toggle" class="md:hidden text-teal-300 hover:text-teal-200 focus:outline-none focus:ring-2 focus:ring-teal-500 rounded p-2" aria-label="Toggle navigation menu" aria-expanded="false">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
            <div id="nav-menu" class="hidden md:flex md:items-center space-x-6">
                <a href="{{ route('bills.create') }}" class="nav-link text-teal-300 hover:text-teal-200 focus:outline-none focus:ring-2 focus:ring-teal-500 rounded px-2 py-1" aria-label="Create a new bill">Create Bill</a>
                @auth
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="nav-link text-teal-300 hover:text-teal-200 focus:outline-none focus:ring-2 focus:ring-teal-500 rounded px-2 py-1" onclick="return confirm('Are you sure you want to log out?')" aria-label="Log out">Logout</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="nav-link text-teal-300 hover:text-teal-200 focus:outline-none focus:ring-2 focus:ring-teal-500 rounded px-2 py-1" aria-label="Log in">Login</a>
                    <a href="{{ route('register') }}" class="nav-link text-teal-300 hover:text-teal-200 focus:outline-none focus:ring-2 focus:ring-teal-500 rounded px-2 py-1" aria-label="Register">Register</a>
                @endauth
            </div>
        </nav>
    </header>
    <main class="container mx-auto px-4 py-8 max-w-7xl">
        @if (session('success'))
            <div class="bg-teal-100 text-teal-800 p-4 rounded-lg mb-8 shadow-md animate-fadeIn" role="alert" aria-live="polite">
                {{ session('success') }}
            </div>
        @endif
        @yield('content')
    </main>
    <script>
        // Mobile menu toggle
        document.getElementById('menu-toggle').addEventListener('click', () => {
            const menu = document.getElementById('nav-menu');
            const isExpanded = menu.classList.toggle('hidden');
            document.getElementById('menu-toggle').setAttribute('aria-expanded', !isExpanded);
        });
    </script>
</body>
</html>
