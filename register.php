<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$errors = [];
if (is_post()) {
    $fn  = trim($_POST['first_name'] ?? '');
    $ln  = trim($_POST['last_name'] ?? '');
    $em  = trim($_POST['email'] ?? '');
    $pw  = $_POST['password'] ?? '';
    $pw2 = $_POST['password_confirm'] ?? '';
    $ph  = trim($_POST['phone'] ?? '');

    if (!$fn) $errors[] = 'First name is required.';
    if (!$ln) $errors[] = 'Last name is required.';
    if (!filter_var($em, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required.';
    if (strlen($pw) < 8) $errors[] = 'Password must be at least 8 characters.';
    if ($pw !== $pw2) $errors[] = 'Passwords do not match.';

    if ($errors) {
        save_old_input($_POST);
        flash('error', implode('. ', $errors));
    } else {
        $reg = register_user($fn, $ln, $em, $pw, $ph);
        if ($reg['ok']) {
            flash('success', 'Welcome to Aurelia Hotels!');
            redirect('/dashboard.php');
        } else {
            flash('error', implode('. ', $reg['errors']));
        }
    }
}

render_header(['title'=>'Create account']);?>

<section class="pt-32 pb-20 min-h-screen bg-cream/40">
    <div class="max-w-lg mx-auto px-4">
        <div class="bg-white rounded-2xl p-8 card-shadow-soft">
            <div class="text-center mb-8">
                <h1 class="font-display text-3xl text-navy-900">Join Aurelia</h1>
                <p class="text-sm text-stone-400 mt-1">Create an account to book and manage stays</p>
            </div>
            <form method="POST" action="/register.php" data-validate>
                <?= csrf_input() ?>
                <div class="grid sm:grid-cols-2 gap-4">
                    <div class="field">
                        <label class="lux-label">First name</label>
                        <input type="text" name="first_name" class="lux-input lux-input-lg" required value="<?= e(old('first_name')) ?>">
                    </div>
                    <div class="field">
                        <label class="lux-label">Last name</label>
                        <input type="text" name="last_name" class="lux-input lux-input-lg" required value="<?= e(old('last_name')) ?>">
                    </div>
                </div>
                <div class="mt-5 field">
                    <label class="lux-label">Email</label>
                    <input type="email" name="email" class="lux-input lux-input-lg" required value="<?= e(old('email')) ?>">
                </div>
                <div class="mt-5 field">
                    <label class="lux-label">Phone (optional)</label>
                    <input type="text" name="phone" class="lux-input lux-input-lg" value="<?= e(old('phone')) ?>">
                </div>
                <div class="grid sm:grid-cols-2 gap-4 mt-5">
                    <div class="field">
                        <label class="lux-label">Password</label>
                        <input type="password" name="password" class="lux-input lux-input-lg" required minlength="8" placeholder="At least 8 characters">
                    </div>
                    <div class="field">
                        <label class="lux-label">Confirm</label>
                        <input type="password" name="password_confirm" class="lux-input lux-input-lg" required minlength="8">
                    </div>
                </div>
                <button type="submit" class="btn btn-gold w-full mt-6 py-3.5 rounded-xl text-sm font-semibold">Create account</button>
            </form>
            <p class="mt-6 text-center text-sm text-stone-400">
                Already a member? <a href="/login.php" class="text-gold font-medium hover:underline">Sign in</a>
            </p>
        </div>
    </div>
</section>

<?php render_footer();