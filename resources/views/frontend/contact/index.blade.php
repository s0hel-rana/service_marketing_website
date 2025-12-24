@extends('frontend.layouts')
@section('content')
    <!-- Banner Section -->
    <section class="mb-5 banner-area package-banner">
        <div class="container">
            <div class="row justify-content-center">
                <div class="mb-4 text-center col-xl-9 col-lg-12 col-md-12">
                    <div class="breadcrum-two">
                        <ul>
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li><i class="fa fa-chevron-right"></i></li>
                            <li><a href="javascript:void(0);">Contact Us</a></li>
                        </ul>
                    </div>
                    <h1 class="banner-title">{{ getSettingValue('contact_page_title') }}</h1>
                    <div class="mt-3 description-title">
                        <p>{{ getSettingValue('contact_content') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Calendar Booking Section -->
    <section class="contact-area">
        <div class="mb-0 calender-section">
            <div class="container">
                <div class="text-center content-box mb-30">
                    <h2 class="title">Book A Calendar</h2>
                </div>
                <div class="calender-carousel owl-carousel">
                    {{-- @foreach ($books as $book)
                        <div class="p-3 rounded calender-item p-xl-4">
                            <i class="mb-3 fa fa-quote-left fa-2x"></i>
                            <p>{{ $book->description }}</p>
                            <div class="d-flex align-items-center">
                                <img src="{{ asset($book->image) }}" class="flex-shrink-0 img-fluid rounded-circle" loading="lazy" alt="{{ $book->name }}">
                                <div class="d-flex justify-content-between w-100 ps-3">
                                    <div>
                                        <h6 class="mb-1">{{ \Illuminate\Support\Str::limit($book->name, 18, '...') }}</h6>
                                        <small>{{ $book->designation }}</small>
                                    </div>
                                    <div>
                                        <a href="javascript:void(0);"
                                           class="default-btn open-calendar-modal"
                                           data-id="{{ $book->id }}"
                                           data-name="{{ $book->name }}">
                                           <span>Let's Talk</span> <i class="fas fa-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach --}}

                    @foreach ($books as $book)
                        <div class="p-3 rounded calender-item p-xl-4">
                            <i class="mb-1 fa fa-quote-left fa-2x"></i>

                            <div class="text-center book-calendar-flex">

                               <img src="{{ asset($book->image) }}" class="img-fluid rounded-circle d-inline-block" loading="lazy" alt="{{ $book->name }}">
                                <div class="my-2">
                                    <h6 class="mb-1">{{ \Illuminate\Support\Str::limit($book->name, 18, '...') }}</h6>
                                    <small>{{ $book->designation }}</small>
                                </div>
                                <p class="py-2">{{ $book->description }}</p>
                                 <div class="text-center book-c-btn">
                                    <a href="javascript:void(0);"
                                        class="default-btn open-calendar-modal"
                                        data-id="{{ $book->id }}"
                                        data-name="{{ $book->name }}">
                                        <span>Let's Talk</span> <i class="fas fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Contact Info & Form -->
        <div class="container">
            <div class="mb-5 text-center section-heading">
                <h3 class="sub-title">Need any help?</h3>
                <h2 class="section-title">Get in touch with us</h2>
            </div>
            <div class="pb-5 row align-items-center">
                <div class="mb-4 col-md-6">
                    <div class="contact_info">
                        <div class="gap-2 info_item d-flex align-items-baseline">
                            <i class="fas fa-home"></i>
                            <div>
                                <h6>Address :</h6>
                                <p>{{ getSettingValue('address') }}</p>
                            </div>
                        </div>
                        <div class="gap-2 info_item d-flex align-items-baseline">
                            <i class="fas fa-headphones"></i>
                            <div>
                                <h6><a href="tel:{{ getSettingValue('phone') }}">{{ getSettingValue('phone') }}</a></h6>
                                <p>Mon to Sat 9am to 6 pm</p>
                            </div>
                        </div>
                        <div class="gap-2 info_item d-flex align-items-baseline">
                            <i class="fas fa-envelope"></i>
                            <div>
                                <h6><a href="mailto:{{ getSettingValue('email') }}">{{ getSettingValue('email') }}</a></h6>
                                <p>Send us your query anytime!</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mb-4 col-md-6">
                    @include('frontend.common.contact')
                </div>
            </div>
        </div>

        <!-- Partners & Map -->
        <div class="marquee-wrapper">
            <div class="mb-4 text-center section-heading">
                <h3 class="sub-title">Companies we worked with</h3>
            </div>
            <div class="marquee-wrapper-linear">
                @foreach ([$partners, $partners] as $partnerGroup)
                    <ul>
                        @foreach ($partnerGroup as $partner)
                            <li><img src="{{ asset($partner->image) }}" alt=""></li>
                        @endforeach
                    </ul>
                @endforeach
            </div>
        </div>
        <div class="col-md-12 pt-50 mt--5">
            <iframe src="{{ getSettingValue('google_link') }}" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
    </section>

    <section class="discuss-area">
        @include('frontend.partials.discuss_area')
    </section>

    <!-- Calendar Modal -->
    <div class="modal fade" id="calendarModal" tabindex="-1" aria-labelledby="calendarModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="calendarModalLabel">Let's Talk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="px-2 pt-1 alert-container"></div>

                <form id="calendarForm">
                    @csrf
                    <input type="hidden" name="book_id" id="bookIdInput">
                    <div class="modal-body">
                        <div class="mb-2">
                            <label class="form-label">Your Name</label>
                            <input type="text" name="user_name" class="form-control" placeholder="Enter Your Name" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Your Email</label>
                            <input type="email" name="user_email" class="form-control" placeholder="Enter Your Email" required style="text-transform: lowercase;" oninput="this.value = this.value.toLowerCase();">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Your Phone</label>
                            <input type="tel" name="user_phone" class="form-control" placeholder="Enter Your Phone" required pattern="^[0-9+]+$" oninput="this.value = this.value.replace(/[^0-9+]/g, '');">
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Your LinkedIn URL</label>
                            <input type="text" name="user_linkedin" class="form-control" placeholder="Enter Your LinkedIn" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Your Website URL</label>
                            <input type="text" name="user_website" class="form-control" placeholder="Enter Your Website" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label">Message</label>
                            <textarea name="message" class="form-control" rows="2"></textarea>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" id="calendarSubmitBtn" class="btn btn-primary w-100">Submit & Continue</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    let selectedBookId = null;

    // Open modal
    document.querySelectorAll('.open-calendar-modal').forEach(btn => {
        btn.addEventListener('click', function () {
            selectedBookId = this.dataset.id;
            const name = this.dataset.name;

            document.getElementById('bookIdInput').value = selectedBookId;

            const form = document.getElementById('calendarForm');
            form.reset();
            document.querySelector('#calendarModal .alert-container').innerHTML = '';

            document.getElementById('calendarModalLabel').innerText = `Let's Talk with ${name}`;
            new bootstrap.Modal(document.getElementById('calendarModal')).show();
        });
    });

    // Submit form
    document.getElementById('calendarForm').addEventListener('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const submitBtn = document.getElementById('calendarSubmitBtn');
        const alertContainer = document.querySelector('#calendarModal .alert-container');

        submitBtn.disabled = true;
        submitBtn.innerText = 'Submitting...';
        alertContainer.innerHTML = '';

        fetch("{{ route('save.calendar.form') }}", {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            submitBtn.disabled = false;
            submitBtn.innerText = 'Submit & Continue';

            if (data.status === 'success') {
                alertContainer.innerHTML = `<div class="text-center alert alert-success">${data.message}</div>`;
                setTimeout(() => {
                    const modal = bootstrap.Modal.getInstance(document.getElementById('calendarModal'));
                    modal.hide();
                    window.location.href = `/calendar-view/${selectedBookId}`;
                }, 1500);
            } else {
                alertContainer.innerHTML = `<div class="text-center alert alert-danger">Something went wrong. Please try again.</div>`;
            }
        })
        .catch(err => {
            console.error(err);
            submitBtn.disabled = false;
            submitBtn.innerText = 'Submit & Continue';
            alertContainer.innerHTML = `<div class="text-center alert alert-danger">An error occurred. Please try again.</div>`;
        });
    });
});
</script>
@endpush
