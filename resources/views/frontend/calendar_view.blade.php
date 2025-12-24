@extends('frontend.layouts')

@section('content')
<section class="mt-100">
    <div class="container">

        {{-- Calendar Iframe --}}
        <iframe
            src="{{ $book->calender_link }}"
            width="100%"
            height="600"
            frameborder="0"
            style="border:0;"
            allowfullscreen
            loading="lazy">
        </iframe>

        {{-- Copy Full Calendar Link --}}
        <div class="mt-3 mb-3">
            <div class="input-group">
                <input id="calendarLinkInput"
                       type="text"
                       value="{{ url('calendar-view/'.$book->id) }}"
                       class="form-control"
                       readonly
                       onclick="this.select();">

                <button class="btn btn-primary" onclick="copyCalendarLink()">Copy</button>
            </div>
        </div>

    </div>

    {{-- Calendar Booking Section --}}
    <div class="mb-0 calender-section">
        <div class="container">
            <div class="text-center content-box mb-30">
                <h2 class="title">Book A Calendar</h2>
            </div>

            <div class="calender-carousel owl-carousel">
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
            </div>
        </div>
    </div>

    {{-- Modal --}}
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
</section>
@endsection

@push('scripts')
@include('frontend.partials.budget_booking_js')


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
<script>

// Copy Calendar Link
function copyCalendarLink() {
    const input = document.getElementById("calendarLinkInput");
    input.select();
    navigator.clipboard.writeText(input.value).then(() => alert("Link copied successfully!"));
}
</script>
@endpush
