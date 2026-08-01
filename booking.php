<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$roomId  = (int)($_GET['room'] ?? 0);
$hotelId = (int)($_GET['hotel'] ?? 0);

$room  = get_room_by_id($roomId);
$hotel = get_hotel_by_id($hotelId);
if (!$room || !$hotel || (int)$room['hotel_id'] !== $hotelId) {
    http_response_code(404);
    render_header(['title'=>'Not found']);
    echo '<section class="pt-32 min-h-screen flex items-center justify-center"><div class="text-center"><h1 class="font-display text-4xl text-navy-900">Not found</h1><a href="/search.php" class="btn btn-gold mt-6 px-6 py-3 rounded-full">Explore hotels</a></div></section>';
    render_footer(); exit;
}

// Booking requires an account.
require_login();

// Pre-fill from session user.
$user = current_user();

// Handle booking submission.
$error = '';
$success = null;

if (is_post() && csrf_check()) {
    $data = [
        'user_id' => $user ? (int)$user['id'] : 0,
        'hotel_id' => $hotelId,
        'room_id' => $roomId,
        'check_in' => trim($_POST['check_in'] ?? ''),
        'check_out' => trim($_POST['check_out'] ?? ''),
        'guests' => max(1, (int)($_POST['guests'] ?? 1)),
        'price_per_night' => (float)$room['price_per_night'],
        'guest_first_name' => trim($_POST['first_name'] ?? ($user['first_name'] ?? '')),
        'guest_last_name' => trim($_POST['last_name'] ?? ($user['last_name'] ?? '')),
        'guest_email' => trim($_POST['email'] ?? ($user['email'] ?? '')),
        'guest_phone' => trim($_POST['phone'] ?? ''),
        'special_requests' => trim($_POST['special_requests'] ?? ''),
    ];

    // Validation
    $errors = [];
    if (!$data['check_in'])                     $errors[] = 'Check-in date is required.';
    if (!$data['check_out'])                    $errors[] = 'Check-out date is required.';
    if (!isset($data['check_in']) && !isset($data['check_out'])) ;
    $data['nights'] = nights_between($data['check_in'], $data['check_out']);
    if ($data['nights'] < 1)                    $errors[] = 'Check-out must be after check-in.';
    if (strlen($data['guest_first_name']) < 1)  $errors[] = 'First name is required.';
    if (strlen($data['guest_last_name']) < 1)   $errors[] = 'Last name is required.';
    if (!filter_var($data['guest_email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';

    $data['total_amount'] = $data['price_per_night'] * $data['nights'];

    if ($errors) {
        save_old_input($_POST);
        $error = implode(' ', $errors);
        flash('error', $error);
    } else {
        $bid = create_booking($data);
        $booking = get_booking_by_id($bid);
        if ($booking) {
            flash('success', 'Booking confirmed! Code: ' . $booking['booking_code']);
            redirect('/booking.php?confirmed=' . $booking['booking_code']);
        } else {
            flash('error', 'Something went wrong. Please try again.');
        }
    }
}

$confirmed = $_GET['confirmed'] ?? null;
$booking   = null;
if ($confirmed) {
    $booking = get_bookings_by_code($confirmed);
}

render_header(['title' => $confirmed ? 'Booking confirmed' : 'Book your stay', 'subtitle' => $hotel['name']]);?>

<?php if ($booking && $confirmed): ?>
<!-- ===== CONFIRMED ===== -->
<section class="pt-32 pb-20 min-h-screen bg-stone-50">
    <div class="max-w-2xl mx-auto px-4 text-center">
        <div class="w-16 h-16 rounded-full bg-green-50 flex items-center justify-center mx-auto mb-4">
            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
        </div>
        <h1 class="font-display text-3xl md:text-4xl text-navy-900">Booking confirmed</h1>
        <p class="mt-2 text-stone-500">Your reservation is all set.</p>
        <div class="mt-8 bg-white rounded-2xl p-6 card-shadow-soft text-left">
            <div class="flex items-center justify-between pb-4 border-b border-stone-100">
                <span class="font-display text-lg text-navy-900"><?= e($booking['hotel_name']) ?></span>
                <span class="text-xs font-mono tracking-wide text-gold bg-gold/5 px-3 py-1 rounded-full"><?= e($booking['booking_code']) ?></span>
            </div>
            <div class="grid grid-cols-2 gap-4 py-4 text-sm">
                <div><span class="text-stone-400">Room</span><p class="font-medium text-navy-900"><?= e($booking['room_name']) ?></p></div>
                <div><span class="text-stone-400">Guests</span><p class="font-medium text-navy-900"><?= (int)$booking['guests'] ?></p></div>
                <div><span class="text-stone-400">Check-in</span><p class="font-medium text-navy-900"><?= e($booking['check_in']) ?></p></div>
                <div><span class="text-stone-400">Check-out</span><p class="font-medium text-navy-900"><?= e($booking['check_out']) ?></p></div>
                <div class="col-span-2"><span class="text-stone-400">Nights</span><p class="font-medium text-navy-900"><?= (int)$booking['nights'] ?> <?= (int)$booking['nights'] === 1 ? 'night' : 'nights' ?></p></div>
                <div class="col-span-2 pt-2 border-t border-stone-100"><span class="text-stone-400">Total</span><p class="font-display text-2xl font-semibold text-navy-900"><?= money((float)$booking['total_amount']) ?></p></div>
            </div>
        </div>
        <div class="mt-6 flex flex-col sm:flex-row gap-3 justify-center">
            <a href="/dashboard.php" class="btn btn-navy px-6 py-3 rounded-xl text-sm">My trips</a>
            <a href="/search.php" class="btn px-6 py-3 rounded-xl text-sm border border-stone-200 text-navy-900 hover:bg-stone-100">Explore more</a>
        </div>
    </div>
</section>
<?php else: ?>

<!-- ===== BOOKING FORM ===== -->
<section class="pt-28 pb-16 bg-stone-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <div class="flex items-center gap-2 text-xs text-stone-400 mb-6">
            <a href="/hotel.php?slug=<?= e($hotel['slug']) ?>" class="hover:text-gold transition"><?= e($hotel['name']) ?></a>
            <span>/</span>
            <span class="text-stone-600 font-medium"><?= e($room['name']) ?></span>
        </div>

        <div class="grid lg:grid-cols-5 gap-8 lg:gap-10">
            <!-- Room summary -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl overflow-hidden card-shadow-soft sticky top-28">
                    <img src="<?= e($room['image']) ?: $hotel['main_image'] ?>" alt="<?= e($room['name']) ?>" class="w-full aspect-[4/3] object-cover" loading="lazy">
                    <div class="p-4 lg:p-5">
                        <h3 class="font-display text-xl font-semibold text-navy-900"><?= e($room['name']) ?></h3>
                        <p class="text-xs text-stone-400 mt-0.5"><?= e($hotel['name']) ?> · <?= e($hotel['city']) ?></p>
                        <div class="flex items-center gap-4 mt-3 text-xs text-stone-500">
                            <span><?= (int)$room['capacity'] ?> guests</span>
                            <?php if ($room['size_sqm']): ?><span><?= (int)$room['size_sqm'] ?> m²</span><?php endif; ?>
                            <?php if ($room['bed_type']): ?><span><?= e($room['bed_type']) ?></span><?php endif; ?>
                        </div>
                        <hr class="my-4 border-stone-100">
                        <div class="flex items-center justify-between">
                            <span class="text-xs tracking-[0.2em] uppercase text-gold font-medium">Price</span>
                            <span class="font-display text-2xl font-semibold text-navy-900"><?= money((float)$room['price_per_night']) ?></span>
                        </div>
                        <p class="text-xs text-stone-400 text-right mt-0.5">per night</p>
                    </div>
                </div>
            </div>

            <!-- Form -->
            <div class="lg:col-span-3">
                <div class="bg-white rounded-2xl p-6 lg:p-8 card-shadow-soft">
                    <!-- Stepper indicators -->
                    <div id="stepper">
                        <div class="flex items-center gap-2 mb-8">
                            <?php $stepsText = ['Details','Confirm','Done']; ?>
                            <?php foreach ($stepsText as $i => $s): ?>
                            <div class="flex items-center gap-2">
                                <span data-step-indicator class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold
                                    <?= $i === 0 ? 'bg-navy-900 text-white border-2 border-gold' : 'bg-cream text-navy-900' ?>">
                                    <?= $i + 1 ?>
                                </span>
                                <span class="text-xs font-medium text-navy-900 hidden sm:inline"><?= $s ?></span>
                                <?php if ($i < 2): ?><div class="w-6 h-px bg-stone-200 mx-1"></div><?php endif; ?>
                            </div>
                            <?php endforeach; ?>
                        </div>

                        <form method="POST" action="/booking.php?room=<?= $roomId ?>&hotel=<?= $hotelId ?>" data-validate>
                            <?= csrf_input() ?>
                            <input type="hidden" name="total_amount" value="">
                            <input type="hidden" name="nights" value="">
                            <input type="hidden" name="price_per_night" value="<?= e((string)$room['price_per_night']) ?>">
                            <input type="hidden" name="hotel_id" value="<?= $hotelId ?>">
                            <input type="hidden" name="room_id" value="<?= $roomId ?>">

                            <!-- Step 1: Dates & Guests -->
                            <div data-step data-step-0>
                                <h3 class="font-display text-2xl text-navy-900">Dates & guests</h3>
                                <div class="grid sm:grid-cols-2 gap-4 mt-6">
                                    <div class="field">
                                        <label class="lux-label">Check-in</label>
                                        <input type="date" name="check_in" class="lux-input lux-input-lg" required
                                               value="<?= e(old('check_in') ?: ($_GET['check_in'] ?? '')) ?>">
                                    </div>
                                    <div class="field">
                                        <label class="lux-label">Check-out</label>
                                        <input type="date" name="check_out" class="lux-input lux-input-lg" required
                                               value="<?= e(old('check_out') ?: ($_GET['check_out'] ?? '')) ?>">
                                    </div>
                                </div>
                                <div class="mt-4 field">
                                    <label class="lux-label">Guests</label>
                                    <select name="guests" class="lux-input lux-input-lg">
                                        <?php for ($g = 1; $g <= (int)$room['capacity']; $g++): ?>
                                        <option value="<?= $g ?>" <?= $g === (old('guests') !== '' ? (int)old('guests') : 2) ? 'selected' : '' ?>><?= $g ?> <?= $g === 1 ? 'guest' : 'guests' ?></option>
                                        <?php endfor; ?>
                                    </select>
                                </div>
                                <div class="mt-6">
                                    <button type="button" data-next class="btn btn-gold w-full py-3.5 rounded-xl text-sm font-semibold">Continue</button>
                                </div>
                            </div>

                            <!-- Step 2: Guest details -->
                            <div data-step class="hidden">
                                <h3 class="font-display text-2xl text-navy-900">Guest details</h3>
                                <div class="grid sm:grid-cols-2 gap-4 mt-6">
                                    <div class="field">
                                        <label class="lux-label">First name <span class="text-stone-300">*</span></label>
                                        <input type="text" name="first_name" class="lux-input" required
                                               value="<?= e(old('first_name') ?: ($user['first_name'] ?? '')) ?>">
                                        <p class="err-msg text-xs text-red-400 mt-1 hidden">Required</p>
                                    </div>
                                    <div class="field">
                                        <label class="lux-label">Last name <span class="text-stone-300">*</span></label>
                                        <input type="text" name="last_name" class="lux-input" required
                                               value="<?= e(old('last_name') ?: ($user['last_name'] ?? '')) ?>">
                                        <p class="err-msg text-xs text-red-400 mt-1 hidden">Required</p>
                                    </div>
                                </div>
                                <div class="grid sm:grid-cols-2 gap-4 mt-4">
                                    <div class="field">
                                        <label class="lux-label">Email <span class="text-stone-300">*</span></label>
                                        <input type="email" name="email" class="lux-input" required
                                               value="<?= e(old('email') ?: ($user['email'] ?? '')) ?>">
                                        <p class="err-msg text-xs text-red-400 mt-1 hidden">Valid email required</p>
                                    </div>
                                    <div class="field">
                                        <label class="lux-label">Phone</label>
                                        <input type="text" name="phone" class="lux-input"
                                               value="<?= e(old('phone') ?: ($user['phone'] ?? '')) ?>">
                                    </div>
                                </div>
                                <div class="mt-4 field">
                                    <label class="lux-label">Special requests (optional)</label>
                                    <textarea name="special_requests" rows="2" class="lux-input resize-none" placeholder="Early check-in, dietary needs, anniversary…"><?= e(old('special_requests')) ?></textarea>
                                </div>
                                <!-- Price summary -->
                                <div id="bookingCalc" class="mt-6 bg-cream rounded-2xl p-4" data-ppn="<?= e((string)$room['price_per_night']) ?>">
                                    <div class="flex items-center justify-between text-sm">
                                        <span class="text-stone-500"><?= money((float)$room['price_per_night']) ?> × <span id="nightsOut">1 night</span></span>
                                        <span class="font-semibold text-navy-900" id="totalOut"><?= money((float)$room['price_per_night']) ?></span>
                                    </div>
                                    <hr class="my-3 border-stone-200">
                                    <div class="flex items-center justify-between text-sm font-semibold">
                                        <span class="text-navy-900">Total</span>
                                        <span class="font-display text-xl text-navy-900" id="totalOutBig"><?= money((float)$room['price_per_night']) ?></span>
                                    </div>
                                </div>
                                <div class="mt-6 flex items-center gap-3">
                                    <button type="button" data-prev class="flex-1 btn py-3 rounded-xl text-sm border border-stone-200 text-navy-900 hover:bg-stone-50">Back</button>
                                    <button type="submit" class="flex-[2] btn btn-gold py-3.5 rounded-xl text-sm font-semibold">Confirm booking</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<?php render_footer(); ?>