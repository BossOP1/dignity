<?php
/**
 * Dignity Brain Health: site-wide settings and content data.
 * Edit facts here once; every page and the JSON-LD schema read from this file.
 */

declare(strict_types=1);

// Compress HTML output when the web server isn't already doing it.
// Skipped on the command line, where build.php renders pages to static HTML.
if (PHP_SAPI !== 'cli' && !headers_sent() && extension_loaded('zlib') && !ini_get('zlib.output_compression')) {
    ob_start('ob_gzhandler');
}

const SITE_URL  = 'https://dignitybrainhealth.com';
const SITE_NAME = 'Dignity Brain Health';

$site = [
    'name'       => SITE_NAME,
    'url'        => SITE_URL,
    'phone'      => '(617) 855-7288',
    'phone_e164' => '+16178557288',
    'email'      => 'info@dignitybrainhealth.com',
    'privacy_email' => 'privacy@dignitybrainhealth.com',
    'founded'    => '2017',
    'address'    => [
        'street'  => '1101 Beacon Street, Suite 8W',
        'city'    => 'Brookline',
        'region'  => 'MA',
        'zip'     => '02446',
        'country' => 'US',
    ],
    'map_url'    => 'https://maps.app.goo.gl/KV3eASxoGj33kg3GA',
    'hours'      => 'Mon–Fri 9:00 AM – 6:00 PM',
    'social'     => [
        'Instagram' => 'https://www.instagram.com/dignitybrainhealth/',
        'Facebook'  => 'https://www.facebook.com/dignitybrainhealth/',
    ],
];

/**
 * HubSpot forms (portal + the three intake form IDs, taken from the live site's intake pages).
 * If an ID is emptied, its panel falls back to a link to the matching intake page.
 */
$hubspot = [
    'region'    => 'na1',
    'portal_id' => '50091552',
    // Same forms the live site embeds on /tms-intake-form/, /psych-med-management-intake-form/ and /therapy-intake-form/.
    'forms'     => [
        'tms'        => '134e19b7-78e8-4310-827e-1429d63c76c5',
        'medication' => '6f942ba1-d653-4ebf-999d-a5b829bb0fc5',
        'therapy'    => '7ef28822-603b-44f1-afc9-2d293ab20d8f',
    ],
];

$services = [
    'tms' => [
        'home'     => '/#service-tms',   // homepage link until the service page exists
        'name'     => 'TMS Therapy for Depression',
        'short'    => 'TMS Therapy',
        'url'      => '/tms-therapy-brookline-ma/',
        'intake'   => '/tms-intake-form/',
        'mode'     => 'In person',
        'where'    => 'Brookline, MA',
        'states'   => ['MA'],
        'image'    => '/assets/images/tms-therapy-room-magstim.webp',
        'image_lg' => '/assets/images/tms-therapy-room-magstim-1000.webp',
        'alt'      => 'TMS treatment room with a Magstim system and blue treatment chair at Dignity Brain Health in Brookline, MA',
        'summary'  => 'An FDA-cleared, non-invasive treatment for depression that may help when antidepressants have not provided sufficient relief. TMS does not require sedation, and most patients can resume their daily activities after treatment.',
        'cta'      => 'Request a Free TMS Consultation',
        'form_cta' => 'Start TMS Intake',
    ],
    'medication' => [
        'home'     => '/#service-medication',   // homepage link until the service page exists
        'name'     => 'Psychiatric Medication Management',
        'short'    => 'Medication Management',
        'url'      => '/psychiatric-medication-management/',
        'intake'   => '/psych-med-management-intake-form/',
        'mode'     => 'Telehealth',
        'where'    => 'MA, FL, NH, NJ',
        'states'   => ['MA', 'FL', 'NH', 'NJ'],
        'image'    => '/assets/images/telehealth-medication-management.webp',
        'image_lg' => '/assets/images/telehealth-medication-management-1400.webp',
        'alt'      => 'Dignity Brain Health clinician at a desk ready for a telehealth psychiatry appointment',
        'summary'  => 'Personalized psychiatric evaluations and ongoing medication management through secure telehealth appointments. Our experienced clinicians offer 30-minute follow-up appointments to provide attentive, individualized care.',
        'cta'      => 'Get Started With Medication Management',
        'form_cta' => 'Start Medication Management Intake',
    ],
    'therapy' => [
        'home'     => '/#service-therapy',   // homepage link until the service page exists
        'name'     => 'Therapy & Counseling',
        'short'    => 'Therapy & Counseling',
        'url'      => '/online-therapy/',
        'intake'   => '/therapy-intake-form/',
        'mode'     => 'Telehealth',
        'where'    => 'MA, TX, FL',
        'states'   => ['MA', 'TX', 'FL'],
        'image'    => '/assets/images/therapy-counseling-office.webp',
        'image_lg' => '/assets/images/therapy-counseling-office-1400.webp',
        'alt'      => 'Calm, sunlit therapy office with a sofa and botanical artwork',
        'summary'  => 'Personalized, evidence-based therapy to help you navigate anxiety, depression, stress, and life transitions, all from the comfort of your home through secure telehealth appointments.',
        'cta'      => 'Get Started With Therapy',
        'form_cta' => 'Start Therapy Intake',
    ],
];

