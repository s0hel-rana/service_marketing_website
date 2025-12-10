<div class="gap-2 d-flex">
    <!-- Edit Button -->
    <a href="{{ route('customer-services-type.edit', encrypt($row->id)) }}"
       class="btn btn-sm btn-primary"
       title="Edit">
        <i class="fadeIn animated bx bx-edit"></i>
    </a>

    <!-- Delete Button -->
    <form action="{{ route('customer-services-type.destroy', encrypt($row->id)) }}"
          method="POST"
          class="d-inline delete-form">
        @csrf
        @method('DELETE')
        <button type="submit"
                class="btn btn-danger btn-sm btnDelete bg-danger"
                title="Delete">
            <i class="fadeIn animated bx bx-trash"></i>
        </button>
    </form>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        // Delete confirmation
        $('.delete-btn').on('click', function(e) {
            e.preventDefault();
            var form = $(this).closest('form');

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endpush
