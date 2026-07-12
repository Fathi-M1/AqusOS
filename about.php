<?php
$pageTitle = 'About';
require_once __DIR__ . '/includes/header.php';
?>

<div class="page-heading">
    <div class="d-flex align-items-center gap-3 mb-3">
        <?= render_logo(48, 'dark') ?>
        <div>
            <p class="section-eyebrow mb-1">Company</p>
            <h1 class="h2 mb-0">About AquaOS</h1>
        </div>
    </div>
    <p class="text-muted mb-0">Water-budget monitoring hardware built for arid-region farms.</p>
</div>

<section class="about-section">
    <h2 class="h4">What AquaOS is</h2>
    <p>AquaOS is a field-deployable water-budget monitoring system for smallholder farms in arid and semi-arid regions. The hardware measures flow, soil moisture, and seasonal water use so farmers and NGO field teams can irrigate against a real budget — not a guess.</p>
    <p>Each kit combines rugged enclosures, calibrated sensors, and local data logging. Deploy on a plot in Somaliland, Hargeisa, or any dryland trial site; read out water saved per season in litres, not marketing claims.</p>
</section>

<section class="about-section">
    <h2 class="h4">Who it is for</h2>
    <p>AquaOS is built for field engineers, NGO procurement officers, and farm operators outfitting plots where water is scarce and every litre counts. The store voice, spec sheets, and stock readouts are written for people who check dimensions and flow range before they buy — not generic SaaS buyers.</p>
</section>

<section class="about-section">
    <h2 class="h4">How it works in the field</h2>
    <table class="spec-table">
        <tbody>
            <tr>
                <th scope="row">Measure</th>
                <td>Inline flow, soil moisture (VWC), and seasonal water budget</td>
            </tr>
            <tr>
                <th scope="row">Log</th>
                <td>LoRa 915 MHz + local SD on Field Kit; USB export on Bench Kit</td>
            </tr>
            <tr>
                <th scope="row">Deploy</th>
                <td>Bench-calibrate sensors, install in-row, monitor from site or export</td>
            </tr>
            <tr>
                <th scope="row">Impact</th>
                <td>~40,000 L saved per kit per season (field deployment average)</td>
            </tr>
        </tbody>
    </table>
</section>

<section class="about-section">
    <h2 class="h4">The kits</h2>
    <p><strong>Field Kit</strong> — flagship enclosure for full plot monitoring: flow, soil, LoRa logging, UV-stabilized housing for dust and heat.</p>
    <p><strong>Bench Kit</strong> — calibration and small-plot trials before field install. USB-C export for lab verification.</p>
    <p>Add-on modules — flow sensor, soil probe, solar power pack — extend an existing node without replacing the core kit.</p>
    <a href="<?= e(url('/shop.php')) ?>" class="btn btn-primary mt-2">Shop the kits</a>
</section>

<section class="about-section">
    <h2 class="h4">Where we operate</h2>
    <p>AquaOS hardware is designed for arid-land deployments with domestic Philippines fulfillment. Field references include Somaliland smallholder plots and NGO trial sites. Shipping timelines and return conditions are listed on our <a href="<?= e(url('/shipping-returns.php')) ?>">Shipping &amp; Returns</a> page.</p>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
