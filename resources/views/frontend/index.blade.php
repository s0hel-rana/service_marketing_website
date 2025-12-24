@extends('frontend.layouts')
@section('title', "Grow Your Brand with GenZ Marketing's Full Digital Marketing Solutions")
@section('metas')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="title" content="Grow Your Brand with GenZ Marketing's Full Digital Marketing Solutions">
    <meta name="description" content="Grow Your Business with LinkedIn Lead Generation, Social Selling, and Digital Marketing! Expert Strategies for Coaches, Consultants, and B2B Success">
    <meta name="keywords" content="LinkedIn Lead Generation Services, Social Selling Experts, Digital Marketing for Business Growth, Customized Marketing Campaigns, Targeted Content Marketing Strategies, Best LinkedIn Marketing Services for Small Businesses,  How to Create Effective Social Selling Campaigns, PR and Communication Services for Startups, Cold Email Marketing Solutions for B2B Companies, Affordable Digital Marketing for Local Businesses, LinkedIn Marketing for Coaches and Consultants, Social Media Management for Brand Growth, Cold Email Campaigns for Lead Generation, Content Writing Services for Digital Branding">
    <meta name="author" content="Dr-Shah Siddiqui ">
    <meta name="copyright" content="Gen Z Marketing">
    <meta name="robots" content="index, follow">
    <meta name="language" content="English">
    <meta name="revisit-after" content="10 days">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="Genz Marketing">
    <meta name="twitter:site" content="https://newsite.genzmarketing.xyz/">
    <meta name="twitter:description" content="Grow Your Business with LinkedIn Lead Generation, Social Selling, and Digital Marketing! Expert Strategies for Coaches, Consultants, and B2B Success">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Grow Your Brand with GenZ Marketing's Full Digital Marketing Solutions">
    <meta property="og:url" content="https://newsite.genzmarketing.xyz/">
    <meta property="og:image" content="">
    <meta property="og:description" content="Grow Your Business with LinkedIn Lead Generation, Social Selling, and Digital Marketing! Expert Strategies for Coaches, Consultants, and B2B Success">
    <link rel="canonical" href="https://newsite.genzmarketing.xyz/">


