
$(document).ready(function () {

    // Mobile navigation
    $("#mobileMenuToggle").on("click", function () {

        const isOpen = $("#mainNavigation").hasClass("mobile-open");

        $("#mainNavigation").toggleClass("mobile-open");
        $(this).toggleClass("active");

        $(this).attr("aria-expanded", !isOpen);

        $(this).attr(
            "aria-label",
            isOpen ? "Open navigation menu" : "Close navigation menu"
        );

    });


    // Services dropdown
    $(".dropdown-toggle").on("click", function (e) {

        e.preventDefault();
        e.stopPropagation();

        const dropdown = $(this).closest(".has-dropdown");
        const isOpen = dropdown.hasClass("dropdown-open");

        $(".has-dropdown")
            .removeClass("dropdown-open")
            .find(".dropdown-toggle")
            .attr("aria-expanded", "false");

        if (!isOpen) {

            dropdown.addClass("dropdown-open");

            $(this).attr("aria-expanded", "true");

        }

    });


    // Close dropdown when clicking outside
    $(document).on("click", function (e) {

        if (!$(e.target).closest(".has-dropdown").length) {

            $(".has-dropdown")
                .removeClass("dropdown-open")
                .find(".dropdown-toggle")
                .attr("aria-expanded", "false");

        }

    });


    // Close mobile menu after clicking a navigation link
    $("#mainNavigation a").on("click", function () {

        $("#mainNavigation").removeClass("mobile-open");

        $("#mobileMenuToggle")
            .removeClass("active")
            .attr("aria-expanded", "false")
            .attr("aria-label", "Open navigation menu");

    });


    // Close mobile navigation when resizing to desktop
    $(window).on("resize", function () {

        if ($(window).width() > 900) {

            $("#mainNavigation").removeClass("mobile-open");

            $("#mobileMenuToggle")
                .removeClass("active")
                .attr("aria-expanded", "false")
                .attr("aria-label", "Open navigation menu");

        }

    });

});
