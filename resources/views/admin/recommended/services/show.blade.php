{{-- resources/views/admin/customer-service/show.blade.php --}}

@extends('admin.layouts')

@section('content')
    <div class="page-wrapper">
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h4 class="mb-0 card-title">Customer Service Details</h4>
                                <div>
                                    <a href="{{ route('customer-services.edit', encrypt($customerService->id)) }}"
                                       class="btn btn-sm btn-primary me-2">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <a href="{{ route('customer-services.index') }}"
                                       class="btn btn-sm btn-secondary">
                                        <i class="bi bi-arrow-left"></i> Back to List
                                    </a>
                                </div>
                            </div>
                            <div class="card-body">
                                {{-- Basic Information --}}
                                <div class="mb-4 row">
                                    <div class="col-md-12">
                                        <h5 class="pb-2 mb-3 border-bottom">Basic Information</h5>
                                    </div>
                                    <div class="col-md-6">
                                        <table class="table table-bordered">
                                            <tr>
                                                <th width="35%">Service Type:</th>
                                                <td>
                                                    <span class="badge bg-primary">
                                                        {{ $customerService->customerServiceType->name ?? 'N/A' }}
                                                    </span>
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Title:</th>
                                                <td><strong>{{ $customerService->title }}</strong></td>
                                            </tr>
                                            <tr>
                                                <th>Short Title:</th>
                                                <td>{{ $customerService->short_title ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <th>Slug:</th>
                                                <td><code>{{ $customerService->slug }}</code></td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="col-md-6">
                                        <table class="table table-bordered">
                                            <tr>
                                                <th width="35%">Status:</th>
                                                <td>
                                                    @if($customerService->status == 'active')
                                                        <span class="badge bg-success">Active</span>
                                                    @else
                                                        <span class="badge bg-danger">Inactive</span>
                                                    @endif
                                                </td>
                                            </tr>
                                            <tr>
                                                <th>Views:</th>
                                                <td><span class="badge bg-info">{{ $customerService->views ?? 0 }}</span></td>
                                            </tr>
                                            <tr>
                                                <th>Sort Order:</th>
                                                <td>{{ $customerService->sort_order ?? 0 }}</td>
                                            </tr>
                                            <tr>
                                                <th>Created At:</th>
                                                <td>{{ $customerService->created_at->format('d M Y, h:i A') }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                </div>

                                {{-- Video Link --}}
                                @if($customerService->video_link)
                                    <div class="mb-4 row">
                                        <div class="col-md-12">
                                            <h5 class="pb-2 mb-3 border-bottom">Video</h5>
                                            <div class="ratio ratio-16x9">
                                                @php
                                                    $videoId = '';
                                                    if (preg_match('/youtube\.com\/watch\?v=([^\&\?\/]+)/', $customerService->video_link, $id)) {
                                                        $videoId = $id[1];
                                                    } elseif (preg_match('/youtube\.com\/embed\/([^\&\?\/]+)/', $customerService->video_link, $id)) {
                                                        $videoId = $id[1];
                                                    } elseif (preg_match('/youtu\.be\/([^\&\?\/]+)/', $customerService->video_link, $id)) {
                                                        $videoId = $id[1];
                                                    }
                                                @endphp

                                                @if($videoId)
                                                    <iframe src="https://www.youtube.com/embed/{{ $videoId }}"
                                                            allowfullscreen></iframe>
                                                @else
                                                    <div class="alert alert-info">
                                                        <i class="bi bi-link"></i>
                                                        <a href="{{ $customerService->video_link }}" target="_blank">
                                                            {{ $customerService->video_link }}
                                                        </a>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                {{-- Featured Image Section --}}
                                @if($customerService->hasFeaturedImage())
                                    <div class="mb-4 row">
                                        <div class="col-md-12">
                                            <h5 class="pb-2 mb-3 border-bottom">Featured Image</h5>
                                            <img src="{{ $customerService->featured_image_base64 }}"
                                                 class="border rounded img-fluid"
                                                 alt="Featured Image"
                                                 style="max-height: 400px;">
                                        </div>
                                    </div>
                                @endif

                                {{-- Main Description --}}
                                @if($customerService->main_description)
                                    <div class="mb-4 row">
                                        <div class="col-md-12">
                                            <h5 class="pb-2 mb-3 border-bottom">Main Description</h5>
                                            <div class="p-3 border rounded content-area bg-light">
                                                {!! $customerService->main_description !!}
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                {{-- Banner Image Section --}}
                                @if($customerService->hasBannerImage())
                                    <div class="mb-4 row">
                                        <div class="col-md-12">
                                            <h5 class="pb-2 mb-3 border-bottom">Banner Image</h5>
                                            <img src="{{ $customerService->banner_image_base64 }}"
                                                 class="border rounded img-fluid"
                                                 alt="Banner Image"
                                                 style="max-height: 400px;">
                                        </div>
                                    </div>
                                @endif

                                {{-- Banner Description --}}
                                @if($customerService->banner_description)
                                    <div class="mb-4 row">
                                        <div class="col-md-12">
                                            <h5 class="pb-2 mb-3 border-bottom">Banner Description</h5>
                                            <div class="p-3 border rounded content-area bg-light">
                                                {!! $customerService->banner_description !!}
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                {{-- Last Image Section --}}
                                @if($customerService->hasLastImage())
                                    <div class="mb-4 row">
                                        <div class="col-md-12">
                                            <h5 class="pb-2 mb-3 border-bottom">Last Image</h5>
                                            <img src="{{ $customerService->last_image_base64 }}"
                                                 class="border rounded img-fluid"
                                                 alt="Last Image"
                                                 style="max-height: 400px;">
                                        </div>
                                    </div>
                                @endif

                                {{-- Action Buttons --}}
                                <div class="mt-4 row">
                                    <div class="col-md-12">
                                        <div class="d-flex justify-content-between">
                                            <a href="{{ route('customer-services.index') }}"
                                               class="btn btn-secondary">
                                                <i class="bi bi-arrow-left"></i> Back to List
                                            </a>
                                            <div>
                                                <a href="{{ route('customer-services.edit', encrypt($customerService->id)) }}"
                                                   class="btn btn-primary">
                                                    <i class="bi bi-pencil-square"></i> Edit Service
                                                </a>
                                                <form action="{{ route('customer-services.destroy', encrypt($customerService->id)) }}"
                                                      method="POST"
                                                      class="d-inline"
                                                      onsubmit="return confirm('Are you sure you want to delete this service?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger bg-danger">
                                                        <i class="bi bi-trash"></i> Delete Service
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('style')
    <style>
        .content-area {
            min-height: 100px;
            line-height: 1.6;
        }

        .content-area img {
            max-width: 100%;
            height: auto;
            margin: 10px 0;
        }

        .content-area table {
            width: 100%;
            margin: 15px 0;
        }

        .content-area table td,
        .content-area table th {
            border: 1px solid #ddd;
            padding: 8px;
        }

        .content-area blockquote {
            border-left: 4px solid #007bff;
            padding-left: 15px;
            margin: 15px 0;
            color: #666;
        }

        .content-area pre {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            overflow-x: auto;
        }
    </style>
@endpush
