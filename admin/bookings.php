<?php
declare(strict_types=1);
require __DIR__ . '/inc.php';

// Handle status update
if (is_post() && csrf_check() && isset($_POST['status']) && isset($_POST['id'])) {
    $id = (int)$_POST['id'];
    update_booking_status($id, $_POST['status']);
    flash('success', 'Booking status updated.');
    redirect('/admin/bookings.php');
}

$all = get_all_bookings_admin();
admin_header('Bookings');
?>

<div class="flex items-center justify-between mb-6">
    <h1 class="font-display text-3xl text-navy-900">Bookings</h1>
    <span class="text-xs text-stone-400"><?= count($all) ?> total</span>
</div>

<div class="bg-white rounded-2xl overflow-hidden card-shadow-soft">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead><tr class="text-left text-stone-400 text-xs uppercase tracking-wider bg-stone-50">
                <th class="p-4">Code</th><th class="p-4">Hotel</th><th class="p-4">Guest</th><th class="p-4">Check-in</th><th class="p-4">Check-out</th><th class="p-4">Nights</th><th class="p-4">Amount</th><th class="p-4">Status</th><th class="p-4">Action</th>
            </tr></thead>
            <tbody>
            <?php foreach ($all as $b): ?>
            <tr class="border-b border-stone-50 hover:bg-stone-50/50">
                <td class="p-4 font-mono text-xs font-medium"><?= e($b['booking_code']) ?></td>
                <td class="p-4"><?= e($b['hotel_name']) ?></td>
                <td class="p-4">
                    <p class="font-medium"><?= e($b['guest_name'] ?? '') ?></p>
                    <p class="text-xs text-stone-400"><?= e($b['email'] ?? '') ?></p>
                </td>
                <td class="p-4 text-stone-500"><?= e($b['check_in']) ?></td>
                <td class="p-4 text-stone-500"><?= e($b['check_out']) ?></td>
                <td class="p-4"><?= (int)$b['nights'] ?></td>
                <td class="p-4 font-semibold"><?= money((float)$b['total_amount']) ?></td>
                <td class="p-4">
                    <span class="text-xs px-2 py-1 rounded-full <?= $b['status'] === 'confirmed' ? 'bg-green-50 text-green-700' : ($b['status'] === 'cancelled' ? 'bg-red-50 text-red-500' : 'bg-stone-100 text-stone-500') ?>">
                        <?= e($b['status']) ?>
                    </span>
                </td>
                <td class="p-4">
                    <form method="POST" class="flex items-center gap-1">
                        <?= csrf_input() ?>
                        <input type="hidden" name="id" value="<?= $b['id'] ?>">
                        <select name="status" class="text-xs border border-stone-200 rounded-lg px-2 py-1">
                            <option value="confirmed" <?= $b['status'] === 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
                            <option value="cancelled" <?= $b['status'] === 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                            <option value="pending" <?= $b['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                        </select>
                        <button type="submit" class="text-xs text-gold font-medium hover:underline ml-1">Update</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php admin_footer();