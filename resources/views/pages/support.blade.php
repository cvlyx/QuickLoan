<div x-show="currentPage === 'support'" x-transition class="space-y-6">
    <!-- Header -->
    <div class="text-center mb-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Help & Support</h2>
        <p class="text-gray-600">We're here to help you 24/7</p>
    </div>

    <!-- Contact Options -->
    <div class="grid grid-cols-2 gap-4 mb-6">
        <button class="floating-card bg-white rounded-2xl p-4 text-center hover:shadow-xl transition-all duration-300">
            <div class="w-12 h-12 bg-green-500 rounded-2xl flex items-center justify-center text-white mx-auto mb-3">
                <i class="fas fa-phone-alt"></i>
            </div>
            <span class="text-gray-700 font-semibold text-sm">Call Us</span>
            <p class="text-gray-500 text-xs mt-1">+265 123 4567</p>
        </button>
        
        <button class="floating-card bg-white rounded-2xl p-4 text-center hover:shadow-xl transition-all duration-300">
            <div class="w-12 h-12 bg-blue-500 rounded-2xl flex items-center justify-center text-white mx-auto mb-3">
                <i class="fas fa-comments"></i>
            </div>
            <span class="text-gray-700 font-semibold text-sm">Live Chat</span>
            <p class="text-gray-500 text-xs mt-1">24/7 Available</p>
        </button>
        
        <button class="floating-card bg-white rounded-2xl p-4 text-center hover:shadow-xl transition-all duration-300">
            <div class="w-12 h-12 bg-purple-500 rounded-2xl flex items-center justify-center text-white mx-auto mb-3">
                <i class="fas fa-envelope"></i>
            </div>
            <span class="text-gray-700 font-semibold text-sm">Email</span>
            <p class="text-gray-500 text-xs mt-1">support@quickloan.com</p>
        </button>
        
        <button class="floating-card bg-white rounded-2xl p-4 text-center hover:shadow-xl transition-all duration-300">
            <div class="w-12 h-12 bg-yellow-500 rounded-2xl flex items-center justify-center text-white mx-auto mb-3">
                <i class="fas fa-map-marker-alt"></i>
            </div>
            <span class="text-gray-700 font-semibold text-sm">Visit Us</span>
            <p class="text-gray-500 text-xs mt-1">Find branches</p>
        </button>
    </div>

    <!-- FAQ Section -->
    <div class="floating-card bg-white rounded-2xl p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Frequently Asked Questions</h3>
        <div class="space-y-4">
            <div class="p-4 bg-gray-50 rounded-xl">
                <h4 class="font-semibold text-gray-900 mb-2">How do I apply for a loan?</h4>
                <p class="text-gray-600 text-sm">Simply go to the "Get Loan" section, choose your amount and purpose, and submit your application. Approval is instant!</p>
            </div>
            
            <div class="p-4 bg-gray-50 rounded-xl">
                <h4 class="font-semibold text-gray-900 mb-2">What is the maximum loan amount?</h4>
                <p class="text-gray-600 text-sm">Premium members can borrow up to MWK 8,750,000 based on their trust score and repayment history.</p>
            </div>
            
            <div class="p-4 bg-gray-50 rounded-xl">
                <h4 class="font-semibold text-gray-900 mb-2">How can I improve my trust score?</h4>
                <p class="text-gray-600 text-sm">Make timely payments, maintain low credit utilization, and keep your account in good standing to boost your score.</p>
            </div>
            
            <div class="p-4 bg-gray-50 rounded-xl">
                <h4 class="font-semibold text-gray-900 mb-2">Are there any hidden fees?</h4>
                <p class="text-gray-600 text-sm">No hidden fees! All charges are clearly displayed before you apply. We believe in complete transparency.</p>
            </div>
        </div>
    </div>

    <!-- Contact Form -->
    <div class="floating-card bg-white rounded-2xl p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Send us a Message</h3>
        <form class="space-y-4">
            <div>
                <label class="block text-gray-700 text-sm font-medium mb-2">Subject</label>
                <select class="w-full px-4 py-3 bg-gray-50 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    <option>General Inquiry</option>
                    <option>Loan Application Help</option>
                    <option>Payment Issues</option>
                    <option>Account Problems</option>
                    <option>Technical Support</option>
                </select>
            </div>
            
            <div>
                <label class="block text-gray-700 text-sm font-medium mb-2">Message</label>
                <textarea rows="4" class="w-full px-4 py-3 bg-gray-50 border-2 border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-green-500" placeholder="Describe your issue in detail..."></textarea>
            </div>
            
            <button type="submit" class="w-full bg-gradient-to-r from-green-500 to-green-600 text-white py-4 rounded-xl font-bold text-lg hover:shadow-xl transition-all duration-300">
                <i class="fas fa-paper-plane mr-2"></i>Send Message
            </button>
        </form>
    </div>

    <!-- Emergency Contact -->
    <div class="floating-card bg-red-50 border border-red-200 rounded-2xl p-6 text-center">
        <div class="w-16 h-16 bg-red-500 rounded-full flex items-center justify-center text-white mx-auto mb-4">
            <i class="fas fa-exclamation-triangle text-xl"></i>
        </div>
        <h3 class="text-lg font-bold text-red-900 mb-2">Emergency Support</h3>
        <p class="text-red-700 text-sm mb-4">For urgent account security issues</p>
        <button class="bg-red-500 text-white px-6 py-3 rounded-xl font-semibold hover:bg-red-600 transition-colors">
            <i class="fas fa-phone mr-2"></i>Emergency Hotline
        </button>
    </div>
</div>