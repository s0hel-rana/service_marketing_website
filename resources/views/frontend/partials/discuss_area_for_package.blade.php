<style>
.budget-btn .budget-select.active {
    background-color: #ff7368;
    color: #fff;
    border-color: #ff7368;
}
</style>

<div class="container">
    <div class="row">
        <!-- Left side profile info -->
        <div class="mb-3 col-lg-6 col-md-6">
            <div class="p-0 bg-transparent profile-history">
                <h4 id="selected_item_name">{{ $serviceType->name ?? '' }}</h4>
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
                        <div class="row">
                            <div class="form-group col-lg-12">
                                <select id="item_id" class="form-select form-control">
                                    <option value="">-- Select Item --</option>
                                        @foreach ($serviceTypes as $item)
                                            <option
                                                value="{{ $item->id }}"
                                                data-type="{{ get_class($item) }}"
                                                data-name="{{ $item->name }}"
                                            >
                                                {{ $item->name }}
                                            </option>
                                        @endforeach
                                </select>
                            </div>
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

                            <!-- Hidden inputs -->
                            <input type="hidden" name="item_type" id="item_type" value="{{ $serviceType ? get_class($serviceType) : '' }}">
                            <input type="hidden" name="item_id" id="item_parent_id" value="{{ $serviceType->id ?? '' }}">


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

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.cta-btn').forEach(button => {
        button.addEventListener('click', function() {
            const serviceId = this.dataset.id;
            const serviceType = this.dataset.type;
            const serviceName = this.dataset.name;

            // Update form fields in discuss area
            const formItemId = document.getElementById('item_parent_id');
            const formItemType = document.getElementById('item_type');
            const formItemSelect = document.getElementById('item_id');
            const formNameDisplay = document.getElementById('selected_item_name');

            if (formItemId && formItemType && formItemSelect && formNameDisplay) {
                formItemId.value = serviceId;
                formItemType.value = serviceType;
                formNameDisplay.textContent = serviceName;

                // Update the dropdown selection
                for (let i = 0; i < formItemSelect.options.length; i++) {
                    if (formItemSelect.options[i].value == serviceId) {
                        formItemSelect.selectedIndex = i;
                        break;
                    }
                }

                // Smooth scroll to the form
                document.querySelector('.discuss-area').scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
});
</script>