$conditions = [
    'Depression'                     => '/depression-treatment/',
    'Treatment-resistant depression' => '/treatment-for-treatment-resistant-depression/',
    'Anxiety'                        => '/anxiety-treatment/',
    'PTSD'                           => '/ptsd-treatment/',
    'OCD'                            => '/ocd-treatment/',
    'ADHD'                           => '/adhd-treatment/',
    'Insomnia & sleep'               => '/insomnia-treatment/',
    'Panic disorder'                 => '/panic-disorder-treatment/',
    'Social anxiety'                 => '/social-anxiety-treatment/',
    'PMDD'                           => '/pmdd-treatment/',
];

/**
 * Conditions hidden from the homepage pills until the client confirms them (Ruttl review, Dec 2026).
 * ADHD assessments are not to be promoted as a standalone service. Their pages stay in the nav for SEO.
 */
$conditions_unconfirmed = ['ADHD', 'PMDD'];

$team = [
    ['Sherley Boisvert',      'MSN, PMHNP-BC', 'sherley-boisvert'],
    ['Jaeyoung Han',          'MSN, PMHNP-BC', 'jaeyoung-han'],
    ['Saleema John',          'M.M.S., PA-C',  'saleema-john'],
    ['Holly Kalinay',         'MSN, PMHNP-BC', 'holly-kalinay'],
    ['Kate Krummenacher',     'DNP, PMHNP-BC', 'kate-krummenacher'],
    ['Anna Grace Moraitis',   'MSN, PMHNP-BC', 'anna-grace-moraitis'],
    ['Maxwell Schoenfeld',    'MSN, PMHNP-BC', 'maxwell-schoenfeld'],
    ['Alexandria Turner',     'LPC',           'alexandria-turner'],
];

/* Insurance logos. Medicare & MassHealth are listed separately because they cover TMS only. */
$insurers = [
    ['Blue Cross Blue Shield',    'bluecross-blueshield', 400, 78],
    ['Optum / UnitedHealthcare',  'optum',                500, 145],
    ['Tufts Health Plan',         'tufts',                500, 146],
    ['Harvard Pilgrim',           'harvard-pilgrim',      500, 108],
    ['Cigna',                     'cigna',                600, 320],
    ['Aetna',                     'aetna',                344, 100],
    ['Humana',                    'humana',               500, 103],
    ['Anthem',                    'anthem',               500, 80],
    ['Wellpoint',                 'wellpoint',            500, 158],
    ['TRICARE',                   'tricare',              600, 300],
];

/**
 * "Published in / affiliated with" trust strip.
 * TODO (client): add media outlets that have featured Dr. Haque, as
 * ['label' => 'Outlet name', 'logo' => '/assets/images/media/outlet.svg'].
 * Entries without a logo render as an elegant text wordmark.
 */
$credibility = [
    ['label' => 'The New England Journal of Medicine', 'type' => 'Published in'],
    ['label' => 'The American Journal of Psychiatry',  'type' => 'Published in'],
    ['label' => 'The Lancet Psychiatry',               'type' => 'Published in'],
    ['label' => 'Harvard Medical School',              'type' => 'Trained at'],
    ['label' => 'Clinical TMS Society',                'type' => 'Member of'],
];

