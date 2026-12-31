
<section class="products-hero">

    <div class="products-container products-hero-grid">

        <div class="products-hero-content">

            <nav class="products-breadcrumb" aria-label="Breadcrumb">
                <a href="<?= e(site_url('/')) ?>">Home</a>
                <i class="ti ti-chevron-right"></i>
                <span>Products</span>
            </nav>

            <h1>Our <span>Products</span></h1>

            <p>
                Explore our range of reliable IT products and business
                solutions for your organization.
            </p>

            <form class="products-search" id="productsSearchForm" role="search">
                <i class="ti ti-search"></i>
                <input
                    type="search"
                    id="productsSearch"
                    placeholder="Search products..."
                    aria-label="Search products"
                >
                <button type="submit" aria-label="Search">
                    <i class="ti ti-search"></i>
                </button>
            </form>

        </div>

        <div class="products-hero-image">
            <?php if (!empty($heroImage)): ?>
                <img src="<?= e(asset_url($heroImage)) ?>" alt="Smart Tech products">
            <?php endif; ?>
        </div>

    </div>

</section>


<section class="products-main">

    <div class="products-container products-layout">

        <aside class="products-sidebar">

            <div class="filter-box">

                <h3><i class="ti ti-stack-2"></i> Categories</h3>

                <label class="filter-option">
                    <input type="checkbox" class="filter-all" checked>
                    <span class="filter-name">All Products</span>
                    <span class="filter-count">(<?= count($products) ?>)</span>
                </label>

                <?php foreach ($categories as $category): ?>

                    <label class="filter-option">
                        <input type="checkbox" class="filter-category" value="<?= e($category['slug']) ?>">
                        <span class="filter-name"><?= e($category['name']) ?></span>
                        <span class="filter-count">(<?= e($category['count']) ?>)</span>
                    </label>

                <?php endforeach; ?>

            </div>

            <div class="filter-box">

                <h3><i class="ti ti-tag"></i> Price Range</h3>

                <div class="price-slider">
                    <input
                        type="range"
                        id="priceMin"
                        min="<?= e($minPrice) ?>"
                        max="<?= e($maxPrice) ?>"
                        step="500"
                        value="<?= e($minPrice) ?>"
                        aria-label="Minimum price"
                    >
                    <input
                        type="range"
                        id="priceMax"
                        min="<?= e($minPrice) ?>"
                        max="<?= e($maxPrice) ?>"
                        step="500"
                        value="<?= e($maxPrice) ?>"
                        aria-label="Maximum price"
                    >
                </div>

                <div class="price-values">
                    <span id="priceMinText">LKR <?= number_format($minPrice) ?></span>
                    <span id="priceMaxText">LKR <?= number_format($maxPrice) ?></span>
                </div>

            </div>

            <div class="filter-box">

                <h3><i class="ti ti-package"></i> Availability</h3>

                <label class="filter-option">
                    <input type="checkbox" class="filter-stock" value="1">
                    <span class="filter-name">In Stock</span>
                    <span class="filter-count">(<?= e($inStockCount) ?>)</span>
                </label>

                <label class="filter-option">
                    <input type="checkbox" class="filter-stock" value="0">
                    <span class="filter-name">Out of Stock</span>
                    <span class="filter-count">(<?= e($outOfStockCount) ?>)</span>
                </label>

            </div>

            <button type="button" class="products-reset" id="productsReset">
                <i class="ti ti-filter-off"></i>
                Clear Filters
            </button>

        </aside>


        <div class="products-content">

            <div class="products-toolbar">

                <p class="products-count">
                    Showing <strong id="productsShown"><?= count($products) ?></strong>
                    of <?= count($products) ?> products
                </p>

                <div class="products-toolbar-right">

                    <label for="productsSort">Sort by:</label>
                    <select id="productsSort">
                        <option value="newest">Newest</option>
                        <option value="price-low">Price: Low to High</option>
                        <option value="price-high">Price: High to Low</option>
                        <option value="name">Name: A to Z</option>
                    </select>

                    <div class="products-view">
                        <button type="button" class="products-view-btn active" data-view="grid" aria-label="Grid view">
                            <i class="ti ti-layout-grid"></i>
                        </button>
                        <button type="button" class="products-view-btn" data-view="list" aria-label="List view">
                            <i class="ti ti-list"></i>
                        </button>
                    </div>

                </div>

            </div>


            <div class="products-list" id="productsList">

                <?php foreach ($products as $product): ?>

                    <article
                        class="product-card"
                        data-category="<?= e($product['category_slug']) ?>"
                        data-price="<?= e($product['price']) ?>"
                        data-stock="<?= e($product['stock_status']) ?>"
                        data-name="<?= e(strtolower($product['name'])) ?>"
                        data-order="<?= e($product['display_order']) ?>"
                    >

                        <a href="<?= e(site_url('/products/' . $product['slug'])) ?>" class="product-card-image">

                            <?php if (!empty($product['badge'])): ?>
                                <span class="product-badge <?= $product['badge'] === 'New' ? 'product-badge-new' : '' ?>">
                                    <?= e($product['badge']) ?>
                                </span>
                            <?php endif; ?>

                            <?php if (!empty($product['images'])): ?>
                                <img
                                    src="<?= e(asset_url($product['images'][0])) ?>"
                                    alt="<?= e($product['name']) ?>"
                                    loading="lazy"
                                >
                            <?php else: ?>
                                <i class="ti <?= e($product['icon']) ?> product-card-placeholder"></i>
                            <?php endif; ?>

                        </a>

                        <div class="product-card-content">

                            <span class="product-card-category"><?= e($product['category']) ?></span>

                            <h3>
                                <a href="<?= e(site_url('/products/' . $product['slug'])) ?>">
                                    <?= e($product['name']) ?>
                                </a>
                            </h3>

                            <p><?= e($product['short_description']) ?></p>

                            <div class="product-card-price">
                                <strong>LKR <?= number_format($product['price']) ?></strong>

                                <?php if ($product['stock_status'] === 0): ?>
                                    <span class="product-stock-out">Out of Stock</span>
                                <?php endif; ?>
                            </div>

                            <a href="<?= e(site_url('/products/' . $product['slug'])) ?>" class="product-card-button">
                                View Details
                                <i class="ti ti-arrow-right"></i>
                            </a>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>

            <div class="products-empty" id="productsEmpty">
                <i class="ti ti-package-off"></i>
                <h3>No products found</h3>
                <p>Try a different search or clear the filters.</p>
            </div>

        </div>

    </div>

</section>
