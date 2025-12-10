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
                        <li class="breadcrumb-item active" aria-current="page">Data Table</li>
                    </ol>
                </nav>
            </div>
            <div class="ms-auto">
                <div class="btn-group">
                    <a href="{{route('sliders.index')}}" class="btn btn-primary">List</a>
                </div>
            </div>
        </div>
        <!--end breadcrumb-->
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Create Slider</h5>
                        <form  action="{{ route('sliders.update', $slider->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="p-4 border rounded border-3">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="title" class="form-label">Title</label>
                                            <input type="text" name="title" value="{{ old('title', $slider->title ?? '') }}" class="form-control" id="title"
                                                placeholder="Enter Title">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="sub_title" class="form-label">Sub Title</label>
                                            <input type="text" name="sub_title" value="{{ old('sub_title', $slider->sub_title ?? '') }}" class="form-control" id="sub_title"
                                                placeholder="Enter Sub Title">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="button_text" class="form-label">Button Text</label>
                                            <input type="text" name="button_text" value="{{ old('button_text', $slider->button_text ?? '') }}" class="form-control" id="video_url"
                                                placeholder="Enter Button Text">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="button_url" class="form-label">Button Url</label>
                                            <input type="text" name="button_url" value="{{ old('button_url', $slider->button_url ?? '') }}" class="form-control" id="video_url"
                                                placeholder="Enter Button Url">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="video_url" class="form-label">Video ID</label>
                                            <input type="text" name="video_url" value="{{ old('video_url', $slider->video_url ?? '') }}" class="form-control" id="video_url"
                                                placeholder="Enter Video Url">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <div class="form-group">
                                                <input type="hidden" id="slider_image_baseImage" name="slider_image_baseImage" value="" />
                                                <input type="file" name="slider_image" onchange="fileDetailsCrop(this)" data-size="578x581" data-ratio="5.78/5.81" id="slider_image-image" class="pt-1 image form-control d-none" accept="image/*">
                                                <label class="m-0 rounded btn btn-sm btn-primary" for="slider_image-image"><i class="pr-2 fas fa-image"></i> Select Image<label>
                                            </div>
                                            <div class="border rounded d-flex justify-content-center align-items-center" id="slider_image_preview" style="height: 150px; background-color: #ececec;">
                                                @if (!empty($slider->image))
                                                    <img src="{{ asset($slider->image) }}" id="previewImage" style="max-height: 140px;">
                                                @else
                                                    <label class="m-0 rounded" id="noimage">No Image</label>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="inputStatus"
                                                class="form-label">Status</label>
                                                <select name="status" class="form-control" id="inputStatus">
                                                    <option value="active" {{ $slider->status == 'active' ? 'selected' : '' }}>Active</option>
                                                    <option value="inactive" {{ $slider->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                                </select>
                                        </div>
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