/* Verbatim excerpts from published reviews on dignitybrainhealth.com/reviews and Google. */
$reviews = [
    [
        'quote'  => 'Initially, I was despondent and very skeptical about the possibility of recovery. However, the end result was truly beyond my imagination. I have not felt this good since I can remember.',
        'name'   => 'Joseph H.',
        'source' => 'TMS patient',
    ],
    [
        'quote'  => 'I have biochemical depression and have taken almost every antidepressant ever manufactured since my early 20s… Fortunately, I found Dr. Haque. He is a compassionate healer.',
        'name'   => 'Lynn B.',
        'source' => 'TMS patient',
    ],
    [
        'quote'  => 'I am a psychiatrist who runs my private practice in Boston and I have recommended my clients who need TMS therapy only to Dr. Haque.',
        'name'   => 'Dr. Tilottoma Mukherjee, MD',
        'source' => 'Psychiatrist, Boston, MA',
    ],
    [
        'quote'  => 'Thank you DBH for all your work and dedication to your patients. TMS journey was well worth it, I felt supported, understood, and grateful.',
        'name'   => 'Diana Ordonez',
        'source' => 'Google review',
    ],
    [
        'quote'  => 'This is an incredible facility for TMS therapy. Dr. Haque is an wonderful clinician who provides very thoughtful and compassionate care.',
        'name'   => 'Emily Schwartz',
        'source' => 'Google review',
    ],
    [
        'quote'  => 'Dr. Haque was wonderful to my son and helped him through a very rough time. He spent a lot of time explaining the treatments and answering all our questions.',
        'name'   => 'A.F.',
        'source' => 'Parent of a patient',
    ],
    [
        'quote'  => 'Dignity Brain Health has such wonderful, gentle, kind and compassionate clinicians. The tele-mental health program is very effective and safe.',
        'name'   => 'Priscilla S.',
        'source' => 'Telehealth patient',
    ],
];

$faqs = [
    [
        'q' => 'What is TMS therapy and how does it work?',
        'a' => 'Transcranial magnetic stimulation (TMS) is an FDA-cleared, non-invasive treatment for depression. A magnetic coil placed against the scalp delivers gentle pulses that stimulate areas of the brain involved in mood regulation. You stay awake and alert throughout, with no anesthesia or sedation.',
    ],
    [
        'q' => 'Who is a good candidate for TMS?',
        'a' => 'TMS may be a good fit if you have been diagnosed with depression and antidepressants have not given you enough relief, or their side effects have been hard to tolerate. You do not need a prior diagnosis of treatment-resistant depression to request an evaluation. We also screen for metal implants and seizure risk.',
    ],
    [
        'q' => 'How does online medication management work?',
        'a' => 'Psychiatric medication management is provided through secure telehealth appointments. After completing the intake process, eligible patients can meet with a psychiatric provider to discuss their symptoms, treatment options, and ongoing care.',
    ],
    [
        'q' => 'Is TMS covered by insurance?',
        'a' => 'Many major insurance plans cover TMS for eligible patients with depression, including Medicare and MassHealth. Our team verifies your benefits and handles prior authorization before treatment begins.',
    ],
    [
        'q' => 'Which insurance plans do you accept?',
        'a' => 'We are in network with most major commercial plans, including Blue Cross Blue Shield, Optum/UnitedHealthcare, Tufts Health Plan, Harvard Pilgrim, Cigna, Aetna, Humana, Anthem, Wellpoint and TRICARE. Medicare and MassHealth are accepted for TMS only, not for medication management or therapy.',
    ],
    [
        'q' => 'Which states do you serve by telehealth?',
        'a' => 'Psychiatric medication management is available by telehealth in Massachusetts, Florida, New Hampshire and New Jersey. Therapy and counseling are available by telehealth in Massachusetts, Texas and Florida. TMS is provided in person at our Brookline office.',
    ],
    [
        'q' => 'How soon can I be seen?',
        'a' => 'Appointment availability varies by service. Many new patients are seen within five business days of completing the intake process. Once your information has been reviewed, our team will guide you through the next steps.',
    ],
    [
        'q' => 'How do I get started with treatment?',
        'a' => 'Select the service you are interested in and complete the corresponding online intake form. Our team will review your information and guide you through the appropriate next steps.',
    ],
];

