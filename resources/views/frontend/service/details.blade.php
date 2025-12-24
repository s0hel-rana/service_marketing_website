@extends('frontend.layouts')
@section('content')
<section class="mb-5 banner-area package-banner">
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
                                 <a href="{{ route('service') }}">{{ getSettingValue('service_page_title') }}</a>
                             </li>
                             <li>
                                 <i class="fa fa-chevron-right"></i>
                             </li>
                              <li>
                                 {{ \Illuminate\Support\Str::words($service_detail->title ?? '', 3, '...') }}
                             </li>
                         </ul>
                     </div>
                     <h1 class="banner-title">
                         {{ $service_detail->title ?? '' }}</h1>
                     <div class="mt-3 description-title">
                         <p>{{ getSettingValue('service_details_content') }}</p>
                     </div>
                 </div>
             </div>
         </div>
     </section>
    <section class="banner-area portfolio-banner mt--5">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="section-heading">
                        <h2 class="section-title">{{ $service_detail->title ?? '' }}</h2>
                    </div>

                </div>
                <div class="col-md-12 text-end">
                    <ul class="case-study-info-list">
                        <li>
                            <h6 class="case-study-title">{{ $service_detail->outcome ? $service_detail->outcome->country : '' }}</h6>
                            <span class="case-study-value">Country</span>
                        </li>
                        <li>
                            <h6 class="case-study-title">{{ $service_detail->outcome ? $service_detail->outcome->line1_percent : '' }}</h6>
                            <span class="case-study-value">{{ $service_detail->outcome ? $service_detail->outcome->line1 : '' }}</span>
                        </li>
                        <li>
                            <h6 class="case-study-title">{{ $service_detail->outcome ? $service_detail->outcome->line2_percent : '' }}</h6>
                            <span class="case-study-value">{{ $service_detail->outcome ? $service_detail->outcome->line2 : '' }}</span>
                        </li>
                   </ul>
                </div>

            </div>


        </div>
        <div class="portfolio-area-details">
            <div class="porfolio-d-img pt-50">
                <img class="w-100" src="{{ asset($service_detail->details_image) }}" loading="lazy" alt="Image">
            </div>
            <div class="home-video-wrapper ">
                <div class="container">
                    <div class="gap-2 video-btn d-flex justify-content-center align-items-center">
                        <img width="100%" height="auto" src="{{ asset('frontend') }}/assets/img/videoframe_30887.png" alt="">
                        <a href="https://www.youtube.com/watch?v={{ $service_detail->video_url }}"
                            class="play-now lightbox-image" tabindex="0">
                            <i class="fas fa-play"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="project-overview">
        <div class="container">
            <div class="project-wrapper">
                @foreach($service_detail->overviews as $index => $overview)
                    <div class="row align-items-center {{ $index % 2 == 1 ? '' : '' }}" id="level{{ $index + 1 }}">
                        @if($index % 2 == 0)
                            <div class="mb-4 col-md-7">
                                <div class="project-item">
                                    <div class="project-header">
                                        <div class="count-box">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="49" height="58" viewBox="0 0 49 58" fill="none">
                                                <ellipse cx="24.524" cy="28.9095" rx="23" ry="30" transform="rotate(25 24.524 28.9095)" fill="#7755FF"></ellipse>
                                            </svg>
                                            <span>{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                        </div>
                                        <h3 class="project-counter-title">{{ $overview->title ?? 'Project Overview' }}</h3>
                                    </div>
                                    <div class="mt-3 project-body">
                                        <p>{{ $overview->content }}</p>

                                        @if($overview->points)
                                            <ul class="mt-3">
                                                @foreach($overview->points as $point)
                                                    <li>
                                                        <span class="icon">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="23" height="22" viewBox="0 0 23 22" fill="none">
                                                                <path d="M7.93859 8.01803C9.27815 6.78345 10.3135 5.2156 11.215 3.1635C12.0107 5.31251 13.0474 6.99663 14.4008 8.35638C15.6601 9.62168 17.1557 10.5671 18.8949 11.3514C16.7094 12.076 15.0657 12.925 13.7685 14.1363C12.5363 15.2869 11.6707 16.7145 10.9173 18.5237C10.2131 16.4621 9.42382 14.8606 8.24589 13.5835C7.06596 12.3042 5.55178 11.4074 3.51361 10.6388C5.2526 9.97094 6.70315 9.15665 7.93859 8.01803Z" stroke="#7755FF" stroke-width="2"></path>
                                                            </svg>
                                                        </span>
                                                        {{ $point }}
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="mb-4 col-md-5">
                                <div class="project-item">
                                    <img src="{{ asset($overview->image) }}" loading="lazy" alt="Image">
                                </div>
                            </div>
                        @else
                            <div class="mb-4 col-md-5">
                                <div class="project-item">
                                    <img src="{{ asset($overview->image) }}" loading="lazy" alt="Image">
                                </div>
                            </div>
                            <div class="mb-4 col-md-7">
                                <div class="project-item">
                                    <div class="project-header">
                                        <div class="count-box">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="49" height="58" viewBox="0 0 49 58" fill="none">
                                                <ellipse cx="24.524" cy="28.9095" rx="23" ry="30" transform="rotate(25 24.524 28.9095)" fill="#7755FF"></ellipse>
                                            </svg>
                                            <span>{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                        </div>
                                        <h3 class="project-counter-title">{{ $overview->title ?? 'Project Overview' }}</h3>
                                    </div>
                                    <div class="mt-3 project-body">
                                        <p>{{ $overview->content }}</p>

                                        @if($overview->points)
                                            <ul class="mt-3">
                                                @foreach($overview->points as $point)
                                                    <li>
                                                        <span class="icon">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="23" height="22" viewBox="0 0 23 22" fill="none">
                                                                <path d="M7.93859 8.01803C9.27815 6.78345 10.3135 5.2156 11.215 3.1635C12.0107 5.31251 13.0474 6.99663 14.4008 8.35638C15.6601 9.62168 17.1557 10.5671 18.8949 11.3514C16.7094 12.076 15.0657 12.925 13.7685 14.1363C12.5363 15.2869 11.6707 16.7145 10.9173 18.5237C10.2131 16.4621 9.42382 14.8606 8.24589 13.5835C7.06596 12.3042 5.55178 11.4074 3.51361 10.6388C5.2526 9.97094 6.70315 9.15665 7.93859 8.01803Z" stroke="#7755FF" stroke-width="2"></path>
                                                            </svg>
                                                        </span>
                                                        {{ $point }}
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                @endforeach

                <div class="pb-5 text-center col-md-12">
                    <a href="#level1" class="smoth-scroll">
                    <i class="fas fa-chevron-down"></i>
                    <span class="tooltiptext">Next Level </span>
                </a>
                </div>
            </div>
        </div>
    </section>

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
        @include('frontend.partials.discuss_area_second', ['row' => $service_detail ?? new \App\Models\Service()])
    </section>
@endsection
@push('scripts')

@endpush
