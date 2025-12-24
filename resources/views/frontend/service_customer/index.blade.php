@extends('frontend.layouts')
@section('content')

<section class="mb-5 banner-area partner-banner">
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
                                  {{ getSettingValue('service_page_by_customer_title') }}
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
    <section class="case-win-area">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-9 col-lg-10 col-md-12">
                    <div class="section-heading">
                        <h3 class="sub-title">Partners Outcomes</h3>
                        <h2 class="section-title">{{ getSettingValue('partner_outcome_title') }}</h2>
                    </div>
                </div>
            </div>
            <div class="pt-5 pb-5 case-win-slider owl-carousel">
                @foreach ($partnerOvercomes as $partnerOvercome )
                    <a href="javascript:void(0);" class="case-win-item">
                    <div class="row align-items-center">
                        <div class="col-lg-6 col-md-6">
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
                        <div class="offset-lg-1 col-lg-5 col-md-6">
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
                            <div class="col-xl-5 col-lg-6 {{ $isEven ? 'ps-md-5' : 'pe-md-5' }}">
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

                            <div class="col-xl-7 col-lg-6" style="margin-top: 2.5rem">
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
            <div class="text-center">
                <a class="default-btn" href="{{ route('case-study') }}">See All Cases</a>
            </div>
        </div>
    </section>

    <section class="choose-us">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-9 col-lg-11 col-md-12">
                    <div class="text-center section-heading">
                        <h3 class="text-white sub-title secondary">Why Choose Us</h3>
                        <h2 class="text-white section-title">{{ getSettingValue('service_reason_title') }}</h2>
                        <div class="description-title">
                            <p  class="text-white">{{ getSettingValue('service_reason_content') }}</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="choose-us-wrapper">
                <div class="row">
                    <div class="mt-5 col-md-6">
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
                    <div class="mt-5 col-md-6">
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
                    <div class="mt-5 col-md-6">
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
                    <div class="mt-5 col-md-6">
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
        @include('frontend.partials.discuss_area')
    </section>

@endsection

@push('scripts')
    @include('frontend.partials.budget_booking_js')
@endpush

