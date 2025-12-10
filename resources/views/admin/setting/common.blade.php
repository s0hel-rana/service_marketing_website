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
                        <h5 class="card-title">Update Common</h5>
                        <form  action="{{ route('common_setting.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="p-4 border rounded border-3">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="web_logo" class="form-label">Logo</label>
                                             <input type="file" id="web_logo_baseImage" onchange="fileImageCrop(this)" class="form-control" name="settings[web_logo]"
                                               data-size="4674x1561" data-ratio="4.67/1.56" accept="image/*">
                                        <img id="preview_web_logo" src="{{ getSettingValue('web_logo') ? asset('uploads').'/'.getSettingValue('web_logo') : 'https://via.placeholder.com/150x65' }}"
                                             class="mt-2 img-thumbnail" style="max-width: 150px; display: block;">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="google_link">Google Location</label>
                                            <input type="text" id="google_link" class="form-control" name="settings[google_link]" value="{{ getSettingValue('google_link') }}">
                                        </div>
                                    </div>
                                    <div class="p-3 bg-light">
                                        <h5 class="text-center">Advertise Popup Section</h5>
                                    </div>
                                    {{-- <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="popuptitle">Popup Title</label>
                                            <input type="text" id="popuptitle" class="form-control" name="settings[popuptitle]" value="{{ getSettingValue('popuptitle') }}">
                                        </div>
                                    </div> --}}
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="popup_image" class="form-label">Popup Image</label>
                                            <input type="file" id="popup_image_baseImage" onchange="fileImageCrop(this)" class="form-control" name="settings[popup_image]"
                                               data-size="1300x800" data-ratio="1.3/0.8" accept="image/*">
                                        <img id="preview_popup_image" src="{{ getSettingValue('popup_image') ? asset('uploads').'/'.getSettingValue('popup_image') : '' }}"
                                             class="mt-2 img-thumbnail" style="max-width: 150px; display: block;">

                                        </div>
                                    </div>
                                    {{-- <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="popupsubtitle">Popup Sub Title</label>
                                            <input type="text" id="popupsubtitle" class="form-control" name="settings[popupsubtitle]" value="{{ getSettingValue('popupsubtitle') }}">
                                        </div>
                                    </div> --}}
                                    {{-- <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="popupcontent">Content</label>
                                            <textarea name="settings[popupcontent]" class="form-control" id="editor" cols="5" rows="2">{{ getSettingValue('popupcontent') }}</textarea>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="popupfootertitle">Popup Footer Title</label>
                                            <input type="text" id="popupfootertitle" class="form-control" name="settings[popupfootertitle]" value="{{ getSettingValue('popupfootertitle') }}">
                                        </div>
                                    </div> --}}
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="buttonname">Button Name</label>
                                            <input type="text" id="buttonname" class="form-control" name="settings[buttonname]" value="{{ getSettingValue('buttonname') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label" for="button_link">Button Link</label>
                                            <input type="text" id="button_link" class="form-control" name="settings[button_link]" value="{{ getSettingValue('button_link') }}">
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

@endpush
