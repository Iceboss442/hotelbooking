<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$slug = trim($_GET['slug'] ?? '');
$hotel = $slug ? get_hotel_by_slug($slug) : null;
if (!$hotel) {
    http_response_code(404);
    render_header(['title'=>'Not found', 'subtitle'=>'Hotel not found']);
    echo '<section class="pt-32 min-h-screen flex items-center justify-center"><div class="text-center"><h1 class="font-display text-4xl text-navy-900">Not found</h1><p class="mt-2 text-stone-500">This page does not exist.</p><a href="/search.php" class="btn btn-gold mt-6 px-6 py-3 rounded-full">Explore hotels</a></div></section>';
    render_footer(); exit;
}

$rooms   = get_rooms_by_hotel((int)$hotel['id']);
$reviews = get_hotel_reviews((int)$hotel['id']);
$avg     = hotel_avg_rating((int)$hotel['id']);
$rCount  = hotel_review_count((int)$hotel['id']);
$gallery = array_filter(explode('|', $hotel['gallery'] ?? ''));
$amenities = get_hotel_amenities_unique((int)$hotel['id']);

render_header(['title'=>$hotel['name'], 'subtitle'=>$hotel['city'], 'description'=>$hotel['short_desc']]);?>

<!-- ===== HERO/GALLERY ===== -->
<section class="pt-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4" data-gallery>
        <div class="grid lg:grid-cols-12 gap-4">
            <!-- Main large image -->
            <div class="lg:col-span-8 rounded-2xl overflow-hidden aspect-[4/3] lg:aspect-auto bg-navy-900 card-shadow">
                <img data-main src="<?= e($gallery[0] ?? $hotel['main_image']) ?>" alt="<?= e($hotel['name']) ?>"
                     class="w-full h-full object-cover" style="max-height: 72vh;">
            </div>
            <!-- Thumbnail grid -->
            <div class="lg:col-span-4 grid grid-cols-2 lg:grid-cols-1 gap-4">
                <?php foreach ($gallery as $i => $img): ?>
                <button type="button" data-thumb data-full="<?= e($img) ?>" data-caption="<?= e($hotel['name']) ?> — gallery"
                        class="rounded-xl overflow-hidden aspect-[4/3] lg:aspect-auto bg-navy-800 focus:outline-none <?= $i === 0 ? 'ring-2 ring-gold' : '' ?>">
                    <img src="<?= e($img) ?>" alt="" class="w-full h-full object-cover hover:scale-105 transition duration-500" loading="lazy">
                </button>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- ===== HOTEL INFO ===== -->
