
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Page Not Found | Smart Tech Solutions</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="icon" type="image/webp" href="<?= function_exists('site_url') ? e(site_url('assets/images/logo/favicon.png')) : '/assets/images/logo/favicon.png' ?>">
    <link rel="stylesheet" href="<?= e(asset_url('css/header.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset_url('css/footer.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset_url('css/styles.css')) ?>">
    <link rel="shortcut icon" href="<?= function_exists('site_url') ? e(site_url('assets/images/logo/favicon.png')) : '/assets/images/logo/favicon.png' ?>">
    <!-- Apple Touch Icon -->
    <link rel="apple-touch-icon" href="<?= function_exists('site_url') ? e(site_url('assets/images/logo/favicon.png')) : '/assets/images/logo/favicon.png' ?>">

    <style>
        :root {
            --primary: #0963d9;
            --primary-dark: #0346a5;
            --navy: #071b35;
            --text: #17243a;
            --muted: #718096;
            --light: #f4f8ff;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #fff;
            color: var(--text);
        }

        .error-page {
            min-height: 100vh;
            min-height: 100svh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 50px 20px;
            position: relative;
            overflow: hidden;
            background:
                radial-gradient(circle at 10% 20%, rgba(9, 99, 217, 0.07), transparent 30%),
                radial-gradient(circle at 90% 80%, rgba(9, 99, 217, 0.08), transparent 30%),
                #fff;
        }

        /* Background decorations */

        .error-page::before,
        .error-page::after {
            content: "";
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
        }

        .error-page::before {
            width: 380px;
            height: 380px;
            border: 1px solid rgba(9, 99, 217, 0.08);
            top: -180px;
            right: -100px;
        }

        .error-page::after {
            width: 280px;
            height: 280px;
            border: 1px solid rgba(9, 99, 217, 0.08);
            bottom: -130px;
            left: -80px;
        }

        .error-container {
            width: 100%;
            max-width: 1100px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 50px;
            position: relative;
            z-index: 1;
        }

        /* Illustration */

        .error-visual {
            position: relative;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 420px;
        }

        .error-visual::before {
            content: "";
            position: absolute;
            width: 340px;
            height: 340px;
            background: linear-gradient(
                135deg,
                rgba(9, 99, 217, 0.12),
                rgba(9, 99, 217, 0.02)
            );
            border-radius: 50%;
        }

        .error-number {
            font-size: clamp(130px, 20vw, 230px);
            font-weight: 800;
            line-height: 1;
            letter-spacing: -15px;
            background: linear-gradient(
                135deg,
                #0787ed 0%,
                #0753bd 55%,
                #071b35 100%
            );
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            position: relative;
            z-index: 2;
            user-select: none;
        }

        .error-icon {
            position: absolute;
            width: 95px;
            height: 95px;
            background: white;
            border-radius: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 15px 45px rgba(7, 27, 53, 0.12);
            top: 35px;
            right: 45px;
            transform: rotate(12deg);
            z-index: 3;
            color: var(--primary);
        }

        .error-icon svg {
            width: 45px;
            height: 45px;
        }

        .visual-dot {
            position: absolute;
            width: 13px;
            height: 13px;
            border-radius: 4px;
            background: var(--primary);
            opacity: .7;
        }

        .dot-one {
            top: 70px;
            left: 20%;
        }

        .dot-two {
            bottom: 80px;
            right: 20%;
            width: 20px;
            height: 20px;
        }

        .dot-three {
            bottom: 120px;
            left: 25%;
            width: 9px;
            height: 9px;
        }

        /* Content */

        .error-content {
            padding: 20px 0;
        }

        .error-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #eaf3ff;
            color: var(--primary);
            padding: 7px 15px;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 22px;
        }

        .error-label span {
            width: 7px;
            height: 7px;
            background: var(--primary);
            border-radius: 50%;
        }

        .error-content h1 {
            font-size: clamp(30px, 4vw, 43px);
            font-weight: 700;
            line-height: 1.3;
            color: var(--navy);
            margin-bottom: 18px;
        }

        .error-content h1 span {
            color: var(--primary);
        }

        .error-description {
            font-size: 15px;
            line-height: 1.9;
            color: var(--muted);
            max-width: 450px;
            margin-bottom: 30px;
        }

        /* Buttons */

        .error-actions {
            display: flex;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .error-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 13px 23px;
            border-radius: 7px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: all .3s ease;
        }

        .error-btn-primary {
            color: white;
            background: linear-gradient(
                135deg,
                #0879e8,
                #064dbb
            );
            box-shadow: 0 7px 18px rgba(9, 99, 217, 0.2);
        }

        .error-btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(9, 99, 217, 0.3);
        }

        .error-btn-secondary {
            color: var(--navy);
            background: white;
            border: 1px solid #dce5f0;
        }

        .error-btn-secondary:hover {
            border-color: var(--primary);
            color: var(--primary);
            transform: translateY(-3px);
        }

        .error-btn svg {
            width: 17px;
            height: 17px;
        }

        /* Logo */

        .error-brand {
            margin-top: 55px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .error-brand img {
            width: 48px;
            height: 48px;
            object-fit: contain;
        }

        .error-brand-text {
            display: flex;
            flex-direction: column;
            line-height: 1.3;
        }

        .error-brand-text strong {
            font-size: 13px;
            letter-spacing: 1.5px;
            color: var(--navy);
        }

        .error-brand-text small {
            font-size: 9px;
            letter-spacing: 4px;
            color: var(--muted);
        }

        /* Responsive */

        @media (max-width: 768px) {
            .error-page {
                padding: 45px 22px;
            }

            .error-container {
                grid-template-columns: 1fr;
                gap: 15px;
                text-align: center;
                max-width: 550px;
            }

            .error-visual {
                min-height: 250px;
                order: 1;
            }

            .error-visual::before {
                width: 230px;
                height: 230px;
            }

            .error-number {
                font-size: clamp(130px, 35vw, 190px);
                letter-spacing: -10px;
            }

            .error-icon {
                width: 65px;
                height: 65px;
                border-radius: 18px;
                top: 15px;
                right: 15%;
            }

            .error-icon svg {
                width: 32px;
                height: 32px;
            }

            .error-content {
                order: 2;
                padding: 0;
            }

            .error-content h1 {
                font-size: 32px;
            }

            .error-description {
                margin: 0 auto 25px;
                font-size: 14px;
            }

            .error-actions {
                justify-content: center;
            }

            .error-brand {
                justify-content: center;
                margin-top: 40px;
            }
        }

        @media (max-width: 420px) {
            .error-content h1 {
                font-size: 27px;
            }

            .error-actions {
                flex-direction: column;
            }

            .error-btn {
                width: 100%;
            }
        }

    </style>
</head>

<body>
<?php require __DIR__ . '/views/layouts/header.php'; ?>
<main class="error-page">

    <div class="error-container">

        <!-- 404 Illustration -->
        <div class="error-visual">

            <span class="visual-dot dot-one"></span>
            <span class="visual-dot dot-two"></span>
            <span class="visual-dot dot-three"></span>

            <div class="error-number">404</div>

            <div class="error-icon">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.7"
                     stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="11" cy="11" r="8"></circle>
                    <path d="m21 21-4.35-4.35"></path>
                    <path d="M8 11h6"></path>
                    <path d="M11 8v6"></path>
                </svg>
            </div>

        </div>

        <!-- Error Content -->
        <div class="error-content">

            <div class="error-label">
                <span></span>
                Error 404
            </div>

            <h1>
                Oops! This Page<br>
                <span>Can't Be Found.</span>
            </h1>

            <p class="error-description">
                It looks like the page you're trying to reach
                doesn't exist, has been moved, or the link
                might be incorrect. Don't worry, let's get
                you back on track!
            </p>

            <div class="error-actions">

                <a href="<?= function_exists('site_url') ? e(site_url()) : '/' ?>"
                   class="error-btn error-btn-primary">

                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round">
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
                         stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round">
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
