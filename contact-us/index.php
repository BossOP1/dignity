<?php
declare(strict_types=1);
require __DIR__ . '/../includes/config.php';

$a    = $site['address'];
$path = '/contact-us/';
$page = [
    'title'       => 'Contact Us | ' . SITE_NAME,
    'description' => 'Contact Dignity Brain Health in Brookline, MA. Reach our team, find our office at 1101 Beacon Street, or start an intake form for TMS, medication management or therapy.',
    'path'        => $path,
    'schema'      => [
        '@context' => 'https://schema.org',
        '@graph'   => [
            [
                '@type'      => 'ContactPage',
                '@id'        => SITE_URL . $path . '#webpage',
                'url'        => SITE_URL . $path,
                'name'       => 'Contact Us',
                'inLanguage' => 'en-US',
                'isPartOf'   => ['@id' => SITE_URL . '/#website'],
                'about'      => ['@id' => SITE_URL . '/#clinic'],
            ],
            [
                '@type'           => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => SITE_URL . '/'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Contact Us', 'item' => SITE_URL . $path],
                ],
            ],
        ],
    ],
];

require __DIR__ . '/../includes/header.php';
?>
<main id="main">
    <!-- Page header -->
    <section class="border-b border-mist bg-brand-50/60" aria-labelledby="contact-page-title">
        <div class="container-page py-10 lg:py-14">
            <nav aria-label="Breadcrumb" class="text-sm text-ink/65">
                <ol class="flex flex-wrap items-center gap-2">
                    <li><a href="/" class="hover:text-brand-800">Home</a></li>
                    <li aria-hidden="true">/</li>
                    <li aria-current="page" class="text-brand-900">Contact Us</li>
                </ol>
            </nav>
            <h1 id="contact-page-title" class="mt-5 max-w-3xl font-display text-3xl font-semibold tracking-tight text-brand-950 sm:text-4xl lg:text-5xl">Contact <span class="font-light text-brand-800">our team</span></h1>
            <p class="mt-4 max-w-2xl text-lg text-ink/75">Can’t find what you’re looking for? Our team is here to help. Start with the form below and we’ll take it from there.</p>
        </div>
    </section>

    <div class="container-page grid grid-cols-1 gap-10 py-10 lg:grid-cols-12 lg:gap-12 lg:py-16 [&>*]:min-w-0">
        <!-- HubSpot intake forms (same forms as the live site) -->
        <section id="get-started" class="scroll-mt-32 lg:col-span-7" aria-labelledby="reach-out-title">
            <h2 id="reach-out-title" class="section-title">Reach out</h2>
            <p class="mt-3 text-ink/75">Choose the service you’re interested in and complete the form. Our team will review your information, verify your insurance coverage, and guide you through the next steps.</p>
            <div class="mt-6">
                <?php require __DIR__ . '/../includes/hubspot-forms.php'; ?>
            </div>
        </section>

        <!-- Office details -->
        <aside class="space-y-6 lg:col-span-5">
            <div class="rounded-3xl bg-white shadow-card ring-1 ring-mist">
                <p class="px-6 pt-6 font-display text-lg font-semibold text-brand-950">Visit our TMS office</p>
                <dl class="mt-2 divide-y divide-mist">
                    <div class="flex items-start gap-4 px-6 py-4">
                        <dt class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-700"><?= icon('pin', 'h-5 w-5') ?><span class="sr-only">Address</span></dt>
                        <dd class="text-[15px] leading-snug text-ink/90"><?= e($a['street']) ?><br><?= e($a['city']) ?>, <?= e($a['region']) ?> <?= e($a['zip']) ?><br><a href="<?= e($site['map_url']) ?>" target="_blank" rel="noopener" class="mt-1 inline-flex items-center gap-1.5 text-sm font-semibold text-brand-800 hover:underline">Get Directions <?= icon('arrow', 'h-3.5 w-3.5') ?></a></dd>
                    </div>
                    <div class="flex items-center gap-4 px-6 py-4">
                        <dt class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-700"><?= icon('clock', 'h-5 w-5') ?><span class="sr-only">Hours</span></dt>
                        <dd class="text-[15px] text-ink/90"><?= e($site['hours']) ?></dd>
                    </div>
                    <div class="flex items-center gap-4 px-6 py-4">
                        <dt class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-700"><?= icon('mail', 'h-5 w-5') ?><span class="sr-only">Email</span></dt>
                        <dd class="min-w-0 truncate text-[15px]"><a href="mailto:<?= e($site['email']) ?>" class="text-ink/90 hover:text-brand-800"><?= e($site['email']) ?></a></dd>
                    </div>
                    <div class="flex items-center gap-4 px-6 py-4">
                        <dt class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-700"><?= icon('phone', 'h-5 w-5') ?><span class="sr-only">Phone</span></dt>
                        <dd class="text-[15px]"><a href="tel:<?= e($site['phone_e164']) ?>" class="text-ink/90 hover:text-brand-800"><?= e($site['phone']) ?></a></dd>
                    </div>
                </dl>
            </div>
        </aside>
    </div>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>
