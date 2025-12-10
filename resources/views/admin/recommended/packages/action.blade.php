<div class="gap-2 d-flex">
    <button type="button"
            class="btn btn-sm btn-success select-package-btn bg-success"
            data-id="{{ $row->id }}"
            data-name="{{ $row->name }}"
            data-tier="{{ $row->package_tier }}"
            title="Select Package">
        <i class="bx bx-check-circle"></i>
    </button>

    <a href="{{ route('customer-service-packages.show', $row->id) }}"
       class="btn btn-sm btn-info"
       title="View Details">
        <i class="bx bx-show"></i>
    </a>

    <a href="{{ route('customer-service-packages.edit', $row->id) }}"
       class="btn btn-sm btn-primary"
       title="Edit">
        <i class="bx bx-edit"></i>
    </a>

    <form action="{{ route('customer-service-packages.destroy', $row->id) }}"
          method="POST"
          class="d-inline delete-form">
        @csrf
        @method('DELETE')
        <button type="submit"
                class="btn btn-sm btn-danger delete-btn bg-danger"
                title="Delete">
            <i class="bx bx-trash"></i>
        </button>
    </form>
</div>

<script>
$(document).ready(function() {
    // Quick Select Package
    $(document).on('click', '.select-package-btn', function(e) {
        e.preventDefault();
        var button = $(this);
        var packageId = button.data('id');
        var packageName = button.data('name');
        var packageTier = button.data('tier');

        Swal.fire({
            title: 'Select Package?',
            html: `
                <div class="text-start">
                    <p><strong>Package:</strong> ${packageName}</p>
                    <p><strong>Tier:</strong> ${packageTier.toUpperCase()}</p>
                </div>
            `,
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#28a745',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Yes, Select it!'
        }).then((result) => {
            if (result.isConfirmed) {
                // Store in sessionStorage
                sessionStorage.setItem('selected_package_id', packageId);
                sessionStorage.setItem('selected_package_name', packageName);
                sessionStorage.setItem('selected_package_tier', packageTier);

                Swal.fire({
                    icon: 'success',
                    title: 'Package Selected!',
                    text: `"${packageName}" has been selected`,
                    timer: 2000,
                    showConfirmButton: false
                });

                // Optional: Redirect to customer form or next step
                // window.location.href = '/admin/customer-services/create?package_id=' + packageId;
            }
        });
    });

    // Delete confirmation
    $(document).on('click', '.delete-btn', function(e) {
        e.preventDefault();
        var form = $(this).closest('form');

        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Yes, delete it!',
            cancelButtonText: 'Cancel',
            customClass: {
                confirmButton: 'btn btn-danger',
                cancelButton: 'btn btn-secondary bg-secondary'
            },
            buttonsStyling: false // ✅ disable default SweetAlert2 styling
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
</script>
