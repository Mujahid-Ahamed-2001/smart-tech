
$(document).ready(function () {


    function showImage(index) {

        const $thumbs = $(".product-thumb");

        if (!$thumbs.length) {
            return;
        }

        if (index < 0) {
            index = $thumbs.length - 1;
        }

        if (index >= $thumbs.length) {
            index = 0;
        }

        const image = $thumbs.eq(index).attr("data-image");

        $("#productMainImage, #productModalImage").attr("src", image);

        $thumbs.removeClass("active");
        $thumbs.eq(index).addClass("active");

    }

    $(".product-thumb").on("click", function () {
        showImage($(this).index());
    });

    $(".product-arrow-prev").on("click", function () {
        showImage($(".product-thumb.active").index() - 1);
    });

    $(".product-arrow-next").on("click", function () {
        showImage($(".product-thumb.active").index() + 1);
    });


    $(".product-tab").on("click", function (e) {

        const $target = $($(this).attr("href"));

        if (!$target.length) {
            return;
        }

        e.preventDefault();

        $(".product-tab").removeClass("active");
        $(this).addClass("active");

        $("html, body").stop().animate(
            {
                scrollTop: $target.offset().top - 90
            },
            700
        );

    });


    if ($("#productImageModal").length) {

        $("#productImageModal").iziModal({
            width: 900,
            radius: 14,
            padding: 0,
            zindex: 2000,
            overlayColor: "rgba(0, 0, 0, 0.8)",
            transitionIn: "comingIn",
            transitionOut: "comingOut"
        });

    }

});
