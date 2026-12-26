
$(document).ready(function () {


    /* =====================================
       PROJECT FILTER
    ===================================== */

    $(".projects-filter").on("click", function () {

        const filter = $(this).attr("data-filter");

        // Change the active button
        $(".projects-filter")
            .removeClass("active")
            .attr("aria-pressed", "false");

        $(this)
            .addClass("active")
            .attr("aria-pressed", "true");

        // Find the cards to show
        let $cards = $(".projects-card");

        if (filter !== "all") {
            $cards = $cards.filter('[data-category="' + filter + '"]');
        }

        // Hide all cards, then show only the matching cards
        $(".projects-card").stop(true, true).hide();
        $cards.fadeIn(300);

        // Show a message when there are no projects
        $(".projects-empty").toggle($cards.length === 0);

    });


    $(".projects-modal").iziModal({
        width: 760,
        radius: 14,
        padding: 0,
        zindex: 2000,
        overlayColor: "rgba(0, 0, 0, 0.7)",
        transitionIn: "comingIn",
        transitionOut: "comingOut"
    });

});
