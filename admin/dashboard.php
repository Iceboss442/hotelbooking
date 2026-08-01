<?php
declare(strict_types=1);
require __DIR__ . '/inc.php';
admin_header('Overview');

$stmt = db()->query('SELECT COUNT(*) FROM hotels');
$totalHotels = (int)$stmt->fetchColumn();
$stmt = db()->query('SELECT COUNT(*) FROM rooms');
$totalRooms = (int)$stmt->fetchColumn();
$stmt = db()->query('SELECT COUNT(*) FROM bookings');
$totalBookings = (int)$stmt->fetchColumn();
$stmt = db()->query('SELECT COUNT(*) FROM users WHERE is_admin = 0');
$totalGuests = (int)$stmt->fetchColumn();

$bookings = db()->query("SELECT b.*, h.name AS hotel_name, CONCAT(u.first_name,' ',u.last_name) AS guest
                          FROM bookings b JOIN hotels h ON h.id = b.hotel_id
                          JOIN users u ON u.id = b.user_id
                          ORDER BY b.created_at DESC LIMIT 8")->fetchAll();
?>

<div class="flex items-center justify-between mb-8">
    <h1 class="font-display text-3xl text-navy-900">Overview</h1>
    <p class="text-xs text-stone-400">Last updated <?= date('M j, H:i') ?></p>
</div>

<!-- Stats -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-10">
    <?php
    $cards = [
        ['Hotels', $totalHotels, 'https://images.unsplash.com/photo-1571896349842-33c89424de2d?auto=format&fit=crop&w=400&q=10'],
        ['Rooms', $totalRooms, 'https://images.unsplash.com/photo-1611892440504-42a797e7e3e1?auto=format&fit=crop&w=400&q=10'],
        ['Bookings', $totalBookings, 'https://images.unsplash.com/photo-1542314831-06fcd9394450?auto=format&fit=crop&w=400&q=10'],
        ['Guests', $totalGuests, 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=400&q=10'],
    ];
    foreach ($cards as $c): ?>
    <div class="bg-white rounded-2xl p-5 card-shadow-soft relative overflow-hidden">
        <p class="text-xs tracking-wider uppercase text-stone-400 font-medium"><?= e($c[0]) ?></p>
        <p class="font-display text-4xl font-bold text-navy-900 mt-1"><?= $c[1] ?></p>
    </div>
    <?php endforeach; ?>
</div>

<!-- Recent bookings -->
<div class="bg-white rounded-2xl p-6 card-shadow-soft">
    <div class="flex items-center justify-between mb-5">
        <h2 class="font-display text-xl text-navy-900">Recent bookings</h2>
        <a href="/admin/bookings.php" class="text-xs text-gold font-medium hover:underline">View all</a>
    </div>
    <?php if (!$bookings): ?><p class="text-stone-400 text-sm">No bookings yet.</p>
    <?php else: ?>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead><tr class="text-left text-stone-400 text-xs uppercase tracking-wider border-b border-stone-100">
                <th class="pb-3">Code</th><th class="pb-3">Hotel</th><th class="pb-3">Guest</th><th class="pb-3">Dates</th><th class="pb-3">Amount</th><th class="pb-3">Status</th>
            </tr></thead>
            <tbody>
            <?php foreach ($bookings as $b): ?>
            <tr class="border-b border-stone-50">
                <td class="py-2.5 font-mono text-xs"><?= e($b['booking_code']) ?></td>
                <td class="py-2.5 font-medium"><?= e($b['hotel_name']) ?></td>
                <td class="py-2.5 text-stone-500"><?= e($b['guest']) ?></td>
                <td class="py-2.5 text-stone-500"><?= e($b['check_in']) ?> → <?= e($b['check_out']) ?></td>
                <td class="py-2.5 font-semibold"><?= money((float)$b['total_amount']) ?></td>
                <td class="py-2.5"><span class="text-xs px-2 py-1 rounded-full <?= $b['status'] === 'confirmed' ? 'bg-green-50 text-green-700' : ($b['status'] === 'cancelled' ? 'bg-red-50 text-red-500' : 'bg-stone-100 text-stone-500') ?>"><?= e($b['status']) ?></span></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
</div>

<?php admin_footer();