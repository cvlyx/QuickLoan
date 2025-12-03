<div x-show="currentPage === 'rewards'" x-transition class="space-y-6">
    <!-- Header -->
    <div class="text-center mb-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Rewards & Benefits</h2>
        <p class="text-gray-600">Earn points and unlock exclusive benefits</p>
    </div>

    <!-- Points Balance -->
    <div class="floating-card bg-gradient-to-r from-yellow-500 to-yellow-600 text-white rounded-2xl p-6 text-center">
        <div class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-gem text-2xl"></i>
        </div>
        <h3 class="text-4xl font-bold mb-2" x-text="rewardsPoints"></h3>
        <p class="text-yellow-100">Rewards Points</p>
        <div class="mt-4 bg-white/20 rounded-full h-2">
            <div class="bg-white h-2 rounded-full" style="width: 65%"></div>
        </div>
        <p class="text-yellow-100 text-sm mt-2">65% to next level</p>
    </div>

    <!-- Available Rewards -->
    <div class="floating-card bg-white rounded-2xl p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Available Rewards</h3>
        <div class="space-y-4">
            <div class="flex items-center justify-between p-4 bg-green-50 rounded-xl">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-green-500 rounded-xl flex items-center justify-center text-white">
                        <i class="fas fa-percentage"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900">Interest Rate Discount</h4>
                        <p class="text-gray-600 text-sm">Get 0.5% off on your next loan</p>
                    </div>
                </div>
                <div class="text-right">
                    <span class="bg-green-500 text-white px-3 py-1 rounded-full text-sm font-semibold">500 pts</span>
                </div>
            </div>
            
            <div class="flex items-center justify-between p-4 bg-blue-50 rounded-xl">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-blue-500 rounded-xl flex items-center justify-center text-white">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900">Extended Due Date</h4>
                        <p class="text-gray-600 text-sm">+7 days extension on repayment</p>
                    </div>
                </div>
                <div class="text-right">
                    <span class="bg-blue-500 text-white px-3 py-1 rounded-full text-sm font-semibold">300 pts</span>
                </div>
            </div>
            
            <div class="flex items-center justify-between p-4 bg-purple-50 rounded-xl">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-purple-500 rounded-xl flex items-center justify-center text-white">
                        <i class="fas fa-times-circle"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900">Fee Waiver</h4>
                        <p class="text-gray-600 text-sm">Waive processing fee once</p>
                    </div>
                </div>
                <div class="text-right">
                    <span class="bg-purple-500 text-white px-3 py-1 rounded-full text-sm font-semibold">750 pts</span>
                </div>
            </div>
        </div>
    </div>

    <!-- How to Earn Points -->
    <div class="floating-card bg-white rounded-2xl p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4">How to Earn Points</h3>
        <div class="space-y-3">
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-check-circle text-green-500"></i>
                    <span class="text-gray-700">On-time payment</span>
                </div>
                <span class="text-green-600 font-semibold">+25 pts</span>
            </div>
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-rocket text-blue-500"></i>
                    <span class="text-gray-700">Apply for a loan</span>
                </div>
                <span class="text-blue-600 font-semibold">+50 pts</span>
            </div>
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-user-plus text-purple-500"></i>
                    <span class="text-gray-700">Refer a friend</span>
                </div>
                <span class="text-purple-600 font-semibold">+100 pts</span>
            </div>
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                <div class="flex items-center space-x-3">
                    <i class="fas fa-calendar text-yellow-500"></i>
                    <span class="text-gray-700">Monthly active user</span>
                </div>
                <span class="text-yellow-600 font-semibold">+200 pts</span>
            </div>
        </div>
    </div>
</div>