
<footer class="site-footer">

    <div class="footer-container">

        <div class="footer-grid">

            <!-- Company Information -->
            <div class="footer-company">

                <a href="<?= e(site_url('/')) ?>" class="footer-logo">
                    <img
                        src="<?= e(asset_url('images/logo/smart-tech-logo.webp')) ?>"
                        alt="Smart Tech Solutions"
                    >
                </a>

                <p class="footer-description">
                    Providing smart, reliable, and scalable technology
                    solutions for businesses and homes.
                </p>

                <div class="footer-social-links">

                    <a href="#" aria-label="Facebook" target="_blank">
                        <i class="ti ti-brand-facebook"></i>
                    </a>

                    <a href="#" aria-label="Twitter" target="_blank">
                        <i class="ti ti-brand-twitter"></i>
                    </a>

                    <a href="#" aria-label="LinkedIn" target="_blank">
                        <i class="ti ti-brand-linkedin"></i>
                    </a>

                    <a href="#" aria-label="Instagram" target="_blank">
                        <i class="ti ti-brand-instagram"></i>
                    </a>

                </div>

            </div>


            <!-- Quick Links -->
            <div class="footer-column">

                <h3>Quick Links</h3>

                <ul>
                    <li><a href="<?= e(site_url('/')) ?>">Home</a></li>
                    <li><a href="<?= e(site_url('/about')) ?>">About Us</a></li>
                    <li><a href="<?= e(site_url('/services')) ?>">Services</a></li>
                    <li><a href="<?= e(site_url('/projects')) ?>">Projects</a></li>
                    <li><a href="<?= e(site_url('/products')) ?>">Products</a></li>
                    <li><a href="<?= e(site_url('/contact-us')) ?>">Contact</a></li>
                </ul>

            </div>


            <!-- Services -->
            <div class="footer-column">

                <h3>Services</h3>

                <ul>
                    <li><a href="<?= e(site_url('/services/networking-solutions')) ?>">Networking Solutions</a></li>
                    <li><a href="<?= e(site_url('/services/cctv-installation')) ?>">CCTV Installation</a></li>
                    <li><a href="<?= e(site_url('/services/access-control')) ?>">Access Control Systems</a></li>
                    <li><a href="<?= e(site_url('/services/structured-cabling')) ?>">Structured Cabling</a></li>
                    <li><a href="<?= e(site_url('/services/it-support')) ?>">IT Support & Maintenance</a></li>
                    <li><a href="<?= e(site_url('/services/smart-home')) ?>">Smart Home Solutions</a></li>
                </ul>

            </div>


            <!-- Contact Information -->
            <div class="footer-column footer-contact">

                <h3>Contact Us</h3>

                <!-- Replace these placeholders with actual business details -->

                <div class="footer-contact-item">
                    <i class="ti ti-phone"></i>
                    <span>Your contact number</span>
                </div>

                <div class="footer-contact-item">
                    <i class="ti ti-mail"></i>
                    <span>Your business email</span>
                </div>

                <div class="footer-contact-item">
                    <i class="ti ti-location"></i>
                    <span>Your business location</span>
                </div>

                <div class="footer-contact-item">
                    <i class="ti ti-clock"></i>
                    <span>
                        Mon - Fri: 8:00 AM - 6:00 PM<br>
                        Sat: 9:00 AM - 2:00 PM
                    </span>
                </div>

            </div>

        </div>


        <!-- Copyright -->
        <div class="footer-bottom">

            <p>
                &copy; <?= date('Y') ?> Smart Tech Solutions.
                All Rights Reserved.
            </p>

        </div>

    </div>

</footer>
