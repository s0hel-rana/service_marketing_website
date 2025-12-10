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
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">User Profile</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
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
                                    <div class="d-flex flex-column align-items-center text-center">
                                        @if (isset(Auth::guard('web')->user()->image) && file_exists(public_path('uploads/' . Auth::guard('web')->user()->image)))
                                            <img src="{{ asset('uploads/' . Auth::guard('web')->user()->image) }}" class="rounded-circle p-1 bg-primary" alt="Admin" width="110">
                                        @else
                                            <img src="{{ asset('admin/app-assets/images/avatars/pro.png') }}" class="rounded-circle p-1 bg-primary" alt="Admin" width="110">
                                        @endif
                                        <div class="mt-3">
                                            <h4>{{ $adminProfile->name }}</h4>
                                        </div>
                                    </div>
                                    <hr class="my-4" />
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                            <h6 class="mb-0">ID :</h6>
                                            <span class="text-secondary">#{{ $adminProfile->id }}</span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                            <h6 class="mb-0">Name :</h6>
                                            <span class="text-secondary">{{ $adminProfile->name }}</span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                            <h6 class="mb-0">Email :</h6>
                                            <span class="text-secondary">{{ $adminProfile->email }}</span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between align-items-center flex-wrap">
                                            <h6 class="mb-0">Mobile :</h6>
                                            <span class="text-secondary">{{ $adminProfile->mobile }}</span>
                                        </li>

                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-8">
                            <div class="card">
                                <form method="POST" action="{{ route('profile.update-admin') }}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="card-body">
                                        <div class="row mb-3">
                                            <div class="col-sm-3">
                                                <h6 class="mb-0 mt-2">Full Name</h6>
                                            </div>
                                            <div class="col-sm-9 text-secondary">
                                                <input type="text" class="form-control" name="name" value="{{ $adminProfile->name ?? '' }}" />
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-sm-3">
                                                <h6 class="mb-0 mt-2">Email</h6>
                                            </div>
                                            <div class="col-sm-9 text-secondary">
                                                <input type="text" class="form-control" name="email" value="{{ $adminProfile->email ?? '' }}" />
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-sm-3">
                                                <h6 class="mb-0 mt-2">Mobile</h6>
                                            </div>
                                            <div class="col-sm-9 text-secondary">
                                                <input type="text" class="form-control" name="mobile" value="{{ $adminProfile->mobile ?? '' }}" />
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-sm-3">
                                                <h6 class="mb-0 mt-2">Password</h6>
                                            </div>
                                            <div class="col-sm-9 text-secondary">
                                                <input type="password" class="form-control" name="password" id="password-field" />
                                                <!-- Show/Hide password icon -->
                                                <span toggle="#password-field" class="bx bx-hide field-icon toggle-password"></span>
                                            </div>
                                        </div>

                                        <div class="row mb-3">
                                            <div class="col-sm-3">
                                                <h6 class="mb-0 mt-2">Image</h6>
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
                                                            class="rounded-circle border" 
                                                            style="width: 100px; height: 100px; object-fit: cover;">
                                                    @else
                                                        <img id="imagePreview" src="{{ asset('assets/images/default-profile.png') }}" 
                                                            alt="Default Profile Image" 
                                                            class="rounded-circle border" 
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
                                                <input type="submit" class="btn btn-info px-4" value="Save Changes" />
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