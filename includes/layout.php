<?php
/**
 * Shared layout helpers (header, footer).
 *
 * render_header(array $opts) -> echoes <head> + opening <body> + site header
 * render_footer()           -> echoes site footer + scripts + closing tags
 */
declare(strict_types=1);

function flashes_meta(): string
{
    return '<meta name="flashes" content="' . e(json_encode(get_flashes(), JSON_UNESCAPED_SLASHES)) . '">';
}

function nav_search_link(?string $city = null): string
{
    $q = $city ? ('?target=' . urlencode($city)) : '';
    return '/search.php' . $q;
}

function star_svg(?float $r = null): string
{
    // rating already wired elsewhere; this is a small filled star.
    return '<svg class="w-4 h-4 text-gold" viewBox="0 0 20 20" fill="currentColor"><path d="M10 1.5l2.6 5.27 5.82.85-4.21 4.1.99 5.79L10 14.9l-5.2 2.61.99-5.79-4.21-4.1 5.82-.85L10 1.5z"/></svg>';
}

function star_row(?float $rating, bool $withNumber = false): string
{
    $rating = (float) $rating;
    $html = '<div class="flex items-center gap-1">';
    for ($i = 1; $i <= 5; $i++) {
        $cls = $i <= round($rating) ? 'text-gold' : 'text-stone-300';
        $html .= '<svg class="w-4 h-4 ' . $cls . '" viewBox="0 0 20 20" fill="currentColor"><path d="M10 1.5l2.6 5.27 5.82.85-4.21 4.1.99 5.79L10 14.9l-5.2 2.61.99-5.79-4.21-4.1 5.82-.85L10 1.5z"/></svg>';
    }
    if ($withNumber && $rating > 0) {
        $html .= '<span class="ml-1 text-sm font-medium text-stone-500">' . number_format($rating, 1) . '</span>';
    }
    $html .= '</div>';
    return $html;
}

function hotel_stars(int $n): string
{
    $html = '';
    for ($i = 0; $n > 0 && $i < $n; $i++) {
        $html .= '<svg class="w-3.5 h-3.5 text-gold" viewBox="0 0 20 20" fill="currentColor"><path d="M10 1.5l2.6 5.27 5.82.85-4.21 4.1.99 5.79L10 14.9l-5.2 2.61.99-5.79-4.21-4.1 5.82-.85L10 1.5z"/></svg>';
    }
    return '<span class="flex items-center gap-0.5">' . $html . '</span>';
}

function render_header(array $opts = []): void
{
    $title       = $opts['title'] ?? APP_NAME;
    $subtitle    = $opts['subtitle'] ?? null;
    $transparent = !empty($opts['transparent']); // hero pages
    $activePage  = $opts['active'] ?? '';
    $extraHead   = $opts['head'] ?? '';
    $bodyClass   = $opts['body_class'] ?? 'bg-stone-50 text-navy-900';
    $user        = current_user();
    ?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($title) ?><?= $subtitle ? ' — ' . e($subtitle) : '' ?></title>
    <meta name="description" content="<?= e($opts['description'] ?? APP_TAGLINE) ?>">
    <meta name="csrf" content="<?= csrf_token() ?>">
    <?= flashes_meta() ?>
    <script src="https://cdn.tailwindcss.com?plugins=forms,typography,aspect-ratio"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              navy: { 900:'#0b1220', 800:'#111a2e', 700:'#1b2a45', 600:'#27364f' },
              gold: { DEFAULT:'#c9a662', soft:'#e7d6a8', deep:'#b0894a' },
              cream: '#f7f1e6',
              sand:  '#efece3',
            },
            fontFamily: {
              display: ['"Cormorant Garamond"', 'ui-serif', 'Georgia', 'serif'],
              sans: ['"Inter"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
            },
            boxShadow: { luxe: '0 30px 70px -40px rgba(11,18,32,.7)' },
          }
        }
      };
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/css/app.css?v=<?= JS_ASSET_VERSION ?>">
    <?= $extraHead ?>
