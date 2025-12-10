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
                    <a href="{{route('packages.index')}}" class="btn btn-primary">List</a>
                </div>
            </div>
        </div>
        <!--end breadcrumb-->
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Create Package</h5>
                        <form  action="{{ route('packages.update', $package->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="p-4 border rounded border-3">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <div class="form-group">
                                                <input type="hidden" id="package_image_baseImage" name="package_image_baseImage" value="" />
                                                <input type="file" accept=".jpg,.jpeg,.png,.webp,.avif" name="package_image" onchange="fileDetailsCrop(this)" data-size="1253x400" data-ratio="12.53/4" id="package_image-image" class="pt-1 image form-control d-none" accept="image/*">
                                                <label class="m-0 rounded btn btn-sm btn-primary" for="package_image-image"><i class="pr-2 fas fa-image"></i> Select Banner Image<label>
                                            </div>
                                            <div class="border rounded d-flex justify-content-center align-items-center" id="package_image_preview" style="height: 150px; background-color: #ececec;">
                                                @if (!empty($package->image))
                                                    <img src="{{ asset($package->image) }}" id="previewImage" style="max-height: 140px;">
                                                @else
                                                    <label class="m-0 rounded" id="noimage">No Image</label>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="title" class="form-label">Title</label>
                                            <input type="text" name="title" value="{{ old('title', $package->title ?? '') }}" class="form-control" id="title"
                                                placeholder="Enter Title">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="description"
                                                class="form-label">Description</label>
                                                <textarea name="description" class="form-control" id="editor" cols="3" rows="2">{{ old('description', $package->description ?? '') }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="package"
                                                class="form-label">Package</label>
                                                <textarea name="package" class="form-control" id="" cols="5" rows="2">{{ old('package', $package->package ?? '') }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <div class="form-group">
                                                <input type="hidden" id="icon_image_baseImage" name="icon_image_baseImage" value="" />
                                                <input type="file" accept=".jpg,.jpeg,.png,.webp,.avif" name="icon_image" onchange="fileDetailsCrop(this)" data-size="390x70" data-ratio="3.9/0.70" id="icon_image-image" class="pt-1 image form-control d-none" accept="image/*">
                                                <label class="m-0 rounded btn btn-sm btn-primary" for="icon_image-image">
                                                    <i class="pr-2 fas fa-image"></i> Select Icon Image
                                                </label>
                                            </div>

                                            <div class="border rounded d-flex justify-content-center align-items-center" id="icon_image_preview" style="height: 150px; background-color: #ececec;">
                                                @if (!empty($package->icon_image))
                                                    <img src="{{ asset($package->icon_image) }}" id="previewDetailsImage" style="max-height: 140px;">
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
                                                    <option value="active" {{ $package->status == 'active' ? 'selected' : '' }}>Active</option>
                                                    <option value="inactive" {{ $package->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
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
