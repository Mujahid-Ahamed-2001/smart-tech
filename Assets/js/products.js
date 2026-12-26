
$(document).ready(function () {


    function filterProducts() {

        const search = $("#productsSearch").val().trim().toLowerCase();
        const minPrice = parseInt($("#priceMin").val(), 10);
        const maxPrice = parseInt($("#priceMax").val(), 10);

        const categories = [];
        $(".filter-category:checked").each(function () {
            categories.push($(this).val());
        });

        const stock = [];
        $(".filter-stock:checked").each(function () {
            stock.push($(this).val());
        });

        let shown = 0;

        $(".product-card").each(function () {

            const $card = $(this);
            const name = $card.attr("data-name");
            const category = $card.attr("data-category");
            const price = parseInt($card.attr("data-price"), 10);
            const inStock = $card.attr("data-stock");

            let show = true;

            if (search !== "" && name.indexOf(search) === -1) {
                show = false;
            }

            if (categories.length > 0 && categories.indexOf(category) === -1) {
                show = false;
            }

            if (stock.length > 0 && stock.indexOf(inStock) === -1) {
                show = false;
            }

            if (price < minPrice || price > maxPrice) {
                show = false;
            }

            $card.toggle(show);

            if (show) {
                shown++;
            }

        });

        $("#productsShown").text(shown);
        $("#productsEmpty").toggle(shown === 0);

    }


    $("#productsSearch").on("input", function () {
        filterProducts();
    });

    $("#productsSearchForm").on("submit", function (e) {

        e.preventDefault();
        filterProducts();

        $("html, body").stop().animate(
            {
                scrollTop: $(".products-main").offset().top - 80
            },
            600
        );

    });


    $(".filter-all").on("change", function () {

        $(".filter-category").prop("checked", false);
        $(this).prop("checked", true);

        filterProducts();

    });

    $(".filter-category").on("change", function () {

        const anyChecked = $(".filter-category:checked").length > 0;

        $(".filter-all").prop("checked", !anyChecked);

        filterProducts();

    });

    $(".filter-stock").on("change", function () {
        filterProducts();
    });


    function formatPrice(price) {
        return "LKR " + Number(price).toLocaleString("en-US");
    }

    $("#priceMin, #priceMax").on("input", function () {

        let minPrice = parseInt($("#priceMin").val(), 10);
        let maxPrice = parseInt($("#priceMax").val(), 10);

        if (minPrice > maxPrice) {

            if ($(this).attr("id") === "priceMin") {
                minPrice = maxPrice;
                $("#priceMin").val(minPrice);
            } else {
                maxPrice = minPrice;
                $("#priceMax").val(maxPrice);
            }

        }

        $("#priceMinText").text(formatPrice(minPrice));
        $("#priceMaxText").text(formatPrice(maxPrice));

        filterProducts();

    });


    $("#productsReset").on("click", function () {

        $("#productsSearch").val("");
        $(".filter-category, .filter-stock").prop("checked", false);
        $(".filter-all").prop("checked", true);

        $("#priceMin").val($("#priceMin").attr("min"));
        $("#priceMax").val($("#priceMax").attr("max"));
        $("#priceMinText").text(formatPrice($("#priceMin").val()));
        $("#priceMaxText").text(formatPrice($("#priceMax").val()));

        filterProducts();

    });


    $("#productsSort").on("change", function () {

        const sort = $(this).val();
        const $cards = $(".product-card").get();

        $cards.sort(function (a, b) {

            const $a = $(a);
            const $b = $(b);

            if (sort === "price-low") {
                return $a.attr("data-price") - $b.attr("data-price");
            }

            if (sort === "price-high") {
                return $b.attr("data-price") - $a.attr("data-price");
            }

            if (sort === "name") {
                return $a.attr("data-name").localeCompare($b.attr("data-name"));
            }

            return $a.attr("data-order") - $b.attr("data-order");

        });

        $("#productsList").append($cards);

    });


    $(".products-view-btn").on("click", function () {

        const view = $(this).attr("data-view");

        $(".products-view-btn").removeClass("active");
        $(this).addClass("active");

        $("#productsList").toggleClass("products-list-view", view === "list");

    });

});
