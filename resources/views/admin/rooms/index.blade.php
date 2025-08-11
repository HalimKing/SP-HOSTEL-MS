@extends('layouts.app')

@section('content')
<div class="row gy-6">
    <div class="col-12 pb-3">
        <div class="card h-100">
            <h5 class="card-header">Rooms</h5>
        </div>
    </div>
</div>

<div class="order-xxl-1 order-2">
    @include('includes.message')
    <div class="card  h-100">
        <div class="card-header">
    <div class="row align-items-center g-3">
        <!-- Search Column -->
        <div class="col-12 col-md-4 order-1">
            <input type="search" id="searchInput" class="form-control" placeholder="Search Rooms...">
        </div>
        
        <!-- Pagination Controls Column -->
        <div class="col-12 col-md-4 order-3 order-md-2">
            <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-md-start gap-3">
                <div class="d-flex align-items-center">
                    <label class="me-2 mb-0">Show:</label>
                    <select id="rowsPerPage" class="form-select" aria-label="Rows per page" onchange="window.location.href = this.value">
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
        
        <!-- Action Buttons Column -->
        <div class="col-12 col-md-4 order-2 order-md-3">
            <div class="d-flex flex-wrap justify-content-end gap-2">
                <div class="dropdown">
                    <button class="btn btn-outline-secondary dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 17V3"/><path d="m6 11 6 6 6-6"/><path d="M19 21H5"/>
                        </svg>
                        Export
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item d-flex align-items-center gap-2" href="#" onclick="exportData('csv')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M10 9H8"/><path d="M16 13H8"/><path d="M16 17H8"/>
                            </svg>
                            CSV
                        </a></li>
                        <li><a class="dropdown-item d-flex align-items-center gap-2" href="#" onclick="exportData('excel')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M15 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V7Z"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="m14.5 12.5-5 5"/><path d="m9.5 12.5 5 5"/>
                            </svg>
                            Excel
                        </a></li>
                        <li><a class="dropdown-item d-flex align-items-center gap-2" href="#" onclick="exportData('pdf')">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 10V7l-5-5H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h4"/><path d="M14 2v4a2 2 0 0 0 2 2h4"/><path d="M16 14a2 2 0 0 0-2 2"/><path d="M20 14a2 2 0 0 1 2 2"/><path d="M20 22a2 2 0 0 0 2-2"/><path d="M16 22a2 2 0 0 1-2-2"/>
                            </svg>
                            PDF
                        </a></li>
                    </ul>
                </div>
                <a href="{{ route('rooms.create') }}" class="btn btn-primary d-flex align-items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14"/><path d="M12 5v14"/>
                    </svg>
                    Add Room
                </a>
            </div>
        </div>
    </div>
