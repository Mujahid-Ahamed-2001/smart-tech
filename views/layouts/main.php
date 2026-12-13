
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="<?= function_exists('site_url') ? e(site_url('assets/images/logo/favicon.png')) : '/assets/images/logo/favicon.png' ?>">
    <!-- Apple Touch Icon -->
    <link rel="apple-touch-icon" href="<?= function_exists('site_url') ? e(site_url('assets/images/logo/favicon.png')) : '/assets/images/logo/favicon.png' ?>">

    <title><?= e($title ?? 'Smart Tech Solutions') ?></title>

    <meta name="description" content="<?= e($metaDescription ?? 'Smart Tech Solutions') ?>">

    <link rel="stylesheet" href="<?= e(asset_url('css/header.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset_url('css/footer.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset_url('css/styles.css')) ?>">

    <?php foreach (($pageStyles ?? []) as $stylesheet): ?>
        <link
            rel="stylesheet"
            href="<?= e(asset_url($stylesheet)) ?>"
        >
    <?php endforeach; ?>

</head>
<body>

    <?php require __DIR__ . '/header.php'; ?>

    <main>
        <?= $content ?>
    </main>
    <?php require __DIR__ . '/footer.php'; ?>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="<?= e(asset_url('js/header.js')) ?>"></script>
    <?php foreach (($pageScripts ?? []) as $script): ?>
        <script src="<?= e(asset_url($script)) ?>"></script>
    <?php endforeach; ?>

</body>
</html>
