<div class="modal fade" id="login" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="login-register-border" id="loginbox">
                    <div class="login-register-content">
                        <div class="login-register-title mb-20">
                            <h2>Login</h2>
                            <p>Welcome back! Please enter your username and password to login. </p>
                        </div>
                        <div class="login-register-style login-register-pr">
                            <form action="{{ route('login') }}" method="post">
                                @csrf
                                <div class="login-register-input">
                                    <input type="email" class="input @error('email') is-invalid @enderror"
                                        name="email" value="{{ old('email') }}" required
                                        placeholder="Enter Email Address">
                                    @error('email')
                                        <span class="invalid-feedback"
                                            role="alert"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>
                                <div class="login-register-input">
                                    <input type="password"class="password @error('password') is-invalid @enderror"
                                        name="password" required placeholder="Password">
                                </div>
                                <div class="remember-me-btn">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <input id="checkbox" type="checkbox">
                                            <label for="checkbox">Remember me</label>
                                        </div>
                                        <div class="forgot">
                                            <a href="{{ route('password.request') }}" class="forgot-pass">Forgot
                                                password?</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="btn-style-3 mt-15">
                                    <button class="btn" type="submit">Login</button>
                                </div>
                                {{-- <div class="signup-link text-center mt-20">Don’t have any account? <a
                                        onClick="$('#loginbox').hide(); $('#signupbox').show()">Register now</a></div> --}}
                            </form>
                        </div>
                    </div>
                </div>
                <div class="login-register-border" id="signupbox" style="display:none;">
                    <div class="login-register-content">
                        <div class="login-register-title mb-20">
                            <h2>Register</h2>

                            <div class="social-icon mt-3 mb-3">
                                <a href="javascript:void(0)">
                                    <i class="fab fa-google"></i>
                                </a>
                                <a href="javascript:void(0)">
                                    <i class="fab fa-facebook"></i>
                                </a>
                                <a href="javascript:void(0)">
                                    <i class="fab fa-instagram"></i>
                                </a>
                                <a href="javascript:void(0)">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                            </div>

                            <p>
                                <span>or use your email for registration</span>
                            </p>
                        </div>
                        <div class="login-register-style login-register-pr">
                            <form action="#" method="post">
                                <div class="login-register-input">
                                    <input type="text" name="user-name" placeholder="Username ">
                                </div>
                                <div class="login-register-input">
                                    <input type="text" name="user-email" placeholder="Email address">
                                </div>
                                <div class="login-register-input">
                                    <input type="password" name="user-password" placeholder="Password">
                                </div>

                                <div class="login-register-input">
                                    <input type="password" name="conf-password" placeholder="confirm-password">
                                </div>
                                <div class="mt-10 text-end">
                                    <input id="Accept" type="checkbox">
                                    <label for="Accept" class="color-1">Accept terms and conditions</label>

                                </div>
                                <div class="btn-style-3 mt-15">
                                    <button class="btn" type="button">Submit</button>
                                </div>
                                <div class="signup-link text-center mt-20">Alrady have a account? <a id="signinlink"
                                        href="#" onclick="$('#signupbox').hide(); $('#loginbox').show()">Login
                                        now</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
            <!-- <div class="modal-footer">
          <button type="button" class="modal-btn-two" data-bs-dismiss="modal">Close</button>
          <button type="button" class="  modal-btn-two">Save changes</button>
       </div> -->
        </div>
    </div>
</div>
