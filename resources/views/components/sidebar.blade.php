<div x-show="sidebarOpen" x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
     x-transition:leave="transition ease-in duration-300" x-transition:leave-start="translate-x-0"
     x-transition:leave-end="-translate-x-full"
     class="fixed inset-0 z-50 bg-black bg-opacity-50" @click="sidebarOpen = false">
    <div class="w-80 h-full bg-white shadow-2xl" @click.stop>
        <div class="p-6 border-b border-gray-200 bg-gradient-to-br from-green-500 to-blue-600 text-white">
            <div class="flex items-center space-x-3 mb-6">
                <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center text-white text-2xl font-bold backdrop-blur-lg border border-white/30">
                    {{ substr(auth()->user()->name, 0, 2) }}
                </div>
                <div>
                    <h3 class="font-semibold text-white text-lg">{{ auth()->user()->name }}</h3>
                    <p class="text-green-100 text-sm">Trust Score: <span x-text="trustScore" class="font-bold"></span></p>
                </div>
            </div>
            <div class="bg-white/20 rounded-2xl p-4 backdrop-blur-lg border border-white/30">
                <div class="flex justify-between items-center mb-2">
                    <span class="text-green-100 text-sm">Loan Limit</span>
                    <span class="text-white font-bold">MWK 8,750,000.00</span>
                </div>
                <div class="w-full bg-white/30 rounded-full h-2">
                    <div class="bg-white h-2 rounded-full transition-all duration-1000" style="width: 60%"></div>
                </div>
                <p class="text-green-100 text-xs mt-2">MWK 5,250,000.00 used of MWK 8,750,000.00 limit</p>
            </div>
        </div>
        <nav class="p-4 space-y-1">
            @foreach([
                ['icon' => 'user', 'label' => 'My Profile', 'page' => 'profile'],
                ['icon' => 'shield', 'label' => 'Security', 'action' => 'openSecurity'],
                ['icon' => 'help-circle', 'label' => 'Help & Support', 'action' => 'openSupport'],
                ['icon' => 'settings', 'label' => 'Settings', 'action' => 'openSettings'],
                ['icon' => 'log-out', 'label' => 'Logout', 'action' => 'logout']
            ] as $item)
            <button class="flex items-center space-x-3 p-4 rounded-xl text-gray-700 hover:bg-green-50 hover:text-green-700 transition-all duration-300 w-full text-left group"
                    @click="{{ $item['action'] ?? "changePage('{$item['page']}'); sidebarOpen = false" }}">
                <svg class="w-6 h-6 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    @if($item['icon'] == 'user')
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    @elseif($item['icon'] == 'shield')
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                    @elseif($item['icon'] == 'help-circle')
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    @elseif($item['icon'] == 'settings')
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    @elseif($item['icon'] == 'log-out')
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    @endif
                </svg>
                <span class="font-medium">{{ $item['label'] }}</span>
            </button>
            @endforeach
        </nav>
    </div>
</div>