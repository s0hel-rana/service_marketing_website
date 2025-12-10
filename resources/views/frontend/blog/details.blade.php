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
                                <a href="{{ route('blog') }}">Blog</a>
                            </li>
                            <li>
                                <i class="fa fa-chevron-right"></i>
                            </li>
                            <li>
                                {{ getSettingValue('blog_details_title') }}
                            </li>
                        </ul>
                    </div>
                    <h1 class="banner-title">
                        {{ getSettingValue('blog_details_title') }}</h1>
                    <div class="mt-3 description-title">
                        <p>{{ getSettingValue('blog_details_content') }}</p>
                    </div>
                </div>
            </div>

        </div>
    </section>
    <section class="blog-details-area">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-9 col-lg-10 col-md-12">
                    <div class="text-center ">
                        <div class="blog-category">
                            @foreach (explode(',', $blog_detail->tag) as $key => $row)
                                <a href="javascript:void(0)">{{ $row }}</a>
                            @endforeach
                        </div>
                        <div class="secting-heading">
                            <h2 class="section-title">{{ $blog_detail->details_title }}</h2>
                            <div class="blog-description-time">
                                <p><a href="javascript:void(0)">{{ $blog_detail->created_at->format('M d, Y') }}
                                    </a><span>•</span> {{ estimateReadingTime($blog_detail->details_title) }} min read</p>
                            </div>
                        </div>
                        <div class="pt-40 pb-40 blog-de-img">
                            <img src="{{ asset($blog_detail->details_image) }}" loading="lazy" alt="Image">
                        </div>
                    </div>

                    <div class="post-area ">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="socail-share-wrapper">
                                    <div class="text-start">

                                        <p class="social-s-title">Share</p>
                                    </div>
                                    <ul class="social-share-link">
                                        <li>
                                            <a class="share_post facebook" target="_blank"
                                            href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}">
                                                <i class="fab fa-facebook-f"></i>
                                            </a>
                                        </li>

                                        <li>
                                            <a class="share_post instagram" target="_blank"
                                            href="https://www.instagram.com/?url={{ urlencode(url()->current()) }}">
                                                <i class="fab fa-instagram"></i>
                                            </a>
                                        </li>

                                        <li>
                                            <a class="share_post linkedin" target="_blank"
                                            href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}">
                                                <i class="fab fa-linkedin-in"></i>
                                            </a>
                                        </li>

                                        <li>
                                            <a class="share_post behance" target="_blank"
                                            href="https://www.behance.net/gallery/?url={{ urlencode(url()->current()) }}">
                                                <i class="fab fa-behance"></i>
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-10">
                                <div class="post-details">
                                    {!! $blog_detail->content !!}
                                    <div class="py-3">
                                        <img src="{{ asset($blog_detail->content_image) }}" loading="lazy" alt="Image">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>


    <section class="blog-area">
        <div class="container">
            <div class="text-center secting-heading">
                <h3 class="sub-title secondary-c">Recent Blog</h3>
                <h2 class="text-white section-title">Read updated journal</h2>
            </div>
            <div class="mt-5 blog-row">
                <div class="row">
                    @foreach ($blogs as $blog)
                        <div class="mb-4 col-md-4">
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
                                        <p><a href="javascript:void(0)">{{ $blog->created_at->format('M d, Y') }}
                                            </a><span>&#8226;</span>{{ estimateReadingTime($blog->title) }} min read</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                @if ($totalBlogs > 6)
                <div class="mt-4 text-center">
                    <a class="default-btn" href="{{ route('blog') }}">See All Blog</a>
                </div>
                @endif
            </div>
        </div>
    </section>

    <section class="faq-area">
        <div class="container">
            <div class="text-center secting-heading">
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
        @include('frontend.partials.discuss_area_second', ['row' => $blog_detail ?? new \App\Models\Blog()])
    </section>

@endsection
