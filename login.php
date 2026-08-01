<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

$error = '';
if (is_post()) {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (attempt_login($email, $password)) {
        flash('success', 'Welcome back!');
        $redirect = $_GET['redirect'] ?? '/dashboard.php';
        redirect($redirect);
    } else {
        $error = 'Invalid email or password.';
        flash('error', $error);
    }
}

render_header(['title'=>'Sign in', 'active'=>'']);?>

<section class="pt-32 pb-20 min-h-screen bg-cream/40">
    <div class="max-w-lg mx-auto px-4">
        <div class="bg-white rounded-2xl p-8 card-shadow-soft">
            <div class="text-center mb-8">
                <h1 class="font-display text-3xl text-navy-900">Welcome back</h1>
                <p class="text-sm text-stone-400 mt-1">Sign in to your Aurelia account</p>
            </div>
            <form method="POST" action="<?= e($_SERVER['REQUEST_URI']) ?>" data-validate>
                <?= csrf_input() ?>
                <div class="space-y-5">
                    <div class="field">
                        <label class="lux-label">Email</label>
                        <input type="email" name="email" class="lux-input lux-input-lg" required autocomplete="email"
                               value="<?= e(old('email') ?: '') ?>" placeholder="you@example.com">
                    </div>
                    <div class="field">
                        <label class="lux-label">Password</label>
                        <input type="password" name="password" class="lux-input lux-input-lg" required
                               placeholder="· · · · · · · ·">
                    </div>
                </div>
                <button type="submit" class="btn btn-gold w-full mt-6 py-3.5 rounded-xl text-sm font-semibold">Sign in</button>
            </form>
            <p class="mt-6 text-center text-sm text-stone-400">
                No account yet? <a href="/register.php" class="text-gold font-medium hover:underline">Create one</a>
            </p>
            <div class="mt-6 pt-4 border-t border-stone-100">
                <p class="text-xs text-stone-400 text-center">Demo: <code class="text-navy-900 bg-stone-100 px-2 py-0.5 rounded text-xs">guest@demo.com</code> / <code class="text-navy-900 bg-stone-100 px-2 py-0.5 rounded text-xs">password</code></p>
            </div>
        </div>
    </div>
</section>

<?php render_footer();