</head>
<body class="font-sans <?= e($bodyClass) ?>">
    <!-- ============ SITE HEADER ============ -->
    <header id="siteHeader"
            data-transparent="<?= $transparent ? 1 : 0 ?>"
            class="fixed top-0 inset-x-0 z-40 transition-all duration-500 <?= $transparent
                ? 'bg-transparent text-white'
                : 'bg-navy-900/95 backdrop-blur-md text-white shadow-lg border-b border-white/10' ?>">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                <!-- Brand -->
                <a href="/index.php" class="flex items-center gap-2.5 group">
                    <svg class="w-7 h-7 text-gold transition-transform group-hover:rotate-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18M3 21h18M5 21V9.5a3 3 0 0 1 3-3h8a3 3 0 0 1 3 3V21"/>
                    </svg>
                    <div class="flex flex-col leading-none">
                        <span class="font-display text-2xl tracking-wide font-semibold">Aurelia</span>
                        <span class="text-[10px] tracking-[0.28em] text-gold font-sans font-medium uppercase">Hotels Collection</span>
                    </div>
                </a>
                <!-- Desktop nav -->
                <nav class="hidden lg:flex items-center gap-8 text-sm font-medium tracking-wide">
                    <a href="/index.php" class="nav-link <?= $activePage === 'home' ? 'active text-gold' : '' ?>">Home</a>
                    <a href="/search.php" class="nav-link <?= $activePage === 'search' ? 'active text-gold' : '' ?>">Explore</a>
                    <a href="/about.php" class="nav-link <?= $activePage === 'about' ? 'active text-gold' : '' ?>">About</a>
                    <a href="/contact.php" class="nav-link <?= $activePage === 'contact' ? 'active text-gold' : '' ?>">Contact</a>
                </nav>
                <!-- Account actions -->
                <div class="flex items-center gap-3">
                    <?php if ($user): ?>
                        <a href="/dashboard.php" class="hidden sm:inline-flex items-center gap-2 text-sm hover:text-gold transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.982 18.725A7.488 7.488 0 0 0 12 15.75a7.488 7.488 0 0 0-5.982 2.975M11.99 11.99h.01M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                            <span><?= e($user['first_name']) ?></span>
                        </a>
                        <a href="/logout.php" class="text-sm hidden sm:inline-flex items-center gap-1 hover:text-gold transition">Sign out</a>
                    <?php else: ?>
                        <a href="/login.php" class="hidden sm:inline-block text-sm hover:text-gold transition">Sign in</a>
                        <a href="/register.php" class="hidden sm:inline-block btn btn-gold px-4 py-2 rounded-full text-sm">Join</a>
                    <?php endif; ?>
                    <!-- Mobile toggle -->
                    <button id="mobileMenuBtn" aria-label="Menu" aria-expanded="false"
                            class="lg:hidden p-2 -mr-2 text-white rounded-lg hover:bg-white/10 transition">
                        <svg data-icon class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <!-- Mobile menu -->
        <div id="mobileMenu" class="closed lg:hidden bg-navy-900/98 backdrop-blur border-t border-white/10">
            <nav class="px-4 py-4 space-y-1 text-sm font-medium">
                <?php foreach (['index.php' => ['Home','Home'], 'search.php' => ['Explore','Explore'], 'about.php'=>['About','About'], 'contact.php'=>['Contact','Contact']] as $link => $label): ?>
                    <a href="/<?= $link ?>" class="block px-3 py-3 rounded-lg hover:bg-white/5 hover:text-gold transition"><?= e($label[1]) ?></a>
                <?php endforeach; ?>
                <div class="pt-2 mt-2 border-t border-white/10 space-y-2">
                    <?php if ($user): ?>
                        <a href="/dashboard.php" class="block px-3 py-2.5 rounded-lg hover:bg-white/5">My trips</a>
                        <a href="/logout.php" class="block px-3 py-2.5 rounded-lg text-gold">Sign out</a>
                    <?php else: ?>
                        <a href="/login.php" class="block px-3 py-2.5 rounded-lg hover:bg-white/5">Sign in</a>
                        <a href="/register.php" class="block px-3 py-2.5 rounded-lg bg-gold text-navy-900 font-semibold">Create account</a>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </header>
    <main>
    <?php
}

