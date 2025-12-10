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
                        <li class="breadcrumb-item"><a href="javascript::void(0);"><i class="bx bx-home-alt"></i></a>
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
                        <h5 class="card-title">Update About Us</h5>
                        <form  action="{{ route('about_setting.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="p-4 border rounded border-3">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="about_banner" class="form-label">About Us Banner</label>
                                             <input type="file" id="about_banner_baseImage" onchange="fileImageCrop(this)" class="form-control" name="settings[about_banner]"
                                               data-size="1600x914" data-ratio="16.00/9.14" accept="image/*">
                                        <img id="preview_about_banner" src="{{ getSettingValue('about_banner') ? asset('uploads').'/'.getSettingValue('about_banner') : 'https://via.placeholder.com/150x65' }}"
                                             class="mt-2 img-thumbnail" style="max-width: 150px; display: block;">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="about_us_banner_content">About Us Banner Content</label>
                                            <textarea name="settings[about_us_banner_content]" class="form-control" id="" cols="5" rows="2">{{ getSettingValue('about_us_banner_content') }}</textarea>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="about_team_title">Team Title</label>
                                            <input type="text" id="about_team_title" class="form-control" name="settings[about_team_title]" value="{{ getSettingValue('about_team_title') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="aboutTeam_image" class="form-label">Team Image</label>
                                             <input type="file" id="aboutTeam_image_baseImage" onchange="fileImageCrop(this)" class="form-control" name="settings[aboutTeam_image]"
                                               data-size="529x414" data-ratio="5.29/4.14" accept="image/*">
                                        <img id="preview_aboutTeam_image" src="{{ getSettingValue('aboutTeam_image') ? asset('uploads').'/'.getSettingValue('aboutTeam_image') : 'https://via.placeholder.com/150x65' }}"
                                             class="mt-2 img-thumbnail" style="max-width: 150px; display: block;">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label class="form-label" for="about_team_content">Team Content <span class="text-danger">(use # for new line)</span></label>
                                            <textarea name="settings[about_team_content]" class="form-control" id="" cols="3" rows="3">{{ getSettingValue('about_team_content') }}</textarea>
                                        </div>
                                    </div>


                                    <div class="p-3 bg-light">
                                        <h5 class="text-center">Customers Say Section</h5>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="customer_say_title">Customers Say Title</label>
                                            <input type="text" id="customer_say_title" class="form-control" name="settings[customer_say_title]" value="{{ getSettingValue('customer_say_title') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="customer_say_content">Customers Say Content</label>
                                            <textarea name="settings[customer_say_content]" class="form-control" id="" cols="3" rows="3">{{ getSettingValue('customer_say_content') }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="customer_image" class="form-label">Image</label>
                                            <input type="file" id="customer_image_baseImage" onchange="fileImageCrop(this)" class="form-control" name="settings[customer_image]"
                                               data-size="74x74" data-ratio="7.4/7.4" accept="image/*">
                                        <img id="preview_customer_image" src="{{ getSettingValue('customer_image') ? asset('uploads').'/'.getSettingValue('customer_image') : 'https://via.placeholder.com/150x65' }}"
                                             class="mt-2 img-thumbnail" style="max-width: 150px; display: block;">

                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="customer_name">Name</label>
                                            <input type="text" id="customer_name" class="form-control" name="settings[customer_name]" value="{{ getSettingValue('customer_name') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="customer_designation">Designation</label>
                                            <input type="text" id="customer_designation" class="form-control" name="settings[customer_designation]" value="{{ getSettingValue('customer_designation') }}">
                                        </div>
                                    </div>
                                    <div class="p-3 bg-light">
                                        <h5 class="text-center">Story Section</h5>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="story_title">Story Title</label>
                                            <input type="text" id="story_title" class="form-control" name="settings[story_title]" value="{{ getSettingValue('story_title') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="story_image" class="form-label">Image</label>
                                            <input type="file" id="story_image_baseImage" onchange="fileImageCrop(this)" class="form-control" name="settings[story_image]"
                                               data-size="514x476" data-ratio="5.14/4.76" accept="image/*">
                                        <img id="preview_story_image" src="{{ getSettingValue('story_image') ? asset('uploads').'/'.getSettingValue('story_image') : 'https://via.placeholder.com/150x65' }}"
                                             class="mt-2 img-thumbnail" style="max-width: 150px; display: block;">

                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label class="form-label" for="Story_content">Story Content</label>
                                            <textarea name="settings[Story_content]" class="form-control" id="editor1" cols="3" rows="3">{{ getSettingValue('Story_content') }}</textarea>
                                        </div>
                                    </div>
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

<!-- Image Crop Modal -->
    @include('value_update.crop_model')
<!--end page wrapper -->
@endsection
@push('style')
@endpush
@push('scripts')
@include('value_update.croper_js')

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
<script>
    ClassicEditor
        .create(document.querySelector('#editor1'))
        .then(editor => {
            console.log(editor);
        })
        .catch(error => {
            console.error(error);
        });
</script>

@endpush
