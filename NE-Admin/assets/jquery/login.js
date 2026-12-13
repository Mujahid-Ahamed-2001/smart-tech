
$(document).ready(function () {

    // Toggle Password Visibility
    $("#togglePassword").on("click", function () {

        var passwordInput = $("#password");
        var icon = $(this).find("i");

        if (passwordInput.attr("type") === "password") {

            passwordInput.attr("type", "text");

            icon.removeClass("ri-eye-line")
                .addClass("ri-eye-off-line");

        } else {

            passwordInput.attr("type", "password");

            icon.removeClass("ri-eye-off-line")
                .addClass("ri-eye-line");

        }

    });


    // Login Form Submission
    $("#login-form").on("submit", function (e) {

        e.preventDefault();

        var form = $(this);
        var url = form.attr("action");
        var submitBtn = $("#login-btn");

        // Show Loading
        function showLoading() {
            submitBtn.prop("disabled", true);
            submitBtn.find(".btn-text").hide();
            submitBtn.find(".btn-loader").show();
        }

        // Hide Loading
        function hideLoading() {
            submitBtn.prop("disabled", false);
            submitBtn.find(".btn-loader").hide();
            submitBtn.find(".btn-text").show();
        }

        $.ajax({

            url: url,
            type: "POST",
            data: form.serialize(),
            dataType: "json",

            beforeSend: function () {
                showLoading();
            },

            success: function (response) {

                if (response.status == 1) {

                    toastr.success(response.message, "Success");
                    

                    setTimeout(function () {
                        hideLoading();
                        window.location.href = response.redirect;
                    }, 2000);

                } else {

                    toastr.error(response.message, "Error");

                    hideLoading();

                }

            },

            error: function () {

                toastr.error(
                    "Oops! Something went wrong.",
                    "Error"
                );

                hideLoading();

            }

        });

    });

});
