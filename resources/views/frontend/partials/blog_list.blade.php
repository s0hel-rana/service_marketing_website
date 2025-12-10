@foreach ($blogs as $blog)
    <div class="mb-4 col-md-4">
        <div class="blog-item">
            <div class="blog-img">
                <a href="{{ route('blog.details', $blog->slug) }}">
                    <img src="{{ asset($blog->image) }}" alt="">
                </a>
            </div>

            <div class="blog-description">
                <div class="blog-category">
                    @foreach (explode(',', $blog->tag) as $row)
                        <a href="#">{{ $row }}</a>
                    @endforeach
                </div>

                <h3 class="blog-description-title">
                    <a href="{{ route('blog.details', $blog->slug) }}">
                        {{ $blog->title }}
                    </a>
                </h3>

                <div class="blog-description-time">
                    <p>
                        <a href="#">{{ $blog->created_at->format('M d, Y') }}</a>
                        <span>•</span> {{ estimateReadingTime($blog->title) }} min read
                    </p>
                </div>
            </div>
        </div>
    </div>
@endforeach

