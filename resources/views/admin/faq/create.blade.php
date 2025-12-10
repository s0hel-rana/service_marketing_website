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
                    <a href="{{route('faqs.index')}}" class="btn btn-primary">List</a>
                </div>
            </div>
        </div>
        <!--end breadcrumb-->
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">@if(isset($faq)) Edit @else Create @endif Faq</h5>
                        <form @if(isset($faq)) action="{{route('faqs.update', $faq->id)}}" @else action="{{route('faqs.store')}}" @endif method="POST" action="{{ route('faqs.store') }}">
                            @csrf
                            @if(isset($faq))
                                @method('PUT')
                            @endif
                            <div class="p-4 border rounded border-3">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="inputQuestion" class="form-label">Question</label>
                                            <input type="text" name="question" value="{{ isset($faq) ? $faq->question : '' }}" class="form-control" id="inputQuestion"
                                                placeholder="Enter Question">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="inputAnswer"
                                                class="form-label">Answer</label>
                                                <textarea name="answer" class="form-control" id="editor" cols="5" rows="5">{{ isset($faq) ? $faq->answer : '' }}</textarea>
                                                {{-- <input type="text" name="answer" value="{{ isset($faq) ? $faq->answer : '' }}" class="form-control" id="inputAnswer" --}}
                                                {{-- placeholder="Enter Answer"> --}}
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="inputStatus"
                                                class="form-label">Status</label>
                                                <select name="status" class="form-control" id="inputStatus">
                                                    <option value="active" {{ isset($faq) && $faq->status == 'active' ? 'selected' : '' }}>Active</option>
                                                    <option value="inactive" {{ isset($faq) && $faq->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                                </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <button type="submit" class="btn btn-outline-primary btn-sm float-end">@if (isset($faq)) Update @else Create @endif</button>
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
