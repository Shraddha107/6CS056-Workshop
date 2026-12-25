<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>@yield('title', 'Training Institute')</title>
</head>
<body class="min-h-screen flex flex-col bg-gray-50 text-gray-900">
    <nav class="bg-gray-900 text-white">
        <div class="max-w-6xl mx-auto px-4 py-3 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-3">
            <a href="{{ route('courses.index') }}" class="text-lg font-semibold tracking-tight hover:text-gray-200">
                Training Institute
            </a>

            <div class="flex flex-wrap items-center justify-center gap-2 md:gap-4 text-sm">
                @guest
                    <a
                        href="{{ route('register') }}"
                        class="px-3 py-1.5 rounded-md hover:bg-gray-800 {{ request()->routeIs('register') ? 'bg-gray-800 font-semibold text-white' : 'text-gray-200' }}"
                    >
                        Register
                    </a>
                    <a
                        href="{{ route('login') }}"
                        class="px-3 py-1.5 rounded-md hover:bg-gray-800 {{ request()->routeIs('login') ? 'bg-gray-800 font-semibold text-white' : 'text-gray-200' }}"
                    >
                        Login
                    </a>
                @endguest

                @auth
                    <a
                        href="{{ route('students.index') }}"
                        class="px-3 py-1.5 rounded-md hover:bg-gray-800 {{ request()->routeIs('students.*') ? 'bg-gray-800 font-semibold text-white' : 'text-gray-200' }}"
                    >
                        Students
                    </a>
                    <a
                        href="{{ route('courses.index') }}"
                        class="px-3 py-1.5 rounded-md hover:bg-gray-800 {{ request()->routeIs('courses.*') ? 'bg-gray-800 font-semibold text-white' : 'text-gray-200' }}"
                    >
                        Courses
                    </a>

                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button
                            type="submit"
                            class="px-3 py-1.5 rounded-md text-gray-200 hover:bg-gray-800 hover:text-white cursor-pointer"
                        >
                            Log Out
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    <main class="flex-1 w-full max-w-6xl mx-auto px-4 py-6 sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-6 rounded-md border border-green-300 bg-green-50 px-4 py-3 text-sm text-green-800">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-white border-t border-gray-200 text-gray-500 text-sm">
        <div class="max-w-6xl mx-auto px-4 py-4 sm:px-6 lg:px-8 text-center">
            Training Institute Management System
        </div>
    </footer>
</body>
</html>