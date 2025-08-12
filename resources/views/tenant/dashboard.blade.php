<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tenant Dashboard - Hostel Management</title>
    <!-- <script src="https://cdn.tailwindcss.com"></script> -->
     <script src="{{ asset('assets/js/tailwindcss.js') }}"></script>
     <link rel="stylesheet" href="{{ asset('../assets/vendor/fonts/iconify-icons.css') }}" />
    <style>
        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">

    <!-- Navigation Header -->
    <header class="bg-white border-b border-gray-200 sticky top-0 z-10">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-14 sm:h-16">
                <!-- Left side - Logo and title -->
                <div class="flex items-center space-x-2 sm:space-x-3 min-w-0 flex-1">
                    <div class="w-7 h-7 sm:w-8 sm:h-8 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                        <span class="text-white font-bold text-xs sm:text-sm">KH</span>
                    </div>
                    <h1 class="text-lg sm:text-xl font-semibold text-gray-900 truncate">
                        <span class="hidden xs:inline">{{ config('app.name') }}</span>
                        <span class="xs:hidden">Hostel</span>
                    </h1>
                </div>
                
                <!-- Right side - User info and actions -->
                <div class="flex items-center space-x-2 sm:space-x-4 flex-shrink-0">
                    <!-- Welcome text - hidden on very small screens -->
                    <span class="text-xs sm:text-sm text-gray-600 hidden sm:block" id="welcome-text">Welcome back</span>
                    
                    <!-- Profile button -->
                    <button class="bg-gray-100 hover:bg-gray-200 p-1.5 sm:p-2 rounded-full transition-colors duration-200">
                        <svg class="w-4 h-4 sm:w-5 sm:h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </button>
                    
                    <!-- Logout form -->
                    <div class="px-0 sm:px-4 pt-0 sm:pt-2 pb-0 sm:pb-1">
                        <form action="{{ route('tenant.logout') }}" method="post" class="inline">
                            @csrf
                            <button class="bg-red-600 hover:bg-red-700 text-white font-medium py-1.5 px-2 sm:py-2 sm:px-4 rounded-lg transition duration-200 flex items-center text-xs sm:text-sm">
                                <span class="hidden xs:inline">Logout</span>
                                <i class="ri ri-logout-box-r-line ms-2 ri-xs sm:text-base xs:ml-2"></i>
                                <!-- <i class="ri ri-logout-box-r-line ms-2 ri-xs"></i> -->
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Tenant Profile Section -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center space-x-4">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center" id="profile-avatar">
                        <span class="text-blue-600 font-semibold text-lg" id="profile-initials">JD</span>
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900" id="tenant-name">{{ $tenant ? $tenant->name : 'John Doe' }}</h2>
                        <p class="text-gray-600" id="tenant-email">{{ $tenant ? $tenant->email : 'john@mail.com' }}</p>
                        <p class="text-sm text-gray-500 mt-1">
                            <span id="room-info">{{ $tenant ? $tenant->room->name : 'N/A' }}</span> • 
                            <span id="hostel-name">The Grand Residence</span>
                        </p>
                    </div>
                </div>
                <div class="mt-4 sm:mt-0">
                    <div class="text-right">
                        <p class="text-sm text-gray-600">Yearly Rent</p>
                        <p class="text-2xl font-bold text-gray-900" id="rent-amount"> {{ config('app.currency') }} {{ $payment ? number_format($payment->amount, 2) : 'N/A' }}</p>
                        <p class="text-xs text-gray-500">Since <span id="move-in-date">{{ $payment ? \Carbon\Carbon::parse($payment->paid_at)->format('M d, Y') : 'Jan 15, 2025' }}</span></p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Payment History -->
            <div class="lg:col-span-2 bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="p-6 border-b border-gray-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">Payment History</h3>
                        <button class="text-sm text-blue-600 hover:text-blue-700 font-medium">View all</button>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Method</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200" id="">
                            @forelse ($payments  as $payment)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900"> {{ \Carbon\Carbon::parse($payment->paid_at)->format('M d, Y') }} </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"> {{ $payment->amount }} </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $payment->status === 'success' ? 'text-green-700 bg-green-50' : 'text-red-700 bg-red-50' }}">
                                            {{ $payment->status }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600 text-capitalize">{{ $payment->payment_method }}</td>
                                    @empty
                                    
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Quick Actions & Info -->
            <div class="space-y-6">
                
                <!-- Quick Actions -->
                 @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                        <strong class="font-bold">Success!</strong>
                        <span class="block sm:inline">{{ session('success') }}</span>
                        <span class="absolute top-0 bottom-0 right-0 px-4 py-3" onclick="this.parentElement.style.display='none'">
                            <svg class="fill-current h-6 w-6 text-green-500" role="button" viewBox="0 0 20 20">
                                <title>Close</title>
                                <path d="M14.348 5.652a1 1 0 00-1.414-1.414L10 7.586 7.066 4.65a1 1 0 00-1.414 1.414L8.586 9l-2.934 2.934a1 1 0 001.414 1.414L10 10.414l2.934 2.934a1 1 0 001.414-1.414L11.414 9l2.934-2.348z"></path>
                            </svg>
                        </span>
                    </div>
                @endif
                @if (session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                        <strong class="font-bold">Error!</strong>
                        <span class="block sm:inline">{{ session('error') }}</span>
                        <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
                            <svg class="fill-current h-6 w-6 text-red-500" role="button" viewBox="0 0 20 20">
                                <title>Close</title>
                                <path d="M14.348 5.652a1 1 0 00-1.414-1.414L10 7.586 7.066 4.65a1 1 0 00-1.414 1.414L8.586 9l-2.934 2.934a1 1 0 001.414 1.414L10 10.414l2.934 2.934a1 1 0 001.414-1.414L11.414 9l2.934-2.348z"></path>
                            </svg>
                        </span>
                    </div>
                @endif
                @if ($renewal_request && $renewal_request->status == 'pending')
                    <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded relative" role="alert">
                        <strong class="font-bold">Renewal Request Pending</strong>
                        <span class="block sm:inline">Your request to renew the room is pending approval.</span>
                        <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
                            <svg class="fill-current h-6 w-6 text-yellow-500" role="button" viewBox="0 0 20 20">
                                <title>Close</title>
                                <path d="M14.348 5.652a1 1 0 00-1.414-1.414L10 7.586 7.066 4.65a1 1 0 00-1.414 1.414L8.586 9l-2.934 2.934a1 1 0 001.414 1.414L10 10.414l2.934 2.934a1 1 0 001.414-1.414L11.414 9l2.934-2.348z"></path>
                            </svg>
                        </span>
                    </div>
                    
                @endif
                @if ($renewal_request && $renewal_request->status == 'approved')
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                        <strong class="font-bold">Renewal Request Approved</strong>
                        <span class="block sm:inline">Your request to renew the room has been approved. click the Pay Rent button to complete your payment</span>
                        <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
                            <svg class="fill-current h-6 w-6 text-green-500" role="button" viewBox="0 0 20 20">
                                <title>Close</title>
                                <path d="M14.348 5.652a1 1 0 00-1.414-1.414L10 7.586 7.066 4.65a1 1 0 00-1.414 1.414L8.586 9l-2.934 2.934a1 1 0 001.414 1.414L10 10.414l2.934 2.934a1 1 0 001.414-1.414L11.414 9l2.934-2.348z"></path>
                                 </svg>
                        </span>
                    </div>
                    @endif
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">Quick Actions</h3>
                    <div class="space-y-3">
                        @if($remaining_days <= 30) 
                            <a href="{{ route('tenant.request', $tenant->id) }}">
                                <button class="w-full bg-orange-600 hover:bg-orange-700 text-white font-medium py-3 px-4 rounded-lg transition duration-200 flex items-center justify-center space-x-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                                    </svg>
                                    <span>Request to renew</span>
                                </button>
                            </a>
                        @endif
                        @if ($renewal_request && $renewal_request->status == 'approved')
                        <a href="{{ route('tenant.pay_rent') }}">
                        <button class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-4 rounded-lg transition duration-200 flex items-center justify-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                            </svg>
                            <span>Pay Rent</span>
                        </button>
                        </a>
                        @endif
                        <button class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-3 px-4 rounded-lg transition duration-200 flex items-center justify-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                            <span>Report Issue</span>
                        </button>
                        <button class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-3 px-4 rounded-lg transition duration-200 flex items-center justify-center space-x-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                            </svg>
                            <span>Contact Support</span>
                        </button>
                    </div>
                </div>

                <!-- Next Payment Due -->
                <div class="bg-amber-50 border border-amber-200 rounded-lg p-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-amber-100 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-medium text-amber-800">Next Payment Due</h4>
                            <p class="text-sm text-amber-700" id="next-payment-date">{{ \Carbon\Carbon::parse($tenant->rent_expiry_date)->format('M d, Y') }}</p>
                            <p class="text-xs text-amber-600 mt-1" id="days-remaining"> {{ round(\Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($tenant->rent_expiry_date), false)) }} days remaining </p>
                        </div>
                    </div>
                </div>

                <!-- Account Status -->
                <div class="bg-green-50 border border-green-200 rounded-lg p-6">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-medium text-green-800">Account Status</h4>
                            <p class="text-sm text-green-700">Good Standing</p>
                            <p class="text-xs text-green-600 mt-1">All payments up to date</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>


    <script>
        // Sample data
        const tenantData = {
            name: 'Jane Doe',
            email: 'jane.doe@example.com',
            room_number: 'B-405',
            rent_amount: '$550.00',
            move_in_date: 'Jan 15, 2024',
            hostel_name: 'The Grand Residence'
        };

        const paymentsData = [
            { date: 'Jul 1, 2024', amount: '$550.00', status: 'Paid', method: 'Bank Transfer' },
            { date: 'Jun 1, 2024', amount: '$550.00', status: 'Paid', method: 'Credit Card' },
            { date: 'May 1, 2024', amount: '$550.00', status: 'Paid', method: 'Bank Transfer' },
            { date: 'Apr 1, 2024', amount: '$550.00', status: 'Paid', method: 'Credit Card' }
        ];

        function initializePage() {
            // Update profile information
            const initials = tenantData.name.split(' ').map(n => n[0]).join('');
            document.getElementById('profile-initials').textContent = initials;
            // document.getElementById('tenant-name').textContent = tenantData.name;
            // document.getElementById('tenant-email').textContent = tenantData.email;
            // document.getElementById('room-info').textContent = `Room ${tenantData.room_number}`;
            document.getElementById('hostel-name').textContent = tenantData.hostel_name;
            // document.getElementById('rent-amount').textContent = tenantData.rent_amount;
            // document.getElementById('move-in-date').textContent = tenantData.move_in_date;
            document.getElementById('welcome-text').textContent = `Welcome back, ${tenantData.name.split(' ')[0]}`;

            // Populate payments table
            const paymentsTable = document.getElementById('payments-table');
            paymentsTable.innerHTML = '';
            
            paymentsData.forEach(payment => {
                const row = document.createElement('tr');
                const statusClass = payment.status === 'Paid' ? 'text-green-700 bg-green-50' : 'text-red-700 bg-red-50';
                
                row.innerHTML = `
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">${payment.date}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${payment.amount}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full ${statusClass}">
                            ${payment.status}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">${payment.method}</td>
                `;
                paymentsTable.appendChild(row);
            });

            // Calculate next payment date and days remaining
            const today = new Date();
            const nextMonth = new Date(today.getFullYear(), today.getMonth() + 1, 1);
            const daysRemaining = Math.ceil((nextMonth - today) / (1000 * 60 * 60 * 24));
            
            // document.getElementById('next-payment-date').textContent = nextMonth.toLocaleDateString('en-US', { 
            //     year: 'numeric', 
            //     month: 'long', 
            //     day: 'numeric' 
            // });
            // document.getElementById('days-remaining').textContent = `${daysRemaining} days remaining`;
        }

        // Initialize page when DOM is loaded
        document.addEventListener('DOMContentLoaded', initializePage);
    </script>
<script>
        // Add custom Tailwind config for xs breakpoint if needed
        tailwind.config = {
            theme: {
                extend: {
                    screens: {
                        'xs': '480px'
                    }
                }
            }
        }
    </script>
</body>
</html>