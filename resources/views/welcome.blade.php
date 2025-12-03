<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>QuickLoan - Instant Loans</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gradient-to-br from-green-400 to-blue-500">
            <!-- Navigation -->
            <nav class="bg-white border-b border-gray-100">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between h-16">
                        <div class="flex">
                            <!-- Logo -->
                            <div class="shrink-0 flex items-center">
                                <a href="{{ route('dashboard') }}" class="text-2xl font-bold text-gray-900">
                                    💰 QuickLoan
                                </a>
                            </div>
                        </div>

                        <div class="hidden sm:flex sm:items-center sm:ml-6">
                            @auth
                                <a href="{{ route('dashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="text-sm text-gray-700 underline">Log in</a>

                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="ml-4 text-sm text-gray-700 underline">Register</a>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            </nav>

            <!-- Page Content -->
            <main>
                <div class="py-12">
                    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            <div class="p-6 text-gray-900">
                                <div class="text-center">
                                    <h1 class="text-4xl font-bold text-gray-900 mb-4">Welcome to QuickLoan!</h1>
                                    <p class="text-lg text-gray-600 mb-8">Get instant loans with just a few taps</p>
                                    
                                    <div class="grid md:grid-cols-3 gap-6 mb-8">
                                        <div class="bg-green-50 p-6 rounded-lg">
                                            <div class="text-2xl mb-2">🚀</div>
                                            <h3 class="font-semibold mb-2">Instant Approval</h3>
                                            <p class="text-sm text-gray-600">Get loan decisions in minutes</p>
                                        </div>
                                        <div class="bg-blue-50 p-6 rounded-lg">
                                            <div class="text-2xl mb-2">💳</div>
                                            <h3 class="font-semibold mb-2">Flexible Repayment</h3>
                                            <p class="text-sm text-gray-600">Choose terms that work for you</p>
                                        </div>
                                        <div class="bg-purple-50 p-6 rounded-lg">
                                            <div class="text-2xl mb-2">🛡️</div>
                                            <h3 class="font-semibold mb-2">Secure & Safe</h3>
                                            <p class="text-sm text-gray-600">Your data is protected</p>
                                        </div>
                                    </div>

                                    @auth
                                        <a href="{{ route('app') }}" 
                                           class="inline-flex items-center px-6 py-3 bg-green-600 border border-transparent rounded-md font-semibold text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition ease-in-out duration-150">
                                            Go to QuickLoan App
                                        </a>
                                    @else
                                        <div class="space-x-4">
                                            <a href="{{ route('login') }}" 
                                               class="inline-flex items-center px-6 py-3 bg-green-600 border border-transparent rounded-md font-semibold text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition ease-in-out duration-150">
                                                Sign In
                                            </a>
                                            <a href="{{ route('register') }}" 
                                               class="inline-flex items-center px-6 py-3 border border-green-600 rounded-md font-semibold text-green-600 hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition ease-in-out duration-150">
                                                Get Started
                                            </a>
                                        </div>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </body>
</html>