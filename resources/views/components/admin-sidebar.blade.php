<div class="sidebar-wrapper" data-simplebar="true">
    <div class="sidebar-header">
        <div>
            <a href="{{ route('dashboard')}}">
                <img src="{{ getSettingValue('web_logo') ? asset('uploads').'/'.getSettingValue('web_logo') : '' }}" class="logo-icon" alt="logo icon" style="width: 110px">
            </a>
        </div>
        {{-- <div>
            <h4 class="logo-text">G-M</h4>
        </div> --}}
        <div class="toggle-icon ms-auto"><i class='bx bx-arrow-to-left'></i>
        </div>
    </div>
    <!--navigation-->
    <ul class="metismenu" id="menu">
        <li>
            <a href="{{ route('dashboard') }}">
                <div class="parent-icon"><i class="bx bx-home-circle"></i>
                </div>
                <div class="menu-title">Dashboard</div>
            </a>
        </li>
        <li>
            <a href="{{ route('sliders.index') }}">
                <div class="parent-icon"><i class="bx bx-slideshow"></i>
                </div>
                <div class="menu-title">Slider</div>
            </a>
        </li>
        <li>
            <a class="has-arrow" href="javascript:;">
                <div class="parent-icon"><i class='bx bx-bookmark-heart'></i>
                </div>
                <div class="menu-title">Role Permission</div>
            </a>
            <ul>
                <li> <a href="{{ route('roles.index') }}"><i class="bx bx-right-arrow-alt"></i>Role</a>
                </li>
                <li> <a href="{{ route('permissions.index') }}"><i class="bx bx-right-arrow-alt"></i>Permission</a>
                </li>
                <li> <a href="{{ route('users.index') }}"><i class="bx bx-right-arrow-alt"></i>User</a>
                </li>
            </ul>
        </li>


        <li>
            <a href="{{ route('partner-outcomes.index') }}">
                <div class="parent-icon"><i class="bx bx-news"></i>
                </div>
                <div class="menu-title">Partner Outcome</div>
            </a>
        </li>
        <li>
            <a href="{{ route('reviews.index') }}">
                <div class="parent-icon"><i class="bx bx-news"></i>
                </div>
                <div class="menu-title">Review</div>
            </a>
        </li>
        <li>
            <a href="{{ route('blogs.index') }}">
                <div class="parent-icon"><i class="bx bx-news"></i>
                </div>
                <div class="menu-title">Blog</div>
            </a>
        </li>
        <li>
            <a class="has-arrow" href="javascript:;">
                <div class="parent-icon"><i class='bx bx-bookmark-heart'></i>
                </div>
                <div class="menu-title">Navbar</div>
            </a>
            <ul>
                <li> <a href="{{ route('customer-services-type.index') }}"><i class="bx bx-right-arrow-alt"></i>Service Type</a>
                </li>
                <li> <a href="{{ route('customer-services.index') }}"><i class="bx bx-right-arrow-alt"></i>Services</a>
                </li>
                <li> <a href="{{ route('customer-service-packages.index') }}"><i class="bx bx-right-arrow-alt"></i>Packages</a>
                </li>
            </ul>
        </li>
        <li>
            <a href="{{ route('partners.index') }}">
                <div class="parent-icon"><i class="bx bx-user"></i>
                </div>
                <div class="menu-title">Partner</div>
            </a>
        </li>
        <li>
            <a class="has-arrow" href="javascript:;">
                <div class="parent-icon"><i class='bx bx-package'></i>
                </div>
                <div class="menu-title">Service</div>
            </a>
            <ul>
                <li> <a href="{{ route('service-categories.index') }}"><i class="bx bx-right-arrow-alt"></i>Service Category</a>
                </li>
                <li> <a href="{{ route('services.index') }}"><i class="bx bx-right-arrow-alt"></i>Service</a>
                </li>
            </ul>
        </li>
        <li>
            <a class="has-arrow" href="javascript:;">
                <div class="parent-icon"><i class='bx bx-bookmark-heart'></i>
                </div>
                <div class="menu-title">Case Study</div>
            </a>
            <ul>
                <li> <a href="{{ route('categories.index') }}"><i class="bx bx-right-arrow-alt"></i>Category</a>
                </li>
                <li> <a href="{{ route('case-studies.index') }}"><i class="bx bx-right-arrow-alt"></i>Case Study</a>
                </li>
            </ul>
        </li>
        <li>
            <a href="{{ route('faqs.index') }}">
                <div class="parent-icon"><i class="bx bx-help-circle"></i>
                </div>
                <div class="menu-title">FAQ</div>
            </a>
        </li>
        <li>
            <a href="{{ route('teams.index') }}">
                <div class="parent-icon"><i class="bx bx-group"></i>
                </div>
                <div class="menu-title">Team</div>
            </a>
        </li>
        <li>
            <a href="{{ route('testimonials.index') }}">
                <div class="parent-icon"><i class="bx bx-message-square-detail"></i>
                </div>
                <div class="menu-title">Testimonial</div>
            </a>
        </li>
        <li>
            <a class="has-arrow" href="javascript:;">
                <div class="parent-icon"><i class='bx bx-bookmark-heart'></i>
                </div>
                <div class="menu-title">Setting</div>
            </a>
            <ul>
                <li> <a href="{{ route('home_setting.create') }}"><i class="bx bx-right-arrow-alt"></i>Home</a>
                </li>
                <li> <a href="{{ route('about_setting.create') }}"><i class="bx bx-right-arrow-alt"></i>About Us</a>
                </li>
                <li> <a href="{{ route('banner_setting.create') }}"><i class="bx bx-right-arrow-alt"></i>Banner</a>
                </li>
                <li> <a href="{{ route('common_setting.create') }}"><i class="bx bx-right-arrow-alt"></i>Common</a>
                </li>
                <li> <a href="{{ route('footer_setting.create') }}"><i class="bx bx-right-arrow-alt"></i>Footer</a>
                </li>
            </ul>
        </li>
        <li>
            <a href="{{ route('book-calendars.index') }}">
                <div class="parent-icon"><i class="bx bx-file"></i>
                </div>
                <div class="menu-title">Calendar Integration</div>
            </a>
        </li>
        <li>
            <a href="{{ route('contact_us') }}">
                <div class="parent-icon"><i class="bx bx-phone-call"></i>
                </div>
                <div class="menu-title">Contacts</div>
            </a>
        </li>
        <li>
            <a href="{{ route('project_request_client') }}">
                <div class="parent-icon"><i class="bx bx-group"></i>
                </div>
                <div class="menu-title">Client Inquiry</div>
            </a>
        </li>
        <li>
            <a href="{{ route('project_request') }}">
                <div class="parent-icon"><i class="bx bx-group"></i>
                </div>
                <div class="menu-title">Project Inquiry</div>
            </a>
        </li>
        <li>
            <a href="{{ route('calendar_request') }}">
                <div class="parent-icon"><i class="bx bx-calendar"></i>
                </div>
                <div class="menu-title">Calendar Request</div>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.terms.condition') }}">
                <div class="parent-icon"><i class="bx bx-mail-send"></i>
                </div>
                <div class="menu-title">Terms & Conditions</div>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.privacy.policy') }}">
                <div class="parent-icon"><i class="bx bx-mail-send"></i>
                </div>
                <div class="menu-title">Privacy Policy</div>
            </a>
        </li>
        <li>
            <a href="{{ route('subscribe') }}">
                <div class="parent-icon"><i class="bx bx-mail-send"></i>
                </div>
                <div class="menu-title">Subscribes</div>
            </a>
        </li>
        <li>
            <a href="#" target="_blank">
                <div class="parent-icon"><i class="bx bx-support"></i>
                </div>
                <div class="menu-title">Support</div>
            </a>
        </li>
    </ul>
    <!--end navigation-->
</div>
