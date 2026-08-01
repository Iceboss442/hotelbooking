<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$filters = [];
$q       = trim($_GET['target'] ?? '');
$min_p   = $_GET['min_price'] ?? '';
$max_p   = $_GET['max_price'] ?? '';
$stars   = $_GET['stars'] ?? [];
$page    = max(1, (int)($_GET['page'] ?? 1));
$perPage = 12;
$offset  = ($page - 1) * $perPage;

if ($q)       $filters['target'] = $q;
if ($min_p !== '') $filters['min_price'] = (float)$min_p;
if ($max_p !== '') $filters['max_price'] = (float)$max_p;
if ($stars && is_array($stars)) $filters['stars'] = $stars;

$total     = count_hotels($filters);
$hotels    = search_hotels($filters, $perPage, $offset);
$amenities = get_all_amenities();
$totalPages = max(1, (int)ceil($total / $perPage));

render_header(['title'=>'Explore', 'subtitle'=>'Find your stay', 'active'=>'search']);?>

<section class="pt-28 pb-10 bg-navy-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="font-display text-4xl md:text-5xl text-white leading-tight">Explore our collection</h1>
        <p class="mt-2 text-stone-400"><?= $total ?> <?= $total === 1 ? 'stay' : 'stays' ?> across the world</p>
    </div>
</section>

<section class="py-10 bg-stone-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-4 gap-8">
            <!-- ===== SIDEBAR FILTERS ===== -->
            <aside class="lg:col-span-1">
                <form id="filterForm" method="GET" action="/search.php" class="bg-white rounded-2xl p-6 card-shadow-soft sticky top-28 space-y-6">
                    <input type="hidden" name="page" value="1">
                    <div class="field">
                        <label class="lux-label">Destination</label>
                        <input type="text" name="target" value="<?= e($q) ?>" placeholder="City or hotel…"
                               class="lux-input" autocomplete="off">
                    </div>

                    <div>
                        <label class="lux-label">Max price / night</label>
                        <input type="range" id="priceRange" name="max_price"
                               min="100" max="1500" step="50"
                               value="<?= e($max_p ?: '1500') ?>"
                               class="lux-range mt-2">
                        <div class="flex items-center justify-between mt-2 text-sm">
                            <span class="text-stone-500">$100</span>
                            <span id="priceDisplay" class="font-semibold text-navy-900"><?= $max_p ? '$'.number_format((int)$max_p) : '$1,500' ?></span>
                        </div>
                        <input type="hidden" id="priceMax" name="max_price" value="<?= e($max_p ?: '1500') ?>">
                    </div>

                    <div>
                        <label class="lux-label">Star rating</label>
                        <div class="space-y-2 mt-2">
                            <?php foreach ([5, 4, 3] as $s): ?>
                            <label class="flex items-center gap-2.5 cursor-pointer text-sm text-stone-700">
                                <input type="checkbox" name="stars[]" value="<?= $s ?>"
                                       class="lux-check rounded border-stone-300"
                                       <?= in_array((string)$s, (array)$stars, true) ? 'checked' : '' ?>>
                                <span class="flex items-center gap-0.5"><?= hotel_stars($s) ?></span>
                            </label>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-navy w-full py-3 rounded-xl text-sm">Apply</button>
                    <a href="/search.php" class="block text-center text-xs text-stone-400 hover:text-navy-900 transition">Clear all</a>
                </form>
            </aside>

            <!-- ===== RESULTS ===== -->
            <div class="lg:col-span-3">
                <?php if (!$hotels): ?>
                <div class="text-center py-20">
                    <svg class="w-12 h-12 text-stone-300 mx-auto mb-4" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                    <p class="text-stone-500">No stays match your filters.</p>
                    <a href="/search.php" class="text-gold text-sm hover:underline mt-2 inline-block">Reset filters</a>
                </div>
                <?php else: ?>
                <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-5 lg:gap-6">
                    <?php foreach ($hotels as $h): ?>
                    <a href="/hotel.php?slug=<?= e($h['slug']) ?>" class="hotel-card card-shadow bg-white rounded-2xl overflow-hidden group">
                        <div class="relative overflow-hidden aspect-[4/3]">
                            <img src="<?= e($h['main_image']) ?>" alt="" class="card-img w-full h-full object-cover" loading="lazy">
                            <div class="absolute inset-0 bg-gradient-to-t from-navy-900/40 via-transparent to-transparent"></div>
                        </div>
                        <div class="p-4 lg:p-5">
                            <div class="flex items-center gap-2 text-xs text-stone-400 uppercase tracking-wide mb-1">
                                <span><?= e($h['city']) ?>, <?= e($h['country']) ?></span>
                                <span class="ml-auto"><?= hotel_stars((int)$h['star_rating']) ?></span>
                            </div>
                            <h3 class="font-display text-lg font-semibold text-navy-900 group-hover:text-gold transition-colors"><?= e($h['name']) ?></h3>
                            <?php if (!empty($h['avg_rating'])): ?>
                            <div class="flex items-center gap-1 mt-1.5">
                                <?= star_row((float)$h['avg_rating']) ?>
                                <span class="text-xs text-stone-400">(<?= (int)$h['review_count'] ?>)</span>
                            </div>
                            <?php endif; ?>
                            <div class="mt-3 flex items-center justify-between pt-3 border-t border-stone-100">
                                <span class="text-sm">
                                    <span class="font-semibold text-navy-900"><?= money((float)$h['price_from']) ?></span>
                                    <span class="text-xs text-stone-400">/ night</span>
                                </span>
                                <span class="text-xs text-gold font-medium">View</span>
                            </div>
                        </div>
                    </a>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                <div class="mt-10 flex items-center justify-center gap-2">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?<?= http_build_query(array_merge($_GET, ['page' => $i], ['stars' => (array)($stars)])) ?>"
                       class="w-9 h-9 rounded-xl flex items-center justify-center text-sm font-medium transition
                              <?= $i === $page ? 'bg-navy-900 text-white' : 'bg-white text-stone-500 hover:bg-stone-100' ?>">
                        <?= $i ?>
                    </a>
                    <?php endfor; ?>
                </div>
                <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<?php render_footer(); ?>