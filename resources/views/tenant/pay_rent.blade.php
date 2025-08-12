<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pay Rent - Hostel Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://js.paystack.co/v2/inline.js"></script>
    <style>
        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .payment-step {
            transition: all 0.3s ease;
        }
        .payment-step.active {
            border-color: #3b82f6;
            background-color: #eff6ff;
        }
        .payment-method {
            transition: all 0.2s ease;
            cursor: pointer;
        }
        .payment-method:hover {
            border-color: #3b82f6;
            background-color: #f8fafc;
        }
        .payment-method.selected {
            border-color: #3b82f6;
            background-color: #eff6ff;
        }
        .loading-spinner {
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">

    <!-- Navigation Header -->
    <header class="bg-white border-b border-gray-200 sticky top-0 z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center space-x-4">
                    <button onclick="goBack()" class="text-gray-600 hover:text-gray-900 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                    </button>
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center">
                            <span class="text-white font-bold text-sm">H</span>
                        </div>
                        <h1 class="text-xl font-semibold text-gray-900">Pay Rent</h1>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-sm text-gray-600">Secure Payment</span>
                    <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Payment Summary Card -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-blue-700">Payment Summary</h2>
                    <p class="text-gray-600 mt-1"><strong>Room</strong> {{ Auth::user()->room->name }}</p>
                    <p class="text-sm text-gray-500 mt-2">Due Date: <span class="font-medium text-gray-700" id="due-date">{{ \Carbon\Carbon::parse(Auth::user()->rent_expiry_date)->format('M d, Y') }}</span></p>
                </div>
                <div class="mt-4 sm:mt-0">
                    <div class="text-right">
                        <p class="text-sm text-gray-600">Amount Due</p>
                        <p class="text-3xl font-bold text-gray-900" id="amount-due"> {{ config('app.currency') }} {{ number_format(Auth::user()->room->price, 2) }}</p>
                        <p class="text-xs text-gray-500 mt-1">Yearly Rent</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-1 gap-8">
            
            <!-- Payment Form -->
            <div class="lg:col-span-2 space-y-6">
                
               
               
                <div class="p-6 bg-white rounded-lg shadow">
                    @if(session('error'))
                        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form id="paymentForm" method="POST" action="{{ route('payment.initialize') }}" class="space-y-5">
                        @csrf

                        <!-- Email -->
                        <div>
                            <input type="hidden" id="email" name="email"
                                value="{{ auth()->user()->email ?? old('email') }}"
                                required
                                class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm px-3 py-2 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                            @error('email')
                                <span class="text-sm text-red-500">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Amount -->
                        <div>
                            <input type="hidden" id="amount" name="amount" min="100"
                                value="{{ Auth::user()->room->price }}" required
                                class="mt-1 block w-full rounded-md border border-gray-300 shadow-sm px-3 py-2 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
                            @error('amount')
                                <span class="text-sm text-red-500">{{ $message }}</span>
                            @enderror
                        </div>


                        <!-- Submit -->
                        <div>
                            <button type="submit" id="payButton"
                                class="w-full flex items-center justify-center gap-2 bg-indigo-600 text-white px-4 py-3 rounded-md text-lg font-semibold shadow hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 9V7a5 5 0 00-10 0v2H5v12h14V9h-2z" />
                                </svg>
                                Proceed to Pay
                            </button>
                        </div>
                    </form>
                </div>

            </div>

            
        </div>
    </main>

    <!-- Success Modal -->
    <div id="success-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg p-8 max-w-md mx-4 shadow-xl">
            <div class="text-center">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Payment Successful!</h3>
                <p class="text-gray-600 mb-6">Your rent payment of $550.00 has been processed successfully. A confirmation email has been sent to your registered email address.</p>
                <button onclick="goToDashboard()" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-4 rounded-lg transition duration-200">
                    Return to Dashboard
                </button>
            </div>
        </div>
    </div>

    <script>
        let selectedPaymentMethod = null;

        function goBack() {
            // In a real app, this would navigate to the previous page
            window.history.back();
        }

        function selectPaymentMethod(method) {
            selectedPaymentMethod = method;
            
            // Reset all payment methods
            document.querySelectorAll('.payment-method').forEach(el => {
                el.classList.remove('selected');
            });
            
            // Hide all forms
            document.getElementById('card-form').style.display = 'none';
            document.getElementById('bank-form').style.display = 'none';
            
            // Select the chosen method
            document.getElementById(method + '-method').classList.add('selected');
            
            // Show the appropriate form
            document.getElementById(method + '-form').style.display = 'block';
            
            // Update button
            const payButton = document.getElementById('pay-button');
            const buttonText = document.getElementById('pay-button-text');
            
            if (method === 'card') {
                buttonText.textContent = 'Pay $550.00';
                payButton.disabled = false;
                payButton.classList.remove('disabled:bg-gray-400');
            } else if (method === 'bank') {
                buttonText.textContent = 'Confirm Transfer Details';
                payButton.disabled = false;
                payButton.classList.remove('disabled:bg-gray-400');
            }
        }

        function processPayment() {
            if (!selectedPaymentMethod) return;
            
            const payButton = document.getElementById('pay-button');
            const buttonText = document.getElementById('pay-button-text');
            const loadingIcon = document.getElementById('loading-icon');
            
            // Show loading state
            payButton.disabled = true;
            buttonText.textContent = 'Processing...';
            loadingIcon.classList.remove('hidden');
            
            // Simulate payment processing
            setTimeout(() => {
                // Hide loading state
                loadingIcon.classList.add('hidden');
                
                if (selectedPaymentMethod === 'card') {
                    // Show success modal for card payments
                    document.getElementById('success-modal').classList.remove('hidden');
                    document.getElementById('success-modal').classList.add('flex');
                } else if (selectedPaymentMethod === 'bank') {
                    // For bank transfer, show confirmation
                    buttonText.textContent = 'Transfer Details Confirmed';
                    setTimeout(() => {
                        alert('Bank transfer details confirmed. Please complete the transfer using the provided details. Your payment will be confirmed once the transfer is received.');
                    }, 500);
                }
            }, 2000);
        }

        function goToDashboard() {
            // In a real app, this would navigate to the dashboard
            document.getElementById('success-modal').classList.add('hidden');
            document.getElementById('success-modal').classList.remove('flex');
            alert('Returning to dashboard...');
        }

        // Format card number input
        document.getElementById('card-number')?.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s/g, '').replace(/\D/g, '');
            let formattedValue = value.replace(/(.{4})/g, '$1 ').trim();
            if (formattedValue.length > 19) formattedValue = formattedValue.substr(0, 19);
            e.target.value = formattedValue;
        });

        // Format expiry date input
        document.getElementById('expiry')?.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            e.target.value = value;
        });

        // Format CVV input
        document.getElementById('cvv')?.addEventListener('input', function(e) {
            e.target.value = e.target.value.replace(/\D/g, '');
        });

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            // Set due date
            const today = new Date();
            const nextMonth = new Date(today.getFullYear(), today.getMonth() + 1, 1);
            
        });
    </script>

</body>
</html>