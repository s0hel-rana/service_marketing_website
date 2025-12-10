@extends('admin.layouts')

@section('content')
<div class="page-wrapper">
    <div class="page-content">

        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="overflow-hidden border-0 shadow-sm card rounded-4">
                    <div class="text-white card-header bg-primary d-flex align-items-center justify-content-between">
                        <h5 class="mb-0">
                            <i class="bx bx-detail me-1"></i>
                            @if ($data->type == 'project_budget')
                                Project Request Inquiry
                            @else
                                Client Request Inquiry
                            @endif
                        </h5>
                        @if ($data->type == 'project_budget')
                            <a href="{{ route('project_request') }}" class="btn btn-light btn-sm">
                                <i class="bx bx-arrow-back"></i> Back
                            </a>
                        @else
                            <a href="{{ route('project_request_client') }}" class="btn btn-light btn-sm">
                                <i class="bx bx-arrow-back"></i> Back
                            </a>
                        @endif
                    </div>

                    <div class="p-4 card-body">

                        {{-- Project Info --}}
                        @if($data->item)
                        <div class="mb-4 overflow-hidden border rounded-3 bg-light">
                            <div class="row g-0 align-items-center">
                                @if ($data->item->image)
                                    <div class="col-md-4"><strong>Project Image:</strong>
                                        <img src="{{ asset($data->item->image ?? 'Image') }}"
                                            class="img-fluid rounded-start" alt="Project Image">
                                    </div>
                                @endif
                                @if ($data->item->details_image)
                                    <div class="p-1 col-md-4"><strong>Details Image:</strong>
                                        <img src="{{ asset($data->item->details_image ?? 'Image') }}"
                                            class="img-fluid rounded-start" alt="Project Image">
                                    </div>
                                @endif
                                <div class="col-md-8">
                                    <div class="p-3">
                                        <h5 class="mb-1 fw-bold"><strong>Project Title:</strong>{{ $data->item->title ?? $data->item->name ?? 'N/A' }}</h5>
                                        <p class="mb-1 text-muted">
                                            <strong>Category:</strong>
                                            {{ $data->item->category->name ?? 'N/A' }}
                                        </p>
                                        <p class="mb-0">
                                            <strong>Section:</strong> {{ class_basename($data->item_type) }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endif

                        {{-- Request Info --}}
                        <h6 class="mb-3 text-uppercase text-muted">Client Information</h6>
                        <ul class="mb-4 list-group list-group-flush">
                            <li class="list-group-item"><strong>Name:</strong> {{ $data->name }}</li>
                            <li class="list-group-item"><strong>Email:</strong> {{ $data->email }}</li>
                            <li class="list-group-item"><strong>Phone:</strong> {{ $data->phone }}</li>
                            @if($data->linkedin)
                            <li class="list-group-item">
                                <strong>LinkedIn:</strong>
                                <a href="{{ $data->linkedin }}" target="_blank">{{ $data->linkedin }}</a>
                            </li>
                            @endif
                            @if($data->website)
                            <li class="list-group-item">
                                <strong>Website:</strong>
                                <a href="{{ $data->website }}" target="_blank">{{ $data->website }}</a>
                            </li>
                            @endif
                            <li class="list-group-item"><strong>Budget:</strong> {{ $data->budget }}</li>
                        </ul>

                        <h6 class="mb-3 text-uppercase text-muted">Message</h6>
                        <div class="p-3 mb-4 border rounded-3 bg-light">
                            <p class="mb-0">{{ $data->message }}</p>
                        </div>

                        <div class="text-end">
                            <span class="text-secondary small">
                                Submitted on {{ $data->created_at->format('d M Y, h:i A') }}
                            </span>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
