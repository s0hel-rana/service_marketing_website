@extends('admin.layouts')

@section('content')
    <div class="page-wrapper">
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Create Customer Service Type</h4>
                                <a href="{{ route('customer-services-type.index') }}"
                                    class="btn btn-sm btn-primary float-end">
                                    <i class="fas fa-arrow-left"></i> Back to List
                                </a>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('customer-services-type.store') }}" method="POST">
                                    @csrf

                                    <div class="p-4 border rounded border-3">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="name" class="form-label">Name <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" name="name" value="{{ old('name') }}"
                                                        class="form-control @error('name') is-invalid @enderror"
                                                        id="name" placeholder="Enter Name" required>
                                                    @error('name')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="description" class="form-label">Short Description</label>
                                                    <input type="text" name="description"
                                                        value="{{ old('description') }}"
                                                        class="form-control @error('description') is-invalid @enderror"
                                                        id="description" placeholder="Enter description (maximum 5 words)">
                                                    @error('description')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <button type="submit" class="btn btn-outline-primary btn-sm float-end">
                                                <i class="fas fa-save"></i> Create
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
