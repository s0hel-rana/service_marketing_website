{{-- resources/views/admin/customer-service/index.blade.php --}}

@extends('admin.layouts')

@section('content')
    <div class="page-wrapper">
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h4 class="mb-0 card-title">Customer Services Management</h4>
                                <div>
                                    <button type="button" class="btn btn-sm btn-danger bg-danger me-2" id="bulk-delete-btn" style="display: none;">
                                        <i class="bi bi-trash"></i> Delete Selected
                                    </button>
                                    <a href="{{ route('customer-services.create') }}" class="btn btn-sm btn-primary">
                                        <i class="bi bi-plus-circle"></i> Add New Service
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                {{-- Filter Section --}}
                                <div class="mb-3 row">
                                    <div class="col-md-3">
                                        <select class="form-select form-select-sm" id="status-filter">
                                            <option value="">All Status</option>
                                            <option value="active">Active</option>
                                            <option value="inactive">Inactive</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <select class="form-select form-select-sm" id="type-filter">
                                            <option value="">All Service Types</option>
                                            @foreach($serviceTypes ?? [] as $type)
                                                <option value="{{ $type->id }}">{{ $type->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6 text-end">
                                        <button type="button" class="btn btn-sm btn-secondary bg-success" id="reset-filters">
                                            <i class="bi bi-arrow-counterclockwise"></i> Reset Filters
                                        </button>
                                    </div>
                                </div>

                                {{-- DataTable --}}
                                <div class="table-responsive">
                                    <table class="table table-bordered table-hover table-striped" id="customer-service-table">
                                        <thead class="table-light">
                                            <tr>
                                                <th width="3%">
                                                    <input type="checkbox" id="select-all" class="form-check-input">
                                                </th>
                                                <th width="5%">SL</th>
                                                <th width="8%">Image</th>
                                                <th width="12%">Service Type</th>
                                                <th>Title</th>
                                                <th width="15%">Short Title</th>
                                                <th width="8%">Views</th>
                                                <th width="8%">Status</th>
                                                <th width="12%">Created At</th>
                                                <th width="10%">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>


                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Bulk Delete Confirmation Modal --}}
    <div class="modal fade" id="bulkDeleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Confirm Bulk Delete</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete <strong id="selected-count">0</strong> selected item(s)?</p>
                    <p class="text-danger"><i class="bi bi-exclamation-triangle"></i> This action cannot be undone!</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-danger" id="confirm-bulk-delete">
                        <i class="bi bi-trash"></i> Delete
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')
    <style>
        #customer-service-table img {
            object-fit: cover;
            border-radius: 5px;
        }

        .table-hover tbody tr:hover {
            background-color: #f8f9fa;
        }

        .dataTables_wrapper .dataTables_filter input {
            border-radius: 5px;
        }

        .badge {
            font-size: 12px;
            padding: 5px 10px;
        }

        .btn-group-sm > .btn, .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }
    </style>
    <link rel="stylesheet" href="https://cdn.datatables.net/2.1.3/css/dataTables.bootstrap5.css">
@endpush

