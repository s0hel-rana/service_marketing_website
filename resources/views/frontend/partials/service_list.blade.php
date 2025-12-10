<div class="mt-5 work-wrapper">
    <div class="row align-items-center">
        @foreach($services as $service)
            <div class="col-md-4">
                <div class="work-description {{ $loop->index % 2 == 1 ? 'mt_80' : '' }}">
                    <a href="{{ route('service.details', $service->slug) }}" class="work-item">
                        <div class="work-item-img">
                            <img src="{{ asset($service->image ?? 'frontend/assets/img/default.png') }}" alt="{{ $service->title }}">
                        </div>
                        <span class="work-btn-img">Explore</span>
                    </a>
                    <a href="{{ route('service.details', $service->slug) }}">
                        <h3 class="work-description-title">{{ $service->title }}</h3>
                        <div class="pt-3 description-title">
                            <p>{{ Str::limit($service->subtitle, 120) }}</p>
                        </div>
                        <div class="item">{{ $service->category->name ?? 'Uncategorized' }}</div>
                    </a>
                </div>
            </div>
        @endforeach

        @if($services->isEmpty())
            <div class="py-4 text-center col-12">
                <p>No services found.</p>
            </div>
        @endif
    </div>
</div>
