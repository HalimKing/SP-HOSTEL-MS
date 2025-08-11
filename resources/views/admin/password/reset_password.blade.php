@extends('layouts.app')

@section('content')
<div class="row gy-6">
    <div class="col-12 pb-3">
        <div class="card h-100">
            <h5 class="card-header">Manage Password</h5>
        </div>
    </div>
</div>

<div class="">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card shadow-lg border-0 rounded-lg animate__animated animate__fadeIn">
                <div class="card-header bg-gradient-primary text-white">
                    <h3 class="text-left font-weight-light my-4 text-white">
                        <i class="fas fa-key fa-fw"></i> Reset Tenant Password
                    </h3>
                </div>
                
                <div class="card-body">
                    <!-- Search Section -->
                    <div class="search-section mb-5">
                        <div class="d-flex align-items-center mb-4 w-100">
                            <div class="input-group input-group-lg w-100">
                                <span class="input-group-text bg-light search-icon-wrapper">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search-icon lucide-search text-primary"><path d="m21 21-4.34-4.34"/><circle cx="11" cy="11" r="8"/></svg>
                                </span>
                                <input type="email" id="tenantEmail" class="form-control form-control-lg" 
                                       placeholder="Enter tenant email address..." autofocus>
                                <button id="searchBtn" class="btn btn-primary px-4">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search-icon lucide-search"><path d="m21 21-4.34-4.34"/><circle cx="11" cy="11" r="8"/></svg> Search
                                </button>
                            </div>
                        </div>
                        
                        <div id="searchResults" class="text-center py-4" style="display: none;">
                            <div class="spinner-border text-primary" role="status" id="searchSpinner">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Reset Form (Initially Hidden) -->
                    <div id="resetForm" class="reset-form" style="display: none;">
                        <div class="row mb-4">
                            <div class="col-md-12 mx-auto">
                                <div class="card border-0 shadow-sm animate__animated animate__zoomIn">
                                    <div class="card-body text-center">
                                        <div class="avatar-lg mx-auto mb-6">
                                            <img src="https://ui-avatars.com/api/?name=T&background=4e73df&color=fff&rounded=true&size=128" 
                                                 id="tenantAvatar" class="rounded-circle shadow" alt="Tenant Avatar">
                                        </div>
                                        <h4 class="mb-1 mt-3" id="tenantName">Tenant Name</h4>
                                        <p class="text-muted mb-3" id="tenantEmailDisplay">email@example.com</p>
                                        <p class="text-muted mb-4" id="tenantProperty">Room: <span class="fw-bold">Not specified</span></p>
                                        <p class="text-muted mb-4" id="tenantStatus">Room: <span class="fw-bold">Not specified</span></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <form id="passwordResetForm">
                            @csrf
                            <input type="hidden" id="tenantId" name="tenant_id">
                            
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="password" class="form-control form-control-lg" 
                                               id="newPassword" name="new_password" placeholder="New Password" required>
                                        <label for="newPassword">New Password</label>
                                        <div class="invalid-feedback">Please enter a password</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-floating">
                                        <input type="password" class="form-control form-control-lg" 
                                               id="confirmPassword" name="confirm_password" placeholder="Confirm Password" required>
                                        <label for="confirmPassword">Confirm Password</label>
                                        <div class="invalid-feedback">Passwords must match</div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-success btn-lg py-3">
                                    <i class="fas fa-sync-alt me-2"></i> Reset Password
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
                
                <div class="card-footer bg-light text-center py-3">
                    <p class="mb-0 text-muted">
                        <i class="fas fa-info-circle me-2"></i> 
                        Search for a tenant by email to reset their password
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Success Modal -->
<div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-body text-center p-5">
                <div class="mb-4">
                    <div class="avatar-lg mx-auto bg-soft-success rounded-circle">
                        <i class="fas fa-check-circle fa-3x text-success"></i>
                    </div>
                </div>
                <h4 class="mb-3">Password Reset Successful!</h4>
                <p class="text-muted mb-4" id="successMessage">
                    The tenant's password has been updated successfully.
                </p>
                <button type="button" class="btn btn-primary px-4" data-bs-dismiss="modal">
                    <i class="fas fa-check me-2"></i> Got it!
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        transition: all 0.3s ease;
        border: none;
    }
    
    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    
    .search-section {
        /* background: rgba(78, 115, 223, 0.05); */
        border-radius: 10px;
        padding: 2rem;
    }
    
    .reset-form {
        /* background: rgba(46, 184, 92, 0.05); */
        border-radius: 10px;
        padding: 2rem;
    }
    
    .form-control-lg {
        height: calc(3.5rem + 2px);
        font-size: 1.1rem;
    }
    
    #searchBtn {
        transition: all 0.3s ease;
    }
    
    #searchBtn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 10px rgba(0,0,0,0.1);
    }
    
    .avatar-lg {
        width: 100px;
        height: 100px;
        margin: 0 auto;
    }
    @media (max-width: 477px) {
         .search-section {
            padding: 1rem 0rem;

        }
        .search-icon-wrapper{
            display: none;
        }
        .reset-form {
            padding: 1rem 0rem;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Search for tenant
        document.getElementById('searchBtn').addEventListener('click', searchTenant);
        document.getElementById('tenantEmail').addEventListener('keypress', function(e) {
            if (e.key === 'Enter') searchTenant();
        });
        
        // Password reset form validation
        document.getElementById('passwordResetForm').addEventListener('submit', resetPassword);
        
        // Confirm password validation
        document.getElementById('confirmPassword').addEventListener('input', validatePasswordMatch);
    });
    
    function searchTenant() {
        const email = document.getElementById('tenantEmail').value.trim();
        
        if (!email) {
            showAlert('Please enter a tenant email address', 'error');
            return;
        }
        
        // Show loading spinner
        const searchResults = document.getElementById('searchResults');
        searchResults.style.display = 'block';
        document.getElementById('searchSpinner').style.display = 'block';
        
        // Hide reset form if shown
        document.getElementById('resetForm').style.display = 'none';
        
        // AJAX request to search for tenant
        fetch(`/admin/manage-password/search?email=${encodeURIComponent(email)}`, {
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.success && data.tenant) {
                displayTenantInfo(data.tenant);
            } else {
                showAlert(data.message || 'Tenant not found', 'error');
                searchResults.style.display = 'none';
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('An error occurred while searching', 'error');
            searchResults.style.display = 'none';
        });
    }
    
    function displayTenantInfo(tenant) {
        // Hide spinner
        document.getElementById('searchResults').style.display = 'none';
        
        // Populate tenant info
        document.getElementById('tenantId').value = tenant.id;
        document.getElementById('tenantName').textContent = tenant.name;
        document.getElementById('tenantEmailDisplay').textContent = tenant.email;
        
        // Update avatar
        const avatar = document.getElementById('tenantAvatar');
        avatar.src = `https://ui-avatars.com/api/?name=${encodeURIComponent(tenant.name)}&background=4e73df&color=fff&rounded=true&size=128`;
        
        // Show property info if available
        if (tenant.room) {
            document.getElementById('tenantProperty').innerHTML = `Room: <span class="fw-bold">${tenant.room.name}</span>`;
        }
        if (tenant.status && tenant.status === 'active') {
            document.getElementById('tenantStatus').innerHTML = `Status: <span class="fw-bold text-success">${tenant.status}</span>`;
        }
        if (tenant.status && tenant.status === 'inactive') {
            document.getElementById('tenantStatus').innerHTML = `Status: <span class="fw-bold text-secondary">${tenant.status}</span>`;
        }
        
        // Show reset form with animation
        const resetForm = document.getElementById('resetForm');
        resetForm.style.display = 'block';
        resetForm.classList.add('animate__animated', 'animate__zoomIn');
        
        // Reset form
        document.getElementById('passwordResetForm').reset();
    }
    
    function validatePasswordMatch() {
        const password = document.getElementById('newPassword').value;
        const confirmPassword = this.value;
        const feedback = this.nextElementSibling;
        
        if (password !== confirmPassword) {
            this.classList.add('is-invalid');
            feedback.textContent = 'Passwords do not match';
        } else {
            this.classList.remove('is-invalid');
        }
    }
    
    function resetPassword(e) {
        e.preventDefault();
        
        const form = e.target;
        const formData = new FormData(form);
        const password = formData.get('new_password');
        const confirmPassword = formData.get('confirm_password');
        
        // Validate passwords match
        if (password !== confirmPassword) {
            showAlert('Passwords do not match', 'error');
            return;
        }
        
        // Validate password strength (optional)
        if (password.length < 8) {
            showAlert('Password must be at least 8 characters', 'error');
            return;
        }
        
        // Show loading state
        const submitBtn = form.querySelector('button[type="submit"]');
        const originalText = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Resetting...';
        submitBtn.disabled = true;
        
        // AJAX request to reset password
        fetch('/admin/manage-password/reset-password', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Show success modal
                const successModal = new bootstrap.Modal(document.getElementById('successModal'));
                document.getElementById('successMessage').textContent = data.message || 'Password reset successfully';
                successModal.show();
                
                // Reset form
                form.reset();
            } else {
                showAlert(data.message || 'Failed to reset password', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('An error occurred while resetting password', 'error');
        })
        .finally(() => {
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        });
    }
    
    function showAlert(message, type) {
        // Remove any existing alerts
        const existingAlerts = document.querySelectorAll('.alert-dismissible');
        existingAlerts.forEach(alert => alert.remove());
        
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed top-0 start-50 translate-middle-x mt-3`;
        alertDiv.style.zIndex = '1100';
        alertDiv.role = 'alert';
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        `;
        
        document.body.appendChild(alertDiv);
        
        // Auto-dismiss after 5 seconds
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alertDiv);
            bsAlert.close();
        }, 5000);
    }
</script>
@endsection