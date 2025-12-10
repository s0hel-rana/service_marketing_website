@extends('admin.layouts')
@section('content')
    <style>
        .field-icon {
            float: right;
            padding-right: 20px;
            margin-left: -25px;
            margin-top: -25px;
            position: relative;
            z-index: 2;
        }
    </style>
    <div class="page-wrapper">
        <div class="page-content">
            <!--breadcrumb-->
            <div class="mb-3 page-breadcrumb d-none d-sm-flex align-items-center">
                <div class="breadcrumb-title pe-3">User Profile</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="p-0 mb-0 breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">User Profilep</li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->
            <div class="container">
                <div class="main-body">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="card">
                                <div class="card-body">
                                    <div class="text-center d-flex flex-column align-items-center">
                                        @if (isset(Auth::guard('web')->user()->image) && file_exists(public_path('uploads/' . Auth::guard('web')->user()->image)))
                                            <img src="{{ asset('uploads/' . Auth::guard('web')->user()->image) }}" class="p-1 rounded-circle bg-primary" alt="Admin" width="110">
                                        @else
                                            <img src="{{ asset('admin/app-assets/images/avatars/pro.png') }}" class="p-1 rounded-circle bg-primary" alt="Admin" width="110">
                                        @endif
                                        <div class="mt-3">
                                            <h4>{{ $adminProfile->name }}</h4>
                                        </div>
                                    </div>
                                    <hr class="my-4" />
                                    <ul class="list-group list-group-flush">
                                        <li class="flex-wrap list-group-item d-flex justify-content-between align-items-center">
                                            <h6 class="mb-0">ID :</h6>
                                            <span class="text-secondary">#{{ $adminProfile->id }}</span>
                                        </li>
                                        <li class="flex-wrap list-group-item d-flex justify-content-between align-items-center">
                                            <h6 class="mb-0">Name :</h6>
                                            <span class="text-secondary">{{ $adminProfile->name }}</span>
                                        </li>
                                        <li class="flex-wrap list-group-item d-flex justify-content-between align-items-center">
                                            <h6 class="mb-0">Email :</h6>
                                            <span class="text-secondary">{{ $adminProfile->email }}</span>
                                        </li>
                                        <li class="flex-wrap list-group-item d-flex justify-content-between align-items-center">
                                            <h6 class="mb-0">Mobile :</h6>
                                            <span class="text-secondary">{{ $adminProfile->mobile }}</span>
                                        </li>

                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-8">
                            @if(session('success'))
                                <div class="mt-3 alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif
                            <div class="card">
                                <form method="POST" action="{{ route('profile.update-admin') }}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="card-body">
                                        <div class="mb-3 row">
                                            <div class="col-sm-3">
                                                <h6 class="mt-2 mb-0">Full Name</h6>
                                            </div>
                                            <div class="col-sm-9 text-secondary">
                                                <input type="text" class="form-control" name="name" value="{{ $adminProfile->name ?? '' }}" />
                                            </div>
                                        </div>
                                        <div class="mb-3 row">
                                            <div class="col-sm-3">
                                                <h6 class="mt-2 mb-0">Email</h6>
                                            </div>
                                            <div class="col-sm-9 text-secondary">
                                                <input type="text" class="form-control" name="email" value="{{ $adminProfile->email ?? '' }}" />
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <div class="col-sm-3">
                                                <h6 class="mt-2 mb-0">Mobile</h6>
                                            </div>
                                            <div class="col-sm-9 text-secondary">
                                                <input type="text" class="form-control" name="mobile" value="{{ $adminProfile->mobile ?? '' }}" />
                                            </div>
                                        </div>
                                        <div class="mb-3 row">
                                            <div class="col-sm-3">
                                                <h6 class="mt-2 mb-0">Password</h6>
                                            </div>
                                            <div class="col-sm-9 text-secondary">
                                                <input type="password" class="form-control" name="password" id="password-field" />
                                                <!-- Show/Hide password icon -->
                                                <span toggle="#password-field" class="bx bx-hide field-icon toggle-password"></span>
                                            </div>
                                        </div>

                                        <div class="mb-3 row">
                                            <div class="col-sm-3">
                                                <h6 class="mt-2 mb-0">Image</h6>
                                            </div>
                                            <div class="col-sm-9 text-secondary">
                                                @if(isset($adminProfile->image))
                                                    <input type="hidden" name="existing_image" value="{{ $adminProfile->image }}">
                                                @endif

                                                <!-- Image preview container -->
                                                <div class="mb-2">
                                                    @if(isset($adminProfile->image) && $adminProfile->image)
                                                        <img id="imagePreview" src="{{ asset('uploads/'.$adminProfile->image) }}"
                                                            alt="Current Profile Image"
                                                            class="border rounded-circle"
                                                            style="width: 100px; height: 100px; object-fit: cover;">
                                                    @else
                                                        <img id="imagePreview" src="{{ asset('assets/images/default-profile.png') }}"
                                                            alt="Default Profile Image"
                                                            class="border rounded-circle"
                                                            style="width: 100px; height: 100px; object-fit: cover;">
                                                    @endif
                                                </div>
                                                <input type="file" class="form-control" name="image" id="imageInput" accept="image/*">
                                                <small class="text-danger">Recommended size: 100x100 pixels</small>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-3"></div>
                                            <div class="col-sm-9 text-secondary">
                                                <input type="submit" class="px-4 btn btn-info" value="Save Changes" />
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
    <script>
        document.getElementById('imageInput').addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('imagePreview').src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
    <script>
       $(".toggle-password").click(function() {
            $(this).toggleClass("bx bx-hide bx bx-show");
            var input = $($(this).attr("toggle"));
            if (input.attr("type") == "password") {
                input.attr("type", "text");  // Show password
            } else {
                input.attr("type", "password");  // Hide password
            }
        });
    </script>
    @endpush
@endsection
