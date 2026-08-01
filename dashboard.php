<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';
require_login();

$user    = current_user();
$bookings = get_user_bookings((int)$user['id']);

render_header(['title'=>'My trips', 'active'=>'']);?>

<section class="pt-28 pb-16 min-h-screen bg-stone-50">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-10">
            <div>
                <h1 class="font-display text-3xl md:text-4xl text-navy-900">Welcome, <?= e($user['first_name']) ?></h1>
                <p class="text-stone-400 text-sm mt-1"><?= e($user['email']) ?></p>
            </div>
            <a href="/search.php" class="btn btn-gold px-6 py-3 rounded-xl text-sm font-semibold">Book a new stay</a>
        </div>

        <?php if (!$bookings): ?>
        <div class="text-center py-20 bg-white rounded-2xl card-shadow-soft">
            <svg class="w-14 h-14 text-stone-200 mx-auto mb-4" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m6-6H6"/></svg>
            <p class="text-stone-500">No trips yet.</p>
            <a href="/search.php" class="btn btn-gold mt-6 px-6 py-3 rounded-full text-sm">Explore hotels</a>
        </div>
        <?php else: ?>
        <div class="grid gap-6">
            <?php foreach ($bookings as $b): ?>
            <div class="bg-white rounded-2xl overflow-hidden card-shadow flex flex-col sm:flex-row">
                <div class="sm:w-48 shrink-0 aspect-[4/3] sm:aspect-auto bg-navy-800">
                    <img src="<?= e($b['main_image']) ?>" alt="" class="w-full h-full object-cover" loading="lazy">
                </div>
                <div class="flex-1 p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-xs tracking-wider uppercase <?= $b['status'] === 'confirmed' ? 'text-green-600' : ($b['status'] === 'cancelled' ? 'text-red-400' : 'text-stone-400') ?>">
                                <?= e($b['status']) ?>
                            </span>
                            <span class="text-xs font-mono text-stone-300">#<?= e($b['booking_code']) ?></span>
                        </div>
                        <h3 class="font-display text-lg font-semibold text-navy-900 mt-1"><?= e($b['hotel_name']) ?></h3>
                        <p class="text-sm text-stone-400 mt-0.5"><?= e($b['city']) ?> · <?= e($b['room_name']) ?></p>
                        <div class="flex items-center gap-4 mt-2 text-xs text-stone-500">
                            <span>In: <?= e($b['check_in']) ?></span>
                            <span>Out: <?= e($b['check_out']) ?></span>
                            <span><?= (int)$b['nights'] ?> <?= (int)$b['nights'] === 1 ? 'night' : 'nights' ?></span>
                        </div>
                    </div>
                    <div class="text-right sm:text-center shrink-0">
                        <p class="font-display text-2xl font-semibold text-navy-900"><?= money((float)$b['total_amount']) ?></p>
                        <p class="text-xs text-stone-400">total</p>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php render_footer();