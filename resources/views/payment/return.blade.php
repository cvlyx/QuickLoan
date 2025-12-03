<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Status - QuickLoan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #059669 0%, #047857 50%, #1e40af 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 1rem;
        }
        .popup {
            background: #fff;
            padding: 2.5rem;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            text-align: center;
            max-width: 500px;
            width: 100%;
        }
        .icon {
            font-size: 4rem;
            margin-bottom: 1.5rem;
        }
        .icon.success {
            color: #059669;
        }
        .icon.failed {
            color: #ef4444;
        }
        .icon.processing {
            color: #f59e0b;
        }
        .popup h2 {
            color: #1f2937;
            margin-bottom: 1rem;
            font-size: 1.75rem;
        }
        .popup p {
            color: #4b5563;
            line-height: 1.6;
            margin-bottom: 2rem;
        }
        .btn {
            display: inline-block;
            padding: 0.75rem 2rem;
            background: #059669;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        .btn:hover {
            background: #047857;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="popup">
        @if($status === 'success')
            <div class="icon success">
                <i class="fas fa-check-circle"></i>
            </div>
            <h2>Payment Successful!</h2>
        @elseif($status === 'failed')
            <div class="icon failed">
                <i class="fas fa-times-circle"></i>
            </div>
            <h2>Payment Failed</h2>
        @else
            <div class="icon processing">
                <i class="fas fa-spinner fa-spin"></i>
            </div>
            <h2>Processing Payment</h2>
        @endif
        
        <p>{{ $message }}</p>
        
        <!-- Add note about local development -->
        @if(str_contains(request()->url(), '192.168.'))
        <div style="background-color: #fff3cd; border: 1px solid #ffeaa7; border-radius: 8px; padding: 1rem; margin: 1rem 0;">
            <p style="color: #856404; margin: 0;">
                <i class="fas fa-info-circle"></i> 
                <strong>Note:</strong> You're accessing this page via a local network address. 
                If your payment doesn't appear in your account, it may be because the payment 
                callback couldn't reach your local server. In production, this will work properly 
                with a public domain.
            </p>
        </div>
        @endif
        
        <a href="{{ route('lender.dashboard') }}" class="btn">
            <i class="fas fa-home"></i> Back to Dashboard
        </a>
    </div>
</body>
</html>
