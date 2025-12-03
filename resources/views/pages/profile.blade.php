<div x-show="currentPage === 'profile'" x-transition class="space-y-6">
    <!-- Header -->
    <div class="text-center mb-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-2">My Profile</h2>
        <p class="text-gray-600">Manage your account and preferences</p>
    </div>

    <!-- Profile Card -->
    <div class="floating-card bg-white rounded-2xl p-6 text-center">
        <div class="w-24 h-24 bg-gradient-to-r from-green-500 to-blue-600 rounded-full flex items-center justify-center text-white text-2xl font-bold mx-auto mb-4">
            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
        </div>
        <h2 class="text-xl font-bold text-gray-900 mb-1">{{ Auth::user()->name }}</h2>
        <p class="text-gray-500 mb-4">{{ Auth::user()->email }}</p>
        <div class="flex justify-center space-x-3">
            <a href="{{ route('profile.edit') }}" 
               class="bg-green-500 text-white px-6 py-2 rounded-xl font-semibold hover:bg-green-600 transition-colors">
                <i class="fas fa-edit mr-2"></i>Edit Profile
            </a>
            <button class="border border-gray-300 text-gray-700 px-6 py-2 rounded-xl font-semibold hover:bg-gray-50 transition-colors">
                <i class="fas fa-shield-alt mr-2"></i>Verify ID
            </button>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-2 gap-4">
        <div class="floating-card bg-white rounded-2xl p-4 text-center">
            <div class="text-2xl font-bold text-gray-900 mb-1" x-text="loans.length"></div>
            <p class="text-gray-500 text-sm">Total Loans</p>
        </div>
        <div class="floating-card bg-white rounded-2xl p-4 text-center">
            <div class="text-2xl font-bold text-gray-900 mb-1" x-text="formatCurrency(loans.reduce((sum, loan) => sum + loan.amount, 0))"></div>
            <p class="text-gray-500 text-sm">Total Borrowed</p>
        </div>
        <div class="floating-card bg-white rounded-2xl p-4 text-center">
            <div class="text-2xl font-bold text-gray-900 mb-1" x-text="onTimePayments + '%'"></p>
            <p class="text-gray-500 text-sm">On-time Payments</p>
        </div>
        <div class="floating-card bg-white rounded-2xl p-4 text-center">
            <div class="text-2xl font-bold text-gray-900 mb-1" x-text="trustScore"></div>
            <p class="text-gray-500 text-sm">Trust Score</p>
        </div>
    </div>

    <!-- Account Information -->
    <div class="floating-card bg-white rounded-2xl p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Account Information</h3>
        <div class="space-y-4">
            <div class="flex justify-between items-center p-3 bg-gray-50 rounded-xl">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-user text-green-500"></i>
                    <span class="text-gray-700">Member Since</span>
                </div>
                <span class="text-gray-900 font-semibold">2022</span>
            </div>
            <div class="flex justify-between items-center p-3 bg-gray-50 rounded-xl">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-shield-alt text-blue-500"></i>
                    <span class="text-gray-700">Account Status</span>
                </div>
                <span class="bg-green-500 text-white px-3 py-1 rounded-full text-sm font-semibold">Verified</span>
            </div>
            <div class="flex justify-between items-center p-3 bg-gray-50 rounded-xl">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-crown text-yellow-500"></i>
                    <span class="text-gray-700">Membership Tier</span>
                </div>
                <span class="text-gray-900 font-semibold">Premium</span>
            </div>
            <div class="flex justify-between items-center p-3 bg-gray-50 rounded-xl">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-credit-card text-purple-500"></i>
                    <span class="text-gray-700">Loan Limit</span>
                </div>
                <span class="text-gray-900 font-semibold">MWK 8,750,000</span>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="floating-card bg-white rounded-2xl p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Quick Actions</h3>
        <div class="grid grid-cols-2 gap-4">
            <button class="p-4 bg-green-50 rounded-xl text-center hover:bg-green-100 transition-colors">
                <i class="fas fa-download text-green-600 text-xl mb-2"></i>
                <p class="text-sm font-semibold text-gray-900">Statements</p>
            </button>
            <button class="p-4 bg-blue-50 rounded-xl text-center hover:bg-blue-100 transition-colors">
                <i class="fas fa-history text-blue-600 text-xl mb-2"></i>
                <p class="text-sm font-semibold text-gray-900">Activity Log</p>
            </button>
            <button class="p-4 bg-purple-50 rounded-xl text-center hover:bg-purple-100 transition-colors">
                <i class="fas fa-file-contract text-purple-600 text-xl mb-2"></i>
                <p class="text-sm font-semibold text-gray-900">Documents</p>
            </button>
            <button class="p-4 bg-yellow-50 rounded-xl text-center hover:bg-yellow-100 transition-colors">
                <i class="fas fa-question-circle text-yellow-600 text-xl mb-2"></i>
                <p class="text-sm font-semibold text-gray-900">Help</p>
            </button>
        </div>
    </div>
</div>