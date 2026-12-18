<section class="contact-hero">

    <div class="contact-hero-shape"></div>

    <div class="contact-hero-image">
        <?php if (!empty($heroImage)): ?>
            <img
                src="<?= e(asset_url($heroImage)) ?>"
                alt="Smart Tech office reception"
            >
        <?php endif; ?>
    </div>

    <div class="contact-container">

        <div class="contact-hero-content">

            <span class="contact-eyebrow contact-eyebrow-light">Contact Us</span>

            <h1>Let&rsquo;s Get in Touch</h1>

            <p>
                Have a question, need a quote or want to discuss
                a solution for your business? We&rsquo;re here to help.
            </p>

            <div class="contact-highlights">

                <?php foreach ($highlights as $highlight): ?>

                    <div class="contact-highlight">
                        <i class="ti <?= e($highlight['icon']) ?>"></i>
                        <span><?= e($highlight['title']) ?></span>
                    </div>

                <?php endforeach; ?>

            </div>

        </div>

    </div>

</section>


<section class="contact-main">

    <div class="contact-container contact-grid">
        <div class="contact-form-column" id="contact-form">

            <div class="contact-heading">
                <h2>Get in Touch</h2>
                <p>
                    Send us a message and our team will get back
                    to you as soon as possible.
                </p>
            </div>

            <div class="contact-form-card">
                <?php if (!empty($alert)): ?>
                    <div class="contact-alert contact-alert-<?= e($alert['type']) ?>">
                        <?= e($alert['message']) ?>
                    </div>
                <?php endif; ?>

                <form action="<?= e(site_url('/contact-us')) ?>" method="POST">
                    <?= csrf_field() ?>

                    <div class="form-group">
                        <label for="name">Full Name <span>*</span></label>
                        <div class="input-box">
                            <i class="ti ti-user"></i>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                placeholder="Enter your full name"
                                value="<?= e($old['name'] ?? '') ?>"
                                required
                            >
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address <span>*</span></label>
                        <div class="input-box">
                            <i class="ti ti-mail"></i>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                placeholder="Enter your email address"
                                value="<?= e($old['email'] ?? '') ?>"
                                required
                            >
                        </div>
                    </div>

                    <!-- Phone -->
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <div class="input-box">
                            <i class="ti ti-phone"></i>
                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                placeholder="Enter your phone number"
                                value="<?= e($old['phone'] ?? '') ?>"
                            >
                        </div>
                    </div>

                    <!-- Subject -->
                    <div class="form-group">
                        <label for="subject">Subject <span>*</span></label>
                        <div class="input-box">
                            <i class="ti ti-mail-opened"></i>
                            <select id="subject" name="subject" required>
                                <option value="">Select a subject</option>

                                <?php foreach ($subjects as $subject): ?>
                                    <option
                                        value="<?= e($subject) ?>"
                                        <?= ($old['subject'] ?? '') === $subject ? 'selected' : '' ?>
                                    >
                                        <?= e($subject) ?>
                                    </option>
                                <?php endforeach; ?>

                            </select>
                            <i class="ti ti-chevron-down select-arrow"></i>
                        </div>
                    </div>

                    <!-- Message -->
                    <div class="form-group">
                        <label for="message">Your Message <span>*</span></label>
                        <div class="input-box input-box-textarea">
                            <i class="ti ti-message-dots"></i>
                            <textarea
                                id="message"
                                name="message"
                                rows="6"
                                placeholder="Type your message here..."
                                required
                            ><?= e($old['message'] ?? '') ?></textarea>
                        </div>
                    </div>

                    <button type="submit" class="contact-submit">
                        <i class="ti ti-send"></i>
                        Send Message
                    </button>

                </form>

            </div>

        </div>


        <!-- ===== RIGHT SIDE : DETAILS ===== -->
        <div class="contact-info-column">

            <!-- Location card -->
            <div class="location-card">

                <div class="location-map">
                    <i class="ti ti-map-pin"></i>
                </div>

                <div class="location-details">

                    <div class="location-title">
                        <i class="ti ti-map-pin"></i>
                        <div>
                            <h3>Our Location</h3>
                            <p>
                               Wellawatte<br>
                                Colombo, Sri Lanka
                            </p>
                        </div>
                    </div>

                    <a
                        href="https://www.google.com/maps/search/?api=1&query=Wellawatte+Colombo+Sri+Lanka"
                        class="location-button"
                        target="_blank"
                        rel="noopener"
                    >
                        View on Google Maps
                        <i class="ti ti-arrow-up-right"></i>
                    </a>

                </div>

            </div>

            <!-- Call Us -->
            <div class="info-card">
                <div class="info-icon">
                    <i class="ti ti-phone"></i>
                </div>
                <div>
                    <h3>Call Us</h3>
                    <a href="tel:+94761234567">+94 76 123 4567</a>
                </div>
            </div>

            <!-- Email Us -->
            <div class="info-card">
                <div class="info-icon">
                    <i class="ti ti-mail"></i>
                </div>
                <div>
                    <h3>Email Us</h3>
                    <a href="mailto:info@smarttech.lk">info@smarttech.lk</a>
                </div>
            </div>

            <!-- Working Hours -->
            <div class="info-card">
                <div class="info-icon">
                    <i class="ti ti-clock"></i>
                </div>
                <div>
                    <h3>Working Hours</h3>
                    <table class="hours-table">
                        <tr>
                            <td>Mon &ndash; Fri</td>
                            <td>: 9.00 AM &ndash; 5.00 PM</td>
                        </tr>
                        <tr>
                            <td>Sat</td>
                            <td>: 9.00 AM &ndash; 1.00 PM</td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Follow Us -->
            <div class="contact-follow">

                <div class="contact-heading">
                    <h2>Follow Us</h2>
                    <p>Stay connected for the latest updates and offers.</p>
                </div>

                <div class="follow-links">

                    <?php foreach ($socialLinks as $social): ?>

                        <a
                            href="<?= e($social['url']) ?>"
                            aria-label="<?= e($social['label']) ?>"
                            target="_blank"
                            rel="noopener"
                        >
                            <i class="ti <?= e($social['icon']) ?>"></i>
                        </a>

                    <?php endforeach; ?>

                </div>

            </div>

        </div>

    </div>

</section>
