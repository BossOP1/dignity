<?php
$a = $site['address'];
$footerLink = 'inline-flex text-white/70 transition hover:translate-x-0.5 hover:text-white';
$footerHead = 'text-[15px] font-semibold text-white';
?>
<footer class="relative isolate overflow-hidden bg-brand-950 text-white/75" aria-labelledby="footer-heading">
    <h2 id="footer-heading" class="sr-only">Footer</h2>
    <div class="pointer-events-none absolute -right-40 -top-40 -z-10 h-[28rem] w-[28rem] rounded-full bg-brand-600/20 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -bottom-48 -left-40 -z-10 h-[24rem] w-[24rem] rounded-full bg-brand-500/10 blur-3xl" aria-hidden="true"></div>

    <!-- Crisis notice -->
    <div class="border-b border-white/10 bg-white/[0.03]">
        <p class="container-page py-3.5 text-center text-sm text-white/75">
            <strong class="font-semibold text-white">In crisis or thinking about suicide?</strong>
            Call or text <a href="tel:988" class="font-semibold text-white underline underline-offset-2">988</a> (Suicide &amp; Crisis Lifeline) or dial <a href="tel:911" class="font-semibold text-white underline underline-offset-2">911</a>. We are not an emergency service.
        </p>
    </div>

    <div class="container-page">
        <!-- Contact tiles -->
        <div class="grid grid-cols-1 gap-4 border-b border-white/10 py-10 md:grid-cols-3 [&>*]:min-w-0">
            <a href="tel:<?= e($site['phone_e164']) ?>" class="group flex items-center gap-4 rounded-2xl bg-white/[0.04] p-5 ring-1 ring-white/10 transition hover:bg-white/[0.08] hover:ring-white/20">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-brand-600 text-white shadow-cta"><?= icon('phone', 'h-5 w-5') ?></span>
                <span class="min-w-0">
                    <span class="block text-xs text-white/60">Call us · <?= e($site['hours']) ?></span>
                    <span class="mt-0.5 block text-lg font-semibold text-white"><?= e($site['phone']) ?></span>
                </span>
            </a>
            <a href="mailto:<?= e($site['email']) ?>" class="group flex items-center gap-4 rounded-2xl bg-white/[0.04] p-5 ring-1 ring-white/10 transition hover:bg-white/[0.08] hover:ring-white/20">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-white/10 text-brand-200"><?= icon('mail', 'h-5 w-5') ?></span>
                <span class="min-w-0">
                    <span class="block text-xs text-white/60">Email us</span>
                    <span class="mt-0.5 block truncate text-base font-semibold text-white sm:text-lg"><?= e($site['email']) ?></span>
                </span>
            </a>
            <a href="<?= e($site['map_url']) ?>" target="_blank" rel="noopener" class="group flex items-center gap-4 rounded-2xl bg-white/[0.04] p-5 ring-1 ring-white/10 transition hover:bg-white/[0.08] hover:ring-white/20">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-white/10 text-brand-200"><?= icon('pin', 'h-5 w-5') ?></span>
                <span class="min-w-0">
                    <span class="block text-xs text-white/60">Visit our TMS office</span>
                    <span class="mt-0.5 block text-[15px] font-semibold leading-snug text-white"><?= e($a['street']) ?>, <?= e($a['city']) ?>, <?= e($a['region']) ?> <?= e($a['zip']) ?></span>
                </span>
            </a>
        </div>

        <!-- Links -->
        <div class="grid grid-cols-2 gap-x-6 gap-y-10 py-12 lg:grid-cols-12 lg:gap-8">
            <div class="col-span-2 lg:col-span-4 lg:pr-8">
                <img src="/assets/images/dignity-brain-health-logo-white.webp" alt="Dignity Brain Health" width="800" height="169" loading="lazy" class="h-10 w-auto">
                <p class="mt-5 max-w-sm text-sm leading-relaxed text-white/70">
                    Harvard Medical School–trained leadership. In-person TMS therapy in Brookline, plus telehealth psychiatry and therapy. Caring for patients since <?= e($site['founded']) ?>.
                </p>
                <ul class="mt-6 flex items-center gap-3" aria-label="Social media">
                    <?php foreach ($site['social'] as $label => $url): ?>
                    <li><a href="<?= e($url) ?>" target="_blank" rel="noopener" aria-label="<?= e($label) ?>" class="flex h-10 w-10 items-center justify-center rounded-full bg-white/[0.06] text-white/80 ring-1 ring-white/10 transition hover:bg-brand-600 hover:text-white hover:ring-brand-600"><?= icon(strtolower($label), 'h-5 w-5') ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <div class="lg:col-span-2">
                <h3 class="<?= $footerHead ?>">Services</h3>
                <ul class="mt-4 space-y-3 text-sm">
                    <?php foreach ($services as $s): ?>
                    <li><a href="<?= e($s['url']) ?>" class="<?= $footerLink ?>"><?= e($s['short']) ?></a></li>
                    <?php endforeach; ?>
                    <li><a href="/online-psychiatrist/" class="<?= $footerLink ?>">Online psychiatrist</a></li>
                    <li><a href="/insurance/" class="<?= $footerLink ?>">Insurance</a></li>
                </ul>
            </div>

            <div class="order-last col-span-2 lg:order-none lg:col-span-3">
                <h3 class="<?= $footerHead ?>">Conditions we treat</h3>
                <ul class="mt-4 grid grid-cols-2 gap-x-6 gap-y-3 text-sm lg:grid-cols-1">
                    <?php foreach (array_slice($conditions, 0, 5, true) as $label => $url): ?>
                    <li><a href="<?= e($url) ?>" class="<?= $footerLink ?>"><?= e($label) ?></a></li>
                    <?php endforeach; ?>
                    <li><a href="/mental-health-conditions/" class="inline-flex items-center gap-1.5 font-semibold text-brand-200 transition hover:text-white">All conditions <?= icon('arrow', 'h-3.5 w-3.5') ?></a></li>
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h3 class="<?= $footerHead ?>">Telehealth by state</h3>
                <ul class="mt-4 space-y-3 text-sm">
                    <li><a href="/online-psychiatrist-massachusetts/" class="<?= $footerLink ?>">Massachusetts</a></li>
                    <li><a href="/online-psychiatrist-florida/" class="<?= $footerLink ?>">Florida</a></li>
                    <li><a href="/online-psychiatrist-new-hampshire/" class="<?= $footerLink ?>">New Hampshire</a></li>
                    <li><a href="/online-psychiatrist-new-jersey/" class="<?= $footerLink ?>">New Jersey</a></li>
                    <li><a href="/online-therapist-texas/" class="<?= $footerLink ?>">Texas <span class="ml-1 text-white/60">(therapy)</span></a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Bottom bar -->
    <div class="border-t border-white/10">
        <div class="container-page flex flex-col gap-3 py-6 text-xs text-white/60 lg:flex-row lg:items-center lg:justify-between">
            <p>© <?= date('Y') ?> Dignity Brain Health. All rights reserved.</p>
            <ul class="flex flex-wrap gap-x-5 gap-y-2">
                <li><a href="/privacy-policies/" class="transition hover:text-white">Privacy policy</a></li>
                <li><a href="/hipaa-policy/" class="transition hover:text-white">HIPAA policy</a></li>
                <li><a href="/terms-of-service/" class="transition hover:text-white">Terms of service</a></li>
                <li><a href="/acceptable-use-policy/" class="transition hover:text-white">Acceptable use</a></li>
            </ul>
        </div>
        <p class="container-page pb-6 text-[11px] text-white/60">Hero photo: <a href="https://commons.wikimedia.org/wiki/File:Sunset,_Boston_(7271272646).jpg" class="underline underline-offset-2 hover:text-white" target="_blank" rel="noopener">“Sunset, Boston”</a> by Sayamindu Dasgupta, cropped &amp; tinted, <a href="https://creativecommons.org/licenses/by-sa/2.0/" class="underline underline-offset-2 hover:text-white" target="_blank" rel="noopener">CC BY-SA 2.0</a>.</p>
    </div>
</footer>

<script>window.DBH_HUBSPOT = <?= json_encode($hubspot, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?>;</script>
<script src="/assets/js/main.js?v=<?= e((string) (@filemtime(__DIR__ . '/../assets/js/main.js') ?: 1)) ?>" defer></script>
</body>
</html>
