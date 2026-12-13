
<!-- =========================================
     HERO SECTION
========================================= -->

<section class="home-hero">

    <div class="home-container hero-container">

        <div class="hero-content">

            <span class="hero-eyebrow">SMART TECH SOLUTIONS</span>

            <h1>
                Smart Solutions.<br>
                <span>Stronger Connections.</span>
            </h1>

            <p class="hero-description">
                We provide reliable and cutting-edge technology solutions
                to keep your business connected, secure, and future-ready.
            </p>

            <div class="hero-highlights">

                <div class="hero-highlight">
                    <i class="fa-solid fa-screwdriver-wrench"></i>
                    <span>Expert Technicians</span>
                </div>

                <div class="hero-highlight">
                    <i class="fa-solid fa-shield-halved"></i>
                    <span>Quality Products</span>
                </div>

                <div class="hero-highlight">
                    <i class="fa-solid fa-headset"></i>
                    <span>Reliable Support</span>
                </div>

            </div>

            <div class="hero-buttons">

                <a href="#services" class="home-btn home-btn-primary">
                    Our Services
                </a>

                <a href="#contact" class="home-btn home-btn-outline">
                    Get a Quote
                </a>

            </div>

        </div>

        <div class="hero-image">

            <img
                src="<?= e(asset_url('images/logo/logo.png')) ?>"
                alt="Smart Tech Solutions"
            >

        </div>

    </div>

</section>


<!-- =========================================
     SERVICES SECTION
========================================= -->

<section class="home-services home-section" id="services">

    <div class="home-container">

        <div class="home-section-heading">

            <span class="section-eyebrow">OUR SERVICES</span>

            <h2>
                Technology Solutions<br>
                That Power Your Business
            </h2>

            <span class="section-heading-line"></span>

        </div>


        <div class="services-grid">

            <?php foreach ($services as $service): ?>

                <a
                    href="<?= e(site_url('/services')) ?>"
                    class="service-card"
                >

                    <div class="service-icon">
                        <i class="ti <?= e($service['icon']) ?>"></i>
                    </div>

                    <h3><?= e($service['title']) ?></h3>

                    <p><?= e($service['description']) ?></p>

                </a>

            <?php endforeach; ?>

        </div>


        <div class="section-button-wrapper">

            <a href="<?= e(site_url('/services')) ?>" class="home-btn home-btn-primary">
                View All Services
            </a>

        </div>

    </div>

</section>


<!-- =========================================
     PROJECTS SECTION
========================================= -->

<section class="home-projects home-section" id="projects">

    <div class="home-container">

        <div class="home-section-heading">

            <span class="section-eyebrow">OUR PROJECTS</span>

            <h2>Some of Our Recent Projects</h2>

            <span class="section-heading-line"></span>

        </div>


        <div class="projects-grid">

            <?php foreach ($projects as $project): ?>

                <a href="<?= e(site_url('/projects')) ?>" class="project-card">

                    <div class="project-image">

                        <img
                            src="<?= e(asset_url($project['image'])) ?>"
                            alt="<?= e($project['title']) ?>"
                            loading="lazy"
                        >

                    </div>

                    <div class="project-content">

                        <span class="project-category">
                            <?= e($project['category']) ?>
                        </span>

                        <h3><?= e($project['title']) ?></h3>

                        <div class="project-location">
                            <i class="fa-solid fa-location-dot"></i>
                            <span><?= e($project['location']) ?></span>
                        </div>

                    </div>

                </a>

            <?php endforeach; ?>

        </div>


        <div class="section-button-wrapper">

            <a href="<?= e(site_url('/projects')) ?>" class="home-btn home-btn-outline">
                View More Projects
            </a>

        </div>

    </div>

</section>


<!-- =========================================
     TESTIMONIALS SECTION
========================================= -->

<section class="home-testimonials home-section" id="testimonials">

    <div class="home-container">

        <div class="home-section-heading">

            <span class="section-eyebrow">TESTIMONIALS</span>

            <h2>What Our Clients Say</h2>

            <span class="section-heading-line"></span>

        </div>


        <div class="testimonials-wrapper">

            <div class="testimonials-grid">

                <?php foreach ($testimonials as $index => $testimonial): ?>

                    <article class="testimonial-card <?= $index === 0 ? 'active' : '' ?>">

                        <div class="testimonial-quote">
                            <i class="fa-solid fa-quote-left"></i>
                        </div>

                        <p class="testimonial-message">
                            <?= e($testimonial['message']) ?>
                        </p>

                        <div class="testimonial-client">

                            <img
                                src="<?= e(asset_url($testimonial['image'])) ?>"
                                alt="<?= e($testimonial['name']) ?>"
                                loading="lazy"
                            >

                            <div>
                                <h3><?= e($testimonial['name']) ?></h3>
                                <span><?= e($testimonial['position']) ?></span>
                            </div>

                        </div>

                    </article>

                <?php endforeach; ?>

            </div>


            <div class="testimonial-dots" aria-label="Testimonial navigation">

                <?php foreach ($testimonials as $index => $testimonial): ?>

                    <button
                        type="button"
                        class="testimonial-dot <?= $index === 0 ? 'active' : '' ?>"
                        data-slide="<?= $index ?>"
                        aria-label="Show testimonial <?= $index + 1 ?>"
                        aria-pressed="<?= $index === 0 ? 'true' : 'false' ?>"
                    ></button>

                <?php endforeach; ?>

            </div>

        </div>

    </div>

</section>


<!-- =========================================
     CONTACT / GET A QUOTE SECTION
========================================= -->

<section class="home-contact" id="contact">

    <div class="home-container contact-container">

        <div class="contact-information">

            <span class="contact-eyebrow">GET A QUOTE</span>

            <h2>
                Let's Build Something<br>
                Great Together
            </h2>

            <p>
                Tell us about your project and our team will get back to you
                with the best solution.
            </p>

            <!-- Replace these details with your actual business information -->

            <div class="contact-detail">
                <i class="ti ti-phone"></i>
                <span>Your contact number</span>
            </div>

            <div class="contact-detail">
                <i class="ti ti-mail"></i>
                <span>Your business email</span>
            </div>

            <div class="contact-detail">
                <i class="ti ti-location"></i>
                <span>Your business location</span>
            </div>

        </div>


        <div class="contact-form-wrapper">

            <form class="home-contact-form" id="homeContactForm">

                <div class="contact-form-grid">

                    <div class="form-group">
                        <input
                            type="text"
                            name="name"
                            placeholder="Your Name"
                            aria-label="Your Name"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <input
                            type="email"
                            name="email"
                            placeholder="Email Address"
                            aria-label="Email Address"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <input
                            type="tel"
                            name="phone"
                            placeholder="Phone Number"
                            aria-label="Phone Number"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <select name="service" aria-label="Service Needed" required>

                            <option value="">Service Needed</option>
                            <?php foreach ($services as $service): ?>
                                <option value="<?= e($service['title']) ?>">
                                    <?= e($service['title']) ?>
                                </option>
                            <?php endforeach; ?>

                        </select>
                    </div>

                    <div class="form-group form-group-full">
                        <textarea
                            name="message"
                            placeholder="Project Details"
                            aria-label="Project Details"
                            rows="5"
                            required
                        ></textarea>
                    </div>

                </div>

                <button type="submit" class="home-btn home-btn-primary contact-submit">
                    Send Message
                </button>

            </form>

        </div>

    </div>

</section>
