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
                        <h5 class="card-title">Update Home</h5>
                        <form  action="{{ route('home_setting.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="p-4 border rounded border-3">
                                <div class="row">
                                    <div class="p-3 bg-info">
                                        <h5 class="text-center">About Section</h5>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="about_image" class="form-label">About Image</label>
                                            <input type="file" id="about_image_baseImage" onchange="fileImageCrop(this)" class="form-control" data-size="1242x704" data-ratio="12.42/7.04" name="settings[about_image]">
                                            <p class="text-danger">Image size should be "1242x704"</p>
                                            <img id="preview_about_image" src="{{ getSettingValue('about_image') ? asset('uploads').'/'.getSettingValue('about_image') : '' }}" class="mt-2" style="max-width: 100px;">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="about_title" class="form-label">About Title</label>
                                            <input type="text" name="settings[about_title]" value="{{ getSettingValue('about_title') }}" class="form-control" id="title"
                                                placeholder="Enter About Title">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="content" class="form-label">content</label>
                                            <textarea name="settings[content]" class="form-control" id="editor1" cols="3" rows="2">{{ getSettingValue('content') }}</textarea>
                                        </div>
                                    </div>
                                    <div class="p-3 bg-info">
                                        <h5 class="text-center">Reason Section</h5>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="reason_title" class="form-label">Reason Title</label>
                                            <input type="text" name="settings[reason_title]" value="{{ getSettingValue('reason_title') }}" class="form-control" id="title"
                                                placeholder="Enter Service Title">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="reason_content" class="form-label">Reason Content</label>
                                            <textarea name="settings[reason_content]" class="form-control" id="" cols="3" rows="2">{{ getSettingValue('reason_content') }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="reason_one_title" class="form-label">Reason One Title</label>
                                            <input type="text" name="settings[reason_one_title]" value="{{ getSettingValue('reason_one_title') }}" class="form-control" id="title"
                                                placeholder="Enter Reason One Title">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="reason_one_sub_title" class="form-label">Reason One Sub Title</label>
                                            <input type="text" name="settings[reason_one_sub_title]" value="{{ getSettingValue('reason_one_sub_title') }}" class="form-control" id="title"
                                                placeholder="Enter Reason One Sub Title">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="reason_one_content" class="form-label">Reason One Content</label>
                                            <textarea name="settings[reason_one_content]" class="form-control" id="" cols="3" rows="2">{{ getSettingValue('reason_one_content') }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="one_image" class="form-label">Reason One Image</label>
                                            <input type="file" id="one_image_baseImage" onchange="fileImageCrop(this)" class="form-control" data-size="189x189" data-ratio="1.89/1.89" name="settings[one_image]">
                                            <p class="text-danger">Image size should be "189x189"</p>
                                            <img id="preview_one_image" src="{{ getSettingValue('one_image') ? asset('uploads').'/'.getSettingValue('one_image') : '' }}" class="mt-2" style="max-width: 100px;">
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="reason_two_title" class="form-label">Reason Two Title</label>
                                            <input type="text" name="settings[reason_two_title]" value="{{ getSettingValue('reason_two_title') }}" class="form-control" id="title"
                                                placeholder="Enter Reason Two Title">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="reason_two_sub_title" class="form-label">Reason Two Sub Title</label>
                                            <input type="text" name="settings[reason_two_sub_title]" value="{{ getSettingValue('reason_two_sub_title') }}" class="form-control" id="title"
                                                placeholder="Enter Reason Two Sub Title">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="reason_two_content" class="form-label">Reason Two Content</label>
                                            <textarea name="settings[reason_two_content]" class="form-control" id="" cols="3" rows="2">{{ getSettingValue('reason_two_content') }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="two_image" class="form-label">Reason Two Image</label>
                                            <input type="file" id="two_image_baseImage" onchange="fileImageCrop(this)" class="form-control" data-size="320x287" data-ratio="3.2/2.87" name="settings[two_image]">
                                            <p class="text-danger">Image size should be "320x287"</p>
                                            <img id="preview_two_image" src="{{ getSettingValue('two_image') ? asset('uploads').'/'.getSettingValue('two_image') : '' }}" class="mt-2" style="max-width: 100px;">
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="reason_three_title" class="form-label">Reason Three Title</label>
                                            <input type="text" name="settings[reason_three_title]" value="{{ getSettingValue('reason_three_title') }}" class="form-control" id="title"
                                                placeholder="Enter Reason Three Title">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="reason_three_sub_title" class="form-label">Reason Three Sub Title</label>
                                            <input type="text" name="settings[reason_three_sub_title]" value="{{ getSettingValue('reason_three_sub_title') }}" class="form-control" id="title"
                                                placeholder="Enter Reason Three Sub Title">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="reason_three_content" class="form-label">Reason Three Content</label>
                                            <textarea name="settings[reason_three_content]" class="form-control" id="" cols="3" rows="2">{{ getSettingValue('reason_three_content') }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="three_image" class="form-label">Reason Three Image</label>
                                            <input type="file" id="three_image_baseImage" onchange="fileImageCrop(this)" class="form-control" data-size="150x150" data-ratio="1.5/1.5" name="settings[three_image]">
                                            <p class="text-danger">Image size should be "150x150"</p>
                                            <img id="preview_three_image" src="{{ getSettingValue('three_image') ? asset('uploads').'/'.getSettingValue('three_image') : '' }}" class="mt-2" style="max-width: 100px;">
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="reason_four_title" class="form-label">Reason Four Title</label>
                                            <input type="text" name="settings[reason_four_title]" value="{{ getSettingValue('reason_four_title') }}" class="form-control" id="title"
                                                placeholder="Enter Reason Four Title">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="reason_four_sub_title" class="form-label">Reason Four Sub Title</label>
                                            <input type="text" name="settings[reason_four_sub_title]" value="{{ getSettingValue('reason_four_sub_title') }}" class="form-control" id="title"
                                                placeholder="Enter Reason Four Sub Title">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="reason_four_content" class="form-label">Reason Four Content</label>
                                            <textarea name="settings[reason_four_content]" class="form-control" id="" cols="3" rows="2">{{ getSettingValue('reason_four_content') }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="four_image" class="form-label">Reason four Image</label>
                                            <input type="file" id="four_image_baseImage" onchange="fileImageCrop(this)" class="form-control" data-size="282x287" data-ratio="2.82/2.87" name="settings[four_image]">
                                            <p class="text-danger">Image size should be "282x287"</p>
                                            <img id="preview_four_image" src="{{ getSettingValue('four_image') ? asset('uploads').'/'.getSettingValue('four_image') : '' }}" class="mt-2" style="max-width: 100px;">
                                        </div>
                                    </div>
                                    <hr>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="reason_five_title" class="form-label">Reason Five Title</label>
                                            <input type="text" name="settings[reason_five_title]" value="{{ getSettingValue('reason_five_title') }}" class="form-control" id="title"
                                                placeholder="Enter Reason Five Title">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="reason_five_sub_title" class="form-label">Reason Five Sub Title</label>
                                            <input type="text" name="settings[reason_five_sub_title]" value="{{ getSettingValue('reason_five_sub_title') }}" class="form-control" id="title"
                                                placeholder="Enter Reason Five Sub Title">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="reason_five_content" class="form-label">Reason Five Content</label>
                                            <textarea name="settings[reason_five_content]" class="form-control" id="" cols="3" rows="2">{{ getSettingValue('reason_five_content') }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="five_image" class="form-label">Reason Five Image</label>
                                            <input type="file" id="five_image_baseImage" onchange="fileImageCrop(this)" class="form-control" data-size="320x287" data-ratio="3.2/2.87" name="settings[five_image]">
                                            <p class="text-danger">Image size should be "320x287"</p>
                                            <img id="preview_five_image" src="{{ getSettingValue('five_image') ? asset('uploads').'/'.getSettingValue('five_image') : '' }}" class="mt-2" style="max-width: 100px;">
                                        </div>
                                    </div>
                                    <div class="p-3 bg-info">
                                        <h5 class="text-center">Service Section</h5>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="service_title" class="form-label">Service Title</label>
                                            <input type="text" name="settings[service_title]" value="{{ getSettingValue('service_title') }}" class="form-control" id="title"
                                                placeholder="Enter Service Title">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="service_content" class="form-label">Service Content</label>
                                            <textarea name="settings[service_content]" class="form-control" id="" cols="3" rows="2">{{ getSettingValue('service_content') }}</textarea>
                                        </div>
                                    </div>
                                    <div class="p-3 bg-info">
                                        <h5 class="text-center">Video Section</h5>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="video_thumbnail" class="form-label">Video Thumbnail</label>
                                            <input type="file" id="video_thumbnail_baseImage" onchange="fileImageCrop(this)" class="form-control" data-size="1920x1080" data-ratio="19.2/10.8" name="settings[video_thumbnail]">
                                            <p class="text-danger">Image size should be "320x287"</p>
                                            <img id="preview_video_thumbnail" src="{{ getSettingValue('video_thumbnail') ? asset('uploads').'/'.getSettingValue('video_thumbnail') : '' }}" class="mt-2" style="max-width: 100px;">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="video_url" class="form-label">Video ID</label>
                                            <input type="text" name="settings[video_url]" value="{{ getSettingValue('video_url') }}" class="form-control" id="title"
                                                placeholder="Enter Video Url">
                                        </div>
                                    </div>
                                    <div class="p-3 bg-info">
                                        <h5 class="text-center">Case Study Section</h5>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="case_study_title" class="form-label">Case Study Title</label>
                                            <input type="text" name="settings[case_study_title]" value="{{ getSettingValue('case_study_title') }}" class="form-control" id="title"
                                                placeholder="Enter Case Study Title">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="case_study_content" class="form-label">Case Study Content</label>
                                            <textarea name="settings[case_study_content]" class="form-control" id="" cols="3" rows="2">{{ getSettingValue('case_study_content') }}</textarea>
                                        </div>
                                    </div>
                                    <div class="p-3 bg-info">
                                        <h5 class="text-center">Blog Section</h5>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="blog_title" class="form-label">Blog Title</label>
                                            <input type="text" name="settings[blog_title]" value="{{ getSettingValue('blog_title') }}" class="form-control" id="title"
                                                placeholder="Enter Blog Title">
                                        </div>
                                    </div>
                                    <div class="p-3 bg-info">
                                        <h5 class="text-center">Testimonial Section</h5>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="testimonial_title" class="form-label">Testimonial Title</label>
                                            <input type="text" name="settings[testimonial_title]" value="{{ getSettingValue('testimonial_title') }}" class="form-control" id="title"
                                                placeholder="Enter Testimonial Title">
                                        </div>
                                    </div>

                                    <div class="p-3 bg-info">
                                        <h5 class="text-center">Faq Section</h5>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="faq_title" class="form-label">Faq Title</label>
                                            <input type="text" name="settings[faq_title]" value="{{ getSettingValue('faq_title') }}" class="form-control" id="title"
                                                placeholder="Enter Faq Title">
                                        </div>
                                    </div>

                                    <div class="p-3 bg-info">
                                        <h5 class="text-center">Team Section</h5>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="team_title" class="form-label">Team Title</label>
                                            <input type="text" name="settings[team_title]" value="{{ getSettingValue('team_title') }}" class="form-control" id="title"
                                                placeholder="Enter Team Title">
                                        </div>
                                    </div>
                                    <div class="p-3 bg-info">
                                        <h5 class="text-center">AI Section</h5>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="ai_image" class="form-label">AI Image</label>
                                            <input type="file" accept=".jpg,.jpeg,.png,.webp,.avif" id="ai_image_baseImage" onchange="fileImageCrop(this)" class="form-control" data-size="265x247" data-ratio="2.65/2.47" name="settings[ai_image]">
                                            <p class="text-danger">Image size should be "265x247"</p>
                                            <img id="preview_ai_image" src="{{ getSettingValue('ai_image') ? asset('uploads').'/'.getSettingValue('ai_image') : '' }}" class="mt-2" style="max-width: 100px;">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="ai_content" class="form-label">AI Content</label>
                                            <textarea name="settings[ai_content]" class="form-control" id="" cols="3" rows="2">{{ getSettingValue('ai_content') }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="ai_ask_link" class="form-label">AI Ask Link</label>
                                            <input type="text" name="settings[ai_ask_link]" value="{{ getSettingValue('ai_ask_link') }}" class="form-control" id="title"
                                                placeholder="Enter AI Ask Link">
                                        </div>
                                    </div>
                                    <div class="p-3 bg-info">
                                        <h5 class="text-center">Form Section</h5>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="project_budget" class="form-label">Project Budget</label>
                                            <input type="text" name="settings[project_budget]" value="{{ getSettingValue('project_budget') }}" class="form-control" id="title"
                                                placeholder="Enter Project Budget">
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <button type="submit" class="btn btn-outline-info btn-sm float-end">Update</button>
                                    </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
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
    <script>
        ClassicEditor
            .create(document.querySelector('#editor2'))
            .then(editor => {
                console.log(editor);
            })
            .catch(error => {
                console.error(error);
            });
    </script>

@endpush
