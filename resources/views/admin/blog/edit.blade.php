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
                    <a href="{{route('blogs.index')}}" class="btn btn-primary">List</a>
                </div>
            </div>
        </div>
        <!--end breadcrumb-->
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Create Blog</h5>
                        <form  action="{{ route('blogs.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="p-4 border rounded border-3">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="title" class="form-label">Title</label>
                                            <input type="text" name="title" value="{{ old('title', $blog->title ?? '') }}" class="form-control" id="title"
                                                placeholder="Enter Title">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <div class="form-group">
                                                <input type="hidden" id="blog_image_baseImage" name="blog_image_baseImage" value="" />
                                                <input type="file" name="blog_image" onchange="fileDetailsCrop(this)" data-size="393x295" data-ratio="3.93/2.95" id="blog_image-image" class="pt-1 image form-control d-none" accept="image/*">
                                                <label class="m-0 rounded btn btn-sm btn-primary" for="blog_image-image"><i class="pr-2 fas fa-image"></i> Select Image<label>
                                            </div>
                                            <div class="border rounded d-flex justify-content-center align-items-center" id="blog_image_preview" style="height: 150px; background-color: #ececec;">
                                                @if (!empty($blog->image))
                                                    <img src="{{ asset($blog->image) }}" id="previewImage" style="max-height: 140px;">
                                                @else
                                                    <label class="m-0 rounded" id="noimage">No Image</label>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    {{-- <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="intro"
                                                class="form-label">Intro</label>
                                                <textarea name="intro" class="form-control" id="" cols="3" rows="2">{{ old('intro', $blog->intro ?? '') }}</textarea>
                                        </div>
                                    </div> --}}
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="tag"
                                                class="form-label">Tag</label>
                                                <input type="text" name="tag" value="{{ old('tag', $blog->tag ?? '') }}" class="form-control" id="tag"
                                                placeholder="Example: test, test2">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="details_title"
                                                class="form-label">Details Title</label>
                                                <input type="text" name="details_title" value="{{ old('details_title', $blog->details_title ?? '') }}" class="form-control" id="details_title"
                                                placeholder="Enter Details Title">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <div class="form-group">
                                                <input type="hidden" id="details_image_baseImage" name="details_image_baseImage" value="" />
                                                <input type="file" name="details_image" onchange="fileDetailsCrop(this)" data-size="1600x960" data-ratio="1.6/0.96" id="details_image-image" class="pt-1 image form-control d-none" accept="image/*">
                                                <label class="m-0 rounded btn btn-sm btn-primary" for="details_image-image">
                                                    <i class="pr-2 fas fa-image"></i> Select Details Image
                                                </label>
                                            </div>

                                            <div class="border rounded d-flex justify-content-center align-items-center" id="details_image_preview" style="height: 150px; background-color: #ececec;">
                                                @if (!empty($blog->details_image))
                                                    <img src="{{ asset($blog->details_image) }}" id="previewDetailsImage" style="max-height: 140px;">
                                                @else
                                                    <label class="m-0 rounded" id="noimage">No Image</label>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="content"
                                                class="form-label">Content</label>
                                                <textarea name="content" class="form-control" id="editor" cols="5" rows="2">{{ old('content', $blog->content ?? '') }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <div class="form-group">
                                                <input type="hidden" id="content_image_baseImage" name="content_image_baseImage" value="" />
                                                <input type="file" name="content_image" onchange="fileDetailsCrop(this)" data-size="1600x980" data-ratio="1.6/0.98" id="content_image-image" class="pt-1 image form-control d-none" accept="image/*">
                                                <label class="m-0 rounded btn btn-sm btn-primary" for="content_image-image">
                                                    <i class="pr-2 fas fa-image"></i> Select Content Image
                                                </label>
                                            </div>

                                            <div class="border rounded d-flex justify-content-center align-items-center" id="content_image_preview" style="height: 150px; background-color: #ececec;">
                                                @if (!empty($blog->content_image))
                                                    <img src="{{ asset($blog->content_image) }}" id="previewDetailsImage" style="max-height: 140px;">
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
                                                    <option value="active" {{ $blog->status == 'active' ? 'selected' : '' }}>Active</option>
                                                    <option value="inactive" {{ $blog->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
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
