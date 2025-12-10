<div class="gap-1 btn-group btn-group-sm" role="group">
    {{-- View Button --}}
    <a href="{{ route('customer-services.show', encrypt($row->id)) }}"
       class="btn btn-info"
       title="View Details"
       data-bs-toggle="tooltip">
        <i class="bx bx-show"></i>
    </a>

    {{-- Edit Button --}}
    <a href="{{ route('customer-services.edit', encrypt($row->id)) }}"
       class="btn btn-primary"
       title="Edit"
       data-bs-toggle="tooltip">
        <i class="bx bx-edit"></i>
    </a>

    {{-- Delete Button --}}
    <form action="{{ route('customer-services.destroy', encrypt($row->id)) }}"
          method="POST"
          class="d-inline"
          onsubmit="return confirm('Are you sure you want to delete this service?');">
        @csrf
        @method('DELETE')
        <button type="submit"
                class="btn btn-danger bg-danger"
                title="Delete"
                data-bs-toggle="tooltip">
                <i class="bx bx-trash"></i>
        </button>
    </form>
</div>
