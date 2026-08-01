<?php
declare(strict_types=1);
require __DIR__ . '/inc.php';

// Handle actions
if ((isset($_GET['delete']) || isset($_POST['action'])) && is_post()) {
    if (isset($_GET['delete'])) { admin_delete_room((int)$_GET['delete']); flash('success', 'Room deleted.'); redirect('/admin/rooms.php'); }
}
if (is_post() && csrf_check() && ($_POST['action'] ?? '') === 'save') {
    $d = $_POST;
    $id = (int)($d['id'] ?? 0);
    if ($id) { admin_update_room($id, $d); flash('success', 'Room updated.'); }
    else      { admin_create_room($d); flash('success', 'Room created.'); }
    redirect('/admin/rooms.php');
}

$editRoom = null;
if (isset($_GET['edit'])) $editRoom = get_room_by_id((int)$_GET['edit']);

$rooms = admin_get_rooms();
$hotels = db()->query('SELECT id, name FROM hotels ORDER BY name')->fetchAll();
admin_header('Rooms');
?>

<div class="flex items-center justify-between mb-6">
    <h1 class="font-display text-3xl text-navy-900">Rooms</h1>
    <a href="?new=1" class="btn btn-gold px-5 py-2.5 rounded-xl text-sm font-semibold">+ New room</a>
</div>

<?php if (isset($_GET['new']) || $editRoom): $r = $editRoom ?? []; ?>
<div class="bg-white rounded-2xl p-6 card-shadow-soft mb-8">
    <h2 class="font-display text-xl mb-5"><?= $editRoom ? 'Edit room' : 'New room' ?></h2>
    <form method="POST" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <?= csrf_input() ?><input type="hidden" name="action" value="save">
        <input type="hidden" name="id" value="<?= (int)($r['id'] ?? 0) ?>">
        <div class="field"><label class="lux-label">Hotel</label>
            <select name="hotel_id" class="lux-input" required>
                <?php foreach ($hotels as $h): ?>
                <option value="<?= $h['id'] ?>" <?= (isset($r['hotel_id']) && (int)$r['hotel_id'] === (int)$h['id']) ? 'selected' : '' ?>><?= e($h['name']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="field"><label class="lux-label">Room name</label><input type="text" name="name" class="lux-input" value="<?= e($r['name'] ?? '') ?>" required></div>
        <div class="field"><label class="lux-label">Price per night ($)</label><input type="number" name="price_per_night" step="1" class="lux-input" value="<?= e((string)($r['price_per_night'] ?? '')) ?>"></div>
        <div class="field"><label class="lux-label">Capacity</label><input type="number" name="capacity" min="1" class="lux-input" value="<?= (int)($r['capacity'] ?? 2) ?>"></div>
        <div class="field"><label class="lux-label">Bed type</label><input type="text" name="bed_type" class="lux-input" value="<?= e($r['bed_type'] ?? '') ?>"></div>
        <div class="field"><label class="lux-label">Size (m²)</label><input type="number" name="size_sqm" class="lux-input" value="<?= e((string)($r['size_sqm'] ?? '')) ?>"></div>
        <div class="field"><label class="lux-label">Image URL</label><input type="url" name="image" class="lux-input" value="<?= e($r['image'] ?? '') ?>"></div>
        <div class="field flex items-center gap-2 mt-4"><input type="checkbox" name="available" value="1" class="lux-check" <?= (!isset($r['available']) || $r['available']) ? 'checked' : '' ?>> <span class="text-sm">Available</span></div>
        <div class="field sm:col-span-2"><label class="lux-label">Description</label><textarea name="description" rows="2" class="lux-input resize-none" required><?= e($r['description'] ?? '') ?></textarea></div>
        <div class="sm:col-span-3 flex gap-3">
            <button type="submit" class="btn btn-gold px-6 py-2.5 rounded-xl text-sm font-semibold">Save</button>
            <a href="/admin/rooms.php" class="btn border border-stone-200 px-5 py-2.5 rounded-xl text-sm">Cancel</a>
        </div>
    </form>
</div>
<?php endif; ?>

<div class="bg-white rounded-2xl overflow-hidden card-shadow-soft">
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead><tr class="text-left text-stone-400 text-xs uppercase tracking-wider bg-stone-50">
                <th class="p-4">Name</th><th class="p-4">Hotel</th><th class="p-4">Price</th><th class="p-4">Cap.</th><th class="p-4">Status</th><th class="p-4">Actions</th>
            </tr></thead>
            <tbody>
            <?php foreach ($rooms as $r): ?>
            <tr class="border-b border-stone-50 hover:bg-stone-50/50">
                <td class="p-4 font-medium"><?= e($r['name']) ?></td>
                <td class="p-4 text-stone-500"><?= e($r['hotel_name']) ?></td>
                <td class="p-4 font-semibold"><?= money((float)$r['price_per_night']) ?></td>
                <td class="p-4"><?= (int)$r['capacity'] ?></td>
                <td class="p-4"><span class="text-xs px-2 py-1 rounded-full <?= $r['available'] ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-400' ?>"><?= $r['available'] ? 'Available' : 'Unavailable' ?></span></td>
                <td class="p-4 flex gap-2">
                    <a href="?edit=<?= $r['id'] ?>" class="text-xs text-gold font-medium hover:underline">Edit</a>
                    <form method="POST" action="?delete=<?= $r['id'] ?>" onsubmit="return confirm('Delete this room?');"><?= csrf_input() ?><button type="submit" class="text-xs text-red-400 hover:underline">Delete</button></form>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php admin_footer();