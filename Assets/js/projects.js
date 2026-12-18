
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

});
