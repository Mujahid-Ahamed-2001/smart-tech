
/* =========================================
   DASHBOARD DEMO LOADING
   Simulated loading for client prototype
========================================= */

$(document).ready(function () {

    const loadingCards = $('.st-demo-loading');

    loadingCards.each(function (index) {

        const card = $(this);

        // Stagger the loading animations
        const delay = 700 + (index * 250);

        setTimeout(function () {

            card.addClass('st-loaded');

            card.attr('aria-busy', 'false');

        }, delay);

    });

});
