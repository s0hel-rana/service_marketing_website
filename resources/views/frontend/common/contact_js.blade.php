<script>
    $(document).ready(function() {
        $('#contact-form').on('submit', function(e) {
            e.preventDefault();

            const $form = $(this);
            const $submitBtn = $('#submit-btn');
            const $toast = $('#toast');

            $submitBtn.prop('disabled', true);

            $.ajax({
                url: "{{ route('contact.store') }}",
                method: "POST",
                data: $form.serialize(),
                success: function(response) {
                    // Show success toast
                    showToast('Your message has been sent successfully!', 'success');
                    $form[0].reset(); // Reset form
                },
                error: function(xhr) {
                    // Show error toast
                    let errorMessage = 'An error occurred. Please try again.';
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        errorMessage = Object.values(xhr.responseJSON.errors).join(', ');
                    }
                    showToast(errorMessage, 'error');
                },
                complete: function() {
                    $submitBtn.prop('disabled', false);
                }
            });
        });

        // Toast function
        function showToast(message, type) {
            const $toast = $('#toast');
            $toast.text(message)
                .removeClass('success error')
                .addClass(type)
                .addClass('show');

            // Hide after 5 seconds
            setTimeout(() => {
                $toast.removeClass('show');
            }, 5000);
        }
    });
</script>