/* Detailed TMS questions, moved off the homepage for the dedicated TMS service page. */
$tms_faqs = [
    [
        'q' => 'How long does a course of TMS take?',
        'a' => 'A typical course is about 36 sessions over roughly seven weeks, usually five days a week. Each session lasts about 20 to 30 minutes, and most patients return to their normal activities right afterward.',
    ],
    [
        'q' => 'Does TMS hurt? What are the side effects?',
        'a' => 'Some patients notice scalp discomfort or a mild headache, mostly in the first sessions. Seizures are rare but serious, which is why we screen carefully before treatment. Unlike ECT, TMS does not require anesthesia and does not intentionally induce a seizure.',
    ],
    [
        'q' => 'Can I keep taking my antidepressants during TMS?',
        'a' => 'Many patients continue their medication during TMS. Your clinician will review your current medications with you and recommend what is right for your care.',
    ],
];

/** Escape for HTML output. */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/** Whether HubSpot is fully configured for a given service form. */
function hubspot_ready(array $hubspot, string $key): bool
{
    return $hubspot['portal_id'] !== '' && ($hubspot['forms'][$key] ?? '') !== '';
}

/** Inline SVG icons (stroke style, 24×24). */
function icon(string $name, string $class = 'h-6 w-6'): string
{
    $paths = [
        'phone'    => '<path d="M2.25 6.75c0 8.28 6.72 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.37c0-.52-.35-.97-.85-1.09l-4.42-1.1a1.13 1.13 0 0 0-1.17.42l-.97 1.29a1.13 1.13 0 0 1-1.21.38 12.04 12.04 0 0 1-7.14-7.14 1.13 1.13 0 0 1 .38-1.21l1.29-.97c.36-.27.53-.73.42-1.17l-1.1-4.42a1.13 1.13 0 0 0-1.09-.85H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z"/>',
        'pin'      => '<path d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path d="M19.5 10.5c0 7.14-7.5 11.25-7.5 11.25S4.5 17.64 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/>',
        'clock'    => '<path d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>',
        'arrow'    => '<path d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/>',
        'check'    => '<path d="m4.5 12.75 6 6 9-13.5"/>',
        'academic' => '<path d="M4.26 10.15A50.6 50.6 0 0 0 2.66 15.5 59.9 59.9 0 0 1 12 20.9a59.9 59.9 0 0 1 9.34-5.4 50.6 50.6 0 0 0-1.6-5.35m-15.48 0a50.6 50.6 0 0 0-2.66-.95A59.9 59.9 0 0 1 12 3.49a59.9 59.9 0 0 1 10.4 5.71c-.9.29-1.79.6-2.66.95m-15.48 0A50.7 50.7 0 0 1 12 13.49a50.7 50.7 0 0 1 7.74-3.34M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.68A55.4 55.4 0 0 1 12 8.44m-7.01 11.31A5.98 5.98 0 0 0 6.75 15.75v-1.5"/>',
        'shield'   => '<path d="M9 12.75 11.25 15 15 9.75m-3-7.04A11.96 11.96 0 0 1 3.6 6 12 12 0 0 0 3 9.75c0 5.59 3.82 10.29 9 11.62 5.18-1.33 9-6.03 9-11.62 0-1.31-.21-2.57-.6-3.75h-.15c-3.2 0-6.1-1.25-8.25-3.29Z"/>',
        'card'     => '<path d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Z"/>',
        'video'    => '<path d="m15.75 10.5 4.72-4.72a.75.75 0 0 1 1.28.53v11.38a.75.75 0 0 1-1.28.53l-4.72-4.72M4.5 18.75h9a2.25 2.25 0 0 0 2.25-2.25v-9a2.25 2.25 0 0 0-2.25-2.25h-9A2.25 2.25 0 0 0 2.25 7.5v9a2.25 2.25 0 0 0 2.25 2.25Z"/>',
        'calendar' => '<path d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/>',
        'sparkle'  => '<path d="M9.81 15.9 9 18.75l-.81-2.85a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.85-.81a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.81 2.85a4.5 4.5 0 0 0 3.09 3.09l2.85.81-2.85.81a4.5 4.5 0 0 0-3.09 3.09ZM18.26 8.72 18 9.75l-.26-1.03a3.38 3.38 0 0 0-2.46-2.46L14.25 6l1.03-.26a3.38 3.38 0 0 0 2.46-2.46L18 2.25l.26 1.03a3.38 3.38 0 0 0 2.46 2.46l1.03.26-1.03.26a3.38 3.38 0 0 0-2.46 2.46Z"/>',
        'heart'    => '<path d="M21 8.25c0-2.49-2.1-4.5-4.69-4.5-1.93 0-3.6 1.13-4.31 2.73-.72-1.6-2.38-2.73-4.31-2.73C5.1 3.75 3 5.76 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/>',
        'clipboard'=> '<path d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.11c0-1.13-.84-2.09-1.97-2.18a48.4 48.4 0 0 0-1.12-.08m-5.8 0a2.25 2.25 0 0 0-.1.66c0 .41.34.75.75.75h4.5a.75.75 0 0 0 .75-.75 2.25 2.25 0 0 0-.1-.66m-5.8 0A2.25 2.25 0 0 1 13.5 2.25H15a2.25 2.25 0 0 1 2.15 1.6M6.75 7.5H4.88c-.62 0-1.13.5-1.13 1.13v11.25c0 .62.5 1.12 1.13 1.12h9.75c.62 0 1.12-.5 1.12-1.12v-9.38a3.38 3.38 0 0 0-3.38-3.38H6.75Z"/>',
        'mail'     => '<path d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0-8.58 5.49a2.25 2.25 0 0 1-2.34 0L2.25 6.75"/>',
        'instagram'=> '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".6" fill="currentColor"/>',
        'facebook' => '<path d="M15 3.75h-2.25A3.75 3.75 0 0 0 9 7.5v2.25H6.75v3H9v7.5h3v-7.5h2.25l.75-3h-3V7.5a.75.75 0 0 1 .75-.75H15v-3Z"/>',
        'chevron'  => '<path d="m19.5 8.25-7.5 7.5-7.5-7.5"/>',
        'menu'     => '<path d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>',
        'close'    => '<path d="M6 18 18 6M6 6l12 12"/>',
        'star'     => '<path fill="currentColor" stroke="none" d="M10.79 3.21c.45-1.08 1.97-1.08 2.42 0l2.08 5 5.4.43c1.17.1 1.64 1.55.75 2.31l-4.11 3.52 1.25 5.27c.27 1.14-.96 2.04-1.96 1.43L12 18.35l-4.62 2.82c-1 .61-2.23-.29-1.96-1.43l1.25-5.27-4.11-3.52c-.89-.76-.42-2.22.75-2.31l5.4-.43 2.08-5Z"/>',
    ];
    $p = $paths[$name] ?? '';
    return '<svg class="' . e($class) . '" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $p . '</svg>';
}

