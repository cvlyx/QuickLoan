<div x-show="currentPage === 'analytics'" x-transition class="space-y-6">
    <!-- Header -->
    <div class="text-center mb-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Financial Analytics</h2>
        <p class="text-gray-600">Track your financial health</p>
    </div>

    <!-- Trust Score Card -->
    <div class="floating-card bg-white rounded-2xl p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-bold text-gray-900">Trust Score</h3>
            <div class="text-right">
                <span class="text-2xl font-bold text-green-600" x-text="trustScore"></span>
                <span class="text-gray-500 text-sm block">/ 100</span>
            </div>
        </div>
        <div class="w-48 h-48 mx-auto mb-4">
            <canvas id="trustScoreChart"></canvas>
        </div>
        <div class="text-center">
            <p class="text-gray-600" x-text="trustScore >= 80 ? 'Excellent! Keep it up! 🎉' : 'Good! Room for improvement'"></p>
        </div>
    </div>

    <!-- Spending Chart -->
    <div class="floating-card bg-white rounded-2xl p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-6">Loan History</h3>
        <div class="h-64">
            <canvas id="spendingChart"></canvas>
        </div>
    </div>

    <!-- Financial Metrics -->
    <div class="grid grid-cols-2 gap-4">
        <div class="floating-card bg-gradient-to-r from-green-500 to-green-600 text-white rounded-2xl p-4 text-center">
            <i class="fas fa-wallet text-2xl mb-2"></i>
            <p class="text-2xl font-bold" x-text="formatCurrency(balance)"></p>
            <p class="text-green-100 text-sm">Available Balance</p>
        </div>
        
        <div class="floating-card bg-gradient-to-r from-blue-500 to-blue-600 text-white rounded-2xl p-4 text-center">
            <i class="fas fa-chart-line text-2xl mb-2"></i>
            <p class="text-2xl font-bold" x-text="onTimePayments + '%'"></p>
            <p class="text-blue-100 text-sm">On-time Payments</p>
        </div>
        
        <div class="floating-card bg-gradient-to-r from-purple-500 to-purple-600 text-white rounded-2xl p-4 text-center">
            <i class="fas fa-credit-card text-2xl mb-2"></i>
            <p class="text-2xl font-bold" x-text="creditUtilization + '%'"></p>
            <p class="text-purple-100 text-sm">Credit Usage</p>
        </div>
        
        <div class="floating-card bg-gradient-to-r from-yellow-500 to-yellow-600 text-white rounded-2xl p-4 text-center">
            <i class="fas fa-calendar-alt text-2xl mb-2"></i>
            <p class="text-2xl font-bold">24</p>
            <p class="text-yellow-100 text-sm">Months Active</p>
        </div>
    </div>

    <!-- Improvement Tips -->
    <div class="floating-card bg-white rounded-2xl p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Improvement Tips</h3>
        <div class="space-y-3">
            <div class="flex items-center space-x-3 p-3 bg-green-50 rounded-xl">
                <i class="fas fa-check-circle text-green-600"></i>
                <p class="text-sm text-gray-700">Make payments on time to boost your score</p>
            </div>
            <div class="flex items-center space-x-3 p-3 bg-blue-50 rounded-xl">
                <i class="fas fa-lightbulb text-blue-600"></i>
                <p class="text-sm text-gray-700">Keep credit utilization below 30%</p>
            </div>
            <div class="flex items-center space-x-3 p-3 bg-purple-50 rounded-xl">
                <i class="fas fa-star text-purple-600"></i>
                <p class="text-sm text-gray-700">Maintain a good loan repayment history</p>
            </div>
        </div>
    </div>
</div>