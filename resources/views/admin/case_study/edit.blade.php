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
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Case Study</li>
                    </ol>
                </nav>
            </div>
            <div class="ms-auto">
                <div class="btn-group">
                    <a href="{{route('case-studies.index')}}" class="btn btn-primary">List</a>
                </div>
            </div>
        </div>
        <!--end breadcrumb-->

        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Edit Case Study</h5>
                        <form action="{{ route('case-studies.update', $case->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="p-4 border rounded border-3">
                                <div class="row">
                                    <!-- Category -->
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="category_id" class="form-label">Category</label>
                                            <select name="category_id" class="form-control" id="category_id">
                                                <option value="">Select Category</option>
                                                @foreach($categories as $category)
                                                    <option value="{{$category->id}}" {{ $case->category_id == $category->id ? 'selected' : '' }}>{{$category->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Title -->
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="title" class="form-label">Title</label>
                                            <input type="text" name="title" value="{{ old('title', $case->title) }}" class="form-control" id="title" placeholder="Enter Title">
                                        </div>
                                    </div>

                                    <!-- Intro -->
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="intro" class="form-label">Intro</label>
                                            <textarea name="intro" class="form-control" cols="3" rows="2">{{ old('intro', $case->intro) }}</textarea>
                                        </div>
                                    </div>

                                    <!-- Main Image -->
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <input type="hidden" id="case_image_baseImage" name="case_image_baseImage" value="" />
                                            <input type="file" name="case_image" onchange="fileDetailsCrop(this)" data-size="1420x1066" data-ratio="14.20/10.66" id="case_image-image" class="pt-1 image form-control d-none" accept="image/*">
                                            <label class="m-0 rounded btn btn-sm btn-primary" for="case_image-image"><i class="pr-2 fas fa-image"></i> Select Image</label>

                                            <div class="border rounded d-flex justify-content-center align-items-center" id="case_image_preview" style="height: 150px; background-color: #ececec;">
                                                @if($case->image)
                                                    <img src="{{ asset($case->image) }}" id="previewImage" style="max-height: 140px;">
                                                @else
                                                    <label class="m-0 rounded" id="noimage">No Image</label>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Details Image -->
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <input type="hidden" id="details_image_baseImage" name="details_image_baseImage" value="" />
                                            <input type="file" name="details_image" onchange="fileDetailsCrop(this)" data-size="1000x755" data-ratio="1.00/0.75" id="details_image-image" class="pt-1 image form-control d-none" accept="image/*">
                                            <label class="m-0 rounded btn btn-sm btn-primary" for="details_image-image"><i class="pr-2 fas fa-image"></i> Select Details Image</label>

                                            <div class="border rounded d-flex justify-content-center align-items-center" id="details_image_preview" style="height: 150px; background-color: #ececec;">
                                                @if($case->details_image)
                                                    <img src="{{ asset($case->details_image) }}" id="previewDetailsImage" style="max-height: 140px;">
                                                @else
                                                    <label class="m-0 rounded" id="noimage">No Image</label>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Video URL -->
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="video_url" class="form-label">Video ID</label>
                                            <input type="text" name="video_url" value="{{ old('video_url', $case->video_url) }}" class="form-control" placeholder="Enter Video Url">
                                        </div>
                                    </div>

                                    <!-- Content -->
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="content" class="form-label">Content</label>
                                            <textarea name="content" class="form-control" id="editor" cols="5" rows="2">{{ old('content', $case->content) }}</textarea>
                                        </div>
                                    </div>

                                    <!-- Testimonial -->
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="testimonial_id" class="form-label">Testimonial</label>
                                            <select name="testimonial_id" class="form-control">
                                                <option value="">Select Testimonial</option>
                                                @foreach($testimonials as $testimonial)
                                                    <option value="{{$testimonial->id}}" {{ $case->testimonial_id == $testimonial->id ? 'selected' : '' }}>{{$testimonial->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Status -->
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label class="form-label">Status</label>
                                            <select name="status" class="form-control">
                                                <option value="active" {{ $case->status == 'active' ? 'selected' : '' }}>Active</option>
                                                <option value="inactive" {{ $case->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                            </select>
                                        </div>
                                    </div>

                                    {{-- ===== Achievement Section ===== --}}
                                    <div class="p-3 mt-4 text-white bg-success">
                                        <h5 class="text-center">Achievement Section</h5>
                                    </div>

                                    <div id="achievementWrapper">
                                        <div id="achievementContainer" class="row g-3">
                                            @foreach($case->achievements as $achievement)
                                                <div class="p-3 mb-3 border rounded achievement-item position-relative">
                                                    <button type="button" class="top-0 m-2 btn btn-danger btn-sm position-absolute end-0 removeAchievementBtn bg-danger">Remove</button>

                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <label class="form-label">Rating</label>
                                                            <input type="text" name="rating[]" class="form-control" value="{{ $achievement->rating }}">
                                                        </div>

                                                        <div class="col-md-6">
                                                            <label class="form-label">Achievement Image</label>
                                                            <input type="file" name="achievement_image[]" class="form-control imageInput" accept="image/*">
                                                            <input type="hidden" name="existing_achievement_image[{{ $loop->index }}]" value="{{ $achievement->image }}">
                                                            <div class="mt-2 border rounded d-flex justify-content-center align-items-center achievement-preview-box" style="height:150px; background-color:#ececec;">
                                                                @if($achievement->image)
                                                                    <img src="{{ asset($achievement->image) }}" class="rounded img-fluid" style="max-height:150px;">
                                                                @else
                                                                    <label class="m-0 rounded noimage">No Image</label>
                                                                @endif
                                                            </div>
                                                        </div>

                                                        <div class="col-md-12">
                                                            <label class="form-label">Description</label>
                                                            <textarea name="achievement_description[]" class="form-control" cols="5" rows="2">{{ $achievement->description }}</textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="mt-2 text-center">
                                            <button type="button" id="addAchievementBtn" class="btn btn-primary bg-primary">+ Add Achievement</button>
                                        </div>
                                    </div>

                                    {{-- ===== Milestone Section ===== --}}
                                    <div class="p-3 mt-4 text-white bg-success">
                                        <h5 class="text-center">Milestone Section</h5>
                                    </div>

                                    <div id="milestoneWrapper">
                                        <div id="milestoneContainer" class="row g-3">
                                            @foreach($case->milestones as $milestone)
                                                <div class="p-3 mb-3 border rounded milestone-item position-relative">
                                                    <button type="button" class="top-0 m-2 btn btn-danger btn-sm position-absolute end-0 removeMilestoneBtn bg-danger">Remove</button>

                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <label class="form-label">Period Type</label>
                                                            <input type="text" name="period_type[]" class="form-control" value="{{ $milestone->period_type }}">
                                                        </div>

                                                        <div class="col-md-6">
                                                            <label class="form-label">Title</label>
                                                            <input type="text" name="milestone_title[]" class="form-control" value="{{ $milestone->milestone_title }}">
                                                        </div>

                                                        <div class="col-md-6">
                                                            <label class="form-label">Task (use comma (,) to separate)</label>
                                                            <input type="text" name="task[]" class="form-control" value="{{ $milestone->task }}">
                                                        </div>

                                                        <div class="col-md-6">
                                                            <label class="form-label">Milestone Image</label>
                                                            <input type="file" name="milestone_image[]" class="form-control imageInput" accept="image/*">
                                                            <input type="hidden" name="existing_milestone_image[{{ $loop->index }}]" value="{{ $milestone->image }}">
                                                            <div class="mt-2 border rounded d-flex justify-content-center align-items-center milestone-preview-box" style="height:150px; background-color:#ececec;">
                                                                @if($milestone->image)
                                                                    <img src="{{ asset($milestone->image) }}" class="rounded img-fluid" style="max-height:150px;">
                                                                @else
                                                                    <label class="m-0 rounded noimage">No Image</label>
                                                                @endif
                                                            </div>
                                                        </div>

                                                        <div class="col-md-12">
                                                            <label class="form-label">Description</label>
                                                            <textarea name="milestone_description[]" class="form-control" cols="5" rows="2">{{ $milestone->milestone_description }}</textarea>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="mt-2 text-center">
                                            <button type="button" id="addMilestoneBtn" class="btn btn-primary bg-primary">+ Add Milestone</button>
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
{{-- ======================= --}}
{{--  TEMPLATES (IMPORTANT)  --}}
{{-- ======================= --}}

<template id="achievementTemplate">
    <div class="p-3 mb-3 border rounded achievement-item position-relative">
        <button type="button" class="top-0 m-2 btn btn-danger btn-sm position-absolute end-0 removeAchievementBtn bg-danger">Remove</button>

        <div class="row">
            <div class="col-md-6">
                <label class="form-label">Rating</label>
                <input type="text" name="rating[]" class="form-control">
            </div>

            <div class="col-md-6">
                <label class="form-label">Achievement Image</label>
                <input type="file" name="achievement_image[]" class="form-control imageInput" accept="image/*">
                <div class="mt-2 border rounded achievement-preview-box d-flex justify-content-center align-items-center" style="height:150px;background:#ececec;">
                    <label>No Image</label>
                </div>
            </div>

            <div class="col-md-12">
                <label class="form-label">Description</label>
                <textarea name="achievement_description[]" class="form-control"></textarea>
            </div>
        </div>
    </div>
</template>


<template id="milestoneTemplate">
    <div class="p-3 mb-3 border rounded milestone-item position-relative">
        <button type="button" class="top-0 m-2 btn btn-danger btn-sm position-absolute end-0 removeMilestoneBtn bg-danger">Remove</button>

        <div class="row">
            <div class="col-md-6">
                <label class="form-label">Period Type</label>
                <input type="text" name="period_type[]" class="form-control">
            </div>

            <div class="col-md-6">
                <label class="form-label">Title</label>
                <input type="text" name="milestone_title[]" class="form-control">
            </div>

            <div class="col-md-6">
                <label class="form-label">Task(use comma (,) to separate)</label>
                <input type="text" name="task[]" class="form-control">
            </div>

            <div class="col-md-6">
                <label class="form-label">Milestone Image</label>
                <input type="file" name="milestone_image[]" class="form-control imageInput" accept="image/*">
                <div class="mt-2 border rounded milestone-preview-box d-flex justify-content-center align-items-center" style="height:150px;background:#ececec;">
                    <label>No Image</label>
                </div>
            </div>

            <div class="col-md-12">
                <label class="form-label">Description</label>
                <textarea name="milestone_description[]" class="form-control"></textarea>
            </div>
        </div>
    </div>
</template>

@push('scripts')
<script>
    ClassicEditor.create(document.querySelector('#editor')).catch(error => console.error(error));

    document.addEventListener("DOMContentLoaded", function() {
        // Achievement Section
        const addAchievementBtn = document.getElementById("addAchievementBtn");
        const achievementContainer = document.getElementById("achievementContainer");
        const achievementTemplate = document.getElementById("achievementTemplate");

        addAchievementBtn.addEventListener("click", function() {
            const clone = achievementTemplate.content.cloneNode(true);
            achievementContainer.appendChild(clone);
        });

        achievementContainer.addEventListener("click", function(e) {
            if(e.target.classList.contains("removeAchievementBtn")) {
                e.target.closest(".achievement-item").remove();
            }
        });

        // Milestone Section
        const addMilestoneBtn = document.getElementById("addMilestoneBtn");
        const milestoneContainer = document.getElementById("milestoneContainer");
        const milestoneTemplate = document.getElementById("milestoneTemplate");

        addMilestoneBtn.addEventListener("click", function() {
            const clone = milestoneTemplate.content.cloneNode(true);
            milestoneContainer.appendChild(clone);
        });

        milestoneContainer.addEventListener("click", function(e) {
            if(e.target.classList.contains("removeMilestoneBtn")) {
                e.target.closest(".milestone-item").remove();
            }
        });

        // Image preview
        document.body.addEventListener("change", function(e) {
            if(e.target.classList.contains("imageInput")) {
                const fileInput = e.target;
                const previewBox = fileInput.closest(".mb-3, .row").querySelector(".achievement-preview-box, .milestone-preview-box");
                const file = fileInput.files[0];
                if(file) {
                    const reader = new FileReader();
                    reader.onload = ev => previewBox.innerHTML = `<img src="${ev.target.result}" class="rounded img-fluid" style="max-height:150px;">`;
                    reader.readAsDataURL(file);
                } else {
                    previewBox.innerHTML = `<label class="m-0 rounded noimage">No Image</label>`;
                }
            }
        });
    });
</script>
@endpush
