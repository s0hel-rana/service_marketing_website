{{-- resources/views/admin/customer-service/create.blade.php --}}

@extends('admin.layouts')

@section('content')
    <div class="page-wrapper">
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Create Customer Service</h4>
                                <a href="{{ route('customer-services.index') }}" class="btn btn-sm btn-primary float-end">
                                    <i class="bi bi-arrow-left"></i> Back to List
                                </a>
                            </div>
                            <form action="{{ route('customer-services.store') }}" method="POST"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="card-body">
                                    <div class="p-4 border rounded border-3">
                                        {{-- Service Type --}}
                                        <div class="row">
                                            <div class="mb-3 col-md-6">
                                                <label class="form-label">Service Type <span
                                                        class="text-danger">*</span></label>
                                                <select name="customer_service_type_id" class="form-select" required>
                                                    <option value="">Select Service Type</option>
                                                    @foreach ($serviceTypes as $type)
                                                        <option value="{{ $type->id }}">{{ $type->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>

                                            {{-- Title --}}
                                            <div class="mb-3 col-md-6">
                                                <label class="form-label">Title <span class="text-danger">*</span></label>
                                                <input type="text" name="title" class="form-control"
                                                    placeholder="Enter Title" required>
                                            </div>
                                        </div>

                                        {{-- Short Title + Video --}}
                                        <div class="row">
                                            <div class="mb-3 col-md-6">
                                                <label class="form-label">Short Title</label>
                                                <input type="text" name="short_title" class="form-control"
                                                    placeholder="Enter Short Title">
                                            </div>

                                            <div class="mb-3 col-md-6">
                                                <label class="form-label">Video ID</label>
                                                <input type="text" name="video_link" class="form-control"
                                                    placeholder="Video ID">
                                            </div>
                                        </div>

                                        {{-- FEATURED IMAGE --}}
                                        <div class="row">
                                            <div class="mb-3">
                                                <label class="form-label">Main Featured Image</label>
                                                <input type="file" accept=".jpg,.jpeg,.png,.webp,.avif"
                                                    name="featured_image" class="form-control image-input"
                                                    data-preview="featured_image_preview">

                                                <img id="featured_image_preview" class="mt-2 border rounded"
                                                    style="max-width:200px; display:none;">
                                            </div>

                                            <div class="mb-3 col-md-6">
                                                <label class="form-label">Main Title</label>
                                                <input type="text" name="main_title" class="form-control"
                                                    placeholder="Enter Main Title">
                                            </div>
                                            <div class="mb-3 col-md-6">
                                                <label class="form-label">Main Sub Title</label>
                                                <input type="text" name="main_sub_title" class="form-control"
                                                    placeholder="Enter Main Sub Title">
                                            </div>

                                            {{-- MAIN DESCRIPTION --}}
                                            <div class="mb-3">
                                                <label class="form-label">Main Description</label>
                                                <textarea name="main_description" class="form-control summernote"></textarea>
                                            </div>
                                        </div>

                                        {{-- BANNER IMAGE --}}
                                        <div class="mb-3">
                                            <label class="form-label">Banner Image</label>
                                            <input type="file" accept=".jpg,.jpeg,.png,.webp,.avif" name="banner_image"
                                                class="form-control image-input" data-preview="banner_image_preview">

                                            <img id="banner_image_preview" class="mt-2 border rounded"
                                                style="max-width:200px; display:none;">
                                        </div>

                                        {{-- BANNER CONTENT --}}
                                        <div class="mb-3">
                                            <label class="form-label">Banner Content</label>
                                            <textarea name="banner_content" class="form-control"></textarea>
                                        </div>

                                        {{-- ICON IMAGES --}}
                                        <div class="row">
                                            @foreach (['icon1', 'icon2', 'icon3'] as $icon)
                                                <div class="mb-3 col-md-4">
                                                    <label class="form-label">Icon Image {{ strtoupper($icon) }}</label>
                                                    <input type="file" accept=".jpg,.jpeg,.png,.webp,.avif"
                                                        name="{{ $icon }}_image" class="form-control image-input"
                                                        data-preview="{{ $icon }}_preview">

                                                    <img id="{{ $icon }}_preview" class="mt-2 border rounded"
                                                        style="max-width:200px; display:none;">
                                                </div>
                                            @endforeach
                                        </div>

                                        {{-- ICON CONTENT --}}
                                        <div class="row">
                                            @foreach (['content1', 'content2', 'content3'] as $content)
                                                <div class="mb-3 col-md-4">
                                                    <label class="form-label">Content {{ substr($content, -1) }}</label>
                                                    <textarea name="{{ $content }}" class="form-control"></textarea>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="row">
                                            {{-- BANNER TITLE --}}
                                            <div class="mb-3 col-md-6">
                                                <label class="form-label">Banner Title</label>
                                                <input type="text" name="banner_title" class="form-control"
                                                    placeholder="Enter Banner Title">
                                            </div>

                                            {{-- BANNER SUB TITLE --}}
                                            <div class="mb-3 col-md-6">
                                                <label class="form-label">Banner Sub Title</label>
                                                <input type="text" name="banner_sub_title" class="form-control"
                                                    placeholder="Enter Banner Sub Title">
                                            </div>

                                            {{-- BANNER DESCRIPTION --}}
                                            <div class="mb-3 col-md-12">
                                                <label class="form-label">Banner Description</label>
                                                <textarea name="banner_description" class="form-control summernote"></textarea>
                                            </div>
                                        </div>

                                        {{-- LAST IMAGE --}}
                                        <div class="mb-3">
                                            <label class="form-label">Last Image</label>
                                            <input type="file" accept=".jpg,.jpeg,.png,.webp,.avif" name="last_image"
                                                class="form-control image-input" data-preview="last_image_preview">
                                            <img id="last_image_preview" class="mt-2 border rounded"
                                                style="max-width:200px; display:none;">
                                        </div>

                                        {{-- PACKAGE IMAGE --}}
                                        <div class="mb-3">
                                            <label class="form-label">Package Image</label>
                                            <input type="file" accept=".jpg,.jpeg,.png,.webp,.avif"
                                                name="package_image" class="form-control image-input"
                                                data-preview="package_image_preview">
                                            <img id="package_image_preview" class="mt-2 border rounded"
                                                style="max-width:200px; display:none;">
                                        </div>

                                        {{-- PACKAGE DESCRIPTION --}}
                                        <div class="row">
                                            {{-- BANNER TITLE --}}
                                            <div class="mb-3 col-md-6">
                                                <label class="form-label">Package Title</label>
                                                <input type="text" name="package_title" class="form-control"
                                                    placeholder="Enter Package Title">
                                            </div>
                                            <div class="mb-3 col-md-12">
                                                <label class="form-label">Package Description</label>
                                                <textarea name="package_description" class="form-control summernote"></textarea>
                                            </div>
                                            <div class="mb-3 col-md-12">
                                                <label class="form-label">Status</label>
                                                <select name="status" class="form-control">
                                                    <option value="active">Active</option>
                                                    <option value="inactive">Inactive</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    {{-- SUBMIT --}}
                                    <button type="submit" class="mt-1 mb-1 btn btn-outline-primary btn-sm float-end">
                                        Create
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')
@endpush

@push('scripts')
    <script>
        // ALL IMAGE PREVIEWS HANDLED BY ONE SCRIPT
        document.querySelectorAll('.image-input').forEach(input => {
            input.addEventListener('change', function(e) {
                let previewId = this.getAttribute('data-preview');
                let preview = document.getElementById(previewId);

                if (this.files && this.files[0]) {
                    preview.src = URL.createObjectURL(this.files[0]);
                    preview.style.display = 'block';
                }
            });
        });
    </script>
@endpush
