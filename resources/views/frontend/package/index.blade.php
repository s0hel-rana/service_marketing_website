@extends('frontend.layouts')

@section('content')
<style>
    .hidden-item {
        display: none;
    }
</style>

{{-- ================= Banner ================= --}}
<section class="mb-5 banner-area package-banner">
    <div class="container">
        <div class="row justify-content-center">
            <div class="mb-4 text-center col-xl-9 col-lg-12 col-md-12">
                <div class="breadcrum-two">
                    <ul>
                        <li><a href="{{ route('home') }}">Home</a></li>
                        <li><i class="fa fa-chevron-right"></i></li>
                        <li>{{ getSettingValue('package_page_title') }}</li>
                    </ul>
                </div>
                <h1 class="banner-title">{{ getSettingValue('package_page_title') }}</h1>
                <div class="mt-3 description-title">
                    <p>{{ getSettingValue('package_content') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= Slider ================= --}}
<section class="package-top-area">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-9 col-lg-10 col-md-12 mt-50">
                <div class="package-slider owl-carousel owl-theme">
                    @foreach ($packages as $package)
                        <div class="package-content-wrapper">
                            <img src="{{ asset($package->image) }}" loading="lazy" alt="package">
                            <div class="packages-item-c">
                                <div class="choose-box-content">
                                    <h3 class="mt-5">{{ $package->title }}</h3>
                                    <p class="mb-3">{!! $package->description !!}</p>
                                </div>
                                <div class="mt-5 mb-4">
                                    <div class="row">
                                        @foreach (explode(',', $package->package) as $row)
                                            <div class="col-md-6">
                                                <div class="packages-g-content">
                                                    <h4>{{ trim($row) }}</h4>
                                                    <div class="packages-icon">
                                                        <i class="fas fa-arrow-right"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <img src="{{ asset($package->icon_image) }}" alt="">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= Packages ================= --}}
<section class="pt-5 pb-5 package-area">
    <div class="container">

        <div class="mb-5 text-center section-heading">
            <h3 class="sub-title">Packages</h3>
            <h2 class="section-title">Pick the perfect plan</h2>
        </div>

        @foreach ($customerServiceTypes as $customerServiceType)

            <div class="mb-5 packger-wrapper">

                <div class="mb-3 package-heading">
                    <h3>{{ $customerServiceType->name }}</h3>
                    <h6>{{ $customerServiceType->description }}</h6>
                </div>

                <div class="package-single">

                    @if ($customerServiceType->image)
                        <div class="pakage-img">
                            <img src="{{ asset($customerServiceType->image) }}">
                        </div>
                    @endif

                    <div class="package-des">

                        {{-- Tabs --}}
                        @php
                            $packages = $customerServiceType->packages->where('status','active')->groupBy('package_tier');
                        @endphp

                        <ul class="mb-3 nav nav-pills">
                            @foreach ($packages as $tier => $items)
                                <li class="nav-item">
                                    <button class="nav-link {{ $loop->first ? 'active' : '' }}"
                                            data-bs-toggle="pill"
                                            data-bs-target="#tab-{{ $tier }}-{{ $customerServiceType->id }}">
                                        {{ ucfirst($tier) }}
                                    </button>
                                </li>
                            @endforeach
                        </ul>

                        <div class="tab-content">

                            @foreach ($packages as $tier => $items)
                                @php $tierPackage = $items->first(); @endphp

                                <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                                     id="tab-{{ $tier }}-{{ $customerServiceType->id }}">

                                    <div class="row">

                                        @foreach ($tierPackage->featureHeadings as $heading)

                                            <div class="mt-4 col-md-6 feature-card">
                                                <div class="card">
                                                    <div class="features">

                                                        <h5 class="category">{{ $heading->title }}</h5>

                                                        <ul class="feature">
                                                            @foreach ($heading->featureItems as $item)
                                                                <li>
                                                                    <i class="fas fa-check me-1"></i>
                                                                    {{ $item->name }}
                                                                </li>
                                                            @endforeach
                                                        </ul>

                                                        @if ($heading->featureItems->count() > 3)
                                                            <button type="button"
                                                                    class="mt-2 btn read-more-btn">
                                                                Read More
                                                            </button>
                                                        @endif

                                                    </div>
                                                </div>
                                            </div>

                                        @endforeach

                                    </div>
                                </div>
                            @endforeach

                        </div>

                        <button type="button"
                                class="mt-4 nav-link cta-btn contact-sales-btn"
                                data-item-id="{{ $customerServiceType->id }}"
                                data-item-type="{{ get_class($customerServiceType) }}"
                                data-name="{{ $customerServiceType->name }}">
                            Contact Sales
                        </button>

                    </div>
                </div>
            </div>

        @endforeach

    </div>
</section>
<section class="discuss-area">
    @include('frontend.partials.discuss_area_for_package', [
        'row' => $customerServiceTypes ?? new \App\Models\CustomerServiceType()
    ])
</section>


@endsection

{{-- ================= JS ================= --}}
@push('scripts')
<script>
document.addEventListener("DOMContentLoaded", function () {

    function initReadMore(tabPane) {
        tabPane.querySelectorAll(".features").forEach(feature => {

            const items = feature.querySelectorAll(".feature li");
            const btn = feature.querySelector(".read-more-btn");

            if (!btn || items.length <= 3) return;

            btn.dataset.expanded = "false";
            btn.textContent = "Read More";

            items.forEach((item, index) => {
                item.classList.toggle("hidden-item", index >= 3);
            });

            btn.onclick = function () {
                const expanded = this.dataset.expanded === "true";

                items.forEach((item, index) => {
                    if (index >= 3) {
                        item.classList.toggle("hidden-item", expanded);
                    }
                });

                this.dataset.expanded = expanded ? "false" : "true";
                this.textContent = expanded ? "Read More" : "Show Less";
            };
        });
    }

    // Init first active tab
    document.querySelectorAll(".tab-pane.active").forEach(initReadMore);

    // Re-init on tab change
    document.querySelectorAll('[data-bs-toggle="pill"]').forEach(tab => {
        tab.addEventListener("shown.bs.tab", e => {
            const target = document.querySelector(e.target.dataset.bsTarget);
            if (target) initReadMore(target);
        });
    });

});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.contact-sales-btn').forEach(function (button) {
        button.addEventListener('click', function () {
            const itemId      = this.dataset.itemId;
            const itemType    = this.dataset.itemType;
            const serviceName = this.dataset.name;

            // Set hidden form fields
            document.getElementById('item_id').value   = itemId;
            document.getElementById('item_type').value = itemType;

            // Update service name dynamically
            document.getElementById('selected-service-name').innerText = serviceName;

            // Scroll to discuss section
            const target = document.querySelector('.discuss-area');
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
});
</script>
@endpush
