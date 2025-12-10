@extends('admin.layouts')
@section('content')
<!--start page wrapper -->
<div class="page-wrapper">
    <div class="page-content">
        <!--breadcrumb-->
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">eCommerce</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Orders</li>
                    </ol>
                </nav>
            </div>
            <div class="ms-auto">
                <div class="btn-group">
                    <a href="{{route('skills.index')}}" class="btn btn-primary">List</a>
                </div>
            </div>
        </div>
        <!--end breadcrumb-->
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">@if(isset($skill)) Edit @else Create @endif Skill</h5>
                        <form @if(isset($skill)) action="{{route('skills.update', $skill->id)}}" @else action="{{route('skills.store')}}" @endif method="POST" action="{{ route('skills.store') }}">
                            @csrf
                            @if(isset($skill))
                                @method('PUT')
                            @endif
                            <div class="border border-3 p-4 rounded">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="name" class="form-label">Name</label>
                                            <input type="text" name="name" value="{{ isset($skill) ? $skill->name : '' }}" class="form-control" id="name"
                                                placeholder="Enter Name">
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="icon_class"
                                                class="form-label">Icon Class</label>
                                                <input type="text" name="icon_class" value="{{ isset($skill) ? $skill->icon_class : '' }}" class="form-control" id="icon_class"
                                                placeholder="Enter Icon Class">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="percentage"
                                                class="form-label">Percentage</label>
                                                <input type="text" name="percentage" value="{{ isset($skill) ? $skill->percentage : '' }}" class="form-control" id="percentage"
                                                placeholder="Enter Percentage">
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <div class="mb-3">
                                            <label for="inputStatus"
                                                class="form-label">Status</label>
                                                <select name="status" class="form-control" id="inputStatus">
                                                    <option value="active" {{ isset($skill) && $skill->status == 'active' ? 'selected' : '' }}>Active</option>
                                                    <option value="inactive" {{ isset($skill) && $skill->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                                </select>
                                        </div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <button type="submit" class="btn btn-outline-primary btn-sm float-end">@if (isset($skill)) Update @else Create @endif</button>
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
        
    </script>
@endpush
