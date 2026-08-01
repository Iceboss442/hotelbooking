<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$hotels   = get_featured_hotels(6);
$dests    = get_all_destinations();

// Sample testimonials
$testimonials = [
    ['name'=>'Eleanor P.','loc'=>'Amalfi','rating'=>5,'text'=>'From the welcome lemon granita to the turndown ritual, every detail was exquisite. Our terrace felt suspended over the sea. Immaculate.','img'=>'https://images.unsplash.com/photo-1578991620846-16bf4c78a63e?w=80&q=80'],
    ['name'=>'Yuki A.','loc'=>'Kyoto','rating'=>5,'text'=>'The tea ceremony at dawn among the maples moved me to tears. Serenity perfected. The onsen under snow — an experience I cannot put into words.','img'=>'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=80&q=80'],
    ['name'=>'Liam C.','loc'=>'Bali','rating'=>5,'text'=>'Private pool villa steps from the beach. The surf concierge sorted everything. Went for five nights; stayed ten. This is what Bali should always feel like.','img'=>'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=80&q=80'],
];

render_header(['title'=>'Aurelia Hotels Collection', 'transparent'=>true, 'active'=>'home']);?>

<!-- ===== HERO ===== -->
<section class="relative min-h-[80vh] md:min-h-screen flex items-center overflow-hidden bg-navy-900">
    <!-- Parallax background overlay -->
    <div class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=1920&q=85')] bg-cover bg-center scale-105"
         style="filter: saturate(1.05) brightness(0.45);"></div>
    <div class="absolute inset-0 bg-gradient-to-b from-navy-900/60 via-navy-900/20 to-navy-900/80"></div>

    <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32 md:py-40">
        <div class="max-w-2xl">
            <span class="inline-block text-[10px] tracking-[0.3em] uppercase text-gold font-medium mb-4">Aurelia Hotels Collection</span>
            <h1 class="font-display text-5xl sm:text-6xl md:text-7xl lg:text-8xl text-white leading-tight font-semibold tracking-tight">
                Stay<br>
                <span class="italic font-normal text-gold">somewhere</span><br>
                extraordinary.
            </h1>
            <p class="mt-6 text-base sm:text-lg text-stone-300/80 max-w-xl leading-relaxed font-light">
                A hand-picked collection of the world's most considered stays — where architecture, service, and silence converge.
            </p>
        </div>

        <!-- Search Bar (glass card) -->
        <div class="mt-12 glass rounded-2xl p-4 sm:p-6 max-w-3xl" data-reveal>
            <form action="/search.php" method="GET" class="grid grid-cols-2 sm:grid-cols-4 gap-3 items-end">
                <div class="sm:col-span-2 field">
                    <label class="lux-label">
                        <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                        Destination
                    </label>
                    <input type="text" name="target" placeholder="City, country or hotel…"
                           class="lux-input lux-input-lg" value="<?= e($_GET['target'] ?? '') ?>">
                </div>
                <div class="field">
                    <label class="lux-label">Check in</label>
                    <input type="date" name="check_in" class="lux-input lux-input-lg" value="<?= e($_GET['check_in'] ?? '') ?>">
                </div>
                <div class="field">
                    <label class="lux-label">Check out</label>
                    <input type="date" name="check_out" class="lux-input lux-input-lg" value="<?= e($_GET['check_out'] ?? '') ?>">
                </div>
                <div class="col-span-2 sm:col-span-4 mt-1">
                    <button type="submit" class="btn btn-gold w-full py-4 rounded-xl text-base font-semibold">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                        Find your stay
                    </button>
                </div>
            </form>
        </div>
    </div>
    <!-- scroll hint -->
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 text-white/40 z-10 animate-pulse hidden md:flex flex-col items-center">
        <span class="text-xs tracking-widest uppercase mb-2">Scroll</span>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3"/></svg>
    </div>
</section>

