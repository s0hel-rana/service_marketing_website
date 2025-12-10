@extends('admin.layouts')
@section('content')
<!--start page wrapper -->
<div class="page-wrapper">
    <div class="page-content">
        <!--breadcrumb-->
        <div class="mb-3 page-breadcrumb d-none d-sm-flex align-items-center">
            <div class="breadcrumb-title pe-3">eCommerce</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="p-0 mb-0 breadcrumb">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Orders</li>
                    </ol>
                </nav>
            </div>
            <div class="ms-auto">
                <div class="btn-group">
                    <a href="{{route('users.index')}}" class="btn btn-outline-primary">List</a>
                </div>
            </div>
        </div>
        <!--end breadcrumb-->

        <div class="card">
            <div class="p-4 card-body">
                <h5 class="card-title">Add New User</h5>
                <hr />
                <div class="mt-4 form-body">
                    <div class="row">
                        <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="col-lg-8">
                                <div class="p-4 border rounded border-3">
                                    <div class="mb-3">
                                        <label for="inputCategoryName" class="form-label">Name</label>
                                        <input type="text" name="name" class="form-control" id="inputCategoryName"
                                            placeholder="Enter Name">
                                    </div>
                                    <div class="mb-3">
                                        <label for="inputCategoryEmail" class="form-label">Email</label>
                                        <input type="email" name="email" class="form-control" id="inputCategoryEmail"
                                            placeholder="Enter Email">
                                    </div>
                                    <div class="mb-3">
                                        <label for="inputCategoryPassword" class="form-label">Password</label>
                                        <input type="password" name="password" class="form-control" id="inputCategoryPassword"
                                            placeholder="Enter Password">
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
                                                >

                                                <label class="form-check-label" for="role_{{ $role }}">
                                                    {{ $role }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="mb-3">
                                        <button type="submit" class="btn btn-outline-primary btn-sm">Create</button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div><!--end row-->
                </div>
            </div>
        </div>
    </div>
</div>
<!--end page wrapper -->
@endsection
@push('style')
@endpush
@push('scripts')

@endpush
