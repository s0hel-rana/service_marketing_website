@extends('admin.layouts')
@section('content')
<!--start page wrapper -->
<div class="page-wrapper">
    <div class="page-content">
        <div class="row">
            <!--breadcrumb-->
            <div class="mb-3 page-breadcrumb d-none d-sm-flex align-items-center">
                <div class="breadcrumb-title pe-3">Tables</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="p-0 mb-0 breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">Data Table</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->
            <hr/>
            <form action="{{ route('users.update', $user->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="p-4 border rounded border-3">
                    <div class="mb-3">
                        <label for="inputuser" class="form-label">Name</label>
                        <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" class="form-control" id="inputuser" placeholder="Enter User Name">
                    </div>
                    <div class="mb-3">
                        <label for="inputemail" class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" class="form-control" id="inputemail" placeholder="Enter Email">
                    </div>
                    <div class="mb-3">
                        <label for="inputpassword" class="form-label">Password</label>
                        <input type="password" name="password" value="{{ old('password', $user->password ?? '') }}" class="form-control" id="inputpassword" placeholder="Enter Password">
                    </div>
                    <div class="mb-3">
                    <label class="form-label">Roles</label>

                    @foreach ($roles as $role)
                        <div class="form-check">
                            <input
                                class="form-check-input"
                                type="checkbox"
                                name="roles[]"
                                value="{{ $role }}"
                                id="role_{{ $role }}"
                                {{ in_array($role, $userRoles) ? 'checked' : '' }}
                            >

                            <label class="form-check-label" for="role_{{ $role }}">
                                {{ ucfirst($role) }}
                            </label>
                        </div>
                    @endforeach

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
@endpush
