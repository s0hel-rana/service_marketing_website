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
                        <h5 class="card-title">Update Banner</h5>
                        <form  action="{{ route('banner_setting.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="p-4 border rounded border-3">
                                <div class="row">
                                    <div class="p-3 bg-light">
                                        <h5 class="p-2 text-center text-white bg-primary">About Us Section</h5>
                                    </div>
                                    {{-- <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="contact_banner" class="form-label">Contact Banner</label>
                                            <input type="file" id="contact_banner_baseImage" onchange="fileImageCrop(this)" class="form-control" data-size="1900x600" data-ratio="19/6" name="settings[contact_banner]">
                                            <img id="preview_contact_banner" src="{{ getSettingValue('contact_banner') ? asset('uploads').'/'.getSettingValue('contact_banner') : '' }}" class="mt-2" style="max-width: 100px;">
                                        </div>
                                    </div> --}}
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="about_page_title">About Us Title</label>
                                            <input type="text" id="about_page_title" class="form-control" name="settings[about_page_title]" value="{{ getSettingValue('about_page_title') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="about_page_content">About Us Content</label>
                                            <input type="text" id="about_page_content" class="form-control" name="settings[about_page_content]" value="{{ getSettingValue('about_page_content') }}">
                                        </div>
                                    </div>
                                    <div class="p-3 bg-light">
                                        <h5 class="p-2 text-center text-white bg-primary">Service By Customer Section</h5>
                                    </div>
                                    {{-- <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="service_banner" class="form-label">Service Banner</label>
                                            <input type="file" id="service_banner_baseImage" onchange="fileImageCrop(this)" class="form-control" data-size="1900x600" data-ratio="19/6" name="settings[service_banner]">
                                            <img id="preview_service_banner" src="{{ getSettingValue('service_banner') ? asset('uploads').'/'.getSettingValue('service_banner') : '' }}" class="mt-2" style="max-width: 100px;">
                                        </div>
                                    </div> --}}
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="service_page_by_customer_title">Service By Customer Title</label>
                                            <input type="text" id="service_page_by_customer_title" class="form-control" name="settings[service_page_by_customer_title]" value="{{ getSettingValue('service_page_by_customer_title') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="service_page_by_customer_content">Service By Customer Content</label>
                                            <input type="text" id="service_page_by_customer_content" class="form-control" name="settings[service_page_by_customer_content]" value="{{ getSettingValue('service_page_by_customer_content') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="partner_outcome_title">Partner Outcome Title</label>
                                            <input type="text" id="partner_outcome_title" class="form-control" name="settings[partner_outcome_title]" value="{{ getSettingValue('partner_outcome_title') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="service_reason_title">Reason Title</label>
                                            <input type="text" id="service_reason_title" class="form-control" name="settings[service_reason_title]" value="{{ getSettingValue('service_reason_title') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="service_reason_content">Reason Content</label>
                                            <input type="text" id="service_reason_content" class="form-control" name="settings[service_reason_content]" value="{{ getSettingValue('service_reason_content') }}">
                                        </div>
                                    </div>
                                    <div class="p-3 bg-light">
                                        <h5 class="p-2 text-center text-white bg-primary">Service Section</h5>
                                    </div>
                                    {{-- <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="service_banner" class="form-label">Service Banner</label>
                                            <input type="file" id="service_banner_baseImage" onchange="fileImageCrop(this)" class="form-control" data-size="1900x600" data-ratio="19/6" name="settings[service_banner]">
                                            <img id="preview_service_banner" src="{{ getSettingValue('service_banner') ? asset('uploads').'/'.getSettingValue('service_banner') : '' }}" class="mt-2" style="max-width: 100px;">
                                        </div>
                                    </div> --}}
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="service_page_title">Service Title</label>
                                            <input type="text" id="service_page_title" class="form-control" name="settings[service_page_title]" value="{{ getSettingValue('service_page_title') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="service_page_content">Service Content</label>
                                            <input type="text" id="service_page_content" class="form-control" name="settings[service_page_content]" value="{{ getSettingValue('service_page_content') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="service_page_main_title">Service Page Title</label>
                                            <input type="text" id="service_page_main_title" class="form-control" name="settings[service_page_main_title]" value="{{ getSettingValue('service_page_main_title') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="service_details_title">Service Details Title</label>
                                            <input type="text" id="service_details_title" class="form-control" name="settings[service_details_title]" value="{{ getSettingValue('service_details_title') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="service_details_content">Service Details Content</label>
                                            <input type="text" id="service_details_content" class="form-control" name="settings[service_details_content]" value="{{ getSettingValue('service_details_content') }}">
                                        </div>
                                    </div>

                                    {{-- <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="serdetails_banner" class="form-label">Service Details Banner</label>
                                            <input type="file" id="serdetails_banner_baseImage" onchange="fileImageCrop(this)" class="form-control" data-size="1900x600" data-ratio="19/6" name="settings[serdetails_banner]">
                                            <img id="preview_serdetails_banner" src="{{ getSettingValue('serdetails_banner') ? asset('uploads').'/'.getSettingValue('serdetails_banner') : '' }}" class="mt-2" style="max-width: 100px;">
                                        </div>
                                    </div> --}}
                                    <div class="p-3 bg-light">
                                        <h5 class="p-2 text-center text-white bg-primary">Package Section</h5>
                                    </div>
                                    {{-- <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="contact_banner" class="form-label">Contact Banner</label>
                                            <input type="file" id="contact_banner_baseImage" onchange="fileImageCrop(this)" class="form-control" data-size="1900x600" data-ratio="19/6" name="settings[contact_banner]">
                                            <img id="preview_contact_banner" src="{{ getSettingValue('contact_banner') ? asset('uploads').'/'.getSettingValue('contact_banner') : '' }}" class="mt-2" style="max-width: 100px;">
                                        </div>
                                    </div> --}}
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="package_page_title">Package Title</label>
                                            <input type="text" id="package_page_title" class="form-control" name="settings[package_page_title]" value="{{ getSettingValue('package_page_title') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="package_content">Package Content</label>
                                            <input type="text" id="package_content" class="form-control" name="settings[package_content]" value="{{ getSettingValue('package_content') }}">
                                        </div>
                                    </div>

                                    <div class="p-3 bg-light">
                                        <h5 class="p-2 text-center text-white bg-primary">Case Studies Section</h5>
                                    </div>
                                    {{-- <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="case_banner" class="form-label">Case Studies Banner</label>
                                            <input type="file" id="case_banner_baseImage" onchange="fileImageCrop(this)" class="form-control" data-size="1900x600" data-ratio="19/6" name="settings[case_banner]">
                                            <img id="preview_case_banner" src="{{ getSettingValue('case_banner') ? asset('uploads').'/'.getSettingValue('case_banner') : '' }}" class="mt-2" style="max-width: 100px;">
                                        </div>
                                    </div> --}}

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="case_page_title">Case Studies Title</label>
                                            <input type="text" id="case_page_title" class="form-control" name="settings[case_page_title]" value="{{ getSettingValue('case_page_title') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="case_content">Case Studies Content</label>
                                            <input type="text" id="case_content" class="form-control" name="settings[case_content]" value="{{ getSettingValue('case_content') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="case_details_title">Case Studies Details Title</label>
                                            <input type="text" id="case_details_title" class="form-control" name="settings[case_details_title]" value="{{ getSettingValue('case_details_title') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="case_details_content">Case Studies Details Content</label>
                                            <input type="text" id="case_details_content" class="form-control" name="settings[case_details_content]" value="{{ getSettingValue('case_details_content') }}">
                                        </div>
                                    </div>

                                    {{-- <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="casedetails_banner" class="form-label">Case Studies Banner</label>
                                            <input type="file" id="casedetails_banner_baseImage" onchange="fileImageCrop(this)" class="form-control" data-size="1900x600" data-ratio="19/6" name="settings[casedetails_banner]">
                                            <img id="preview_casedetails_banner" src="{{ getSettingValue('casedetails_banner') ? asset('uploads').'/'.getSettingValue('casedetails_banner') : '' }}" class="mt-2" style="max-width: 100px;">
                                        </div>
                                    </div> --}}

                                    <div class="p-3 bg-light">
                                        <h5 class="p-2 text-center text-white bg-primary">Blog Section</h5>
                                    </div>
                                    {{-- <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="blog_banner" class="form-label">Blog Banner</label>
                                            <input type="file" id="blog_banner_baseImage" onchange="fileImageCrop(this)" class="form-control" data-size="1900x600" data-ratio="19/6" name="settings[blog_banner]">
                                            <img id="preview_blog_banner" src="{{ getSettingValue('blog_banner') ? asset('uploads').'/'.getSettingValue('blog_banner') : '' }}" class="mt-2" style="max-width: 100px;">
                                        </div>
                                    </div> --}}
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="blog_page_title">Blog Title</label>
                                            <input type="text" id="blog_page_title" class="form-control" name="settings[blog_page_title]" value="{{ getSettingValue('blog_page_title') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="blog_content">Blog Content</label>
                                            <input type="text" id="blog_content" class="form-control" name="settings[blog_content]" value="{{ getSettingValue('blog_content') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="blog_details_title">Blog Details Title</label>
                                            <input type="text" id="blog_details_title" class="form-control" name="settings[blog_details_title]" value="{{ getSettingValue('blog_details_title') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="blog_details_content">Blog Details Content</label>
                                            <input type="text" id="blog_details_content" class="form-control" name="settings[blog_details_content]" value="{{ getSettingValue('blog_details_content') }}">
                                        </div>
                                    </div>
                                    {{-- <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="blogdetails_banner" class="form-label">Blog Details Banner</label>
                                            <input type="file" id="blogdetails_banner_baseImage" onchange="fileImageCrop(this)" class="form-control" data-size="1900x600" data-ratio="19/6" name="settings[blogdetails_banner]">
                                            <img id="preview_blogdetails_banner" src="{{ getSettingValue('blogdetails_banner') ? asset('uploads').'/'.getSettingValue('blogdetails_banner') : '' }}" class="mt-2" style="max-width: 100px;">
                                        </div>
                                    </div> --}}

                                    <div class="p-3 bg-light">
                                        <h5 class="p-2 text-center text-white bg-primary">Contact Section</h5>
                                    </div>
                                    {{-- <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="contact_banner" class="form-label">Contact Banner</label>
                                            <input type="file" id="contact_banner_baseImage" onchange="fileImageCrop(this)" class="form-control" data-size="1900x600" data-ratio="19/6" name="settings[contact_banner]">
                                            <img id="preview_contact_banner" src="{{ getSettingValue('contact_banner') ? asset('uploads').'/'.getSettingValue('contact_banner') : '' }}" class="mt-2" style="max-width: 100px;">
                                        </div>
                                    </div> --}}
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="contact_page_title">Contact Title</label>
                                            <input type="text" id="contact_page_title" class="form-control" name="settings[contact_page_title]" value="{{ getSettingValue('contact_page_title') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="contact_content">Contact Content</label>
                                            <input type="text" id="contact_content" class="form-control" name="settings[contact_content]" value="{{ getSettingValue('contact_content') }}">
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
@include('value_update.crop_model')
<!--end page wrapper -->
@endsection
@push('style')
@endpush
@push('scripts')
@include('value_update.croper_js')

@endpush
