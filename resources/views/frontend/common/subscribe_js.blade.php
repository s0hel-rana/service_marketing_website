<script>
    $(document).ready(function() {
        $('#subscribe-form').on('submit', function(e) {
            e.preventDefault();
            
            const $form = $(this);
            const $submitBtn = $('#submit-btn-subscribe');
            const $toast = $('#toast-subscribe');
            
            $submitBtn.prop('disabled', true);
            
            $.ajax({
                url: "{{ route('subscribe.store') }}",
                method: "POST",
                data: $form.serialize(),
                success: function(response) {
                    // Show success toast
                    showToast('You have successfully subscribed!', 'success');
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
            const $toast = $('#toast-subscribe');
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