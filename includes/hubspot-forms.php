<?php
/**
 * The three HubSpot intake forms (TMS / medication management / therapy) behind service tabs.
 * Used on the homepage "Get started" section and the Contact page.
 * Uses HubSpot's current embed (hs-form-frame), the same forms as the live site's intake pages.
 * assets/js/main.js loads the HubSpot script once the block nears the viewport.
 * While IDs are missing in config.php, it falls back to links to the intake pages.
 */
$hsAny = hubspot_ready($hubspot, 'tms') || hubspot_ready($hubspot, 'medication') || hubspot_ready($hubspot, 'therapy');
?>
<?php if ($hsAny): ?>
<div data-hs-forms>
    <div class="flex flex-wrap gap-1.5 rounded-[1.75rem] bg-white p-1.5 shadow-card ring-1 ring-mist sm:rounded-full" role="tablist" aria-label="Choose a service">
        <?php $first = true; foreach ($services as $key => $s): ?>
        <button type="button" role="tab" id="tab-<?= e($key) ?>" aria-controls="panel-<?= e($key) ?>" aria-selected="<?= $first ? 'true' : 'false' ?>" data-tab="<?= e($key) ?>"
                class="service-tab flex-1 whitespace-nowrap rounded-full px-4 py-2 text-sm font-semibold text-ink/75 transition aria-selected:bg-brand-600 aria-selected:text-white"><?= e($s['short']) ?></button>
        <?php $first = false; endforeach; ?>
    </div>
    <?php $first = true; foreach ($services as $key => $s): ?>
    <div id="panel-<?= e($key) ?>" role="tabpanel" aria-labelledby="tab-<?= e($key) ?>" class="service-panel mt-4 rounded-[1.5rem] bg-white p-5 shadow-soft ring-1 ring-mist sm:p-6<?= $first ? '' : ' js-hidden' ?>" data-panel="<?= e($key) ?>">
        <p class="text-sm font-semibold text-brand-950"><?= e($s['name']) ?> <span class="font-medium text-ink/65">· <?= e($s['mode']) ?> · <?= e($s['where']) ?></span></p>
        <?php if (hubspot_ready($hubspot, $key)): ?>
        <div class="hs-form-frame mt-4 min-h-[420px]" data-region="<?= e($hubspot['region']) ?>" data-form-id="<?= e($hubspot['forms'][$key]) ?>" data-portal-id="<?= e($hubspot['portal_id']) ?>"></div>
        <noscript><p class="mt-4 text-sm text-ink/75">This form needs JavaScript. You can also email <a href="mailto:<?= e($site['email']) ?>" class="font-semibold text-brand-800 underline"><?= e($site['email']) ?></a> or call <a href="tel:<?= e($site['phone_e164']) ?>" class="font-semibold text-brand-800 underline"><?= e($site['phone']) ?></a>.</p></noscript>
        <?php else: ?>
        <a href="<?= e($s['intake']) ?>" class="btn-cta mt-4 px-6 py-3.5 text-[15px]"><?= e($s['form_cta']) ?> <?= icon('arrow', 'h-4 w-4') ?></a>
        <?php endif; ?>
    </div>
    <?php $first = false; endforeach; ?>
</div>
<?php else: ?>
<div class="flex flex-col gap-3">
    <?php foreach ($services as $key => $s): ?>
    <a href="<?= e($s['intake']) ?>" class="<?= $key === 'tms' ? 'btn-cta py-4' : 'btn-secondary bg-white py-3.5' ?> w-full justify-between px-6 text-[15px]">
        <span class="text-left"><?= e($key === 'tms' ? 'Start TMS Intake' : $s['short']) ?><span class="block text-xs font-medium <?= $key === 'tms' ? 'text-white/80' : 'text-ink/65' ?>"><?= e($s['mode']) ?> · <?= e($s['where']) ?></span></span>
        <?= icon('arrow', 'h-5 w-5 shrink-0') ?>
    </a>
    <?php endforeach; ?>
</div>
<?php endif; ?>
