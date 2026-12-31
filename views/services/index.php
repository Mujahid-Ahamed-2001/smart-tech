
<section class="services-hero">

    <div class="services-hero-shape"></div>

    <div class="services-hero-image">
        <?php if (!empty($heroImage)): ?>
            <img src="<?= e(asset_url($heroImage)) ?>" alt="Smart Tech services">
        <?php endif; ?>
    </div>

    <div class="services-container">

        <div class="services-hero-content">

            <nav class="services-breadcrumb" aria-label="Breadcrumb">
                <a href="<?= e(site_url('/')) ?>">Home</a>
                <i class="ti ti-chevron-right"></i>
                <span>Services</span>
            </nav>

            <h1>Technology Solutions That Power Your Business</h1>

            <p>
                From networking and CCTV to IT support and smart homes,
                we deliver reliable technology services across Sri Lanka.
            </p>

            <a href="<?= e(site_url('/contact-us')) ?>" class="services-btn services-btn-primary">
                Get a Free Quote
                <i class="ti ti-arrow-right"></i>
            </a>

        </div>

    </div>

</section>


<section class="services-section">

    <div class="services-container">

        <div class="services-heading">
            <span class="services-eyebrow">OUR SERVICES</span>
            <h2>What We Do</h2>
            <span class="services-heading-line"></span>
        </div>

        <div class="services-grid">

            <?php foreach ($services as $service): ?>

                <a href="<?= e(site_url('/services/' . $service['slug'])) ?>" class="service-box">

                    <span class="service-box-icon">
                        <i class="ti <?= e($service['icon']) ?>"></i>
                    </span>

                    <h3><?= e($service['name']) ?></h3>

                    <p><?= e($service['short_description']) ?></p>

                    <span class="service-box-link">
                        Learn More
                        <i class="ti ti-arrow-right"></i>
                    </span>

                </a>

            <?php endforeach; ?>

        </div>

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


<section class="services-cta-section">

    <div class="services-container">

        <div class="services-cta">

            <div>
                <h2>Not Sure Which Service You Need?</h2>
                <p>Talk to our team. We will help you find the right solution for your business.</p>
            </div>

            <div class="services-cta-buttons">
                <a href="<?= e(site_url('/contact-us')) ?>" class="services-btn services-btn-white">
                    Contact Us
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
