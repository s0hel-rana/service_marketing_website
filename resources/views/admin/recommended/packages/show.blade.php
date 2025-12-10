@extends('admin.layouts')

@section('content')
<div class="page-wrapper">
    <div class="page-content">
        <!--breadcrumb-->
        <div class="mb-3 page-breadcrumb d-none d-sm-flex align-items-center">
            <div class="breadcrumb-title pe-3">Package Details</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="p-0 mb-0 breadcrumb">
                        <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-home-alt"></i></a></li>
                        <li class="breadcrumb-item"><a href="{{ route('customer-service-packages.index') }}">Packages</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $package->name }}</li>
                    </ol>
                </nav>
            </div>
            <div class="ms-auto">
                <a href="{{ route('customer-service-packages.index') }}" class="btn btn-secondary">
                    <i class="bx bx-arrow-back me-1"></i>Back to Packages
                </a>
                <a href="{{ route('customer-service-packages.edit', $package->id) }}" class="btn btn-primary">
                    <i class="bx bx-edit me-1"></i>Edit Package
                </a>
            </div>
        </div>
        <!--end breadcrumb-->

        <div class="row">
            <!-- Package Information -->
            <div class="col-lg-8">
                <div class="card">
                    @php
                        $colors = [
                            'seed' => 'info',
                            'growth' => 'primary',
                            'premium' => 'success'
                        ];
                        $color = $colors[$package->package_tier] ?? 'secondary';
                    @endphp
                    <div class="card-header bg-{{ $color }} text-white">
                        <h4 class="mb-0">
                            {{ $package->name }}
                            <span class="badge bg-light text-dark ms-2">{{ strtoupper($package->package_tier) }}</span>
                        </h4>
                    </div>
                    <div class="card-body">
                        <!-- Service Type -->
                        <div class="mb-4">
                            <h6 class="mb-2 text-muted">Service Type</h6>
                            <p class="fs-5">{{ $package->serviceType ? $package->serviceType->name : '-' }}</p>
                        </div>

                        <!-- Package Features -->
                        <div class="features-section">
                            <h5 class="mb-4">Package Features</h5>

                            @if($package->featureHeadings && $package->featureHeadings->count() > 0)
                                @foreach($package->featureHeadings as $heading)
                                <div class="mb-4">
                                    <h6 class="fw-bold text-{{ $color }} mb-3">
                                        {{ $heading->title }}
                                    </h6>

                                    @if($heading->featureItems && $heading->featureItems->count() > 0)
                                    <div class="list-group list-group-flush">
                                        @foreach($heading->featureItems as $item)
                                        <div class="list-group-item d-flex align-items-start">
                                            <div class="flex-shrink-0">
                                                <i class="bx bx-check-circle text-success fs-4"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <div>{{ $item->name }}</div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                    @else
                                        <p class="text-muted ms-3">No items in this heading.</p>
                                    @endif
                                </div>
                                @endforeach
                            @else
                                <p class="text-muted">No features added yet.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <!-- Package Summary -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0 card-title">Package Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="text-muted small">Package Tier</label>
                            <div>
                                <span class="badge bg-{{ $color }} fs-6">
                                    {{ strtoupper($package->package_tier) }}
                                </span>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="text-muted small">Status</label>
                            <div>
                                <span class="badge bg-{{ $package->status == 'active' ? 'success' : 'secondary' }} fs-6">
                                    {{ ucfirst($package->status) }}
                                </span>
                            </div>
                        </div>

                        @if($package->is_popular || $package->is_featured)
                        <div class="mb-3">
                            <label class="text-muted small">Badges</label>
                            <div>
                                @if($package->is_popular)
                                    <span class="badge bg-success me-1">Popular</span>
                                @endif
                                @if($package->is_featured)
                                    <span class="badge bg-warning text-dark">Featured</span>
                                @endif
                            </div>
                        </div>
                        @endif

                        <div class="mb-3">
                            <label class="text-muted small">Sort Order</label>
                            <div class="fs-5 fw-bold">{{ $package->sort_order }}</div>
                        </div>

                        <div class="mb-3">
                            <label class="text-muted small">Total Headings</label>
                            <div class="fs-4 fw-bold">{{ $package->featureHeadings->count() }}</div>
                        </div>

                        <div class="mb-3">
                            <label class="text-muted small">Created</label>
                            <div>{{ $package->created_at->format('d M Y') }}</div>
                        </div>

                        <div class="mb-3">
                            <label class="text-muted small">Last Updated</label>
                            <div>{{ $package->updated_at->format('d M Y') }}</div>
                        </div>
                    </div>
                </div>

                <!-- Actions -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0 card-title">Actions</h5>
                    </div>
                    <div class="card-body">
                        <a href="{{ route('customer-service-packages.edit', $package->id) }}"
                           class="mb-2 btn btn-primary w-100">
                            <i class="bx bx-edit me-1"></i>Edit Package
                        </a>

                        <button type="button" class="mb-2 btn btn-success bg-success w-100" id="select-package-btn">
                            <i class="bx bx-check-circle me-1"></i>Select This Package
                        </button>

                        <form action="{{ route('customer-service-packages.destroy', $package->id) }}"
                              method="POST" id="delete-form">
                            @csrf
                            @method('DELETE')
                            <button type="button" class="btn btn-danger bg-danger w-100" id="delete-btn">
                                <i class="bx bx-trash me-1"></i>Delete Package
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Select package
    $('#select-package-btn').on('click', function() {
        var packageId = '{{ $package->id }}';
        var packageName = '{{ $package->name }}';
        var packageTier = '{{ $package->package_tier }}';

        // Store in sessionStorage
        sessionStorage.setItem('selected_package_id', packageId);
        sessionStorage.setItem('selected_package_name', packageName);
        sessionStorage.setItem('selected_package_tier', packageTier);

        Swal.fire({
            icon: 'success',
            title: 'Package Selected!',
            text: '"' + packageName + '" has been selected',
            timer: 2000,
            showConfirmButton: false
        });
    });

    // Delete package
    $('#delete-btn').on('click', function(e) {
        e.preventDefault();

        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $('#delete-form').submit();
            }
        });
    });
});
</script>
@endpush