/**
 * Condition icons: original line art drawn for Dignity Brain Health.
 * A head in profile with a symbol inside, one per condition (48×48 grid, 2px stroke).
 */
function condition_icon(string $label, string $class = 'h-12 w-12'): string
{
    $glyphs = [
        'Depression'                     => '<circle cx="23" cy="20" r="8.5"/><circle cx="20" cy="18" r=".9" fill="currentColor" stroke="none"/><circle cx="26" cy="18" r=".9" fill="currentColor" stroke="none"/><path d="M19.5 24.5c1.8-2.2 5.2-2.2 7 0"/>',
        'Treatment-resistant depression' => '<path d="M17.5 22h10.5a3.5 3.5 0 0 0 .4-7 5 5 0 0 0-9.6 1.2 3 3 0 0 0-1.3 5.8Z"/><path d="M19.5 25.5l-1 2.5M23.5 25.5l-1 2.5M27.5 25.5l-1 2.5"/>',
        'Anxiety'                        => '<path d="M15.5 15.5c2.5-2.2 4.5 2.2 7 0s4.5 2.2 7 0M15 20.5c2.5-2.2 4.5 2.2 7 0s4.5 2.2 7 0M15.5 25.5c2.5-2.2 4.5 2.2 7 0s4.5 2.2 7 0"/>',
        'PTSD'                           => '<path d="M25.5 11 18 21.5h5.5L21.5 30l8-11h-5.5l1.5-8Z"/>',
        'OCD'                            => '<path d="M29.5 17.5a7 7 0 0 0-12.8-2.3M16.5 22.5a7 7 0 0 0 12.8 2.3"/><path d="M16.2 11.5v3.8H20M29.8 28.5v-3.8H26"/>',
        'ADHD'                           => '<circle cx="23" cy="20" r="2"/><path d="M23 11v3M23 26v3M14 20h3M29 20h3M16.6 13.6l2.1 2.1M27.3 24.3l2.1 2.1M16.6 26.4l2.1-2.1M27.3 15.7l2.1-2.1"/>',
        'Insomnia & sleep'               => '<path d="M27.5 23.5a8 8 0 1 1-7.5-11 6.2 6.2 0 0 0 7.5 11Z"/><path d="M25.5 11.5h3.5l-3.5 4h3.5"/>',
        'Panic disorder'                 => '<path d="M14 20.5h4l2.2-5.5 3.6 10.5 2.6-6.5 1.6 1.5H32"/>',
        'Social anxiety'                 => '<path d="M15.5 14.5a2 2 0 0 1 2-2h11a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H22l-4 3.5v-3.5h-.5a2 2 0 0 1-2-2v-7Z"/><circle cx="19.5" cy="18" r=".9" fill="currentColor" stroke="none"/><circle cx="23" cy="18" r=".9" fill="currentColor" stroke="none"/><circle cx="26.5" cy="18" r=".9" fill="currentColor" stroke="none"/>',
        'PMDD'                           => '<path d="M14 20c1.5-4.5 3-4.5 4.5 0s3 4.5 4.5 0 3-4.5 4.5 0 3 4.5 4.5 0"/>',
    ];
    $head = '<path d="M14 44v-8c-5-3-8-8.5-8-14.5C6 11.8 13.8 4 23.5 4 32.6 4 40 11 40 20l3 7c.4 1-.3 2-1.4 2H40v4.5c0 1.9-1.6 3.5-3.5 3.5H32v7"/>';
    $glyph = $glyphs[$label] ?? '<circle cx="23" cy="20" r="3"/>';
    return '<svg class="' . e($class) . '" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $head . $glyph . '</svg>';
}

