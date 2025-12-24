<style>
.budget-btn .budget-select.active {
    background-color: #ff7368;
    color: #fff;
    border-color: #ff7368;
}
</style>

<div class="container">
    <div class="row">
        <div class="col-md-12">
            <div class="item">
                @empty($row->category)
                    <span class="text-muted">No Category</span>
                @else
                    {{ $row->category->name }}
                @endempty
            </div>
        </div>

        <!-- Left side profile info -->
        <div class="mb-3 col-lg-6 col-md-6">
            <div class="p-0 bg-transparent profile-history">
                <h4>{{ $row->title ?? '' }}</h4>
                <ul class="py-2">
                    <li><i class="fas fa-check-circle me-1"></i>Expect a response from us within 24 hours</li>
                </ul>
                <div class="mt-2 profile-his-two">
                    <div class="profile-his-two-img">
                        <img src="{{ asset('frontend')}}/assets/img/book_1.png" alt="form_img">
                    </div>
                    <div class="mt-3 profile-his-two-des">
                        <h3 class="text-white">Dr. Shah Siddique</h3>
                        <h5 class="text-white sub-title">CEO & Founder</h5>
                    </div>
                    <div class="mt-3 book-a-call">
                        <a href="tel:+44 (0) 238 052 8262"><i class="fab fa-whatsapp"></i> +44 (0) 238 052 8262</a>
                        <br>
                        <a href="tel:+44 (0) 238 052 8262"><span>Book a Call Directly</span></a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right side form -->
        <div class="mb-3 col-lg-6 col-md-6">
            <div class="p-0 bg-transparent call-to-action-form">
                <div class="contact-form">

                    <!-- Success message -->
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form action="{{ route('project_book.submit') }}" method="post">
                        @csrf
                        <input type="hidden" name="timezone" id="timezone">
                        <div class="row">
                            <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                <label for="name">Full Name</label>
                                <input type="text" name="name" id="name" placeholder="Full Name" required>
                            </div>
                            <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                <label for="email">Email Address</label>
                                <input type="email"
                                            name="email"
                                            placeholder="Email Address"
                                            required
                                            style="text-transform: lowercase;"
                                            oninput="this.value = this.value.toLowerCase();">
                            </div>
                            <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                <label for="phone">Phone/Whatsapp Number</label>
                                <input type="tel"
                                            name="phone"
                                            placeholder="01700000000"
                                            required
                                            pattern="^[0-9+]+$"
                                            oninput="this.value = this.value.replace(/[^0-9+]/g, '');">
                            </div>
                            <div class="form-group col-lg-6 col-md-6 col-sm-12">
                                <label for="LinkedIn">LinkedIn URL</label>
                                <input type="text" name="linkedin" id="LinkedIn" placeholder="LinkedIn">
                            </div>
                            <div class="form-group col-lg-12 col-md-12 col-sm-12">
                                <label for="website">Website URL</label>
                                <input type="text" name="website" id="website" placeholder="Website Link">
                            </div>

                            <input type="hidden" name="type" value="project_budget">

                            <!-- Budget -->
                            <div class="form-group col-lg-12">
                                <p class="mb-2">Project Budget</p>
                                <div class="budget-btn">
                                    @foreach (explode(',', getSettingValue('project_budget')) as $item)
                                        <button class="default-btn default-outline budget-select" type="button" data-value="{{ $item }}">{{ $item }}</button>
                                    @endforeach
                                </div>
                                <input type="hidden" name="budget" id="budget-input">
                            </div>

                            <!-- Message -->
                            <div class="form-group col-lg-12">
                                <label for="message">Project Details</label>
                                <textarea class="h-90" name="message" id="message" placeholder="Project Details" required></textarea>
                            </div>

                            <!-- Hidden item info -->
                            <input type="hidden" name="item_id" value="{{ $row->id ?? '' }}">
                            <input type="hidden" name="item_type" value="{{ $row ? get_class($row) : '' }}">

                            <!-- Submit -->
                            <div class="form-group col-lg-12">
                                <button class="default-btn" type="submit">
                                    <span class="btn-title">Let's Connect</span> <i class="fas fa-arrow-right"></i>
                                </button>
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
