<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

render_header(['title'=>'About', 'active'=>'about']);?>

<section class="pt-28 pb-16">
    <!-- Brand story -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-6">
                <span class="text-xs tracking-[0.28em] uppercase text-gold font-medium">Our story</span>
                <h1 class="font-display text-4xl md:text-5xl text-navy-900 mt-2 leading-tight">Crafted for those who expect more.</h1>
                <p class="mt-6 text-stone-600 leading-relaxed">Aurelia Hotels Collection was born from a conviction that travel should be more than just comfortable — it should be quietly transformative. We search the world for stays that deliver exceptional architecture, honest service, and a profound sense of place.</p>
                <p class="mt-4 text-stone-500 leading-relaxed">Every property in our collection is curated, not aggregated. Our team visits each house, meets the hosts, and vets every amenity before it earns the Aurelia mark.</p>
            </div>
            <div class="lg:col-span-5 lg:col-start-8">
                <div class="rounded-2xl overflow-hidden card-shadow">
                    <img src="https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?auto=format&fit=crop&w=800&q=80" alt="" class="w-full" loading="lazy">
                </div>
            </div>
        </div>
    </div>

    <!-- Stats -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-20">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
            <?php
            $stats = [
                ['6', 'Destinations', 'hotels around the globe'],
                ['150+', 'Hospitality checks', 'performed annually'],
                ['99%', 'Guest satisfaction', 'across all reviews'],
                ['100%', 'Carbon offset', 'on every booking'],
            ];
            foreach ($stats as $s): ?>
            <div class="bg-cream rounded-2xl p-6 text-center card-shadow-soft">
                <p class="font-display text-4xl font-bold text-navy-900"><?= e($s[0]) ?></p>
                <p class="text-sm font-semibold text-navy-900 mt-1"><?= e($s[1]) ?></p>
                <p class="text-xs text-stone-400 mt-0.5"><?= e($s[2]) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Team photos -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-20">
        <div class="text-center mb-12">
            <span class="text-xs tracking-[0.28em] uppercase text-gold font-medium">The team</span>
            <h2 class="font-display text-3xl md:text-4xl text-navy-900 mt-2">Behind Aurelia</h2>
        </div>
        <div class="grid sm:grid-cols-3 gap-6 text-center">
            <?php
            $team = [
                ['Sophia', 'Arman', 'Founder & Curator', 'https://images.unsplash.com/photo-1578991620846-16bf4c78a63e?w=200&q=80'],
                ['Hugo', 'Lefevre', 'Head of Hospitality', 'https://images.unsplash.com/photo-1566492031773-4f4e44671857?w=200&q=80'],
                ['Ava', 'Chen', 'Director of Design', 'https://images.unsplash.com/photo-1580489944761-15a19d654956?w=200&q=80'],
            ];
            foreach ($team as $m): ?>
            <div>
                <img src="<?= e($m[3]) ?>" alt="<?= e($m[0] . ' ' . $m[1]) ?>" class="w-24 h-24 rounded-full object-cover mx-auto" loading="lazy">
                <p class="mt-4 font-semibold text-navy-900 text-sm"><?= e($m[0]) ?> <?= e($m[1]) ?></p>
                <p class="text-xs text-stone-400"><?= e($m[2]) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php render_footer();