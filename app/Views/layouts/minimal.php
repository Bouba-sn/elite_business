<!DOCTYPE html>
<html lang="fr" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($metaTitle ?? 'Elite Business') ?></title>
    <meta name="csrf-token" content="<?= csrf_token() ?>">
    <meta name="base-url" content="<?= url('/') ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?= asset('images/favicon-32.png') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= asset('css/app.css') ?>">
</head>
<body class="dash-shell text-slate-200 min-h-screen flex items-center justify-center p-4 font-sans selection:bg-sky-500 selection:text-white">
    <div class="w-full max-w-md">
        <div class="text-center mb-6">
            <a href="<?= route('home') ?>" class="inline-flex items-center gap-3">
                <img src="<?= asset('images/logo-header.png') ?>" alt="Élite Business Logo" class="h-16 w-16 rounded-full object-cover bg-black ring-2 ring-sky-300/75 shadow-lg shadow-sky-500/35">
            </a>
        </div>
        <?= \App\Core\View::section('content') ?>
    </div>
    <script src="<?= asset('js/admin.js') ?>"></script>
</body>
</html>
