<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - Hostel Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .profile-section {
            transition: all 0.2s ease;
        }
        .profile-section:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }
        .tab-button {
            transition: all 0.2s ease;
        }
        .tab-button.active {
            background-color: #3b82f6;
            color: white;
        }
        .edit-mode {
            border-color: #3b82f6 !important;
            background-color: #eff6ff !important;
        }
        .profile-avatar {
            position: relative;
            display: inline-block;
        }
        .avatar-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.2s ease;
            cursor: pointer;
        }
        .profile-avatar:hover .avatar-overlay {
            opacity: 1;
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
                        <h1 class="text-xl font-semibold text-gray-900">My Profile</h1>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <button id="save-all-button" onclick="saveAllChanges()" class="hidden bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200">
                        Save All Changes
                    </button>
                    <span class="text-sm text-gray-600">Room B-405</span>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Profile Header -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center space-x-6">
                    <div class="profile-avatar">
                        <img id="profile-image" class="w-24 h-24 rounded-full object-cover border-4 border-gray-200" 
                             src="https://placehold.co/96x96/3b82f6/ffffff?text=JD" alt="Profile Picture">
                        <div class="avatar-overlay" onclick="changeProfilePicture()">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <input type="file" id="profile-picture-input" accept="image/*" class="hidden" onchange="handleProfilePictureChange(event)">
                    </div>
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900" id="profile-name">Jane Doe</h2>
                        <p class="text-gray-600" id="profile-email">jane.doe@example.com</p>
                        <div class="flex items-center space-x-4 mt-2">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                Active Tenant
                            </span>
                            <span class="text-sm text-gray-500">Member since Jan 2024</span>
                        </div>
                    </div>
                </div>
                <div class="mt-4 sm:mt-0">
                    <div class="text-right">
                        <p class="text-sm text-gray-600">Room</p>
                        <p class="text-xl font-semibold text-gray-900">B-405</p>
                        <p class="text-sm text-gray-500">The Grand Residence</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab Navigation -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 mb-8">
            <div class="border-b border-gray-200">
                <nav class="flex space-x-8 px-6" aria-label="Tabs">
                    <button class="tab-button active py-4 px-1 border-b-2 border-blue-500 font-medium text-sm" onclick="switchTab('personal')" id="personal-tab">
                        Personal Information
                    </button>
                    <button class="tab-button py-4 px-1 border-b-2 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700" onclick="switchTab('account')" id="account-tab">
                        Account Settings
                    </button>
                    <button class="tab-button py-4 px-1 border-b-2 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700" onclick="switchTab('preferences')" id="preferences-tab">
                        Preferences
                    </button>
                    <button class="tab-button py-4 px-1 border-b-2 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700" onclick="switchTab('documents')" id="documents-tab">
                        Documents
                    </button>
                </nav>
            </div>

            <!-- Tab Content -->
            <div class="p-6">
                
                <!-- Personal Information Tab -->
                <div id="personal-content" class="tab-content">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        
                        <!-- Basic Information -->
                        <div class="profile-section bg-gray-50 rounded-lg p-6">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg font-semibold text-gray-900">Basic Information</h3>
                                <button onclick="editSection('basic')" class="text-sm text-blue-600 hover:text-blue-700 font-medium" id="edit-basic-btn">
                                    Edit
                                </button>
                            </div>
                            <div class="space-y-4" id="basic-info">
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">First Name</label>
                                        <div class="text-gray-900" id="first-name-display">Jane</div>
                                        <input type="text" id="first-name-edit" value="Jane" class="hidden w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Last Name</label>
                                        <div class="text-gray-900" id="last-name-display">Doe</div>
                                        <input type="text" id="last-name-edit" value="Doe" class="hidden w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Date of Birth</label>
                                    <div class="text-gray-900" id="dob-display">January 15, 1995</div>
                                    <input type="date" id="dob-edit" value="1995-01-15" class="hidden w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Gender</label>
                                    <div class="text-gray-900" id="gender-display">Female</div>
                                    <select id="gender-edit" class="hidden w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        <option value="female">Female</option>
                                        <option value="male">Male</option>
                                        <option value="other">Other</option>
                                        <option value="prefer-not-to-say">Prefer not to say</option>
                                    </select>
                                </div>
                            </div>
                            <div class="hidden mt-4 flex space-x-3" id="basic-actions">
                                <button onclick="saveSection('basic')" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2 px-4 rounded-lg transition duration-200">
                                    Save Changes
                                </button>
                                <button onclick="cancelEdit('basic')" class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium py-2 px-4 rounded-lg transition duration-200">
                                    Cancel
                                </button>
                            </div>
                        </div>

                        <!-- Contact Information -->
                        <div class="profile-section bg-gray-50 rounded-lg p-6">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg font-semibold text-gray-900">Contact Information</h3>
                                <button onclick="editSection('contact')" class="text-sm text-blue-600 hover:text-blue-700 font-medium" id="edit-contact-btn">
                                    Edit
                                </button>
                            </div>
                            <div class="space-y-4" id="contact-info">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                                    <div class="text-gray-900" id="email-display">jane.doe@example.com</div>
                                    <input type="email" id="email-edit" value="jane.doe@example.com" class="hidden w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                                    <div class="text-gray-900" id="phone-display">+1 (555) 123-4567</div>
                                    <input type="tel" id="phone-edit" value="+1 (555) 123-4567" class="hidden w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Emergency Contact</label>
                                    <div class="text-gray-900" id="emergency-contact-display">John Doe - +1 (555) 987-6543</div>
                                    <input type="text" id="emergency-contact-edit" value="John Doe - +1 (555) 987-6543" class="hidden w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" placeholder="Name - Phone Number">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Home Address</label>
                                    <div class="text-gray-900" id="address-display">123 Main Street, Anytown, ST 12345</div>
                                    <textarea id="address-edit" class="hidden w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent" rows="2">123 Main Street, Anytown, ST 12345</textarea>
                                </div>
                            </div>
                            <div class="hidden mt-4 flex space-x-3" id="contact-actions">
                                <button onclick="saveSection('contact')" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2 px-4 rounded-lg transition duration-200">
                                    Save Changes
                                </button>
                                <button onclick="cancelEdit('contact')" class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium py-2 px-4 rounded-lg transition duration-200">
                                    Cancel
                                </button>
                            </div>
                        </div>

                        <!-- Lease Information -->
                        <div class="profile-section bg-gray-50 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Lease Information</h3>
                            <div class="space-y-4">
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Room Number</label>
                                        <div class="text-gray-900">B-405</div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Lease Type</label>
                                        <div class="text-gray-900">Monthly</div>
                                    </div>
                                </div>
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Move-in Date</label>
                                        <div class="text-gray-900">January 15, 2024</div>
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">Monthly Rent</label>
                                        <div class="text-gray-900 font-semibold">$550.00</div>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Lease End Date</label>
                                    <div class="text-gray-900">January 15, 2025</div>
                                </div>
                            </div>
                            <div class="mt-4 p-3 bg-blue-50 rounded-lg">
                                <p class="text-sm text-blue-800">
                                    <span class="font-medium">Note:</span> Contact management to modify lease terms or request lease renewal.
                                </p>
                            </div>
                        </div>

                        <!-- Identification -->
                        <div class="profile-section bg-gray-50 rounded-lg p-6">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg font-semibold text-gray-900">Identification</h3>
                                <button onclick="editSection('identification')" class="text-sm text-blue-600 hover:text-blue-700 font-medium" id="edit-identification-btn">
                                    Edit
                                </button>
                            </div>
                            <div class="space-y-4" id="identification-info">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">ID Type</label>
                                    <div class="text-gray-900" id="id-type-display">Driver's License</div>
                                    <select id="id-type-edit" class="hidden w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        <option value="drivers-license">Driver's License</option>
                                        <option value="passport">Passport</option>
                                        <option value="state-id">State ID</option>
                                        <option value="student-id">Student ID</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">ID Number</label>
                                    <div class="text-gray-900" id="id-number-display">D123-456-789-012</div>
                                    <input type="text" id="id-number-edit" value="D123-456-789-012" class="hidden w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Issuing State/Country</label>
                                    <div class="text-gray-900" id="id-issuer-display">California, USA</div>
                                    <input type="text" id="id-issuer-edit" value="California, USA" class="hidden w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                </div>
                            </div>
                            <div class="hidden mt-4 flex space-x-3" id="identification-actions">
                                <button onclick="saveSection('identification')" class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2 px-4 rounded-lg transition duration-200">
                                    Save Changes
                                </button>
                                <button onclick="cancelEdit('identification')" class="bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium py-2 px-4 rounded-lg transition duration-200">
                                    Cancel
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Account Settings Tab -->
                <div id="account-content" class="tab-content hidden">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        
                        <!-- Security Settings -->
                        <div class="profile-section bg-gray-50 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Security Settings</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                                    <button onclick="changePassword()" class="w-full text-left px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition duration-200">
                                        <div class="flex justify-between items-center">
                                            <span class="text-gray-600">••••••••••••</span>
                                            <span class="text-blue-600 text-sm font-medium">Change Password</span>
                                        </div>
                                    </button>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Two-Factor Authentication</label>
                                    <div class="flex items-center justify-between p-4 border border-gray-300 rounded-lg">
                                        <div>
                                            <span class="text-gray-900 font-medium">SMS Authentication</span>
                                            <p class="text-sm text-gray-500">Receive codes via SMS</p>
                                        </div>
                                        <label class="relative inline-flex items-center cursor-pointer">
                                            <input type="checkbox" id="two-factor-toggle" class="sr-only peer" onchange="toggleTwoFactor()">
                                            <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                        </label>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Login Activity</label>
                                    <button onclick="viewLoginActivity()" class="w-full text-left px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50 transition duration-200">
                                        <div class="flex justify-between items-center">
                                            <span class="text-gray-900">View recent login activity</span>
                                            <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                            </svg>
                                        </div>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Privacy Settings -->
                        <div class="profile-section bg-gray-50 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Privacy Settings</h3>
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="text-gray-900 font-medium">Profile Visibility</span>
                                        <p class="text-sm text-gray-500">Show profile to other tenants</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer" checked>
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                    </label>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="text-gray-900 font-medium">Contact Information</span>
                                        <p class="text-sm text-gray-500">Allow management to share contact info</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer" checked>
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                    </label>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="text-gray-900 font-medium">Data Export</span>
                                        <p class="text-sm text-gray-500">Download your account data</p>
                                    </div>
                                    <button class="text-blue-600 text-sm font-medium hover:text-blue-700">
                                        Request Export
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Account Actions -->
                        <div class="profile-section bg-gray-50 rounded-lg p-6 lg:col-span-2">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Account Actions</h3>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <button onclick="deactivateAccount()" class="px-4 py-2 bg-yellow-100 hover:bg-yellow-200 text-yellow-800 font-medium rounded-lg transition duration-200">
                                    Deactivate Account
                                </button>
                                <button onclick="downloadData()" class="px-4 py-2 bg-blue-100 hover:bg-blue-200 text-blue-800 font-medium rounded-lg transition duration-200">
                                    Download My Data
                                </button>
                                <button onclick="deleteAccount()" class="px-4 py-2 bg-red-100 hover:bg-red-200 text-red-800 font-medium rounded-lg transition duration-200">
                                    Delete Account
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Preferences Tab -->
                <div id="preferences-content" class="tab-content hidden">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        
                        <!-- Notification Preferences -->
                        <div class="profile-section bg-gray-50 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Notification Preferences</h3>
                            <div class="space-y-4">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="text-gray-900 font-medium">Email Notifications</span>
                                        <p class="text-sm text-gray-500">Rent reminders, updates, announcements</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer" checked>
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                    </label>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="text-gray-900 font-medium">SMS Notifications</span>
                                        <p class="text-sm text-gray-500">Urgent maintenance, security alerts</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer" checked>
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                    </label>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="text-gray-900 font-medium">Push Notifications</span>
                                        <p class="text-sm text-gray-500">Mobile app notifications</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                    </label>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="text-gray-900 font-medium">Marketing Communications</span>
                                        <p class="text-sm text-gray-500">Promotional offers and newsletters</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Display Preferences -->
                        <div class="profile-section bg-gray-50 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Display Preferences</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Theme</label>
                                    <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        <option value="light">Light Mode</option>
                                        <option value="dark">Dark Mode</option>
                                        <option value="auto">Auto (System)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Language</label>
                                    <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        <option value="en">English</option>
                                        <option value="es">Spanish</option>
                                        <option value="fr">French</option>
                                        <option value="de">German</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Timezone</label>
                                    <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        <option value="est">Eastern Time (EST)</option>
                                        <option value="cst">Central Time (CST)</option>
                                        <option value="mst">Mountain Time (MST)</option>
                                        <option value="pst">Pacific Time (PST)</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Date Format</label>
                                    <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        <option value="mm/dd/yyyy">MM/DD/YYYY</option>
                                        <option value="dd/mm/yyyy">DD/MM/YYYY</option>
                                        <option value="yyyy-mm-dd">YYYY-MM-DD</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Preferences -->
                        <div class="profile-section bg-gray-50 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Payment Preferences</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Preferred Payment Method</label>
                                    <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        <option value="credit-card">Credit Card</option>
                                        <option value="bank-transfer">Bank Transfer</option>
                                        <option value="auto-pay">Auto-Pay</option>
                                    </select>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="text-gray-900 font-medium">Auto-Pay Enabled</span>
                                        <p class="text-sm text-gray-500">Automatically pay rent on due date</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer">
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                    </label>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="text-gray-900 font-medium">Payment Reminders</span>
                                        <p class="text-sm text-gray-500">Receive reminders before due date</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer" checked>
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <!-- Communication Preferences -->
                        <div class="profile-section bg-gray-50 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Communication Preferences</h3>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Preferred Contact Method</label>
                                    <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        <option value="email">Email</option>
                                        <option value="phone">Phone Call</option>
                                        <option value="sms">Text Message</option>
                                        <option value="in-person">In-Person</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Best Contact Time</label>
                                    <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        <option value="morning">Morning (8AM - 12PM)</option>
                                        <option value="afternoon">Afternoon (12PM - 5PM)</option>
                                        <option value="evening">Evening (5PM - 8PM)</option>
                                        <option value="anytime">Anytime</option>
                                    </select>
                                </div>
                                <div class="flex items-center justify-between">
                                    <div>
                                        <span class="text-gray-900 font-medium">Maintenance Updates</span>
                                        <p class="text-sm text-gray-500">Get updates on maintenance requests</p>
                                    </div>
                                    <label class="relative inline-flex items-center cursor-pointer">
                                        <input type="checkbox" class="sr-only peer" checked>
                                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-blue-600"></div>
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Documents Tab -->
                <div id="documents-content" class="tab-content hidden">
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        
                        <!-- Lease Documents -->
                        <div class="profile-section bg-gray-50 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Lease Documents</h3>
                            <div class="space-y-3">
                                <div class="flex items-center justify-between p-3 bg-white rounded-lg border border-gray-200">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m0 0l3-3m3 3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900">Lease Agreement</p>
                                            <p class="text-sm text-gray-500">Signed Jan 15, 2024</p>
                                        </div>
                                    </div>
                                    <button class="text-blue-600 hover:text-blue-700 text-sm font-medium">Download</button>
                                </div>
                                <div class="flex items-center justify-between p-3 bg-white rounded-lg border border-gray-200">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m0 0l3-3m3 3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900">Move-in Inspection</p>
                                            <p class="text-sm text-gray-500">Completed Jan 15, 2024</p>
                                        </div>
                                    </div>
                                    <button class="text-blue-600 hover:text-blue-700 text-sm font-medium">Download</button>
                                </div>
                                <div class="flex items-center justify-between p-3 bg-white rounded-lg border border-gray-200">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m0 0l3-3m3 3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900">Security Deposit Receipt</p>
                                            <p class="text-sm text-gray-500">Paid Jan 15, 2024</p>
                                        </div>
                                    </div>
                                    <button class="text-blue-600 hover:text-blue-700 text-sm font-medium">Download</button>
                                </div>
                            </div>
                        </div>

                        <!-- Personal Documents -->
                        <div class="profile-section bg-gray-50 rounded-lg p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Personal Documents</h3>
                            <div class="space-y-3">
                                <div class="flex items-center justify-between p-3 bg-white rounded-lg border border-gray-200">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900">ID Copy</p>
                                            <p class="text-sm text-gray-500">Uploaded Jan 10, 2024</p>
                                        </div>
                                    </div>
                                    <button class="text-blue-600 hover:text-blue-700 text-sm font-medium">View</button>
                                </div>
                                <div class="flex items-center justify-between p-3 bg-white rounded-lg border border-gray-200">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900">Income Verification</p>
                                            <p class="text-sm text-gray-500">Uploaded Jan 8, 2024</p>
                                        </div>
                                    </div>
                                    <button class="text-blue-600 hover:text-blue-700 text-sm font-medium">View</button>
                                </div>
                            </div>
                            <div class="mt-4">
                                <button onclick="uploadDocument()" class="w-full px-4 py-2 border-2 border-dashed border-gray-300 rounded-lg text-gray-600 hover:border-blue-400 hover:text-blue-600 transition duration-200">
                                    <svg class="w-6 h-6 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                    </svg>
                                    Upload Document
                                </button>
                            </div>
                        </div>

                        <!-- Payment Records -->
                        <div class="profile-section bg-gray-50 rounded-lg p-6 lg:col-span-2">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg font-semibold text-gray-900">Payment Records</h3>
                                <button onclick="downloadPaymentHistory()" class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                                    Download All
                                </button>
                            </div>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Description</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Receipt</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Jul 1, 2024</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Monthly Rent - July</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">$550.00</td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Paid</span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <button class="text-blue-600 hover:text-blue-700 text-sm">Download</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Jun 1, 2024</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Monthly Rent - June</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">$550.00</td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Paid</span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <button class="text-blue-600 hover:text-blue-700 text-sm">Download</button>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Jan 15, 2024</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">Security Deposit</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">$550.00</td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Paid</span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <button class="text-blue-600 hover:text-blue-700 text-sm">Download</button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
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
                <h3 class="text-lg font-semibold text-gray-900 mb-2">Changes Saved Successfully!</h3>
                <p class="text-gray-600 mb-6" id="success-message">Your profile information has been updated.</p>
                <button onclick="closeSuccessModal()" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-4 rounded-lg transition duration-200">
                    Continue
                </button>
            </div>
        </div>
    </div>

    <!-- Password Change Modal -->
    <div id="password-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
        <div class="bg-white rounded-lg p-8 max-w-md mx-4 shadow-xl">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Change Password</h3>
            <form id="password-form" class="space-y-4">
                <div>
                    <label for="current-password" class="block text-sm font-medium text-gray-700 mb-1">Current Password</label>
                    <input type="password" id="current-password" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <div>
                    <label for="new-password" class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                    <input type="password" id="new-password" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <div>
                    <label for="confirm-password" class="block text-sm font-medium text-gray-700 mb-1">Confirm New Password</label>
                    <input type="password" id="confirm-password" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                <div class="flex space-x-3 pt-4">
                    <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200">
                        Update Password
                    </button>
                    <button type="button" onclick="closePasswordModal()" class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 px-4 rounded-lg transition duration-200">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        let activeTab = 'personal';
        let editingSections = new Set();
        let hasUnsavedChanges = false;

        function goBack() {
            if (hasUnsavedChanges) {
                if (confirm('You have unsaved changes. Are you sure you want to leave?')) {
                    window.history.back();
                }
            } else {
                window.history.back();
            }
        }

        function switchTab(tabName) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(content => {
                content.classList.add('hidden');
            });
            
            // Remove active class from all tabs
            document.querySelectorAll('.tab-button').forEach(tab => {
                tab.classList.remove('active');
                tab.classList.add('text-gray-500', 'hover:text-gray-700');
                tab.classList.remove('border-blue-500');
                tab.classList.add('border-transparent');
            });
            
            // Show selected tab content
            document.getElementById(tabName + '-content').classList.remove('hidden');
            
            // Add active class to selected tab
            const selectedTab = document.getElementById(tabName + '-tab');
            selectedTab.classList.add('active');
            selectedTab.classList.remove('text-gray-500', 'hover:text-gray-700', 'border-transparent');
            selectedTab.classList.add('border-blue-500');
            
            activeTab = tabName;
        }

        function editSection(sectionName) {
            editingSections.add(sectionName);
            hasUnsavedChanges = true;
            
            // Show edit button as "Cancel"
            document.getElementById(`edit-${sectionName}-btn`).textContent = 'Cancel';
            document.getElementById(`edit-${sectionName}-btn`).onclick = () => cancelEdit(sectionName);
            
            // Hide display elements and show edit elements
            const section = document.getElementById(`${sectionName}-info`);
            const displays = section.querySelectorAll('[id$="-display"]');
            const edits = section.querySelectorAll('[id$="-edit"]');
            
            displays.forEach(el => el.classList.add('hidden'));
            edits.forEach(el => {
                el.classList.remove('hidden');
                el.classList.add('edit-mode');
            });
            
            // Show action buttons
            document.getElementById(`${sectionName}-actions`).classList.remove('hidden');
            
            // Show save all button
            document.getElementById('save-all-button').classList.remove('hidden');
        }

        function cancelEdit(sectionName) {
            editingSections.delete(sectionName);
            
            // Reset edit button
            document.getElementById(`edit-${sectionName}-btn`).textContent = 'Edit';
            document.getElementById(`edit-${sectionName}-btn`).onclick = () => editSection(sectionName);
            
            // Show display elements and hide edit elements
            const section = document.getElementById(`${sectionName}-info`);
            const displays = section.querySelectorAll('[id$="-display"]');
            const edits = section.querySelectorAll('[id$="-edit"]');
            
            displays.forEach(el => el.classList.remove('hidden'));
            edits.forEach(el => {
                el.classList.add('hidden');
                el.classList.remove('edit-mode');
            });
            
            // Hide action buttons
            document.getElementById(`${sectionName}-actions`).classList.add('hidden');
            
            // Hide save all button if no sections are being edited
            if (editingSections.size === 0) {
                document.getElementById('save-all-button').classList.add('hidden');
                hasUnsavedChanges = false;
            }
        }

        function saveSection(sectionName) {
            // Get values from edit fields and update display fields
            const section = document.getElementById(`${sectionName}-info`);
            const edits = section.querySelectorAll('[id$="-edit"]');
            
            edits.forEach(edit => {
                const displayId = edit.id.replace('-edit', '-display');
                const display = document.getElementById(displayId);
                if (display) {
                    if (edit.type === 'date') {
                        // Format date for display
                        const date = new Date(edit.value);
                        display.textContent = date.toLocaleDateString('en-US', { 
                            year: 'numeric', 
                            month: 'long', 
                            day: 'numeric' 
                        });
                    } else {
                        display.textContent = edit.value;
                    }
                }
            });
            
            // Update profile header if basic info changed
            if (sectionName === 'basic') {
                document.getElementById('profile-name').textContent = 
                    `${document.getElementById('first-name-edit').value} ${document.getElementById('last-name-edit').value}`;
            }
            
            if (sectionName === 'contact') {
                document.getElementById('profile-email').textContent = 
                    document.getElementById('email-edit').value;
            }
            
            cancelEdit(sectionName);
            showSuccessModal(`${sectionName.charAt(0).toUpperCase() + sectionName.slice(1)} information updated successfully!`);
        }

        function saveAllChanges() {
            editingSections.forEach(section => {
                saveSection(section);
            });
            showSuccessModal('All changes saved successfully!');
        }

        function changeProfilePicture() {
            document.getElementById('profile-picture-input').click();
        }

        function handleProfilePictureChange(event) {
            const file = event.target.files[0];
            if (file && file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('profile-image').src = e.target.result;
                    showSuccessModal('Profile picture updated successfully!');
                };
                reader.readAsDataURL(file);
            }
        }

        function changePassword() {
            document.getElementById('password-modal').classList.remove('hidden');
            document.getElementById('password-modal').classList.add('flex');
        }

        function closePasswordModal() {
            document.getElementById('password-modal').classList.add('hidden');
            document.getElementById('password-modal').classList.remove('flex');
            document.getElementById('password-form').reset();
        }

        function toggleTwoFactor() {
            const toggle = document.getElementById('two-factor-toggle');
            const message = toggle.checked ? 
                'Two-factor authentication enabled successfully!' : 
                'Two-factor authentication disabled successfully!';
            showSuccessModal(message);
        }

        function viewLoginActivity() {
            alert('Login Activity:\n\n• Current session - Chrome on Windows (Active)\n• Aug 9, 2024 3:45 PM - Mobile App on iOS\n• Aug 8, 2024 8:20 AM - Firefox on Windows\n• Aug 7, 2024 6:15 PM - Chrome on Windows');
        }

        function deactivateAccount() {
            if (confirm('Are you sure you want to deactivate your account? This action can be reversed by contacting support.')) {
                alert('Account deactivation request submitted. You will receive a confirmation email shortly.');
            }
        }

        function downloadData() {
            alert('Your data export request has been submitted. You will receive a download link via email within 24 hours.');
        }

        function deleteAccount() {
            const confirmation = prompt('Type "DELETE" to confirm permanent account deletion:');
            if (confirmation === 'DELETE') {
                alert('Account deletion request submitted. You have 30 days to cancel this request by contacting support.');
            }
        }

        function uploadDocument() {
            alert('Document upload feature would open a file picker to upload personal documents like ID copies, income verification, etc.');
        }

        function downloadPaymentHistory() {
            alert('Downloading complete payment history as PDF...');
        }

        function showSuccessModal(message) {
            document.getElementById('success-message').textContent = message;
            document.getElementById('success-modal').classList.remove('hidden');
            document.getElementById('success-modal').classList.add('flex');
        }

        function closeSuccessModal() {
            document.getElementById('success-modal').classList.add('hidden');
            document.getElementById('success-modal').classList.remove('flex');
        }

        // Handle password form submission
        document.getElementById('password-form').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const currentPassword = document.getElementById('current-password').value;
            const newPassword = document.getElementById('new-password').value;
            const confirmPassword = document.getElementById('confirm-password').value;
            
            if (!currentPassword || !newPassword || !confirmPassword) {
                alert('Please fill in all password fields.');
                return;
            }
            
            if (newPassword !== confirmPassword) {
                alert('New passwords do not match.');
                return;
            }
            
            if (newPassword.length < 8) {
                alert('New password must be at least 8 characters long.');
                return;
            }
            
            // Simulate password change
            setTimeout(() => {
                closePasswordModal();
                showSuccessModal('Password changed successfully!');
            }, 1000);
        });

        // Handle page unload with unsaved changes
        window.addEventListener('beforeunload', function(e) {
            if (hasUnsavedChanges) {
                e.preventDefault();
                e.returnValue = '';
            }
        });

        // Initialize page
        document.addEventListener('DOMContentLoaded', function() {
            // Set initial values for edit fields
            document.getElementById('gender-edit').value = 'female';
            
            // Auto-save preferences when changed
            document.querySelectorAll('#preferences-content input, #preferences-content select').forEach(element => {
                element.addEventListener('change', function() {
                    // Auto-save preferences
                    setTimeout(() => {
                        showSuccessModal('Preferences saved successfully!');
                    }, 500);
                });
            });
            
            // Initialize account settings toggles
            document.querySelectorAll('#account-content input[type="checkbox"]').forEach(toggle => {
                toggle.addEventListener('change', function() {
                    setTimeout(() => {
                        showSuccessModal('Settings updated successfully!');
                    }, 300);
                });
            });
        });
    </script>

</body>
</html>