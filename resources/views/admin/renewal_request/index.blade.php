@extends('layouts.app')

@section('content')
<div class="row gy-6">
    <div class="col-12 pb-3">
        <div class="card h-100">
            <h5 class="card-header"></h5>
        </div>
    </div>
</div>

<div class="order-xxl-1 order-2">
    @include('includes.message')
    <div class="card h-100">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div class="d-flex gap-3">
                <input type="search" id="searchInput" class="form-control" placeholder="Search Tenants..." style="width: 250px;">
                
                <!-- Filter Dropdown -->
                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="filterDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-funnel"></i> Filters
                    </button>
                    <div class="dropdown-menu p-3" aria-labelledby="filterDropdown" style="width: 300px;">
                        <div class="mb-3">
                            <label for="statusFilter" class="form-label">Status</label>
                            <select class="form-select" id="statusFilter">
                                <option value="">All Statuses</option>
                                <option value="pending">Pending</option>
                                <option value="approved">Approved</option>
                                <option value="rejected">Rejected</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="dateFromFilter" class="form-label">Date From</label>
                            <input type="date" class="form-control" id="dateFromFilter">
                        </div>
                        <div class="mb-3">
                            <label for="dateToFilter" class="form-label">Date To</label>
                            <input type="date" class="form-control" id="dateToFilter">
                        </div>
                        <div class="d-flex justify-content-between">
                            <button class="btn btn-sm btn-outline-secondary" onclick="resetFilters()">Reset</button>
                            <button class="btn btn-sm btn-primary" onclick="applyFilters()">Apply</button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="d-flex justify-content-between align-items-center px-4 py-2">
                <div>
                    <label class="me-2">Show:</label>
                    <select id="rowsPerPage" class="form-select d-inline-block w-auto" aria-label="Rows per page">
                        <option value="5">5</option>
                        <option value="10" selected>10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                        <option value="100">100</option>
                    </select>
                    <span class="ms-2">entries</span>
                </div>
            </div>
        </div>
        
        <!-- Bulk Actions Bar -->
        <div id="bulkActionsBar" class="card-body border-bottom py-2" style="display: none;">
            <div class="d-flex align-items-center gap-2">
                <span id="selectedCount" class="text-muted">0 selected</span>
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="bulkStatusDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        Change Status
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="bulkStatusDropdown">
                        <li><a class="dropdown-item" href="#" onclick="bulkUpdateStatus('pending')">Mark as Pending</a></li>
                        <li><a class="dropdown-item" href="#" onclick="bulkUpdateStatus('approved')">Mark as Approved</a></li>
                        <li><a class="dropdown-item" href="#" onclick="bulkUpdateStatus('rejected')">Mark as Rejected</a></li>
                    </ul>
                </div>
                <button class="btn btn-sm btn-outline-secondary" onclick="clearSelection()">Clear Selection</button>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm" id="tenantsTable">
                    <thead>
                        <tr>
                            <th class="text-truncate">
                                <input type="checkbox" id="selectAll" class="form-check-input ms-2" aria-label="Select all rows"/>
                            </th>
                            <th class="text-truncate sortable" data-column="name" style="cursor: pointer;">
                                Tenant Name 
                                <span class="sort-indicator">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-up-down-icon lucide-arrow-up-down icon-16px text-secondary"><path d="m21 16-4 4-4-4"/><path d="M17 20V4"/><path d="m3 8 4-4 4 4"/><path d="M7 4v16"/></svg>
                                </span>
                            </th>
                            <th class="text-truncate sortable" data-column="room" style="cursor: pointer;">
                                Room Name 
                                <span class="sort-indicator">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-up-down-icon lucide-arrow-up-down icon-16px text-secondary"><path d="m21 16-4 4-4-4"/><path d="M17 20V4"/><path d="m3 8 4-4 4 4"/><path d="M7 4v16"/></svg>
                                </span>
                            </th>
                            <th class="text-truncate sortable" data-column="expiry_date" style="cursor: pointer;">
                                Expiry Date 
                                <span class="sort-indicator">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-up-down-icon lucide-arrow-up-down icon-16px text-secondary"><path d="m21 16-4 4-4-4"/><path d="M17 20V4"/><path d="m3 8 4-4 4 4"/><path d="M7 4v16"/></svg>
                                </span>
                            </th>
                            <th class="text-truncate sortable" data-column="created_at" style="cursor: pointer;">
                                Date 
                                <span class="sort-indicator">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-up-down-icon lucide-arrow-up-down icon-16px text-secondary"><path d="m21 16-4 4-4-4"/><path d="M17 20V4"/><path d="m3 8 4-4 4 4"/><path d="M7 4v16"/></svg>
                                </span>
                            </th>
                            <th class="text-truncate sortable" data-column="status" style="cursor: pointer;">
                                Status 
                                <span class="sort-indicator">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-up-down-icon lucide-arrow-up-down icon-16px text-secondary"><path d="m21 16-4 4-4-4"/><path d="M17 20V4"/><path d="m3 8 4-4 4 4"/><path d="M7 4v16"/></svg>
                                </span>
                            </th>
                            <th class="text-truncate">Action</th>
                        </tr>
                    </thead>
                    <tbody id="tenantsTableBody">
                        <!-- Table body will be populated via AJAX -->
                    </tbody>
                </table>
                <div id="paginationContainer" class="mt-3">
                    <!-- Pagination will be loaded via AJAX -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Include jsPDF and autoTable via CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>

