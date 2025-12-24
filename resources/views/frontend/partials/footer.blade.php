<footer class="footer-area">
    <div class="container">
        <div class="footer-top">
            <div class="row">
                <div class="col-lg-5 col-md-6">
                    <h3>Let Get Stared With Us. Call Us Now!</h3>
                </div>
                <div class="offset-lg-1 col-lg-6 col-md-6">
                    <div class="toll-free ">
                        <div class="head-icon"> <i class="fas fa-headphones-alt"></i></div>
                       <div class="toll-contact">
                        <div>

                            <small>Toll Free Call</small>
                        </div>
                            <h3><a href="tel:{{ getSettingValue('phone') }}"> <i class="fab fa-whatsapp"></i> {{ getSettingValue('phone') }}</a></h3>

                       </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
    <div class="container">
        <div class="mt-4 footer-middle">
            <div class="row">
                <div class="col-lg-4 col-md-6 col-sm-6">
                    <div class="footer-link pe-lg-5 pe-md-0">
                        <div class="footer-desctiption ">
                            <h3 class="footer-title">
                                Newsletter
                            </h3>

                            <div class="footer-desctiption">
                                <p>{!! getSettingValue('footer_content') !!}</p>
                            </div>
                            <div class="mt-3 footer-link">
                              <a href="mailto: {{ getSettingValue('email') }}"><i class="fas fa-envelope"></i> {{ getSettingValue('email') }}</a>
                            </div>
                            <div id="toast-subscribe" class="toast-notification"></div>
                            <form class="subscribe-form" id="subscribe-form">
                                @csrf
                                <input type="email"  class="form-input-two" name="email"  placeholder="mail Address..." style="text-transform: lowercase;"
           oninput="this.value = this.value.toLowerCase();">
                                 <button type="submit" id="submit-btn-subscribe" class="sec-btn-two">
                                        <i class="fa-solid fa-paper-plane"></i>
                                </button>
                            </form>

                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-6">
                    <div class="footer-link">
                        <div class="footer-desctiption ">
                            <h3 class="footer-title">
                                Quick Links
                            </h3>
                            <ul>
                                <li><a href="{{ route('home') }}">Home</a></li>
                                <li><a href="{{ route('about') }}"> About Us</a></li>
                                <li><a href="{{ route('service-customers') }}"> Customer Profiles</a></li>
                                <li><a href="{{ route('service') }}"> Services</a></li>
                                <li><a href="{{ route('package') }}"> Packages</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-3 col-sm-6">
                    <div class="footer-link">
                        <div class="footer-desctiption ">
                            <h3 class="footer-title">
                                Quick Links
                            </h3>
                            <ul>
                                <li><a href="{{ route('case-study') }}"> Case Studies</a></li>
                                <li><a href="{{ route('blog') }}"> Blog</a></li>
                                <li><a href="{{ route('contact') }}"> Contact</a></li>
                                <li><a href="{{ route('frontend.privacy')}}"> Privacy & Policy</a></li>
                                <li><a href="{{ route('frontend.terms')}}"> Terms & Conditions</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="footer-link">
                        <div class="footer-desctiption footer-address">
                            <h3 class="footer-title">
                               Our Office
                            </h3>
                            <ul>
                                <li>Head Office</li>
                                <li><a href="javascript:void(0)">{{ getSettingValue('head_address') }} </a></li>
                            </ul>
                            <div class="divider"><hr></div>
                            <ul>
                                <li>Sub Office</li>
                                <li><a href="javascript:void(0)">{{ getSettingValue('sub_address') }}</a></li>
                            </ul>
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
    <div class="footer-bottom ">
        <div class="container">
            <div class="row align-items-center">
                <div class="my-2 col-md-3">
                  <div class="footer-logo">
                      <a href="{{ route('home') }}">
                          <img src="{{ getSettingValue('web_logo') ? asset('uploads').'/'.getSettingValue('web_logo') : '' }}" alt="logo">
                      </a>
                  </div>
                </div>
                  <div class="my-2 col-md-6 text-lg-center text-md-center">
                      <p >©{{ date('Y') }} <a class="text-decoration-underline" href="https://timerni.com/">Timerni</a> All Rights Reserved</p>
                  </div>
                  <div class="my-2 col-md-3">
                      <div class="social-icon">
                        @if(getSettingValue('youtube'))
                            <a href="{{ getSettingValue('youtube') }}" target="_blank">
                                <i class="fab fa-youtube"></i>
                            </a>
                        @endif
                        @if(getSettingValue('facebook'))
                            <a href="{{ getSettingValue('facebook') }}" target="_blank">
                              <i class="fab fa-facebook"></i>
                          </a>
                        @endif
                          @if(getSettingValue('instagram'))
                          <a href="{{ getSettingValue('instagram') }}" target="_blank">
                              <i class="fab fa-instagram"></i>
                          </a>
                          @endif
                          @if(getSettingValue('linkedin'))
                          <a href="{{ getSettingValue('linkedin') }}" target="_blank">
                              <i class="fab fa-linkedin-in"></i>
                          </a>
                          @endif
                      </div>
                  </div>
              </div>
        </div>



    </div>
</footer>
