<section class="about-hero">

    <div class="about-hero-shape"></div>

    <div class="about-hero-image">
        <?php if (!empty($heroImage)): ?>
            <img
                src="<?= e(asset_url($heroImage)) ?>"
                alt="Smart Tech office and server room"
            >
        <?php endif; ?>
    </div>

    <div class="about-container">

        <div class="about-hero-content">

            <span class="about-eyebrow about-eyebrow-light">About Us</span>

            <h1>
                Empowering Businesses
                with Reliable IT &amp;
                Technology Solutions
            </h1>

            <p>
                We deliver innovative, secure and scalable technology
                solutions to help businesses in Sri Lanka work smarter,
                more efficiently and grow with confidence.
            </p>

            <a href="<?= e(site_url('/services')) ?>" class="about-btn about-btn-primary">
                Our Services
                <i class="ti ti-arrow-right"></i>
            </a>

        </div>

    </div>

</section>


<!-- =========================================
     WHO WE ARE SECTION
========================================= -->

<section class="about-who about-section">

    <div class="about-container who-container">

        <div class="who-image">
            <?php if (!empty($whoImage)): ?>
                <img
                    src="<?= e(asset_url($whoImage)) ?>"
                    alt="Smart Tech office"
                    loading="lazy"
                >
            <?php endif; ?>
        </div>

        <div class="who-content">

            <span class="about-eyebrow">Who We Are</span>

            <h2>Your Trusted Technology Partner</h2>

            <p>
                Smart Tech is a Sri Lanka-based technology solutions provider,
                specializing in IT infrastructure, networking, business systems and
                hardware solutions. We help organizations of all sizes build a
                stronger, more connected and more productive workplace.
            </p>

            <div class="who-stats">

                <?php foreach ($stats as $stat): ?>

                    <div class="who-stat">
                        <i class="ti <?= e($stat['icon']) ?>"></i>
                        <h3><?= e($stat['number']) ?></h3>
                        <span><?= e($stat['label']) ?></span>
                    </div>

                <?php endforeach; ?>

            </div>

        </div>

    </div>

</section>


<section class="about-mission">

    <div class="about-container mission-grid">

        <div class="mission-card">

            <div class="mission-icon">
                <i class="ti ti-target-arrow"></i>
            </div>

            <div>
                <h3>Our Mission</h3>
                <p>
                    To deliver practical, reliable and innovative
                    technology solutions that empower businesses
                    to operate more efficiently and achieve their goals.
                </p>
            </div>

        </div>

        <div class="mission-card mission-card-vision">

            <div class="mission-icon">
                <i class="ti ti-eye"></i>
            </div>

            <div>
                <h3>Our Vision</h3>
                <p>
                    To be a leading and most trusted technology
                    solutions provider in Sri Lanka, known for quality,
                    innovation and long-term client partnerships.
                </p>
            </div>

        </div>

    </div>

</section>


<section class="about-why about-section">

    <div class="about-container">

        <div class="about-heading">

            <h2>Why Choose Smart Tech?</h2>

            <p>
                We go beyond just providing products-we deliver complete end-to-end
                solutions with a focus on your business growth.
            </p>

        </div>

        <div class="why-grid">

            <?php foreach ($reasons as $reason): ?>

                <div class="why-item">

                    <div class="why-icon">
                        <i class="ti <?= e($reason['icon']) ?>"></i>
                    </div>

                    <h3><?= e($reason['title']) ?></h3>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>


<section class="about-expertise">

    <div class="about-container expertise-container">

        <div class="about-heading">

            <h2>Our Expertise</h2>

            <p>
                A complete range of technology solutions to
                support your business operations.
            </p>

        </div>

        <div class="expertise-grid">

            <?php foreach ($expertise as $item): ?>

                <div class="expertise-card">

                    <i class="ti <?= e($item['icon']) ?>"></i>

                    <h3><?= e($item['title']) ?></h3>

                    <p><?= e($item['description']) ?></p>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<section class="about-values">

    <div class="about-container values-container">

        <div class="about-heading">

            <h2>Our Values</h2>

            <p>The principles that drive everything we do.</p>

        </div>

        <div class="values-grid">

            <?php foreach ($values as $value): ?>

                <div class="value-item">

                    <i class="ti <?= e($value['icon']) ?>"></i>

                    <h3><?= e($value['title']) ?></h3>

                    <p><?= e($value['description']) ?></p>

                </div>

            <?php endforeach; ?>

        </div>

    </div>

</section>

<section class="about-cta-section">

    <div class="about-container">

        <div class="about-cta">

            <h2>
                Let&rsquo;s Build a Smarter<br>
                Business Together
            </h2>

            <p>
                Get in touch with our team to discuss your
                requirements and find the right solution for your business.
            </p>

            <a href="<?= e(site_url('/contact-us')) ?>" class="about-btn about-btn-white">
                Contact Us
                <i class="ti ti-arrow-right"></i>
            </a>

        </div>

    </div>

</section>
