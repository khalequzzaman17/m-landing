<!doctype html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login - <?= e(config('app.name')) ?></title>
    <link rel="stylesheet" href="<?= asset('/assets/css/app.css') ?>">
    <script src="<?= asset('/assets/js/tailwindcss.js') ?>"></script>
    <script defer src="<?= asset('/assets/js/lucide.min.js') ?>"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) lucide.createIcons();
        });
    </script>
</head>
<body class="min-h-screen bg-[#080914] text-[#F8FAFC] antialiased selection:bg-[#8B5CF6]/30 selection:text-white">
    <?= $content ?>
</body>
</html>
