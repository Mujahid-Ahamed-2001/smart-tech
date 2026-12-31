
$(document).ready(function () {


    $(".faq-item.open .faq-answer").show();

    $(".faq-question").on("click", function () {

        const $item = $(this).closest(".faq-item");
        const isOpen = $item.hasClass("open");

        $(".faq-item")
            .removeClass("open")
            .find(".faq-question")
            .attr("aria-expanded", "false");

        $(".faq-answer").stop().slideUp(250);

        if (!isOpen) {

            $item.addClass("open");
            $(this).attr("aria-expanded", "true");
            $item.find(".faq-answer").stop().slideDown(250);

        }

    });

});