/** Service icons: original line art, same 48×48 / 2px style as condition_icon(). */
function service_icon(string $key, string $class = 'h-10 w-10'): string
{
    $glyphs = [
        // Head with gentle pulse rings (TMS)
        'tms'        => '<path d="M14 44v-8c-5-3-8-8.5-8-14.5C6 11.8 13.8 4 23.5 4 32.6 4 40 11 40 20l3 7c.4 1-.3 2-1.4 2H40v4.5c0 1.9-1.6 3.5-3.5 3.5H32v7"/><circle cx="23" cy="20" r="2"/><path d="M18.5 15.5a6.4 6.4 0 0 0 0 9M27.5 15.5a6.4 6.4 0 0 1 0 9M15.5 12.5a10.6 10.6 0 0 0 0 15M30.5 12.5a10.6 10.6 0 0 1 0 15"/>',
        // Capsule + video frame (medication management by telehealth)
        'medication' => '<rect x="4" y="9" width="40" height="27" rx="4"/><path d="M17 42h14M24 36v6"/><path d="M17.8 28.7a4.6 4.6 0 0 1 0-6.5l7.4-7.4a4.6 4.6 0 0 1 6.5 6.5l-7.4 7.4a4.6 4.6 0 0 1-6.5 0Z"/><path d="m21.5 18.5 6.5 6.5"/>',
        // Two speech bubbles (therapy)
        'therapy'    => '<path d="M6 10a3 3 0 0 1 3-3h20a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3H16l-6 5v-5H9a3 3 0 0 1-3-3V10Z"/><path d="M36 17h3a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3h-1v5l-6-5H23a3 3 0 0 1-3-3v-2"/><path d="M13 14h13M13 19h8"/>',
    ];
    return '<svg class="' . e($class) . '" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . ($glyphs[$key] ?? '') . '</svg>';
}
