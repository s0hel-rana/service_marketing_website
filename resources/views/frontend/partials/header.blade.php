    <header class="header-transparent">
        <div class="header-sticky">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-xl-2 col-lg-2 col-md-4 col-6">
                        <div class="logo">
                            <a href="{{ route('home')}}"><img src="{{ getSettingValue('web_logo') ? asset('uploads').'/'.getSettingValue('web_logo') : '' }}" alt="Design-Monks"></a>
                        </div>
                    </div>
                    <div class="col-xl-10 col-lg-10 col-md-8 col-6">
                        <div class="nav-area">
                            <div class="text-center main-menu">
                                <nav id="mobile-menu">
                                    <ul>

                                        <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About Us</a>
                                        </li>
                                        <li>
                                            <a href="{{ route('service-customers') }}"
                                                class="{{ request()->routeIs('service-customers') ? 'active' : '' }}">Services
                                                by Customer Type</a>
                                            <div class="sub-menu-bar">
                                                <div class="menu-grid">
                                                    <!-- OPTION 3: Direct Query (Not Recommended) -->
                                                    <!-- Only use if you can't create helper file -->
                                                    <ul class="sub-menu">
                                                        @php
                                                            $menuServiceTypes = \App\Models\CustomerServiceType::where(
                                                                'status',
                                                                1,
                                                            )->get();
                                                        @endphp

                                                        @foreach ($menuServiceTypes as $serviceType)
                                                            <li>
                                                                <a href="/customer-service/{{ $serviceType->slug }}">
                                                                    <span>{{ $serviceType->name }}</span>
                                                                    @if ($serviceType->description)
                                                                        <p class="link_text">
                                                                            {{ Str::limit($serviceType->description, 50) }}
                                                                        </p>
                                                                    @endif
                                                                </a>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                    <a href="#" class="menu-left-wrapper">
                                                        <div class="menu-left-item">
                                                            <div
                                                                class="d-flex justify-content-between align-items-center">

                                                                <h6 class="menu-title">Our Latest Work </h6>
                                                                <p><i class="fas fa-arrow-right"></i></p>
                                                            </div>
                                                            <p>Lorem ipsum, dolor sit amet consectetur adipisicing elit.
                                                                Nisi, repudiandae.</p>
                                                        </div>
                                                        <div class="menu-left-img">
                                                            <img src="{{ asset('frontend') }}/assets/img/nav1.png"
                                                                alt="nav1">
                                                        </div>
                                                    </a>
                                                </div>
                                            </div>
                                        </li>
                                        <li>
                                            <a href="{{ route('service') }}" class="{{ request()->routeIs('service') ? 'active' : '' }}">Services</a>
                                            {{-- <div class="sub-menu-bar">
                                                <div class="menu-grid">
                                                    <ul class="sub-menu">
                                                        @php
                                                            $menuServiceCategories = \App\Models\ServiceCategory::where(
                                                                'status',
                                                                1,
                                                            )->get();
                                                        @endphp

                                                        @foreach ($menuServiceCategories as $category)
                                                            <li>
                                                                <a href="{{ $category->slug }}">
                                                                    <span>{{ $category->name }}</span>
                                                                </a>
                                                            </li>
                                                        @endforeach

                                                        <li><a href="partner-details.html">Service Provider</a> </li>
                                                        <li><a href="partner-details.html">Start Up</a></li>
                                                        <li><a href="partner-details.html">Small SME </a></li>
                                                        <li><a href="partner-details.html">Large SME</a></li>
                                                    </ul>
                                                </div>
                                            </div> --}}
                                        </li>
                                        <li><a href="{{ route('package') }}" class="{{ request()->routeIs('package') ? 'active' : '' }}">Packages</a>
                                        </li>
                                        <li><a href="{{ route('case-study')}}" class="{{ request()->routeIs('case-study') ? 'active' : '' }}">Case Studies</a>
                                        </li>
                                        <li><a href="{{ route('blog')}}" class="{{ request()->routeIs('blog') ? 'active' : '' }}">Blog</a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                            <div class="header-btn d-md-none d-lg-block text-end">
                                <a class="default-btn default-outline" href="{{ route('contact') }}">Hire Us</a>
                            </div>
                            <div class="side-menu-icon d-lg-none text-end">
                                <a href="javascript:void(0)" class="info-toggle-btn text-end sidebar-toggle-btn"><i
                                        class="fas fa-bars"></i></a>
                            </div>

                        </div>

                    </div>
                </div>
            </div>
        </div>
    </header>
