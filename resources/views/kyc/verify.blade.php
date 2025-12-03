<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KYC Verification - QuickLoan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <style>
        .hero-gradient {
            background: linear-gradient(135deg, #059669 0%, #047857 50%, #1e40af 100%);
        }
        
        .upload-area {
            border: 2px dashed #d1d5db;
            transition: all 0.3s ease;
        }
        
        .upload-area:hover {
            border-color: #059669;
            background: #f0fdf4;
        }
        
        .upload-area.dragover {
            border-color: #059669;
            background: #d1fae5;
        }
    </style>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen py-12 px-4" x-data="{ 
        step: 1, 
        idPreview: null, 
        selfiePreview: null,
        cameraActive: false,
        videoStream: null
    }">
        <div class="max-w-3xl mx-auto">
            <!-- Header -->
            <div class="text-center mb-8">
                <div class="inline-flex items-center space-x-2 mb-4">
                    <div class="w-12 h-12 bg-gradient-to-br from-green-600 to-blue-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-bolt text-white text-xl"></i>
                    </div>
                    <span class="text-2xl font-bold bg-gradient-to-r from-green-600 to-blue-600 bg-clip-text text-transparent">
                        QuickLoan
                    </span>
                </div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Identity Verification</h1>
                <p class="text-gray-600">Complete your KYC to start using QuickLoan</p>
            </div>

            <!-- Progress Steps -->
            <div class="mb-8">
                <div class="flex items-center justify-center space-x-4">
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold"
                             :class="step >= 1 ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-600'">
                            <i class="fas fa-id-card"></i>
                        </div>
                        <span class="ml-2 text-sm font-medium" :class="step >= 1 ? 'text-green-600' : 'text-gray-600'">ID Document</span>
                    </div>
                    <div class="w-16 h-1 rounded" :class="step >= 2 ? 'bg-green-600' : 'bg-gray-200'"></div>
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold"
                             :class="step >= 2 ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-600'">
                            <i class="fas fa-camera"></i>
                        </div>
                        <span class="ml-2 text-sm font-medium" :class="step >= 2 ? 'text-green-600' : 'text-gray-600'">Selfie</span>
                    </div>
                    <div class="w-16 h-1 rounded" :class="step >= 3 ? 'bg-green-600' : 'bg-gray-200'"></div>
                    <div class="flex items-center">
                        <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold"
                             :class="step >= 3 ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-600'">
                            <i class="fas fa-check"></i>
                        </div>
                        <span class="ml-2 text-sm font-medium" :class="step >= 3 ? 'text-green-600' : 'text-gray-600'">Details</span>
                    </div>
                </div>
            </div>

            <form method="POST" action="{{ route('kyc.submit') }}" enctype="multipart/form-data">
                @csrf
                
                <div class="bg-white rounded-2xl shadow-xl p-8">
                    <!-- Step 1: ID Document -->
                    <div x-show="step === 1" x-transition>
                        <h2 class="text-2xl font-bold text-gray-900 mb-4">Upload ID Document</h2>
                        <p class="text-gray-600 mb-6">Please upload a clear photo of your National ID, Passport, or Driver's License</p>

                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">ID Type</label>
                            <select name="id_type" required
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                <option value="">Select ID Type</option>
                                <option value="national_id">National ID</option>
                                <option value="passport">Passport</option>
                                <option value="drivers_license">Driver's License</option>
                            </select>
                            @error('id_type')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">ID Number</label>
                            <input type="text" name="id_number" required
                                   class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                   placeholder="Enter your ID number">
                            @error('id_number')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Upload ID Document</label>
                            <div class="upload-area rounded-xl p-8 text-center cursor-pointer"
                                 @click="$refs.idInput.click()">
                                <div x-show="!idPreview">
                                    <i class="fas fa-cloud-upload-alt text-4xl text-gray-400 mb-3"></i>
                                    <p class="text-gray-600 mb-2">Click to upload or drag and drop</p>
                                    <p class="text-sm text-gray-500">PNG, JPG up to 5MB</p>
                                </div>
                                <div x-show="idPreview" class="relative">
                                    <img :src="idPreview" class="max-h-64 mx-auto rounded-lg">
                                    <button type="button" @click.stop="idPreview = null; $refs.idInput.value = ''"
                                            class="absolute top-2 right-2 bg-red-500 text-white rounded-full w-8 h-8 flex items-center justify-center">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                            <input type="file" name="id_document" x-ref="idInput" accept="image/*" required
                                   class="hidden"
                                   @change="const file = $event.target.files[0]; if(file) { const reader = new FileReader(); reader.onload = (e) => idPreview = e.target.result; reader.readAsDataURL(file); }">
                            @error('id_document')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="button" @click="step = 2"
                                class="w-full py-3 bg-green-600 hover:bg-green-700 text-white rounded-xl font-semibold transition-all">
                            Continue
                        </button>
                    </div>

                    <!-- Step 2: Selfie -->
                    <div x-show="step === 2" x-transition>
                        <button type="button" @click="step = 1" class="mb-4 text-gray-600 hover:text-gray-900 flex items-center">
                            <i class="fas fa-arrow-left mr-2"></i> Back
                        </button>

                        <h2 class="text-2xl font-bold text-gray-900 mb-4">Take a Selfie</h2>
                        <p class="text-gray-600 mb-6">Please take a clear photo of your face for verification</p>

                        <div class="mb-6">
                            <div class="upload-area rounded-xl p-8 text-center cursor-pointer"
                                 @click="$refs.selfieInput.click()">
                                <div x-show="!selfiePreview">
                                    <i class="fas fa-camera text-4xl text-gray-400 mb-3"></i>
                                    <p class="text-gray-600 mb-2">Click to upload or take a photo</p>
                                    <p class="text-sm text-gray-500">Make sure your face is clearly visible</p>
                                </div>
                                <div x-show="selfiePreview" class="relative">
                                    <img :src="selfiePreview" class="max-h-64 mx-auto rounded-lg">
                                    <button type="button" @click.stop="selfiePreview = null; $refs.selfieInput.value = ''"
                                            class="absolute top-2 right-2 bg-red-500 text-white rounded-full w-8 h-8 flex items-center justify-center">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            </div>
                            <input type="file" name="selfie" x-ref="selfieInput" accept="image/*" capture="user" required
                                   class="hidden"
                                   @change="const file = $event.target.files[0]; if(file) { const reader = new FileReader(); reader.onload = (e) => selfiePreview = e.target.result; reader.readAsDataURL(file); }">
                            @error('selfie')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="button" @click="step = 3"
                                class="w-full py-3 bg-green-600 hover:bg-green-700 text-white rounded-xl font-semibold transition-all">
                            Continue
                        </button>
                    </div>

                    <!-- Step 3: Additional Details -->
                    <div x-show="step === 3" x-transition>
                        <button type="button" @click="step = 2" class="mb-4 text-gray-600 hover:text-gray-900 flex items-center">
                            <i class="fas fa-arrow-left mr-2"></i> Back
                        </button>

                        <h2 class="text-2xl font-bold text-gray-900 mb-4">Additional Details</h2>
                        <p class="text-gray-600 mb-6">Please provide some additional information</p>

                        <div class="space-y-4 mb-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Date of Birth</label>
                                <input type="date" name="date_of_birth" required
                                       class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent">
                                @error('date_of_birth')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Residential Address</label>
                                <textarea name="address" rows="3" required
                                          class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                          placeholder="Enter your full address"></textarea>
                                @error('address')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 mb-6">
                            <div class="flex items-start">
                                <i class="fas fa-info-circle text-blue-600 mt-1 mr-3"></i>
                                <div class="text-sm text-blue-800">
                                    <p class="font-semibold mb-1">Why do we need this?</p>
                                    <p>We verify all users to ensure a safe and secure lending platform. Your information is encrypted and protected.</p>
                                </div>
                            </div>
                        </div>

                        <button type="submit"
                                class="w-full py-3 bg-green-600 hover:bg-green-700 text-white rounded-xl font-semibold transition-all shadow-lg">
                            <i class="fas fa-check mr-2"></i>Submit Verification
                        </button>
                    </div>
                </div>
            </form>

            <!-- Skip for Demo -->
            <div class="mt-6 text-center">
                <a href="{{ route('kyc.skip') }}" class="text-sm text-gray-600 hover:text-gray-900">
                    Skip for now (Demo only)
                </a>
            </div>
        </div>
    </div>
</body>
</html>