</div>
        
        <!-- Bulk Actions Bar -->
        <div id="bulkActionsBar" class="card-body border-bottom py-2" style="display: none;">
            <div class="d-flex align-items-center gap-2">
                <span id="selectedCount" class="text-muted">0 selected</span>
                <!-- <button class="btn btn-sm btn-outline-primary" onclick="bulkEdit()">Bulk Edit</button> -->
                <button class="btn btn-sm btn-outline-danger" onclick="confirmBulkDelete()">Bulk Delete</button>
                <button class="btn btn-sm btn-outline-secondary" onclick="clearSelection()">Clear Selection</button>
            </div>
        </div>

        <!-- Bulk Delete Form (hidden by default) -->
        <form id="bulkDeleteForm" action="{{ route('rooms.bulk-delete') }}" method="POST" style="display: none;">
            @csrf
            @method('DELETE')
            <input type="hidden" name="ids" id="bulkDeleteIds">
        </form>

        <div class="card overflow-hidden h-100">
            <div class="table-responsive">
                <table class="table table-sm" id="roomsTable">
                    <thead>
                        <tr>
                            <th class="text-truncate">
                                <input type="checkbox" id="selectAll" class="form-check-input ms-2" aria-label="Select all rows"/>
                            </th>
                            <th class="text-truncate sortable" data-column="name" style="cursor: pointer;">
                                Name 
                                <span class="sort-indicator">
                                    <i class="bi bi-arrow-up-down"></i>
                                </span>
                            </th>
                            <th class="text-truncate sortable" data-column="price" style="cursor: pointer;">
                                Price 
                                <span class="sort-indicator">
                                    <i class="bi bi-arrow-up-down"></i>
                                </span>
                            </th>
                            <th class="text-truncate sortable" data-column="status" style="cursor: pointer;">
                                Status 
                                <span class="sort-indicator">
                                    <i class="bi bi-arrow-up-down"></i>
                                </span>
                            </th>
                            <!-- <th class="text-truncate sortable" data-column="created_at" style="cursor: pointer;">
                                Created At 
                                <span class="sort-indicator">
                                    <i class="bi bi-arrow-up-down"></i>
                                </span>
                            </th> -->
                            <th class="text-truncate">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rooms ?? [
                            (object)['id' => 1, 'name' => 'Room 101', 'price' => 3428, 'status' => 'available', 'created_at' => '2023-10-01'],
                            (object)['id' => 2, 'name' => 'Room 102', 'price' => 2850, 'status' => 'occupied', 'created_at' => '2023-09-15'],
                            (object)['id' => 3, 'name' => 'Room 103', 'price' => 4200, 'status' => 'available', 'created_at' => '2023-11-20'],
                            (object)['id' => 4, 'name' => 'Room 201', 'price' => 3100, 'status' => 'occupied', 'created_at' => '2023-08-10'],
                            (object)['id' => 5, 'name' => 'Suite A', 'price' => 5500, 'status' => 'available', 'created_at' => '2023-12-05']
                        ] as $room)
                        <tr class="table-row" data-id="{{ $room->id }}">
                            <td class="control" tabindex="0">
                                <input type="checkbox" class="form-check-input ms-2 row-checkbox" value="{{ $room->id }}" aria-label="Select row"/>
                            </td>
                            <td class="room-name">{{ $room->name }}</td>
                            <td class="room-price" data-price="{{ $room->price }}">₵{{ number_format($room->price, 2) }}</td>
                            <td class="room-status" data-status="{{ $room->status }}">
                                <span class="badge bg-{{ $room->status === 'available' ? 'success' : 'danger' }}">
                                    {{ ucfirst($room->status) }}
                                </span>
                            </td>
                            {{-- <td class="text-truncate room-date" data-date="{{ $room->created_at }}">
                                <span class="text-nowrap">{{ $room->created_at }}</span>
                            </td> --}}
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <a href="{{ route('rooms.edit', $room->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                    <form action="{{ route('rooms.destroy', $room->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this room?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">No rooms found</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="card-footer  w-100">
                    {{ $rooms->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Include the JavaScript file -->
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
        const tableRows = document.querySelectorAll('#roomsTable tbody tr.table-row');

        searchInput.addEventListener('input', function() {
            const searchTerm = this.value.toLowerCase().trim();
            tableRows.forEach(row => {
                const name = row.querySelector('.room-name').textContent.toLowerCase();
                const price = row.querySelector('.room-price').textContent.toLowerCase();
                const status = row.querySelector('.room-status').textContent.toLowerCase();
                const date = row.querySelector('.room-date').textContent.toLowerCase();
                const matches = name.includes(searchTerm) || price.includes(searchTerm) || status.includes(searchTerm);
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
            return Array.from(document.querySelectorAll('#roomsTable tbody tr.table-row'))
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
            const tbody = document.querySelector('#roomsTable tbody');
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
            if (column === 'name') {
                return row.querySelector('.room-name').textContent.trim().toLowerCase();
            } else if (column === 'price') {
                return parseFloat(row.querySelector('.room-price').dataset.price);
            } else if (column === 'status') {
                return row.querySelector('.room-status').dataset.status;
            } else if (column === 'created_at') {
                return new Date(row.querySelector('.room-date').dataset.date);
            }
            return '';
        }
    }

    // Export functionality
    function initializeExport() {
        // Already handled by onclick attributes
    }

    function exportData(format) {
        const visibleRows = Array.from(document.querySelectorAll('#roomsTable tbody tr.table-row'))
            .filter(row => row.style.display !== 'none');
        const data = visibleRows.map(row => ({
            name: row.querySelector('.room-name').textContent.trim(),
            price: row.querySelector('.room-price').dataset.price,
            status: row.querySelector('.room-status').dataset.status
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
        const headers = ['Name', 'Price', 'Status'];
        const rows = data.map(row => `"${row.name}","${row.price}","${row.status}"`);
        const csv = [headers.join(','), ...rows].join('\n');
        downloadFile(csv, 'rooms.csv', 'text/csv');
    }

    function exportToExcel(data) {
        const headers = ['Name', 'Price', 'Status'];
        const rows = data.map(row => `${row.name}\t${row.price}\t${row.status}`);
        const tsv = [headers.join('\t'), ...rows].join('\n');
        downloadFile(tsv, 'rooms.xlsx', 'application/vnd.ms-excel');
    }

    function exportToPDF(data) {
        const { jsPDF } = window.jspdf;
        const doc = new jsPDF();

        const headers = [['Name', 'Price', 'Status']];
        const rows = data.map(row => [row.name, `₵${Number(row.price).toLocaleString()}`, row.status.charAt(0).toUpperCase() + row.status.slice(1)]);

        doc.text('Room List Export', 14, 15);
        doc.autoTable({
            head: headers,
            body: rows,
            startY: 20,
            theme: 'striped',
            headStyles: { fillColor: [52, 152, 219] }
        });

        doc.save(`rooms_${new Date().toISOString().slice(0,10)}.pdf`);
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

    // Bulk Actions
    function bulkEdit() {
        const selectedIds = getSelectedIds();
        if (selectedIds.length === 0) return alert('Please select rooms to edit.');
        alert(`Bulk editing ${selectedIds.length} rooms.`);
    }

    function confirmBulkDelete() {
        const selectedIds = getSelectedIds();
        if (selectedIds.length === 0) return alert('Please select rooms to delete.');
        
        if (confirm(`Are you sure you want to delete ${selectedIds.length} selected rooms? This action cannot be undone.`)) {
            bulkDelete(selectedIds);
        }
    }

    function bulkDelete(ids) {
        // Set the IDs in the hidden form field
        document.getElementById('bulkDeleteIds').value = JSON.stringify(ids);
        document.getElementById('bulkDeleteIds').value = ids;
        console.log(document.getElementById('bulkDeleteIds').value);
        // return;
        // Submit the form
        document.getElementById('bulkDeleteForm').submit();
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