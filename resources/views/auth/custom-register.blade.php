<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - QuickLoan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <style>
        .hero-gradient {
            background: linear-gradient(135deg, #059669 0%, #047857 50%, #1e40af 100%);
        }
        
        .role-card {
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .role-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
        }
        
        .role-card.selected {
            border-color: #059669;
            background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
            transform: scale(1.02);
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex flex-col md:flex-row">
        <!-- Left Side - Branding (Hidden on mobile) -->
        <div class="hidden md:flex md:w-1/2 hero-gradient p-12 flex-col justify-between text-white">
            <div>
                <a href="{{ route('landing') }}" class="flex items-center space-x-2 mb-12">
                    <div class="w-12 h-12 bg-white/20 backdrop-blur-lg rounded-xl flex items-center justify-center">
                        <i class="fas fa-bolt text-white text-xl"></i>
                    </div>
                    <span class="text-2xl font-bold">QuickLoan</span>
                </a>
                
                <h1 class="text-4xl font-bold mb-6">Join QuickLoan Today</h1>
                <p class="text-xl text-green-50 mb-8">Whether you need a loan or want to earn by lending, we've got you covered.</p>
                
                <div class="space-y-4">
                    <div class="flex items-start space-x-3">
                        <i class="fas fa-check-circle text-green-300 text-xl mt-1"></i>
                        <div>
                            <h3 class="font-semibold mb-1">Instant Verification</h3>
                            <p class="text-green-100">Get verified in minutes with our KYC process</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <i class="fas fa-check-circle text-green-300 text-xl mt-1"></i>
                        <div>
                            <h3 class="font-semibold mb-1">Secure Platform</h3>
                            <p class="text-green-100">Bank-level security for all transactions</p>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3">
                        <i class="fas fa-check-circle text-green-300 text-xl mt-1"></i>
                        <div>
                            <h3 class="font-semibold mb-1">Competitive Rates</h3>
                            <p class="text-green-100">Best rates for both borrowers and lenders</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-green-100">
                <p>&copy; 2024 QuickLoan. All rights reserved.</p>
            </div>
        </div>

        <!-- Right Side - Registration Form -->
        <div class="flex-1 flex items-center justify-center p-6 md:p-12">
            <div class="w-full max-w-md" x-data="{ 
                step: 1, 
                role: '', 
                showPassword: false,
                showConfirmPassword: false
            }">
                <!-- Mobile Logo -->
                <div class="md:hidden mb-8 text-center">
                    <a href="{{ route('landing') }}" class="inline-flex items-center space-x-2">
                        <div class="w-10 h-10 bg-gradient-to-br from-green-600 to-blue-600 rounded-xl flex items-center justify-center">
                            <i class="fas fa-bolt text-white"></i>
                        </div>
                        <span class="text-2xl font-bold bg-gradient-to-r from-green-600 to-blue-600 bg-clip-text text-transparent">
                            QuickLoan
                        </span>
                    </a>
                </div>

                <div class="bg-white rounded-2xl shadow-xl p-8">
                    <!-- Step 1: Choose Role -->
                    <div x-show="step === 1" x-transition>
                        <h2 class="text-2xl font-bold text-gray-900 mb-2">Create Account</h2>
                        <p class="text-gray-600 mb-6">Choose how you want to use QuickLoan</p>
                        
                        <div class="space-y-4 mb-6">
                            <div @click="role = 'borrower'" 
                                 class="role-card p-6 border-2 rounded-xl"
                                 :class="role === 'borrower' ? 'selected' : 'border-gray-200'">
                                <div class="flex items-start space-x-4">
                                    <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-hand-holding-usd text-green-600 text-xl"></i>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="font-bold text-gray-900 mb-1">I need a loan</h3>
                                        <p class="text-sm text-gray-600">Borrow money from verified lenders at competitive rates</p>
                                    </div>
                                    <div x-show="role === 'borrower'" class="text-green-600">
                                        <i class="fas fa-check-circle text-2xl"></i>
                                    </div>
                                </div>
                            </div>
                            
                            <div @click="role = 'lender'" 
                                 class="role-card p-6 border-2 rounded-xl"
                                 :class="role === 'lender' ? 'selected' : 'border-gray-200'">
                                <div class="flex items-start space-x-4">
                                    <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center flex-shrink-0">
                                        <i class="fas fa-chart-line text-blue-600 text-xl"></i>
                                    </div>
                                    <div class="flex-1">
                                        <h3 class="font-bold text-gray-900 mb-1">I want to lend</h3>
                                        <p class="text-sm text-gray-600">Earn returns by lending to verified borrowers</p>
                                    </div>
                                    <div x-show="role === 'lender'" class="text-green-600">
                                        <i class="fas fa-check-circle text-2xl"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <button @click="role ? step = 2 : null" 
                                :disabled="!role"
                                :class="role ? 'bg-green-600 hover:bg-green-700' : 'bg-gray-300 cursor-not-allowed'"
                                class="w-full py-3 text-white rounded-xl font-semibold transition-all">
                            Continue
                        </button>
                    </div>

                    <!-- Step 2: Registration Form -->
                    <div x-show="step === 2" x-transition>
                        <button @click="step = 1" class="mb-4 text-gray-600 hover:text-gray-900 flex items-center">
                            <i class="fas fa-arrow-left mr-2"></i> Back
                        </button>
                        
                        <h2 class="text-2xl font-bold text-gray-900 mb-2">
                            <span x-show="role === 'borrower'">Borrower Registration</span>
                            <span x-show="role === 'lender'">Lender Registration</span>
                        </h2>
                        <p class="text-gray-600 mb-6">Fill in your details to get started</p>

                        <form method="POST" action="{{ route('register') }}" class="space-y-4">
                            @csrf
                            
                            <input type="hidden" name="role" x-model="role">
                            
                            <!-- Name -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                                <input type="text" name="name" value="{{ old('name') }}" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                       placeholder="John Doe">
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                                <input type="email" name="email" value="{{ old('email') }}" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                       placeholder="john@example.com">
                                @error('email')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Phone -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Phone Number</label>
                                <input type="tel" name="phone" value="{{ old('phone') }}" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                       placeholder="+265 999 123 456">
                                @error('phone')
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

                            <!-- Confirm Password -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Confirm Password</label>
                                <div class="relative">
                                    <input :type="showConfirmPassword ? 'text' : 'password'" name="password_confirmation" required
                                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent pr-12"
                                           placeholder="••••••••">
                                    <button type="button" @click="showConfirmPassword = !showConfirmPassword"
                                            class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-500">
                                        <i :class="showConfirmPassword ? 'fa-eye-slash' : 'fa-eye'" class="fas"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Terms -->
                            <div class="flex items-start">
                                <input type="checkbox" name="terms" required
                                       class="mt-1 w-4 h-4 text-green-600 border-gray-300 rounded focus:ring-green-500">
                                <label class="ml-2 text-sm text-gray-600">
                                    I agree to the <a href="#" class="text-green-600 hover:underline">Terms of Service</a> and <a href="#" class="text-green-600 hover:underline">Privacy Policy</a>
                                </label>
                            </div>

                            <button type="submit"
                                    class="w-full py-3 bg-green-600 hover:bg-green-700 text-white rounded-xl font-semibold transition-all shadow-lg">
                                Create Account
                            </button>
                        </form>
                    </div>

                    <!-- Sign In Link -->
                    <div class="mt-6 text-center text-sm text-gray-600">
                        Already have an account? 
                        <a href="{{ route('login') }}" class="text-green-600 hover:underline font-semibold">Sign In</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
