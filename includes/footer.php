<?php $a = $site['address']; ?>
<footer class="bg-brand-950 text-white/80" aria-labelledby="footer-heading">
    <h2 id="footer-heading" class="sr-only">Footer</h2>

    <!-- Crisis notice -->
    <div class="border-b border-white/10">
        <p class="container-page py-4 text-center text-sm">
            <strong class="text-white">In crisis or thinking about suicide?</strong>
            Call or text <a href="tel:988" class="font-semibold text-white underline underline-offset-2">988</a> (Suicide &amp; Crisis Lifeline) or dial <a href="tel:911" class="font-semibold text-white underline underline-offset-2">911</a>. We are not an emergency service.
        </p>
    </div>

    <div class="container-page grid gap-12 py-16 md:grid-cols-2 lg:grid-cols-12">
        <div class="lg:col-span-4">
            <img src="/assets/images/dignity-brain-health-logo-white.webp" alt="Dignity Brain Health" width="800" height="169" loading="lazy" class="h-10 w-auto">
            <p class="mt-5 max-w-sm text-sm leading-relaxed text-white/70">
                Harvard Medical School–trained leadership. In-person TMS therapy in Brookline, plus telehealth psychiatry and therapy. Caring for patients since <?= e($site['founded']) ?>.
            </p>
            <a href="#get-started" class="btn-cta mt-6 px-6 py-3 text-sm">Get started</a>
        </div>

        <div class="lg:col-span-3">
            <h3 class="text-sm font-semibold uppercase tracking-[0.14em] text-white">Visit us</h3>
            <address class="mt-4 space-y-3 text-sm not-italic">
                <a href="<?= e($site['map_url']) ?>" class="flex gap-3 hover:text-white" target="_blank" rel="noopener">
                    <?= icon('pin', 'mt-0.5 h-5 w-5 shrink-0 text-brand-300') ?>
                    <span><?= e($a['street']) ?><br><?= e($a['city']) ?>, <?= e($a['region']) ?> <?= e($a['zip']) ?></span>
                </a>
                <a href="tel:<?= e($site['phone_e164']) ?>" class="flex gap-3 hover:text-white"><?= icon('phone', 'h-5 w-5 shrink-0 text-brand-300') ?><?= e($site['phone']) ?></a>
                <a href="mailto:<?= e($site['email']) ?>" class="flex gap-3 break-all hover:text-white"><?= icon('card', 'h-5 w-5 shrink-0 text-brand-300') ?><?= e($site['email']) ?></a>
                <p class="flex gap-3"><?= icon('clock', 'h-5 w-5 shrink-0 text-brand-300') ?><span><?= e($site['hours']) ?><br>Sat–Sun closed</span></p>
            </address>
        </div>

        <div class="lg:col-span-2">
            <h3 class="text-sm font-semibold uppercase tracking-[0.14em] text-white">Services</h3>
            <ul class="mt-4 space-y-2.5 text-sm">
                <?php foreach ($services as $s): ?>
                <li><a href="<?= e($s['url']) ?>" class="hover:text-white"><?= e($s['short']) ?></a></li>
                <?php endforeach; ?>
                <li><a href="/online-psychiatrist/" class="hover:text-white">Online psychiatrist</a></li>
                <li><a href="/insurance/" class="hover:text-white">Insurance</a></li>
            </ul>
        </div>

        <div class="lg:col-span-3">
            <h3 class="text-sm font-semibold uppercase tracking-[0.14em] text-white">Telehealth by state</h3>
            <ul class="mt-4 space-y-2.5 text-sm">
                <li><a href="/online-psychiatrist-massachusetts/" class="hover:text-white">Massachusetts</a></li>
                <li><a href="/online-psychiatrist-florida/" class="hover:text-white">Florida</a></li>
                <li><a href="/online-psychiatrist-new-hampshire/" class="hover:text-white">New Hampshire</a></li>
                <li><a href="/online-psychiatrist-new-jersey/" class="hover:text-white">New Jersey</a></li>
                <li><a href="/online-therapist-texas/" class="hover:text-white">Texas</a></li>
            </ul>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="container-page flex flex-col gap-4 py-6 text-xs text-white/60 md:flex-row md:items-center md:justify-between">
            <div class="space-y-1">
                <p>© <?= date('Y') ?> Dignity Brain Health. All rights reserved.</p>
                <p class="text-white/60">Hero photo: <a href="https://commons.wikimedia.org/wiki/File:Sunset,_Boston_(7271272646).jpg" class="underline underline-offset-2 hover:text-white" target="_blank" rel="noopener">“Sunset, Boston”</a> by Sayamindu Dasgupta, cropped &amp; tinted, <a href="https://creativecommons.org/licenses/by-sa/2.0/" class="underline underline-offset-2 hover:text-white" target="_blank" rel="noopener">CC BY-SA 2.0</a>.</p>
            </div>
            <ul class="flex flex-wrap gap-x-5 gap-y-2">
                <li><a href="/privacy-policies/" class="hover:text-white">Privacy policy</a></li>
                <li><a href="/hipaa-policy/" class="hover:text-white">HIPAA policy</a></li>
                <li><a href="/terms-of-service/" class="hover:text-white">Terms of service</a></li>
                <li><a href="/acceptable-use-policy/" class="hover:text-white">Acceptable use</a></li>
            </ul>
            <ul class="flex gap-4">
                <?php foreach ($site['social'] as $label => $url): ?>
                <li><a href="<?= e($url) ?>" class="hover:text-white" target="_blank" rel="noopener"><?= e($label) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</footer>

<script>window.DBH_HUBSPOT = <?= json_encode($hubspot, JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) ?>;</script>
<script src="/assets/js/main.js?v=<?= e((string) (@filemtime(__DIR__ . '/../assets/js/main.js') ?: 1)) ?>" defer></script>
</body>
</html>
