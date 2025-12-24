@foreach ($blogs as $blog)
    <div class="mb-4 col-lg-4 col-md-6 col-sm-6">
        <div class="blog-item">
            <div class="blog-img">
                <a href="{{ route('blog.details', $blog->slug) }}">
                    <img src="{{ asset($blog->image) }}" alt="blog">
                </a>
            </div>
            <div class="blog-description">
                <div class="blog-category">
                    @foreach(explode(',', $blog->tag) as $tag)
                        <a href="javascript:void(0)">{{ $tag }}</a>
                    @endforeach
                </div>
                <h3 class="blog-description-title">
                    <a href="{{ route('blog.details', $blog->slug) }}">{{ $blog->title }}</a>
                </h3>
                <div class="blog-description-time">
                    <p>
                        <a href="javascript:void(0)">{{ $blog->created_at->format('M d, Y') }}</a>
                        <span>•</span>{{ estimateReadingTime($blog->title) }} min read
                    </p>
                </div>
            </div>
        </div>
    </div>
@endforeach

<div class="mt-4 col-12">
    {{ $blogs->links('pagination::bootstrap-5') }}
</div>