@push('scripts')
<script src="https://cdn.datatables.net/2.1.3/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.1.3/js/dataTables.bootstrap5.js"></script>
    <script>
        $(document).ready(function() {
            let selectedIds = [];

            // Initialize DataTable
            let table = $('#customer-service-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('customer-services.index') }}",
                    data: function(d) {
                        d.status = $('#status-filter').val();
                        d.type = $('#type-filter').val();
                    }
                },
                columns: [
                    {
                        data: 'id',
                        name: 'id',
                        orderable: false,
                        searchable: false,
                        render: function(data) {
                            return `<input type="checkbox" class="form-check-input row-checkbox" value="${data}">`;
                        }
                    },
                    {
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'featured_image',
                        name: 'featured_image',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'service_type',
                        name: 'customerServiceType.name',
                        searchable: true
                    },
                    {
                        data: 'title',
                        name: 'title',
                        render: function(data, type, row) {
                            return `<div class="text-truncate" style="max-width: 250px;" title="${data}">${data}</div>`;
                        }
                    },
                    {
                        data: 'short_title',
                        name: 'short_title',
                        render: function(data) {
                            return data ? `<span class="text-muted">${data}</span>` : '<span class="badge bg-secondary">N/A</span>';
                        }
                    },
                    {
                        data: 'views',
                        name: 'views',
                        render: function(data) {
                            return `<span class="badge bg-info">${data || 0}</span>`;
                        }
                    },
                    {
                        data: 'status',
                        name: 'status',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ],
                order: [
                    [8, 'desc']
                ],
                pageLength: 25,
                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rt<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search services...",
                    lengthMenu: "Show _MENU_ entries",
                    info: "Showing _START_ to _END_ of _TOTAL_ entries",
                    infoEmpty: "Showing 0 to 0 of 0 entries",
                    emptyTable: "No customer services available",
                    zeroRecords: "No matching records found"
                }
            });

            // Filter functionality
            $('#status-filter, #type-filter').on('change', function() {
                table.ajax.reload();
            });

            // Reset filters
            $('#reset-filters').on('click', function() {
                $('#status-filter, #type-filter').val('');
                table.ajax.reload();
            });

            // Select all checkbox
            $('#select-all').on('change', function() {
                $('.row-checkbox').prop('checked', this.checked);
                updateSelectedIds();
            });

            // Individual checkbox
            $(document).on('change', '.row-checkbox', function() {
                updateSelectedIds();

                // Update select all checkbox state
                let totalCheckboxes = $('.row-checkbox').length;
                let checkedCheckboxes = $('.row-checkbox:checked').length;
                $('#select-all').prop('checked', totalCheckboxes === checkedCheckboxes);
            });

            // Update selected IDs array
            function updateSelectedIds() {
                selectedIds = [];
                $('.row-checkbox:checked').each(function() {
                    selectedIds.push($(this).val());
                });

                if (selectedIds.length > 0) {
                    $('#bulk-delete-btn').show();
                    $('#selected-count').text(selectedIds.length);
                } else {
                    $('#bulk-delete-btn').hide();
                }
            }

            // Show bulk delete modal
            $('#bulk-delete-btn').on('click', function() {
                $('#bulkDeleteModal').modal('show');
            });

            // Confirm bulk delete
            $('#confirm-bulk-delete').on('click', function() {
                let button = $(this);
                button.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Deleting...');

                $.ajax({
                    url: "{{ route('customer-services.bulk-delete') }}",
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        ids: selectedIds
                    },
                    success: function(response) {
                        if (response.success) {
                            $('#bulkDeleteModal').modal('hide');
                            toastr.success(response.message);
                            table.ajax.reload();
                            selectedIds = [];
                            $('#bulk-delete-btn').hide();
                            $('#select-all').prop('checked', false);
                        } else {
                            toastr.error(response.message);
                        }
                    },
                    error: function(xhr) {
                        toastr.error('Something went wrong!');
                    },
                    complete: function() {
                        button.prop('disabled', false).html('<i class="bi bi-trash"></i> Delete');
                    }
                });
            });

            // Status toggle
            $(document).on('change', '.status-toggle', function() {
                let id = $(this).data('id');
                let checkbox = $(this);
                let originalState = checkbox.prop('checked');

                $.ajax({
                    url: "{{ route('customer-services.toggle-status') }}",
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: id
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                        } else {
                            checkbox.prop('checked', !originalState);
                            toastr.error(response.message);
                        }
                    },
                    error: function(xhr) {
                        checkbox.prop('checked', !originalState);
                        toastr.error('Something went wrong!');
                    }
                });
            });

            // Delete confirmation
            $(document).on('click', '.delete-btn', function(e) {
                e.preventDefault();
                let form = $(this).closest('form');

                Swal.fire({
                    title: 'Are you sure?',
                    text: "You won't be able to revert this!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });

            // Refresh table on modal close
            $('#bulkDeleteModal').on('hidden.bs.modal', function() {
                $('#confirm-bulk-delete').prop('disabled', false).html('<i class="bi bi-trash"></i> Delete');
            });
        });
    </script>
@endpush
