<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QuickLoan - Your Financial Freedom</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Breeze Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Additional CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #059669;
            --primary-dark: #047857;
            --primary-light: #d1fae5;
            --secondary-color: #1e40af;
            --accent-color: #d97706;
            --success-color: #059669;
            --warning-color: #d97706;
            --danger-color: #dc2626;
            --text-primary: #111827;
            --text-secondary: #374151;
            --text-muted: #6b7280;
            --bg-white: #ffffff;
            --bg-gray: #f9fafb;
            --bg-sidebar: #1f2937;
            --border-color: #e5e7eb;
        }
        
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg-gray);
            color: var(--text-primary);
            line-height: 1.6;
            overflow-x: hidden;
        }
        
        /* Mobile Layout */
        .mobile-layout {
            display: block;
            min-height: 100vh;
        }
        
        .desktop-layout {
            display: none;
        }
        
        /* Mobile Header */
        .mobile-header {
            background: var(--bg-white);
            border-bottom: 1px solid var(--border-color);
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            height: 60px;
            backdrop-filter: blur(10px);
        }
        
        .mobile-header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 100%;
            padding: 0 16px;
        }
        
        /* Mobile Bottom Navigation */
        .mobile-bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: var(--bg-white);
            border-top: 1px solid var(--border-color);
            padding: 8px 0;
            padding-bottom: calc(8px + env(safe-area-inset-bottom));
            z-index: 1000;
            display: flex;
            justify-content: space-around;
            backdrop-filter: blur(20px);
        }
        
        .mobile-nav-item {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 4px 0;
            transition: all 0.3s ease;
            color: var(--text-muted);
            font-size: 0.75rem;
            background: none;
            border: none;
            cursor: pointer;
        }
        
        .mobile-nav-item.active {
            color: var(--primary-color);
        }
        
        .mobile-nav-item .icon {
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 2px;
            transition: all 0.3s ease;
        }
        
        .mobile-nav-item.active .icon {
            color: var(--primary-color);
            transform: scale(1.1);
        }
        
        /* Mobile Main Content */
        .mobile-main {
            padding: 80px 16px 80px 16px;
            min-height: 100vh;
            max-width: 100%;
            overflow-x: hidden;
        }
        
        /* Desktop Layout */
        @media (min-width: 1024px) {
            .mobile-layout {
                display: none;
            }
            
            .desktop-layout {
                display: flex;
                height: 100vh;
                overflow: hidden;
            }
            
            /* Desktop Sidebar */
            .desktop-sidebar {
                width: 280px;
                background: var(--bg-sidebar);
                color: white;
                display: flex;
                flex-direction: column;
                flex-shrink: 0;
                border-right: 1px solid #374151;
            }
            
            .desktop-sidebar-header {
                padding: 24px;
                border-bottom: 1px solid #374151;
            }
            
            .desktop-sidebar-nav {
                flex: 1;
                padding: 16px 0;
                overflow-y: auto;
            }
            
            .desktop-nav-item {
                display: flex;
                align-items: center;
                padding: 12px 24px;
                color: #d1d5db;
                text-decoration: none;
                transition: all 0.3s ease;
                border-left: 3px solid transparent;
                background: none;
                border: none;
                width: 100%;
                text-align: left;
                cursor: pointer;
                font-size: 0.875rem;
            }
            
            .desktop-nav-item:hover {
                background: #374151;
                color: white;
            }
            
            .desktop-nav-item.active {
                background: #374151;
                color: white;
                border-left-color: var(--primary-color);
            }
            
            .desktop-nav-item .icon {
                width: 20px;
                margin-right: 12px;
            }
            
            /* Desktop Main Content */
            .desktop-main {
                flex: 1;
                display: flex;
                flex-direction: column;
                overflow: hidden;
                background: var(--bg-gray);
            }
            
            .desktop-header {
                background: var(--bg-white);
                border-bottom: 1px solid var(--border-color);
                padding: 0 32px;
                height: 70px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                flex-shrink: 0;
            }
            
            .desktop-content {
                flex: 1;
                padding: 32px;
                overflow-y: auto;
                background: var(--bg-gray);
            }
            
            /* Desktop Grid Layout */
            .desktop-grid {
                display: grid;
                gap: 24px;
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
                max-width: 1400px;
                margin: 0 auto;
            }
            
            .desktop-card {
                background: var(--bg-white);
                border: 1px solid var(--border-color);
                border-radius: 12px;
                padding: 24px;
                box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
                transition: all 0.3s ease;
            }
            
            .desktop-card:hover {
                box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
                transform: translateY(-2px);
            }
            
            .desktop-card-lg {
                grid-column: span 2;
            }
            
            /* Desktop Stats Grid */
            .stats-grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                gap: 16px;
                margin-bottom: 24px;
            }
            
            .stat-card {
                background: var(--bg-white);
                padding: 20px;
                border-radius: 8px;
                border: 1px solid var(--border-color);
                text-align: center;
                transition: all 0.3s ease;
            }
            
            .stat-card:hover {
                border-color: var(--primary-color);
                transform: translateY(-1px);
            }
            
            .stat-value {
                font-size: 2rem;
                font-weight: bold;
                color: var(--primary-color);
                margin-bottom: 4px;
            }
            
            .stat-label {
                color: var(--text-muted);
                font-size: 0.875rem;
            }
        }
        
        /* Tablet Responsive */
        @media (min-width: 768px) and (max-width: 1023px) {
            .mobile-main {
                padding: 80px 24px 80px 24px;
                max-width: 768px;
                margin: 0 auto;
            }
            
            .tablet-grid {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 16px;
            }
        }
        
        /* Large Desktop */
        @media (min-width: 1400px) {
            .desktop-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }
        
        /* Common Components */
        .card {
            background: var(--bg-white);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 16px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        .card:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        
        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--border-color);
        }
        
        .card-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-primary);
            margin: 0;
        }
        
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.3s ease;
            cursor: pointer;
            font-size: 0.875rem;
            gap: 8px;
        }
        
        .btn-primary {
            background: var(--primary-color);
            color: white;
        }
        
        .btn-primary:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.3);
        }
        
        .btn-secondary {
            background: var(--bg-white);
            color: var(--text-primary);
            border: 1px solid var(--border-color);
        }
        
        .btn-secondary:hover {
            border-color: var(--primary-color);
            color: var(--primary-color);
        }
        
        .btn-sm {
            padding: 8px 16px;
            font-size: 0.75rem;
        }
        
        .btn-lg {
            padding: 12px 24px;
            font-size: 1rem;
        }
        
        /* Status Badges */
        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-active {
            background: #dcfce7;
            color: #166534;
        }
        
        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }
        
        .status-completed {
            background: #dbeafe;
            color: #1e40af;
        }
        
        .status-rejected {
            background: #fee2e2;
            color: #991b1b;
        }
        
        /* Form Elements */
        .form-group {
            margin-bottom: 16px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--text-primary);
        }
        
        .form-input {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            background: var(--bg-white);
            color: var(--text-primary);
            transition: all 0.3s ease;
            font-size: 0.875rem;
        }
        
        .form-input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.1);
        }
        
        .form-select {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            background: var(--bg-white);
            color: var(--text-primary);
            transition: all 0.3s ease;
            font-size: 0.875rem;
        }
        
        /* Loan Options Grid */
        .loan-options-grid {
            display: grid;
            gap: 12px;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            margin-bottom: 20px;
        }
        
        .loan-option {
            padding: 16px;
            border: 2px solid var(--border-color);
            border-radius: 8px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            background: var(--bg-white);
        }
        
        .loan-option:hover {
            border-color: var(--primary-color);
            transform: translateY(-2px);
        }
        
        .loan-option.selected {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
            transform: scale(1.05);
        }
        
        .loan-option-amount {
            font-size: 1.25rem;
            font-weight: bold;
            margin-bottom: 4px;
        }
        
        .loan-option-label {
            font-size: 0.875rem;
            opacity: 0.9;
        }
        
        /* Progress Bars */
        .progress-bar {
            width: 100%;
            height: 8px;
            background: var(--border-color);
            border-radius: 4px;
            overflow: hidden;
        }
        
        .progress-fill {
            height: 100%;
            background: var(--primary-color);
            border-radius: 4px;
            transition: width 0.3s ease;
        }
        
        /* Notification Badge */
        .notification-badge {
            background: var(--danger-color);
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: 600;
            position: absolute;
            top: -5px;
            right: -5px;
        }
        
        /* Loading States */
        .skeleton {
            background: linear-gradient(90deg, #f3f4f6 25%, #e5e7eb 50%, #f3f4f6 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
            border-radius: 4px;
        }
        
        @keyframes loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
        
        /* Utility Classes */
        .text-center { text-align: center; }
        .text-left { text-align: left; }
        .text-right { text-align: right; }
        .flex { display: flex; }
        .flex-col { flex-direction: column; }
        .items-center { align-items: center; }
        .justify-between { justify-content: space-between; }
        .justify-center { justify-content: center; }
        .space-x-2 > * + * { margin-left: 0.5rem; }
        .space-x-3 > * + * { margin-left: 0.75rem; }
        .space-x-4 > * + * { margin-left: 1rem; }
        .space-y-2 > * + * { margin-top: 0.5rem; }
        .space-y-3 > * + * { margin-top: 0.75rem; }
        .space-y-4 > * + * { margin-top: 1rem; }
        .w-full { width: 100%; }
        .h-full { height: 100%; }
        .mb-2 { margin-bottom: 0.5rem; }
        .mb-3 { margin-bottom: 0.75rem; }
        .mb-4 { margin-bottom: 1rem; }
        .mb-6 { margin-bottom: 1.5rem; }
        .mt-2 { margin-top: 0.5rem; }
        .mt-4 { margin-top: 1rem; }
        .p-3 { padding: 0.75rem; }
        .p-4 { padding: 1rem; }
        .p-6 { padding: 1.5rem; }
        .rounded { border-radius: 0.375rem; }
        .rounded-lg { border-radius: 0.5rem; }
        .rounded-xl { border-radius: 0.75rem; }
        .shadow-sm { box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05); }
        .shadow-md { box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); }
        
        /* Page Transitions */
        .page-transition {
            transition: all 0.3s ease;
        }
        
        /* Hide scrollbar for Chrome, Safari and Opera */
        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }
        
        /* Hide scrollbar for IE, Edge and Firefox */
        .no-scrollbar {
            -ms-overflow-style: none;  /* IE and Edge */
            scrollbar-width: none;  /* Firefox */
        }
    </style>
