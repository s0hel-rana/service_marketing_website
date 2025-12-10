<!-- Toast Notification (Top-Right) -->
<div id="toast" class="toast-notification"></div>
<!-- Contact Form -->
<div class="contact-form">
    <form method="post" action="{{ route('contact.store') }}">
        @csrf
        <div class="row">
            <div class="form-group col-lg-6 col-md-12 col-sm-12">
                <input type="text" name="name" placeholder="Full Name">
            </div>
            <div class="form-group col-lg-6 col-md-12 col-sm-12">
                <input type="email" name="email" placeholder="Email Address" required style="text-transform: lowercase;" oninput="this.value = this.value.toLowerCase();">
            </div>
            <div class="form-group col-lg-12">
                <input type="text" name="subject" placeholder="Subject">
            </div>
            <div class="form-group col-lg-12">
                <textarea name="message" placeholder="Message"></textarea>
            </div>
            <div class="form-group col-lg-12">
                <button class="default-btn" type="submit" id="submit-btn"><span class="btn-title">Send Message</span></button>
            </div>
        </div>
    </form>
</div>