<section class="py-10 lg:py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-3 gap-10 lg:gap-14">
            <!-- Left: main content -->
            <div class="lg:col-span-2">
                <div class="flex flex-wrap items-center gap-3 text-sm mb-4">
                    <span class="text-xs tracking-[0.2em] uppercase text-gold font-medium"><?= e($hotel['city']) ?>, <?= e($hotel['country']) ?></span>
                    <span class="text-stone-300">·</span>
                    <?= hotel_stars((int)$hotel['star_rating']) ?>
                    <?php if ($avg): ?>
                    <span class="text-stone-300">·</span>
                    <span class="flex items-center gap-1 text-stone-500"><?= star_row($avg) ?> <span class="text-xs">(<?= $rCount ?>)</span></span>
                    <?php endif; ?>
                </div>
                <h1 class="font-display text-3xl md:text-4xl lg:text-5xl text-navy-900 leading-tight"><?= e($hotel['name']) ?></h1>
                <p class="mt-6 text-stone-600 leading-relaxed max-w-2xl"><?= nl2br(e($hotel['description'])) ?></p>

                <!-- Address -->
                <div class="mt-8 flex items-start gap-2.5 text-sm text-stone-500">
                    <svg class="w-5 h-5 text-gold flex-none mt-0.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
                    <span><?= e($hotel['address']) ?: e($hotel['city']) . ', ' . e($hotel['country']) ?></span>
                </div>

                <!-- Amenities -->
                <?php if ($amenities): ?>
                <div class="mt-12">
                    <h3 class="font-display text-2xl text-navy-900">Amenities</h3>
                    <div class="mt-4 flex flex-wrap gap-3">
                        <?php foreach ($amenities as $a): ?>
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-cream text-navy-900 rounded-full text-xs font-medium">
                            <svg class="w-4 h-4 text-gold" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                            <?= e($a['name']) ?>
                        </span>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Map placeholder -->
                <div class="mt-12">
                    <h3 class="font-display text-2xl text-navy-900">Location</h3>
                    <div class="mt-4 bg-stone-200 rounded-2xl overflow-hidden aspect-[21/9] relative card-shadow-soft">
                        <div class="absolute inset-0 flex items-center justify-center bg-stone-100 text-stone-400 text-sm flex-col gap-1">
                            <svg class="w-8 h-8 text-stone-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 6.75V15m6-6v8.25m.503 3.498 4.875-2.437c.381-.19.622-.58.622-1.006V4.82c0-.836-.88-1.38-1.628-1.006l-3.869 1.934c-.317.159-.69.159-1.006 0L9.503 3.252a1.125 1.125 0 0 0-1.006 0L3.622 5.689C3.24 5.88 3 6.27 3 6.695V19.18c0 .836.88 1.38 1.628 1.006l3.869-1.934c.317-.159.69-.159 1.006 0l4.994 2.497c.317.158.69.158 1.006 0Z"/></svg>
                            <span>Map loading … <?= e($hotel['city']) ?>, <?= e($hotel['country']) ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right sidebar: booking CTA -->
            <div class="lg:col-span-1">
                <div class="sticky top-28 bg-white rounded-2xl p-6 card-shadow-soft">
                    <span class="text-xs tracking-[0.2em] uppercase text-gold font-medium">From</span>
                    <p class="mt-1"><span class="font-display text-4xl font-semibold text-navy-900"><?= money((float)$hotel['price_from']) ?></span> <span class="text-sm text-stone-400">/ night</span></p>
                    <hr class="my-5 border-stone-100">
                    <a href="#rooms" class="btn btn-gold w-full py-3.5 rounded-xl text-sm font-semibold">
                        See rooms &amp; rates
                    </a>
                    <p class="mt-3 text-xs text-stone-400 text-center">Free cancellation up to 48h</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===== ROOMS ===== -->