<script type="text/javascript">
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize the table
        loadTenantsData();
        
        // Initialize event listeners
        initializeSearch();
        initializeCheckboxes();
        initializeSorting();
        initializeExport();
        
        // Initialize per page change
        document.getElementById('rowsPerPage').addEventListener('change', function() {
            loadTenantsData();
        });
    });

    // Current sorting state
    let currentSort = { column: 'created_at', direction: 'desc' };
    let currentPage = 1;

    // Load tenants data via AJAX
    function loadTenantsData(page = 1) {
        currentPage = page;
        const perPage = document.getElementById('rowsPerPage').value;
        const searchTerm = document.getElementById('searchInput').value;
        const statusFilter = document.getElementById('statusFilter').value;
        const dateFrom = document.getElementById('dateFromFilter').value;
        const dateTo = document.getElementById('dateToFilter').value;
        
        const queryParams = new URLSearchParams({
            page: page,
            per_page: perPage,
            search: searchTerm,
            status: statusFilter,
            date_from: dateFrom,
            date_to: dateTo,
            sort_column: currentSort.column,
            sort_direction: currentSort.direction
        });

        showLoadingState();
        
        fetch(`/renewal-requests/ajax?${queryParams.toString()}`, {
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
            updateTable(data);
            updatePagination(data);
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('Failed to load data. Please try again.', 'error');
        });
    }

    function showLoadingState() {
        const tbody = document.getElementById('tenantsTableBody');
        tbody.innerHTML = `
            <tr>
                <td colspan="7" class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </td>
            </tr>
        `;
    }

    function updateTable(data) {
        const tbody = document.getElementById('tenantsTableBody');
        
        if (data.data.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="text-center text-muted py-4">No tenants found</td>
                </tr>
            `;
            return;
        }
        
        let rows = '';
        data.data.forEach(renewalRequest => {
            rows += `
                <tr class="table-row" data-id="${renewalRequest.id}">
                    <td class="control" tabindex="0">
                        <input type="checkbox" class="form-check-input ms-2 row-checkbox" value="${renewalRequest.id}" aria-label="Select row"/>
                    </td>
                    <td class="tenant-name">${renewalRequest.tenant.name}</td>
                    <td class="tenant-room">${renewalRequest.room.name}</td>
                    <td class="tenant-expiry" data-date="${renewalRequest.tenant.rent_expiry_date}">
                        <span class="text-nowrap">${renewalRequest.tenant.rent_expiry_date}</span>
                    </td>
                    <td class="tenant-date" data-date="${renewalRequest.created_at}">
                        <span class="text-nowrap">${new Date(renewalRequest.created_at).toLocaleDateString()}</span>
                    </td>
                    <td class="tenant-status">
                        <span class="badge bg-${renewalRequest.status === 'approved' ? 'success' : (renewalRequest.status === 'pending' ? 'warning' : 'danger')}">
                            ${renewalRequest.status.charAt(0).toUpperCase() + renewalRequest.status.slice(1)}
                        </span>
                    </td>
                    <td>
                        <select name="status" class="form-select status-select" data-request-id="${renewalRequest.id}">
                            <option value="pending" ${renewalRequest.status === 'pending' ? 'selected' : ''}>Pending</option>
                            <option value="approved" ${renewalRequest.status === 'approved' ? 'selected' : ''}>Approved</option>
                            <option value="rejected" ${renewalRequest.status === 'rejected' ? 'selected' : ''}>Rejected</option>
                        </select>
                    </td>
                </tr>
            `;
        });
        
        tbody.innerHTML = rows;
        initializeStatusChangeHandlers();
    }

    function updatePagination(data) {
        const paginationContainer = document.getElementById('paginationContainer');
        
        if (!data.links) {
            paginationContainer.innerHTML = '';
            return;
        }
        
        let pagination = `
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted">
                    Showing ${data.from} to ${data.to} of ${data.total} entries
                </div>
                <nav aria-label="Page navigation">
                    <ul class="pagination mb-0">
        `;
        
        // Previous button
        if (data.prev_page_url) {
            pagination += `
                <li class="page-item">
                    <a class="page-link" href="#" onclick="loadTenantsData(${data.current_page - 1})" aria-label="Previous">
                        <span aria-hidden="true">&laquo;</span>
                    </a>
                </li>
            `;
        } else {
            pagination += `
                <li class="page-item disabled">
                    <span class="page-link" aria-hidden="true">&laquo;</span>
                </li>
            `;
        }
        
        // Page numbers
        for (let i = 1; i <= data.last_page; i++) {
            if (i === data.current_page) {
                pagination += `
                    <li class="page-item active"><span class="page-link">${i}</span></li>
                `;
            } else {
                pagination += `
                    <li class="page-item"><a class="page-link" href="#" onclick="loadTenantsData(${i})">${i}</a></li>
                `;
            }
        }
        
        // Next button
        if (data.next_page_url) {
            pagination += `
                <li class="page-item">
                    <a class="page-link" href="#" onclick="loadTenantsData(${data.current_page + 1})" aria-label="Next">
                        <span aria-hidden="true">&raquo;</span>
                    </a>
                </li>
            `;
        } else {
            pagination += `
                <li class="page-item disabled">
                    <span class="page-link" aria-hidden="true">&raquo;</span>
                </li>
            `;
        }
        
        pagination += `
                    </ul>
                </nav>
            </div>
        `;
        
        paginationContainer.innerHTML = pagination;
    }

    // Filter functions
    function applyFilters() {
        loadTenantsData(1); // Reset to first page when applying filters
    }

    function resetFilters() {
        document.getElementById('statusFilter').value = '';
        document.getElementById('dateFromFilter').value = '';
        document.getElementById('dateToFilter').value = '';
        applyFilters();
    }

    // Initialize status change handlers
    function initializeStatusChangeHandlers() {
        document.querySelectorAll('.status-select').forEach(select => {
            select.addEventListener('change', function() {
                const requestId = this.dataset.requestId;
                const newStatus = this.value;
                
                updateRenewalRequestStatus(requestId, newStatus);
            });
        });
    }

    // AJAX function to update renewal request status
    function updateRenewalRequestStatus(requestId, newStatus) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        fetch(`/renewal-requests/${requestId}/update-status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                status: newStatus
            })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Reload the current page to reflect changes
                loadTenantsData(currentPage);
                showAlert('Status updated successfully!', 'success');
            } else {
                showAlert(data.message || 'Failed to update status', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showAlert('An error occurred while updating the status', 'error');
        });
    }

    // Bulk status update function
    function bulkUpdateStatus(newStatus) {
        const selectedIds = getSelectedIds();
        if (selectedIds.length === 0) {
            return showAlert('Please select at least one request to update', 'error');
        }

        if (confirm(`Are you sure you want to change status to ${newStatus} for ${selectedIds.length} request(s)?`)) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            
            fetch('/renewal-requests/bulk-update-status', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    ids: selectedIds,
                    status: newStatus
                })
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                if (data.success) {
                    loadTenantsData(currentPage);
                    showAlert(`Status updated to ${newStatus} for ${selectedIds.length} request(s)`, 'success');
                    clearSelection();
                } else {
                    showAlert(data.message || 'Failed to update status', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('An error occurred while updating status', 'error');
            });
        }
    }

    // Helper function to show alerts
    function showAlert(message, type) {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show`;
        alertDiv.role = 'alert';
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        `;
        
        const container = document.querySelector('.order-xxl-1.order-2');
        if (container) {
            container.insertBefore(alertDiv, container.firstChild);
            
            setTimeout(() => {
                const bsAlert = new bootstrap.Alert(alertDiv);
                bsAlert.close();
            }, 5000);
        }
    }

    // Search functionality
    function initializeSearch() {
        const searchInput = document.getElementById('searchInput');
        let searchTimeout;

        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                loadTenantsData(1); // Reset to first page when searching
            }, 500);
        });
    }

    // Checkbox functionality
    function initializeCheckboxes() {
        const selectAllCheckbox = document.getElementById('selectAll');
        const bulkActionsBar = document.getElementById('bulkActionsBar');
        const selectedCount = document.getElementById('selectedCount');

        selectAllCheckbox.addEventListener('change', function () {
            const visibleCheckboxes = document.querySelectorAll('.row-checkbox');
            visibleCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
            updateBulkActionsBar();
        });

        document.addEventListener('change', (event) => {
            if (event.target.classList.contains('row-checkbox')) {
                updateSelectAllState();
                updateBulkActionsBar();
            }
        });

        function updateSelectAllState() {
            const visibleCheckboxes = document.querySelectorAll('.row-checkbox');
            const checkedCount = Array.from(visibleCheckboxes).filter(cb => cb.checked).length;
            selectAllCheckbox.checked = checkedCount === visibleCheckboxes.length && checkedCount > 0;
            selectAllCheckbox.indeterminate = checkedCount > 0 && checkedCount < visibleCheckboxes.length;
        }

        function updateBulkActionsBar() {
            const checkedBoxes = document.querySelectorAll('.row-checkbox:checked');
            selectedCount.textContent = `${checkedBoxes.length} selected`;
            bulkActionsBar.style.display = checkedBoxes.length > 0 ? 'block' : 'none';
        }
    }

    // Sorting functionality
    function initializeSorting() {
        const sortableHeaders = document.querySelectorAll('.sortable');

        sortableHeaders.forEach(header => {
            header.addEventListener('click', function () {
                const column = this.dataset.column;
                if (currentSort.column === column) {
                    currentSort.direction = currentSort.direction === 'asc' ? 'desc' : 'asc';
                } else {
                    currentSort = { column: column, direction: 'asc' };
                }
                updateSortIndicators(header, currentSort.direction);
                loadTenantsData(1); // Reset to first page when sorting
            });
        });

        function updateSortIndicators(activeHeader, direction) {
            sortableHeaders.forEach(header => {
                const icon = header.querySelector('.sort-indicator i');
                if (icon) icon.className = 'bi bi-arrow-up-down';
            });
            const activeIcon = activeHeader.querySelector('.sort-indicator i');
            if (activeIcon) activeIcon.className = direction === 'asc' ? 'bi bi-arrow-up' : 'bi bi-arrow-down';
        }
    }

    // Export functionality
    function initializeExport() {
        // Implementation remains the same as before
    }

    function exportData(format) {
        // Implementation remains the same as before
    }

    // Bulk Actions
    function clearSelection() {
        document.querySelectorAll('.row-checkbox').forEach(cb => cb.checked = false);
        document.getElementById('selectAll').checked = false;
        document.getElementById('selectAll').indeterminate = false;
        document.getElementById('bulkActionsBar').style.display = 'none';
    }

    function getSelectedIds() {
        return Array.from(document.querySelectorAll('.row-checkbox:checked')).map(cb => cb.value);
    }
</script>
@endsection