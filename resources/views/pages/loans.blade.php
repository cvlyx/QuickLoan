<div x-show="currentPage === 'loans'" x-transition class="space-y-6">
    <!-- Header -->
    <div class="flex justify-between items-center mb-2">
        <div>
            <h2 class="text-2xl font-bold text-gray-900">My Loans</h2>
            <p class="text-gray-600">Manage your loan portfolio</p>
        </div>
        <button @click="changePage('apply')" 
                class="bg-gradient-to-r from-green-500 to-green-600 text-white p-3 rounded-xl shadow-lg hover:shadow-xl transition-all duration-300">
            <i class="fas fa-plus"></i>
        </button>
    </div>

    <!-- Loan Filters -->
    <div class="flex space-x-2 overflow-x-auto pb-2">
        <template x-for="filter in ['All', 'Active', 'Pending', 'Completed', 'Rejected']" :key="filter">
            <button @click="loanFilter = filter"
                    class="px-4 py-2 rounded-full text-sm font-medium whitespace-nowrap transition-all duration-300 flex-shrink-0"
                    :class="loanFilter === filter ? 
                           'bg-green-500 text-white shadow-lg' : 
                           'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                    x-text="filter">
            </button>
        </template>
    </div>

    <!-- Loans List -->
    <div class="space-y-4">
        <template x-for="loan in loans" :key="loan.id">
            <div class="floating-card bg-white rounded-2xl p-5 hover:shadow-xl transition-all duration-300"
                 x-show="loanFilter === 'All' || loan.status === loanFilter">
                
                <!-- Loan Header -->
                <div class="flex justify-between items-start mb-3">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-white"
                             :class="{
                                 'bg-green-500': loan.status === 'Active',
                                 'bg-yellow-500': loan.status === 'Pending',
                                 'bg-blue-500': loan.status === 'Completed',
                                 'bg-red-500': loan.status === 'Rejected'
                             }">
                            <i class="fas" 
                               :class="{
                                   'fa-check-circle': loan.status === 'Active',
                                   'fa-clock': loan.status === 'Pending',
                                   'fa-flag-checkered': loan.status === 'Completed',
                                   'fa-times-circle': loan.status === 'Rejected'
                               }"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900" x-text="loan.purpose"></h3>
                            <p class="text-gray-500 text-sm" x-text="loan.applied_date"></p>
                        </div>
                    </div>
                    <span class="status-badge" 
                          :class="'status-' + loan.status.toLowerCase()" 
                          x-text="loan.status"></span>
                </div>

                <!-- Loan Details -->
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <p class="text-gray-500 text-sm">Loan Amount</p>
                        <p class="text-gray-900 font-bold" x-text="formatCurrency(loan.amount)"></p>
                    </div>
                    <div>
                        <p class="text-gray-500 text-sm">Due Date</p>
                        <p class="text-gray-900 font-bold" x-text="loan.due_date"></p>
                    </div>
                </div>

                <!-- Progress Bar for Active Loans -->
                <div x-show="loan.status === 'Active'" class="mb-4">
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-600">Progress</span>
                        <span class="text-gray-900 font-semibold" x-text="Math.round((30 - loan.due_days) / 30 * 100) + '%'"></span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-green-500 h-2 rounded-full transition-all duration-1000" 
                             :style="'width: ' + Math.round((30 - loan.due_days) / 30 * 100) + '%'"></div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex space-x-2" x-show="loan.status === 'Active'">
                    <button @click="makeRepayment(loan.id)"
                            class="flex-1 bg-green-500 text-white py-2 px-4 rounded-lg font-semibold hover:bg-green-600 transition-colors">
                        <i class="fas fa-credit-card mr-1"></i> Pay Now
                    </button>
                    <button class="flex-1 border border-gray-300 text-gray-700 py-2 px-4 rounded-lg font-semibold hover:bg-gray-50 transition-colors">
                        <i class="fas fa-eye mr-1"></i> Details
                    </button>
                </div>

                <!-- Completed Loan Message -->
                <div x-show="loan.status === 'Completed'" class="text-center py-2">
                    <p class="text-green-600 font-semibold">
                        <i class="fas fa-check-circle mr-1"></i>
                        Successfully repaid on <span x-text="loan.completed_date"></span>
                    </p>
                </div>
            </div>
        </template>

        <!-- Empty State -->
        <div x-show="loans.length === 0" class="text-center py-12">
            <div class="w-24 h-24 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-hand-holding-usd text-gray-400 text-2xl"></i>
            </div>
            <h3 class="text-lg font-semibold text-gray-900 mb-2">No loans yet</h3>
            <p class="text-gray-500 mb-6">Start your journey to financial freedom</p>
            <button @click="changePage('apply')"
                    class="bg-gradient-to-r from-green-500 to-green-600 text-white px-8 py-3 rounded-xl font-semibold hover:shadow-lg transition-all duration-300">
                Apply for Your First Loan
            </button>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="floating-card bg-gradient-to-r from-blue-500 to-purple-600 text-white rounded-2xl p-6">
        <h3 class="font-bold mb-4">Loan Summary</h3>
        <div class="grid grid-cols-2 gap-4">
            <div class="text-center">
                <p class="text-2xl font-bold" x-text="loans.length"></p>
                <p class="text-blue-100 text-sm">Total Loans</p>
            </div>
            <div class="text-center">
                <p class="text-2xl font-bold" x-text="formatCurrency(loans.reduce((sum, loan) => sum + loan.amount, 0))"></p>
                <p class="text-blue-100 text-sm">Total Borrowed</p>
            </div>
        </div>
    </div>
</div>