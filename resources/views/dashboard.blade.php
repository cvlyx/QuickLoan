<div x-show="currentPage === 'dashboard'" x-transition class="space-y-6">
    <!-- Welcome Section -->
    <div class="floating-card bg-gradient-to-br from-green-500 to-blue-600 rounded-3xl p-6 text-white relative overflow-hidden">
        <div class="absolute top-0 right-0 w-32 h-32 bg-white/10 rounded-full -translate-y-16 translate-x-16"></div>
        <div class="absolute bottom-0 left-0 w-24 h-24 bg-white/10 rounded-full translate-y-12 -translate-x-12"></div>
        
        <div class="relative z-10">
            <div class="flex justify-between items-start mb-4">
                <div>
                    <h2 class="text-2xl font-bold mb-1">Welcome back, {{ Auth::user()->name }}! 👋</h2>
                    <p class="text-green-100 opacity-90">Your financial dashboard is ready</p>
                </div>
                <div class="bg-white/20 text-white text-sm font-medium px-3 py-1 rounded-full backdrop-blur-lg">
                    <i class="fas fa-crown mr-1"></i> Premium
                </div>
            </div>
            
            <!-- Balance Card -->
            <div class="glass-effect rounded-2xl p-5 mb-4">
                <p class="text-green-100 text-sm mb-1">Available Balance</p>
                <h3 class="text-3xl font-bold mb-2" x-text="formatCurrency(balance)"></h3>
                <div class="flex items-center text-green-100 text-sm">
                    <i class="fas fa-arrow-up mr-1"></i>
                    <span>+12.5% from last month</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-2 gap-4">
        <button @click="changePage('apply')" 
                class="floating-card bg-white rounded-2xl p-4 text-center hover:shadow-xl transition-all duration-300 group">
            <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-green-600 rounded-2xl flex items-center justify-center text-white mx-auto mb-3 group-hover:scale-110 transition-transform duration-300">
                <i class="fas fa-bolt text-lg"></i>
            </div>
            <span class="text-gray-700 font-semibold text-sm">Quick Loan</span>
            <p class="text-gray-500 text-xs mt-1">Instant approval</p>
        </button>
        
        <button @click="makeRepayment()" 
                class="floating-card bg-white rounded-2xl p-4 text-center hover:shadow-xl transition-all duration-300 group">
            <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center text-white mx-auto mb-3 group-hover:scale-110 transition-transform duration-300">
                <i class="fas fa-credit-card text-lg"></i>
            </div>
            <span class="text-gray-700 font-semibold text-sm">Make Payment</span>
            <p class="text-gray-500 text-xs mt-1">Pay loan</p>
        </button>
        
        <button @click="changePage('analytics')" 
                class="floating-card bg-white rounded-2xl p-4 text-center hover:shadow-xl transition-all duration-300 group">
            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center text-white mx-auto mb-3 group-hover:scale-110 transition-transform duration-300">
                <i class="fas fa-chart-bar text-lg"></i>
            </div>
            <span class="text-gray-700 font-semibold text-sm">Analytics</span>
            <p class="text-gray-500 text-xs mt-1">View stats</p>
        </button>
        
        <button @click="changePage('rewards')" 
                class="floating-card bg-white rounded-2xl p-4 text-center hover:shadow-xl transition-all duration-300 group">
            <div class="w-12 h-12 bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-2xl flex items-center justify-center text-white mx-auto mb-3 group-hover:scale-110 transition-transform duration-300">
                <i class="fas fa-gem text-lg"></i>
            </div>
            <span class="text-gray-700 font-semibold text-sm">Rewards</span>
            <p class="text-gray-500 text-xs mt-1">Earn points</p>
        </button>
    </div>

    <!-- Active Loans Section -->
    <div class="floating-card bg-white rounded-2xl p-6">
        <div class="flex justify-between items-center mb-6">
            <h3 class="text-lg font-bold text-gray-900">Active Loans</h3>
            <button @click="changePage('loans')" class="text-green-600 font-semibold text-sm flex items-center">
                View All <i class="fas fa-chevron-right ml-1 text-xs"></i>
            </button>
        </div>
        
        <div class="space-y-4">
            <template x-for="loan in loans" :key="loan.id">
                <div class="flex items-center justify-between p-4 bg-gradient-to-r from-gray-50 to-white rounded-xl border border-gray-100 hover:shadow-lg transition-all duration-300"
                     x-show="loan.status === 'Active' || loan.status === 'Pending'">
                    <div class="flex items-center space-x-4">
                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center"
                             :class="loan.status === 'Active' ? 'bg-green-100 text-green-600' : 'bg-yellow-100 text-yellow-600'">
                            <i class="fas" :class="loan.status === 'Active' ? 'fa-check-circle' : 'fa-clock'"></i>
                        </div>
                        <div>
                            <p class="text-gray-900 font-semibold" x-text="loan.purpose"></p>
                            <p class="text-gray-500 text-sm" x-text="loan.status === 'Active' ? 'Due in ' + loan.due_days + ' days' : 'Under review'"></p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-gray-900 font-bold text-lg" x-text="formatCurrency(loan.amount)"></p>
                        <span class="status-badge" :class="'status-' + loan.status.toLowerCase()" 
                              x-text="loan.status"></span>
                    </div>
                </div>
            </template>
            
            <div x-show="loans.filter(l => l.status === 'Active' || l.status === 'Pending').length === 0" 
                 class="text-center py-8">
                <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <i class="fas fa-hand-holding-usd text-gray-400 text-xl"></i>
                </div>
                <p class="text-gray-500">No active loans</p>
                <button @click="changePage('apply')" class="text-green-600 font-semibold text-sm mt-2">
                    Apply for your first loan
                </button>
            </div>
        </div>
    </div>

    <!-- Trust Score Progress -->
    <div class="floating-card bg-white rounded-2xl p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-6">Financial Health</h3>
        
        <div class="flex items-center justify-between mb-6">
            <div class="text-center">
                <div class="relative w-24 h-24 mx-auto mb-3">
                    <svg class="w-24 h-24 progress-ring" viewBox="0 0 100 100">
                        <circle class="text-gray-200" stroke-width="8" stroke="currentColor" fill="transparent" r="45" cx="50" cy="50"/>
                        <circle class="progress-ring-circle" 
                                :stroke="getProgressColor(trustScore)" 
                                stroke-width="8" 
                                stroke-linecap="round" 
                                fill="transparent" 
                                r="45" 
                                cx="50" 
                                cy="50"
                                :stroke-dasharray="283"
                                :stroke-dashoffset="283 - (283 * trustScore / 100)"/>
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-2xl font-bold text-gray-900" x-text="trustScore"></span>
                        <span class="text-gray-500 text-xs">Score</span>
                    </div>
                </div>
                <p class="text-gray-600 text-sm" x-text="trustScore >= 80 ? 'Excellent! 🎉' : 'Good standing'"></p>
            </div>
            
            <div class="flex-1 pl-6">
                <div class="space-y-4">
                    <div>
                        <div class="flex justify-between text-sm mb-2">
                            <span class="text-gray-600">On-time payments</span>
                            <span class="text-gray-900 font-semibold" x-text="onTimePayments + '%'"></span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="h-2 rounded-full transition-all duration-1000" 
                                 :style="'width: ' + onTimePayments + '%; background-color: ' + getProgressColor(onTimePayments)"></div>
                        </div>
                    </div>
                    
                    <div>
                        <div class="flex justify-between text-sm mb-2">
                            <span class="text-gray-600">Credit utilization</span>
                            <span class="text-gray-900 font-semibold" x-text="creditUtilization + '%'"></span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="h-2 rounded-full transition-all duration-1000" 
                                 :style="'width: ' + creditUtilization + '%; background-color: ' + getProgressColor(100 - creditUtilization)"></div>
                        </div>
                    </div>
                    
                    <div>
                        <div class="flex justify-between text-sm mb-2">
                            <span class="text-gray-600">Account age</span>
                            <span class="text-gray-900 font-semibold">2 years</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-blue-500 h-2 rounded-full" style="width: 100%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>