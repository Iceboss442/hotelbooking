<?php
/**
 * Admin bootstrap — check auth + provide admin layout.
 */
declare(strict_types=1);
require __DIR__ . '/../includes/bootstrap.php';
require_admin();

function admin_header(string $title = 'Dashboard'): void
{
    $user = current_user();
    $page = basename($_SERVER['SCRIPT_NAME'], '.php');
    ?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?> — Admin | Aurelia</title>
    <?php if (!defined('NO_CDN')): ?>
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography,aspect-ratio"></script>
    <script>tailwind.config={theme:{extend:{colors:{navy:{900:'#0b1220',800:'#111a2e',700:'#1b2a45',600:'#27364f'},gold:{DEFAULT:'#c9a662',soft:'#e7d6a8'}},fontFamily:{display:['"Cormorant Garamond"','ui-serif','Georgia','serif']}}}}</script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/app.css">
    <?php endif; ?>
    <?= flashes_meta() ?>
</head>
<body class="font-sans bg-stone-50 text-navy-900 min-h-screen flex">
    <!-- Admin sidebar -->
    <aside class="hidden lg:flex lg:flex-col w-64 bg-navy-900 text-stone-300 p-6 fixed inset-y-0 left-0">
        <a href="/admin/dashboard.php" class="flex items-center gap-2 mb-10">
            <svg class="w-6 h-6 text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18M3 21h18M5 21V9.5a3 3 0 0 1 3-3h8a3 3 0 0 1 3 3V21"/></svg>
            <span class="font-display text-xl text-white">Aurelia</span>
            <span class="text-[10px] tracking-widest uppercase text-gold">Staff</span>
        </a>
        <nav class="space-y-1 text-sm flex-1">
            <?php $links = [
                'dashboard' => 'Overview',
                'hotels' => 'Hotels',
                'rooms' => 'Rooms',
                'bookings' => 'Bookings',
            ];
            foreach ($links as $p => $l): ?>
            <a href="/admin/<?= $p ?>.php"
               class="flex items-center gap-2.5 px-3 py-2.5 rounded-lg transition <?= $page === $p ? 'bg-white/10 text-white font-medium' : 'hover:bg-white/5 hover:text-white' ?>">
                <?= e($l) ?>
            </a>
            <?php endforeach; ?>
        </nav>
        <div class="border-t border-white/10 pt-4 mt-4 text-xs text-stone-500">
            <p class="mb-2"><?= e($user['first_name'] . ' ' . $user['last_name']) ?></p>
            <a href="/logout.php" class="hover:text-gold transition flex items-center gap-1">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/></svg>
                Sign out
            </a>
            <a href="/index.php" class="mt-2 block hover:text-gold transition">← Main site</a>
        </div>
    </aside>

    <!-- Mobile top bar -->
    <header class="lg:hidden fixed top-0 inset-x-0 z-40 bg-navy-900 text-white px-4 py-3 flex items-center justify-between">
        <a href="/admin/dashboard.php" class="flex items-center gap-2">
            <svg class="w-5 h-5 text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18M3 21h18M5 21V9.5a3 3 0 0 1 3-3h8a3 3 0 0 1 3 3V21"/></svg>
            <span class="font-display text-lg">Aurelia Staff</span>
        </a>
        <div class="text-xs text-stone-400"><?= e($user['first_name']) ?></div>
    </header>

    <main class="flex-1 lg:ml-64 pt-16 lg:pt-0">
        <div class="p-4 sm:p-6 lg:p-8">
    <?php
}

function admin_footer(): void
{
    ?>
        </div>
    </main>
    <script src="/assets/js/app.js?v=<?= JS_ASSET_VERSION ?>"></script>
</body>
</html>
    <?php
}