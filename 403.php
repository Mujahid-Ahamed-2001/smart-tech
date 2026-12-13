
<?php
http_response_code(403);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>403 - Access Forbidden | Smart Tech Solutions</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="icon" type="image/png" href="<?= function_exists('site_url') ? e(site_url('assets/images/logo/favicon.png')) : '/assets/images/logo/favicon.png' ?>">

    <link rel="stylesheet" href="<?= e(asset_url('css/header.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset_url('css/footer.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset_url('css/styles.css')) ?>">

    <!-- Reuse 404 styling for consistent error pages -->
    <link rel="stylesheet" href="<?= e(asset_url('css/404.css')) ?>">

    <link rel="apple-touch-icon" href="<?= function_exists('site_url') ? e(site_url('assets/images/logo/favicon.png')) : '/assets/images/logo/favicon.png' ?>">
</head>

<body>

<?php require __DIR__ . '/views/layouts/header.php'; ?>

<main class="error-page">

    <div class="error-container">

        <!-- 403 Illustration -->
        <div class="error-visual">

            <span class="visual-dot dot-one"></span>
            <span class="visual-dot dot-two"></span>
            <span class="visual-dot dot-three"></span>

            <div class="error-number">403</div>

            <div class="error-icon">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor"
                     stroke-width="1.7"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <!-- Shield -->
                    <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"></path>

                    <!-- Lock -->
                    <rect x="9" y="10" width="6" height="5" rx="1"></rect>
                    <path d="M10 10V8a2 2 0 0 1 4 0v2"></path>

                </svg>
            </div>

        </div>

        <!-- Error Content -->
        <div class="error-content">

            <div class="error-label">
                <span></span>
                Error 403
            </div>

            <h1>
                Access <br>
                <span>Forbidden.</span>
            </h1>

            <p class="error-description">
                Sorry! You don't have permission to access
                this page or resource. It may require additional
                privileges or a different account. If you believe
                this is a mistake, please contact our support team.
            </p>

            <!-- Actions -->
            <div class="error-actions">

                <a href="<?= function_exists('site_url') ? e(site_url()) : '/' ?>"
                   class="error-btn error-btn-primary">

                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="m3 10 9-7 9 7"></path>
                        <path d="M5 9v12h14V9"></path>
                        <path d="M9 21v-8h6v8"></path>

                    </svg>

                    Back to Homepage

                </a>

                <a href="<?= function_exists('site_url') ? e(site_url('contact')) : '/contact' ?>"
                   class="error-btn error-btn-secondary">

                    Contact Support

                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M7 17 17 7"></path>
                        <path d="M7 7h10v10"></path>

                    </svg>

                </a>

            </div>

            <!-- Brand -->
            <div class="error-brand">

                <img src="<?= function_exists('site_url') ? e(site_url('assets/images/logo/logo.webp')) : '/assets/images/logo/logo.webp' ?>"
                     alt="Smart Tech Solutions Logo">

                <div class="error-brand-text">
                    <strong>SMART TECH</strong>
                    <small>SOLUTIONS</small>
                </div>

            </div>

        </div>

    </div>

</main>

<?php require __DIR__ . '/views/layouts/footer.php'; ?>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="<?= e(asset_url('js/header.js')) ?>"></script>

<?php foreach (($pageScripts ?? []) as $script): ?>
    <script src="<?= e(asset_url($script)) ?>"></script>
<?php endforeach; ?>

</body>
</html>