<!-- ===== FEATURED HOTELS ===== -->
<section class="py-20 md:py-28 bg-stone-50" data-reveal>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row lg:items-end justify-between mb-12 lg:mb-16 gap-4">
            <div>
                <span class="text-xs tracking-[0.28em] uppercase text-gold font-medium">Curated stays</span>
                <h2 class="font-display text-3xl md:text-4xl lg:text-5xl text-navy-900 mt-1 leading-tight">Our houses</h2>
            </div>
            <a href="/search.php" class="text-sm font-medium text-navy-900 hover:text-gold transition-colors flex items-center gap-1.5">
                Browse all
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
            </a>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
            <?php foreach ($hotels as $h): ?>
            <a href="/hotel.php?slug=<?= e($h['slug']) ?>" class="hotel-card card-shadow bg-white rounded-2xl overflow-hidden group">
                <div class="relative overflow-hidden aspect-[4/3]">
                    <img src="<?= e($h['main_image']) ?>" alt="<?= e($h['name']) ?>"
                         class="card-img w-full h-full object-cover"
                         loading="lazy">
                    <div class="absolute inset-0 bg-gradient-to-t from-navy-900/40 via-transparent to-transparent"></div>
                    <div class="absolute bottom-3 left-3 flex items-center gap-2">
                        <?= hotel_stars((int)$h['star_rating']) ?>
                    </div>
                </div>
                <div class="p-5 lg:p-6">
                    <div class="flex items-center gap-2 text-xs text-stone-400 uppercase tracking-wide mb-1.5">
                        <span><?= e($h['city']) ?>, <?= e($h['country']) ?></span>
                    </div>
                    <h3 class="font-display text-xl font-semibold text-navy-900 group-hover:text-gold transition-colors leading-tight"><?= e($h['name']) ?></h3>
                    <p class="mt-2 text-sm text-stone-500 leading-relaxed line-clamp-2"><?= e($h['short_desc']) ?></p>
                    <div class="mt-4 flex items-center justify-between">
                        <span class="text-sm">
                            <span class="font-semibold text-navy-900 text-base"><?= money((float)$h['price_from']) ?></span>
                            <span class="text-stone-400 text-xs font-medium"> / night</span>
                        </span>
                        <span class="text-xs font-medium text-gold group-hover:gap-2 flex items-center gap-1 transition-all">
                            View stay
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                        </span>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===== DESTINATIONS ===== -->
<section class="py-20 md:py-28 bg-cream" data-reveal>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <span class="text-xs tracking-[0.28em] uppercase text-gold font-medium">Destinations</span>
            <h2 class="font-display text-3xl md:text-4xl lg:text-5xl text-navy-900 mt-2 leading-tight">Find where to go</h2>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($dests as $d): ?>
            <a href="/search.php?target=<?= urlencode($d['city']) ?>"
               class="group relative rounded-2xl overflow-hidden aspect-[4/3] card-shadow bg-navy-800">
                <div class="absolute inset-0 bg-gradient-to-t from-navy-900/70 to-navy-900/20 z-10"></div>
                <div class="absolute bottom-0 left-0 right-0 p-6 z-20">
                    <h3 class="font-display text-2xl text-white font-semibold"><?= e($d['city']) ?></h3>
                    <p class="text-stone-300 text-sm mt-1"><?= e($d['country']) ?> · <?= (int)$d['hotels'] ?> <?= (int)$d['hotels'] === 1 ? 'stay' : 'stays' ?></p>
                </div>
                <div class="absolute inset-0 bg-navy-900">
                    <?php
                    // Show a distinct Unsplash image per city
                    $cityImgs = [
                        'Amalfi' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=600&q=70',
                        'Kyoto' => 'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?auto=format&fit=crop&w=600&q=70',
                        'Marrakech' => 'https://images.unsplash.com/photo-1539020140153-e479b8c22e70?auto=format&fit=crop&w=600&q=70',
                        'Zermatt' => 'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?auto=format&fit=crop&w=600&q=70',
                        'Seminyak' => 'https://images.unsplash.com/photo-1604669594139-da5e31f332f3?auto=format&fit=crop&w=600&q=70',
                        'New York' => 'https://images.unsplash.com/photo-1496442226666-8d4d0e62e6e9?auto=format&fit=crop&w=600&q=70',
                    ];
                    $imgUrl = $cityImgs[$d['city']] ?? 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=600&q=70';
                    ?>
                    <img src="<?= e($imgUrl) ?>" alt="<?= e($d['city']) ?>"
                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105"
                         loading="lazy">
                </div>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===== TESTIMONIALS ===== -->
