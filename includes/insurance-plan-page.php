<?php
/*
 * Shared layout for the "TMS therapy with <plan>" insurance pages
 * (URL /insurance-pricing/aetna-tms-therapy, file insurance/aetna-tms-therapy.php). Each page file sets $plan and includes this.
 *
 * $plan keys:
 *   slug, name, short, badge, logo, logo_w, logo_h, title, description, h1, lead,
 *   intro (array of HTML paragraphs),
 *   how_title, how (array of [title, html]),
 *   criteria_title, criteria_intro, criteria (array of HTML), criteria_note (HTML, optional),
 *   extra (optional array: title, paras[]),
 *   steps (array of [title, html]),
 *   bring (array of HTML),
 *   faqs (array of [question, answer-plain-text]),
 *   guide (URL of the long coverage guide), guide_label
 */

function ip_e($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

$short = $plan['short'];
$officeLinks = ['Palm Springs' => '/palm-springs', 'Rancho Mirage' => '/rancho-mirage', 'Twentynine Palms' => '/twentynine-palms'];
$plan['offices'] = $plan['offices'] ?? array_keys($officeLinks);
$plan['steps'] = $plan['steps'] ?? [
    ['Call or send your member ID', 'Reach us at 760-760-5675 or through our contact form. We check your ' . $short . ' benefits for TMS, your network status and whether approval is needed first.'],
    ['Psychiatric evaluation', 'You meet with our psychiatric team. We confirm the diagnosis, review your medication and therapy history, and decide together whether TMS is a good fit.'],
    ['We request approval', 'If TMS makes sense, we send the prior authorization request with your evaluation, rating scales and treatment history, and follow it until there is a decision.'],
    ['Start treatment', 'Once approved, we schedule your sessions. A typical first course is daily sessions on weekdays for about six weeks, then a short taper.'],
];
$plan['bring'] = $plan['bring'] ?? [
    'Your ' . $short . ' card, front and back, and a photo ID',
    'A list of antidepressants and other psychiatric medicines you have tried, with rough dates, doses and why each one stopped',
    'Names of past prescribers and pharmacies (pharmacy printouts help fill gaps)',
    'The name of any therapist you have seen and roughly when',
    'Any earlier psychiatric records or rating scale results, if you have them',
];

$site = 'https://www.karmatms.com';
$url  = $site . '/' . $plan['slug'];

$allPlans = [
    ['insurance-pricing/medicare-tms-therapy', 'Medicare'],
    ['insurance-pricing/tricare-tms-therapy', 'TRICARE & TriWest'],
    ['insurance-pricing/iehp-tms-therapy', 'IEHP & Medi-Cal'],
    ['insurance-pricing/anthem-blue-cross-tms-therapy', 'Anthem Blue Cross'],
    ['insurance-pricing/blue-shield-of-california-tms-therapy', 'Blue Shield of California'],
    ['insurance-pricing/aetna-tms-therapy', 'Aetna'],
    ['insurance-pricing/cigna-tms-therapy', 'Cigna & Evernorth'],
    ['insurance-pricing/health-net-tms-therapy', 'Health Net & MHN'],
    ['insurance-pricing/desert-oasis-healthcare-tms-therapy', 'Desert Oasis Healthcare'],
];

$faqSchema = [];
foreach ($plan['faqs'] as $f) {
    $faqSchema[] = ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]];
}
$schema = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'MedicalWebPage',
            '@id' => $url . '#webpage',
            'url' => $url,
            'name' => $plan['title'],
            'description' => $plan['description'],
            'inLanguage' => 'en-US',
            'isPartOf' => ['@type' => 'WebSite', '@id' => $site . '/#website', 'name' => 'Karma TMS', 'url' => $site . '/'],
            'publisher' => ['@id' => $site . '/#organization'],
            'reviewedBy' => ['@type' => 'Person', 'name' => 'Dr. Keerthy Sunder', 'honorificSuffix' => 'MD', 'jobTitle' => 'Double Board-Certified Psychiatrist', 'url' => $site . '/about'],
        ],
        [
            '@type' => 'MedicalBusiness',
            '@id' => $site . '/#organization',
            'name' => 'Karma TMS PC',
            'url' => $site . '/',
            'telephone' => '+1-760-760-5675',
            'email' => 'contact@karmatms.com',
            'address' => ['@type' => 'PostalAddress', 'streetAddress' => '560 S. Paseo Dorotea, Suite 4-B', 'addressLocality' => 'Palm Springs', 'addressRegion' => 'CA', 'postalCode' => '92264', 'addressCountry' => 'US'],
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $site . '/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Insurance & Pricing', 'item' => $site . '/insurance-pricing'],
                ['@type' => 'ListItem', 'position' => 3, 'name' => $plan['name'], 'item' => $url],
            ],
        ],
        ['@type' => 'FAQPage', 'mainEntity' => $faqSchema],
    ],
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= ip_e($plan['title']) ?></title>
    <meta name="description" content="<?= ip_e($plan['description']) ?>">
    <link rel="canonical" href="<?= ip_e($url) ?>">
    <meta property="og:title" content="<?= ip_e($plan['title']) ?>">
    <meta property="og:description" content="<?= ip_e($plan['description']) ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?= ip_e($url) ?>">
    <meta property="og:site_name" content="Karma TMS">
    <meta property="og:image" content="https://www.karmatms.com/assets/images/og-karma-tms-clinic.jpg">
    <meta name="twitter:card" content="summary_large_image">
    <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) ?></script>
    <?php include __DIR__ . '/header-links.php'; ?>
    <style>
        /* Matches the site's location pages (palm-springs.php) and style9.css: Outfit, Tailwind type scale, brand purple #572670 */
        .ip-wrap { max-width: 1200px; margin: 0 auto; padding: 0 1.5rem; }
        .ip-narrow { max-width: 56rem; margin: 0 auto; }
        .ip-hero { position: relative; background: linear-gradient(to bottom right, #581c87, #6b21a8, #7e22ce); color: #fff; padding: 8rem 1rem 6rem; }
        .ip-badge { display: inline-flex; align-items: center; gap: .4rem; padding: .5rem 1rem; border-radius: 9999px; margin-bottom: 1rem; font-size: .875rem; font-weight: 700; background-color: rgba(147, 51, 234, 0.2); border: 1px solid rgba(216, 180, 254, 0.5); }
        .ip-hero-grid { display: grid; gap: 2.5rem; align-items: center; }
        @media (min-width: 1024px) { .ip-hero-grid { grid-template-columns: 1.6fr 1fr; } }
        .ip-hero h1 { font-size: 2.25rem; font-weight: 700; line-height: 1.25; margin: 0 0 1.5rem; color: #fff; }
        .ip-hero p.ip-lead { font-size: 1.25rem; line-height: 1.75rem; color: rgba(216, 180, 254, 1); margin: 0 0 2rem; max-width: 48rem; }
        .ip-logo-card { background: #fff; border-radius: .75rem; padding: 2rem; display: flex; align-items: center; justify-content: center; min-height: 190px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.2); }
        .ip-logo-card img { width: 75%; max-width: 280px; height: 130px; object-fit: contain; }
        .ip-btns { display: flex; flex-wrap: wrap; gap: 1rem; }
        .ip-btn { display: inline-flex; align-items: center; justify-content: center; gap: .5rem; font-size: 1rem; padding: .75rem 2rem; border-radius: .5rem; transition: all .3s ease; text-decoration: none !important; }
        .ip-btn-white { background: linear-gradient(to right, #572670, #8b5cf6); color: #fff !important; }
        .ip-btn-white:hover { background: linear-gradient(to right, #6b21a8, #7c3aed); }
        .ip-btn-ghost { background-color: #1a1a1a; border: 1px solid #fff; color: #fff !important; }
        .ip-btn-ghost:hover { background-color: #fff; color: #9333ea !important; }
        .ip-accepted { display: flex; flex-wrap: wrap; align-items: center; gap: .5rem; margin-top: 1.5rem; }
        .ip-accepted-label { display: inline-flex; align-items: center; gap: .35rem; font-size: .875rem; color: rgba(216, 180, 254, 1); margin-right: .25rem; }
        .ip-accepted-chip { padding: .35rem .9rem; border-radius: 9999px; background-color: rgba(147, 51, 234, 0.2); border: 1px solid rgba(216, 180, 254, 0.5); color: #fff !important; font-size: .875rem; font-weight: 600; text-decoration: none !important; transition: all .3s ease; }
        .ip-accepted-chip:hover { background-color: rgba(147, 51, 234, 0.45); }
        .ip-crumbs { font-size: .875rem; color: rgba(216, 180, 254, 1); margin-bottom: 1.25rem; }
        .ip-crumbs a { color: #fff; text-decoration: none; }
        .ip-crumbs a:hover { text-decoration: underline; }
        .ip-section { padding: 5rem 0; background: #fff; }
        .ip-section.ip-alt { background: linear-gradient(to bottom right, #faf5ff, #f5f3ff); }
        .ip-section h2 { font-size: 1.875rem; font-weight: 700; line-height: 2.25rem; color: #111827; margin: 0 0 1.5rem; }
        .ip-section h2 span { color: #572670; }
        .ip-section p { font-size: 1.125rem; line-height: 1.625; color: #4b5563; margin: 0 0 1.25rem; }
        .ip-section a:not(.ip-btn):not(.ip-chip) { color: #572670; font-weight: 600; text-decoration: none; }
        .ip-section a:not(.ip-btn):not(.ip-chip):hover { text-decoration: underline; }
        .ip-cards { display: grid; gap: 1.5rem; margin-top: 2rem; }
        @media (min-width: 768px) { .ip-cards { grid-template-columns: repeat(2, 1fr); } }
        .ip-card { background: #fff; border: 1px solid #f3f4f6; border-radius: .5rem; padding: 1.5rem; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); transition: box-shadow .3s ease; }
        .ip-card:hover { box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1); }
        .ip-card h3 { font-size: 1.25rem; font-weight: 700; color: #111827; margin: 0 0 .5rem; }
        .ip-card p { font-size: 1rem; line-height: 1.625; color: #4b5563; margin: 0; }
        .ip-checks { list-style: none; padding: 0; margin: 1.5rem 0; }
        .ip-checks li { position: relative; padding-left: 2rem; margin-bottom: .75rem; font-size: 1.125rem; line-height: 1.625; color: #4b5563; }
        .ip-checks li::before { content: "\2713"; position: absolute; left: 0; top: .2rem; width: 1.35rem; height: 1.35rem; border-radius: 9999px; background: #f3e8ff; color: #572670; font-weight: 700; font-size: .8rem; display: flex; align-items: center; justify-content: center; }
        .ip-note { background: #fffbeb; border-left: 4px solid #f59e0b; border-radius: 0 .5rem .5rem 0; padding: 1.25rem 1.5rem; margin-top: 1.5rem; }
        .ip-note p { margin: 0; color: #78350f; font-size: 1rem; }
        .ip-steps { counter-reset: ipstep; display: grid; gap: 1rem; margin-top: 2rem; }
        .ip-step { display: flex; gap: 1rem; background: #fff; border: 1px solid #f3f4f6; border-radius: .5rem; padding: 1.5rem; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); }
        .ip-step::before { counter-increment: ipstep; content: counter(ipstep); flex-shrink: 0; width: 2.5rem; height: 2.5rem; border-radius: 9999px; background: #572670; color: #fff; font-weight: 700; display: flex; align-items: center; justify-content: center; }
        .ip-step h3 { font-size: 1.25rem; font-weight: 700; color: #111827; margin: .35rem 0 .5rem; }
        .ip-step p { font-size: 1rem; line-height: 1.625; color: #4b5563; margin: 0; }
        .ip-offices { display: grid; gap: 1.5rem; margin-top: 2rem; }
        @media (min-width: 768px) { .ip-offices { grid-template-columns: repeat(3, 1fr); } }
        .ip-office { background: #fff; border: 1px solid #f3f4f6; border-radius: .5rem; padding: 1.5rem; display: flex; flex-direction: column; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); }
        .ip-office h3 { font-size: 1.25rem; font-weight: 700; color: #111827; margin: 0 0 .5rem; }
        .ip-office p { font-size: 1rem; color: #4b5563; margin: 0 0 1rem; flex: 1; }
        .ip-faq { border: 1px solid #e5e7eb; border-radius: .5rem; margin-bottom: .75rem; background: #fff; }
        .ip-faq[open] { border-color: #572670; }
        .ip-faq summary { cursor: pointer; list-style: none; padding: 1.25rem; font-size: 1.125rem; font-weight: 700; color: #111827; display: flex; justify-content: space-between; gap: 1rem; }
        .ip-faq summary:hover { color: #572670; }
        .ip-faq summary::-webkit-details-marker { display: none; }
        .ip-faq summary::after { content: "+"; color: #572670; font-size: 1.5rem; line-height: 1; }
        .ip-faq[open] summary::after { content: "\2212"; }
        .ip-faq div { padding: 0 1.25rem 1.25rem; font-size: 1rem; line-height: 1.625; color: #4b5563; }
        .ip-chips { display: flex; flex-wrap: wrap; gap: .6rem; margin-top: 1.25rem; }
        .ip-chip { display: inline-block; padding: .45rem 1rem; border-radius: 9999px; background: #faf5ff; border: 1px solid #e9d5ff; color: #572670 !important; font-weight: 600; font-size: .875rem; text-decoration: none !important; transition: all .2s ease; }
        .ip-chip:hover { background: #572670; color: #fff !important; }
        .ip-cta { background: linear-gradient(to right, #572670, #9333ea); border-radius: .75rem; padding: 3rem 2rem; text-align: center; color: #fff; }
        .ip-cta h2 { color: #fff !important; }
        .ip-cta p { font-size: 1.125rem; color: #fff !important; max-width: 42rem; margin-left: auto; margin-right: auto; }
        .ip-cta .ip-btns { justify-content: center; margin-top: 1.5rem; }
        .ip-cta .ip-btn-white { background: #fff; color: #572670 !important; font-weight: 600; }
        .ip-cta .ip-btn-white:hover { background: #f3e8ff; }
        .ip-cta small { display: block; margin-top: 1.5rem; color: rgba(255, 255, 255, .85); font-size: .875rem; }
        .ip-review { font-size: .875rem; color: #6b7280; margin-top: 1.5rem; }
    </style>

</head>

<body>
    <?php include __DIR__ . '/header.php'; ?>

    <!-- Hero -->
    <section class="ip-hero">
        <div class="ip-wrap">
            <nav class="ip-crumbs" aria-label="Breadcrumb">
                <a href="/">Home</a> &rsaquo; <a href="/insurance-pricing">Insurance &amp; Pricing</a> &rsaquo; <span><?= ip_e($plan['name']) ?></span>
            </nav>
            <div class="ip-hero-grid">
                <div>
                    <span class="ip-badge"><i data-lucide="badge-check" class="w-4 h-4"></i> <?= ip_e($plan['badge']) ?></span>
                    <h1><?= ip_e($plan['h1']) ?></h1>
                    <p class="ip-lead"><?= $plan['lead'] ?></p>
                    <div class="ip-btns">
                        <a href="tel:760-760-5675" class="ip-btn ip-btn-white"><i data-lucide="phone" class="w-4 h-4"></i> Call 760-760-5675</a>
                        <a href="/contact-us" class="ip-btn ip-btn-ghost">Verify My Benefits</a>
                    </div>
                    <div class="ip-accepted">
                        <span class="ip-accepted-label"><i data-lucide="map-pin" class="w-4 h-4"></i> <?= ip_e($plan['name']) ?> accepted at:</span>
                        <?php foreach ($plan['offices'] as $o): ?>
                        <a href="<?= $officeLinks[$o] ?>" class="ip-accepted-chip"><?= ip_e($o) ?></a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="ip-logo-card">
                    <img src="<?= ip_e($plan['logo']) ?>" width="<?= (int)$plan['logo_w'] ?>" height="<?= (int)$plan['logo_h'] ?>" alt="<?= ip_e($plan['name']) ?> logo" loading="eager">
                </div>
            </div>
        </div>
    </section>

    <!-- Intro -->
    <section class="ip-section">
        <div class="ip-wrap ip-narrow">
            <h2><?= $plan['intro_title'] ?? ip_e($plan['short']) . ' TMS Care in the <span>Coachella Valley</span>' ?></h2>
            <?php foreach ($plan['intro'] as $p): ?>
            <p><?= $p ?></p>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- How the plan handles TMS -->
    <section class="ip-section ip-alt">
        <div class="ip-wrap">
            <div class="ip-narrow" style="margin-left:0">
                <h2><?= $plan['how_title'] ?></h2>
            </div>
            <div class="ip-cards">
                <?php foreach ($plan['how'] as $c): ?>
                <div class="ip-card">
                    <h3><?= ip_e($c[0]) ?></h3>
                    <p><?= $c[1] ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Criteria -->
    <section class="ip-section">
        <div class="ip-wrap ip-narrow">
            <h2><?= $plan['criteria_title'] ?></h2>
            <p><?= $plan['criteria_intro'] ?></p>
            <ul class="ip-checks">
                <?php foreach ($plan['criteria'] as $c): ?>
                <li><?= $c ?></li>
                <?php endforeach; ?>
            </ul>
            <?php if (!empty($plan['criteria_note'])): ?>
            <div class="ip-note"><p><?= $plan['criteria_note'] ?></p></div>
            <?php endif; ?>
        </div>
    </section>

    <?php if (!empty($plan['extra'])): ?>
    <!-- Plan-specific notes -->
    <section class="ip-section ip-alt">
        <div class="ip-wrap ip-narrow">
            <h2><?= $plan['extra']['title'] ?></h2>
            <?php foreach ($plan['extra']['paras'] as $p): ?>
            <p><?= $p ?></p>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>

    <!-- Steps -->
    <section class="ip-section<?= empty($plan['extra']) ? ' ip-alt' : '' ?>">
        <div class="ip-wrap ip-narrow">
            <h2>How to Start TMS with <span><?= ip_e($plan['short']) ?></span></h2>
            <p>Our intake team handles the insurance side so you can focus on getting better. Here is what usually happens.</p>
            <div class="ip-steps">
                <?php foreach ($plan['steps'] as $s): ?>
                <div class="ip-step">
                    <div>
                        <h3><?= ip_e($s[0]) ?></h3>
                        <p><?= $s[1] ?></p>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- What to bring -->
    <section class="ip-section<?= empty($plan['extra']) ? '' : ' ip-alt' ?>">
        <div class="ip-wrap ip-narrow">
            <h2>What to Have Ready</h2>
            <p>Most delays come from missing medication history. Having these ready speeds up your benefits check and any approval.</p>
            <ul class="ip-checks">
                <?php foreach ($plan['bring'] as $b): ?>
                <li><?= $b ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </section>

    <!-- Offices -->
    <section class="ip-section<?= empty($plan['extra']) ? ' ip-alt' : '' ?>">
        <div class="ip-wrap">
            <h2>Our <span>Offices</span></h2>
            <p>TMS sessions happen in person, usually five days a week for several weeks, so a nearby office matters.</p>
            <div class="ip-offices">
                <div class="ip-office">
                    <h3>Palm Springs</h3>
                    <p>560 S. Paseo Dorotea, Suite 4-B<br>Palm Springs, CA 92264</p>
                    <a href="/palm-springs">Palm Springs TMS &rarr;</a>
                </div>
                <div class="ip-office">
                    <h3>Rancho Mirage</h3>
                    <p>35400 Bob Hope Dr., Suite 206-B<br>Rancho Mirage, CA 92270</p>
                    <a href="/rancho-mirage">Rancho Mirage TMS &rarr;</a>
                </div>
                <div class="ip-office">
                    <h3>Twentynine Palms</h3>
                    <p>72724 29 Palms Hwy., Suite 107-B<br>Twentynine Palms, CA 92277</p>
                    <a href="/twentynine-palms">Twentynine Palms TMS &rarr;</a>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQs -->
    <section class="ip-section">
        <div class="ip-wrap ip-narrow">
            <h2>Frequently Asked <span>Questions</span></h2>
            <?php foreach ($plan['faqs'] as $f): ?>
            <details class="ip-faq">
                <summary><?= ip_e($f[0]) ?></summary>
                <div><?= ip_e($f[1]) ?></div>
            </details>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- Related -->
    <section class="ip-section ip-alt">
        <div class="ip-wrap ip-narrow">
            <h2>Coverage Guide and <span>Other Plans</span></h2>
            <p>Want the details? Read our full guide: <a href="<?= ip_e($plan['guide']) ?>"><?= ip_e($plan['guide_label']) ?></a>.</p>
            <div class="ip-chips">
                <a href="/insurance-pricing" class="ip-chip">All insurance &amp; pricing</a>
                <?php foreach ($allPlans as $p): if ($p[0] === $plan['slug']) continue; ?>
                <a href="/<?= $p[0] ?>" class="ip-chip"><?= ip_e($p[1]) ?></a>
                <?php endforeach; ?>
                <a href="/is-tms-therapy-covered-by-insurance" class="ip-chip">Is TMS covered by insurance?</a>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="ip-section">
        <div class="ip-wrap">
            <div class="ip-cta">
                <h2>Check Your <?= ip_e($plan['short']) ?> Benefits</h2>
                <p>Send us your member ID or give us a call. We will check your TMS benefits, tell you plainly what you may owe, and handle the approval paperwork.</p>
                <div class="ip-btns">
                    <a href="tel:760-760-5675" class="ip-btn ip-btn-white"><i data-lucide="phone" class="w-4 h-4"></i> Call 760-760-5675</a>
                    <a href="/contact-us" class="ip-btn ip-btn-ghost">Request a Consult</a>
                </div>
                <small>If you are in crisis, call or text 988, or call 911.</small>
            </div>
            <p class="ip-review ip-narrow" style="text-align:center">Medically reviewed by <a href="/about" style="color:#572670;font-weight:600">Dr. Keerthy Sunder, MD</a>. Coverage rules change and vary by plan; this page is general information, not a guarantee of coverage.</p>
        </div>
    </section>

    <?php include __DIR__ . '/footer.php'; ?>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            lucide.createIcons();
        });
    </script>
<script src="https://mykohi.com/site-capture.js" data-token="cmwmlsrvh0025ojgq41oy90zb" data-forms="direct" data-cc="1" async></script><!-- bp-site-capture -->
</body>

</html>