function render_footer(): void
{
    $user = current_user();
    ?>
    </main>
    <!-- ============ FOOTER ============ -->
    <footer class="bg-navy-900 text-stone-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Newsletter -->
            <div class="border-b border-white/10 py-14">
                <div class="grid lg:grid-cols-2 gap-10 items-center">
                    <div>
                        <p class="text-xs tracking-[0.28em] uppercase text-gold mb-3">The Aurelia Letter</p>
                        <h3 class="font-display text-3xl md:text-4xl text-white leading-tight">Stories from our houses, delivered seasonally.</h3>
                        <p class="mt-3 text-stone-400 max-w-md">Hidden stays, private events and one rare-offer at a time. No noise, ever.</p>
                    </div>
                    <form id="newsletterForm" class="flex flex-col sm:flex-row gap-3 w-full" novalidate>
                        <input type="email" name="email" required placeholder="Your email address"
                               class="lux-input lux-input-lg flex-1 bg-white/5 text-white border-white/15 placeholder-stone-500 focus:border-gold">
                        <button type="submit" class="btn btn-gold px-7 py-4 rounded-xl text-sm font-semibold whitespace-nowrap">Subscribe</button>
                    </form>
                </div>
            </div>

            <!-- Columns -->
            <div class="py-14 grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-10">
                <div class="col-span-2 md:col-span-2 lg:col-span-2">
                    <div class="flex items-center gap-2.5">
                        <svg class="w-7 h-7 text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18M3 21h18M5 21V9.5a3 3 0 0 1 3-3h8a3 3 0 0 1 3 3V21"/>
                        </svg>
                        <div class="flex flex-col leading-none">
                            <span class="font-display text-2xl tracking-wide font-semibold text-white">Aurelia</span>
                            <span class="text-[10px] tracking-[0.28em] text-gold font-medium uppercase">Hotels Collection</span>
                        </div>
                    </div>
                    <p class="mt-5 text-sm text-stone-400 max-w-xs">A curated collection of the world's most considered stays — composed by people who believe travel should feel both effortless and quietly extraordinary.</p>
                </div>
                <div>
                    <h4 class="text-xs tracking-[0.2em] uppercase text-gold font-semibold mb-4">Explore</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="/search.php" class="hover:text-white transition">All hotels</a></li>
                        <li><a href="/about.php" class="hover:text-white transition">Our story</a></li>
                        <li><a href="/contact.php" class="hover:text-white transition">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-xs tracking-[0.2em] uppercase text-gold font-semibold mb-4">Stay</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="/login.php" class="hover:text-white transition">Sign in</a></li>
                        <li><a href="/register.php" class="hover:text-white transition">Create account</a></li>
                        <li><a href="/dashboard.php" class="hover:text-white transition">My trips</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-xs tracking-[0.2em] uppercase text-gold font-semibold mb-4">Concierge</h4>
                    <ul class="space-y-3 text-sm">
                        <li class="flex items-center gap-2"><svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z"/></svg>+1 800 555 0188</li>
                        <li class="flex items-center gap-2"><svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/></svg>concierge@aurelia.com</li>
                    </ul>
                </div>
            </div>

            <!-- Bottom bar -->
            <div class="border-t border-white/10 py-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-stone-500">
                <p>© <?= date('Y') ?> Aurelia Hotels Collection. Crafted with care.</p>
                <div class="flex items-center gap-6">
                    <a href="/about.php" class="hover:text-stone-300 transition">Privacy</a>
                    <a href="/about.php" class="hover:text-stone-300 transition">Terms</a>
                    <a href="/admin/login.php" class="hover:text-gold transition">Staff</a>
                </div>
            </div>
        </div>
    </footer>

    <script src="/assets/js/app.js?v=<?= JS_ASSET_VERSION ?>"></script>
</body>
</html>
    <?php
}
