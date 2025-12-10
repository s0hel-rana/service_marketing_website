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
                    <a href="{{route('services.index')}}" class="btn btn-primary">List</a>
                </div>
            </div>
        </div>
        <!--end breadcrumb-->
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Create Service</h5>
                        <form  action="{{route('services.store')}}" method="POST"  enctype="multipart/form-data">
                            @csrf
                            <div class="p-4 border rounded border-3">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="service_category_id" class="form-label">Category</label>
                                            <select name="service_category_id" class="form-control" id="service_category_id">
                                                <option value="">Select Category</option>
                                                @foreach($categories as $category)
                                                    <option value="{{$category->id}}">{{$category->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="title" class="form-label">Title</label>
                                            <input type="text" name="title" value="{{ old('title') }}" class="form-control" id="title"
                                                placeholder="Enter Title">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="subtitle"
                                                class="form-label">Sub Title</label>
                                                <textarea name="subtitle" class="form-control" id="" cols="3" rows="2">{{ old('subtitle') }}</textarea>
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <div class="form-group">
                                                <input type="hidden" id="service_image_baseImage" name="service_image_baseImage" value="" />
                                                <input type="file" name="service_image" onchange="fileDetailsCrop(this)" data-size="1420x1066" data-ratio="14.20/10.66" id="service_image-image" class="pt-1 image form-control d-none" accept="image/*">
                                                <label class="m-0 rounded btn btn-sm btn-primary" for="service_image-image"><i class="pr-2 fas fa-image"></i> Select Image<label>
                                            </div>
                                            <div class="border rounded d-flex justify-content-center align-items-center" id="service_image_preview" style="height: 150px; background-color: #ececec;">
                                                <label class="m-0 rounded" id="noimage">No Image</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="outcome_id" class="form-label">Partner Outcome</label>
                                            <select name="outcome_id" id="" class="form-control">
                                                <option value="">Select Outcome</option>
                                                @foreach($outcomes as $outcome)
                                                    <option value="{{$outcome->id}}">{{$outcome->company}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <div class="form-group">
                                                <input type="hidden" id="details_image_baseImage" name="details_image_baseImage" value="" />
                                                <input type="file" name="details_image" onchange="fileDetailsCrop(this)" data-size="1600x900" data-ratio="1.6/0.9" id="details_image-image" class="pt-1 image form-control d-none" accept="image/*">
                                                <label class="m-0 rounded btn btn-sm btn-primary" for="details_image-image"><i class="pr-2 fas fa-image"></i> Select Details Image<label>
                                            </div>
                                            <div class="border rounded d-flex justify-content-center align-items-center" id="details_image_preview" style="height: 150px; background-color: #ececec;">
                                                <label class="m-0 rounded" id="noimage">No Image</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="content"
                                                class="form-label">Content</label>
                                                <textarea name="content" class="form-control" id="editor" cols="5" rows="2">{{ old('content') }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="video_url" class="form-label">Video ID</label>
                                            <input type="text" name="video_url" value="{{ old('video_url') }}" class="form-control" id="video_url"
                                                placeholder="Enter Video Url">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="inputStatus"
                                                class="form-label">Status</label>
                                                <select name="status" class="form-control" id="inputStatus">
                                                    <option value="active">Active</option>
                                                    <option value="inactive">Inactive</option>
                                                </select>
                                        </div>
                                    </div>
                                    <div class="p-3 bg-light">
                                        <h5 class="text-center">Project Overview Section</h5>
                                    </div>
                                    <!-- Add Overview Button -->
                                    <div id="projectOverviewWrapper">
                                        <!-- Container for all overview sections -->
                                        <div id="projectOverviewContainer" class="row g-3"></div>

                                        <!-- Add Overview Button (always stays at the bottom) -->
                                        <div class="mt-2 text-center">
                                            <button type="button" id="addOverviewBtn" class="btn btn-primary" style="background: blue">
                                                + Add
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Template (hidden; cloned for each new section) -->
                                    <template id="overviewTemplate">
                                        <div class="p-3 mb-3 border rounded overview-item position-relative">
                                            <button type="button" class="top-0 m-2 btn btn-danger btn-sm position-absolute end-0 removeOverviewBtn" style="background: red">
                                                Remove
                                            </button>
                                            <div class="row">
                                                <!-- Title -->
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <label class="form-label">Title</label>
                                                        <input type="text" name="overview_title[]" class="form-control" placeholder="Enter Title">
                                                    </div>
                                                </div>
                                                <!-- Image Upload -->
                                                <div class="col-md-6">
                                                    <div class="mb-3">
                                                        <div class="form-group">
                                                            <input type="file" name="overview_image[]" class="pt-1 form-control imageInput" accept=".jpg,.jpeg,.png,.webp,.avif">
                                                            <input type="hidden" name="overview_image_baseImage[]" value="">
                                                        </div>
                                                        <div class="border rounded d-flex justify-content-center align-items-center preview-box"
                                                            style="height:150px; background-color:#ececec;">
                                                            <label class="m-0 rounded noimage">No Image</label>
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Content -->
                                                <div class="col-md-12">
                                                    <div class="mb-3">
                                                        <label class="form-label">Content</label>
                                                        <textarea name="overview_content[]" class="form-control" cols="5" rows="2" placeholder="Enter Content"></textarea>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                                <div class="mb-3">
                                    <button type="submit" class="btn btn-outline-primary btn-sm float-end">Create</button>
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
    <!-- JS -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('projectOverviewContainer');
    const template = document.getElementById('overviewTemplate');
    const addBtn = document.getElementById('addOverviewBtn');

    // Add new section
    addBtn.addEventListener('click', function() {
        const clone = template.content.cloneNode(true);
        container.appendChild(clone);
    });

    // Remove a specific section (event delegation)
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('removeOverviewBtn')) {
            e.target.closest('.overview-item').remove();
        }
    });

    // Show image preview
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('imageInput')) {
            const file = e.target.files[0];
            const previewBox = e.target.closest('.mb-3').querySelector('.preview-box');

            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    previewBox.innerHTML = `<img src="${event.target.result}" style="max-height:150px; border-radius:6px;">`;
                };
                reader.readAsDataURL(file);
            } else {
                previewBox.innerHTML = `<label class="m-0 rounded noimage">No Image</label>`;
            }
        }
    });
});
</script>
@endpush