@endsection
@section('src-console')
<meta name="google-site-verification" content="dMEt3kEWSD5_dBQJpoKWjYv61IvU5pG03zpn5kaq4s0" />
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-SHNP3EDNPR"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-SHNP3EDNPR');
</script>
@endsection
@section('content')
<section class="banner-area home-banner">
        <div class="container">
            <div class="banner-carousel owl-carousel owl-theme">
                @foreach ($sliders as $slider)
                    <div class="banner-item">
                        <div class="row align-items-center">
                            <div class="col-xl-8 col-lg-8 col-md-12">
                                <h1 class="mb-3 banner-title">
                                    {{ $slider->title }}
                                </h1>
                                <div class="description-title">
                                    <p>{{ $slider->sub_title }}</p>
                                </div>

                                <div class="gap-3 mt-3 banner-contact d-flex align-items-center">

                                    <a class="default-btn" href="{{ $slider->button_url }}">{{ $slider->button_text ?? 'Start Going Today' }}</a>
                                    @if($slider->video_url)
                                    <div class="gap-2 video-btn d-flex justify-content-center align-items-center">
                                        <a href="https://www.youtube.com/watch?v={{ $slider->video_url }}"
                                            class="play-now lightbox-image" tabindex="0">
                                            <i class="fas fa-play"></i>
                                        </a>
                                        <span>Watch IT Video</span>
                                    </div>
                                    @endif
                                    <div class="mt-0 ratting-top">
                                         @foreach ($reviews as $review)
                                        <div class="ratting-content">
                                            <a href="{{ $review->review_link }}" target="_blank">
                                                <img src="{{ asset($review->image) }}" alt="google">
                                            </a>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4 col-lg-4 col-md-12">
                                <div class="banner-img">
                                    <img src="{{ asset($slider->image) }}" loading="lazy" alt="banner1">
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="who-are mt-50">
        <div class="container">
            <div class="row align-items-center">
                <div class="mb-4 col-md-6">
                    <div class="who-are-img">
                        <img src="{{ getSettingValue('about_image') ? asset('uploads').'/'.getSettingValue('about_image') : '' }}" alt="who">
                    </div>
                </div>
                <div class="mb-4 col-md-6">
                    <div class="section-heading">
                        <h3 class="sub-title">About Us</h3>
                        <h2 class="section-title">{{ getSettingValue('about_title') }}</h2>
                        <div class="description-title">
                            <p>{!! getSettingValue('content') !!}</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <section class="choose-us">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-9 col-lg-11 col-md-12">
                    <div class="text-center section-heading">
                        <h3 class="sub-title secondary-c">Who we partner with</h3>
                        <h2 class="text-white section-title">{{ getSettingValue('reason_title') }}</h2>
                        <div class="description-title">
                            <p  class="text-white">{{ getSettingValue('reason_content') }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="choose-us-wrapper">
                <div class="row">
                    <div class="mt-4 col-md-6">
                        <div class="choose-box">
                            <div class="count-box">
                                <svg xmlns="http://www.w3.org/2000/svg" width="49" height="58" viewBox="0 0 49 58" fill="none">
                                    <ellipse cx="24.524" cy="28.9095" rx="23" ry="30" transform="rotate(25 24.524 28.9095)" fill="#623fbf"></ellipse>
                                </svg>
                                <span>01</span>
                            </div>
                            <div class="choose-box-content mt-80">
                                <h3>{{ getSettingValue('reason_one_title') }}</h3>
                                <h5 class="mb-3">{{ getSettingValue('reason_one_sub_title') }}</h5>
                                <p class="mb-3">{{ getSettingValue('reason_one_content') }}</p>
                            </div>
                            <div class="choose-box-img text-start">
                                <img src="{{ getSettingValue('one_image') ? asset('uploads').'/'.getSettingValue('one_image') : '' }}" alt="service">
                            </div>

                        </div>
                    </div>
                    <div class="mt-4 col-md-6">
                        <div class="choose-box">
                            <div class="count-box">
                                <svg xmlns="http://www.w3.org/2000/svg" width="49" height="58" viewBox="0 0 49 58" fill="none">
                                    <ellipse cx="24.524" cy="28.9095" rx="23" ry="30" transform="rotate(25 24.524 28.9095)" fill="#623fbf"></ellipse>
                                </svg>
                                <span>02</span>
                            </div>
                            <div class="choose-box-img text-end">
                                <img src="{{ getSettingValue('two_image') ? asset('uploads').'/'.getSettingValue('two_image') : '' }}" alt="service">
                            </div>
                            <div class="mt-3 choose-box-content">
                                <h3>{{ getSettingValue('reason_two_title') }}</h3>
                                <h5 class="mb-3">{{ getSettingValue('reason_two_sub_title') }}</h5>
                                <p class="mb-3">{{ getSettingValue('reason_two_content') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="mt-4 col-md-6">
                        <div class="choose-box">
                            <div class="count-box">
                                <svg xmlns="http://www.w3.org/2000/svg" width="49" height="58" viewBox="0 0 49 58" fill="none">
                                    <ellipse cx="24.524" cy="28.9095" rx="23" ry="30" transform="rotate(25 24.524 28.9095)" fill="#623fbf"></ellipse>
                                </svg>
                                <span>03</span>
                            </div>
                            <div class="choose-box-content mt-80">
                                <h3>{{ getSettingValue('reason_three_title') }}</h3>
                                <h5 class="mb-3">{{ getSettingValue('reason_three_sub_title') }}</h5>
                                <p class="mb-3">{{ getSettingValue('reason_three_content') }}</p>
                            </div>
                            <div class="mt-auto choose-box-img text-start">
                                <img src="{{ getSettingValue('three_image') ? asset('uploads').'/'.getSettingValue('three_image') : '' }}" alt="service">
                            </div>
                        </div>
                    </div>
                    <div class="mt-4 col-md-6">
                        <div class="choose-box">
                            <div class="count-box">
                                <svg xmlns="http://www.w3.org/2000/svg" width="49" height="58" viewBox="0 0 49 58" fill="none">
                                    <ellipse cx="24.524" cy="28.9095" rx="23" ry="30" transform="rotate(25 24.524 28.9095)" fill="#623fbf"></ellipse>
                                </svg>
                                <span>04</span>
                            </div>
                            <div class="choose-box-img text-end">
                                <img src="{{ getSettingValue('four_image') ? asset('uploads').'/'.getSettingValue('four_image') : '' }}" alt="service">
                            </div>
                            <div class="mt-3 choose-box-content">
                                <h3>{{ getSettingValue('reason_four_title') }}</h3>
                                <h5 class="mb-3">{{ getSettingValue('reason_four_sub_title') }}</h5>
                                <p class="mb-3">{{ getSettingValue('reason_four_content') }}</p>

                            </div>

                        </div>
                    </div>
                </div>
                <div class="row justify-content-center">
                    <div class="mt-4 col-md-6 col-sm-12">
                        <div class="choose-box">
                            <div class="count-box">
                                <svg xmlns="http://www.w3.org/2000/svg" width="49" height="58" viewBox="0 0 49 58" fill="none">
                                    <ellipse cx="24.524" cy="28.9095" rx="23" ry="30" transform="rotate(25 24.524 28.9095)" fill="#623fbf"></ellipse>
                                </svg>
                                <span>05</span>
                            </div>
                            <div class="choose-box-img text-end">
                                <img src="{{ getSettingValue('five_image') ? asset('uploads').'/'.getSettingValue('five_image') : '' }}" alt="service">
                            </div>
                            <div class="mt-3 choose-box-content">
                                <h3>{{ getSettingValue('reason_five_title') }}</h3>
                                <h5 class="mb-3">{{ getSettingValue('reason_five_sub_title') }}</h5>
                                <p class="mb-3">{{ getSettingValue('reason_five_content') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <section class="service-area">
        <div class="service-wrapper">
            <div class="container">
                <div class="text-center section-heading">
                    <h3 class="sub-title secondary-c">Services</h3>
                    <h2 class="text-white section-title">{{ getSettingValue('service_title') }}</h2>
                    <div class="description-title">
                        <p class="text-white">{{ getSettingValue('service_content') }}</p>
                    </div>
                </div>
                <div class="position-relative mt-30">
                    <div class="row">
                        @foreach ($services as $key => $service)
                            <div class="col-md-6 ">
                                <a href="{{ route('service.details', $service->slug)}}">
                                    <div class="service-box-wrapper">
                                        <div class="mt-5 service-box">
                                            <div class="count-box">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="49" height="58" viewBox="0 0 49 58" fill="none">
                                                    <ellipse cx="24.524" cy="28.9095" rx="23" ry="30" transform="rotate(25 24.524 28.9095)" fill="#623fbf"></ellipse>
                                                </svg>
                                                <span>{{ $key + 1 }}</span>
                                            </div>
                                            <div class="service-box-content">
                                                <h3 class="service-box-title">{{ $service->title }}</h3>
                                                <h5 class="mb-3">{{ $service->subtitle }}</h5>
                                                <span class="service-box-description">
                                                {!! $service->content !!}</span>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        @endforeach
                        @if ($totalServices > 4)
                            <div class="mt-4 col-md-12">
                                <div class="text-center">
                                    <a class="default-btn" href="{{ route('service') }}">Load More</a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="home-video-wrapper position-relative">
        <div class="container">
            <div class="gap-2 video-btn d-flex justify-content-center align-items-center">
                <img width="100%" height="auto" src="{{ getSettingValue('video_thumbnail') ? asset('uploads').'/'.getSettingValue('video_thumbnail') : '' }}" alt="">
                <a href="https://www.youtube.com/watch?v={{ getSettingValue('video_url') }}"
                    class="play-now lightbox-image position-absolute" tabindex="0">
                    <i class="fas fa-play"></i>
                </a>
            </div>
        </div>
    </section>

    <section class="pt-5 award-box-area">
        <div class="container">
            <div class="text-center section-heading">
                <h3 class="sub-title">Google/Trust Pilot Review</h3>
            </div>
            <div class="mb-5 row">
                @foreach ($reviews as $review)
                    <div class="col-md-4">
                        <div class="award-box">
                            <img src="{{ asset($review->image) }}" alt="award">
                            <a href="{{ $review->review_link }}" target="_blank" class="award-title">{{ $review->review_title }}</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="marquee-wrapper position-relative">
            <div class="marquee-wrapper-linear">
                <ul>
                    @foreach ($partners as $partner)
                        <li>
                            <img src="{{ asset($partner->image) }}" alt="">
                        </li>
                    @endforeach
                </ul>
                <ul>
                    @foreach ($partners as $partner)
                        <li>
                            <img src="{{ asset($partner->image) }}" alt="">
                        </li>
                    @endforeach
                </ul>
            </div>

        </div>
    </section>
    <section class="work-area case-study-one">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-9 col-lg-10 col-md-12">
                    <div class="text-center section-heading">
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
            @if ($totalCaseStudies > 4)
                <div class="text-center">
                    <a class="default-btn" href="{{ route('case-study') }}">See All Cases</a>
                </div>
            @endif

        </div>
    </section>

    <section class="blog-area">
        <div class="container">
            <div class="text-center section-heading">
                <h3 class="sub-title secondary-c">Recent Blog</h3>
                <h2 class="text-white section-title">{{ getSettingValue('blog_title') }}</h2>
            </div>
            <div class="mt-5 blog-row">
                <div class="row">
                    @foreach ($blogs as $blog)
                        <div class="mb-4 col-lg-4 col-md-6 col-sm-6">
                            <div class="blog-item">
                                <div class="blog-img">
                                    <a href="{{ route('blog.details', $blog->slug)}}">
                                        <img src="{{ asset($blog->image) }}" alt="blog">
                                    </a>
                                </div>
                                <div class="blog-description">
                                    <div class="blog-category">
                                        @foreach (explode(',', $blog->tag) as $key => $row)
                                            <a href="javascript:void(0)">{{ $row }}</a>
                                        @endforeach
                                    </div>
                                    <h3 class="blog-description-title">
                                        <a href="{{ route('blog.details', $blog->slug) }}">{{ $blog->title }}</a>
                                    </h3>
                                    <div class="blog-description-time">
                                        <p>{{ $blog->created_at->format('M d, Y') }}<span>&#8226;</span>{{ estimateReadingTime($blog->title) }} min read</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                @if ($totalBlogs > 3)
                    <div class="mt-4 text-center">
                        <a class="default-btn" href="{{ route('blog') }}">See All Blog</a>
                    </div>
                @endif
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
    <section class="team-area">
        <div class="container">
            <div class="section-heading">
                <h3 class="sub-title secondary-c">Our awesome team</h3>
                <h2 class="text-white section-title">{{ getSettingValue('team_title') }}</h2>
            </div>
            <div class="row align-items-center" id="team-container">
                @include('frontend.partials.team_list')
            </div>
        </div>
    </section>
    <section class="discuss-area">
        @include('frontend.partials.discuss_area')
    </section>

@endsection

@push('scripts')
<script>
    $(document).on('click', '.team-pagination .pagination a', function(e) {
        e.preventDefault();

        let page = $(this).attr('href').split('page=')[1];
        fetchTeams(page);
    });

    function fetchTeams(page) {
        $.ajax({
            url: "{{ route('home') }}" + "?page=" + page,
            success: function(data) {
                $('#team-container').html(data);
            }
        });
    }
</script>

@endpush
