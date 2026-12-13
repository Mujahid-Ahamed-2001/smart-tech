
$(document).ready(function () {

    /* =====================================
       TESTIMONIAL NAVIGATION
    ===================================== */

    $(".testimonial-dot").on("click", function () {

        const slideIndex = parseInt($(this).attr("data-slide"), 10);

        $(".testimonial-dot")
            .removeClass("active")
            .attr("aria-pressed", "false");

        $(this)
            .addClass("active")
            .attr("aria-pressed", "true");

        $(".testimonial-card")
            .removeClass("active")
            .eq(slideIndex)
            .addClass("active");

    });


    /* =====================================
       CONTACT FORM - TEMPORARY
    ===================================== */

    $("#homeContactForm").on("submit", function (e) {

        e.preventDefault();

        // Backend submission will be implemented later.
        alert("The contact form will be connected soon.");

    });
    // Initialize first testimonial
    $(".testimonial-card").removeClass("active").first().addClass("active");

    $(".testimonial-dot")
        .removeClass("active")
        .attr("aria-pressed", "false")
        .first()
        .addClass("active")
        .attr("aria-pressed", "true");

});
