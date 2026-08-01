<?php
declare(strict_types=1);
require __DIR__ . '/includes/bootstrap.php';

if (is_post() && csrf_check()) {
    flash('success', 'Thank you for your message. Our concierge will reply within 24 hours.');
    redirect('/contact.php');
}

render_header(['title'=>'Contact', 'active'=>'contact']);?>

<section class="pt-28 pb-16 bg-stone-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-12 gap-12">
            <div class="lg:col-span-5">
                <span class="text-xs tracking-[0.28em] uppercase text-gold font-medium">Get in touch</span>
                <h1 class="font-display text-3xl md:text-4xl lg:text-5xl text-navy-900 mt-2 leading-tight">We'd love to hear from you.</h1>
                <p class="mt-6 text-stone-500 leading-relaxed">Whether you are dreaming of a specific stay, have a question about a property, or need bespoke travel advice — our concierge team is one message away.</p>

                <div class="mt-10 space-y-6">
                    <div class="flex items-start gap-3.5">
                        <svg class="w-5 h-5 text-gold flex-none mt-0.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z"/></svg>
                        <div>
                            <p class="text-sm font-semibold text-navy-900">Phone</p>
                            <p class="text-sm text-stone-400">+1 800 555 0188</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3.5">
                        <svg class="w-5 h-5 text-gold flex-none mt-0.5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/></svg>
                        <div>
                            <p class="text-sm font-semibold text-navy-900">Email</p>
                            <p class="text-sm text-stone-400">concierge@aurelia.com</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6 lg:col-start-7">
                <div class="bg-white rounded-2xl p-6 lg:p-8 card-shadow-soft">
                    <h3 class="font-display text-xl text-navy-900">Send a message</h3>
                    <form method="POST" action="/contact.php" data-validate class="mt-6 space-y-5">
                        <?= csrf_input() ?>
                        <div class="grid sm:grid-cols-2 gap-4">
                            <div class="field">
                                <label class="lux-label">First name</label>
                                <input type="text" name="first_name" class="lux-input lux-input-lg" required>
                            </div>
                            <div class="field">
                                <label class="lux-label">Last name</label>
                                <input type="text" name="last_name" class="lux-input lux-input-lg" required>
                            </div>
                        </div>
                        <div class="field">
                            <label class="lux-label">Email</label>
                            <input type="email" name="email" class="lux-input lux-input-lg" required>
                        </div>
                        <div class="field">
                            <label class="lux-label">Subject</label>
                            <select name="subject" class="lux-input lux-input-lg">
                                <option>General inquiry</option>
                                <option>Booking question</option>
                                <option>Group & events</option>
                                <option>Press</option>
                                <option>Other</option>
                            </select>
                        </div>
                        <div class="field">
                            <label class="lux-label">Message</label>
                            <textarea name="message" rows="4" class="lux-input lux-input-lg resize-none" required></textarea>
                        </div>
                        <button type="submit" class="btn btn-gold w-full py-3.5 rounded-xl text-sm font-semibold">Send message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<?php render_footer();