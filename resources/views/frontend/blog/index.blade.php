@extends('frontend.layouts')
@section('content')
<section class="mb-5 banner-area about-banner">
    <div class="container">
        <div class="row justify-content-center">
            <div class="mb-4 text-center col-xl-9 col-lg-12 col-md-12">
                <div class="breadcrum-two">
                    <ul>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><i class="fa fa-chevron-right"></i></li>
                        <li>{{ getSettingValue('blog_page_title') }}</li>
                    </ul>
                </div>
                <h1 class="banner-title">{{ getSettingValue('blog_page_title') }}</h1>
                <div class="mt-3 description-title">
                    <p>{{ getSettingValue('blog_content') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="blog-content-area mt--5">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div class="section-heading">
                    <h2 class="section-title">Blog</h2>
                </div>
            </div>
            <div class="m-auto col-md-4">
                <form id="blogSearchForm" class="search-form" action="javascript:void(0);">
                    <input type="text" id="searchInput" class="search-btn" placeholder="Search by title...">
                    <button type="submit" class="submit-btn"><i class="fas fa-search"></i></button>
                </form>
            </div>
        </div>

        <div class="mt-5 blog-row">
            <div class="row" id="blogContainer">
                @include('frontend.blog.blog_card')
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
                        @foreach ($faqs as $faq)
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
$(document).ready(function() {
    const container = $('#blogContainer');
    const input = $('#searchInput');
    const form = $('#blogSearchForm');

    // -------------------------
    // Unified function for search & pagination
    // -------------------------
    function loadBlogs(url = "{{ route('blog') }}") {
        let query = input.val().trim();

        // Append query if searching
        if(query !== '') {
            let baseUrl = url.split('?')[0];
            url = baseUrl + '?query=' + encodeURIComponent(query);
        }

        $.ajax({
            url: url,
            type: 'GET',
            success: function(res) {
                container.html(res);

                // Scroll to blog container
                $('html, body').animate({ scrollTop: container.offset().top - 100 }, 300);
            }
        });
    }

    // -------------------------
    // Search while typing
    // -------------------------
    input.on('keyup', function() {
        loadBlogs("{{ route('blog') }}");
    });

    // -------------------------
    // Search on form submit
    // -------------------------
    form.on('submit', function(e) {
        e.preventDefault();
        loadBlogs("{{ route('blog') }}");
    });

    // -------------------------
    // AJAX Pagination
    // -------------------------
    $(document).on('click', '.pagination a', function(e) {
        e.preventDefault();
        let url = $(this).attr('href');
        loadBlogs(url);
    });
});
</script>
@endpush
