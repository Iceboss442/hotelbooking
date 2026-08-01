<?php
declare(strict_types=1);
require __DIR__ . '/inc.php';

// Handle actions
if (isset($_GET['delete']) && is_post()) {
    $id = (int)$_GET['delete'];
    admin_delete_hotel($id);
    flash('success', 'Hotel deleted.');
    redirect('/admin/hotels.php');
}
if (isset($_GET['edit'])) {
    $editHotel = get_hotel_by_id((int)$_GET['edit']);
}
// Handle create/update form
if (is_post() && csrf_check() && ($_POST['action'] ?? '') === 'save') {
    $d = $_POST;
    $id = (int)($d['id'] ?? 0);
    if ($id) { admin_update_hotel($id, $d); flash('success', 'Hotel updated.'); }
    else      { admin_create_hotel($d); flash('success', 'Hotel created.'); }
    redirect('/admin/hotels.php');
}

$hotels = admin_get_hotels();
admin_header('Hotels');
?>

<div class="flex items-center justify-between mb-6">
    <h1 class="font-display text-3xl text-navy-900">Hotels</h1>
    <a href="?new=1" class="btn btn-gold px-5 py-2.5 rounded-xl text-sm font-semibold <?= isset($_GET['new']) ? 'opacity-60' : '' ?>">+ New hotel</a>
</div>

<!-- Create/Edit form -->
<?php if (isset($_GET['new']) || isset($editHotel)): $h = $editHotel ?? []; ?>
<div class="bg-white rounded-2xl p-6 card-shadow-soft mb-8">
    <h2 class="font-display text-xl mb-5"><?= isset($editHotel) ? 'Edit hotel' : 'New hotel' ?></h2>
    <form method="POST" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <?= csrf_input() ?><input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?= (int)($h['id'] ?? 0) ?>">
        <div class="field"><label class="lux-label">Name</label><input type="text" name="name" class="lux-input" value="<?= e($h['name'] ?? '') ?>" required></div>
        <div class="field"><label class="lux-label">Slug</label><input type="text" name="slug" class="lux-input" value="<?= e($h['slug'] ?? '') ?>" required></div>
        <div class="field"><label class="lux-label">City</label><input type="text" name="city" class="lux-input" value="<?= e($h['city'] ?? '') ?>" required></div>
        <div class="field"><label class="lux-label">Country</label><input type="text" name="country" class="lux-input" value="<?= e($h['country'] ?? '') ?>"></div>
        <div class="field"><label class="lux-label">Address</label><input type="text" name="address" class="lux-input" value="<?= e($h['address'] ?? '') ?>"></div>
        <div class="field"><label class="lux-label">Star rating</label><input type="number" name="star_rating" min="1" max="5" class="lux-input" value="<?= (int)($h['star_rating'] ?? 5) ?>"></div>
        <div class="field"><label class="lux-label">Price from ($)</label><input type="number" name="price_from" step="1" class="lux-input" value="<?= e((string)($h['price_from'] ?? '0')) ?>"></div>
        <div class="field"><label class="lux-label">Main image URL</label><input type="url" name="main_image" class="lux-input" value="<?= e($h['main_image'] ?? '') ?>"></div>
        <div class="field"><label class="lux-label">Gallery URLs (pipe separated)</label><input type="text" name="gallery" class="lux-input" value="<?= e($h['gallery'] ?? '') ?>"></div>
        <div class="field flex items-center gap-2"><input type="checkbox" name="featured" value="1" class="lux-check" <?= !empty($h['featured']) ? 'checked' : '' ?>> <span class="text-sm">Featured</span></div>
        <div class="field sm:col-span-2"><label class="lux-label">Short description</label><input type="text" name="short_desc" class="lux-input" value="<?= e($h['short_desc'] ?? '') ?>"></div>
        <div class="field sm:col-span-3"><label class="lux-label">Description</label><textarea name="description" rows="3" class="lux-input resize-none"><?= e($h['description'] ?? '') ?></textarea></div>
        <div class="sm:col-span-3 flex gap-3">
            <button type="submit" class="btn btn-gold px-6 py-2.5 rounded-xl text-sm font-semibold">Save</button>
            <a href="/admin/hotels.php" class="btn border border-stone-200 px-5 py-2.5 rounded-xl text-sm">Cancel</a>
        </div>
    </form>
</div>
<?php endif; ?>

<!-- Hotel list -->
<div class="bg-white rounded-2xl overflow-hidden card-shadow-soft">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead><tr class="text-left text-stone-400 text-xs uppercase tracking-wider bg-stone-50">
                <th class="p-4">Name</th><th class="p-4">City</th><th class="p-4">Stars</th><th class="p-4">Rooms</th><th class="p-4">Price</th><th class="p-4">Actions</th>
            </tr></thead>
            <tbody>
            <?php foreach ($hotels as $h): ?>
            <tr class="border-b border-stone-50 hover:bg-stone-50/50">
                <td class="p-4 font-medium"><?= e($h['name']) ?></td>
                <td class="p-4 text-stone-500"><?= e($h['city']) ?></td>
                <td class="p-4"><?= hotel_stars((int)$h['star_rating']) ?></td>
                <td class="p-4"><?= (int)$h['room_count'] ?></td>
                <td class="p-4 font-semibold"><?= money((float)$h['price_from']) ?></td>
                <td class="p-4 flex items-center gap-2">
                    <a href="?edit=<?= $h['id'] ?>" class="text-xs text-gold font-medium hover:underline">Edit</a>
                    <form method="POST" action="?delete=<?= $h['id'] ?>" onsubmit="return confirm('Delete this hotel? All rooms will be removed.');"><?= csrf_input() ?><button type="submit" class="text-xs text-red-400 hover:underline">Delete</button></form>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php admin_footer();