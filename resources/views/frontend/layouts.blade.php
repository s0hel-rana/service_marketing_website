<!DOCTYPE html>
<html lang="en">
<head>
    <title>GenZMarketing</title>
    <meta name="keywords" content="Portfolio" />
    <meta name="description" content="Portfolio" />
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <!-- FavIcon CSS -->
    <link rel="icon" href="{{ asset('frontend') }}/assets/img/favicon.png" type="image/gif" sizes="16x16">
    <!--Google Fonts CSS-->
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@200..800&family=Playfair+Display+SC:ital,wght@0,400;0,700;0,900;1,400;1,700;1,900&family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">

    <!--Font Awesome Icon CSS-->
    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!--Bootstrap CSS-->
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend') }}/assets/css/bootstrap.min.css">
    <!-- swiper Slider CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend') }}/assets/css/slicknav.min.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend') }}/assets/css/slick.css">
    <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"
  />

    <!-- Carousel Slider CSS -->
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend') }}/assets/css/owl.carousel.min.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend') }}/assets/css/owl.theme.default.min.css">
    <!-- magnific-popup -->
     <link rel="stylesheet" type="text/css" href="{{ asset('frontend') }}/assets/css/magnific-popup.css">
    <!-- Main Style CSS  -->
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend') }}/assets/css/meanmenu.css">
    <link rel="stylesheet" type="text/css" href="{{ asset('frontend') }}/assets/css/style.css">

    <link rel="stylesheet" type="text/css" href="{{asset('vendor/cookie-consent/css/cookie-consent.css')}}">

    <style>
         /* Toast Notification Styling */
         .toast-notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 5px;
            color: white;
            font-weight: 500;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            z-index: 9999;
            opacity: 0;
            transform: translateX(100%);
            transition: all 0.3s ease;
         }

         .toast-notification.show {
            opacity: 1;
            transform: translateX(0);
         }

         .toast-notification.success {
            background: #28a745; /* Green */
         }

         .toast-notification.error {
            background: #dc3545; /* Red */
         }
      </style>
</head>
<body>

<!-- sidebar area start -->
<div class="sidebar__area">
    <div class="sidebar__wrapper">
        <div class="sidebar__close">
            <button class="sidebar__close-btn" id="sidebar__close-btn">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="sidebar__content">
            <div class="mb-20 sidebar__logo">
                <a href="{{ route('home')}}"><img src="{{ getSettingValue('web_logo') ? asset('uploads').'/'.getSettingValue('web_logo') : '' }}" alt="Design-Monks"></a>
            </div>
            <div class="mobile-menu fix"></div>
            <div class="mb-20 sidebar__contact mt-30">
                <h4>Contact Info</h4>
                <ul>
                    <li class="d-flex align-items-center">
                        <div class="mb-1 sidebar__contact-icon mr-15">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="sidebar__contact-text">
                            <a target="_blank"
                            href="javascript:void(0)">{{ getSettingValue('head_address') }}</a>
                        </div>
                    </li>
                    <li class="d-flex align-items-center">
                        <div class="mb-1 sidebar__contact-icon mr-15">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="sidebar__contact-text">
                            <a  href="javascript:void(0)">{{ getSettingValue('phone') }}</a>
                        </div>
                    </li>
                    <li class="d-flex align-items-center">
                        <div class="sidebar__contact-icon mr-15">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="sidebar__contact-text">
                            <a  href="javascript:void(0)"><span
                                    class="__cf_email__">{{ getSettingValue('email') }}</span></a>
                        </div>
                    </li>
                </ul>
            </div>
            <div class="sidebar__social">
                <ul>
                    @if(getSettingValue('facebook'))
                    <li><a href="{{ getSettingValue('facebook') }}" target="_blank"><i class="fab fa-facebook-f"></i></a></li>
                    @endif
                    @if(getSettingValue('youtube'))
                    <li><a href="{{ getSettingValue('youtube') }}" target="_blank"><i class="fab fa-youtube"></i></a></li>
                    @endif
                    @if(getSettingValue('instagram'))
                    <li><a href="{{ getSettingValue('instagram') }}" target="_blank"><i class="fab fa-instagram"></i></a></li>
                    @endif
                    @if(getSettingValue('linkedin'))
                    <li><a href="{{ getSettingValue('linkedin') }}" target="_blank"><i class="fab fa-linkedin"></i></a></li>
                    @endif
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- sidebar area end -->
@include('frontend.partials.header')
@include('frontend.partials.advertise_popup')
<main>
    @yield('content')
</main>
@include('frontend.partials.footer')

<!-- Jquery JS Link -->
<script src="{{ asset('frontend') }}/assets/js/jquery.min.js"></script>
<!-- Bootstrap JS Link -->
<script src="{{ asset('frontend') }}/assets/js/popper.min.js"></script>
<script src="{{ asset('frontend') }}/assets/js/bootstrap.min.js"></script>
<!-- carousel slider JS -->
<script src="{{ asset('frontend') }}/assets/js/owl.carousel.min.js"></script>
<script src="{{ asset('frontend') }}/assets/js/jquery.slicknav.js"></script>
<script src="{{ asset('frontend') }}/assets/js/slick.min.js"></script>
<script src="{{ asset('frontend') }}/assets/js/wow.min.js"></script>
<script src="{{ asset('frontend') }}/assets/js/waypoints.min.js"></script>
<script src="{{ asset('frontend') }}/assets/js/isotope.pkgd.min.js"></script>
<script src="{{ asset('frontend') }}/assets/js/counterup.min.js"></script>
<script src="{{ asset('frontend') }}/assets/js/jquery.meanmenu.min.js"></script>
<script src="{{ asset('frontend') }}/assets/js/jquery.magnific-popup.min.js"></script>
<!-- Custom JS Link -->
<script src="{{ asset('frontend') }}/assets/js/custom.js"></script>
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

</script>
    @stack('scripts')

      @include('frontend.common.contact_js')
      @include('frontend.common.subscribe_js')
      @include('frontend.partials.budget_booking_js')
</body>
</html>
