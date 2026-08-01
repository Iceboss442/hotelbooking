<?php
declare(strict_types=1);
require __DIR__ . '/../includes/bootstrap.php';

$error = '';
if (is_post()) {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if (attempt_login($email, $password) && is_admin()) {
        flash('success', 'Welcome, admin.');
        redirect('/admin/dashboard.php');
    }
    $error = 'Invalid credentials or insufficient permissions.';
    flash('error', $error);
}
// Minimal header for admin login
render_header(['title'=>'Admin', 'subtitle'=>'Staff login', 'body_class'=>'bg-navy-900 text-white']);?>

<section class="min-h-screen flex items-center justify-center px-4" style="padding-top: 6rem;">
    <div class="w-full max-w-sm">
        <div class="text-center mb-8">
            <div class="flex items-center justify-center gap-2 mb-4">
                <svg class="w-7 h-7 text-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18M3 21h18M5 21V9.5a3 3 0 0 1 3-3h8a3 3 0 0 1 3 3V21"/></svg>
                <span class="font-display text-2xl text-white">Aurelia</span>
            </div>
            <h1 class="font-display text-3xl text-white">Staff sign-in</h1>
            <p class="text-stone-400 text-sm mt-1">Admin area</p>
        </div>
        <form method="POST" class="space-y-5">
            <?= csrf_input() ?>
            <div class="field">
                <label class="lux-label lux-label-dark">Email</label>
                <input type="email" name="email" class="lux-input lux-input-lg bg-white/10 text-white border-white/15 placeholder-stone-500 focus:border-gold" required autocomplete="email" placeholder="admin@aurelia.com">
            </div>
            <div class="field">
                <label class="lux-label lux-label-dark">Password</label>
                <input type="password" name="password" class="lux-input lux-input-lg bg-white/10 text-white border-white/15 placeholder-stone-500 focus:border-gold" required>
            </div>
            <button type="submit" class="btn btn-gold w-full py-3.5 rounded-xl text-sm font-semibold">Sign in</button>
        </form>
        <p class="mt-6 text-center text-xs text-stone-500">
            Demo: <code class="text-stone-300">admin@demo.com</code> / <code class="text-stone-300">admin123</code>
        </p>
        <a href="/index.php" class="block mt-4 text-center text-xs text-stone-500 hover:text-gold transition">← Back to site</a>
    </div>
</section>

<?php render_footer();