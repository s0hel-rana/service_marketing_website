        <style>
            .budget-btn .budget-select.active {
                background-color: #ff7368;
                color: #fff;
                border-color: #ff7368;
            }
        </style>
        <div class="container">
            <div class="row align-items-center">
                <div class="mb-3 col-lg-6 col-md-6">
                    <div class="profile-history">
                        <img src="{{ asset('frontend') }}/assets/img/project-pro.png" alt="project">
                        <h3 class="mt-4 text-white sub-title">{{ getSettingValue('ai_content') }}</h3>
                        <div class="mt-auto profile-btn">
                            <a class="default-btn" href="{{ getSettingValue('ai_ask_link') }}">
                                <span class="me-2">  Ask Questions </span>
                                <img src="{{ asset('frontend') }}/assets/img/tedbot.png" alt="tedbot">
                            </a>
                        </div>
                    </div>
                </div>
                <div class="mb-3 col-lg-6 col-md-6">
                    <div class="call-to-action-form">
                        <div class="contact-form">
                            <!-- Success message -->
                            @if(session('success'))
                                <div class="alert alert-success">{{ session('success') }}</div>
                            @endif

                            <form action="{{ route('project_book.submit') }}" method="post">
                                @csrf
                                <input type="hidden" name="timezone" id="timezone">
                                <div class="row">
                                    <div class="form-group col-lg-6 col-md-12 col-sm-12">
                                        <input type="text" name="name" placeholder="Full Name" required>
                                    </div>
                                    <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                        <input type="email"
                                            name="email"
                                            placeholder="Email Address"
                                            required
                                            style="text-transform: lowercase;"
                                            oninput="this.value = this.value.toLowerCase();">
                                    </div>

                                    <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                        <input type="tel"
                                            name="phone"
                                            placeholder="01700000000"
                                            required
                                            pattern="^[0-9+]+$"
                                            oninput="this.value = this.value.replace(/[^0-9+]/g, '');">
                                    </div>
                                    <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                        <input type="text" name="linkedin" placeholder="LinkedIn URL" required>
                                    </div>
                                    <input type="hidden" name="type" value="client_budget">
                                    <div class="form-group col-lg-12">
                                        <p class="mb-2">Project Budget</p>
                                        <div class="budget-btn">
                                            @foreach (explode(',', getSettingValue('project_budget')) as $key => $item)
                                                <button class="default-btn default-outline budget-select" type="button" data-value="{{ $item }}">{{ $item }}</button>
                                            @endforeach
                                        </div>
                                        <input type="hidden" name="budget" id="budget-input">
                                    </div>

                                    <div class="form-group col-lg-12">
                                        <textarea name="message" placeholder="Project Details" required></textarea>
                                    </div>

                                    <div class="form-group col-lg-12">
                                        <button class="default-btn" type="submit"><span class="btn-title">Let's Connect</span> <i class="fas fa-arrow-right"></i></button>
                                    </div>
                                </div>
                            </form>
                        </div>

                    </div>
                </div>

            </div>
        </div>
<!-- Budget JS -->
<script>
document.querySelectorAll('.budget-select').forEach(button => {
    button.addEventListener('click', function() {
        document.getElementById('budget-input').value = this.dataset.value;
        document.querySelectorAll('.budget-select').forEach(btn => btn.classList.remove('active'));
        this.classList.add('active');
    });
});

// Optional: preselect first budget button
let firstBudgetBtn = document.querySelector('.budget-select');
if(firstBudgetBtn) firstBudgetBtn.click();

// Get timezone
let timezone = Intl.DateTimeFormat().resolvedOptions().timeZone;
document.getElementById('timezone').value = timezone;
</script>
