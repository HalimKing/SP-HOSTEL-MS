<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Failed - {{ config('app.name', 'Laravel') }}</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/tailwindcss/2.2.19/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-50 min-h-screen flex items-center justify-center px-4">
    <div class="max-w-md w-full">
        <div class="bg-white rounded-lg shadow-lg p-8 text-center">
            <!-- Error Icon -->
            <div class="w-20 h-20 mx-auto mb-6 bg-red-100 rounded-full flex items-center justify-center">
                <i class="fas fa-times-circle text-4xl text-red-500"></i>
            </div>
            
            <!-- Error Message -->
            <h1 class="text-2xl font-bold text-gray-900 mb-2">Payment Failed</h1>
            <p class="text-gray-600 mb-6">
                Unfortunately, we were unable to process your payment. Please try again or use a different payment method.
            </p>
            
            <!-- Error Details (if available) -->
            @if(isset($error_message))
            <div class="bg-red-50 border border-red-200 rounded-lg p-4 mb-6">
                <div class="flex">
                    <i class="fas fa-exclamation-triangle text-red-400 mr-2 mt-0.5"></i>
                    <div class="text-sm text-red-700">
                        <strong>Error:</strong> {{ $error_message }}
                    </div>
                </div>
            </div>
            @endif
            
            <!-- Transaction Details -->
            @if(isset($transaction_id))
            <div class="bg-gray-50 rounded-lg p-4 mb-6">
                <div class="text-sm text-gray-600">
                    <strong>Transaction ID:</strong> {{ $transaction_id }}
                </div>
                @if(isset($amount))
                <div class="text-sm text-gray-600 mt-1">
                    <strong>Amount:</strong> ${{ number_format($amount, 2) }}
                </div>
                @endif
                @if(isset($payment_method))
                <div class="text-sm text-gray-600 mt-1">
                    <strong>Payment Method:</strong> {{ $payment_method }}
                </div>
                @endif
            </div>
            @endif
            
            <!-- Action Buttons -->
            <div class="space-y-3">
                <a href="#" 
                   class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-lg transition duration-200 inline-block">
                    <i class="fas fa-redo mr-2"></i>
                    Try Again
                </a>
                
                <a href="" 
                   class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-3 px-6 rounded-lg transition duration-200 inline-block">
                    <i class="fas fa-credit-card mr-2"></i>
                    Use Different Payment Method
                </a>
                
                <a href="/" 
                   class="w-full text-gray-500 hover:text-gray-700 font-medium py-2 px-4 rounded-lg transition duration-200 inline-block">
                    <i class="fas fa-home mr-2"></i>
                    Back to Homepage
                </a>
            </div>
            
            <!-- Help Section -->
            <div class="mt-8 pt-6 border-t border-gray-200">
                <h3 class="text-sm font-medium text-gray-900 mb-2">Need Help?</h3>
                <p class="text-sm text-gray-600 mb-4">
                    If you continue to experience issues, please contact our support team.
                </p>
                <div class="flex justify-center space-x-4">
                    <a href="" 
                       class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        <i class="fas fa-envelope mr-1"></i>
                        Contact Support
                    </a>
                    <a href="" 
                       class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                        <i class="fas fa-question-circle mr-1"></i>
                        FAQ
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Additional Info -->
        <div class="mt-6 text-center">
            <p class="text-sm text-gray-500">
                Your order has been saved and you can complete the payment later from your account.
            </p>
        </div>
    </div>
</body>
</html>