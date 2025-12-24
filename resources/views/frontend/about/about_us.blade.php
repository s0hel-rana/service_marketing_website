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
                               {{ getSettingValue('about_page_title') }}
                            </li>
                        </ul>
                    </div>
                    <h1 class="banner-title">
                        {{ getSettingValue('about_page_title') }}</h1>
                    <div class="mt-3 description-title">
                        <p>{{ getSettingValue('about_page_content') }}</p>
                    </div>
                </div>
            </div>

        </div>
    </section>
    <section class="pb-5 about-img">
        <div class="container">
            <img src="{{ getSettingValue('about_banner') ? asset('uploads').'/'.getSettingValue('about_banner') : 'https://via.placeholder.com/150x65' }}" alt="about">
            <div class="mt-5 about-banner-des">
                <h3 class="about-description-title">{{ getSettingValue('about_us_banner_content') }}</h3>
            </div>
        </div>
    </section>
    <section class="lead-area">
        <div class="container">
            <div class="row align-items-center">
                <div class="mb-4 col-md-7">
                    <div class="section-heading">
                        <h2 class="section-title">{{ getSettingValue('about_team_title') }}</h2>
                    </div>
                    {{-- {!! getSettingValue('about_team_content') !!} --}}
                    <ul class="mt-3">
                        @foreach (explode('#', getSettingValue('about_team_content')) as $key => $col)
                        <li>
                            <span class="icon"><svg xmlns="http://www.w3.org/2000/svg" width="23" height="22" viewBox="0 0 23 22" fill="none"><path d="M7.93859 8.01803C9.27815 6.78345 10.3135 5.2156 11.215 3.1635C12.0107 5.31251 13.0474 6.99663 14.4008 8.35638C15.6601 9.62168 17.1557 10.5671 18.8949 11.3514C16.7094 12.076 15.0657 12.925 13.7685 14.1363C12.5363 15.2869 11.6707 16.7145 10.9173 18.5237C10.2131 16.4621 9.42382 14.8606 8.24589 13.5835C7.06596 12.3042 5.55178 11.4074 3.51361 10.6388C5.2526 9.97094 6.70315 9.15665 7.93859 8.01803Z" stroke="#7755FF" stroke-width="2"></path></svg></span>
                            {{ $col }}
                        </li>
                        @endforeach
                    </ul>
                </div>
                <div class="mb-4 col-md-5">
                    <div class="lead-img">
                        <img src="{{ getSettingValue('aboutTeam_image') ? asset('uploads').'/'.getSettingValue('aboutTeam_image') : 'https://via.placeholder.com/150x65' }}" alt="teamlead.png">
                    </div>
                </div>
            </div>
        </div>
    </section>
   <section class="customer-says">
    <div class="container">
        <div class="row align-items-center">
            <div class="pb-4 col-md-7">
                <div class="section-heading">
                    <h3 class="sub-title secondary-c">What our customers say</h3>
                    <h2 class="text-white section-title">{{ getSettingValue('customer_say_title') }}</h2>
                    <div class="customer-title">
                        <p>{!! getSettingValue('customer_say_content') !!}</p>
                    </div>
                </div>
                <div class="mt-4 customer-profile">
                    <img src="{{ getSettingValue('customer_image') ? asset('uploads').'/'.getSettingValue('customer_image') : 'https://via.placeholder.com/150x65' }}" alt="customer">
                    <div class="info">
                        <h6 class="text-white">{{ getSettingValue('customer_name') }}</h6>
                        <div class="profile-title">
                            <p >{{ getSettingValue('customer_designation') }}</p>
                        </div>

                    </div>
                </div>
            </div>
            <div class="pb-4 col-md-5">
                <div class="customer-location">
                    <img src="{{ asset('frontend') }}/assets/img/about/world_map.png" alt="">
                </div>
            </div>
        </div>
    </div>
   </section>
   <section class="story-area">
    <div class="container">
        <div class="row justify-content-center">
            <div class="text-center col-xl-9 col-lg-11 col-md-12">
                <div class="section-heading">
                    <h3 class="sub-title">Our story</h3>
                    <h2 class="section-title">{{ getSettingValue('story_title') }}</h2>
                </div>
            </div>
        </div>
        <div class="row align-items-center">
            <div class="mt-5 col-md-6">
                <div class="story-img">
                    <img src="{{ getSettingValue('story_image') ? asset('uploads').'/'.getSettingValue('story_image') : 'https://via.placeholder.com/150x65' }}" alt="story">
                </div>
            </div>
            <div class="mt-5 col-md-6">
                <div class="story-des">
                    {!! getSettingValue('Story_content') !!}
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
        <div class="row align-items-center" id="team-container-about">
            @include('frontend.partials.team_list')
        </div>


    </div>
</section>
    <section class="home-video-wrapper ">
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
    <section class="join-team">
        <div class="container">
            <div class="section-heading">
                <h2 class="section-title">Want to Be a Part of Us?</h2>
                <p>We are a growing company constantly looking for skilled and passionate people to work with. You can join us to be part of our happy Monk family. </p>
                <div class="mt-3">
                    <a class="default-btn" href="{{ route('contact') }}">Join Our Team</a>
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

    <div class="d-none">
        <img src="{{ asset('assets/images/genz_white_log.png') }}" alt="logo">
        <img src="{{ asset('assets/images/Tri_logo.png') }}" alt="logo">
    </div>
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
            url: "{{ route('about') }}" + "?page=" + page,
            success: function(data) {
                $('#team-container-about').html(data);
            }
        });
    }
</script>
@endpush
