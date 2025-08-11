@extends('layouts.app')

@section('content')
<div class="row gy-6">
    <div class="col-12 pb-3">
        <div class="card h-100">
            <h5 class="card-header">Tenants</h5>
        </div>
    </div>
</div>

<div class="order-xxl-1 order-2">
    @include('includes.message')
    <div class="card  h-100">
        <div class="card-header">
        <div class="row align-items-center">
            <!-- Search Column - Takes full width on mobile, 1/3 on larger screens -->
            <div class="col-12 col-md-4 mb-2 mb-md-0">
                <input type="search" id="searchInput" class="form-control" placeholder="Search Users...">
            </div>
            
            <!-- Pagination Controls Column - Takes full width on mobile, 1/3 on larger screens -->
            <div class="col-12 col-md-4 mb-2 mb-md-0">
                <div class="d-flex flex-wrap justify-content-center justify-content-md-start align-items-center">
                    <div class="me-3 mb-1 mb-md-0">
                        <label class="me-2">Show:</label>
                        <select id="rowsPerPage" class="form-select d-inline-block w-auto" aria-label="Rows per page" onchange="window.location.href = this.value">
                            <option value="{{ request()->fullUrlWithQuery(['per_page' => 5]) }}" {{ request('per_page', 5) == 5 ? 'selected' : '' }}>5</option>
                            <option value="{{ request()->fullUrlWithQuery(['per_page' => 10]) }}" {{ request('per_page', 5) == 10 ? 'selected' : '' }}>10</option>
                            <option value="{{ request()->fullUrlWithQuery(['per_page' => 25]) }}" {{ request('per_page', 5) == 25 ? 'selected' : '' }}>25</option>
                            <option value="{{ request()->fullUrlWithQuery(['per_page' => 50]) }}" {{ request('per_page', 5) == 50 ? 'selected' : '' }}>50</option>
                            <option value="{{ request()->fullUrlWithQuery(['per_page' => 100]) }}" {{ request('per_page', 5) == 100 ? 'selected' : '' }}>100</option>
                        </select>
                        <span class="ms-2">entries</span>
                    </div>
                    <div id="paginationControls" class="btn-group"></div>
                </div>
            </div>
            
            <!-- Action Buttons Column - Takes full width on mobile, 1/3 on larger screens -->
            <div class="col-12 col-md-4">
                <div class="d-flex flex-wrap justify-content-end gap-2">
                    <div class="dropdown mb-1 mb-md-0">
                        <button class="btn btn-outline-secondary dropdown-toggle d-flex gap-1 align-items-center" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-down-to-line-icon lucide-arrow-down-to-line icon-20px"><path d="M12 17V3"/><path d="m6 11 6 6 6-6"/><path d="M19 21H5"/></svg> Export
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item d-flex align-items-center justify-between gap-2" href="#" onclick="exportData('csv')"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-text-icon lucide-file-text icon-16px"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/></svg>Csv</a></li>
                            <li><a class="dropdown-item d-flex align-items-center justify-between gap-2" href="#" onclick="exportData('excel')"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-x-icon lucide-file-x icon-16px"><path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="m14.5 12.5-5 5"/><path d="m9.5 12.5 5 5"/></svg>Excel</a></li>
                            <li><a class="dropdown-item d-flex align-items-center justify-between gap-2" href="#" onclick="exportData('pdf')"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-file-scan-icon lucide-file-scan icon-16px"><path d="M20 10V7l-5-5H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h4"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M16 14a2 2 0 0 0-2 2"/><path d="M20 14a2 2 0 0 1 2 2"/><path d="M20 22a2 2 0 0 0 2-2"/><path d="M16 22a2 2 0 0 1-2-2"/></svg>Pdf</a></li>
                        </ul>
                    </div>
                    <a href="{{ route('tenants.create') }}" class="btn btn-primary d-flex gap-1 align-items-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-plus-icon lucide-plus"><path d="M5 12h14"/><path d="M12 5v14"/></svg>Add New Tenant
                    </a>
                </div>
            </div>
        </div>
    </div>
        
        <!-- Bulk Actions Bar -->
        <div id="bulkActionsBar" class="card-body border-bottom py-2" style="display: none;">
            <div class="d-flex align-items-center gap-2">
                <span id="selectedCount" class="text-muted">0 selected</span>
                <button class="btn btn-sm btn-outline-primary" onclick="bulkEdit()">Bulk Edit</button>
                <button class="btn btn-sm btn-outline-danger" onclick="confirmBulkDelete()">Bulk Delete</button>
                <button class="btn btn-sm btn-outline-secondary" onclick="clearSelection()">Clear Selection</button>
            </div>
        </div>

         <!-- Bulk Delete Form (hidden by default) -->
        <form id="bulkDeleteForm" action="{{ route('tenants.bulk-delete') }}" method="POST" style="display: none;">
            @csrf
            @method('DELETE')
            <input type="hidden" name="ids" id="bulkDeleteIds">
        </form>

        <div class="card overflow-hidden h-100">
            <div class="table-responsive">
                <table class="table table-sm" id="usersTable">
                    <thead>
                        <tr>
                            <th class="text-truncate">
                                <input type="checkbox" id="selectAll" class="form-check-input ms-2" aria-label="Select all rows"/>
                            </th>
                            <th class="text-truncate sortable" data-column="full_name" style="cursor: pointer;">
                                Full Name 
                                <span class="sort-indicator">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-up-down-icon lucide-arrow-up-down icon-16px text-secondary"><path d="m21 16-4 4-4-4"/><path d="M17 20V4"/><path d="m3 8 4-4 4 4"/><path d="M7 4v16"/></svg>
                                    <i class="bi bi-arrow-up-down"></i>
                                </span>
                            </th>
                            <th class="text-truncate sortable" data-column="nickname" style="cursor: pointer;">
                                Nickname 
                                <span class="sort-indicator">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-up-down-icon lucide-arrow-up-down icon-16px text-secondary"><path d="m21 16-4 4-4-4"/><path d="M17 20V4"/><path d="m3 8 4-4 4 4"/><path d="M7 4v16"/></svg>
                                </span>
                            </th>
                            <th class="text-truncate sortable" data-column="email" style="cursor: pointer;">
                                Email 
                                <span class="sort-indicator">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-up-down-icon lucide-arrow-up-down icon-16px text-secondary"><path d="m21 16-4 4-4-4"/><path d="M17 20V4"/><path d="m3 8 4-4 4 4"/><path d="M7 4v16"/></svg>
                                </span>
                            </th>
                            <th class="text-truncate" data-column="room">Room</th>
                            <th class="text-truncate sortable" data-column="phone" style="cursor: pointer;">
                                Phone Number 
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
                            <th class="text-truncate sortable" data-column="created_at" style="cursor: pointer;">
                                Start Date 
                                <span class="sort-indicator">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-arrow-up-down-icon lucide-arrow-up-down icon-16px text-secondary"><path d="m21 16-4 4-4-4"/><path d="M17 20V4"/><path d="m3 8 4-4 4 4"/><path d="M7 4v16"/></svg>
                                </span>
                            </th>
                            <th class="text-truncate">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if (isset($tenants) && $tenants->count() > 0)
                            @foreach ($tenants as $tenant)
                        <tr class="table-row" data-id="{{ $tenant->id }}">
                            <td class="control" tabindex="0">
                                <input type="checkbox" class="form-check-input ms-2 row-checkbox" value="{{ $tenant->id }}" aria-label="Select row"/>
                            </td>
                            <td class="user-full-name">{{ $tenant->name }}</td>
                            <td class="user-nickname">{{ $tenant->nickname }}</td>
                            <td class="user-email">{{ $tenant->email }}</td>
                            <td class="tenant-room">{{ $tenant->room->name }}</td>
                            <td class="user-phone">{{ $tenant->phone }}</td>
                            <td class="user-status">
                                <span class="badge bg-{{ $tenant->status === 'active' ? 'success' : ($tenant->status === 'inactive' ? 'warning' : 'danger') }}">
                                    {{ ucfirst($tenant->status) }}
                                </span>
                            </td>
                            <td class="text-truncate user-date" data-date="{{ $tenant->created_at }}">
                                <span class="text-nowrap">{{ $tenant->created_at }}</span>
                            </td>
                            <td>
                                

                                <div class="btn-group">
                                    <button class="btn btn-primary dropdown-toggle" type="button" id="actionsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="bx bx-cog me-1"></i> Actions
                                    </button>
                                    <ul class="dropdown-menu" aria-labelledby="actionsDropdown">
                                        <li><a class="dropdown-item d-flex gap-2" href="{{ route('tenants.edit', $tenant->id) }}"><i class="icon-base ri mingcute--edit-line"></i>Edit</a></li>
                                        
                                        <!-- <li><hr class="dropdown-divider"></li> -->
                                        <li><a href="{{ route('tenants.show', $tenant->id) }}" class="dropdown-item d-flex gap-2"> <i class="icon-base ri iconamoon--eye-thin"></i> Show</a></li>
                                        <li>
                                            <form action="{{ route('tenants.destroy', $tenant->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this Tenant?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item d-flex gap-2"> <i class="icon-base ri bx--trash"></i> Delete</button>
                                            </form>
                                        </li>
                                        <li><a class="dropdown-item d-flex gap-2" href="{{ route('tenants.pdf-download', $tenant->id) }}"><i class="icon-base ri ri--file-pdf-line"></i> Download PDF</a></li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                            @endforeach
                        @else
                         <tr>
                            <td colspan="9" class="text-center text-muted py-4">No Tenants found</td>
                        </tr>
                        @endif
                    </tbody>
                </table>
                <div class="card-footer  w-100">
                    {{ $tenants->links('pagination::bootstrap-5') }}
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
        initializeSearch();
        initializeCheckboxes();
        initializeSorting();
        initializeExport();
    });

    // Search functionality
    function initializeSearch() {
        const searchInput = document.getElementById('searchInput');
        const tableRows = document.querySelectorAll('#usersTable tbody tr.table-row');

        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            tableRows.forEach(row => {
                const fullName = row.querySelector('.user-full-name').textContent.toLowerCase();
                const nickname = row.querySelector('.user-nickname').textContent.toLowerCase();
                const email = row.querySelector('.user-email').textContent.toLowerCase();
                const phone = row.querySelector('.user-phone').textContent.toLowerCase();
                const status = row.querySelector('.user-status').textContent.toLowerCase();
                const date = row.querySelector('.user-date').textContent.toLowerCase();
                const room = row.querySelector('.tenant-room').textContent.toLowerCase();
                const matches = fullName.includes(searchTerm) || nickname.includes(searchTerm) || 
                               email.includes(searchTerm) || phone.includes(searchTerm) || 
                               status.includes(searchTerm) || date.includes(searchTerm) || 
                               room.includes(searchTerm);
                row.style.display = matches ? '' : 'none';
            });
            updateSelectAllState();
        });
    }

    // Checkbox functionality
    function initializeCheckboxes() {
        const selectAllCheckbox = document.getElementById('selectAll');
        const rowCheckboxes = document.querySelectorAll('.row-checkbox');
        const bulkActionsBar = document.getElementById('bulkActionsBar');
        const selectedCount = document.getElementById('selectedCount');

        selectAllCheckbox.addEventListener('change', function () {
            const visibleRows = getVisibleRows();
            visibleRows.forEach(row => {
                row.querySelector('.row-checkbox').checked = this.checked;
            });
            updateBulkActionsBar();
        });

        rowCheckboxes.forEach(checkbox => {
            checkbox.addEventListener('change', () => {
                updateSelectAllState();
                updateBulkActionsBar();
            });
        });

        function updateSelectAllState() {
            const visibleRows = getVisibleRows();
            const visibleCheckboxes = visibleRows.map(row => row.querySelector('.row-checkbox'));
            const checkedCount = visibleCheckboxes.filter(cb => cb.checked).length;
            selectAllCheckbox.checked = checkedCount === visibleCheckboxes.length && checkedCount > 0;
            selectAllCheckbox.indeterminate = checkedCount > 0 && checkedCount < visibleCheckboxes.length;
        }

        function updateBulkActionsBar() {
            const checkedBoxes = document.querySelectorAll('.row-checkbox:checked');
            selectedCount.textContent = `${checkedBoxes.length} selected`;
            bulkActionsBar.style.display = checkedBoxes.length > 0 ? 'block' : 'none';
        }

        function getVisibleRows() {
            return Array.from(document.querySelectorAll('#usersTable tbody tr.table-row'))
                .filter(row => row.style.display !== 'none');
        }
    }

    // Sorting functionality
    function initializeSorting() {
        const sortableHeaders = document.querySelectorAll('.sortable');
        let currentSort = { column: null, direction: 'asc' };

        sortableHeaders.forEach(header => {
            header.addEventListener('click', function () {
                const column = this.dataset.column;
                if (currentSort.column === column) {
                    currentSort.direction = currentSort.direction === 'asc' ? 'desc' : 'asc';
                } else {
                    currentSort = { column: column, direction: 'asc' };
                }
                updateSortIndicators(header, currentSort.direction);
                sortTable(column, currentSort.direction);
            });
        });

        function updateSortIndicators(activeHeader, direction) {
            sortableHeaders.forEach(header => {
                const icon = header.querySelector('.sort-indicator i');
                icon.className = 'bi bi-arrow-up-down';
            });
            const activeIcon = activeHeader.querySelector('.sort-indicator i');
            activeIcon.className = direction === 'asc' ? 'bi bi-arrow-up' : 'bi bi-arrow-down';
        }

        function sortTable(column, direction) {
            const tbody = document.querySelector('#usersTable tbody');
            const rows = Array.from(tbody.querySelectorAll('tr.table-row'));

            rows.sort((a, b) => {
                let aValue = getValue(a, column);
                let bValue = getValue(b, column);

                if (aValue < bValue) return direction === 'asc' ? -1 : 1;
                if (aValue > bValue) return direction === 'asc' ? 1 : -1;
                return 0;
            });

            rows.forEach(row => tbody.appendChild(row));
        }

        function getValue(row, column) {
            if (column === 'full_name') {
                return row.querySelector('.user-full-name').textContent.trim().toLowerCase();
            } else if (column === 'nickname') {
                return row.querySelector('.user-nickname').textContent.trim().toLowerCase();
            } else if (column === 'email') {
                return row.querySelector('.user-email').textContent.trim().toLowerCase();
            } else if (column === 'phone') {
                return row.querySelector('.user-phone').textContent.trim().toLowerCase();
            } else if (column === 'status') {
                return row.querySelector('.user-status').textContent.trim().toLowerCase();
            } else if (column === 'created_at') {
                return new Date(row.querySelector('.user-date').dataset.date);
            }
            return '';
        }
    }

    // Export functionality
    function initializeExport() {
        // Already handled by onclick attributes
    }

    function exportData(format) {
        const visibleRows = Array.from(document.querySelectorAll('#usersTable tbody tr.table-row'))
            .filter(row => row.style.display !== 'none');
        const data = visibleRows.map(row => ({
            full_name: row.querySelector('.user-full-name').textContent.trim(),
            nickname: row.querySelector('.user-nickname').textContent.trim(),
            email: row.querySelector('.user-email').textContent.trim(),
            room: row.querySelector('.tenant-room').textContent.trim(),
            phone: row.querySelector('.user-phone').textContent.trim(),
            status: row.querySelector('.user-status').textContent.trim(),
            created_at: row.querySelector('.user-date').dataset.date
        }));

        switch (format) {
            case 'csv':
                exportToCSV(data);
                break;
            case 'excel':
                exportToExcel(data);
                break;
            case 'pdf':
                exportToPDF(data);
                break;
        }
    }

    function exportToCSV(data) {
        const headers = ['Full Name', 'Nickname', 'Email', 'Room', 'Phone Number', 'Status', 'Created At'];
        const rows = data.map(row => `"${row.full_name}","${row.nickname}","${row.email}",${row.room},"${row.phone}","${row.status}","${row.created_at}"`);
        const csv = [headers.join(','), ...rows].join('\n');
        downloadFile(csv, 'tenants.csv', 'text/csv');
    }

    function exportToExcel(data) {
        const headers = ['Full Name', 'Nickname', 'Email', 'Room', 'Phone Number', 'Status', 'Created At'];
        const rows = data.map(row => `${row.full_name}\t${row.nickname}\t${row.email}\t${row.room}\t${row.phone}\t${row.status}\t${row.created_at}`);
        const tsv = [headers.join('\t'), ...rows].join('\n');
        downloadFile(tsv, 'tenants.xlsx', 'application/vnd.ms-excel');
    }

    function exportToPDF(data) {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();

        const headers = [['Full Name', 'Nickname', 'Email', 'Room', 'Phone Number', 'Status', 'Created At']];
        const rows = data.map(row => [row.full_name, row.nickname, row.email, row.room, row.phone, row.status, row.created_at]);

        doc.text('Tenants Data', 14, 15);
        doc.autoTable({
            head: headers,
            body: rows,
            startY: 20,
            theme: 'striped',
            headStyles: { fillColor: [52, 152, 219] }
        });

        doc.save(`tenants_${new Date().toISOString().slice(0,10)}.pdf`);
    }

    function downloadFile(content, filename, contentType) {
        const blob = new Blob([content], { type: contentType });
        const url = URL.createObjectURL(blob);
        const link = document.createElement('a');
        link.href = url;
        link.download = filename;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);
    }
    

    // Bulk delete
      function bulkDelete(ids) {
        // Set the IDs in the hidden form field
        // document.getElementById('bulkDeleteIds').value = JSON.stringify(ids);
        document.getElementById('bulkDeleteIds').value = ids;
        // console.log(document.getElementById('bulkDeleteIds').value);
        // return;
        
        // Submit the form
        document.getElementById('bulkDeleteForm').submit();
    }


    // Bulk Actions
    function bulkEdit() {
        const selectedIds = getSelectedIds();
        if (selectedIds.length === 0) return alert('Please select users to edit.');
        alert(`Bulk editing ${selectedIds.length} users.`);
    }

    function confirmBulkDelete() {
        const selectedIds = getSelectedIds();

        if (selectedIds.length === 0) return alert('Please select tenants to delete.');
        if (confirm(`Are you sure you want to delete ${selectedIds.length} tenants?`)) {
            bulkDelete(selectedIds);
        }
    }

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