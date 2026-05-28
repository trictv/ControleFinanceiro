<!DOCTYPE html>
<html lang="pt-BR" class="<?= isset($_SESSION['dark_mode']) && $_SESSION['dark_mode'] ? 'dark' : '' ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Controle Financeiro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        primary: '#3182CE',
                        secondary: '#4A5568',
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { padding-bottom: 70px; /* space for bottom nav */ }
        .bottom-nav { padding-bottom: env(safe-area-inset-bottom); }
    </style>
</head>
<body class="bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-200">

    <?php $flash = flash_message('success'); if ($flash): ?>
        <div class="bg-green-100 dark:bg-green-800 border border-green-400 text-green-700 dark:text-green-200 px-4 py-3 rounded relative m-4" role="alert">
            <span class="block sm:inline"><?= htmlspecialchars($flash) ?></span>
        </div>
    <?php endif; ?>

    <?php $flash = flash_message('error'); if ($flash): ?>
        <div class="bg-red-100 dark:bg-red-800 border border-red-400 text-red-700 dark:text-red-200 px-4 py-3 rounded relative m-4" role="alert">
            <span class="block sm:inline"><?= htmlspecialchars($flash) ?></span>
        </div>
    <?php endif; ?>

    <main class="container mx-auto px-4 max-w-md">
