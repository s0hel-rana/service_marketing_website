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
                                 {{ getSettingValue('package_page_title') }}
                             </li>
                         </ul>
                     </div>
                     <h1 class="banner-title">
                         {{ getSettingValue('package_page_title') }}</h1>
                     <div class="mt-3 description-title">
                         <p>{{ getSettingValue('package_content') }}</p>
                     </div>
                 </div>
             </div>
         </div>
     </section>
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
                                <div class="mt-5 mb-4 ">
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
                                    <div>
                                        <img src="{{ asset($package->icon_image) }}" alt="allp">
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="pt-5 pb-5 package-area">
        <div class="container">
            <div class="col-md-12">
                <div class="text-center secting-heading">
                    <h3 class="sub-title">Packages</h3>
                    <h2 class="section-title">Pick the perfect plan</h2>
                </div>
            </div>

            @if ($serviceTypes && $serviceTypes->count() > 0)
                @foreach ($serviceTypes as $serviceType)
                    <div class="mb-5 packger-wrapper">
                        <div class="mb-3 package-heading">
                            <h3 class="mb-1">{{ $serviceType->name }}</h3>
                            @if ($serviceType->description)
                                <h6>{{ $serviceType->description }}</h6>
                            @endif
                        </div>

                        <div class="package-single">
                            @if ($serviceType->image)
                                <div class="pakage-img">
                                    <img src="{{ asset($serviceType->image) }}" alt="{{ $serviceType->name }}">
                                </div>
                            @endif

                            <div class="package-des">
                                @if ($serviceType->tagline || $serviceType->long_description)
                                    <div class="mt-4 mb-4 package-des-heading">
                                        @if ($serviceType->tagline)
                                            <h5>{{ $serviceType->tagline }}</h5>
                                        @endif
                                        @if ($serviceType->long_description)
                                            <p>{{ $serviceType->long_description }}</p>
                                        @endif
                                    </div>
                                @endif

                                @php
                                    $packages= $serviceType->packages
                                        ->where('status', 'active')
                                        ->groupBy('package_tier');
                                    $availableTiers = ['seed' => 'Seed', 'growth' => 'Growth', 'premium' => 'Premium'];
                                    $activeTiers = array_intersect_key($availableTiers, $packages->toArray());
                                @endphp

                                @if (count($activeTiers) > 0)
                                    <!-- Package Tier Tabs -->
                                    <ul class="mb-3 nav nav-pills" id="pills-tab-{{ $serviceType->id }}" role="tablist">
                                        @foreach ($activeTiers as $tierKey => $tierName)
                                            @if ($packages->has($tierKey))
                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link {{ $loop->first ? 'active' : '' }}"
                                                        id="pills-{{ $tierKey }}-{{ $serviceType->id }}-tab"
                                                        data-bs-toggle="pill"
                                                        data-bs-target="#pills-{{ $tierKey }}-{{ $serviceType->id }}"
                                                        type="button" role="tab"
                                                        aria-controls="pills-{{ $tierKey }}-{{ $serviceType->id }}"
                                                        aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                                                        {{ $tierName }}
                                                    </button>
                                                </li>
                                            @endif
                                        @endforeach
                                    </ul>

                                    <!-- Tab Content -->
                                    <div class="tab-content" id="pills-tabContent-{{ $serviceType->id }}">
                                        @foreach ($activeTiers as $tierKey => $tierName)
                                            @if ($packages->has($tierKey))
                                                @php
                                                    $tierPackage = $packages[$tierKey]->first();
                                                @endphp

                                                <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                                                    id="pills-{{ $tierKey }}-{{ $serviceType->id }}"
                                                    role="tabpanel"
                                                    aria-labelledby="pills-{{ $tierKey }}-{{ $serviceType->id }}-tab">

                                                    @if ($tierPackage && $tierPackage->featureHeadings && $tierPackage->featureHeadings->count() > 0)
                                                        <div class="row">
                                                            @foreach ($tierPackage->featureHeadings as $heading)
                                                                <div class="mt-4 col-md-6 feature-card"
                                                                    data-tier="{{ $tierKey }}-{{ $serviceType->id }}">
                                                                    <div class="card">
                                                                        <div class="features">
                                                                            <h5 class="category">{{ $heading->title }}
                                                                            </h5>

                                                                            @if ($heading->featureItems && $heading->featureItems->count() > 0)
                                                                                <ul class="feature">
                                                                                    @foreach ($heading->featureItems as $item)
                                                                                        <li>
                                                                                            <i
                                                                                                class="fas fa-check me-1"></i>
                                                                                            {{ $item->name }}
                                                                                        </li>
                                                                                    @endforeach
                                                                                </ul>
                                                                            @endif

                                                                            @if ($heading->featureItems && $heading->featureItems->count() > 4)
                                                                                <button class="mt-1 btn read-more-btn"
                                                                                    type="button"
                                                                                    data-bs-toggle="collapse"
                                                                                    data-bs-target="#collapse-{{ $heading->id }}"
                                                                                    aria-expanded="false">
                                                                                    Read More
                                                                                </button>
                                                                            @endif
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endforeach

                                                            @if ($tierPackage->featureHeadings->count() > 6)
                                                                <div class="mt-4 text-center col-md-12">
                                                                    <button class="load-more-btn"
                                                                        data-tier="{{ $tierKey }}-{{ $serviceType->id }}">
                                                                        Load More
                                                                    </button>
                                                                </div>
                                                            @endif
                                                        </div>
                                                    @else
                                                        <div class="text-center alert alert-info">
                                                            <p class="mb-0">No features available for
                                                                {{ $tierName }} package yet.</p>
                                                        </div>
                                                    @endif
                                                </div>
                                            @endif
                                        @endforeach
                                    </div>
                                    <div>
                                        <button type="button"
                                                class="mt-3 nav-link cta-btn"
                                                data-id="{{ $serviceType->id }}"
                                                data-type="{{ get_class($serviceType) }}"
                                                data-name="{{ $serviceType->name }}">
                                            Contact Sales
                                        </button>
                                    </div>
                                @else
                                    <div class="mt-3 text-center alert alert-info">
                                        <p class="mb-0">No packages available for this service type yet.</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="text-center alert alert-info">
                    <h4>No service packages available at the moment.</h4>
                    <p class="mb-0">Please check back later for our service packages.</p>
                </div>
            @endif
        </div>
    </section>
      <!-- Testimonial Section End -->
      <section class="discuss-area">
        @include('frontend.partials.discuss_area_for_package', [
            'serviceTypes' => $serviceTypes, // collection
            'serviceType' => $serviceTypes->first() ?? null // single model if needed
        ])
    </section>
