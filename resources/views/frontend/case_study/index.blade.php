@extends('frontend.layouts')
@section('content')
<section class="mb-5 banner-area about-banner">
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
                                {{ getSettingValue('case_page_title') }}
                            </li>
                        </ul>
                    </div>
                    <h1 class="banner-title">
                        {{ getSettingValue('case_page_title') }}</h1>
                    <div class="mt-3 description-title">
                        <p>{{ getSettingValue('case_content') }}</p>
                    </div>
                </div>
            </div>

        </div>
    </section>
    <section class="work-area case-study-one mt--5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-9 col-lg-10 col-md-12">
                    <div class="text-center secting-heading">
                        <h3 class="sub-title secondary-c">Our Case Studies</h3>
                        <h2 class="text-white section-title">{{ getSettingValue('case_study_title') }}</h2>
                        <div class="description-title">
                            <p>{{ getSettingValue('case_study_content') }}</p>
                        </div>
                    </div>
                </div>
            </div>


            @php $index = 0; @endphp
            <div class="pt-5 work-wrapper">
                @foreach ($categories as $category)
                    @foreach ($category->casestudies as $casestudy)
                        @php
                            $index++;
                            $isEven = $index % 2 === 0;
                        @endphp

                        {{-- add flex-md-row-reverse when even to swap columns on md+ --}}
                        <div class="row align-items-center {{ $isEven ? 'flex-md-row-reverse' : '' }} mb-4">
                            <div class="col-md-5 {{ $isEven ? 'ps-md-5' : 'pe-md-5' }}">
                                <div class="work-description">
                                    <a href="{{ route('case-study.details', $casestudy->slug) }}">
                                        <div class="item">{{ $category->name }}</div>
                                        <h3 class="work-description-title">{{ $casestudy->title }}</h3>
                                        <div class="pt-3 description-title">
                                            <p>{{ Str::limit($casestudy->intro, 150) }}</p>
                                        </div>
                                    </a>
                                    <a href="{{ route('case-study.details', $casestudy->slug) }}" class="work-details">Check Full Case Study</a>
                                </div>
                            </div>

                            <div class="col-md-7" style="margin-top: 2.5rem">
                                <a href="{{ route('case-study.details', $casestudy->slug) }}" class="work-item">
                                    <div class="work-item-img">
                                        <img src="{{ asset($casestudy->image ?? 'frontend/assets/img/default.png') }}" alt="{{ $casestudy->title }}" class="img-fluid">
                                    </div>
                                    <span class="work-btn-img">Explore</span>
                                </a>
                            </div>
                        </div>
                    @endforeach
                @endforeach
            </div>
            {{-- <div class="text-center">
                <a class="default-btn" href="javascript:void(0)">See All Cases</a>
            </div> --}}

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

                                        <p>“{{ $loop->iteration }}. {{$testimonial->content }}”</p>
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
                                    <img src="{{ asset($testimonial->image ?? 'frontend/assets/img/default.png') }}" alt="{{ $testimonial->name }}">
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
    <section class="discuss-area">
        @include('frontend.partials.discuss_area')
    </section>
@endsection

@push('scripts')
@endpush
