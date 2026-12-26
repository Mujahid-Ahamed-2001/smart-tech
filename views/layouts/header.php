
<?php
$currentPath = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');

if ($basePath !== '' && $basePath !== '/') {
    $currentPath = substr($currentPath, strlen($basePath));
}

$currentPath = '/' . trim($currentPath, '/');
$currentPath = $currentPath === '/' ? '/' : $currentPath;

$navigation = [
    ['label' => 'Home', 'url' => '/', 'key' => '/'],
    ['label' => 'About Us', 'url' => '/about', 'key' => '/about'],
    ['label' => 'Projects', 'url' => '/projects', 'key' => '/projects'],
    ['label' => 'Products', 'url' => '/products', 'key' => '/products'],
    ['label' => 'Testimonials', 'url' => '/testimonials', 'key' => '/testimonials'],
    ['label' => 'Contact', 'url' => '/contact-us', 'key' => '/contact-us'],
];
?>

<header class="site-header">
    <div class="header-container">

        <!-- Logo -->
        <a href="<?= e(site_url('/')) ?>" class="header-logo">
            <img
                src="<?= e(asset_url('images/logo/smart-tech-logo.webp')) ?>"
                alt="Smart Tech Solutions"
            >
        </a>

        <!-- Mobile Menu Toggle -->
        <button
            type="button"
            class="mobile-menu-toggle"
            id="mobileMenuToggle"
            aria-label="Open navigation menu"
            aria-expanded="false"
            aria-controls="mainNavigation"
        >
            <span></span>
            <span></span>
            <span></span>
        </button>

        <!-- Navigation -->
        <nav class="main-navigation" id="mainNavigation">

            <ul class="navigation-list">

                <?php foreach ($navigation as $index => $item): ?>

                    <?php
                    $isActive = $currentPath === $item['key']
                        || ($item['key'] !== '/' && str_starts_with($currentPath, $item['key'] . '/'));
                    ?>

                    <li class="navigation-item">
                        <a
                            href="<?= e(site_url($item['url'])) ?>"
                            class="navigation-link <?= $isActive ? 'active' : '' ?>"
                            <?= $isActive ? 'aria-current="page"' : '' ?>
                        >
                            <?= e($item['label']) ?>
                        </a>
                    </li>

                    <?php if ($item['label'] === 'About Us'): ?>

                        <!-- Services Dropdown -->
                        <li class="navigation-item has-dropdown">

                            <button
                                type="button"
                                class="navigation-link dropdown-toggle <?= str_starts_with($currentPath, '/services') ? 'active' : '' ?>"
                                aria-expanded="false"
                            >
                                Services
                                <span class="dropdown-arrow"></span>
                            </button>

                            <ul class="dropdown-menu">
                                <li><a href="<?= e(site_url('/services/networking-solutions')) ?>">Networking Solutions</a></li>
                                <li><a href="<?= e(site_url('/services/cctv-installation')) ?>">CCTV Installation</a></li>
                                <li><a href="<?= e(site_url('/services/access-control')) ?>">Access Control Systems</a></li>
                                <li><a href="<?= e(site_url('/services/structured-cabling')) ?>">Structured Cabling</a></li>
                                <li><a href="<?= e(site_url('/services/it-support')) ?>">IT Support & Maintenance</a></li>
                                <li><a href="<?= e(site_url('/services/smart-home')) ?>">Smart Home Solutions</a></li>
                                <li class="dropdown-view-all">
                                    <a href="<?= e(site_url('/services')) ?>">View All Services →</a>
                                </li>
                            </ul>

                        </li>

                    <?php endif; ?>

                <?php endforeach; ?>

            </ul>

            <!-- Mobile Quote Button -->
            <a href="<?= e(site_url('/')) ?>" class="mobile-quote-button">
                Get a Quote
            </a>

        </nav>

        <!-- Desktop Quote Button -->
        <a href="<?= e(site_url('/')) ?>" class="header-quote-button">
            Get a Quote
        </a>

    </div>
</header>
