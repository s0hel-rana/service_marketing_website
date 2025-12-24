@extends('admin.layouts')

@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <!--breadcrumb-->
        <div class="mb-3 page-breadcrumb d-none d-sm-flex align-items-center">
            <div class="breadcrumb-title pe-3">Customer Service Packages</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="p-0 mb-0 breadcrumb">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item active" aria-current="page">Packages</li>
                    </ol>
                </nav>
            </div>
            <div class="ms-auto">
                <a href="{{ route('customer-service-packages.create') }}" class="btn btn-primary">
                    <i class="bx bx-plus me-1"></i>Create Package
                </a>
            </div>
        </div>
        <!--end breadcrumb-->

        <div class="card">
            <div class="card-body">
                <!-- Filters -->
                <div class="mb-3 row">
                    <div class="col-md-3">
                        <label class="form-label">Filter by Status</label>
                        <select id="filter-status" class="form-select">
                            <option value="">All Status</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Filter by Tier</label>
                        <select id="filter-tier" class="form-select">
                            <option value="">All Tiers</option>
                            <option value="seed">Seed</option>
                            <option value="growth">Growth</option>
                            <option value="premium">Premium</option>
                        </select>
                    </div>
                    <div class="col-md-6 text-end">
                        <label class="form-label d-block">&nbsp;</label>
                        <button type="button" class="btn btn-danger bg-danger" id="bulk-delete-btn" style="display:none;">
                            <i class="bx bx-trash me-1"></i>Delete Selected
                        </button>
                    </div>
                </div>

                <!-- DataTable -->
                <div class="table-responsive">
                    <table id="packages-table" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th width="5%">
                                    <input type="checkbox" id="select-all" class="form-check-input">
                                </th>
                                <th>Service Type</th>
                                <th>Tier</th>
                                <th>Badges</th>
                                <th width="10%">Status</th>
                                <th>Created</th>
                                <th width="15%">Actions</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('style')
<link rel="stylesheet" href="https://cdn.datatables.net/2.1.3/css/dataTables.bootstrap5.css">
@endpush

@push('scripts')
    <script src="https://cdn.datatables.net/2.1.3/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.1.3/js/dataTables.bootstrap5.js"></script>
<script>

$(document).ready(function() {
    // Initialize DataTable
    var table = $('#packages-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('customer-service-packages.index') }}",
            data: function(d) {
                d.status = $('#filter-status').val();
                d.package_tier = $('#filter-tier').val();
            }
        },
        columns: [
            {
                data: 'id',
                orderable: false,
                searchable: false,
                render: function(data) {
                    return '<input type="checkbox" class="form-check-input select-item" value="' + data + '">';
                }
            },
            {data: 'service_type', name: 'service_type'},
            {data: 'tier', name: 'package_tier'},
            {data: 'badges', name: 'badges', orderable: false, searchable: false},
            {data: 'status', name: 'status', orderable: false, searchable: false},
            {data: 'created_at', name: 'created_at'},
            {data: 'action', name: 'action', orderable: false, searchable: false}
        ],
        order: [[5, 'desc']],
        pageLength: 25,
        responsive: true
    });

    // Filter handlers
    $('#filter-status, #filter-tier').on('change', function() {
        table.ajax.reload();
    });

    // Select all checkbox
    $('#select-all').on('change', function() {
        $('.select-item').prop('checked', this.checked);
        toggleBulkDelete();
    });

    // Individual checkbox
    $(document).on('change', '.select-item', function() {
        var allChecked = $('.select-item:checked').length === $('.select-item').length;
        $('#select-all').prop('checked', allChecked);
        toggleBulkDelete();
    });

    // Toggle bulk delete button
    function toggleBulkDelete() {
        var checkedCount = $('.select-item:checked').length;
        if(checkedCount > 0) {
            $('#bulk-delete-btn').show();
        } else {
            $('#bulk-delete-btn').hide();
        }
    }

    // Bulk delete
    $('#bulk-delete-btn').on('click', function() {
        var selectedIds = $('.select-item:checked').map(function() {
            return $(this).val();
        }).get();

        Swal.fire({
            title: 'Are you sure?',
            text: `You are about to delete ${selectedIds.length} package(s)`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete them!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ route('customer-service-packages.bulk-delete') }}",
                    method: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        ids: selectedIds
                    },
                    success: function(response) {
                        if(response.success) {
                            Swal.fire('Deleted!', response.message, 'success');
                            table.ajax.reload();
                            $('#select-all').prop('checked', false);
                            $('#bulk-delete-btn').hide();
                        }
                    },
                    error: function(xhr) {
                        Swal.fire('Error!', xhr.responseJSON?.message || 'Failed to delete packages', 'error');
                    }
                });
            }
        });
    });

    // Status toggle
    $(document).on('change', '.status-toggle', function() {
        var packageId = $(this).data('id');
        var toggle = $(this);

        $.ajax({
            url: "{{ route('customer-service-packages.toggle-status') }}",
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                id: packageId
            },
            success: function(response) {
                if(response.success) {
                    toastr.success(response.message);
                }
            },
            error: function(xhr) {
                toggle.prop('checked', !toggle.is(':checked'));
                toastr.error(xhr.responseJSON?.message || 'Failed to update status');
            }
        });
    });
});
</script>
@endpush
