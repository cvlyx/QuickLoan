<div x-show="currentPage === 'settings'" x-transition class="space-y-6">
    <!-- Header -->
    <div class="text-center mb-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-2">Settings</h2>
        <p class="text-gray-600">Customize your app experience</p>
    </div>

    <!-- Notification Settings -->
    <div class="floating-card bg-white rounded-2xl p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Notifications</h3>
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-bell text-green-600"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900">Push Notifications</p>
                        <p class="text-gray-500 text-sm">Receive app notifications</p>
                    </div>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" class="sr-only peer" checked>
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                </label>
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-envelope text-blue-600"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900">Email Notifications</p>
                        <p class="text-gray-500 text-sm">Receive email updates</p>
                    </div>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" class="sr-only peer" checked>
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                </label>
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-sms text-purple-600"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900">SMS Alerts</p>
                        <p class="text-gray-500 text-sm">Payment reminders via SMS</p>
                    </div>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" class="sr-only peer">
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                </label>
            </div>
        </div>
    </div>

    <!-- Security Settings -->
    <div class="floating-card bg-white rounded-2xl p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Security</h3>
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-yellow-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-fingerprint text-yellow-600"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900">Biometric Login</p>
                        <p class="text-gray-500 text-sm">Use fingerprint or face ID</p>
                    </div>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" class="sr-only peer" checked>
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                </label>
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-red-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-lock text-red-600"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900">Two-Factor Auth</p>
                        <p class="text-gray-500 text-sm">Extra security layer</p>
                    </div>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" class="sr-only peer">
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                </label>
            </div>
        </div>
    </div>

    <!-- Payment Settings -->
    <div class="floating-card bg-white rounded-2xl p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4">Payment Settings</h3>
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-robot text-green-600"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900">Auto Repayment</p>
                        <p class="text-gray-500 text-sm">Automatic loan payments</p>
                    </div>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" class="sr-only peer">
                    <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                </label>
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                        <i class="fas fa-wallet text-blue-600"></i>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900">Default Payment Method</p>
                        <p class="text-gray-500 text-sm">Set preferred payment</p>
                    </div>
                </div>
                <button class="text-green-600 font-semibold text-sm">Change</button>
            </div>
        </div>
    </div>

    <!-- App Preferences -->
    <div class="floating-card bg-white rounded-2xl p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-4">App Preferences</h3>
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <span class="text-gray-700">Theme</span>
                <select class="bg-gray-100 border-0 rounded-lg px-3 py-2 text-sm">
                    <option>Light</option>
                    <option>Dark</option>
                    <option>Auto</option>
                </select>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-700">Currency</span>
                <select class="bg-gray-100 border-0 rounded-lg px-3 py-2 text-sm">
                    <option selected>MWK - Malawian Kwacha</option>
                    <option>USD - US Dollar</option>
                    <option>EUR - Euro</option>
                </select>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-gray-700">Language</span>
                <select class="bg-gray-100 border-0 rounded-lg px-3 py-2 text-sm">
                    <option selected>English</option>
                    <option>Spanish</option>
                    <option>French</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Danger Zone -->
    <div class="floating-card bg-red-50 border border-red-200 rounded-2xl p-6">
        <h3 class="text-lg font-bold text-red-900 mb-4">Danger Zone</h3>
        <div class="space-y-3">
            <button class="w-full bg-red-500 text-white py-3 px-4 rounded-xl font-semibold hover:bg-red-600 transition-colors">
                <i class="fas fa-trash-alt mr-2"></i>Delete Account
            </button>
            <button class="w-full border border-red-500 text-red-500 py-3 px-4 rounded-xl font-semibold hover:bg-red-50 transition-colors">
                <i class="fas fa-ban mr-2"></i>Deactivate Account
            </button>
        </div>
    </div>
</div>
