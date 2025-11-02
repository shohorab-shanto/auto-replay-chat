<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }} — Admin</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100 flex">
            <!-- Sidebar -->
            <aside class="w-64 bg-white border-r border-gray-200 hidden md:flex md:flex-col">
                <div class="h-16 flex items-center px-6 border-b">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                        <x-application-logo class="h-8 w-8 fill-current text-gray-800" />
                        <span class="font-semibold text-gray-800">Admin Panel</span>
                    </a>
                </div>
                <nav class="flex-1 px-3 py-4 space-y-1">
                    <a href="{{ route('admin.chats.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-md {{ request()->routeIs('admin.chats.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-50' }}">
                        <!-- Message icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
                            <path d="M1.5 4.5A2.5 2.5 0 014 2h12a2.5 2.5 0 012.5 2.5v9A2.5 2.5 0 0116 16H8.586a2 2 0 00-1.414.586L4.293 19.464A.75.75 0 013 18.93V16A2.5 2.5 0 01.5 13.5v-9z" />
                        </svg>
                        <span>Chats</span>
                    </a>
                    <a href="{{ route('admin.rules.index') }}" class="flex items-center gap-3 px-3 py-2 rounded-md {{ request()->routeIs('admin.rules.*') ? 'bg-indigo-50 text-indigo-700' : 'text-gray-700 hover:bg-gray-50' }}">
                        <!-- Rules icon -->
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
                            <path d="M11 2a1 1 0 011 1v6h6a1 1 0 010 2h-6v6a1 1 0 01-2 0v-6H4a1 1 0 010-2h6V3a1 1 0 011-1z" />
                        </svg>
                        <span>Rules</span>
                    </a>
                </nav>
                <div class="px-3 py-4 border-t">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="w-full flex items-center gap-3 px-3 py-2 rounded-md text-gray-700 hover:bg-gray-50">
                            <!-- Logout icon -->
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
                                <path d="M16 12a1 1 0 01-1 1H9.414l1.293 1.293a1 1 0 01-1.414 1.414l-3-3a1 1 0 010-1.414l3-3a1 1 0 011.414 1.414L9.414 11H15a1 1 0 011 1z" />
                                <path d="M5 4a2 2 0 00-2 2v12a2 2 0 002 2h5a1 1 0 100-2H5V6h5a1 1 0 100-2H5z" />
                            </svg>
                            <span>Log Out</span>
                        </button>
                    </form>
                </div>
            </aside>

            <!-- Main content -->
            <div class="flex-1 flex flex-col">
                <!-- Top bar -->
                <header class="bg-white border-b">
                    <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8 flex items-center justify-between">
                        <div>
                            @isset($header)
                                <div class="text-lg font-semibold text-gray-800">{{ $header }}</div>
                            @endisset
                        </div>
                        <!-- Mobile Navigation -->
                        <div class="md:hidden flex items-center">
                            <div x-data="{ open: false }" class="relative">
                                <button @click="open = !open" class="flex items-center p-2 rounded-md text-gray-700 hover:bg-gray-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                                    </svg>
                                </button>
                                <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                                    <a href="{{ route('admin.chats.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Chats</a>
                                    <a href="{{ route('admin.rules.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Rules</a>
                                    <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Dashboard</a>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button class="w-full text-left block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Log Out</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="hidden md:flex items-center gap-3">
                            <div class="text-sm text-gray-600">{{ Auth::user()->name }}</div>
                        </div>
                    </div>
                </header>

                <main>
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>