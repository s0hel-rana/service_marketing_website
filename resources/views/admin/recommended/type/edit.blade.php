@extends('admin.layouts')

@section('content')
    <div class="page-wrapper">
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Edit Customer Service Type</h4>
                                <a href="{{ route('customer-services-type.index') }}"
                                    class="btn btn-sm btn-primary float-end">
                                    <i class="fas fa-arrow-left"></i> Back to List
                                </a>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('customer-services-type.update', $customerServiceType->id) }}"
                                    method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="p-4 border rounded border-3">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="name" class="form-label">Name <span
                                                            class="text-danger">*</span></label>
                                                    <input type="text" name="name"
                                                        value="{{ old('name', $customerServiceType->name) }}"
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
                                                        value="{{ old('description', $customerServiceType->description) }}"
                                                        class="form-control @error('description') is-invalid @enderror"
                                                        id="description" placeholder="Enter description (maximum 5 words)">
                                                    @error('description')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label for="status" class="form-label">Status <span
                                                            class="text-danger">*</span></label>
                                                    <select name="status" id="status"
                                                        class="form-select @error('status') is-invalid @enderror" required>
                                                        <option value="1"
                                                            {{ old('status', $customerServiceType->status) == 1 ? 'selected' : '' }}>
                                                            Active</option>
                                                        <option value="0"
                                                            {{ old('status', $customerServiceType->status) == 0 ? 'selected' : '' }}>
                                                            Inactive</option>
                                                    </select>
                                                    @error('status')
                                                        <div class="invalid-feedback">{{ $message }}</div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <div class="mb-3">
                                            <button type="submit" class="btn btn-primary btn-sm float-end" style="background: blue;">
                                                <i class="fas fa-save"></i> Update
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
