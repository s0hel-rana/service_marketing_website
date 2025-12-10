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
                    <a href="{{route('partner-outcomes.index')}}" class="btn btn-primary">List</a>
                </div>
            </div>
        </div>
        <!--end breadcrumb-->
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Create Partner Outcome</h5>
                        <form  action="{{ route('partner-outcomes.update', $outcome->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="p-4 border rounded border-3">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="company" class="form-label">Company</label>
                                            <input type="text" name="company" value="{{ old('company', $outcome->company ?? '') }}" class="form-control" id="company"
                                                placeholder="Enter Company Name">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="title" class="form-label">Title</label>
                                            <input type="text" name="title" value="{{ old('title', $outcome->title ?? '') }}" class="form-control" id="title"
                                                placeholder="Enter Title">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="description"
                                                class="form-label">Content</label>
                                                <textarea name="description" class="form-control" id="editor" cols="5" rows="2">{{ old('description', $outcome->description ?? '') }}</textarea>
                                        </div>
                                    </div>
                                     <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="country" class="form-label">Country</label>
                                            <input type="text" name="country" value="{{ old('country', $outcome->country ?? '') }}" class="form-control" id="country"
                                                placeholder="Enter Country">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="line1" class="form-label">Line One</label>
                                            <input type="text" name="line1" value="{{ old('line1', $outcome->line1 ?? '') }}" class="form-control" id="line1"
                                                placeholder="Enter Line One">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="line1_percent" class="form-label">Line One Percent</label>
                                            <input type="text" name="line1_percent" value="{{ old('line1_percent', $outcome->line1_percent ?? '') }}" class="form-control" id="line1_percent"
                                                placeholder="Enter Line One Percent">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="line2" class="form-label">Line Two</label>
                                            <input type="text" name="line2" value="{{ old('line2', $outcome->line2 ?? '') }}" class="form-control" id="line2"
                                                placeholder="Enter Line Two">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="line2_percent" class="form-label">Line Two Percent</label>
                                            <input type="text" name="line2_percent" value="{{ old('line2_percent', $outcome->line2_percent ?? '') }}" class="form-control" id="line2_percent"
                                                placeholder="Enter Line Two Percent">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="testimonial_id" class="form-label">Testimonial</label>
                                            <select name="testimonial_id" class="form-control" id="testimonial_id">
                                                <option value="">Select Testimonial</option>
                                                @foreach($testimonials as $testy)
                                                    <option value="{{$testy->id}}" {{ $outcome->testimonial_id == $testy->id ? 'selected' : '' }}>{{$testy->name}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <div class="form-group">
                                                <input type="hidden" id="outcome_image_baseImage" name="outcome_image_baseImage" value="" />
                                                <input type="file" name="outcome_image" onchange="fileDetailsCrop(this)" data-size="570x380" data-ratio="5.70/3.80" id="outcome_image-image" class="pt-1 image form-control d-none" accept="image/*">
                                                <label class="m-0 rounded btn btn-sm btn-primary" for="outcome_image-image"><i class="pr-2 fas fa-image"></i> Select Image<label>
                                            </div>
                                            <div class="border rounded d-flex justify-content-center align-items-center" id="outcome_image_preview" style="height: 150px; background-color: #ececec;">
                                                @if (!empty($outcome->image))
                                                    <img src="{{ asset($outcome->image) }}" id="previewImage" style="max-height: 140px;">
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
                                                    <option value="active" {{ $outcome->status == 'active' ? 'selected' : '' }}>Active</option>
                                                    <option value="inactive" {{ $outcome->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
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
