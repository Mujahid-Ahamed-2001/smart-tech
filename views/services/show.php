
<?php
$paragraphs = explode("\n\n", $service['long_description']);
?>

<section class="services-hero">

    <div class="services-hero-shape"></div>

    <div class="services-hero-image">
        <?php if (!empty($service['image'])): ?>
            <img src="<?= e(asset_url($service['image'])) ?>" alt="<?= e($service['name']) ?>">
        <?php else: ?>
            <i class="ti <?= e($service['icon']) ?> services-hero-placeholder"></i>
        <?php endif; ?>
    </div>

    <div class="services-container">

        <div class="services-hero-content">

            <nav class="services-breadcrumb" aria-label="Breadcrumb">
                <a href="<?= e(site_url('/')) ?>">Home</a>
                <i class="ti ti-chevron-right"></i>
                <a href="<?= e(site_url('/services')) ?>">Services</a>
                <i class="ti ti-chevron-right"></i>
                <span><?= e($service['name']) ?></span>
            </nav>

            <h1><?= e($service['name']) ?></h1>

            <p><?= e($service['short_description']) ?></p>

            <div class="services-hero-buttons">
                <a href="<?= e(site_url('/contact-us')) ?>" class="services-btn services-btn-primary">
                    Get a Free Quote
                    <i class="ti ti-arrow-right"></i>
                </a>
                <a href="https://wa.me/94767526911" class="services-btn services-btn-light" target="_blank" rel="noopener">
                    <i class="ti ti-brand-whatsapp"></i>
                    Chat on WhatsApp
                </a>
            </div>

        </div>

    </div>

</section>


<section class="services-section">

    <div class="services-container service-layout">

        <div class="service-main">

            <span class="services-eyebrow">SERVICE OVERVIEW</span>

            <h2>About This Service</h2>

            <?php foreach ($paragraphs as $paragraph): ?>
                <p class="service-text"><?= e($paragraph) ?></p>
            <?php endforeach; ?>

            <div class="service-includes">

                <h3>What&rsquo;s Included</h3>

                <ul>
                    <?php foreach ($service['includes'] as $item): ?>
                        <li>
                            <i class="ti ti-circle-check"></i>
                            <?= e($item) ?>
                        </li>
                    <?php endforeach; ?>
                </ul>

            </div>

            <h2 class="service-subtitle">Why Choose Our <?= e($service['name']) ?></h2>

            <div class="service-features">

                <?php foreach ($service['features'] as $feature): ?>

                    <div class="service-feature">
                        <i class="ti <?= e($feature['icon']) ?>"></i>
                        <h3><?= e($feature['title']) ?></h3>
                        <p><?= e($feature['text']) ?></p>
                    </div>

                <?php endforeach; ?>

            </div>

        </div>


        <aside class="service-sidebar">

            <div class="service-sidebar-box">

                <h3>Our Services</h3>

                <ul class="service-menu">
                    <?php foreach ($services as $item): ?>
                        <li>
                            <a
                                href="<?= e(site_url('/services/' . $item['slug'])) ?>"
                                class="<?= $item['slug'] === $service['slug'] ? 'active' : '' ?>"
                            >
                                <i class="ti <?= e($item['icon']) ?>"></i>
                                <?= e($item['name']) ?>
                                <i class="ti ti-chevron-right service-menu-arrow"></i>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>

            </div>

            <div class="service-help">

                <i class="ti ti-headset service-help-icon"></i>

                <h3>Need Help?</h3>

                <p>Talk to our team for free advice and a quotation.</p>

                <a href="https://wa.me/94767526911" class="services-btn services-btn-white" target="_blank" rel="noopener">
                    <i class="ti ti-brand-whatsapp"></i>
                    +94 76 752 6911
                </a>

            </div>

        </aside>

    </div>

</section>


<section class="services-section services-section-grey">

    <div class="services-container">

        <div class="services-heading">
            <span class="services-eyebrow">HOW WE WORK</span>
            <h2>Simple Steps, Great Results</h2>
            <span class="services-heading-line"></span>
        </div>

        <div class="process-grid">

            <?php foreach ($process as $index => $step): ?>

                <div class="process-step">
                    <span class="process-number"><?= $index + 1 ?></span>
                    <i class="ti <?= e($step['icon']) ?>"></i>
                    <h3><?= e($step['title']) ?></h3>
                    <p><?= e($step['text']) ?></p>
                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>


<section class="services-section">

    <div class="services-container service-faq-container">

        <div class="services-heading">
            <span class="services-eyebrow">FAQ</span>
            <h2>Frequently Asked Questions</h2>
            <span class="services-heading-line"></span>
        </div>

        <div class="service-faq">

            <?php foreach ($service['faqs'] as $index => $faq): ?>

                <div class="faq-item <?= $index === 0 ? 'open' : '' ?>">

                    <button type="button" class="faq-question" aria-expanded="<?= $index === 0 ? 'true' : 'false' ?>">
                        <?= e($faq['question']) ?>
                        <i class="ti ti-plus faq-icon"></i>
                    </button>

                    <div class="faq-answer">
                        <p><?= e($faq['answer']) ?></p>
                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>


<section class="services-cta-section">

    <div class="services-container">

        <div class="services-cta">

            <div>
                <h2>Ready to Get Started?</h2>
                <p>Get a free consultation and quotation for <?= e($service['name']) ?>.</p>
            </div>

            <div class="services-cta-buttons">
                <a href="<?= e(site_url('/contact-us')) ?>" class="services-btn services-btn-white">
                    Get a Free Quote
                    <i class="ti ti-arrow-right"></i>
                </a>
                <a href="https://wa.me/94767526911" class="services-btn services-btn-whatsapp" target="_blank" rel="noopener">
                    <i class="ti ti-brand-whatsapp"></i>
                    WhatsApp
                </a>
            </div>

        </div>

    </div>

</section>