</head>
<body class="h-full">
    <!-- Mobile Layout -->
    <div class="mobile-layout" x-data="loanApp">
        <!-- Mobile Header -->
        <header class="mobile-header">
            <div class="mobile-header-content">
                <div class="flex items-center space-x-2">
                    <div class="w-8 h-8 bg-gradient-to-r from-green-600 to-blue-600 rounded-full flex items-center justify-center">
                        <i class="fas fa-bolt text-white text-sm"></i>
                    </div>
                    <h1 class="text-lg font-bold text-gray-900" x-text="currentPageTitle"></h1>
                </div>
                
                <button @click="notificationsOpen = !notificationsOpen" class="p-2 rounded-lg hover:bg-gray-100 transition-colors relative">
                    <i class="fas fa-bell text-gray-700"></i>
                    <span x-show="unreadNotifications > 0" class="notification-badge" x-text="unreadNotifications"></span>
                </button>
            </div>
        </header>

        <!-- Notifications Panel -->
        <div x-show="notificationsOpen" x-transition
             class="fixed top-16 right-4 w-80 bg-white rounded-xl shadow-2xl border border-gray-200 z-50">
            <div class="p-4 border-b border-gray-200">
                <h3 class="font-semibold text-gray-900">Notifications</h3>
            </div>
            <div class="max-h-96 overflow-y-auto">
                <template x-for="notification in notifications" :key="notification.id">
                    <div class="p-4 border-b border-gray-100 hover:bg-gray-50 transition-colors">
                        <div class="flex items-start space-x-3">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center" 
                                 :class="{
                                     'bg-green-100 text-green-600': notification.type === 'success',
                                     'bg-blue-100 text-blue-600': notification.type === 'info',
                                     'bg-yellow-100 text-yellow-600': notification.type === 'warning'
                                 }">
                                <i class="fas" :class="notification.icon"></i>
                            </div>
                            <div class="flex-1">
                                <p class="font-medium text-gray-900" x-text="notification.title"></p>
                                <p class="text-sm text-gray-600 mt-1" x-text="notification.message"></p>
                                <p class="text-xs text-gray-500 mt-2" x-text="notification.time"></p>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <!-- Mobile Main Content -->
        <main class="mobile-main">
            <!-- Dashboard Page -->
            <div x-show="currentPage === 'dashboard'" x-transition class="space-y-4">
                <!-- Welcome Card -->
                <div class="card">
                    <h2 class="card-title">Welcome Back, {{ Auth::user()->name }}! 👋</h2>
                    <p class="text-gray-600 mb-4">Your lending portfolio overview</p>
                    
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div class="text-center p-4 bg-green-50 rounded-xl">
                            <div class="text-2xl font-bold text-green-600 mb-1" x-text="formatCurrency(balance)"></div>
                            <div class="text-sm text-gray-600">Available Balance</div>
                        </div>
                        <div class="text-center p-4 bg-blue-50 rounded-xl">
                            <div class="text-2xl font-bold text-blue-600 mb-1">MWK {{ number_format($stats['total_lent'] ?? 0, 0) }}</div>
                            <div class="text-sm text-gray-600">Total Lent</div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card">
                    <h3 class="card-title">Quick Actions</h3>
                    <div class="grid grid-cols-2 gap-3">
                        <a href="{{ route('payment.deposit') }}" class="p-4 bg-green-500 text-white rounded-xl text-center hover:bg-green-600 transition-colors block">
                            <i class="fas fa-plus-circle text-lg mb-2"></i>
                            <div class="text-sm font-semibold">Deposit Funds</div>
                        </a>
                        <button @click="changePage('requests')" class="p-4 bg-blue-500 text-white rounded-xl text-center hover:bg-blue-600 transition-colors">
                            <i class="fas fa-file-invoice-dollar text-lg mb-2"></i>
                            <div class="text-sm font-semibold">Loan Requests</div>
                        </button>
                    </div>
                </div>

                <!-- Pending Loan Requests -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Pending Loan Requests</h3>
                        <button @click="changePage('requests')" class="btn btn-secondary btn-sm">View All</button>
                    </div>
                    <div class="space-y-3">
                        @forelse($pendingRequests ?? [] as $request)
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex items-start justify-between mb-3">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-user text-yellow-600"></i>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-gray-900">{{ $request->borrower->name }}</h4>
                                            <p class="text-sm text-gray-600">{{ $request->purpose }}</p>
                                            <p class="text-xs text-gray-500">Trust Score: {{ $request->borrower->trust_score ?? 50 }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-bold text-gray-900">MWK {{ number_format($request->amount, 0) }}</div>
                                        <p class="text-xs text-gray-600">{{ $request->repayment_period_months }} months</p>
                                    </div>
                                </div>
                                
                                <div class="bg-green-50 rounded-lg p-3 mb-3">
                                    <p class="text-sm text-gray-700">
                                        <strong>Your Earnings:</strong> MWK {{ number_format($request->lender_earnings, 0) }}
                                        <span class="text-xs text-gray-600">({{ $request->interest_rate }}% interest - 15% platform fee)</span>
                                    </p>
                                </div>
                                
                                <div class="flex space-x-2">
                                    <form action="{{ route('lender.loans.approve', $request->id) }}" method="POST" class="flex-1">
                                        @csrf
                                        <button type="submit" class="w-full btn btn-sm bg-green-600 hover:bg-green-700 text-white">
                                            <i class="fas fa-check"></i> Approve
                                        </button>
                                    </form>
                                    <form action="{{ route('lender.loans.reject', $request->id) }}" method="POST" class="flex-1">
                                        @csrf
                                        <button type="submit" class="w-full btn btn-sm bg-red-600 hover:bg-red-700 text-white">
                                            <i class="fas fa-times"></i> Reject
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8 text-gray-500">
                                <i class="fas fa-inbox text-3xl mb-3 opacity-50"></i>
                                <p>No pending loan requests</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Loan Package Management Page -->
            <div x-show="currentPage === 'package'" x-transition class="space-y-4">
                <div class="card">
                    <h2 class="card-title">My Loan Package</h2>
                    <p class="text-gray-600 mb-4">Configure your lending terms and availability</p>
                    
                    <!-- Active Status -->
                    <div class="mb-4 p-4 bg-{{ $lenderProfile->is_active ? 'green' : 'gray' }}-50 rounded-xl">
                        <div class="flex items-center justify-between">
                            <div>
                                <h4 class="font-semibold text-gray-900">Package Status</h4>
                                <p class="text-sm text-gray-600">{{ $lenderProfile->is_active ? 'Active - Accepting loan applications' : 'Inactive - Not accepting applications' }}</p>
                            </div>
                            <form id="toggleStatusForm" method="POST" action="{{ route('lender.profile.update') }}">
                                @csrf
                                <input type="hidden" name="is_active" value="{{ $lenderProfile->is_active ? '0' : '1' }}">
                                <input type="hidden" name="minimum_loan_amount" value="{{ $lenderProfile->minimum_loan_amount }}">
                                <input type="hidden" name="maximum_loan_amount" value="{{ $lenderProfile->maximum_loan_amount }}">
                                <input type="hidden" name="default_interest_rate" value="{{ $lenderProfile->default_interest_rate }}">
                                <input type="hidden" name="minimum_trust_score" value="{{ $lenderProfile->minimum_trust_score }}">
                                <input type="hidden" name="bio" value="{{ $lenderProfile->bio }}">
                                <button type="submit" 
                                        @if(!$lenderProfile->is_active && Auth::user()->lender_balance <= 0) disabled @endif
                                        class="px-4 py-2 rounded-lg font-semibold {{ $lenderProfile->is_active ? 'bg-red-600 hover:bg-red-700' : 'bg-green-600 hover:bg-green-700' }} text-white transition-colors {{ !$lenderProfile->is_active && Auth::user()->lender_balance <= 0 ? 'opacity-50 cursor-not-allowed' : '' }}">
                                    {{ $lenderProfile->is_active ? 'Deactivate' : 'Activate' }}
                                </button>
                            </form>
                        </div>
                    </div>
                    
                    @if(!$lenderProfile->is_active && Auth::user()->lender_balance <= 0)
                        <div class="mb-4 p-4 bg-yellow-50 border border-yellow-200 rounded-xl">
                            <div class="flex items-start space-x-3">
                                <i class="fas fa-exclamation-triangle text-yellow-600 mt-1"></i>
                                <div>
                                    <h4 class="font-semibold text-yellow-900">Deposit Required</h4>
                                    <p class="text-sm text-yellow-700 mt-1">You must deposit funds before activating your loan package. Borrowers cannot request loans from lenders with zero balance.</p>
                                    <a href="{{ route('payment.deposit') }}" class="inline-block mt-2 px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white rounded-lg text-sm font-semibold transition-colors">
                                        <i class="fas fa-plus-circle"></i> Deposit Funds Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Loan Package Form -->
                    <form id="loanPackageForm" method="POST" action="{{ route('lender.profile.update') }}" class="space-y-4">
                        @csrf
                        
                        <!-- Loan Amount Range -->
                        <div class="grid grid-cols-2 gap-4">
                            <div class="form-group">
                                <label class="form-label">Minimum Loan Amount (MWK)</label>
                                <input type="number" name="minimum_loan_amount" value="{{ $lenderProfile->minimum_loan_amount }}" 
                                       class="form-input" min="100000" step="50000" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Maximum Loan Amount (MWK)</label>
                                <input type="number" name="maximum_loan_amount" value="{{ $lenderProfile->maximum_loan_amount }}"
                                       class="form-input" min="100000" step="50000" required>
                            </div>
                        </div>

                        <!-- Interest Rate -->
                        <div class="form-group">
                            <label class="form-label">Default Interest Rate (%)</label>
                            <input type="number" name="default_interest_rate" value="{{ $lenderProfile->default_interest_rate }}"
                                   class="form-input" min="1" max="50" step="0.1" required>
                            <p class="text-sm text-gray-500 mt-1">This is your standard interest rate for borrowers</p>
                        </div>

                        <!-- Minimum Trust Score -->
                        <div class="form-group">
                            <label class="form-label">Minimum Borrower Trust Score</label>
                            <input type="number" name="minimum_trust_score" value="{{ $lenderProfile->minimum_trust_score }}"
                                   class="form-input" min="0" max="100" required>
                            <p class="text-sm text-gray-500 mt-1">Only borrowers with this score or higher can apply</p>
                        </div>

                        <!-- Bio/Description -->
                        <div class="form-group">
                            <label class="form-label">Profile Bio</label>
                            <textarea name="bio" class="form-input" rows="3" maxlength="500">{{ $lenderProfile->bio }}</textarea>
                            <p class="text-sm text-gray-500 mt-1">Tell borrowers about your lending philosophy</p>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" class="btn btn-primary w-full">
                            <i class="fas fa-save"></i>
                            Save Loan Package
                        </button>
                    </form>
                </div>

                <!-- Package Preview -->
                <div class="card">
                    <h3 class="card-title">How Borrowers See Your Package</h3>
                    <div class="border border-gray-200 rounded-xl p-4 mt-4">
                        <div class="flex items-start justify-between mb-3">
                            <div class="flex items-center space-x-3">
                                <div class="w-12 h-12 bg-gradient-to-br from-green-600 to-blue-600 rounded-full flex items-center justify-center text-white font-bold">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                                </div>
                                <div>
                                    <h4 class="font-semibold text-gray-900">{{ Auth::user()->name }}</h4>
                                    @if(Auth::user()->is_verified)
                                        <p class="text-xs text-gray-600">
                                            <i class="fas fa-check-circle text-green-500"></i> Verified
                                        </p>
                                    @endif
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm font-bold text-green-600">{{ $lenderProfile->default_interest_rate }}%</div>
                                <p class="text-xs text-gray-500">Interest</p>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-2 mb-3">
                            <div class="bg-gray-50 rounded-lg p-2">
                                <p class="text-xs text-gray-600">Min Amount</p>
                                <p class="text-sm font-semibold">MWK {{ number_format($lenderProfile->minimum_loan_amount) }}</p>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-2">
                                <p class="text-xs text-gray-600">Max Amount</p>
                                <p class="text-sm font-semibold">MWK {{ number_format($lenderProfile->maximum_loan_amount) }}</p>
                            </div>
                        </div>
                        @if($lenderProfile->bio)
                            <p class="text-sm text-gray-600 mb-3">{{ $lenderProfile->bio }}</p>
                        @endif
                        <div class="flex items-center justify-between text-xs text-gray-600 pb-3 border-b">
                            <div>
                                <i class="fas fa-chart-line mr-1"></i>
                                {{ $lenderProfile->completed_loans ?? 0 }} loans completed
                            </div>
                            <div>
                                <i class="fas fa-clock mr-1"></i>
                                {{ $lenderProfile->active_loans ?? 0 }} active
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Loan Requests Page -->
            <div x-show="currentPage === 'requests'" x-transition class="space-y-4">
                <div class="card">
                    <h2 class="card-title">Pending Loan Requests</h2>
                    <p class="text-gray-600 mb-4">Review and approve loan applications from borrowers</p>
                    
                    <div class="space-y-3">
                        @forelse($pendingRequests ?? [] as $request)
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex items-start justify-between mb-3">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-user text-yellow-600"></i>
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-gray-900">{{ $request->borrower->name }}</h4>
                                            <p class="text-sm text-gray-600">{{ $request->purpose }}</p>
                                            <p class="text-xs text-gray-500">Trust Score: {{ $request->borrower->trust_score ?? 50 }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div class="font-bold text-gray-900">MWK {{ number_format($request->amount, 0) }}</div>
                                        <p class="text-xs text-gray-600">{{ $request->repayment_period_months }} months</p>
                                    </div>
                                </div>
                                
                                <div class="bg-green-50 rounded-lg p-3 mb-3">
                                    <p class="text-sm text-gray-700">
                                        <strong>Your Earnings:</strong> MWK {{ number_format($request->lender_earnings, 0) }}
                                        <span class="text-xs text-gray-600">({{ $request->interest_rate }}% interest - 15% platform fee)</span>
                                    </p>
                                </div>
                                
                                <div class="flex space-x-2">
                                    <form action="{{ route('lender.loans.approve', $request->id) }}" method="POST" class="flex-1">
                                        @csrf
                                        <button type="submit" class="w-full btn btn-sm bg-green-600 hover:bg-green-700 text-white">
                                            <i class="fas fa-check"></i> Approve
                                        </button>
                                    </form>
                                    <form action="{{ route('lender.loans.reject', $request->id) }}" method="POST" class="flex-1">
                                        @csrf
                                        <button type="submit" class="w-full btn btn-sm bg-red-600 hover:bg-red-700 text-white">
                                            <i class="fas fa-times"></i> Reject
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-8 text-gray-500">
                                <i class="fas fa-inbox text-3xl mb-3 opacity-50"></i>
                                <p>No pending loan requests</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Wallet Page -->
            <div x-show="currentPage === 'wallet'" x-transition class="space-y-4">
                <div class="card">
                    <h2 class="card-title">Wallet</h2>
                    <p class="text-gray-600 mb-4">Manage your lending funds</p>
                    
                    <!-- Balance Display -->
                    <div class="bg-gradient-to-br from-green-500 to-blue-600 rounded-xl p-6 text-white mb-6">
                        <p class="text-sm opacity-90 mb-2">Available Balance</p>
                        <h3 class="text-3xl font-bold" x-text="formatCurrency(balance)"></h3>
                    </div>
                    
                    <!-- Quick Actions -->
                    <div class="grid grid-cols-2 gap-3 mb-6">
                        <a href="{{ route('payment.deposit') }}" class="p-4 bg-green-500 text-white rounded-xl text-center hover:bg-green-600 transition-colors block">
                            <i class="fas fa-plus-circle text-lg mb-2"></i>
                            <div class="text-sm font-semibold">Deposit Funds</div>
                        </a>
                        <a href="{{ route('payment.withdraw') }}" class="p-4 bg-blue-500 text-white rounded-xl text-center hover:bg-blue-600 transition-colors block">
                            <i class="fas fa-minus-circle text-lg mb-2"></i>
                            <div class="text-sm font-semibold">Withdraw</div>
                        </a>
                    </div>
                    
                    <!-- Recent Transactions -->
                    <div>
                        <h4 class="font-semibold text-gray-900 mb-3">Recent Transactions</h4>
                        <div class="space-y-2">
                            <div class="p-3 bg-gray-50 rounded-lg flex justify-between items-center">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-plus text-green-600"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">Deposit</p>
                                        <p class="text-xs text-gray-500">Today</p>
                                    </div>
                                </div>
                                <span class="font-semibold text-green-600">+MWK 1,000,000</span>
                            </div>
                            <div class="p-3 bg-gray-50 rounded-lg flex justify-between items-center">
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                                        <i class="fas fa-minus text-red-600"></i>
                                    </div>
                                    <div>
                                        <p class="font-medium text-gray-900">Loan Funded</p>
                                        <p class="text-xs text-gray-500">Yesterday</p>
                                    </div>
                                </div>
                                <span class="font-semibold text-red-600">-MWK 500,000</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Apply Loan Page -->
            <div x-show="currentPage === 'apply'" x-transition class="space-y-4">
                <div class="card">
                    <h2 class="card-title">Apply for Loan</h2>
                    
                    <!-- Loan Amount -->
                    <div class="form-group">
                        <label class="form-label">Loan Amount</label>
                        <div class="loan-options-grid">
                            <template x-for="option in loanOptions" :key="option.id">
                                <div @click="selectLoanOption(option)" 
                                     class="loan-option" 
                                     :class="{ 'selected': selectedLoanOption?.id === option.id }">
                                    <div class="loan-option-amount" x-text="formatCurrency(option.amount)"></div>
                                    <div class="loan-option-label" x-text="option.label"></div>
                                    <div class="text-xs mt-1" x-text="option.interest"></div>
                                </div>
                            </template>
                        </div>
                        
                        <div class="mt-4">
                            <label class="form-label">Or enter custom amount</label>
                            <input type="number" x-model="loanAmount" class="form-input" placeholder="Enter amount">
                        </div>
                    </div>

                    <!-- Loan Purpose -->
                    <div class="form-group">
                        <label class="form-label">Loan Purpose</label>
                        <select x-model="loanPurpose" class="form-select">
                            <option value="Emergency expenses">🚑 Emergency expenses</option>
                            <option value="Home improvement">🏠 Home improvement</option>
                            <option value="Education">🎓 Education</option>
                            <option value="Medical bills">🏥 Medical bills</option>
                            <option value="Business">💼 Business</option>
                        </select>
                    </div>

                    <!-- Repayment Period -->
                    <div class="form-group">
                        <label class="form-label">Repayment Period</label>
                        <div class="grid grid-cols-2 gap-2">
                            <template x-for="period in repaymentPeriods" :key="period">
                                <button @click="repaymentPeriod = period"
                                        class="p-3 rounded-lg text-sm font-medium transition-all duration-300"
                                        :class="repaymentPeriod === period ? 
                                               'bg-green-500 text-white shadow-lg' : 
                                               'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                                        x-text="period">
                                </button>
                            </template>
                        </div>
                    </div>

                    <!-- Loan Summary -->
                    <div class="bg-green-50 rounded-xl p-4 mt-6">
                        <h4 class="font-semibold text-gray-900 mb-3">Loan Summary</h4>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Loan Amount</span>
                                <span class="font-semibold" x-text="formatCurrency(loanAmount)"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Interest Rate</span>
                                <span class="font-semibold" x-text="selectedLoanOption ? selectedLoanOption.interest : '8.5%'"></span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Processing Fee</span>
                                <span class="font-semibold">MWK 26,250</span>
                            </div>
                            <div class="border-t border-green-200 pt-2 mt-2">
                                <div class="flex justify-between font-semibold">
                                    <span>Total Repayment</span>
                                    <span class="text-green-600" x-text="formatCurrency((loanAmount || 0) * 1.085 + 26250)"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <button @click="submitLoanApplication()" class="btn btn-primary w-full mt-6">
                        <i class="fas fa-paper-plane"></i>
                        Apply for Loan
                    </button>
                </div>
            </div>

            <!-- My Loans Page -->
            <div x-show="currentPage === 'loans'" x-transition class="space-y-4">
                <div class="card">
                    <h2 class="card-title">My Loans</h2>
                    
                    <!-- Loan Filters -->
                    <div class="flex space-x-2 overflow-x-auto pb-2 mb-4">
                        <template x-for="filter in loanFilters" :key="filter">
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
                    <div class="space-y-3">
                        <template x-for="loan in filteredLoans" :key="loan.id">
                            <div class="border border-gray-200 rounded-xl p-4 hover:border-green-300 transition-colors">
                                <div class="flex justify-between items-start mb-3">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-12 h-12 rounded-xl flex items-center justify-center text-white"
                                             :class="{
                                                 'bg-green-500': loan.status === 'Active',
                                                 'bg-yellow-500': loan.status === 'Pending',
                                                 'bg-blue-500': loan.status === 'Completed'
                                             }">
                                            <i class="fas" 
                                               :class="{
                                                   'fa-check-circle': loan.status === 'Active',
                                                   'fa-clock': loan.status === 'Pending',
                                                   'fa-flag-checkered': loan.status === 'Completed'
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

                                <div class="grid grid-cols-2 gap-4 mb-3">
                                    <div>
                                        <p class="text-gray-500 text-sm">Loan Amount</p>
                                        <p class="text-gray-900 font-bold" x-text="formatCurrency(loan.amount)"></p>
                                    </div>
                                    <div>
                                        <p class="text-gray-500 text-sm">Due Date</p>
                                        <p class="text-gray-900 font-bold" x-text="loan.due_date"></p>
                                    </div>
                                </div>

                                <div x-show="loan.status === 'Active'" class="mb-3">
                                    <div class="flex justify-between text-sm mb-1">
                                        <span class="text-gray-600">Progress</span>
                                        <span class="text-gray-900 font-semibold" x-text="Math.round((30 - loan.due_days) / 30 * 100) + '%'"></span>
                                    </div>
                                    <div class="progress-bar">
                                        <div class="progress-fill" :style="'width: ' + Math.round((30 - loan.due_days) / 30 * 100) + '%'"></div>
                                    </div>
                                </div>

                                <div class="flex space-x-2" x-show="loan.status === 'Active'">
                                    <button @click="makeRepayment(loan.id)" class="flex-1 btn btn-primary btn-sm">
                                        <i class="fas fa-credit-card"></i> Pay Now
                                    </button>
                                    <button class="flex-1 btn btn-secondary btn-sm">
                                        <i class="fas fa-eye"></i> Details
                                    </button>
                                </div>
                            </div>
                        </template>

                        <div x-show="filteredLoans.length === 0" class="text-center py-12 text-gray-500">
                            <i class="fas fa-hand-holding-usd text-4xl mb-4 opacity-50"></i>
                            <h3 class="text-lg font-semibold mb-2">No loans found</h3>
                            <p class="mb-6">Get started with your first loan application</p>
                            <button @click="changePage('apply')" class="btn btn-primary">
                                Apply for Loan
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Analytics Page -->
            <div x-show="currentPage === 'analytics'" x-transition class="space-y-4">
                <div class="card">
                    <h2 class="card-title">Financial Analytics</h2>
                    
                    <!-- Trust Score -->
                    <div class="text-center mb-6">
                        <div class="w-32 h-32 mx-auto mb-4 relative">
                            <canvas id="trustScoreChart"></canvas>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-gray-900" x-text="trustScore"></div>
                                    <div class="text-sm text-gray-600">Trust Score</div>
                                </div>
                            </div>
                        </div>
                        <p class="text-gray-600" x-text="trustScore >= 80 ? 'Excellent! Keep it up! 🎉' : 'Good! Room for improvement'"></p>
                    </div>

                    <!-- Financial Metrics -->
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div class="text-center p-4 bg-green-50 rounded-xl">
                            <i class="fas fa-wallet text-green-600 text-xl mb-2"></i>
                            <div class="text-lg font-bold text-gray-900" x-text="formatCurrency(balance)"></div>
                            <div class="text-sm text-gray-600">Balance</div>
                        </div>
                        <div class="text-center p-4 bg-blue-50 rounded-xl">
                            <i class="fas fa-chart-line text-blue-600 text-xl mb-2"></i>
                            <div class="text-lg font-bold text-gray-900" x-text="onTimePayments + '%'"></div>
                            <div class="text-sm text-gray-600">On-time Payments</div>
                        </div>
                    </div>

                    <!-- Spending Chart -->
                    <div class="bg-gray-50 rounded-xl p-4">
                        <h4 class="font-semibold text-gray-900 mb-4">Loan History</h4>
                        <div class="h-48">
                            <canvas id="spendingChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Profile Page -->
            <div x-show="currentPage === 'profile'" x-transition class="space-y-4">
                <div class="card text-center">
                    <div class="w-20 h-20 bg-gradient-to-r from-green-500 to-blue-600 rounded-full flex items-center justify-center text-white text-2xl font-bold mx-auto mb-4">
                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 mb-1">{{ Auth::user()->name }}</h2>
                    <p class="text-gray-500 mb-4">{{ Auth::user()->email }}</p>
                    <div class="flex space-x-2 mb-4">
                        <button class="btn btn-primary flex-1">
                            <i class="fas fa-edit"></i> Edit Profile
                        </button>
                        <button class="btn btn-secondary flex-1">
                            <i class="fas fa-shield-alt"></i> Verify ID
                        </button>
                    </div>
                    
                    <!-- Logout Button -->
                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <button type="submit" class="btn w-full bg-red-600 hover:bg-red-700 text-white">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>

                <!-- Stats Grid -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="card text-center">
                        <div class="text-2xl font-bold text-gray-900 mb-1" x-text="stats.active_loans"></div>
                        <p class="text-gray-500 text-sm">Active Loans</p>
                    </div>
                    <div class="card text-center">
                        <div class="text-2xl font-bold text-gray-900 mb-1" x-text="formatCurrency(stats.total_lent)"></div>
                        <p class="text-gray-500 text-sm">Total Lent</p>
                    </div>
                </div>
            </div>

            <!-- Settings Page -->
            <div x-show="currentPage === 'settings'" x-transition class="space-y-4">
                <div class="card">
                    <h2 class="card-title">Settings</h2>
                    <div class="space-y-4">
                        <!-- Notification Settings -->
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-3">Notifications</h4>
                            <div class="space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-700">Push Notifications</span>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer" checked>
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                                    </label>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-700">Email Notifications</span>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer" checked>
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Security Settings -->
                        <div>
                            <h4 class="font-semibold text-gray-900 mb-3">Security</h4>
                            <div class="space-y-3">
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-700">Biometric Login</span>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Support Page -->
            <div x-show="currentPage === 'support'" x-transition class="space-y-4">
                <div class="card">
                    <h2 class="card-title">Help & Support</h2>
                    
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <button class="p-4 bg-white border border-gray-200 rounded-xl text-center hover:border-green-300 transition-colors">
                            <div class="w-12 h-12 bg-green-500 rounded-2xl flex items-center justify-center text-white mx-auto mb-3">
                                <i class="fas fa-phone-alt"></i>
                            </div>
                            <span class="text-gray-700 font-semibold text-sm">Call Us</span>
                            <p class="text-gray-500 text-xs mt-1">+265 123 4567</p>
                        </button>
                        
                        <button class="p-4 bg-white border border-gray-200 rounded-xl text-center hover:border-green-300 transition-colors">
                            <div class="w-12 h-12 bg-blue-500 rounded-2xl flex items-center justify-center text-white mx-auto mb-3">
                                <i class="fas fa-comments"></i>
                            </div>
                            <span class="text-gray-700 font-semibold text-sm">Live Chat</span>
                            <p class="text-gray-500 text-xs mt-1">24/7 Available</p>
                        </button>
                    </div>

                    <!-- FAQ Section -->
                    <div class="space-y-3">
                        <h4 class="font-semibold text-gray-900">Frequently Asked Questions</h4>
                        <div class="space-y-2">
                            <div class="p-3 bg-gray-50 rounded-lg">
                                <h5 class="font-medium text-gray-900">How do I apply for a loan?</h5>
                                <p class="text-sm text-gray-600 mt-1">Go to the "Get Loan" section, choose your amount and purpose, and submit your application.</p>
                            </div>
                            <div class="p-3 bg-gray-50 rounded-lg">
                                <h5 class="font-medium text-gray-900">What is the maximum loan amount?</h5>
                                <p class="text-sm text-gray-600 mt-1">Premium members can borrow up to MWK 8,750,000 based on trust score.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- Mobile Bottom Navigation -->
        <nav class="mobile-bottom-nav">
            <template x-for="nav in mobileNavItems" :key="nav.page">
                <button class="mobile-nav-item" :class="{ 'active': currentPage === nav.page }" 
                        @click="changePage(nav.page)">
                    <div class="icon">
                        <i class="fas" :class="nav.icon"></i>
                    </div>
                    <span x-text="nav.label"></span>
                </button>
            </template>
        </nav>
    </div>

    <!-- Desktop Layout -->
    <div class="desktop-layout" x-data="loanApp">
        <!-- Desktop Sidebar -->
        <aside class="desktop-sidebar">
            <div class="desktop-sidebar-header">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-blue-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-bolt text-white text-xl"></i>
                    </div>
                    <div>
                        <h2 class="text-white font-bold text-lg">QuickLoan</h2>
                        <p class="text-gray-300 text-sm">Financial Freedom</p>
                    </div>
                </div>
            </div>
            
            <nav class="desktop-sidebar-nav">
                <template x-for="nav in desktopNavItems" :key="nav.page">
                    <button class="desktop-nav-item" :class="{ 'active': currentPage === nav.page }"
                           @click="changePage(nav.page)">
                        <div class="icon">
                            <i class="fas" :class="nav.icon"></i>
                        </div>
                        <span x-text="nav.label"></span>
                    </button>
                </template>
            </nav>
            
            <div class="p-4 border-t border-gray-700 mt-auto">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center text-white font-bold">
                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                    </div>
                    <div class="flex-1">
                        <p class="text-white text-sm font-medium">{{ Auth::user()->name }}</p>
                        <p class="text-gray-400 text-xs">Premium Account</p>
                    </div>
                </div>
            </div>
        </aside>

        <!-- Desktop Main Content -->
        <main class="desktop-main">
            <!-- Desktop Header -->
            <header class="desktop-header">
                <div class="flex items-center space-x-4">
                    <h1 class="text-2xl font-bold text-gray-900" x-text="currentPageTitle"></h1>
                </div>
                
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-2 bg-gray-100 rounded-lg px-3 py-2">
                        <i class="fas fa-wallet text-green-600"></i>
                        <span class="font-semibold" x-text="formatCurrency(balance)"></span>
                    </div>
                    
                    <button @click="notificationsOpen = !notificationsOpen" class="p-2 rounded-lg hover:bg-gray-100 transition-colors relative">
                        <i class="fas fa-bell text-gray-600"></i>
                        <span x-show="unreadNotifications > 0" class="notification-badge" x-text="unreadNotifications"></span>
                    </button>
                    
                    <div class="w-8 h-8 bg-green-500 rounded-full flex items-center justify-center text-white font-bold text-sm">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                </div>
            </header>

            <!-- Desktop Notifications -->
            <div x-show="notificationsOpen" x-transition
                 class="fixed top-20 right-8 w-96 bg-white rounded-xl shadow-2xl border border-gray-200 z-50">
                <div class="p-4 border-b border-gray-200">
                    <h3 class="font-semibold text-gray-900">Notifications</h3>
                </div>
                <div class="max-h-96 overflow-y-auto">
                    <template x-for="notification in notifications" :key="notification.id">
                        <div class="p-4 border-b border-gray-100 hover:bg-gray-50 transition-colors">
                            <div class="flex items-start space-x-3">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center" 
                                     :class="{
                                         'bg-green-100 text-green-600': notification.type === 'success',
                                         'bg-blue-100 text-blue-600': notification.type === 'info',
                                         'bg-yellow-100 text-yellow-600': notification.type === 'warning'
                                     }">
                                    <i class="fas" :class="notification.icon"></i>
                                </div>
                                <div class="flex-1">
                                    <p class="font-medium text-gray-900" x-text="notification.title"></p>
                                    <p class="text-sm text-gray-600 mt-1" x-text="notification.message"></p>
                                    <p class="text-xs text-gray-500 mt-2" x-text="notification.time"></p>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Desktop Content Area -->
            <div class="desktop-content">
                <!-- Dashboard Page -->
                <div x-show="currentPage === 'dashboard'" x-transition>
                    <!-- Stats Overview -->
                    <div class="stats-grid mb-8">
                        <div class="stat-card">
                            <div class="stat-value" x-text="formatCurrency(balance)"></div>
                            <div class="stat-label">Available Balance</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-value" x-text="trustScore"></div>
                            <div class="stat-label">Trust Score</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-value" x-text="loans.length"></div>
                            <div class="stat-label">Total Loans</div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-value" x-text="rewardsPoints"></div>
                            <div class="stat-label">Reward Points</div>
                        </div>
                    </div>
                    
                    <!-- Main Content Grid -->
                    <div class="desktop-grid">
                        <!-- Pending Loan Requests -->
                        <div class="desktop-card desktop-card-lg">
                            <div class="card-header">
                                <h3 class="card-title">Pending Loan Requests</h3>
                                <span class="text-gray-600 text-sm">{{ $pendingRequests->count() }} requests</span>
                            </div>
                            <div class="space-y-4">
                                @forelse($pendingRequests ?? [] as $request)
                                    <div class="border border-gray-200 rounded-lg p-4 hover:border-green-300 transition-colors">
                                        <div class="flex items-start justify-between mb-3">
                                            <div class="flex items-center space-x-3">
                                                <div class="w-12 h-12 bg-yellow-100 rounded-lg flex items-center justify-center">
                                                    <i class="fas fa-user text-yellow-600"></i>
                                                </div>
                                                <div>
                                                    <h4 class="font-semibold text-gray-900">{{ $request->borrower->name }}</h4>
                                                    <p class="text-sm text-gray-600">{{ $request->purpose }}</p>
                                                    <p class="text-xs text-gray-500">Trust Score: {{ $request->borrower->trust_score ?? 50 }}</p>
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <div class="font-bold text-gray-900">MWK {{ number_format($request->amount, 0) }}</div>
                                                <p class="text-xs text-gray-600">{{ $request->repayment_period_months }} months</p>
                                            </div>
                                        </div>
                                        
                                        <div class="bg-green-50 rounded-lg p-3 mb-3">
                                            <p class="text-sm text-gray-700">
                                                <strong>Your Earnings:</strong> MWK {{ number_format($request->lender_earnings, 0) }}
                                                <span class="text-xs text-gray-600">({{ $request->interest_rate }}% interest - 15% platform fee)</span>
                                            </p>
                                        </div>
                                        
                                        <div class="flex space-x-2">
                                            <form action="{{ route('lender.loans.approve', $request->id) }}" method="POST" class="flex-1">
                                                @csrf
                                                <button type="submit" class="w-full btn btn-sm bg-green-600 hover:bg-green-700 text-white">
                                                    <i class="fas fa-check"></i> Approve
                                                </button>
                                            </form>
                                            <form action="{{ route('lender.loans.reject', $request->id) }}" method="POST" class="flex-1">
                                                @csrf
                                                <button type="submit" class="w-full btn btn-sm bg-red-600 hover:bg-red-700 text-white">
                                                    <i class="fas fa-times"></i> Reject
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-12 text-gray-500">
                                        <i class="fas fa-inbox text-4xl mb-3 opacity-50"></i>
                                        <p>No pending loan requests</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                        
                        <!-- Recent Loans -->
                        <div class="desktop-card desktop-card-lg">
                            <div class="card-header">
                                <h3 class="card-title">Recent Loans</h3>
                                <button @click="changePage('loans')" class="btn btn-secondary">View All</button>
                            </div>
                            <div class="space-y-4">
                                <template x-for="loan in loans.slice(0, 5)" :key="loan.id">
                                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                                        <div class="flex items-center space-x-4">
                                            <div class="w-12 h-12 rounded-xl flex items-center justify-center text-white"
                                                 :class="{
                                                     'bg-green-500': loan.status === 'Active',
                                                     'bg-yellow-500': loan.status === 'Pending',
                                                     'bg-blue-500': loan.status === 'Completed'
                                                 }">
                                                <i class="fas" 
                                                   :class="{
                                                       'fa-check-circle': loan.status === 'Active',
                                                       'fa-clock': loan.status === 'Pending',
                                                       'fa-flag-checkered': loan.status === 'Completed'
                                                   }"></i>
                                            </div>
                                            <div>
                                                <h4 class="font-semibold text-gray-900" x-text="loan.purpose"></h4>
                                                <p class="text-sm text-gray-600" x-text="'Applied: ' + loan.applied_date"></p>
                                            </div>
                                        </div>
                                        <div class="text-right">
                                            <div class="font-bold text-gray-900" x-text="formatCurrency(loan.amount)"></div>
                                            <span class="status-badge" :class="'status-' + loan.status.toLowerCase()" 
                                                  x-text="loan.status"></span>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                        
                        <!-- Quick Actions -->
                        <div class="desktop-card">
                            <div class="card-header">
                                <h3 class="card-title">Quick Actions</h3>
                            </div>
                            <div class="space-y-3">
                                <button @click="changePage('apply')" class="w-full btn btn-primary justify-start">
                                    <i class="fas fa-plus"></i>Apply for Loan
                                </button>
                                <button @click="changePage('loans')" class="w-full btn btn-secondary justify-start">
                                    <i class="fas fa-list"></i>View All Loans
                                </button>
                                <button @click="changePage('analytics')" class="w-full btn btn-secondary justify-start">
                                    <i class="fas fa-chart-line"></i>Financial Analytics
                                </button>
                            </div>
                        </div>

                        <!-- Trust Score -->
                        <div class="desktop-card">
                            <div class="card-header">
                                <h3 class="card-title">Trust Score</h3>
                            </div>
                            <div class="text-center">
                                <div class="w-32 h-32 mx-auto mb-4 relative">
                                    <canvas id="desktopTrustScoreChart"></canvas>
                                    <div class="absolute inset-0 flex items-center justify-center">
                                        <div class="text-center">
                                            <div class="text-2xl font-bold text-gray-900" x-text="trustScore"></div>
                                            <div class="text-sm text-gray-600">Score</div>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-gray-600" x-text="trustScore >= 80 ? 'Excellent! 🎉' : 'Good standing'"></p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Apply Loan Page -->
                <div x-show="currentPage === 'apply'" x-transition>
                    <div class="desktop-grid">
                        <div class="desktop-card">
                            <h3 class="card-title mb-6">Loan Application</h3>
                            
                            <div class="space-y-6">
                                <!-- Loan Amount -->
                                <div>
                                    <label class="form-label">Loan Amount</label>
                                    <div class="loan-options-grid">
                                        <template x-for="option in loanOptions" :key="option.id">
                                            <div @click="selectLoanOption(option)" 
                                                 class="loan-option" 
                                                 :class="{ 'selected': selectedLoanOption?.id === option.id }">
                                                <div class="loan-option-amount" x-text="formatCurrency(option.amount)"></div>
                                                <div class="loan-option-label" x-text="option.label"></div>
                                                <div class="text-xs mt-1" x-text="option.interest"></div>
                                            </div>
                                        </template>
                                    </div>
                                    
                                    <div class="mt-4">
                                        <input type="number" x-model="loanAmount" class="form-input" placeholder="Or enter custom amount">
                                    </div>
                                </div>

                                <!-- Loan Purpose -->
                                <div>
                                    <label class="form-label">Loan Purpose</label>
                                    <select x-model="loanPurpose" class="form-select">
                                        <option value="Emergency expenses">🚑 Emergency expenses</option>
                                        <option value="Home improvement">🏠 Home improvement</option>
                                        <option value="Education">🎓 Education</option>
                                        <option value="Medical bills">🏥 Medical bills</option>
                                        <option value="Business">💼 Business</option>
                                    </select>
                                </div>

                                <!-- Repayment Period -->
                                <div>
                                    <label class="form-label">Repayment Period</label>
                                    <div class="grid grid-cols-4 gap-2">
                                        <template x-for="period in repaymentPeriods" :key="period">
                                            <button @click="repaymentPeriod = period"
                                                    class="p-3 rounded-lg text-sm font-medium transition-all duration-300"
                                                    :class="repaymentPeriod === period ? 
                                                           'bg-green-500 text-white shadow-lg' : 
                                                           'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                                                    x-text="period">
                                            </button>
                                        </template>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="desktop-card">
                            <h3 class="card-title mb-6">Loan Summary</h3>
                            
                            <div class="space-y-4">
                                <div class="bg-green-50 rounded-xl p-6">
                                    <h4 class="font-semibold text-gray-900 mb-4">Loan Details</h4>
                                    <div class="space-y-3 text-sm">
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Loan Amount</span>
                                            <span class="font-semibold" x-text="formatCurrency(loanAmount)"></span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Interest Rate</span>
                                            <span class="font-semibold" x-text="selectedLoanOption ? selectedLoanOption.interest : '8.5%'"></span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span class="text-gray-600">Processing Fee</span>
                                            <span class="font-semibold">MWK 26,250</span>
                                        </div>
                                        <div class="border-t border-green-200 pt-3 mt-2">
                                            <div class="flex justify-between font-semibold text-lg">
                                                <span>Total Repayment</span>
                                                <span class="text-green-600" x-text="formatCurrency((loanAmount || 0) * 1.085 + 26250)"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <button @click="submitLoanApplication()" class="w-full btn btn-primary btn-lg">
                                    <i class="fas fa-paper-plane"></i>
                                    Submit Application
                                </button>

                                <div class="text-center text-sm text-gray-600">
                                    <p>✅ Instant approval</p>
                                    <p>🔒 Secure & encrypted</p>
                                    <p>⚡ Funds in minutes</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- My Loans Page -->
                <div x-show="currentPage === 'loans'" x-transition>
                    <div class="desktop-card">
                        <div class="card-header">
                            <h2 class="card-title">My Loans</h2>
                            <div class="flex space-x-2">
                                <template x-for="filter in loanFilters" :key="filter">
                                    <button @click="loanFilter = filter"
                                            class="px-4 py-2 rounded-full text-sm font-medium transition-all duration-300"
                                            :class="loanFilter === filter ? 
                                                   'bg-green-500 text-white shadow-lg' : 
                                                   'bg-gray-100 text-gray-700 hover:bg-gray-200'"
                                            x-text="filter">
                                    </button>
                                </template>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead>
                                    <tr class="border-b border-gray-200">
                                        <th class="text-left py-3 px-4 font-semibold text-gray-900">Loan Purpose</th>
                                        <th class="text-left py-3 px-4 font-semibold text-gray-900">Amount</th>
                                        <th class="text-left py-3 px-4 font-semibold text-gray-900">Status</th>
                                        <th class="text-left py-3 px-4 font-semibold text-gray-900">Applied Date</th>
                                        <th class="text-left py-3 px-4 font-semibold text-gray-900">Due Date</th>
                                        <th class="text-left py-3 px-4 font-semibold text-gray-900">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <template x-for="loan in filteredLoans" :key="loan.id">
                                        <tr class="border-b border-gray-100 hover:bg-gray-50 transition-colors">
                                            <td class="py-3 px-4">
                                                <div class="flex items-center space-x-3">
                                                    <div class="w-10 h-10 rounded-lg flex items-center justify-center text-white"
                                                         :class="{
                                                             'bg-green-500': loan.status === 'Active',
                                                             'bg-yellow-500': loan.status === 'Pending',
                                                             'bg-blue-500': loan.status === 'Completed'
                                                         }">
                                                        <i class="fas fa-hand-holding-usd"></i>
                                                    </div>
                                                    <span class="font-medium" x-text="loan.purpose"></span>
                                                </div>
                                            </td>
                                            <td class="py-3 px-4 font-semibold" x-text="formatCurrency(loan.amount)"></td>
                                            <td class="py-3 px-4">
                                                <span class="status-badge" :class="'status-' + loan.status.toLowerCase()" 
                                                      x-text="loan.status"></span>
                                            </td>
                                            <td class="py-3 px-4 text-gray-600" x-text="loan.applied_date"></td>
                                            <td class="py-3 px-4 text-gray-600" x-text="loan.due_date"></td>
                                            <td class="py-3 px-4">
                                                <div class="flex space-x-2">
                                                    <button x-show="loan.status === 'Active'" 
                                                            @click="makeRepayment(loan.id)"
                                                            class="btn btn-primary btn-sm">
                                                        <i class="fas fa-credit-card"></i> Pay
                                                    </button>
                                                    <button class="btn btn-secondary btn-sm">
                                                        <i class="fas fa-eye"></i> View
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                            
                            <div x-show="filteredLoans.length === 0" class="text-center py-12 text-gray-500">
                                <i class="fas fa-hand-holding-usd text-4xl mb-4 opacity-50"></i>
                                <h3 class="text-lg font-semibold mb-2">No loans found</h3>
                                <p class="mb-6">Get started with your first loan application</p>
                                <button @click="changePage('apply')" class="btn btn-primary">
                                    Apply for Loan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Analytics Page -->
                <div x-show="currentPage === 'analytics'" x-transition>
                    <div class="desktop-grid">
                        <div class="desktop-card">
                            <h3 class="card-title mb-6">Financial Overview</h3>
                            <div class="space-y-6">
                                <div class="text-center">
                                    <div class="w-48 h-48 mx-auto mb-4 relative">
                                        <canvas id="desktopTrustScoreChart"></canvas>
                                        <div class="absolute inset-0 flex items-center justify-center">
                                            <div class="text-center">
                                                <div class="text-3xl font-bold text-gray-900" x-text="trustScore"></div>
                                                <div class="text-sm text-gray-600">Trust Score</div>
                                            </div>
                                        </div>
                                    </div>
                                    <p class="text-gray-600" x-text="trustScore >= 80 ? 'Excellent financial health! 🎉' : 'Good standing'"></p>
                                </div>
                                
                                <div class="space-y-4">
                                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                                        <span class="text-gray-700">On-time Payments</span>
                                        <span class="font-semibold" x-text="onTimePayments + '%'"></span>
                                    </div>
                                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                                        <span class="text-gray-700">Credit Utilization</span>
                                        <span class="font-semibold" x-text="creditUtilization + '%'"></span>
                                    </div>
                                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                                        <span class="text-gray-700">Account Age</span>
                                        <span class="font-semibold" x-text="accountAge + '%'"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="desktop-card desktop-card-lg">
                            <h3 class="card-title mb-6">Loan History & Trends</h3>
                            <div class="h-80">
                                <canvas id="desktopSpendingChart"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Profile Page -->
                <div x-show="currentPage === 'profile'" x-transition>
                    <div class="desktop-grid">
                        <div class="desktop-card">
                            <h3 class="card-title mb-6">Profile Information</h3>
                            <div class="space-y-6">
                                <div class="flex items-center space-x-4">
                                    <div class="w-20 h-20 bg-gradient-to-r from-green-500 to-blue-600 rounded-full flex items-center justify-center text-white text-2xl font-bold">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                                    </div>
                                    <div>
                                        <h2 class="text-xl font-bold text-gray-900">{{ Auth::user()->name }}</h2>
                                        <p class="text-gray-600">{{ Auth::user()->email }}</p>
                                        <p class="text-sm text-green-600 font-semibold">Premium Member</p>
                                    </div>
                                </div>
                                
                                <div class="space-y-4">
                                    <button class="w-full btn btn-primary justify-start">
                                        <i class="fas fa-edit"></i> Edit Profile
                                    </button>
                                    <button class="w-full btn btn-secondary justify-start">
                                        <i class="fas fa-shield-alt"></i> Security Settings
                                    </button>
                                    <button class="w-full btn btn-secondary justify-start">
                                        <i class="fas fa-download"></i> Download Statements
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="desktop-card">
                            <h3 class="card-title mb-6">Account Statistics</h3>
                            <div class="space-y-4">
                                <div class="grid grid-cols-2 gap-4">
                                    <div class="text-center p-4 bg-green-50 rounded-xl">
                                        <div class="text-2xl font-bold text-green-600" x-text="stats.active_loans"></div>
                                        <div class="text-sm text-gray-600">Active Loans</div>
                                    </div>
                                    <div class="text-center p-4 bg-blue-50 rounded-xl">
                                        <div class="text-2xl font-bold text-blue-600" x-text="formatCurrency(stats.total_lent)"></div>
                                        <div class="text-sm text-gray-600">Total Lent</div>
                                    </div>
                                </div>
                                
                                <div class="space-y-3">
                                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                                        <span class="text-gray-700">Member Since</span>
                                        <span class="font-semibold">2022</span>
                                    </div>
                                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                                        <span class="text-gray-700">Account Status</span>
                                        <span class="status-badge status-active">Verified</span>
                                    </div>
                                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                                        <span class="text-gray-700">Loan Limit</span>
                                        <span class="font-semibold">MWK 8,750,000</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Loan Package Page -->
                <div x-show="currentPage === 'package'" x-transition>
                    <div class="desktop-grid">
                        <div class="desktop-card desktop-card-lg">
                            <h3 class="card-title mb-4">My Loan Package</h3>
                            <p class="text-gray-600 mb-6">Configure your lending terms and availability</p>
                            
                            <!-- Active Status -->
                            <div class="mb-6 p-6 bg-{{ $lenderProfile->is_active ? 'green' : 'gray' }}-50 rounded-xl">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <h4 class="font-semibold text-gray-900 text-lg">Package Status</h4>
                                        <p class="text-gray-600 mt-1">{{ $lenderProfile->is_active ? 'Active - Accepting loan applications' : 'Inactive - Not accepting applications' }}</p>
                                    </div>
                                    <form id="toggleStatusFormDesktop" method="POST" action="{{ route('lender.profile.update') }}">
                                        @csrf
                                        <input type="hidden" name="is_active" value="{{ $lenderProfile->is_active ? '0' : '1' }}">
                                        <input type="hidden" name="minimum_loan_amount" value="{{ $lenderProfile->minimum_loan_amount }}">
                                        <input type="hidden" name="maximum_loan_amount" value="{{ $lenderProfile->maximum_loan_amount }}">
                                        <input type="hidden" name="default_interest_rate" value="{{ $lenderProfile->default_interest_rate }}">
                                        <input type="hidden" name="minimum_trust_score" value="{{ $lenderProfile->minimum_trust_score }}">
                                        <input type="hidden" name="bio" value="{{ $lenderProfile->bio }}">
                                        <button type="submit" 
                                                @if(!$lenderProfile->is_active && Auth::user()->lender_balance <= 0) disabled @endif
                                                class="px-6 py-3 rounded-lg font-semibold {{ $lenderProfile->is_active ? 'bg-red-600 hover:bg-red-700' : 'bg-green-600 hover:bg-green-700' }} text-white transition-colors {{ !$lenderProfile->is_active && Auth::user()->lender_balance <= 0 ? 'opacity-50 cursor-not-allowed' : '' }}">
                                            {{ $lenderProfile->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                            
                            @if(!$lenderProfile->is_active && Auth::user()->lender_balance <= 0)
                                <div class="mb-6 p-6 bg-yellow-50 border border-yellow-200 rounded-xl">
                                    <div class="flex items-start space-x-4">
                                        <i class="fas fa-exclamation-triangle text-yellow-600 text-2xl mt-1"></i>
                                        <div class="flex-1">
                                            <h4 class="font-semibold text-yellow-900 text-lg">Deposit Required</h4>
                                            <p class="text-yellow-700 mt-2">You must deposit funds before activating your loan package. Borrowers cannot request loans from lenders with zero balance.</p>
                                            <a href="{{ route('payment.deposit') }}" class="inline-block mt-4 px-6 py-3 bg-yellow-600 hover:bg-yellow-700 text-white rounded-lg font-semibold transition-colors">
                                                <i class="fas fa-plus-circle"></i> Deposit Funds Now
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <!-- Loan Package Form -->
                            <form id="loanPackageFormDesktop" method="POST" action="{{ route('lender.profile.update') }}" class="space-y-6">
                                @csrf
                                
                                <div class="grid grid-cols-2 gap-6">
                                    <div class="form-group">
                                        <label class="form-label">Minimum Loan Amount (MWK)</label>
                                        <input type="number" name="minimum_loan_amount" value="{{ $lenderProfile->minimum_loan_amount }}" 
                                               class="form-input" min="100000" step="50000" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="form-label">Maximum Loan Amount (MWK)</label>
                                        <input type="number" name="maximum_loan_amount" value="{{ $lenderProfile->maximum_loan_amount }}"
                                               class="form-input" min="100000" step="50000" required>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Default Interest Rate (%)</label>
                                    <input type="number" name="default_interest_rate" value="{{ $lenderProfile->default_interest_rate }}"
                                           class="form-input" min="1" max="50" step="0.1" required>
                                    <p class="text-sm text-gray-500 mt-2">This is your standard interest rate for borrowers</p>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Minimum Borrower Trust Score</label>
                                    <input type="number" name="minimum_trust_score" value="{{ $lenderProfile->minimum_trust_score }}"
                                           class="form-input" min="0" max="100" required>
                                    <p class="text-sm text-gray-500 mt-2">Only borrowers with this score or higher can apply</p>
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Profile Bio</label>
                                    <textarea name="bio" class="form-input" rows="4" maxlength="500">{{ $lenderProfile->bio }}</textarea>
                                    <p class="text-sm text-gray-500 mt-2">Tell borrowers about your lending philosophy</p>
                                </div>

                                <button type="submit" class="btn btn-primary w-full">
                                    <i class="fas fa-save"></i>
                                    Save Loan Package
                                </button>
                            </form>
                        </div>

                        <!-- Package Preview -->
                        <div class="desktop-card">
                            <h3 class="card-title mb-6">How Borrowers See Your Package</h3>
                            <div class="border border-gray-200 rounded-xl p-6">
                                <div class="flex items-start justify-between mb-4">
                                    <div class="flex items-center space-x-4">
                                        <div class="w-16 h-16 bg-gradient-to-br from-green-600 to-blue-600 rounded-full flex items-center justify-center text-white font-bold text-xl">
                                            {{ strtoupper(substr(Auth::user()->name, 0, 2)) }}
                                        </div>
                                        <div>
                                            <h4 class="font-semibold text-gray-900 text-lg">{{ Auth::user()->name }}</h4>
                                            @if(Auth::user()->is_verified)
                                                <p class="text-sm text-gray-600">
                                                    <i class="fas fa-check-circle text-green-500"></i> Verified
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-lg font-bold text-green-600">{{ $lenderProfile->default_interest_rate }}%</div>
                                        <p class="text-sm text-gray-500">Interest</p>
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-3 mb-4">
                                    <div class="bg-gray-50 rounded-lg p-3">
                                        <p class="text-xs text-gray-600">Min Amount</p>
                                        <p class="text-sm font-semibold">MWK {{ number_format($lenderProfile->minimum_loan_amount) }}</p>
                                    </div>
                                    <div class="bg-gray-50 rounded-lg p-3">
                                        <p class="text-xs text-gray-600">Max Amount</p>
                                        <p class="text-sm font-semibold">MWK {{ number_format($lenderProfile->maximum_loan_amount) }}</p>
                                    </div>
                                </div>
                                @if($lenderProfile->bio)
                                    <p class="text-sm text-gray-600 mb-4">{{ $lenderProfile->bio }}</p>
                                @endif
                                <div class="flex items-center justify-between text-sm text-gray-600 pt-4 border-t">
                                    <div>
                                        <i class="fas fa-chart-line mr-1"></i>
                                        {{ $lenderProfile->completed_loans ?? 0 }} loans completed
                                    </div>
                                    <div>
                                        <i class="fas fa-clock mr-1"></i>
                                        {{ $lenderProfile->active_loans ?? 0 }} active
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Loan Requests Page -->
                <div x-show="currentPage === 'requests'" x-transition>
                    <div class="desktop-grid">
                        <div class="desktop-card desktop-card-lg">
                            <h3 class="card-title mb-4">Pending Loan Requests</h3>
                            <p class="text-gray-600 mb-6">Review and approve loan applications from borrowers</p>
                            
                            <div class="space-y-4">
                                @forelse($pendingRequests ?? [] as $request)
                                    <div class="border border-gray-200 rounded-lg p-6 hover:border-green-300 transition-colors">
                                        <div class="flex items-start justify-between mb-4">
                                            <div class="flex items-center space-x-4">
                                                <div class="w-14 h-14 bg-yellow-100 rounded-lg flex items-center justify-center">
                                                    <i class="fas fa-user text-yellow-600 text-xl"></i>
                                                </div>
                                                <div>
                                                    <h4 class="font-semibold text-gray-900 text-lg">{{ $request->borrower->name }}</h4>
                                                    <p class="text-gray-600">{{ $request->purpose }}</p>
                                                    <p class="text-sm text-gray-500">Trust Score: {{ $request->borrower->trust_score ?? 50 }}</p>
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <div class="font-bold text-gray-900 text-xl">MWK {{ number_format($request->amount, 0) }}</div>
                                                <p class="text-gray-600">{{ $request->repayment_period_months }} months</p>
                                            </div>
                                        </div>
                                        
                                        <div class="bg-green-50 rounded-lg p-4 mb-4">
                                            <p class="text-gray-700">
                                                <strong>Your Earnings:</strong> MWK {{ number_format($request->lender_earnings, 0) }}
                                                <span class="text-sm text-gray-600">({{ $request->interest_rate }}% interest - 15% platform fee)</span>
                                            </p>
                                        </div>
                                        
                                        <div class="flex space-x-3">
                                            <form action="{{ route('lender.loans.approve', $request->id) }}" method="POST" class="flex-1">
                                                @csrf
                                                <button type="submit" class="w-full btn bg-green-600 hover:bg-green-700 text-white">
                                                    <i class="fas fa-check"></i> Approve
                                                </button>
                                            </form>
                                            <form action="{{ route('lender.loans.reject', $request->id) }}" method="POST" class="flex-1">
                                                @csrf
                                                <button type="submit" class="w-full btn bg-red-600 hover:bg-red-700 text-white">
                                                    <i class="fas fa-times"></i> Reject
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-16 text-gray-500">
                                        <i class="fas fa-inbox text-5xl mb-4 opacity-50"></i>
                                        <p class="text-lg">No pending loan requests</p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Wallet Page -->
                <div x-show="currentPage === 'wallet'" x-transition>
                    <div class="desktop-grid">
                        <div class="desktop-card desktop-card-lg">
                            <h3 class="card-title mb-4">Wallet</h3>
                            <p class="text-gray-600 mb-6">Manage your lending funds</p>
                            
                            <!-- Balance Display -->
                            <div class="bg-gradient-to-br from-green-500 to-blue-600 rounded-xl p-8 text-white mb-6">
                                <p class="opacity-90 mb-2">Available Balance</p>
                                <h3 class="text-4xl font-bold" x-text="formatCurrency(balance)"></h3>
                            </div>
                            
                            <!-- Quick Actions -->
                            <div class="grid grid-cols-2 gap-4 mb-8">
                                <a href="{{ route('payment.deposit') }}" class="p-6 bg-green-500 text-white rounded-xl text-center hover:bg-green-600 transition-colors block">
                                    <i class="fas fa-plus-circle text-2xl mb-3"></i>
                                    <div class="font-semibold">Deposit Funds</div>
                                </a>
                                <a href="{{ route('payment.withdraw') }}" class="p-6 bg-blue-500 text-white rounded-xl text-center hover:bg-blue-600 transition-colors block">
                                    <i class="fas fa-minus-circle text-2xl mb-3"></i>
                                    <div class="font-semibold">Withdraw</div>
                                </a>
                            </div>
                            
                            <!-- Recent Transactions -->
                            <div>
                                <h4 class="font-semibold text-gray-900 text-lg mb-4">Recent Transactions</h4>
                                <div class="space-y-3">
                                    <div class="p-4 bg-gray-50 rounded-lg flex justify-between items-center">
                                        <div class="flex items-center space-x-4">
                                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                                <i class="fas fa-plus text-green-600"></i>
                                            </div>
                                            <div>
                                                <p class="font-medium text-gray-900">Deposit</p>
                                                <p class="text-sm text-gray-500">Today</p>
                                            </div>
                                        </div>
                                        <span class="font-semibold text-green-600 text-lg">+MWK 1,000,000</span>
                                    </div>
                                    <div class="p-4 bg-gray-50 rounded-lg flex justify-between items-center">
                                        <div class="flex items-center space-x-4">
                                            <div class="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
                                                <i class="fas fa-minus text-red-600"></i>
                                            </div>
                                            <div>
                                                <p class="font-medium text-gray-900">Loan Funded</p>
                                                <p class="text-sm text-gray-500">Yesterday</p>
                                            </div>
                                        </div>
                                        <span class="font-semibold text-red-600 text-lg">-MWK 500,000</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Settings Page -->
                <div x-show="currentPage === 'settings'" x-transition>
                    <div class="desktop-grid">
                        <div class="desktop-card">
                            <h3 class="card-title mb-6">Notification Settings</h3>
                            <div class="space-y-6">
                                <div class="flex justify-between items-center p-4 bg-gray-50 rounded-lg">
                                    <div>
                                        <p class="font-semibold text-gray-900">Push Notifications</p>
                                        <p class="text-gray-600 text-sm">Receive app notifications</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer" checked>
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                                    </label>
                                </div>
                                
                                <div class="flex justify-between items-center p-4 bg-gray-50 rounded-lg">
                                    <div>
                                        <p class="font-semibold text-gray-900">Email Notifications</p>
                                        <p class="text-gray-600 text-sm">Receive email updates</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer" checked>
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                                    </label>
                                </div>
                                
                                <div class="flex justify-between items-center p-4 bg-gray-50 rounded-lg">
                                    <div>
                                        <p class="font-semibold text-gray-900">SMS Alerts</p>
                                        <p class="text-gray-600 text-sm">Payment reminders via SMS</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <div class="desktop-card">
                            <h3 class="card-title mb-6">Security Settings</h3>
                            <div class="space-y-6">
                                <div class="flex justify-between items-center p-4 bg-gray-50 rounded-lg">
                                    <div>
                                        <p class="font-semibold text-gray-900">Biometric Login</p>
                                        <p class="text-gray-600 text-sm">Use fingerprint or face ID</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                                    </label>
                                </div>
                                
                                <div class="flex justify-between items-center p-4 bg-gray-50 rounded-lg">
                                    <div>
                                        <p class="font-semibold text-gray-900">Two-Factor Authentication</p>
                                        <p class="text-gray-600 text-sm">Extra security layer</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-green-500"></div>
                                    </label>
                                </div>
                                
                                <button class="w-full btn btn-secondary justify-start">
                                    <i class="fas fa-key"></i> Change Password
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Support Page -->
                <div x-show="currentPage === 'support'" x-transition>
                    <div class="desktop-grid">
                        <div class="desktop-card">
                            <h3 class="card-title mb-6">Contact Support</h3>
                            <div class="space-y-6">
                                <div class="grid grid-cols-2 gap-4">
                                    <button class="p-6 bg-white border border-gray-200 rounded-xl text-center hover:border-green-300 transition-colors">
                                        <div class="w-16 h-16 bg-green-500 rounded-2xl flex items-center justify-center text-white mx-auto mb-4">
                                            <i class="fas fa-phone-alt text-xl"></i>
                                        </div>
                                        <span class="text-gray-700 font-semibold">Call Us</span>
                                        <p class="text-gray-500 text-sm mt-2">+265 123 4567</p>
                                    </button>
                                    
                                    <button class="p-6 bg-white border border-gray-200 rounded-xl text-center hover:border-green-300 transition-colors">
                                        <div class="w-16 h-16 bg-blue-500 rounded-2xl flex items-center justify-center text-white mx-auto mb-4">
                                            <i class="fas fa-comments text-xl"></i>
                                        </div>
                                        <span class="text-gray-700 font-semibold">Live Chat</span>
                                        <p class="text-gray-500 text-sm mt-2">24/7 Available</p>
                                    </button>
                                </div>
                                
                                <div class="space-y-4">
                                    <div class="p-4 bg-gray-50 rounded-lg">
                                        <h4 class="font-semibold text-gray-900 mb-2">Email Support</h4>
                                        <p class="text-gray-600">support@quickloan.com</p>
                                    </div>
                                    
                                    <div class="p-4 bg-gray-50 rounded-lg">
                                        <h4 class="font-semibold text-gray-900 mb-2">Visit Us</h4>
                                        <p class="text-gray-600">123 Financial Street, Blantyre</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="desktop-card">
                            <h3 class="card-title mb-6">Frequently Asked Questions</h3>
                            <div class="space-y-4">
                                <div class="p-4 bg-gray-50 rounded-lg">
                                    <h4 class="font-semibold text-gray-900 mb-2">How do I apply for a loan?</h4>
                                    <p class="text-gray-600 text-sm">Simply go to the "Get Loan" section, choose your amount and purpose, and submit your application. Approval is instant!</p>
                                </div>
                                
                                <div class="p-4 bg-gray-50 rounded-lg">
                                    <h4 class="font-semibold text-gray-900 mb-2">What is the maximum loan amount?</h4>
                                    <p class="text-gray-600 text-sm">Premium members can borrow up to MWK 8,750,000 based on their trust score and repayment history.</p>
                                </div>
                                
                                <div class="p-4 bg-gray-50 rounded-lg">
                                    <h4 class="font-semibold text-gray-900 mb-2">How can I improve my trust score?</h4>
                                    <p class="text-gray-600 text-sm">Make timely payments, maintain low credit utilization, and keep your account in good standing to boost your score.</p>
                                </div>
                                
                                <div class="p-4 bg-gray-50 rounded-lg">
                                    <h4 class="font-semibold text-gray-900 mb-2">Are there any hidden fees?</h4>
                                    <p class="text-gray-600 text-sm">No hidden fees! All charges are clearly displayed before you apply. We believe in complete transparency.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Toast Container -->
    <div id="toast-container" class="fixed top-4 left-4 right-4 z-50 space-y-2 lg:top-8 lg:left-auto lg:right-8 lg:max-w-sm"></div>

    <!-- JavaScript Libraries -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios@1.6.2/dist/axios.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- Initialize lender data -->
    <script>
        window.lenderData = {
            balance: {{ $stats['available_balance'] ?? 0 }},
            trustScore: {{ Auth::user()->trust_score ?? 50 }},
            stats: {
                total_lent: {{ $stats['total_lent'] ?? 0 }},
                total_earned: {{ $stats['total_earned'] ?? 0 }},
                active_loans: {{ $stats['active_loans'] ?? 0 }},
                available_balance: {{ $stats['available_balance'] ?? 0 }},
                pending_returns: {{ $stats['pending_returns'] ?? 0 }},
                pending_requests_count: {{ $stats['pending_requests_count'] ?? 0 }}
            },
            pendingRequestsCount: {{ $pendingRequests->count() }},
            recentLoans: @json($recentLoans)
        };
    </script>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('loanApp', () => ({
                // Application state
                currentPage: 'dashboard',
                sidebarOpen: false,
                notificationsOpen: false,
                unreadNotifications: 0,
                
                // Navigation items - LENDER SPECIFIC
                mobileNavItems: [
                    { icon: 'fa-home', label: 'Home', page: 'dashboard' },
                    { icon: 'fa-box', label: 'Package', page: 'package' },
                    { icon: 'fa-file-invoice-dollar', label: 'Requests', page: 'requests' },
                    { icon: 'fa-wallet', label: 'Wallet', page: 'wallet' },
                    { icon: 'fa-user', label: 'Profile', page: 'profile' }
                ],
                
                desktopNavItems: [
                    { icon: 'fa-home', label: 'Dashboard', page: 'dashboard' },
                    { icon: 'fa-box', label: 'Loan Package', page: 'package' },
                    { icon: 'fa-file-invoice-dollar', label: 'Loan Requests', page: 'requests' },
                    { icon: 'fa-hand-holding-usd', label: 'Active Loans', page: 'loans' },
                    { icon: 'fa-wallet', label: 'Wallet', page: 'wallet' },
                    { icon: 'fa-chart-line', label: 'Analytics', page: 'analytics' },
                    { icon: 'fa-cog', label: 'Settings', page: 'settings' },
                    { icon: 'fa-headset', label: 'Support', page: 'support' }
                ],
                
                // User data
                balance: window.lenderData.balance,
                trustScore: window.lenderData.trustScore,
                rewardsPoints: 0,
                
                // Lender stats
                stats: window.lenderData.stats,
                pendingRequestsCount: window.lenderData.pendingRequestsCount,
                
                // Loan application data
                loanAmount: 1000000,
                loanPurpose: 'Emergency expenses',
                repaymentPeriod: '3 Months',
                selectedLoanOption: null,
                loanFilter: 'All',
                
                // Financial metrics
                onTimePayments: 95,
                creditUtilization: 35,
                accountAge: 100,
                loanDiversity: 75,
                
                // Chart instances
                trustScoreChart: null,
                spendingChart: null,
                desktopTrustScoreChart: null,
                desktopSpendingChart: null,
                
                // Loan options
                loanOptions: [
                    { id: 1, amount: 500000, label: 'Quick Cash', period: '1 Month', interest: '5%' },
                    { id: 2, amount: 1000000, label: 'Personal', period: '3 Months', interest: '7%' },
                    { id: 3, amount: 2500000, label: 'Business', period: '6 Months', interest: '8.5%' },
                    { id: 4, amount: 5000000, label: 'Premium', period: '12 Months', interest: '10%' }
                ],
                
                repaymentPeriods: ['1 Month', '3 Months', '6 Months', '12 Months'],
                loanFilters: ['All', 'Active', 'Pending', 'Completed', 'Rejected'],
                
                // Notifications - Will be populated from backend
                notifications: [],
                
                // Loans data - Will be populated from backend
                loans: [],

                // Computed properties
                get currentPageTitle() {
                    const titles = {
                        dashboard: 'Dashboard',
                        package: 'Loan Package',
                        requests: 'Loan Requests',
                        loans: 'Active Loans',
                        wallet: 'Wallet',
                        analytics: 'Analytics',
                        profile: 'Profile',
                        settings: 'Settings',
                        support: 'Support'
                    };
                    return titles[this.currentPage] || 'QuickLoan';
                },

                get filteredLoans() {
                    if (this.loanFilter === 'All') return this.loans;
                    return this.loans.filter(loan => loan.status === this.loanFilter);
                },

                get totalBorrowed() {
                    return this.loans.reduce((sum, loan) => sum + loan.amount, 0);
                },

                // Methods
                init() {
                    this.fetchUserData();
                    this.fetchNotifications();
                    this.startNotificationPolling();
                    // Initialize charts when analytics page is loaded
                    if (this.currentPage === 'analytics') {
                        this.$nextTick(() => {
                            this.initializeCharts();
                        });
                    }
                },

                changePage(page) {
                    this.currentPage = page;
                    // Destroy existing charts before switching pages
                    this.destroyCharts();
                    
                    // Reinitialize charts when switching to analytics
                    if (page === 'analytics') {
                        this.$nextTick(() => {
                            setTimeout(() => this.initializeCharts(), 100);
                        });
                    }
                },

                destroyCharts() {
                    // Destroy mobile charts
                    if (this.trustScoreChart) {
                        this.trustScoreChart.destroy();
                        this.trustScoreChart = null;
                    }
                    if (this.spendingChart) {
                        this.spendingChart.destroy();
                        this.spendingChart = null;
                    }
                    // Destroy desktop charts
                    if (this.desktopTrustScoreChart) {
                        this.desktopTrustScoreChart.destroy();
                        this.desktopTrustScoreChart = null;
                    }
                    if (this.desktopSpendingChart) {
                        this.desktopSpendingChart.destroy();
                        this.desktopSpendingChart = null;
                    }
                },

                async fetchUserData() {
                    try {
                        const response = await axios.get('/api/user-data');
                        if (response.data.success) {
                            const data = response.data.data;
                            this.balance = data.balance;
                            this.trustScore = data.trustScore;
                            this.rewardsPoints = data.rewardsPoints;
                            this.loans = data.loans.map(loan => ({
                                ...loan,
                                due_date: loan.due_date || 'N/A',
                                applied_date: loan.applied_date || 'N/A'
                            }));
                        }
                    } catch (error) {
                        console.error('Error fetching user data:', error);
                        this.showToast('Error loading user data', 'error');
                    }
                },

                async fetchNotifications() {
                    try {
                        const response = await axios.get('/notifications/unread');
                        if (response.data.success) {
                            // Format notifications for display
                            this.notifications = response.data.notifications.map(notification => ({
                                id: notification.id,
                                type: notification.type,
                                icon: notification.icon || 'fa-info-circle',
                                title: notification.title,
                                message: notification.message,
                                time: this.timeAgo(new Date(notification.created_at))
                            }));
                            this.unreadNotifications = response.data.count;
                        }
                    } catch (error) {
                        console.error('Error fetching notifications:', error);
                        // Clear notifications and set count to 0 if API fails
                        this.notifications = [];
                        this.unreadNotifications = 0;
                    }
                },

                startNotificationPolling() {
                    // Poll for new notifications every 30 seconds
                    setInterval(() => {
                        if (!this.notificationsOpen) {
                            this.fetchNotifications();
                        }
                    }, 30000);
                },

                timeAgo(date) {
                    const seconds = Math.floor((new Date() - date) / 1000);
                    
                    let interval = seconds / 31536000;
                    if (interval > 1) {
                        return Math.floor(interval) + " years ago";
                    }
                    
                    interval = seconds / 2592000;
                    if (interval > 1) {
                        return Math.floor(interval) + " months ago";
                    }
                    
                    interval = seconds / 86400;
                    if (interval > 1) {
                        return Math.floor(interval) + " days ago";
                    }
                    
                    interval = seconds / 3600;
                    if (interval > 1) {
                        return Math.floor(interval) + " hours ago";
                    }
                    
                    interval = seconds / 60;
                    if (interval > 1) {
                        return Math.floor(interval) + " minutes ago";
                    }
                    
                    return Math.floor(seconds) + " seconds ago";
                },

                async markNotificationAsRead(notificationId) {
                    try {
                        await axios.post(`/notifications/${notificationId}/read`);
                        // Update local state
                        this.notifications = this.notifications.filter(n => n.id !== notificationId);
                        this.unreadNotifications = Math.max(0, this.unreadNotifications - 1);
                    } catch (error) {
                        console.error('Error marking notification as read:', error);
                    }
                },

                async markAllNotificationsAsRead() {
                    try {
                        await axios.post('/notifications/read-all');
                        // Update local state
                        this.notifications = [];
                        this.unreadNotifications = 0;
                        this.notificationsOpen = false;
                    } catch (error) {
                        console.error('Error marking all notifications as read:', error);
                    }
                },

                initializeCharts() {
                    // Destroy existing charts first
                    this.destroyCharts();

                    // Mobile Trust Score Chart
                    const trustScoreCtx = document.getElementById('trustScoreChart');
                    if (trustScoreCtx) {
                        this.trustScoreChart = new Chart(trustScoreCtx, {
                            type: 'doughnut',
                            data: {
                                labels: ['Trust Score', 'Remaining'],
                                datasets: [{
                                    data: [this.trustScore, 100 - this.trustScore],
                                    backgroundColor: ['#10b981', '#e5e7eb'],
                                    borderWidth: 0
                                }]
                            },
                            options: {
                                cutout: '70%',
                                responsive: true,
                                plugins: {
                                    legend: { display: false },
                                    tooltip: { enabled: false }
                                }
                            }
                        });
                    }

                    // Mobile Spending Chart
                    const spendingCtx = document.getElementById('spendingChart');
                    if (spendingCtx) {
                        this.spendingChart = new Chart(spendingCtx, {
                            type: 'bar',
                            data: {
                                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                                datasets: [{
                                    label: 'Loan Amount',
                                    data: [1200000, 1900000, 1500000, 2500000, 2000000, 1800000],
                                    backgroundColor: '#10b981',
                                    borderRadius: 8
                                }]
                            },
                            options: {
                                responsive: true,
                                plugins: {
                                    legend: { display: false }
                                },
                                scales: {
                                    y: {
                                        beginAtZero: true,
                                        grid: { display: false }
                                    },
                                    x: {
                                        grid: { display: false }
                                    }
                                }
                            }
                        });
                    }

                    // Desktop Trust Score Chart
                    const desktopTrustScoreCtx = document.getElementById('desktopTrustScoreChart');
                    if (desktopTrustScoreCtx) {
                        this.desktopTrustScoreChart = new Chart(desktopTrustScoreCtx, {
                            type: 'doughnut',
                            data: {
                                labels: ['Trust Score', 'Remaining'],
                                datasets: [{
                                    data: [this.trustScore, 100 - this.trustScore],
                                    backgroundColor: ['#10b981', '#e5e7eb'],
                                    borderWidth: 0
                                }]
                            },
                            options: {
                                cutout: '70%',
                                responsive: true,
                                plugins: {
                                    legend: { display: false },
                                    tooltip: { enabled: false }
                                }
                            }
                        });
                    }

                    // Desktop Spending Chart
                    const desktopSpendingCtx = document.getElementById('desktopSpendingChart');
                    if (desktopSpendingCtx) {
                        this.desktopSpendingChart = new Chart(desktopSpendingCtx, {
                            type: 'line',
                            data: {
                                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                                datasets: [{
                                    label: 'Loan Amount',
                                    data: [1200000, 1900000, 1500000, 2500000, 2000000, 1800000],
                                    borderColor: '#10b981',
                                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                                    tension: 0.4,
                                    fill: true
                                }]
                            },
                            options: {
                                responsive: true,
                                plugins: {
                                    legend: { display: false }
                                },
                                scales: {
                                    y: {
                                        beginAtZero: true
                                    }
                                }
                            }
                        });
                    }
                },

                getActiveLoans() {
                    return this.loans.filter(loan => loan.status === 'Active');
                },

                selectLoanOption(option) {
                    this.selectedLoanOption = option;
                    this.loanAmount = option.amount;
                    this.repaymentPeriod = option.period;
                },

                async submitLoanApplication() {
                    if (!this.loanAmount || this.loanAmount < 175000) {
                        this.showToast('Please enter a valid loan amount (min: MWK 175,000)', 'error');
                        return;
                    }

                    try {
                        // Simulate API call
                        const response = await axios.post('/api/submit-loan', {
                            amount: this.loanAmount,
                            purpose: this.loanPurpose,
                            repayment_period: this.repaymentPeriod
                        });

                        if (response.data.success) {
                            this.showToast('🎉 Loan application submitted successfully!', 'success');
                            // Add the new loan to the list
                            this.loans.unshift(response.data.loan);
                            this.rewardsPoints += 50;
                            this.currentPage = 'loans';
                            this.selectedLoanOption = null;
                        }
                    } catch (error) {
                        console.error('Error submitting loan:', error);
                        this.showToast('❌ Error submitting application', 'error');
                    }
                },

                async makeRepayment(loanId = null) {
                    try {
                        // Simulate API call
                        const response = await axios.post('/api/make-repayment', {
                            loan_id: loanId || this.loans.find(l => l.status === 'Active')?.id
                        });

                        if (response.data.success) {
                            this.showToast('✅ Payment processed successfully!', 'success');
                            this.rewardsPoints += 25;
                            this.trustScore = Math.min(this.trustScore + 2, 100);
                            
                            // Update loan status if needed
                            if (loanId) {
                                const loan = this.loans.find(l => l.id === loanId);
                                if (loan) {
                                    loan.status = 'Completed';
                                    loan.completed_date = new Date().toLocaleDateString();
                                }
                            }
                        }
                    } catch (error) {
                        console.error('Error making repayment:', error);
                        this.showToast('❌ Error processing payment', 'error');
                    }
                },

                showToast(message, type = 'info') {
                    const backgroundColor = {
                        success: '#10b981',
                        error: '#ef4444',
                        warning: '#f59e0b',
                        info: '#3b82f6'
                    }[type];

                    Toastify({
                        text: message,
                        duration: 4000,
                        gravity: "top",
                        position: "center",
                        backgroundColor: backgroundColor,
                        stopOnFocus: true,
                        className: "rounded-lg shadow-lg font-medium"
                    }).showToast();
                },

                formatCurrency(amount) {
                    if (!amount) return 'MWK 0.00';
                    return 'MWK ' + amount.toLocaleString('en-MW', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    });
                },

                getProgressColor(percentage) {
                    if (percentage >= 80) return '#10b981';
                    if (percentage >= 60) return '#f59e0b';
                    return '#ef4444';
                }
            }));
        });
    </script>

    <!-- Loan Package Form Handler -->
    <script>
        // Handle loan package form submission
        document.getElementById('loanPackageForm')?.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const data = Object.fromEntries(formData);
            
            try {
                const response = await fetch('{{ route('lender.profile.update') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    Toastify({
                        text: result.message,
                        duration: 3000,
                        gravity: "top",
                        position: "center",
                        backgroundColor: "#10b981",
                        stopOnFocus: true,
                        className: "rounded-lg shadow-lg font-medium"
                    }).showToast();
                    
                    // Reload page to reflect changes
                    setTimeout(() => window.location.reload(), 1500);
                } else {
                    Toastify({
                        text: 'Error updating loan package',
                        duration: 3000,
                        gravity: "top",
                        position: "center",
                        backgroundColor: "#ef4444",
                        stopOnFocus: true,
                        className: "rounded-lg shadow-lg font-medium"
                    }).showToast();
                }
            } catch (error) {
                console.error('Error:', error);
                Toastify({
                    text: 'An error occurred. Please try again.',
                    duration: 3000,
                    gravity: "top",
                    position: "center",
                    backgroundColor: "#ef4444",
                    stopOnFocus: true,
                    className: "rounded-lg shadow-lg font-medium"
                }).showToast();
            }
        });
        
        // Handle toggle status form submission
        document.getElementById('toggleStatusForm')?.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const data = Object.fromEntries(formData);
            
            try {
                const response = await fetch('{{ route('lender.profile.update') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    Toastify({
                        text: result.message,
                        duration: 3000,
                        gravity: "top",
                        position: "center",
                        backgroundColor: "#10b981",
                        stopOnFocus: true,
                        className: "rounded-lg shadow-lg font-medium"
                    }).showToast();
                    
                    // Reload page to reflect changes
                    setTimeout(() => window.location.reload(), 1500);
                } else {
                    // Show error message from server
                    Toastify({
                        text: result.message || 'Error activating package',
                        duration: 5000,
                        gravity: "top",
                        position: "center",
                        backgroundColor: "#ef4444",
                        stopOnFocus: true,
                        className: "rounded-lg shadow-lg font-medium"
                    }).showToast();
                }
            } catch (error) {
                console.error('Error:', error);
                Toastify({
                    text: 'An error occurred. Please try again.',
                    duration: 3000,
                    gravity: "top",
                    position: "center",
                    backgroundColor: "#ef4444",
                    stopOnFocus: true,
                    className: "rounded-lg shadow-lg font-medium"
                }).showToast();
            }
        });
        
        // Handle desktop loan package form submission
        document.getElementById('loanPackageFormDesktop')?.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const data = Object.fromEntries(formData);
            
            try {
                const response = await fetch('{{ route('lender.profile.update') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    Toastify({
                        text: result.message,
                        duration: 3000,
                        gravity: "top",
                        position: "center",
                        backgroundColor: "#10b981",
                        stopOnFocus: true,
                        className: "rounded-lg shadow-lg font-medium"
                    }).showToast();
                    
                    setTimeout(() => window.location.reload(), 1500);
                } else {
                    Toastify({
                        text: result.message || 'Error updating loan package',
                        duration: 5000,
                        gravity: "top",
                        position: "center",
                        backgroundColor: "#ef4444",
                        stopOnFocus: true,
                        className: "rounded-lg shadow-lg font-medium"
                    }).showToast();
                }
            } catch (error) {
                console.error('Error:', error);
                Toastify({
                    text: 'An error occurred. Please try again.',
                    duration: 3000,
                    gravity: "top",
                    position: "center",
                    backgroundColor: "#ef4444",
                    stopOnFocus: true,
                    className: "rounded-lg shadow-lg font-medium"
                }).showToast();
            }
        });
        
        // Handle desktop toggle status form submission
        document.getElementById('toggleStatusFormDesktop')?.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const data = Object.fromEntries(formData);
            
            try {
                const response = await fetch('{{ route('lender.profile.update') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(data)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    Toastify({
                        text: result.message,
                        duration: 3000,
                        gravity: "top",
                        position: "center",
                        backgroundColor: "#10b981",
                        stopOnFocus: true,
                        className: "rounded-lg shadow-lg font-medium"
                    }).showToast();
                    
                    setTimeout(() => window.location.reload(), 1500);
                } else {
                    Toastify({
                        text: result.message || 'Error activating package',
                        duration: 5000,
                        gravity: "top",
                        position: "center",
                        backgroundColor: "#ef4444",
                        stopOnFocus: true,
                        className: "rounded-lg shadow-lg font-medium"
                    }).showToast();
                }
            } catch (error) {
                console.error('Error:', error);
                Toastify({
                    text: 'An error occurred. Please try again.',
                    duration: 3000,
                    gravity: "top",
                    position: "center",
                    backgroundColor: "#ef4444",
                    stopOnFocus: true,
                    className: "rounded-lg shadow-lg font-medium"
                }).showToast();
            }
        });
    </script>
</body>
</html>