<div x-show="currentPage === 'dashboard'" x-transition class="space-y-4">
    <!-- Welcome Card -->
    <div class="card gradient-bg text-white slide-in-right">
        <div class="flex justify-between items-start mb-4">
            <div>
                <h2 class="text-2xl font-bold mb-1">Welcome back, {{ auth()->user()->name }}! 👋</h2>
                <p class="text-green-100">Your financial dashboard is looking great</p>
            </div>
            <div class="bg-white/20 text-white text-sm font-medium px-3 py-1 rounded-full backdrop-blur-lg">
                Active
            </div>
        </div>
        
        <div class="bg-white/20 rounded-2xl p-5 backdrop-blur-lg border border-white/30 mb-4">
            <p class="text-green-100 text-sm mb-1">Available Balance</p>
            <h3 class="text-3xl font-bold mb-2" x-text="'MWK ' + formatCurrency(balance)"></h3>
            <p class="text-green-100 text-sm flex items-center">
                <span class="inline-flex items-center bg-white/20 px-2 py-1 rounded-full mr-2">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    +12.5%
                </span>
                From last month
            </p>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="card">
        <div class="grid grid-cols-4 gap-3">
            @foreach([
                ['icon' => 'plus', 'label' => 'Get Loan', 'color' => 'green', 'action' => 'apply'],
                ['icon' => 'dollar-sign', 'label' => 'Repay', 'color' => 'purple', 'action' => 'makeRepayment'],
                ['icon' => 'history', 'label' => 'History', 'color' => 'blue', 'action' => 'loans'],
                ['icon' => 'trending-up', 'label' => 'Invest', 'color' => 'orange', 'action' => 'invest']
            ] as $action)
            <button class="bg-{{ $action['color'] }}-50 rounded-2xl p-3 text-center hover:scale-105 transition-transform duration-300 group"
                    @click="{{ $action['action'] === 'apply' || $action['action'] === 'loans' ? "changePage('{$action['action']}')" : $action['action'] }}">
                <div class="w-12 h-12 bg-{{ $action['color'] }}-500 rounded-2xl flex items-center justify-center text-white mx-auto mb-2 group-hover:scale-110 transition-transform duration-300 shadow-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        @if($action['icon'] == 'plus')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        @elseif($action['icon'] == 'dollar-sign')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                        @elseif($action['icon'] == 'history')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        @elseif($action['icon'] == 'trending-up')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        @endif
                    </svg>
                </div>
                <span class="text-{{ $action['color'] }}-700 text-xs font-medium">{{ $action['label'] }}</span>
            </button>
            @endforeach
        </div>
    </div>

    <!-- Active Loans -->
    <div class="card">
        <div class="flex justify-between items-center mb-4">
            <h3 class="font-semibold text-gray-900 text-lg">Active Loans</h3>
            <button @click="changePage('loans')" class="text-primary-500 text-sm font-medium hover:text-primary-600 transition-colors flex items-center">
                View All
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </button>
        </div>
        <div class="space-y-3">
            <template x-for="loan in getActiveLoans()" :key="loan.id">
                <div class="flex items-center justify-between p-4 bg-gradient-to-r from-gray-50 to-white rounded-2xl border border-gray-100 hover:shadow-lg transition-all duration-300">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center text-green-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-gray-900 font-medium" x-text="loan.purpose"></p>
                            <p class="text-gray-500 text-sm" x-text="'Due in ' + loan.dueDays + ' days'"></p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-gray-900 font-bold text-lg" x-text="'MWK ' + formatCurrency(loan.amount)"></p>
                        <span :class="'status-' + loan.status.toLowerCase()" 
                              class="text-xs px-3 py-1 rounded-full font-medium" 
                              x-text="loan.status"></span>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- Trust Score -->
    <div class="card">
        <h3 class="font-semibold text-gray-900 text-lg mb-4">Your Trust Score</h3>
        <div class="flex items-center justify-between">
            <div class="text-center">
                <div class="trust-score-circle mx-auto mb-3 relative">
                    <svg viewBox="0 0 100 100" class="trust-score-circle">
                        <circle class="trust-score-bg" cx="50" cy="50" r="45"></circle>
                        <circle class="trust-score-progress" cx="50" cy="50" r="45"
                            :stroke-dasharray="283"
                            :stroke-dashoffset="283 - (283 * trustScore / 100)"></circle>
                    </svg>
                    <div class="absolute inset-0 flex flex-col items-center justify-center">
                        <span class="text-2xl font-bold text-gray-900" x-text="trustScore + '%'"></span>
                        <span class="text-gray-500 text-xs">Excellent</span>
                    </div>
                </div>
                <p class="text-gray-600 text-sm">Great financial health! 🎉</p>
            </div>
            <div class="flex-1 pl-6">
                <div class="space-y-4">
                    @foreach([
                        ['label' => 'On-time payments', 'value' => 'onTimePayments', 'color' => 'green', 'width' => 95],
                        ['label' => 'Credit utilization', 'value' => 'creditUtilization', 'color' => 'yellow', 'width' => 60],
                        ['label' => 'Account age', 'value' => 'accountAge', 'color' => 'blue', 'width' => 100],
                        ['label' => 'Loan diversity', 'value' => 'loanDiversity', 'color' => 'purple', 'width' => 75]
                    ] as $metric)
                    <div>
                        <div class="flex justify-between text-sm mb-2">
                            <span class="text-gray-600">{{ $metric['label'] }}</span>
                            <span class="text-gray-900 font-medium" x-text="{{ $metric['value'] }} + '%'"></span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-{{ $metric['color'] }}-500 h-2 rounded-full transition-all duration-1000" 
                                 :style="'width: ' + {{ $metric['value'] }} + '%'"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>