@endsection
@push('scripts')
<script>
        document.addEventListener("DOMContentLoaded", () => {

            // Function to initialize Read More buttons in a given tab
            function initReadMore(tabContent) {
                const features = tabContent.querySelectorAll(".features");
                features.forEach(feature => {
                    const items = feature.querySelectorAll(".feature li");
                    const btn = feature.querySelector(".read-more-btn");
                    if (!btn) return;

                    if (items.length > 3) {
                        for (let i = 3; i < items.length; i++) {
                            items[i].style.display = "none";
                        }
                        btn.style.display = "inline-block";

                        btn.addEventListener("click", () => {
                            const expanded = btn.classList.toggle("expanded");
                            for (let i = 3; i < items.length; i++) {
                                items[i].style.display = expanded ? "list-item" : "none";
                            }
                            btn.textContent = expanded ? "Show Less" : "Read More";
                        });
                    } else {
                        btn.style.display = "none";
                    }
                });
            }

            // Function to initialize Load More button in a given tab
            function initLoadMore(tabContent) {
                const cards = tabContent.querySelectorAll(".feature-card");
                const loadMoreBtn = tabContent.querySelector(".load-more-btn");
                if (!loadMoreBtn) return;

                const initialVisible = 4;
                let visibleCount = initialVisible;

                cards.forEach((card, index) => {
                    if (index >= initialVisible) card.style.display = "none";
                });

                loadMoreBtn.addEventListener("click", () => {
                    if (visibleCount < cards.length) {
                        for (let i = visibleCount; i < visibleCount + 2 && i < cards.length; i++) {
                            cards[i].style.display = "block";
                            cards[i].classList.add("fade-in");
                        }
                        visibleCount += 2;
                        if (visibleCount >= cards.length) loadMoreBtn.textContent = "Show Less";
                    } else {
                        cards.forEach((card, index) => {
                            card.style.display = index < initialVisible ? "block" : "none";
                        });
                        visibleCount = initialVisible;
                        loadMoreBtn.textContent = "Load More";
                    }
                });
            }

            // Initialize for default active tab
            const activeTab = document.querySelector(".tab-pane.active.show");
            if (activeTab) {
                initReadMore(activeTab);
                initLoadMore(activeTab);
            }

            // Re-initialize when switching tabs
            document.querySelectorAll('button[data-bs-toggle="pill"]').forEach(tabButton => {
                tabButton.addEventListener("shown.bs.tab", e => {
                    const targetSelector = e.target.getAttribute("data-bs-target");
                    const tabContent = document.querySelector(targetSelector);
                    if (tabContent) {
                        initReadMore(tabContent);
                        initLoadMore(tabContent);
                    }
                });
            });
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctaButtons = document.querySelectorAll('.cta-btn');

            ctaButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const serviceId = this.dataset.id;
                    const serviceType = this.dataset.type;
                    const serviceName = this.dataset.name;

                    // Update hidden inputs
                    document.getElementById('item_type').value = serviceType;
                    document.getElementById('item_parent_id').value = serviceId;

                    // Optional: show in console for debugging
                    console.log("Selected serviceType:", serviceName, "| ID:", serviceId, "| Type:", serviceType);

                    // Example: trigger a modal or another action
                    // $('#discussModal').modal('show'); // Bootstrap modal
                    // or redirect somewhere:
                    // window.location.href = `/service/${serviceId}/details`;
                });
            });
        });
    </script>
@endpush
