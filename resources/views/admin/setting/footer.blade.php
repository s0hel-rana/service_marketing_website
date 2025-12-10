@extends('admin.layouts')
@section('content')
<!--start page wrapper -->
<div class="page-wrapper">
    <div class="page-content">
        <!--breadcrumb-->
        <div class="mb-3 page-breadcrumb d-none d-sm-flex align-items-center">
            <div class="breadcrumb-title pe-3">Tables</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="p-0 mb-0 breadcrumb">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">DataTable</li>
                    </ol>
                </nav>
            </div>
        </div>
        <!--end breadcrumb-->
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Update Footer</h5>
                        <form  action="{{ route('footer_setting.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="p-4 border rounded border-3">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="phone" class="form-label">Phone</label>
                                            <input type="text" name="settings[phone]" value="{{ getSettingValue('phone') }}" class="form-control" id="title"
                                                placeholder="Enter Phone">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="email" class="form-label">email</label>
                                            <input type="text" name="settings[email]" value="{{ getSettingValue('email') }}" class="form-control" id="title"
                                                placeholder="Enter email">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="address" class="form-label">Address</label>
                                            <input type="text" name="settings[address]" value="{{ getSettingValue('address') }}" class="form-control" id="title"
                                                placeholder="Enter address">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="head_address" class="form-label">Head Office Address</label>
                                            <input type="text" name="settings[head_address]" value="{{ getSettingValue('head_address') }}" class="form-control" id="title"
                                                placeholder="Enter Head Office Address">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="sub_address" class="form-label">Sub Office Address</label>
                                            <input type="text" name="settings[sub_address]" value="{{ getSettingValue('sub_address') }}" class="form-control" id="title"
                                                placeholder="Enter Sub Office Address">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="footer_content" class="form-label">content</label>
                                            <input type="text" name="settings[footer_content]" value="{{ getSettingValue('footer_content') }}" class="form-control" id="title"
                                                placeholder="Enter content">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="youtube" class="form-label">youtube</label>
                                            <input type="text" name="settings[youtube]" value="{{ getSettingValue('youtube') }}" class="form-control" id="title"
                                                placeholder="Enter youtube">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="facebook" class="form-label">facebook</label>
                                            <input type="text" name="settings[facebook]" value="{{ getSettingValue('facebook') }}" class="form-control" id="title"
                                                placeholder="Enter facebook">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="instagram" class="form-label">instagram</label>
                                            <input type="text" name="settings[instagram]" value="{{ getSettingValue('instagram') }}" class="form-control" id="title"
                                                placeholder="Enter instagram">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="linkedin" class="form-label">linkedin</label>
                                            <input type="text" name="settings[linkedin]" value="{{ getSettingValue('linkedin') }}" class="form-control" id="title"
                                                placeholder="Enter linkedin">
                                        </div>
                                    </div>
                                    {{-- <div class="col-md-6">
                                        <div class="mb-3">
                                            <div class="form-group">
                                                <input type="hidden" id="blog_image_baseImage" name="blog_image_baseImage" value="" />
                                                <input type="file" name="blog_image" onchange="fileDetailsCrop(this)" data-size="460x460" data-ratio="4.6/4.6" id="blog_image-image" class="pt-1 image form-control d-none" accept="image/*">
                                                <label class="m-0 rounded btn btn-sm btn-primary" for="blog_image-image"><i class="pr-2 fas fa-image"></i> Select Image<label>
                                            </div>
                                            <div class="border rounded d-flex justify-content-center align-items-center" id="blog_image_preview" style="height: 150px; background-color: #ececec;">
                                                <label class="m-0 rounded" id="noimage">No Image</label>
                                            </div>
                                        </div>
                                    </div> --}}
                                <div class="mb-3">
                                    <button type="submit" class="btn btn-outline-primary btn-sm float-end">Update</button>
                                </div>
                            </div>
                        </form>
                    </div>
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
    <script>
        ClassicEditor
            .create(document.querySelector('#editor'))
            .then(editor => {
                console.log(editor);
            })
            .catch(error => {
                console.error(error);
            });
    </script>
@endpush
