<script>
$(document).ready(function () {

    // Budget button select
    $(document).on("click", ".budget-select", function () {
        $(".budget-select").removeClass("active");
        $(this).addClass("active");
        $("#budget-input").val($(this).data("value"));
    });

    // Submit form
    $("#contact-form").on("submit", function (e) {
        e.preventDefault();

        $.ajax({
            url: "{{ route('project_book.submit') }}",
            method: "POST",
            data: $(this).serialize(),
            success: function (response) {
                alert(response.message); // or show success div
                $("#contact-form")[0].reset();
                $(".budget-select").removeClass("active");
            },
            error: function (xhr) {
                if (xhr.responseJSON?.errors) {
                    let errors = xhr.responseJSON.errors;
                    let firstError = Object.values(errors)[0][0];
                    alert(firstError);
                } else {
                    alert("Something went wrong. Try again!");
                }
            }
        });
    });

});
</script>
