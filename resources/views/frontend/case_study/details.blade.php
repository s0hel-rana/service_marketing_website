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
                                <a href="{{ route('case-study') }}">Case Studies</a>
                            </li>
                            <li>
                                <i class="fa fa-chevron-right"></i>
                            </li>
                            <li>
                                {{ getSettingValue('case_details_title') }}
                            </li>
                        </ul>
                    </div>
                    <h1 class="banner-title">
                        {{ getSettingValue('case_details_title') }}</h1>
                    <div class="mt-3 description-title">
                        <p>{{ getSettingValue('case_details_content') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="case-d-area mt--5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-9 col-lg-10 col-md-12">
                    <div class="section-heading">
                        {{-- <h3 class="sub-title">Case</h3> --}}
                        <h2 class="text-center text-white section-title">{{ $caseStudy->title }}</h2>
                    </div>
                </div>

            </div>
            <div class="mt-5 text-center row justify-content-center">
                <div class="col-md-9">
                    <div class="case-de-img position-relative">
                        <img src="{{ asset($caseStudy->details_image) }}" loading="lazy" alt="partner">
                        @if ($caseStudy->video_url)
                            <a href="https://www.youtube.com/watch?v={{ $caseStudy->video_url }}" class="play-now">
                                <i class="fas fa-play"></i>
                            </a>
                        @endif
                    </div>
                    <div class="case-box-content mt-50">
                        <span class="text-white">{!! $caseStudy->content !!}</span>
                    </div>
                </div>

            </div>

        </div>
    </section>
    <section class="mt-5 case-dettails-two">
        <div class="container">
            <div class="text-center row justify-content-center">
                <div class="col-xl-9 col-lg-10 col-md-12">
                    <div class="section-heading">
                        <h3 class="sub-title">Achievements and Timeline</h3>
                        <h2 class="section-title">We're not just about design</h2>
                        <div class="description-title">
                            <p>We're your partners in crafting digital experiences that blend innovation with functionality</p>
                        </div>
                    </div>
                </div>

            </div>
            <div class="mt-3 mb-5 text-center row justify-content-center">
                @foreach ($caseStudy->achievements as $achievement)
                    <div class="mb-3 col-md-3">
                        <div class="case-icon-desc">
                            <div class="case-icon">
                                <img src="{{ asset($achievement->image) }}" loading="lazy" alt="google">
                            </div>
                            <h3>{{ $achievement->rating }}</h3>
                            <p>{{ $achievement->description }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    <section class="timeline-area ">
        <div class="container">
            <div class="timeline-container">
                <!-- Sticky Progress Bar -->
                <div class="timeline-bar">
                <div class="timeline-progress" id="progress"></div>
                </div>
                <!-- Timeline Items -->
                <div class="timeline-items">
                    @foreach ($caseStudy->milestones as $milestone)
                        <div class="timeline-item" data-week="1">
                            <div class="timeline-content">
                                <span class="week-label">{{ $milestone->period_type }}</span>
                                <h3>{{ $milestone->milestone_title }}</h3>
                                <p>{{ $milestone->milestone_description }}</p>
                                <div class="tasks">
                                    @foreach (explode(',', $milestone->task) as $row)
                                        <span class="task-pill">{{ trim($row) }}</span>
                                    @endforeach
                                </div>
                            </div>
                            <div class="timeline-icon">
                                <img src="{{ asset($milestone->image) }}" loading="lazy" alt="icon">
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    <section class="py-5 single-testimonal-area mt-50">
        <div class="container">
            <div class="row justify-content-center align-items-center">
                <div class="mb-3 col-md-10">
                    <div class="single-testimonal">
                        <div class="single-testimonal-img">
                            <img src="{{ asset($caseStudy->testimonial ? $caseStudy->testimonial->image : '') }}" alt="">
                        </div>
                        <div class="single-testimonal-wrapper">
                            <div class="single-testimonal-content">
                                <div class="single-top-tes">
                                    <p>
                                        <i class="fa-solid fa-quote-left"></i>
                                        {!! $caseStudy->testimonial ? $caseStudy->testimonial->content : '' !!}
                                    </p>
                                </div>
                                <div class="single-bottom-tes">
                                    <div class="single-profile">
                                        <h5 class="single-name">
                                            {{ $caseStudy->testimonial ? $caseStudy->testimonial->name : '' }}
                                        </h5>
                                        <p>{{ $caseStudy->testimonial ? $caseStudy->testimonial->designation : '' }}</p>
                                    </div>
                                   <div class="company-logo">
                                    <img src="{{ asset($caseStudy->testimonial ? $caseStudy->testimonial->company_logo : '') }}" alt="company_logo">
                                   </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="mt-5 mb-5 case-win-area">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-9 col-lg-10 col-md-12">
                    <div class="section-heading">
                        <h3 class="sub-title">About Us</h3>
                        <h2 class="section-title">We're not just about design</h2>
                    </div>
                </div>
            </div>
            <div class="case-win-slider owl-carousel">
                @foreach ($partnerOvercomes as $partnerOvercome )
                    <a href="javascript:void(0);" class="case-win-item">
                    <div class="row align-items-center">
                        <div class="col-lg-5 col-md-6">
                            <div class="work-description">
                                <div class="item">
                                    {{ $partnerOvercome->company }}
                                </div>
                                <h3>
                                    {{ $partnerOvercome->title }}
                                </h3>
                                <div class="pt-3 description-title">
                                    <p>{!! Str::limit($partnerOvercome->description, 120) !!}</p>
                                </div>
                                <div class="case-project d-xs-block d-flex gap-sm-3 gap-md-3 gap-lg-5 w-100">
                                    <div class="case-project-item">
                                        <p>Country</p>
                                        <h5>{{ $partnerOvercome->country }}</h5>
                                    </div>
                                    <div class="case-project-item">
                                        <p>{{ $partnerOvercome->line1 }}</p>
                                        <h5>{{ $partnerOvercome->line1_percent }}</h5>
                                    </div>
                                    <div class="case-project-item">
                                        <p>{{ $partnerOvercome->line2 }}</p>
                                        <h5>{{ $partnerOvercome->line2_percent }}</h5>
                                    </div>
                                </div>
                                <div class="case-profile ">
                                    <div class="case-profile-con">
                                        @if ($partnerOvercome->testimonial)
                                            <img src="{{ asset($partnerOvercome->testimonial ? $partnerOvercome->testimonial->image : '') }}" alt="profile">
                                        @endif
                                        <div class="case-profile-his">
                                            <h6>{{ $partnerOvercome->testimonial ? $partnerOvercome->testimonial->name : '' }}</h6>
                                            <p>{{ $partnerOvercome->testimonial ? $partnerOvercome->testimonial->designation : '' }}</p>
                                        </div>
                                    </div>
                                    <div class="case-icon">
                                        <i class="fas fa-arrow-right"></i>
                                    </div>
                                </div>
                          </div>
                        </div>
                        <div class="offset-lg-2 col-lg-5 col-md-6">
                            <div class="case-win-img">
                                <img src="{{ asset($partnerOvercome->image) }}" alt="case">
                            </div>
                        </div>
                    </div>

                </a>
                @endforeach
            </div>
        </div>
    </section>

       <!-- Testimonial Section Begin -->
    <section class="testimonial">
        <div class="container">
            <div class="row">
                <div class="col-lg-12 ">
                    <div class="text-center section-heading">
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
    <!-- Testimonial Section End -->
     <section class="faq-area">
        <div class="container">
            <div class="text-center section-heading">
                <h3 class="sub-title">Find Answers</h3>
                <h2 class="section-title">{{ getSettingValue('faq_title') }}</h2>
            </div>
            <div class="mt-5 faq-warpper">
                <div class="row justify-content-center">
                    <div class="col-xl-9 col-lg-11 col-md-12">
                        <div class="accordion" id="accordionExample">
                            @foreach ($faqs as $faq )
                                @php
                                    $collapseId = 'collapse' . $loop->index;
                                    $headingId = 'heading' . $loop->index;
                                @endphp
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="{{ $headingId }}">
                                        <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#{{ $collapseId }}"
                                            aria-expanded="{{ $loop->first ? 'true' : 'false' }}"
                                            aria-controls="{{ $collapseId }}">
                                            {{ $faq->question }}
                                        </button>
                                    </h2>
                                    <div id="{{ $collapseId }}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}"
                                        aria-labelledby="{{ $headingId }}"
                                        data-bs-parent="#accordionExample">
                                        <div class="accordion-body">
                                            <p>{!! $faq->answer !!}</p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="discuss-area">
        @include('frontend.partials.discuss_area_second', ['row' => $caseStudy ?? new \App\Models\CaseStudy()])
    </section>
@endsection

@push('scripts')
@endpush
