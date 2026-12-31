
<?php
$productUrl = site_url('/products');

$savePercent = 0;

if (!empty($product['old_price']) && $product['old_price'] > $product['price']) {
    $savePercent = round(($product['old_price'] - $product['price']) / $product['old_price'] * 100);
}

$paragraphs = explode("\n\n", $product['long_description']);
?>

<section class="product-detail">

    <div class="product-container">

        <nav class="product-breadcrumb" aria-label="Breadcrumb">
            <a href="<?= e(site_url('/')) ?>">Home</a>
            <i class="ti ti-chevron-right"></i>
            <a href="<?= e($productUrl) ?>">Products</a>
            <i class="ti ti-chevron-right"></i>
            <span class="product-breadcrumb-category"><?= e($product['category']) ?></span>
            <i class="ti ti-chevron-right"></i>
            <span class="product-breadcrumb-current"><?= e($product['name']) ?></span>
        </nav>


        <div class="product-top">

            <div class="product-gallery">

                <div class="product-main-image">

                    <?php if (!empty($product['badge'])): ?>
                        <span class="product-badge <?= $product['badge'] === 'New' ? 'product-badge-new' : '' ?>">
                            <?= e($product['badge']) ?>
                        </span>
                    <?php endif; ?>

                    <?php if (!empty($product['images'])): ?>

                        <img
                            src="<?= e(asset_url($product['images'][0])) ?>"
                            alt="<?= e($product['name']) ?>"
                            id="productMainImage"
                        >

                        <button type="button" class="product-zoom" data-izimodal-open="#productImageModal" aria-label="View large image">
                            <i class="ti ti-arrows-maximize"></i>
                        </button>

                        <?php if (count($product['images']) > 1): ?>
                            <button type="button" class="product-arrow product-arrow-prev" aria-label="Previous image">
                                <i class="ti ti-chevron-left"></i>
                            </button>
                            <button type="button" class="product-arrow product-arrow-next" aria-label="Next image">
                                <i class="ti ti-chevron-right"></i>
                            </button>
                        <?php endif; ?>

                    <?php else: ?>
                        <i class="ti <?= e($product['icon']) ?> product-main-placeholder"></i>
                    <?php endif; ?>

                </div>

                <?php if (count($product['images']) > 1): ?>

                    <div class="product-thumbs">

                        <?php foreach ($product['images'] as $index => $image): ?>

                            <button
                                type="button"
                                class="product-thumb <?= $index === 0 ? 'active' : '' ?>"
                                data-image="<?= e(asset_url($image)) ?>"
                                aria-label="Show image <?= $index + 1 ?>"
                            >
                                <img src="<?= e(asset_url($image)) ?>" alt="" loading="lazy">
                            </button>

                        <?php endforeach; ?>

                    </div>

                <?php endif; ?>

            </div>


            <div class="product-info">

                <span class="product-category-pill"><?= e($product['category']) ?></span>

                <h1><?= e($product['name']) ?></h1>

                <p class="product-short"><?= e($product['short_description']) ?></p>

                <div class="product-price">

                    <strong>LKR <?= number_format($product['price']) ?></strong>

                    <?php if ($savePercent > 0): ?>
                        <del>LKR <?= number_format($product['old_price']) ?></del>
                        <span class="product-save">Save <?= e($savePercent) ?>%</span>
                    <?php endif; ?>

                </div>

                <div class="product-highlights">

                    <?php foreach ($product['highlights'] as $highlight): ?>

                        <div class="product-highlight">
                            <i class="ti <?= e($highlight['icon']) ?>"></i>
                            <span><?= e($highlight['title']) ?></span>
                        </div>

                    <?php endforeach; ?>

                </div>

                <div class="product-actions">

                    <a href="<?= e(site_url('/contact-us')) ?>" class="product-btn product-btn-primary">
                        <i class="ti ti-shopping-cart"></i>
                        Get a Quote
                    </a>

                    <a href="https://wa.me/94767526911" class="product-btn product-btn-outline" target="_blank" rel="noopener">
                        <i class="ti ti-brand-whatsapp"></i>
                        Contact Sales
                    </a>

                </div>

                <ul class="product-meta">

                    <?php if ($product['stock_status'] === 1): ?>
                        <li class="product-meta-stock">
                            <i class="ti ti-circle-check"></i>
                            In Stock
                        </li>
                    <?php else: ?>
                        <li class="product-meta-out">
                            <i class="ti ti-package-off"></i>
                            Out of Stock
                        </li>
                    <?php endif; ?>

                    <?php if ($product['installation']): ?>
                        <li>
                            <i class="ti ti-truck-delivery"></i>
                            Installation Available
                        </li>
                    <?php endif; ?>

                    <li>
                        <i class="ti ti-shield-check"></i>
                        <?= e($product['warranty']) ?>
                    </li>

                </ul>

            </div>

        </div>


        <div class="product-tabs">
            <a href="#description" class="product-tab active">Description</a>
            <a href="#features" class="product-tab">Features</a>
            <a href="#specifications" class="product-tab">Specifications</a>
            <a href="#reviews" class="product-tab">Reviews (<?= count($product['reviews']) ?>)</a>
        </div>


        <div class="product-section product-about">

            <div class="product-about-left">

                <div id="description" class="product-anchor">

                    <h2>Product Description</h2>

                    <?php foreach ($paragraphs as $paragraph): ?>
                        <p class="product-text"><?= e($paragraph) ?></p>
                    <?php endforeach; ?>

                </div>

                <div id="features" class="product-anchor">

                    <h2>Key Features</h2>

                    <div class="product-features">

                        <?php foreach ($product['features'] as $feature): ?>

                            <div class="product-feature">
                                <i class="ti <?= e($feature['icon']) ?>"></i>
                                <div>
                                    <h3><?= e($feature['title']) ?></h3>
                                    <p><?= e($feature['text']) ?></p>
                                </div>
                            </div>

                        <?php endforeach; ?>

                    </div>

                </div>

            </div>

            <div class="product-about-right">

                <div class="product-benefits">

                    <h3><i class="ti ti-target-arrow"></i> Benefits</h3>

                    <ul>
                        <?php foreach ($product['benefits'] as $benefit): ?>
                            <li>
                                <i class="ti ti-check"></i>
                                <?= e($benefit) ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                </div>

                <div class="product-help">
                    <i class="ti ti-headset"></i>
                    <div>
                        <h3>Need Help Choosing?</h3>
                        <p>Our team will help you find the right product for your business.</p>
                        <a href="<?= e(site_url('/contact-us')) ?>">
                            Talk to Our Team
                            <i class="ti ti-arrow-right"></i>
                        </a>
                    </div>
                </div>

            </div>

        </div>


        <?php if (!empty($product['ideal_for'])): ?>

            <div class="product-ideal">

                <h2>Ideal For</h2>

                <div class="product-ideal-list">

                    <?php foreach ($product['ideal_for'] as $item): ?>

                        <div class="product-ideal-item">
                            <i class="ti <?= e($item['icon']) ?>"></i>
                            <span><?= e($item['title']) ?></span>
                        </div>

                    <?php endforeach; ?>

                </div>

            </div>

        <?php endif; ?>


        <div class="product-section product-bottom">

            <div id="specifications" class="product-anchor">

                <h2>Technical Specifications</h2>

                <table class="product-specs">
                    <?php foreach ($product['specifications'] as $label => $value): ?>
                        <tr>
                            <th><?= e($label) ?></th>
                            <td><?= e($value) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>

            </div>

            <div class="product-cta">

                <i class="ti <?= e($product['icon']) ?> product-cta-icon"></i>

                <h2>Ready to Get Started?</h2>

                <p>Get the <?= e($product['name']) ?> for your business. Our team will send you a quotation today.</p>

                <a href="<?= e(site_url('/contact-us')) ?>" class="product-btn product-btn-white">
                    Get a Quote Now
                    <i class="ti ti-arrow-right"></i>
                </a>

            </div>

        </div>


        <div id="reviews" class="product-section product-anchor">

            <h2>Customer Reviews</h2>

            <?php if (!empty($product['reviews'])): ?>

                <div class="product-reviews">

                    <?php foreach ($product['reviews'] as $review): ?>

                        <div class="product-review">
                            <div class="product-review-stars">
                                <?php for ($star = 1; $star <= 5; $star++): ?>
                                    <i class="ti ti-star <?= $star <= $review['rating'] ? 'active' : '' ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <p><?= e($review['review_text']) ?></p>
                            <strong><?= e($review['customer_name']) ?></strong>
                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="product-no-reviews">
                    <i class="ti ti-message"></i>
                    <p>No reviews yet for this product.</p>
                </div>

            <?php endif; ?>

        </div>

        <a href="<?= e($productUrl) ?>" class="product-back">
            <i class="ti ti-arrow-left"></i>
            Back to Products
        </a>

    </div>

</section>


<?php if (!empty($product['images'])): ?>

    <div id="productImageModal" class="product-image-modal" aria-hidden="true">

        <button type="button" class="product-modal-close" data-izimodal-close aria-label="Close">
            <i class="ti ti-x"></i>
        </button>

        <img
            src="<?= e(asset_url($product['images'][0])) ?>"
            alt="<?= e($product['name']) ?>"
            id="productModalImage"
        >

    </div>

<?php endif; ?>
