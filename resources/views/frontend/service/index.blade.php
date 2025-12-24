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
                                 {{ getSettingValue('service_page_title') }}
                             </li>
                         </ul>
                     </div>
                     <h1 class="banner-title">
                         {{ getSettingValue('service_page_title') }}</h1>
                     <div class="mt-3 description-title">
                         <p>{{ getSettingValue('service_page_content') }}</p>
                     </div>
                 </div>
             </div>
         </div>
     </section>

    <section class="banner-area portfolio-banner mt--5">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="section-heading">
                        <h3 class="sub-title">Services</h3>
                        <h2 class="section-title">{{ getSettingValue('service_page_main_title') }}</h2>
                    </div>
                </div>
                <div class="m-auto col-md-4">
                    <form id="serviceSearchForm" action="javascript:void(0);" class="search-form">
                        <input type="text" id="searchInputService" class="search-btn" placeholder="Search services by title...">
                        <button type="submit" class="submit-btn">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="work-area-details">
            <div class="container">
                <!-- Nav Tabs -->
                <div class="my-4 nav-form">
                    <div class="row">
                        <div class="col-md-12 pb-50">
                            <div class="portfolio-slider owl-carousel owl-theme nav">
                                @foreach($serviceCategories as $index => $category)
                                    <div class="item">
                                        <button class="nav-link {{ $index == 0 ? 'active' : '' }}"
                                                id="tab-{{ $index+1 }}"
                                                data-bs-toggle="tab"
                                                data-bs-target="#content-{{ $index+1 }}"
                                                type="button">
                                            {{ $category->name }}
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tab Content -->
                <div class="mt-5 tab-content" id="serviceContainer">
                    @foreach($serviceCategories as $index => $category)
                        <div class="tab-pane fade {{ $index == 0 ? 'show active' : '' }}" id="content-{{ $index+1 }}" role="tabpanel">
                            <div class="mt-5 work-wrapper">
                                <div class="row align-items-center">
                                    @foreach($category->services as $service)
                                        <div class="col-xl-4 col-lg-6 col-md-6">
                                            <div class="work-description {{ $loop->index % 2 == 1 ? 'mt_80' : '' }}">
                                                <a href="{{ route('service.details', $service->slug) }}" class="work-item">
                                                    <div class="work-item-img">
                                                        <img src="{{ asset($service->image ?? '') }}" alt="{{ $service->title }}">
                                                    </div>
                                                    <span class="work-btn-img">Explore</span>
                                                </a>
                                                <a href="{{ route('service.details', $service->slug) }}">
                                                    <h3 class="work-description-title">{{ $service->title }}</h3>
                                                    <div class="pt-3 description-title">
                                                        <p>{{ Str::limit($service->subtitle, 120) }}</p>
                                                    </div>
                                                    <div class="item">{{ $category->name }}</div>
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>


    <section class="pt-0 faq-area">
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
    <script>
    // script.js
        document.addEventListener('DOMContentLoaded', function() {
            const video = document.getElementById('video');
            const playButton = document.getElementById('custom-play-button');

            // Play video and hide the custom play button
            playButton.addEventListener('click', function() {
            video.play();
            playButton.classList.add('hidden');
            });

            // Show the play button again if video is paused
            video.addEventListener('pause', function() {
            playButton.classList.remove('hidden');
            });

            // Automatically hide the play button once the video starts playing
            video.addEventListener('play', function() {
            playButton.classList.add('hidden');
            });
        });

        $(document).ready(function(){
        var $portfolioSlider = $(".portfolio-slider");
            $portfolioSlider.owlCarousel({
                loop: true,
                nav: true,
                navText: [
                    '<i class="fa fa-chevron-left"></i>',
                    '<i class="fas fa-chevron-right"></i>',
                ],
                dots: false,
                autoplay: false,
                margin: 20,
                responsive: {
                    0: {
                        items: 1,
                    },
                    575: {
                        items: 2,
                    },
                    768: {
                        items: 3,
                    },
                    992: {
                        items: 3,
                    },
                    1399: {
                        items: 5,
                    },
                }
            });
        // Activate Bootstrap tab when clicking on a tab item in the carousel
        $('.nav-link').on('click', function() {
            $('.nav-link').removeClass('active');
            $(this).addClass('active');
        });
    });
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('serviceSearchForm');
    const input = document.getElementById('searchInputService');
    const container = document.getElementById('serviceContainer');

    form.addEventListener('submit', function (e) {
        e.preventDefault();
        searchServices(input.value);
    });

    // Optional: search on typing
    input.addEventListener('keyup', function () {
        searchServices(this.value);
    });

    function searchServices(query) {
        fetch("{{ route('service.search') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ query: query })
        })
        .then(response => response.text())
        .then(data => {
            container.innerHTML = data;
        })
        .catch(error => console.error('Error:', error));
    }
});
</script>
@endpush


