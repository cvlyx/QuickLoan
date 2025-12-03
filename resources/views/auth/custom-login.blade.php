<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - QuickLoan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <style>
        .hero-gradient {
            background: linear-gradient(135deg, #059669 0%, #047857 50%, #1e40af 100%);
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex flex-col md:flex-row">
        <!-- Left Side - Branding (Hidden on mobile) -->
        <div class="hidden md:flex md:w-1/2 hero-gradient p-12 flex-col justify-between text-white">
            <div>
                <a href="/" class="flex items-center space-x-2 mb-12">
                    <div class="w-12 h-12 bg-white/20 backdrop-blur-lg rounded-xl flex items-center justify-center">
                        <i class="fas fa-bolt text-white text-xl"></i>
                    </div>
                    <span class="text-2xl font-bold">QuickLoan</span>
                </a>
                
                <h1 class="text-4xl font-bold mb-6">Welcome Back!</h1>
                <p class="text-xl text-green-50 mb-8">Sign in to access your account and manage your loans.</p>
                
                <div class="space-y-6">
                    <div class="bg-white/10 backdrop-blur-lg rounded-2xl p-6 border border-white/20">
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-green-100">Active Users</span>
                            <span class="text-2xl font-bold">10,000+</span>
                        </div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-green-100">Loans Funded</span>
                            <span class="text-2xl font-bold">MWK 100M+</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-green-100">Success Rate</span>
                            <span class="text-2xl font-bold">98%</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-green-100">
                <p>&copy; 2024 QuickLoan. All rights reserved.</p>
            </div>
        </div>

        <!-- Right Side - Login Form -->
        <div class="flex-1 flex items-center justify-center p-6 md:p-12">
            <div class="w-full max-w-md" x-data="{ showPassword: false }">
                <!-- Mobile Logo -->
                <div class="md:hidden mb-8 text-center">
                    <a href="/" class="inline-flex items-center space-x-2">
                        <div class="w-10 h-10 bg-gradient-to-br from-green-600 to-blue-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-bolt text-white"></i>
                        </div>
                        <span class="text-2xl font-bold bg-gradient-to-r from-green-600 to-blue-600 bg-clip-text text-transparent">
                            QuickLoan
                        </span>
                    </a>
                </div>

                <div class="bg-white rounded-2xl shadow-xl p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">Sign In</h2>
                    <p class="text-gray-600 mb-6">Welcome back! Please enter your details.</p>

                    <!-- Session Status -->
                    @if (session('status'))
                        <div class="mb-4 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl">
                            {{ session('status') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" class="space-y-4">
                        @csrf
                        
                        <!-- Email -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                   placeholder="john@example.com">
                            @error('email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                            <div class="relative">
                                <input :type="showPassword ? 'text' : 'password'" name="password" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent pr-12"
                                       placeholder="••••••••">
                                <button type="button" @click="showPassword = !showPassword"
                                        class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500">
                                    <i :class="showPassword ? 'fa-eye-slash' : 'fa-eye'" class="fas"></i>
                                </button>
                            </div>
                            @error('password')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Remember Me & Forgot Password -->
                        <div class="flex items-center justify-between">
                            <label class="flex items-center">
                                <input type="checkbox" name="remember"
                                       class="w-4 h-4 text-green-600 border-gray-300 rounded focus:ring-green-500">
                                <span class="ml-2 text-sm text-gray-600">Remember me</span>
                            </label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-sm text-green-600 hover:underline">
                                    Forgot password?
                                </a>
                            @endif
                        </div>

                        <button type="submit"
                                class="w-full py-3 bg-green-600 hover:bg-green-700 text-white rounded-xl font-semibold transition-all shadow-lg">
                            Sign In
                        </button>
                    </form>

                    <!-- Divider -->
                    <div class="my-6 flex items-center">
                        <div class="flex-1 border-t border-gray-300"></div>
                        <span class="px-4 text-sm text-gray-500">OR</span>
                        <div class="flex-1 border-t border-gray-300"></div>
                    </div>

                    <!-- Social Login (Optional) -->
                    <div class="space-y-3">
                        <button class="w-full py-3 border-2 border-gray-300 rounded-xl font-semibold text-gray-700 hover:bg-gray-50 transition-all flex items-center justify-center">
                            <i class="fab fa-google mr-2 text-red-500"></i>
                            Continue with Google
                        </button>
                    </div>

                    <!-- Sign Up Link -->
                    <div class="mt-6 text-center text-sm text-gray-600">
                        Don't have an account? 
                        <a href="{{ route('register') }}" class="text-green-600 hover:underline font-semibold">Sign Up</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
