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
                    <a href="{{route('testimonials.index')}}" class="btn btn-primary">List</a>
                </div>
            </div>
        </div>
        <!--end breadcrumb-->
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Create Testimonial</h5>
                        <form  action="{{ route('testimonials.update', $testimonial->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="p-4 border rounded border-3">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="video_url" class="form-label">Video ID</label>
                                            <input type="text" name="video_url" value="{{ old('video_url', $testimonial->video_url ?? '') }}" class="form-control" id="video_url"
                                                placeholder="Enter Video Url">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="content"
                                                class="form-label">Content</label>
                                                <textarea name="content" class="form-control" id="" cols="5" rows="2">{{ old('content', $testimonial->content ?? '') }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="name" class="form-label">Name</label>
                                            <input type="text" name="name" value="{{ old('name', $testimonial->name ?? '') }}" class="form-control" id="name"
                                                placeholder="Enter Name">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="designation" class="form-label">Designation</label>
                                            <input type="text" name="designation" value="{{ old('designation', $testimonial->designation ?? '') }}" class="form-control" id="designation"
                                                placeholder="Enter Designation">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <div class="form-group">
                                                <input type="hidden" id="testimonial_image_baseImage" name="testimonial_image_baseImage" value="" />
                                                <input type="file" name="testimonial_image" onchange="fileDetailsCrop(this)" data-size="200x200" data-ratio="1/1" id="testimonial_image-image" class="pt-1 image form-control d-none" accept="image/*">
                                                <label class="m-0 rounded btn btn-sm btn-primary" for="testimonial_image-image"><i class="pr-2 fas fa-image"></i> Select Image<label>
                                            </div>
                                            <div class="border rounded d-flex justify-content-center align-items-center" id="testimonial_image_preview" style="height: 150px; background-color: #ececec;">
                                                @if (!empty($testimonial->image))
                                                    <img src="{{ asset($testimonial->image) }}" id="previewImage" style="max-height: 140px;">
                                                @else
                                                    <label class="m-0 rounded" id="noimage">No Image</label>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <div class="form-group">
                                                <input type="hidden" id="company_logo_baseImage" name="company_logo_baseImage" value="" />
                                                <input type="file" accept=".jpg,.jpeg,.png,.webp,.avif" name="company_logo" onchange="fileDetailsCrop(this)" data-size="120x40" data-ratio="1.2/0.4" id="company_logo-image" class="pt-1 image form-control d-none" accept="image/*">
                                                <label class="m-0 rounded btn btn-sm btn-primary" for="company_logo-image">
                                                    <i class="pr-2 fas fa-image"></i> Select Company Logo
                                                </label>
                                            </div>

                                            <div class="border rounded d-flex justify-content-center align-items-center" id="company_logo_preview" style="height: 150px; background-color: #ececec;">
                                                @if (!empty($testimonial->company_logo))
                                                    <img src="{{ asset($testimonial->company_logo) }}" id="previewDetailsImage" style="max-height: 140px;">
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
                                                    <option value="active" {{ $testimonial->status == 'active' ? 'selected' : '' }}>Active</option>
                                                    <option value="inactive" {{ $testimonial->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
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
