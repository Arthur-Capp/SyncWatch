<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SyncWatch | Inicio</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link href="/syncwatch_pro/public/assets/css/landing.css" rel="stylesheet">
</head>
<body class="min-h-screen">
    <div class="fixed inset-y-0 left-0 bg-black/30 backdrop-blur-lg sidebar z-50">
        <div class="p-6">
            <a href="/syncwatch_pro/perfil.php" class="itim-font text-2xl font-bold text-white flex items-center mb-10">
                <span class="glow-text">Sync</span><span class="text-accent">Watch</span>
            </a>
            <div class="space-y-2">
                <a href="/syncwatch_pro/perfil.php?page=dashboard" class="flex items-center space-x-3 p-3 rounded-lg sidebar-item <?= $page === 'dashboard' ? 'active' : '' ?>">
                    <i data-feather="home" class="<?= $page === 'dashboard' ? 'text-accent' : 'text-gray-400' ?>"></i>
                    <span>Inicio</span>
                </a>
                <a href="/syncwatch_pro/perfil.php?page=settings" class="flex items-center space-x-3 p-3 rounded-lg sidebar-item <?= $page === 'settings' ? 'active' : '' ?>">
                    <i data-feather="settings" class="<?= $page === 'settings' ? 'text-accent' : 'text-gray-400' ?>"></i>
                    <span>Opções</span>
                </a>
            </div>
        </div>
    </div>

    <div class="ml-0 md:ml-72 min-h-screen">
        <nav class="bg-black/30 backdrop-blur-lg p-4 border-b border-gray-800">
            <div class="flex justify-between items-center">
                <h1 class="text-xl font-semibold capitalize"><?= htmlspecialchars($page) ?></h1>
                <div class="dropdown relative">
                    <button class="flex items-center space-x-2">
                        <span class="hidden md:inline"><?= htmlspecialchars($username) ?></span>
                        <i data-feather="chevron-down" class="hidden md:inline text-gray-400 w-4 h-4"></i>
                    </button>
                    <div class="dropdown-content mt-2">
                        <a href="/syncwatch_pro/logout.php" class="dropdown-item flex items-center space-x-2 text-red-400">
                            <i data-feather="log-out" class="w-4 h-4"></i>
                            <span>Logout</span>
                        </a>
                    </div>
                </div>
            </div>
        </nav>

        <main class="p-6">
            <?php
            if ($page === 'settings') {
                require 'partials/settings.view.php';
            } else {
                require 'partials/dashboard.view.php';
            }
            ?>
        </main>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/feather-icons/dist/feather.min.js"></script>
    <script>
        AOS.init({ duration: 800, easing: 'ease-in-out', once: true });
        feather.replace();
    </script>
</body>
</html>