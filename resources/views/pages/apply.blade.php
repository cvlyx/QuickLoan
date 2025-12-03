<div x-show="currentPage === 'apply'" x-transition class="space-y-6">
    <!-- Header -->
    <div class="text-center mb-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Get Your Loan</h2>
        <p class="text-gray-600">Choose your perfect loan option</p>
    </div>

    <!-- Quick Loan Options -->
    <div class="floating-card bg-white rounded-2xl p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Quick Loan Options</h3>
        <div class="grid grid-cols-2 gap-4 mb-6">
            <template x-for="option in loanOptions" :key="option.amount">
                <button @click="selectLoanOption(option)"
                        class="loan-option p-4 rounded-xl text-center transition-all duration-300"
                        :class="selectedLoanOption === option ? 'selected' : 'bg-gray-50 text-gray-700'">
                    <div class="text-lg font-bold mb-1" x-text="formatCurrency(option.amount)"></div>
                    <div class="text-xs opacity-75 mb-2" x-text="option.label"></div>
                    <div class="text-xs" x-text="option.period"></div>
                    <div class="text-xs font-semibold mt-1" x-text="option.interest + ' interest'"></div>
                </button>
            </template>
        </div>

        <!-- Custom Amount -->
        <div class="mb-6">
            <label class="block text-gray-700 font-semibold mb-3">Or enter custom amount</label>
            <div class="relative">
                <span class="absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-500 font-semibold">MWK</span>
                <input type="number" x-model="loanAmount" 
                       class="amount-input w-full pl-16 pr-4 py-4 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500"
                       placeholder="Enter amount">
            </div>
            <div class="flex justify-between mt-2 text-sm text-gray-500">
                <span>Min: MWK 175,000</span>
                <span>Max: MWK 8,750,000</span>
            </div>
        </div>

        <!-- Loan Purpose -->
        <div class="mb-6">
            <label class="block text-gray-700 font-semibold mb-3">Loan Purpose</label>
            <select x-model="loanPurpose" 
                    class="w-full px-4 py-4 bg-gray-50 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500 transition-all duration-300">
                <option value="Emergency expenses">🚑 Emergency expenses</option>
                <option value="Home improvement">🏠 Home improvement</option>
                <option value="Education">🎓 Education</option>
                <option value="Medical bills">🏥 Medical bills</option>
                <option value="Business">💼 Business</option>
                <option value="Travel">✈️ Travel</option>
                <option value="Vehicle">🚗 Vehicle</option>
                <option value="Other">🔮 Other</option>
            </select>
        </div>

        <!-- Repayment Period -->
        <div class="mb-6">
            <label class="block text-gray-700 font-semibold mb-3">Repayment Period</label>
            <div class="grid grid-cols-4 gap-2">
                <template x-for="period in ['1 Month', '3 Months', '6 Months', '12 Months']" :key="period">
                    <button @click="repaymentPeriod = period"
                            class="py-3 px-2 rounded-lg text-sm font-medium transition-all duration-300"
                            :class="repaymentPeriod === period ? 
                                   'bg-green-500 text-white shadow-lg transform scale-105' : 
                                   'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                            x-text="period">
                    </button>
                </template>
            </div>
        </div>

        <!-- Loan Summary -->
        <div class="bg-gradient-to-r from-green-50 to-blue-50 rounded-2xl p-5 mb-6">
            <h4 class="font-semibold text-gray-900 mb-4 flex items-center">
                <i class="fas fa-receipt mr-2 text-green-600"></i>
                Loan Summary
            </h4>
            <div class="space-y-3">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Loan Amount</span>
                    <span class="text-gray-900 font-semibold" x-text="formatCurrency(loanAmount)"></span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Interest Rate</span>
                    <span class="text-gray-900 font-semibold" x-text="selectedLoanOption ? selectedLoanOption.interest : '8.5%'"></span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Processing Fee</span>
                    <span class="text-gray-900 font-semibold">MWK 26,250</span>
                </div>
                <div class="border-t border-gray-200 pt-3 mt-2">
                    <div class="flex justify-between font-semibold">
                        <span class="text-gray-900">Total Repayment</span>
                        <span class="text-green-600" x-text="formatCurrency((loanAmount || 0) * 1.085 + 26250)"></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Apply Button -->
        <button @click="submitLoanApplication()"
                class="w-full bg-gradient-to-r from-green-500 to-green-600 text-white py-4 rounded-xl font-bold text-lg hover:shadow-xl transition-all duration-300 transform hover:scale-105 pulse-glow">
            <i class="fas fa-paper-plane mr-2"></i>
            Apply for Loan
        </button>

        <!-- Trust Badge -->
        <div class="text-center mt-4">
            <p class="text-gray-500 text-sm flex items-center justify-center">
                <i class="fas fa-shield-alt text-green-500 mr-2"></i>
                Secure & Instant Approval
            </p>
        </div>
    </div>

    <!-- Benefits Section -->
    <div class="floating-card bg-white rounded-2xl p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Why Choose QuickLoan?</h3>
        <div class="grid grid-cols-2 gap-4">
            <div class="text-center p-4 bg-green-50 rounded-xl">
                <i class="fas fa-bolt text-green-600 text-xl mb-2"></i>
                <p class="text-sm font-semibold text-gray-900">Instant Transfer</p>
            </div>
            <div class="text-center p-4 bg-blue-50 rounded-xl">
                <i class="fas fa-lock text-blue-600 text-xl mb-2"></i>
                <p class="text-sm font-semibold text-gray-900">100% Secure</p>
            </div>
            <div class="text-center p-4 bg-purple-50 rounded-xl">
                <i class="fas fa-star text-purple-600 text-xl mb-2"></i>
                <p class="text-sm font-semibold text-gray-900">Low Rates</p>
            </div>
            <div class="text-center p-4 bg-yellow-50 rounded-xl">
                <i class="fas fa-headset text-yellow-600 text-xl mb-2"></i>
                <p class="text-sm font-semibold text-gray-900">24/7 Support</p>
            </div>
        </div>
    </div>
</div>