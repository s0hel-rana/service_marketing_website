@extends('admin.layouts')

@section('content')
    <div class="page-wrapper">
        <div class="page-content">
            <div class="row">
                <!--breadcrumb-->
                <div class="mb-3 page-breadcrumb d-none d-sm-flex align-items-center">
                    <div class="breadcrumb-title pe-3">Packages</div>
                    <div class="ps-3">
                        <nav aria-label="breadcrumb">
                            <ol class="p-0 mb-0 breadcrumb">
                                <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a></li>
                                <li class="breadcrumb-item"><a href="{{ route('customer-service-packages.index') }}">Customer Service Packages</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Edit Package</li>
                            </ol>
                        </nav>
                    </div>
                </div>
                <!--end breadcrumb-->
                <hr />

                <form action="{{ route('customer-service-packages.update', $package->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <!-- Basic Information -->
                        <div class="col-lg-8">
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Basic Information</h5>
                                </div>
                                <div class="card-body">
                                    <div class="col-md-12">
                                        <div class="mb-3">
                                            <label for="customer_service_type_id" class="form-label">Service Type
                                                <span class="text-danger">*</span></label>
                                            <select name="customer_service_type_id" id="customer_service_type_id"
                                                class="form-select @error('customer_service_type_id') is-invalid @enderror"
                                                required>
                                                <option value="">Select Service Type</option>
                                                @foreach ($serviceTypes as $type)
                                                    <option value="{{ $type->id }}"
                                                        {{ old('customer_service_type_id', $package->customer_service_type_id) == $type->id ? 'selected' : '' }}>
                                                        {{ $type->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('customer_service_type_id')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Package Features -->
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Edit Feature Headings with List Items</h5>
                                </div>
                                <div class="card-body">
                                    <div id="headings-container">
                                        @foreach($package->featureHeadings as $heading)
                                        <div class="heading-block mb-4 border p-3" data-heading-index="{{ $loop->index }}">
                                            <div class="mb-2">
                                                <input type="text" class="form-control heading-title"
                                                       name="headings[{{ $loop->index }}][title]"
                                                       placeholder="Heading Title"
                                                       value="{{ $heading->title }}" required>
                                            </div>
                                            <div class="list-inputs-container mb-2">
                                                @foreach($heading->featureItems as $item)
                                                <div class="input-group mb-2">
                                                    <input type="text" name="headings[{{ $loop->parent->index }}][items][]"
                                                           class="form-control"
                                                           placeholder="List item"
                                                           value="{{ $item->name }}" required>
                                                    <button type="button" class="btn btn-outline-danger remove-list-input-btn">Remove</button>
                                                </div>
                                                @endforeach
                                            </div>
                                            <button type="button" class="btn btn-sm btn-outline-secondary add-list-input-btn">Add List Item</button>
                                            <button type="button" class="btn btn-sm btn-outline-danger ms-2 remove-heading-btn">Remove Heading</button>
                                        </div>
                                        @endforeach
                                    </div>

                                    <button type="button" class="btn btn-primary mb-3" id="add-heading-btn" style="background: blue;">Add
                                        Heading</button>
                                </div>
                            </div>
                        </div>

                        <!-- Sidebar -->
                        <div class="col-lg-4">
                            <!-- Package Settings -->
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Package Settings</h5>
                                </div>
                                <div class="card-body">
                                    <!-- Package Tier -->
                                    <div class="mb-3">
                                        <label for="package_tier" class="form-label">Package Tier <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select @error('package_tier') is-invalid @enderror"
                                            id="package_tier" name="package_tier" required>
                                            <option value="">Select Tier</option>
                                            <option value="seed" {{ old('package_tier', $package->package_tier) == 'seed' ? 'selected' : '' }}>
                                                Seed</option>
                                            <option value="growth" {{ old('package_tier', $package->package_tier) == 'growth' ? 'selected' : '' }}>
                                                Growth</option>
                                            <option value="premium" {{ old('package_tier', $package->package_tier) == 'premium' ? 'selected' : '' }}>
                                                Premium</option>
                                        </select>
                                        @error('package_tier')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Sort Order -->
                                    <div class="mb-3">
                                        <label for="sort_order" class="form-label">Sort Order</label>
                                        <input type="number" class="form-control @error('sort_order') is-invalid @enderror"
                                            id="sort_order" name="sort_order" value="{{ old('sort_order', $package->sort_order) }}">
                                        @error('sort_order')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Status -->
                                    <div class="mb-3">
                                        <label for="status" class="form-label">Status</label>
                                        <select class="form-select @error('status') is-invalid @enderror" id="status"
                                            name="status">
                                            <option value="active" {{ old('status', $package->status) == 'active' ? 'selected' : '' }}>Active</option>
                                            <option value="inactive" {{ old('status', $package->status) == 'inactive' ? 'selected' : '' }}>
                                                Inactive</option>
                                        </select>
                                        @error('status')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Badges -->
                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="is_popular"
                                                name="is_popular" value="1"
                                                {{ old('is_popular', $package->is_popular) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="is_popular">
                                                Mark as Popular
                                            </label>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="is_featured"
                                                name="is_featured" value="1"
                                                {{ old('is_featured', $package->is_featured) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="is_featured">
                                                Mark as Featured
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Submit Buttons -->
                            <div class="card">
                                <div class="card-body">
                                    <button type="submit" class="btn btn-primary w-100 mb-2"
                                        style="background-color: blue;">
                                        <i class="bx bx-save me-1"></i>Update Package
                                    </button>
                                    <a href="{{ route('customer-service-packages.index') }}"
                                        class="btn btn-secondary w-100">
                                        <i class="bx bx-x me-1"></i>Cancel
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        let headingCount = {{ $package->featureHeadings->count() }};

        // Add a new heading block
        function addHeading() {
            headingCount++;

            const headingHtml = `
            <div class="heading-block mb-4 border p-3" data-heading-index="${headingCount}">
                <div class="mb-2">
                    <input type="text" class="form-control heading-title" name="headings[${headingCount}][title]" placeholder="Heading Title" required>
                </div>
                <div class="list-inputs-container mb-2">
                    <!-- List inputs for this heading -->
                </div>
                <button type="button" class="btn btn-sm btn-outline-secondary add-list-input-btn">Add List Item</button>
                <button type="button" class="btn btn-sm btn-outline-danger ms-2 remove-heading-btn">Remove Heading</button>
            </div>
        `;

            document.getElementById('headings-container').insertAdjacentHTML('beforeend', headingHtml);
        }

        // Add new list input under a heading
        function addListInput(headingBlock) {
            const headingIndex = headingBlock.getAttribute('data-heading-index');
            const listInputsContainer = headingBlock.querySelector('.list-inputs-container');

            const listInputHtml = `
            <div class="input-group mb-2">
                <input type="text" name="headings[${headingIndex}][items][]" class="form-control" placeholder="List item" required>
                <button type="button" class="btn btn-outline-danger remove-list-input-btn">Remove</button>
            </div>
        `;

            listInputsContainer.insertAdjacentHTML('beforeend', listInputHtml);
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Add heading button
            document.getElementById('add-heading-btn').addEventListener('click', addHeading);

            // Delegate click events inside headings container
            document.getElementById('headings-container').addEventListener('click', function(e) {
                // Add list input button
                if (e.target.classList.contains('add-list-input-btn')) {
                    const headingBlock = e.target.closest('.heading-block');
                    addListInput(headingBlock);
                }

                // Remove list input button
                if (e.target.classList.contains('remove-list-input-btn')) {
                    e.target.closest('.input-group').remove();
                }

                // Remove heading button
                if (e.target.classList.contains('remove-heading-btn')) {
                    e.target.closest('.heading-block').remove();
                }
            });
        });
    </script>
@endpush
