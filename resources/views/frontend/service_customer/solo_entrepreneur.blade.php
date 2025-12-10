@extends('frontend.layouts')
@section('content')
@if($customerService->service)
    <section class="banner-area partner-banner-details">
        <div class="container">
            <div class="row justify-content-center">
                <div class="mb-4 text-center col-xl-9 col-lg-12 col-md-12">
                    <div class="breadcrum-two ">
                        <ul>
                            <li>
                                <a href="{{ route('home') }}">Home</a>
                            </li>
                            <li>
                                <i class="fa fa-chevron-right"></i>
                            </li>
                            <li>
                                <a href="{{ route('service-customers') }}"> {{ getSettingValue('service_page_by_customer_title') }}</a>
                            </li>
                            <li>
                                <i class="fa fa-chevron-right"></i>
                            </li>
                            <li>
                                {{ \Illuminate\Support\Str::words($customerService->name ?? '', 3, '...') }}
                            </li>
                        </ul>
                    </div>
                    <h1 class="banner-title">
                        {{ getSettingValue('service_page_by_customer_title') }}</h1>
                    <div class="mt-3 description-title">
                        <p>{{ getSettingValue('service_page_by_customer_content') }}</p>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <section class="partner-area">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-9 col-lg-10 col-md-12">
                    <div class="secting-heading text-center">
                        <h3 class="sub-title secondary-c">{{ $customerService->service->title }}</h3>
                        <h2 class="section-title text-white">{{ $customerService->service->short_title }}</h2>

                    </div>
                </div>

            </div>
            <div class="row justify-content-center text-center">
                <div class="col-md-9">
                    <div class="partner-de-img position-relative">
                        <img src="{{ asset($customerService->service->featured_image) }}" alt="partner">
                        <a href="https://www.youtube.com/watch?v={{ $customerService->service->video_link }}" class="play-now">
                            <i class="fas fa-play"></i>
                         </a>
                    </div>
                    <div class="partner-box-content mt-50">
                        <h3 class="text-white">{{ $customerService->service->main_title }}</h3>
                        <h5 class=" text-white mb-3">{{ $customerService->service->main_sub_title }}</h5>
                        <p class=" text-white mb-3">{{ $customerService->service->main_description }}</p>
                    </div>
                </div>

            </div>

        </div>
    </section>
    <section class="partner-dettails">
        <div class="partner-f-img">
            <img src="{{ asset($customerService->service->banner_image) }}" alt="partner">
        </div>
        <div class="container">
            <div class="partner-box-content text-center mt-50">
                <h5 class=" mb-3">{{ $customerService->service->banner_content }}</h5>
            </div>
            <div class="row justify-content-center text-center">
                <div class="col-md-11">
                    <div class="partner-box-details">
                        <div class="row">
                            <div class="col-md-4  mt-3">
                                <div class="partner-box-details-c ">
                                    <img src="{{ asset($customerService->service->icon1_image) }}" alt="partner_icon">
                                    <p class="mt-2">{{ $customerService->service->content1 }}</p>
                                </div>

                            </div>
                            <div class="col-md-4  mt-3">
                                <div class="partner-box-details-c ">
                                    <img src="{{ asset($customerService->service->icon2_image) }}" alt="partner_icon">
                                    <p class="mt-2">{{ $customerService->service->content2 }}</p>
                                </div>

                            </div>
                            <div class="col-md-4  mt-3">
                                <div class="partner-box-details-c ">
                                    <img src="{{ asset($customerService->service->icon3_image) }}" alt="partner_icon">
                                    <p class="mt-2">{{ $customerService->service->content3 }}</p>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
    <section class="partner-process mt-50">
        <div class="container">
            <div class="partner-box-content ">
                <h3>{{ $customerService->service->banner_title }}</h3>
                <h5 class="mb-3">{{ $customerService->service->banner_sub_title }}</h5>
                <p class="mb-3">{{ $customerService->service->banner_description }}</p>
            </div>
            <div class="partner-process-img  mt-4">
                <img src="{{ asset($customerService->service->last_image) }}" alt="partner4">
            </div>
        </div>
    </section>
    <section class="pt-5 pb-5 package-area">
        <div class="container">
            <div class="col-md-12">
                <div class="text-center secting-heading">
                    <h3 class="sub-title">Package</h3>
                    <h2 class="section-title">Pick the perfect plan
                    </h2>
                </div>
            </div>
            <div class="packger-wrapper">
                <div class="mb-3 package-heading">
                    <h3 class="mb-1">Customer Type</h3>
                    <h6>
                        {{ $customerService->name }}
                    </h6>
                </div>
                <div class="package-single">
                    <div class="pakage-img">
                        <img src="{{ asset($customerService->service->package_image) }}" alt="package">
                    </div>
                    <div class="package-des">
                        <div class="package-des-heading mt-4 mb-">
                            <h5>{{ $customerService->service->package_title }}</h5>
                            <p>{!! $customerService->service->package_description !!}</p>
                        </div>
                        <div class="row">
                            @if ($customerService->packages && $customerService->packages->count() > 0)
                                @foreach ($customerService->packages as $package)
                                    <div class="mt-4 col-md-6">
                                        <div class="package-item">
                                            <div class="package-icon">
                                                @if ($package->icon)
                                                    <img src="{{ asset($package->icon) }}" alt="{{ $package->name }}">
                                                @else
                                                    <img src="{{ asset('frontend/assets/img/case/flag.png') }}"
                                                        alt="">
                                                @endif
                                            </div>

                                            {{-- Display first feature heading title only --}}
                                            @if ($package->featureHeadings && $package->featureHeadings->count() > 0)
                                                <button class="default-btn">
                                                    {{ $package->featureHeadings->first()->title }}
                                                </button>
                                            @else
                                                <button class="default-btn">
                                                    {{ $package->name }}
                                                </button>
                                            @endif

                                            {{-- Display package tier --}}
                                            <button class="default-btn default-outline">
                                                {{ $package->package_tier ?? 'Standard' }}
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            @else
                                <div class="col-12">
                                    <p class="text-center text-muted">No packages available at the moment.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonial Section Begin -->
    <section class="testimonial">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 ">
                    <div class="text-center secting-heading">
                        <h3 class="sub-title">Testimonials</h3>
                        <h2 class="section-title">{{ getSettingValue('testimonial_title') }}</h2>
                    </div>
                </div>
            </div>

            {{-- Testimonial Content --}}
            <div class="row">
                <div class="col-lg-12">
                    <div class="testimonial__carousel">
                        @foreach ($testimonials as $testimonial)
                            <div class="testimonial__item">
                                <div class="row d-flex justify-content-center">
                                    <div class="col-xl-9 col-lg-10">
                                        {{-- Video button if testimonial has video_url --}}
                                        @if (!empty($testimonial->video_url))
                                            <div class="mb-3 video-btn">
                                                <a href="{{ $testimonial->video_url }}" class="play-now lightbox-image">
                                                    <i class="fas fa-play"></i>
                                                </a>
                                            </div>
                                        @endif

                                        <p>“{{ $loop->iteration }}. {{ $testimonial->content }}”</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Testimonial Clients --}}
            <div class="row d-flex justify-content-center">
                <div class="col-xl-6 col-lg-8 col-md-7 col-sm-10">
                    <div class="testimonial__client">
                        @foreach ($testimonials as $testimonial)
                            <div class="testimonial__client__item {{ $loop->first ? 'add' : '' }}">
                                <div class="testimonial__client__pic">
                                    <img src="{{ asset($testimonial->image ?? 'frontend/assets/img/default.png') }}"
                                        alt="{{ $testimonial->name }}">
                                </div>
                                <div class="testimonial__client__text">
                                    <h5>{{ $testimonial->name }}</h5>
                                    <span>{{ $testimonial->designation }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- discuss Section End -->
    <section class="discuss-area">
        @include('frontend.partials.discuss_area_second', ['row' => $customerService->service ?? new \App\Models\CustomerService()])
    </section>
@else
<section class="banner-area partner-banner-details">
        <div class="container">

<center><h1>No Data available</h1></center>
            </div>
        </section>
@endif
@endsection

@push('scripts')

@endpush
