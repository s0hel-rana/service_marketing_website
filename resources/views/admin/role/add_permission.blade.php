@extends('admin.layouts')
@section('content')
<!--start page wrapper -->
<div class="page-wrapper">
    <div class="page-content">
        <div class="row">
            <!--breadcrumb-->
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">Tables</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Data Table</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->
            <hr/>
            <form action="{{ route('roles.addPermissionRole', $role->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-header">
                    <h4 class="card-title">Role : {{ $role->name }}</h4>
                </div>
                <div class="border border-3 p-4 rounded">
                    <div class="mb-3">
                        <input type="checkbox" id="all_permission">
                        <label for="inputPermission" class="form-label">All Permission</label>
                        <div class="col-md-3">
                            @foreach ($permissions as $item)
                            <label>
                                <input type="checkbox" name="permission[]" value="{{ $item->name }}" {{ in_array($item->id, $rolePermissions) ? 'checked' : '' }}>
                                {{ $item->name }}
                            </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="mb-3">
                        <button type="submit" class="btn btn-outline-primary btn-sm">Update</button>
                    </div>
                </div>
            </form>
        </div>
        
    </div>
</div>
<!--end page wrapper -->
@endsection
@push('style')
@endpush

@push('scripts')
<script>
    $('#all_permission').on('click', function () {
        if(this.checked == true) {
            $(':checkbox').each(function() {
                this.checked = true;
            });
        }else {
            $(':checkbox').each(function() {
                this.checked = false;
            });
        }
});
</script>
@endpush