<section id="rooms" class="py-16 bg-cream">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12" data-reveal>
            <span class="text-xs tracking-[0.28em] uppercase text-gold font-medium">Rooms & suites</span>
            <h2 class="font-display text-3xl md:text-4xl text-navy-900 mt-2">Choose your space</h2>
        </div>
        <div class="grid gap-6 lg:gap-8">
            <?php foreach ($rooms as $r): ?>
            <?php $roomAmenities = get_room_amenities((int)$r['id']); ?>
            <div class="bg-white rounded-2xl overflow-hidden card-shadow flex flex-col lg:flex-row" data-reveal>
                <div class="lg:w-80 xl:w-96 shrink-0 aspect-[4/3] lg:aspect-auto bg-navy-800">
                    <img src="<?= e($r['image']) ?: $hotel['main_image'] ?>" alt="<?= e($r['name']) ?>"
                         class="w-full h-full object-cover" loading="lazy">
                </div>
                <div class="flex-1 p-5 lg:p-6 xl:p-8 flex flex-col justify-between">
                    <div>
                        <div class="flex flex-wrap items-start justify-between gap-2">
                            <h3 class="font-display text-xl font-semibold text-navy-900"><?= e($r['name']) ?></h3>
                            <span class="text-lg font-semibold text-navy-900 whitespace-nowrap"><?= money((float)$r['price_per_night']) ?> <span class="text-xs text-stone-400 font-normal">/ night</span></span>
                        </div>
                        <p class="mt-2 text-sm text-stone-500 leading-relaxed"><?= e($r['description']) ?></p>
                        <div class="flex flex-wrap gap-x-5 gap-y-1 mt-4 text-xs text-stone-500">
                            <?php if ($r['bed_type']): ?><span class="flex items-center gap-1"><svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75a3 3 0 0 0-3-3M7.5 14.25h9M7.5 14.25V6.75h9v7.5"/></svg> <?= e($r['bed_type']) ?></span><?php endif; ?>
                            <?php if ($r['size_sqm']): ?><span class="flex items-center gap-1"><svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75v4.5m0-4.5h4.5m-4.5 0L9 9m15.75-5.25v4.5m0-4.5h-4.5m4.5 0L15 9M3.75 20.25v-4.5m0 4.5h4.5m-4.5 0L9 15m15.75 5.25v-4.5m0 4.5h-4.5m4.5 0L15 15"/></svg> <?= (int)$r['size_sqm'] ?> m²</span><?php endif; ?>
                            <span class="flex items-center gap-1"><svg class="w-4 h-4 text-stone-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/></svg> <?= (int)$r['capacity'] ?> guests</span>
                        </div>
                        <?php if ($roomAmenities): ?>
                        <div class="flex flex-wrap gap-1.5 mt-3">
                            <?php foreach ($roomAmenities as $ra): ?>
                            <span class="inline-flex items-center gap-0.5 px-2 py-0.5 bg-cream/80 text-xs text-stone-600 rounded-full">
                                <svg class="w-3 h-3 text-gold" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                <?= e($ra['name']) ?>
                            </span>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                    <div class="mt-4">
                        <a href="/booking.php?room=<?= (int)$r['id'] ?>&hotel=<?= (int)$hotel['id'] ?>"
                           class="btn btn-navy px-6 py-3 rounded-xl text-sm font-medium">
                            Book this room
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ===== REVIEWS ===== -->
<section class="py-16 bg-stone-50" data-reveal>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-10">
            <div>
                <span class="text-xs tracking-[0.28em] uppercase text-gold font-medium">Guest reviews</span>
                <h2 class="font-display text-3xl md:text-4xl text-navy-900 mt-1">
                    <?= $avg ? number_format($avg, 1) : '—' ?>
                    <span class="text-stone-300 text-2xl">·</span>
                    <?= $rCount ?> <?= $rCount === 1 ? 'review' : 'reviews' ?>
                </h2>
            </div>
            <?php if (is_logged_in()): ?>
            <button data-review-trigger class="text-sm font-medium text-gold hover:text-gold-deep transition flex items-center gap-1">
                Write a review
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10"/></svg>
            </button>
            <?php endif; ?>
        </div>

        <!-- Review form (logged in) -->
        <?php if (is_logged_in()): ?>
        <form id="reviewForm" method="POST" action="/review-submit.php" class="hidden bg-white rounded-2xl p-6 mb-8 card-shadow-soft" data-validate>
            <?= csrf_input() ?>
            <input type="hidden" name="hotel_id" value="<?= (int)$hotel['id'] ?>">
            <div class="grid sm:grid-cols-2 gap-4">
                <div class="field">
                    <label class="lux-label">Rating</label>
                    <div class="flex gap-1" id="ratingPicker">
                        <?php for ($i = 1; $i <= 5; $i++): ?>
                        <input type="radio" name="rating" value="<?= $i ?>" id="r<?= $i ?>" class="sr-only peer" required>
                        <label for="r<?= $i ?>" class="cursor-pointer text-2xl text-stone-200 peer-checked:text-gold hover:text-gold transition">★</label>
                        <?php endfor; ?>
                    </div>
                </div>
                <div class="field">
                    <label class="lux-label">Title</label>
                    <input type="text" name="title" class="lux-input" required>
                </div>
            </div>
            <div class="mt-4 field">
                <label class="lux-label">Your review</label>
                <textarea name="body" rows="3" class="lux-input resize-none" required></textarea>
            </div>
            <button type="submit" class="btn btn-gold mt-4 px-6 py-3 rounded-xl text-sm">Submit</button>
        </form>
        <?php endif; ?>

        <!-- Review list -->
        <div class="grid sm:grid-cols-2 gap-5 lg:gap-6">
            <?php foreach ($reviews as $rv): ?>
            <div class="bg-white rounded-2xl p-5 card-shadow-soft" data-reveal>
                <div class="flex items-center gap-1 mb-2">
                    <?= str_repeat('<svg class="w-4 h-4 text-gold" viewBox="0 0 20 20" fill="currentColor"><path d="M10 1.5l2.6 5.27 5.82.85-4.21 4.1.99 5.79L10 14.9l-5.2 2.61.99-5.79-4.21-4.1 5.82-.85L10 1.5z"/></svg>', (int)$rv['rating']) ?>
                </div>
                <h4 class="font-display text-lg font-semibold text-navy-900"><?= e($rv['title'] ?? '') ?></h4>
                <p class="mt-1 text-sm text-stone-500 leading-relaxed">"<?= e($rv['body']) ?>"</p>
                <p class="mt-3 text-xs text-stone-400">— <?= e($rv['author_name'] ?? 'Anonymous') ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php render_footer(); ?>