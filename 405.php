
<?php
http_response_code(405);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>405 - Method Not Allowed | Smart Tech Solutions</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link rel="icon" type="image/png" href="<?= function_exists('site_url') ? e(site_url('assets/images/logo/favicon.png')) : '/assets/images/logo/favicon.png' ?>">

    <link rel="stylesheet" href="<?= e(asset_url('css/header.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset_url('css/footer.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset_url('css/styles.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset_url('css/404.css')) ?>">

    <link rel="apple-touch-icon" href="<?= function_exists('site_url') ? e(site_url('assets/images/logo/favicon.png')) : '/assets/images/logo/favicon.png' ?>">
</head>

<body>

<?php require __DIR__ . '/views/layouts/header.php'; ?>

<main class="error-page">

    <div class="error-container">

        <!-- 405 Illustration -->
        <div class="error-visual">

            <span class="visual-dot dot-one"></span>
            <span class="visual-dot dot-two"></span>
            <span class="visual-dot dot-three"></span>

            <div class="error-number">405</div>

            <div class="error-icon">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor"
                     stroke-width="1.7"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <!-- Blocked request -->
                    <rect x="3" y="4" width="18" height="16" rx="2"></rect>
                    <path d="M3 9h18"></path>

                    <!-- Request lines -->
                    <path d="M7 14h4"></path>
                    <path d="M7 17h2"></path>

                    <!-- Block symbol -->
                    <circle cx="16" cy="15" r="4"></circle>
                    <path d="m13.2 12.2 5.6 5.6"></path>

                </svg>
            </div>

        </div>

        <!-- Error Content -->
        <div class="error-content">

            <div class="error-label">
                <span></span>
                Error 405
            </div>

            <h1>
                Method Not <br>
                <span>Allowed.</span>
            </h1>

            <p class="error-description">
                The request method used to access this page
                is not supported. The server understands
                your request, but the requested action
                is not permitted for this resource.
                Please try another way or contact our support team.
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