<section class="py-20 md:py-28 bg-stone-50" data-reveal>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
            <span class="text-xs tracking-[0.28em] uppercase text-gold font-medium">Testimonials</span>
            <h2 class="font-display text-3xl md:text-4xl lg:text-5xl text-navy-900 mt-2 leading-tight">What our guests say</h2>
        </div>
        <div class="grid md:grid-cols-3 gap-6 lg:gap-8">
            <?php foreach ($testimonials as $t): ?>
            <div class="bg-white rounded-2xl p-6 lg:p-8 card-shadow-soft" data-reveal>
                <?= str_repeat('<svg class="w-4 h-4 inline-block text-gold" viewBox="0 0 20 20" fill="currentColor"><path d="M10 1.5l2.6 5.27 5.82.85-4.21 4.1.99 5.79L10 14.9l-5.2 2.61.99-5.79-4.21-4.1 5.82-.85L10 1.5z"/></svg>', $t['rating']) ?>
                <p class="mt-4 text-stone-600 leading-relaxed text-sm">"<?= e($t['text']) ?>"</p>
                <div class="mt-6 flex items-center gap-3">
                    <img src="<?= e($t['img']) ?>" alt="" class="w-10 h-10 rounded-full object-cover" loading="lazy">
                    <div>
                        <p class="text-sm font-semibold text-navy-900"><?= e($t['name']) ?></p>
                        <p class="text-xs text-stone-400"><?= e($t['loc']) ?></p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===== VALUES / BRAND BLOCK ===== -->
<section class="py-20 md:py-28 bg-navy-900 text-white" data-reveal>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-5">
                <span class="text-xs tracking-[0.28em] uppercase text-gold font-medium">The Aurelia difference</span>
                <h2 class="font-display text-3xl md:text-4xl lg:text-5xl leading-tight mt-2 text-white">Fewer places. Deeper stays. Everywhere.</h2>
                <p class="mt-5 text-stone-400 leading-relaxed">We select fewer than one in a hundred properties. Every Aurelia house is visited, vetted, and continuously reviewed by our curators — so you never have to wonder.</p>
                <a href="/about.php" class="btn btn-ghost inline-flex mt-6 px-6 py-3 rounded-full text-sm">Our story</a>
            </div>
            <div class="lg:col-span-6 lg:col-start-7">
                <div class="grid grid-cols-2 gap-5">
                    <?php $values = [
                        ['Verified stays', 'Every property is personally inspected by a curator.'],
                        ['24/7 concierge', 'We know every house manager by name — ask us anything.'],
                        ['Flexible cancel', 'Free cancellation up to 48 hours before check-in.'],
                        ['No hidden fees', 'What you see is what you pay, every time.'],
                    ]; ?>
                    <?php foreach ($values as $v): ?>
                    <div class="border border-white/10 rounded-2xl p-5 backdrop-blur-sm bg-white/[.02]">
                        <div class="w-9 h-9 rounded-lg bg-gold/10 flex items-center justify-center mb-3">
                            <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                        </div>
                        <h4 class="font-display text-lg text-white font-semibold"><?= e($v[0]) ?></h4>
                        <p class="text-xs text-stone-400 mt-1 leading-relaxed"><?= e($v[1]) ?></p>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php render_footer(); ?>