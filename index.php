<?php
declare(strict_types=1);
require __DIR__ . '/includes/config.php';

/* ---------- Structured data (JSON-LD) ---------- */
$a = $site['address'];
$schema = [
    '@context' => 'https://schema.org',
    '@graph'   => [
        [
            '@type'       => 'WebSite',
            '@id'         => SITE_URL . '/#website',
            'url'         => SITE_URL . '/',
            'name'        => SITE_NAME,
            'publisher'   => ['@id' => SITE_URL . '/#clinic'],
            'inLanguage'  => 'en-US',
        ],
        [
            '@type'                => ['MedicalClinic', 'MedicalBusiness'],
            '@id'                  => SITE_URL . '/#clinic',
            'name'                 => SITE_NAME,
            'url'                  => SITE_URL . '/',
            'logo'                 => SITE_URL . '/assets/images/dignity-brain-health-logo.webp',
            'image'                => SITE_URL . '/assets/images/tms-suite-brookline-1400.webp',
            'description'          => 'Psychiatric practice in Brookline, MA offering FDA-cleared TMS therapy for depression in person, plus telehealth psychiatric medication management and therapy.',
            'telephone'            => $site['phone_e164'],
            'email'                => $site['email'],
            'foundingDate'         => $site['founded'],
            'priceRange'           => 'Most major insurance accepted',
            'isAcceptingNewPatients' => true,
            'medicalSpecialty'     => 'Psychiatric',
            'address'              => [
                '@type'           => 'PostalAddress',
                'streetAddress'   => $a['street'],
                'addressLocality' => $a['city'],
                'addressRegion'   => $a['region'],
                'postalCode'      => $a['zip'],
                'addressCountry'  => $a['country'],
            ],
            'hasMap'               => $site['map_url'],
            'openingHoursSpecification' => [[
                '@type'     => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                'opens'     => '09:00',
                'closes'    => '18:00',
            ]],
            'areaServed'           => [
                ['@type' => 'City',  'name' => 'Brookline, MA'],
                ['@type' => 'City',  'name' => 'Boston, MA'],
                ['@type' => 'State', 'name' => 'Massachusetts'],
                ['@type' => 'State', 'name' => 'Florida'],
                ['@type' => 'State', 'name' => 'New Hampshire'],
                ['@type' => 'State', 'name' => 'New Jersey'],
                ['@type' => 'State', 'name' => 'Texas'],
            ],
            'availableService'     => [
                ['@type' => 'MedicalTherapy', 'name' => 'Transcranial Magnetic Stimulation (TMS) for depression', 'url' => SITE_URL . $services['tms']['url']],
                ['@type' => 'MedicalTherapy', 'name' => 'Psychiatric medication management (telehealth)', 'url' => SITE_URL . $services['medication']['url']],
                ['@type' => 'MedicalTherapy', 'name' => 'Psychotherapy and counseling (telehealth)', 'url' => SITE_URL . $services['therapy']['url']],
            ],
            'founder'              => ['@id' => SITE_URL . '/#omar-haque'],
            'sameAs'               => array_values($site['social']),
        ],
        [
            '@type'      => 'Person',
            '@id'        => SITE_URL . '/#omar-haque',
            'name'       => 'Omar Haque, MD',
            'jobTitle'   => 'Founder & Medical Director',
            'image'      => SITE_URL . '/assets/images/team/omar-haque-md.webp',
            'alumniOf'   => ['@type' => 'CollegeOrUniversity', 'name' => 'Harvard Medical School'],
            'memberOf'   => ['@type' => 'Organization', 'name' => 'Clinical TMS Society'],
            'worksFor'   => ['@id' => SITE_URL . '/#clinic'],
            'url'        => SITE_URL . '/our-team/',
        ],
        [
            '@type'      => 'FAQPage',
            '@id'        => SITE_URL . '/#faq',
            'mainEntity' => array_map(fn($f) => [
                '@type'          => 'Question',
                'name'           => $f['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
            ], $faqs),
        ],
    ],
];

$page = [
    'title'       => 'TMS & Psychiatry in Brookline, MA | Dignity Brain Health',
    'description' => 'FDA-cleared TMS therapy for depression in Brookline near Boston, plus telehealth psychiatry & therapy. Harvard-trained team. Most insurance accepted.',
    'path'        => '/',
    'og_image'    => '/assets/images/og-tms-therapy-brookline.jpg',
    'schema'      => $schema,
    'transparent_header' => true,
    'preload_images' => [
        ['src' => '/assets/images/boston-charles-river-sunset-mobile.webp', 'media' => '(max-width: 767px)'],
        [
            'src'    => '/assets/images/boston-charles-river-sunset-1600.webp',
            'srcset' => '/assets/images/boston-charles-river-sunset-900.webp 900w, /assets/images/boston-charles-river-sunset-1600.webp 1600w, /assets/images/boston-charles-river-sunset-2400.webp 2400w',
            'sizes'  => '100vw',
            'media'  => '(min-width: 768px)',
        ],
    ],
];

require __DIR__ . '/includes/header.php';
?>

<main id="main">

    <!-- ============ HERO (full-bleed Boston photo + overlay) ============ -->
    <section class="relative isolate overflow-hidden bg-brand-950" aria-labelledby="hero-title">
        <picture>
            <source media="(max-width: 767px)" srcset="/assets/images/boston-charles-river-sunset-mobile.webp" width="780" height="1040">
            <img src="/assets/images/boston-charles-river-sunset-1600.webp"
                 srcset="/assets/images/boston-charles-river-sunset-900.webp 900w, /assets/images/boston-charles-river-sunset-1600.webp 1600w, /assets/images/boston-charles-river-sunset-2400.webp 2400w"
                 sizes="100vw" width="2400" height="1464" fetchpriority="high" decoding="async"
                 alt="Boston skyline and sailboats on the Charles River at sunset, minutes from our Brookline office"
                 class="hero-zoom absolute inset-0 -z-20 h-full w-full object-cover object-[50%_45%]">
        </picture>
        <!-- Brand tint + readability gradients -->
        <div class="absolute inset-0 -z-10 bg-gradient-to-b from-brand-950/25 via-brand-950/10 to-brand-950/55 md:bg-gradient-to-r md:from-brand-950/45 md:via-brand-950/10 md:to-transparent" aria-hidden="true"></div>
        <div class="absolute inset-x-0 bottom-0 -z-10 h-32 bg-gradient-to-t from-brand-950/25 to-transparent" aria-hidden="true"></div>
        <div class="absolute inset-x-0 top-0 -z-10 h-36 bg-gradient-to-b from-brand-950/40 to-transparent" aria-hidden="true"></div>

        <div class="container-page flex min-h-[100svh] flex-col justify-end pb-28 pt-36 md:min-h-[720px] md:justify-center md:pb-36 md:pt-40 lg:min-h-[780px]">
            <div class="max-w-3xl text-white [text-shadow:0_1px_2px_rgba(26,0,102,.35),0_2px_28px_rgba(26,0,102,.55)]">
                <h1 id="hero-title" class="font-display text-[2.6rem] leading-[1.05] tracking-tight sm:text-6xl lg:text-[4.25rem]">
                    <span class="block font-semibold">TMS therapy for depression</span>
                    <span class="mt-2 block font-light text-brand-100">in Brookline &amp; Greater Boston</span>
                </h1>
                <p class="mt-6 max-w-xl text-lg leading-relaxed text-white/85 lg:text-xl">
                    When antidepressants haven’t been enough, there is still a path forward. An FDA-cleared, non-drug treatment, covered by most insurance plans, including Medicare.
                </p>
                <div class="mt-9 flex flex-col gap-3 sm:flex-row">
                    <a href="#get-started" data-service="tms" class="btn-cta px-7 py-4 text-base">
                        Check if TMS is right for me <?= icon('arrow', 'h-5 w-5') ?>
                    </a>
                    <a href="#services" class="btn-glass px-7 py-4 text-base">Explore all services</a>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ TRUST BAR (overlaps the hero) ============ -->
    <section class="relative z-10 -mt-10 px-5 sm:px-8" aria-label="Why patients choose us">
        <ul class="mx-auto grid max-w-6xl grid-cols-2 gap-x-4 gap-y-4 rounded-2xl bg-white px-6 py-5 shadow-soft ring-1 ring-mist lg:grid-cols-4 lg:gap-0 lg:divide-x lg:divide-mist lg:px-2">
            <?php foreach ([
                ['shield',   'FDA-cleared TMS'],
                ['card',     'Most insurance accepted'],
                ['video',    'In person & telehealth'],
                ['calendar', 'Many seen within 5 days'],
            ] as [$ic, $t]): ?>
            <li class="flex items-center gap-2.5 text-[14px] font-semibold leading-snug text-brand-950 sm:text-[15px] lg:justify-center lg:whitespace-nowrap lg:px-4"><?= icon($ic, 'h-5 w-5 shrink-0 text-brand-600') ?><?= e($t) ?></li>
            <?php endforeach; ?>
        </ul>
    </section>

    <!-- ============ CREDIBILITY / MEDIA STRIP ============ -->
    <section class="bg-white pb-4 pt-10 lg:pt-12" aria-labelledby="credibility-title">
        <div class="container-page">
            <div class="flex items-center gap-5">
                <span class="h-px flex-1 bg-gradient-to-r from-transparent to-mist" aria-hidden="true"></span>
                <h2 id="credibility-title" class="text-center text-[11px] font-semibold uppercase tracking-[0.22em] text-ink/65 sm:text-xs">Published in, trained at &amp; affiliated with</h2>
                <span class="h-px flex-1 bg-gradient-to-l from-transparent to-mist" aria-hidden="true"></span>
            </div>
            <ul class="mt-8 grid grid-cols-2 gap-x-4 gap-y-6 sm:grid-cols-6 lg:grid-cols-5 lg:gap-0">
                <?php $n = count($credibility); foreach ($credibility as $i => $c):
                    $cls = 'sm:col-span-2 lg:col-span-1';
                    if ($i === $n - 1 && $n % 2 === 1) { $cls .= ' col-span-2'; }   // mobile: last item centered on its own row
                    if ($i === 3 && $n === 5) { $cls .= ' sm:col-start-2 lg:col-start-auto'; } // tablet: center the second row
                    if ($i > 0) { $cls .= ' lg:border-l lg:border-mist'; }
                ?>
                <li class="group flex flex-col items-center px-1 text-center sm:px-3 <?= $cls ?>">
                    <span class="rounded-full bg-brand-50 px-2.5 py-0.5 text-[10px] font-semibold uppercase tracking-[0.16em] text-brand-800"><?= e($c['type']) ?></span>
                    <?php if (!empty($c['logo'])): ?>
                        <span class="mt-2.5 flex min-h-[2.6rem] items-center sm:mt-3 sm:min-h-[3.2rem]"><img src="<?= e($c['logo']) ?>" alt="<?= e($c['label']) ?>" loading="lazy" class="h-8 w-auto opacity-60 grayscale transition group-hover:opacity-100 group-hover:grayscale-0"></span>
                    <?php else: ?>
                        <span class="mt-2.5 flex min-h-[2.6rem] max-w-[15rem] items-center justify-center font-serif text-[15px] italic sm:mt-3 sm:min-h-[3.2rem] sm:text-[1.05rem] leading-snug text-ink/70 [text-wrap:balance] transition group-hover:text-brand-800 md:text-[1.15rem]"><?= e($c['label']) ?></span>
                    <?php endif; ?>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>

    <!-- ============ SERVICES (interactive split showcase) ============ -->
    <section id="services" class="scroll-mt-32 bg-brand-50/60 py-14 lg:py-20" aria-labelledby="services-title">
        <div class="container-page">
            <div class="mb-9 flex flex-wrap items-end justify-between gap-6 border-b border-mist pb-6">
                <div>
                    <p class="eyebrow">Our services</p>
                    <h2 id="services-title" class="section-title mt-3 max-w-[20ch]">Three ways <span class="font-light text-brand-800">we can help</span></h2>
                </div>
                <p class="max-w-[36ch] text-[15px] leading-relaxed text-ink/75">In-person TMS in Brookline, and psychiatry and therapy online from home, all with the same expert team.</p>
            </div>

            <div class="flex flex-col gap-3 lg:grid lg:grid-cols-[0.88fr_1.12fr] lg:items-stretch lg:gap-8" data-service-showcase>
                <div class="contents lg:flex lg:flex-col lg:gap-3">
                    <?php $i = 0; foreach ($services as $key => $s): $active = $i === 0; ?>
                    <button type="button"
                            id="svc-tab-<?= $i ?>"
                            class="svc-tab group flex w-full flex-1 cursor-pointer items-center gap-4 rounded-2xl border border-mist border-l-4 border-l-brand-100 bg-white/90 px-5 py-5 text-left transition-all duration-200 hover:border-brand-200 hover:bg-white hover:shadow-card sm:px-6"
                            data-svc-tab="<?= $i ?>"
                            data-active="<?= $active ? 'true' : 'false' ?>"
                            aria-controls="svc-panel-<?= $i ?>"
                            aria-expanded="<?= $active ? 'true' : 'false' ?>">
                        <span class="svc-tab-icon flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-700 transition-colors duration-200"><?= service_icon($key, 'h-7 w-7') ?></span>
                        <span class="min-w-0 flex-1">
                            <span class="block font-display text-lg font-semibold leading-snug text-brand-950 sm:text-[1.15rem]"><?= e($s['name']) ?></span>
                            <span class="mt-1 flex items-center gap-1.5 text-xs font-semibold uppercase tracking-[0.11em] text-brand-700/80"><?= icon($s['mode'] === 'In person' ? 'pin' : 'video', 'h-3.5 w-3.5 shrink-0') ?><?= e($s['mode']) ?> · <?= e($s['where']) ?></span>
                        </span>
                        <span class="svc-tab-arrow shrink-0 text-brand-400 transition-transform duration-200 group-hover:translate-x-1 group-hover:text-brand-600"><?= icon('arrow', 'h-5 w-5') ?></span>
                    </button>
                    <?php $i++; endforeach; ?>
                </div>

                <div class="grid overflow-hidden rounded-[1.75rem] bg-brand-950 shadow-soft" data-svc-panelbox>
                    <?php $i = 0; foreach ($services as $key => $s):
                        $active = $i === 0;
                        $imgLg = $s['image_lg'] ?? $s['image'];
                        $availability = $key === 'tms' ? ['In person', 'Brookline, MA'] : array_merge([$s['mode']], $s['states']);
                    ?>
                    <article id="svc-panel-<?= $i ?>"
                             class="svc-panel relative col-start-1 row-start-1 flex min-h-[430px] flex-col justify-end overflow-hidden lg:min-h-[490px]"
                             data-svc-panel="<?= $i ?>"
                             data-active="<?= $active ? 'true' : 'false' ?>"
                             aria-labelledby="svc-tab-<?= $i ?>"
                             aria-hidden="<?= $active ? 'false' : 'true' ?>">
                        <img src="<?= e($imgLg) ?>"
                             srcset="<?= e($s['image']) ?> 800w, <?= e($imgLg) ?> 1400w"
                             sizes="(min-width: 1024px) 680px, 100vw"
                             alt="<?= e($s['alt']) ?>"
                             width="1400" height="1050"
                             loading="lazy" decoding="async"
                             class="absolute inset-0 h-full w-full object-cover">
                        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-brand-950/85 via-brand-950/35 to-brand-950/10 lg:bg-gradient-to-r lg:from-brand-950/75 lg:via-brand-950/30 lg:to-transparent" aria-hidden="true"></div>

                        <div class="relative z-10 m-4 max-w-md rounded-2xl bg-brand-950/75 p-6 text-white ring-1 ring-white/15 backdrop-blur-md sm:m-7 sm:p-7">
                            <div class="flex items-center gap-3">
                                <span class="h-1 w-7 shrink-0 rounded-full bg-brand-300" aria-hidden="true"></span>
                                <h3 class="font-display text-xl font-semibold leading-snug text-white sm:text-2xl"><?= e($s['name']) ?></h3>
                            </div>
                            <p class="mt-3 text-[15px] leading-relaxed text-white/85"><?= e($s['summary']) ?></p>

                            <div class="mt-5 border-t border-white/20 pt-4">
                                <p class="text-xs font-semibold uppercase tracking-[0.14em] text-brand-200">Care format &amp; availability</p>
                                <div class="mt-2.5 flex flex-wrap gap-2">
                                    <?php foreach ($availability as $pill): ?>
                                    <span class="rounded-full bg-white/15 px-3 py-1 text-xs font-semibold text-white ring-1 ring-white/15"><?= e($pill) ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <div class="mt-6 flex flex-wrap items-center gap-3">
                                <a href="#get-started" data-service="<?= e($key) ?>" class="btn-cta px-5 py-3 text-sm"><?= e($s['cta']) ?> <?= icon('arrow', 'h-4 w-4') ?></a>
                                <a href="<?= e($s['url']) ?>" class="btn-glass px-5 py-3 text-sm">Learn more</a>
                            </div>
                        </div>
                    </article>
                    <?php $i++; endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ EMPATHY / TMS CANDIDACY ============ -->
    <section class="py-14 lg:py-20" aria-labelledby="empathy-title">
        <div class="container-page grid items-center gap-12 lg:grid-cols-12 lg:gap-20">
            <div class="reveal order-2 mx-auto w-full max-w-md lg:order-1 lg:col-span-5 lg:max-w-none">
                <img src="/assets/images/life-after-tms-therapy.webp" alt="Woman smiling calmly while holding a cup of coffee" width="900" height="675" loading="lazy" decoding="async" class="aspect-[4/5] w-full rounded-[2rem] object-cover">
            </div>
            <div class="order-1 lg:order-2 lg:col-span-7">
                <p class="eyebrow">You’re not out of options</p>
                <h2 id="empathy-title" class="section-title mt-4">Tried medication after medication? <span class="font-light text-brand-800">We understand.</span></h2>
                <p class="mt-6 max-w-xl text-lg leading-relaxed text-ink/75">
                    Living with depression for years is exhausting, and it’s natural to feel skeptical about trying something new. TMS works differently from medication, and many patients find relief even after other treatments have fallen short.
                </p>
                <p class="mt-8 text-sm font-semibold text-brand-950">TMS may be right for you if:</p>
                <ul class="mt-4 grid gap-x-8 gap-y-3 sm:grid-cols-2">
                    <?php foreach ([
                        'You’ve been diagnosed with depression',
                        'Antidepressants haven’t given you enough relief',
                        'Medication side effects have been hard to tolerate',
                        'You want a treatment without sedation or downtime',
                    ] as $item): ?>
                    <li class="flex items-start gap-3 text-[15px] leading-snug text-ink/80"><?= icon('check', 'mt-0.5 h-5 w-5 shrink-0 text-brand-600') ?><?= e($item) ?></li>
                    <?php endforeach; ?>
                </ul>
                <a href="#get-started" data-service="tms" class="btn-cta mt-9 px-7 py-4 text-base">See if I’m a candidate <?= icon('arrow', 'h-5 w-5') ?></a>
            </div>
        </div>
    </section>

    <!-- ============ HOW TMS WORKS (light 4-step timeline + clinical research bar) ============ -->
    <section class="bg-brand-50/60 py-14 lg:py-20" aria-labelledby="how-title">
        <div class="container-page">
            <div class="grid items-center gap-10 lg:grid-cols-12 lg:gap-12">
                <div class="lg:col-span-7">
                    <p class="eyebrow">How TMS works</p>
                    <h2 id="how-title" class="section-title mt-4">Gentle, focused, <span class="font-light text-brand-800">and built around your day</span></h2>
                    <p class="mt-5 max-w-2xl text-lg leading-relaxed text-ink/75">
                        TMS uses magnetic pulses to stimulate the areas of the brain that regulate mood. You stay awake and comfortable, and you can drive yourself home after each session.
                    </p>
                    <a href="/tms-therapy-brookline-ma/" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-brand-800 underline-offset-4 hover:underline">Read the complete guide to TMS therapy <?= icon('arrow', 'h-4 w-4') ?></a>
                </div>
                <div class="reveal lg:col-span-5">
                    <div class="overflow-hidden rounded-[1.75rem] bg-white p-2 shadow-soft ring-1 ring-mist">
                        <img src="/assets/images/tms-treatment-chair.webp" alt="Magstim TMS system and treatment chair in a bright room at Dignity Brain Health" width="900" height="675" loading="lazy" decoding="async" class="aspect-[16/10] w-full rounded-[1.25rem] object-cover">
                    </div>
                </div>
            </div>

            <div class="relative mt-12">
                <div class="pointer-events-none absolute inset-x-12 top-11 hidden h-px bg-gradient-to-r from-brand-200 via-brand-300 to-brand-200 lg:block" aria-hidden="true"></div>
                <ol class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    <?php foreach ([
                        ['clipboard', 'Consultation',       'Meet with our clinical team to review your history and confirm TMS is a good fit.'],
                        ['shield',    'Insurance handled',  'We verify your benefits and manage prior authorization for you.'],
                        ['calendar',  'Treatment sessions', 'About 36 sessions over roughly 7 weeks, 20–30 minutes each, five days a week.'],
                        ['heart',     'Ongoing support',    'We track your progress and plan follow-up care together.'],
                    ] as $n => [$ic, $t, $d]): ?>
                    <li class="reveal relative flex flex-col rounded-2xl bg-white p-6 shadow-card ring-1 ring-mist transition duration-300 hover:-translate-y-0.5 hover:shadow-soft hover:ring-brand-200">
                        <div class="flex items-center justify-between">
                            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-brand-600 font-display text-sm font-semibold text-white shadow-sm"><?= sprintf('%02d', $n + 1) ?></span>
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-700"><?= icon($ic, 'h-5 w-5') ?></span>
                        </div>
                        <h3 class="mt-5 font-display text-lg font-semibold text-brand-950"><?= e($t) ?></h3>
                        <p class="mt-2 text-[15px] leading-relaxed text-ink/75"><?= e($d) ?></p>
                    </li>
                    <?php endforeach; ?>
                </ol>
            </div>

            <!-- NOTE: figures from published literature; require final clinical sign-off before launch. -->
            <div class="mt-8 rounded-2xl bg-white p-6 shadow-card ring-1 ring-mist sm:p-8" aria-labelledby="evidence-title">
                <div class="flex flex-col gap-2 border-b border-mist pb-5 lg:flex-row lg:items-center lg:justify-between">
                    <h3 id="evidence-title" class="text-xs font-semibold uppercase tracking-[0.2em] text-brand-700">What published research shows</h3>
                    <p class="text-xs text-ink/65">Published research, not clinic-specific outcomes. Individual results vary; TMS does not work for everyone.</p>
                </div>
                <dl class="mt-6 grid gap-6 sm:grid-cols-3 sm:gap-0 sm:divide-x sm:divide-mist">
                    <?php foreach ([
                        ['58–83%', 'of patients showed a clinical response to TMS', 'Sackeim et al., 2020'],
                        ['28–62%', 'reached remission of depression symptoms', 'Sackeim et al., 2020'],
                        ['62.5%',  'of responders maintained their response at 12 months', 'Dunner et al., 2014'],
                    ] as [$stat, $label, $cite]): ?>
                    <div class="sm:px-6 sm:first:pl-0 sm:last:pr-0">
                        <dt class="sr-only"><?= e($label) ?></dt>
                        <dd>
                            <span class="block font-display text-3xl font-semibold tracking-tight text-brand-900 lg:text-4xl"><?= e($stat) ?></span>
                            <span class="mt-1.5 block text-[15px] leading-snug text-ink/80"><?= e($label) ?></span>
                            <span class="mt-1.5 block text-xs font-medium text-ink/55"><?= e($cite) ?></span>
                        </dd>
                    </div>
                    <?php endforeach; ?>
                </dl>
            </div>
        </div>
    </section>

    <!-- ============ LEADERSHIP & TEAM ============ -->
    <section class="py-14 lg:py-20" aria-labelledby="team-title">
        <div class="container-page">
            <div class="grid items-center gap-16 lg:grid-cols-12 lg:gap-20">
                <div class="reveal lg:col-span-6">
                    <img src="/assets/images/team/omar-haque-md.webp" alt="Omar Haque, MD, founder and medical director of Dignity Brain Health" width="586" height="488" loading="lazy" decoding="async" class="w-full rounded-[2rem] object-cover">
                </div>
                <div class="lg:col-span-6">
                    <p class="eyebrow">Meet our leadership</p>
                    <h2 id="team-title" class="section-title mt-4">Academic expertise. <span class="font-light text-brand-800">Personal care.</span></h2>
                    <p class="mt-6 text-lg leading-relaxed text-ink/75">
                        Dignity Brain Health was founded in <?= e($site['founded']) ?> by <strong class="font-semibold text-ink">Omar Haque, MD</strong>, a Harvard Medical School–trained psychiatrist and physician-scientist.
                    </p>
                    <p class="mt-4 text-lg leading-relaxed text-ink/75">
                        His work has appeared in <em>The New England Journal of Medicine</em>, <em>The American Journal of Psychiatry</em> and <em>The Lancet Psychiatry</em>, and he leads a team of board-certified and licensed clinicians.
                    </p>
                    <a href="/about/" class="btn-secondary mt-8 px-6 py-3 text-sm">About our practice <?= icon('arrow', 'h-4 w-4') ?></a>
                </div>
            </div>

            <div class="mt-14 border-t border-mist pt-10">
                <div class="flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-end">
                    <h3 class="font-display text-2xl font-semibold text-brand-950">Our clinical team</h3>
                    <a href="/our-team/" class="inline-flex items-center gap-2 text-sm font-semibold text-brand-800 underline-offset-4 hover:underline">Meet the full team <?= icon('arrow', 'h-4 w-4') ?></a>
                </div>
                <ul class="mt-8 grid grid-cols-2 gap-5 sm:grid-cols-4 lg:grid-cols-8">
                    <?php foreach ($team as [$name, $cred, $slug]): ?>
                    <li class="reveal group text-center">
                        <div class="overflow-hidden rounded-[1.25rem] bg-brand-50">
                            <img src="/assets/images/team/<?= e($slug) ?>.webp" alt="<?= e($name . ', ' . $cred) ?>" width="320" height="384" loading="lazy" decoding="async" class="aspect-[5/6] w-full object-cover transition duration-500 group-hover:scale-105">
                        </div>
                        <p class="mt-3 text-sm font-semibold leading-tight text-brand-950"><?= e($name) ?></p>
                        <p class="mt-0.5 text-xs text-ink/65"><?= e($cred) ?></p>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </section>

    <!-- ============ REVIEWS (slider) ============ -->
    <section class="overflow-hidden bg-brand-50/70 py-14 lg:py-20" aria-labelledby="reviews-title">
        <div class="container-page">
            <div class="flex flex-col items-start justify-between gap-6 md:flex-row md:items-end">
                <div class="max-w-2xl">
                    <p class="eyebrow">Patient stories</p>
                    <h2 id="reviews-title" class="section-title mt-4">From discouraged <span class="font-light text-brand-800">to hopeful</span></h2>
                </div>
                <div class="flex items-center gap-3">
                    <a href="<?= e($site['map_url']) ?>" target="_blank" rel="noopener" class="btn-secondary whitespace-nowrap px-5 py-3 text-sm">
                        <span class="hidden text-amber-400 sm:flex" aria-hidden="true"><?= str_repeat(icon('star', 'h-4 w-4'), 5) ?></span><span class="text-amber-400 sm:hidden" aria-hidden="true"><?= icon('star', 'h-4 w-4') ?></span> Google reviews
                    </a>
                    <button type="button" class="slider-prev flex h-12 w-12 items-center justify-center rounded-full border border-brand-100 bg-white text-brand-800 shadow-sm transition hover:border-brand-500 hover:bg-brand-50 disabled:opacity-40" aria-controls="reviews-track" aria-label="Previous review"><?= icon('arrow', 'h-5 w-5 rotate-180') ?></button>
                    <button type="button" class="slider-next flex h-12 w-12 items-center justify-center rounded-full bg-brand-600 text-white shadow-cta transition hover:bg-brand-700 disabled:opacity-40" aria-controls="reviews-track" aria-label="Next review"><?= icon('arrow', 'h-5 w-5') ?></button>
                </div>
            </div>

            <div class="review-slider mt-12" data-slider>
                <div id="reviews-track" class="slider-track no-scrollbar -mx-5 flex snap-x snap-mandatory gap-5 overflow-x-auto scroll-px-5 px-5 pb-6 pt-1 sm:-mx-8 sm:scroll-px-8 sm:px-8 lg:-mx-3 lg:scroll-px-3 lg:gap-6 lg:px-3" role="region" aria-roledescription="carousel" aria-label="Patient reviews" tabindex="0">
                    <?php foreach ($reviews as $i => $r): $isGoogle = stripos($r['source'], 'Google') !== false; $featured = false; ?>
                    <figure class="slide flex shrink-0 basis-[86%] snap-start flex-col rounded-[1.75rem] p-7 sm:basis-[calc((100%-1.25rem)/2)] sm:p-8 lg:basis-[calc((100%-3rem)/3)] <?= $featured ? 'bg-gradient-to-br from-brand-800 via-brand-700 to-brand-500 text-white shadow-soft' : 'bg-white shadow-card ring-1 ring-mist' ?>">
                        <div class="flex items-center justify-between">
                            <span class="font-serif text-6xl leading-none <?= $featured ? 'text-white/40' : 'text-brand-200' ?>" aria-hidden="true">“</span>
                            <?php if ($isGoogle): ?>
                            <span class="flex text-amber-400" role="img" aria-label="5 out of 5 stars"><?= str_repeat(icon('star', 'h-4 w-4'), 5) ?></span>
                            <?php endif; ?>
                        </div>
                        <blockquote class="-mt-3 flex-1 text-[1.05rem] leading-relaxed <?= $featured ? 'text-white' : 'text-ink/80' ?>"><?= e($r['quote']) ?></blockquote>
                        <figcaption class="mt-8 flex items-center gap-3 border-t pt-5 <?= $featured ? 'border-white/20' : 'border-mist' ?>">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full font-display text-sm font-semibold <?= $featured ? 'bg-white/15 text-white' : 'bg-brand-50 text-brand-800' ?>"><?= e(substr($r['name'], 0, 1)) ?></span>
                            <span class="text-sm"><span class="block font-semibold <?= $featured ? 'text-white' : 'text-brand-950' ?>"><?= e($r['name']) ?></span><span class="block <?= $featured ? 'text-white/75' : 'text-ink/65' ?>"><?= e($r['source']) ?></span></span>
                        </figcaption>
                    </figure>
                    <?php endforeach; ?>
                </div>
                <div class="slider-dots mt-2 flex justify-center" aria-label="Choose review"></div>
            </div>
            <p class="mt-6 text-center text-xs text-ink/65">Individual experiences; results vary. <a href="/reviews/" class="font-semibold text-brand-800 underline underline-offset-2">Read more patient reviews</a></p>
        </div>
    </section>

    <!-- ============ INSURANCE ============ -->
    <section class="py-14 lg:py-20" aria-labelledby="insurance-title">
        <div class="container-page">
            <div class="mx-auto max-w-2xl text-center">
                <p class="eyebrow">Affordable care</p>
                <h2 id="insurance-title" class="section-title mt-4">In network with most <span class="font-light text-brand-800">major insurance plans</span></h2>
                <p class="mt-4 text-lg text-ink/75">We verify your benefits before treatment, so you know what to expect.</p>
            </div>
            <ul class="mx-auto mt-10 grid max-w-5xl grid-cols-2 items-center gap-x-8 gap-y-8 sm:grid-cols-3 md:grid-cols-5">
                <?php foreach ($insurers as [$name, $slug, $w, $h]): ?>
                <li class="flex h-12 items-center justify-center">
                    <img src="/assets/images/insurance/<?= e($slug) ?>.webp" alt="<?= e($name) ?>" width="<?= $w ?>" height="<?= $h ?>" loading="lazy" decoding="async" class="max-h-10 w-auto max-w-[130px] object-contain opacity-75 grayscale transition hover:opacity-100 hover:grayscale-0">
                </li>
                <?php endforeach; ?>
            </ul>
            <p class="mx-auto mt-10 max-w-2xl text-center text-sm text-ink/75"><strong class="font-semibold text-ink">Medicare and MassHealth are accepted for TMS therapy</strong>, not for medication management or therapy. <a href="/insurance/" class="font-semibold text-brand-800 underline underline-offset-2">Check my coverage</a></p>
        </div>
    </section>

    <!-- ============ CONDITIONS ============ -->
    <section class="pb-14 lg:pb-20" aria-labelledby="conditions-title">
        <div class="container-page grid gap-10 lg:grid-cols-12 lg:items-center">
            <div class="lg:col-span-4">
                <p class="eyebrow">Conditions we treat</p>
                <h2 id="conditions-title" class="section-title mt-4">Expert care for depression, <span class="font-light text-brand-800">anxiety and more</span></h2>
                <a href="/mental-health-conditions/" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-brand-800 underline-offset-4 hover:underline">All conditions <?= icon('arrow', 'h-4 w-4') ?></a>
            </div>
            <ul class="flex flex-wrap gap-3 lg:col-span-8">
                <?php foreach ($conditions as $label => $url): ?>
                <li><a href="<?= e($url) ?>" class="group inline-flex items-center gap-2.5 rounded-full border border-brand-100 bg-white py-2 pl-2 pr-5 text-[15px] font-medium text-brand-950 shadow-sm transition hover:-translate-y-0.5 hover:border-brand-500 hover:shadow-card"><span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-brand-50 text-brand-600 transition group-hover:bg-brand-600 group-hover:text-white"><?= condition_icon($label, 'h-8 w-8') ?></span><?= e($label) ?><span class="text-brand-500 transition group-hover:translate-x-0.5"><?= icon('arrow', 'h-4 w-4') ?></span></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>

    <!-- ============ LOCATION (light editorial split + interactive office photo switcher) ============ -->
    <?php
    $officePhotos = [
        [
            'title'   => 'TMS suite',
            'caption' => 'Private TMS treatment suite at our Brookline office',
            'src'     => '/assets/images/tms-suite-brookline-1400.webp',
            'srcset'  => '/assets/images/tms-suite-brookline-800.webp 800w, /assets/images/tms-suite-brookline-1400.webp 1400w',
            'w'       => 1400,
            'h'       => 1050,
            'alt'     => 'Private TMS treatment suite at Dignity Brain Health in Brookline, MA',
        ],
        [
            'title'   => 'Waiting room',
            'caption' => 'Calm, sunlit waiting area before your session',
            'src'     => '/assets/images/waiting-room-brookline.webp',
            'srcset'  => '',
            'w'       => 900,
            'h'       => 675,
            'alt'     => 'Bright waiting room at Dignity Brain Health',
        ],
        [
            'title'   => 'Office view',
            'caption' => 'View over Brookline rooftops and trees from our suite',
            'src'     => '/assets/images/brookline-office-window-view-1000.webp',
            'srcset'  => '/assets/images/brookline-office-window-view-1000.webp 1000w, /assets/images/brookline-office-window-view.webp 1800w',
            'w'       => 1000,
            'h'       => 562,
            'alt'     => 'Sunny view over Brookline rooftops and trees from a window at the Dignity Brain Health office',
        ],
        [
            'title'   => '1101 Beacon St',
            'caption' => 'Our office building at 1101 Beacon Street, Suite 8W',
            'src'     => '/assets/images/1101-beacon-street-brookline.webp',
            'srcset'  => '',
            'w'       => 700,
            'h'       => 875,
            'alt'     => 'Exterior of 1101 Beacon Street in Brookline, MA, home to Dignity Brain Health',
        ],
    ];
    ?>
    <section class="bg-brand-50/60 py-14 lg:py-20" aria-labelledby="location-title">
        <div class="container-page grid items-center gap-10 lg:grid-cols-12 lg:gap-12">
            <div class="lg:col-span-5">
                <p class="eyebrow">Visit our office</p>
                <h2 id="location-title" class="section-title mt-4">TMS therapy in Brookline, <span class="font-light text-brand-800">near Boston</span></h2>
                <p class="mt-4 leading-relaxed text-ink/75">A calm, light-filled space at 1101 Beacon Street, with a private TMS suite and a quiet waiting room.</p>

                <dl class="mt-7 divide-y divide-mist rounded-2xl bg-white shadow-card ring-1 ring-mist">
                    <div class="flex items-start gap-4 p-4">
                        <dt class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-700"><?= icon('pin', 'h-5 w-5') ?><span class="sr-only">Address</span></dt>
                        <dd class="text-[15px] leading-snug text-ink/90"><?= e($a['street']) ?><br><?= e($a['city']) ?>, <?= e($a['region']) ?> <?= e($a['zip']) ?></dd>
                    </div>
                    <div class="flex items-center gap-4 p-4">
                        <dt class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-700"><?= icon('clock', 'h-5 w-5') ?><span class="sr-only">Hours</span></dt>
                        <dd class="text-[15px] text-ink/90"><?= e($site['hours']) ?></dd>
                    </div>
                    <div class="flex items-center gap-4 p-4">
                        <dt class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-700"><?= icon('phone', 'h-5 w-5') ?><span class="sr-only">Phone</span></dt>
                        <dd class="text-[15px]"><a href="tel:<?= e($site['phone_e164']) ?>" class="font-semibold text-brand-950 hover:text-brand-700"><?= e($site['phone']) ?></a></dd>
                    </div>
                </dl>

                <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                    <a href="<?= e($site['map_url']) ?>" target="_blank" rel="noopener" class="btn-cta px-6 py-3.5 text-[15px]">Get directions <?= icon('arrow', 'h-4 w-4') ?></a>
                    <a href="#get-started" data-service="tms" class="btn-secondary px-6 py-3.5 text-[15px]">Book a visit</a>
                </div>
            </div>

            <div class="lg:col-span-7" data-office-gallery>
                <div class="overflow-hidden rounded-[1.75rem] bg-white p-2 shadow-soft ring-1 ring-mist">
                    <div class="relative aspect-[4/3] overflow-hidden rounded-[1.25rem] bg-brand-50">
                        <?php foreach ($officePhotos as $idx => $photo): ?>
                        <img src="<?= e($photo['src']) ?>"
                             <?= $photo['srcset'] !== '' ? 'srcset="' . e($photo['srcset']) . '" sizes="(min-width: 1024px) 680px, 100vw"' : '' ?>
                             alt="<?= e($photo['alt']) ?>"
                             width="<?= $photo['w'] ?>" height="<?= $photo['h'] ?>"
                             loading="lazy" decoding="async"
                             class="office-slide absolute inset-0 h-full w-full object-cover object-center"
                             data-office-slide="<?= $idx ?>"
                             data-active="<?= $idx === 0 ? 'true' : 'false' ?>"
                             data-title="<?= e($photo['title']) ?>"
                             data-caption="<?= e($photo['caption']) ?>"
                             aria-hidden="<?= $idx === 0 ? 'false' : 'true' ?>">
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="mt-4 flex items-center justify-between gap-4 px-1">
                    <div class="min-w-0">
                        <p class="font-display text-base font-semibold text-brand-950" data-office-title><?= e($officePhotos[0]['title']) ?></p>
                        <p class="truncate text-sm text-ink/70" data-office-caption><?= e($officePhotos[0]['caption']) ?></p>
                    </div>
                    <div class="flex shrink-0 items-center gap-2">
                        <button type="button" data-office-prev class="flex h-10 w-10 items-center justify-center rounded-full border border-brand-100 bg-white text-brand-800 shadow-sm transition hover:border-brand-500 hover:bg-brand-50" aria-label="Previous office photo"><?= icon('arrow', 'h-4 w-4 rotate-180') ?></button>
                        <button type="button" data-office-next class="flex h-10 w-10 items-center justify-center rounded-full border border-brand-100 bg-white text-brand-800 shadow-sm transition hover:border-brand-500 hover:bg-brand-50" aria-label="Next office photo"><?= icon('arrow', 'h-4 w-4') ?></button>
                    </div>
                </div>

                <div class="mt-4 grid grid-cols-4 gap-2.5 sm:gap-3" role="group" aria-label="Office photos">
                    <?php foreach ($officePhotos as $idx => $photo): ?>
                    <button type="button"
                            class="office-thumb group text-left focus:outline-none"
                            data-office-thumb="<?= $idx ?>"
                            data-active="<?= $idx === 0 ? 'true' : 'false' ?>"
                            aria-pressed="<?= $idx === 0 ? 'true' : 'false' ?>">
                        <span class="office-thumb-frame block aspect-[4/3] overflow-hidden rounded-xl bg-white opacity-75 ring-1 ring-mist transition duration-200 group-hover:opacity-100">
                            <img src="<?= e($photo['src']) ?>" alt="" width="<?= $photo['w'] ?>" height="<?= $photo['h'] ?>" loading="lazy" decoding="async" class="h-full w-full object-cover object-center">
                        </span>
                        <span class="office-thumb-label mt-1.5 block truncate text-xs font-medium text-ink/70 transition-colors group-hover:text-brand-950"><?= e($photo['title']) ?></span>
                    </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ FAQ ============ -->
    <section class="py-14 lg:py-20" aria-labelledby="faq-title">
        <div class="container-page grid gap-10 lg:grid-cols-12 lg:gap-12">
            <div class="lg:sticky lg:top-36 lg:col-span-4 lg:self-start">
                <p class="eyebrow">FAQ</p>
                <h2 id="faq-title" class="section-title mt-4">Questions, <span class="font-light text-brand-800">answered</span></h2>
                <p class="mt-4 text-ink/75">Can’t find what you’re looking for? Call us at <a href="tel:<?= e($site['phone_e164']) ?>" class="font-semibold text-brand-800 underline underline-offset-2"><?= e($site['phone']) ?></a>.</p>
                <a href="/faqs/" class="mt-6 inline-flex items-center gap-2 text-sm font-semibold text-brand-800 underline-offset-4 hover:underline">See all FAQs <?= icon('arrow', 'h-4 w-4') ?></a>
            </div>
            <div class="divide-y divide-mist rounded-3xl border border-mist bg-white lg:col-span-8">
                <?php foreach ($faqs as $i => $f): ?>
                <details class="group p-6"<?= $i === 0 ? ' open' : '' ?>>
                    <summary class="flex cursor-pointer list-none items-start justify-between gap-6 font-display text-lg font-semibold text-brand-950 [&::-webkit-details-marker]:hidden">
                        <h3><?= e($f['q']) ?></h3>
                        <span class="mt-1 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-brand-50 text-brand-700 transition group-open:rotate-180"><?= icon('chevron', 'h-4 w-4') ?></span>
                    </summary>
                    <p class="mt-3 leading-relaxed text-ink/75"><?= e($f['a']) ?></p>
                </details>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- ============ GET STARTED (compact closing CTA) ============ -->
    <section id="get-started" class="scroll-mt-28 pb-14 lg:pb-20" aria-labelledby="start-title">
        <div class="container-page">
            <div class="relative isolate overflow-hidden rounded-[2rem] bg-gradient-to-br from-brand-50 via-white to-brand-50 px-6 py-10 ring-1 ring-brand-100 sm:px-10 lg:px-14 lg:py-12">
                <div class="absolute -left-24 -top-24 -z-10 h-64 w-64 rounded-full bg-brand-300/30 blur-3xl" aria-hidden="true"></div>
                <div class="absolute -bottom-32 -right-16 -z-10 h-72 w-72 rounded-full bg-brand-500/15 blur-3xl" aria-hidden="true"></div>

                <div class="grid items-center gap-8 lg:grid-cols-12 lg:gap-12">
                    <div class="lg:col-span-7">
                        <div class="flex items-center gap-3">
                            <div class="flex -space-x-2.5">
                                <img src="/assets/images/team/omar-haque-md.webp" alt="" width="586" height="488" loading="lazy" decoding="async" class="h-9 w-9 rounded-full object-cover ring-2 ring-white">
                                <?php foreach (array_slice($team, 0, 3) as [$name, $cred, $slug]): ?>
                                <img src="/assets/images/team/<?= e($slug) ?>.webp" alt="" width="320" height="384" loading="lazy" decoding="async" class="h-9 w-9 rounded-full object-cover object-top ring-2 ring-white">
                                <?php endforeach; ?>
                            </div>
                            <p class="text-[13px] font-medium leading-snug text-ink/75">Caring clinicians, <span class="text-brand-800">ready when you are</span></p>
                        </div>
                        <h2 id="start-title" class="mt-5 font-display text-3xl font-semibold leading-tight text-brand-950 sm:text-4xl">Feeling better <span class="font-light text-brand-800">can start today</span></h2>
                        <p class="mt-3 max-w-xl text-ink/75">Complete a short form. We verify your insurance and schedule your first visit. Many patients are seen within 5 business days.</p>
                        <div class="mt-5 flex flex-wrap gap-x-6 gap-y-2 text-sm text-ink/75">
                            <a href="tel:<?= e($site['phone_e164']) ?>" class="inline-flex items-center gap-2 font-semibold text-brand-950 hover:text-brand-800"><?= icon('phone', 'h-4 w-4 text-brand-600') ?> <?= e($site['phone']) ?></a>
                            <span class="inline-flex items-center gap-2"><?= icon('shield', 'h-4 w-4 text-brand-600') ?> Most major insurance accepted</span>
                        </div>
                    </div>

                    <div class="lg:col-span-5">
                        <?php if (hubspot_ready($hubspot, 'tms') || hubspot_ready($hubspot, 'medication') || hubspot_ready($hubspot, 'therapy')): ?>
                        <div class="flex flex-wrap gap-1.5 rounded-full bg-white p-1.5 shadow-card ring-1 ring-mist" role="tablist" aria-label="Choose a service">
                            <?php $first = true; foreach ($services as $key => $s): ?>
                            <button type="button" role="tab" id="tab-<?= e($key) ?>" aria-controls="panel-<?= e($key) ?>" aria-selected="<?= $first ? 'true' : 'false' ?>" data-tab="<?= e($key) ?>"
                                    class="service-tab flex-1 whitespace-nowrap rounded-full px-4 py-2 text-sm font-semibold text-ink/75 transition aria-selected:bg-brand-600 aria-selected:text-white"><?= e($s['short']) ?></button>
                            <?php $first = false; endforeach; ?>
                        </div>
                        <?php $first = true; foreach ($services as $key => $s): ?>
                        <div id="panel-<?= e($key) ?>" role="tabpanel" aria-labelledby="tab-<?= e($key) ?>" class="service-panel mt-4 rounded-[1.5rem] bg-white p-6 shadow-soft ring-1 ring-mist<?= $first ? '' : ' js-hidden' ?>" data-panel="<?= e($key) ?>">
                            <div class="hs-form min-h-[420px]" id="hs-form-<?= e($key) ?>" data-form-id="<?= e($hubspot['forms'][$key]) ?>"><p class="text-sm text-ink/65">Loading secure form…</p></div>
                        </div>
                        <?php $first = false; endforeach; ?>
                        <?php else: ?>
                        <div class="flex flex-col gap-3">
                            <?php foreach ($services as $key => $s): ?>
                            <a href="<?= e($s['intake']) ?>" class="<?= $key === 'tms' ? 'btn-cta py-4' : 'btn-secondary bg-white py-3.5' ?> w-full justify-between px-6 text-[15px]">
                                <span class="text-left"><?= e($key === 'tms' ? 'Start TMS intake' : $s['short']) ?><span class="block text-xs font-medium <?= $key === 'tms' ? 'text-white/80' : 'text-ink/65' ?>"><?= e($s['mode']) ?> · <?= e($s['where']) ?></span></span>
                                <?= icon('arrow', 'h-5 w-5 shrink-0') ?>
                            </a>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

</main>

<?php require __DIR__ . '/includes/footer.php'; ?>
