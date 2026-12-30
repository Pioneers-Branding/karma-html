<?php
/**
 * TMS town page. Needs $town_slug; copy and distances live in town-data.php.
 * We only have the three clinics below, so a town page must never suggest otherwise.
 */
$towns = require __DIR__ . '/town-data.php';
$t = $towns[$town_slug];
$name = $t['name'];
$clinics = [
    'ps' => ['Palm Springs', '560 S. Paseo Dorotea, Suite 4-B', '92264', '/palm-springs'],
    'rm' => ['Rancho Mirage', '35400 Bob Hope Dr., Suite 206-B', '92270', '/rancho-mirage'],
    'tp' => ['Twentynine Palms', '72724 29 Palms Hwy., Suite 107-B', '92277', '/twentynine-palms'],
];
[$near_key, $miles, $time] = $t['dist'][0];
$near = $clinics[$near_key];
$address = function ($c) { return "$c[1], $c[0], CA $c[2]"; };

if ($miles <= 25) {
    $travel = "At about $miles miles, daily sessions from $name are practical. Pick a time you can keep every weekday and it soon becomes routine.";
} elseif ($miles <= 55) {
    $travel = "At about $miles miles each way, daily sessions from $name are possible but need planning. Sort out work, childcare and a back-up driver before you begin.";
} else {
    $travel = "At about $miles miles each way, daily sessions from $name are hard to keep up. Some people stay near the clinic on weekdays. For others, a TMS clinic closer to home is the better choice, and we will say so.";
}
$faqs = array_merge($t['faqs'], [
    ["How far is the nearest Karma TMS clinic from $name?", "Karma TMS does not have a clinic in $name. The nearest is in $near[0], at " . $address($near) . ". It is about $miles miles away, roughly $time without traffic."],
    ["Will my insurance cover TMS if I live in $name?", 'Many plans cover TMS for major depression when other treatment has not helped enough. Most ask for approval first. We accept Medicare, TRICARE, IEHP and many PPO plans, and we check your benefits before you start.'],
]);
$title = "TMS Therapy Near $name, CA | Karma TMS";
$desc = "TMS for depression near $name, CA. Our nearest clinic is in $near[0], about $miles miles away. Drive times and insurance. 760-760-5675.";
$canonical = "https://www.karmatms.com/tms-therapy-$town_slug";
$image = 'https://www.karmatms.com/assets/images/img-40bc88067423.jpg';
$schema = ['@context' => 'https://schema.org', '@graph' => [
    [
        '@type' => 'MedicalBusiness', 'name' => "Karma TMS $near[0]", 'url' => 'https://www.karmatms.com' . $near[3], 'telephone' => '+1-760-760-5675', 'email' => 'contact@karmatms.com', 'image' => $image,
        'address' => ['@type' => 'PostalAddress', 'streetAddress' => $near[1], 'addressLocality' => $near[0], 'addressRegion' => 'CA', 'postalCode' => $near[2], 'addressCountry' => 'US'],
        'openingHoursSpecification' => ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'], 'opens' => '09:00', 'closes' => '17:00'],
        'areaServed' => "$name, CA",
    ],
    ['@type' => 'FAQPage', 'mainEntity' => array_map(function ($f) { return ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]]; }, $faqs)],
    ['@type' => 'BreadcrumbList', 'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://www.karmatms.com/'],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Areas We Serve', 'item' => 'https://www.karmatms.com/areas-we-serve'],
        ['@type' => 'ListItem', 'position' => 3, 'name' => "TMS therapy near $name", 'item' => $canonical],
    ]],
]];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo $title; ?></title>
<meta name="description" content="<?php echo $desc; ?>">
<link rel="canonical" href="<?php echo $canonical; ?>">
<meta property="og:title" content="<?php echo $title; ?>">
<meta property="og:description" content="<?php echo $desc; ?>">
<meta property="og:type" content="website">
<meta property="og:url" content="<?php echo $canonical; ?>">
<meta property="og:image" content="<?php echo $image; ?>">
<meta property="og:site_name" content="Karma TMS">
<meta name="twitter:card" content="summary_large_image">
<link rel="preload" as="image" href="<?php echo $t['img']; ?>" fetchpriority="high">
<?php include __DIR__ . '/header-links.php'; ?>
<script type="application/ld+json"><?php echo json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>
<style>
  @keyframes fadeInUp{from{opacity:0;transform:translateY(28px)}to{opacity:1;transform:translateY(0)}}
  @keyframes floatA{0%,100%{transform:translate(0,0) scale(1)}50%{transform:translate(22px,-20px) scale(1.05)}}
  @keyframes floatB{0%,100%{transform:translate(0,0)}50%{transform:translate(-16px,18px) scale(.96)}}
  @keyframes pulseGlow{0%,100%{box-shadow:0 0 0 0 rgba(124,58,237,.45)}70%{box-shadow:0 0 0 14px rgba(124,58,237,0)}}
  @keyframes shimmer{0%{background-position:200% center}100%{background-position:-200% center}}
  .loc-breadcrumb{background:#f8f7ff;border-bottom:1px solid #ede9fe;padding:.65rem 0;font-size:.85rem}
  .loc-breadcrumb a{color:#7c3aed;text-decoration:none}.loc-breadcrumb a:hover{text-decoration:underline}
  .loc-breadcrumb .bc-sep{color:#9ca3af;margin:0 .4rem}.loc-breadcrumb .bc-cur{color:#6b7280}
  .loc-hero{position:relative;color:#fff;padding:9rem 1rem 5.5rem;background:linear-gradient(135deg,#3b0764 0%,#581c87 45%,#7e22ce 100%);overflow:hidden}
  .loc-hero-bg{position:absolute;inset:0;background-size:cover;background-position:center;opacity:.1;mix-blend-mode:luminosity}
  .loc-orb{position:absolute;border-radius:50%;filter:blur(60px);pointer-events:none}
  .loc-orb-1{width:420px;height:420px;background:rgba(167,139,250,.18);top:-80px;right:-100px;animation:floatA 8s ease-in-out infinite}
  .loc-orb-2{width:300px;height:300px;background:rgba(216,180,254,.12);bottom:-60px;left:5%;animation:floatB 10s ease-in-out infinite}
  .loc-hero-inner{position:relative;z-index:2;max-width:820px}
  .loc-badge{display:inline-flex;align-items:center;gap:.4rem;background:rgba(147,51,234,.3);border:1px solid rgba(216,180,254,.45);padding:.35rem 1rem;border-radius:9999px;font-size:.78rem;font-weight:700;margin-bottom:1.4rem;letter-spacing:.05em;animation:fadeInUp .5s .1s both}
  .loc-hero h1{font-size:clamp(2rem,5vw,3.8rem);font-weight:800;line-height:1.12;margin-bottom:1.3rem;animation:fadeInUp .6s .2s both}
  .loc-hero h1 .grad{background:linear-gradient(90deg,#d8b4fe,#f0abfc,#e879f9);background-clip:text;-webkit-text-fill-color:transparent;background-size:200%;animation:shimmer 4s linear infinite}
  .loc-hero-sub{font-size:1.12rem;line-height:1.75;opacity:.92;max-width:680px;margin-bottom:2.2rem;color:rgba(221,214,254,.95);animation:fadeInUp .6s .3s both}
  .loc-hero-btns{display:flex;flex-wrap:wrap;gap:.9rem;animation:fadeInUp .6s .4s both}
  .btn-primary-hero{display:inline-flex;align-items:center;gap:.5rem;background:linear-gradient(135deg,#9333ea,#7c3aed);color:#fff;padding:.95rem 2.2rem;border-radius:12px;font-weight:700;text-decoration:none;transition:transform .2s,box-shadow .2s;box-shadow:0 8px 24px rgba(124,58,237,.45)}
  .btn-primary-hero:hover{transform:translateY(-2px);box-shadow:0 14px 32px rgba(124,58,237,.55)}
  .btn-outline-hero{display:inline-flex;align-items:center;gap:.5rem;border:2px solid rgba(255,255,255,.65);color:#fff;padding:.95rem 2.2rem;border-radius:12px;font-weight:700;text-decoration:none;transition:background .2s,transform .2s;backdrop-filter:blur(4px)}
  .btn-outline-hero:hover{background:rgba(255,255,255,.12);transform:translateY(-2px)}
  .loc-main-section{padding:5rem 1rem;background:#fff}
  .loc-grid{display:grid;gap:3rem;max-width:1200px;margin:0 auto}
  @media(min-width:1024px){.loc-grid{grid-template-columns:1fr 360px}}
  .loc-content h2{font-size:2rem;font-weight:800;color:#1e1b4b;margin-bottom:1.25rem;background:linear-gradient(135deg,#1e1b4b,#6d28d9);background-clip:text;-webkit-text-fill-color:transparent}
  .loc-content h3{font-size:1.3rem;font-weight:700;color:#2d1b69;margin:2.25rem 0 .75rem}
  .loc-content p{line-height:1.88;color:#374151;margin-bottom:1.25rem}
  .loc-sidebar{display:flex;flex-direction:column;gap:1.5rem}
  .loc-info-card{background:linear-gradient(160deg,#0f172a,#1e1b4b);color:#fff;border-radius:1.25rem;padding:1.75rem;border:1px solid rgba(124,58,237,.2)}
  .loc-info-card h3{font-size:1rem;font-weight:700;margin-bottom:1.25rem;display:flex;align-items:center;gap:.5rem;color:#c4b5fd}
  .loc-info-row{margin-bottom:1.1rem;padding-bottom:.9rem;border-bottom:1px solid rgba(255,255,255,.07)}
  .loc-info-row:last-of-type{border-bottom:none}
  .loc-info-label{font-size:.68rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;color:#94a3b8;margin-bottom:.25rem}
  .loc-info-value{font-size:.95rem;color:#f1f5f9}
  .loc-info-cta{display:block;text-align:center;background:linear-gradient(135deg,#7c3aed,#9333ea);color:#fff;padding:.9rem;border-radius:.75rem;font-weight:700;text-decoration:none;margin-top:1.25rem;transition:transform .2s,box-shadow .2s;box-shadow:0 4px 14px rgba(124,58,237,.4);animation:pulseGlow 2.5s infinite}
  .loc-info-cta:hover{transform:translateY(-2px);box-shadow:0 8px 24px rgba(124,58,237,.55)}
  .loc-section-heading{text-align:center;margin-bottom:3rem}
  .loc-section-heading h2{font-size:2rem;font-weight:800;color:#1e1b4b;margin-bottom:.65rem}
  .loc-section-heading p{color:#6b7280;max-width:620px;margin:0 auto;font-size:1rem}
  .loc-faq-section{padding:5rem 1rem;background:#fff}
  .loc-faq-inner{max-width:780px;margin:0 auto}
  .loc-cta-section{padding:5.5rem 1rem;background:linear-gradient(135deg,#1e1b4b 0%,#2d1b69 50%,#3b0764 100%);position:relative;overflow:hidden}
  .loc-cta-section::before{content:"";position:absolute;width:500px;height:500px;background:rgba(167,139,250,.08);border-radius:50%;top:-150px;right:-150px;filter:blur(80px);pointer-events:none}
  .loc-cta-inner{max-width:700px;margin:0 auto;text-align:center;color:#fff;position:relative;z-index:1}
  .loc-cta-inner h2{font-size:clamp(1.75rem,4vw,2.75rem);font-weight:800;margin-bottom:1rem}
  .loc-cta-inner h2 span{background:linear-gradient(90deg,#d8b4fe,#f0abfc);background-clip:text;-webkit-text-fill-color:transparent}
  .loc-cta-inner p{color:rgba(216,180,254,.9);font-size:1.05rem;line-height:1.75;margin-bottom:2.2rem}
  .loc-cta-btns{display:flex;flex-wrap:wrap;gap:1rem;justify-content:center}
  .btn-cta-main{display:inline-flex;align-items:center;gap:.5rem;background:linear-gradient(135deg,#7c3aed,#9333ea);color:#fff;padding:.95rem 2.2rem;border-radius:.875rem;font-weight:700;text-decoration:none;transition:transform .2s,box-shadow .2s;font-size:1rem;box-shadow:0 6px 20px rgba(124,58,237,.4)}
  .btn-cta-main:hover{transform:translateY(-2px);box-shadow:0 12px 30px rgba(124,58,237,.55)}
  .btn-cta-phone{display:flex;align-items:center;gap:.5rem;color:#e9d5ff;font-weight:700;font-size:1.1rem;text-decoration:none;transition:color .2s,transform .2s}
  .btn-cta-phone:hover{color:#fff;transform:translateY(-2px)}
  .loc-dir-section{padding:5rem 1rem;background:#fff}
  .loc-dir-inner{max-width:1100px;margin:0 auto}
  .loc-dir-notice{display:flex;gap:.85rem;align-items:flex-start;background:linear-gradient(135deg,#f5f3ff,#ede9fe);border-left:5px solid #7c3aed;border-radius:1rem;padding:1.25rem 1.5rem;margin-bottom:2rem;color:#3b0764;line-height:1.65}
  .loc-dir-notice i,.loc-dir-notice svg{flex-shrink:0;color:#7c3aed;margin-top:.2rem;width:1.25rem;height:1.25rem}
  .loc-dir-notice p{margin:0}
  .loc-dir-grid{display:grid;gap:1.25rem}
  @media(min-width:768px){.loc-dir-grid{grid-template-columns:repeat(3,1fr)}}
  .loc-dir-card{position:relative;background:#fff;border:1px solid #e5e7eb;border-radius:1.25rem;padding:1.75rem 1.5rem;box-shadow:0 4px 20px rgba(0,0,0,.05);display:flex;flex-direction:column}
  .loc-dir-card.is-nearest{border:2px solid #7c3aed;box-shadow:0 10px 30px rgba(124,58,237,.15)}
  .loc-dir-badge{align-self:flex-start;background:#7c3aed;color:#fff;font-size:.7rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;padding:.3rem .7rem;border-radius:9999px;margin-bottom:.85rem}
  .loc-dir-card h3{font-size:1.15rem;font-weight:700;color:#1e1b4b;margin-bottom:.35rem}
  .loc-dir-addr{font-size:.88rem;color:#6b7280;line-height:1.55;margin-bottom:1.1rem}
  .loc-dir-stats{display:flex;gap:1.5rem;margin-bottom:1.25rem}
  .loc-dir-num{display:block;font-size:1.35rem;font-weight:800;color:#3b0764;line-height:1.2}
  .loc-dir-unit{display:block;font-size:.72rem;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:#94a3b8}
  .loc-dir-link{margin-top:auto;display:inline-flex;align-items:center;justify-content:center;gap:.4rem;background:linear-gradient(135deg,#7c3aed,#9333ea);color:#fff;font-weight:700;font-size:.9rem;padding:.75rem 1rem;border-radius:.75rem;text-decoration:none;transition:transform .2s,box-shadow .2s}
  .loc-dir-link:hover{transform:translateY(-2px);box-shadow:0 8px 20px rgba(124,58,237,.35)}
  .loc-dir-link i,.loc-dir-link svg{width:1rem;height:1rem}
  .loc-dir-card:not(.is-nearest) .loc-dir-link{background:#fff;color:#6d28d9;border:1px solid #c4b5fd}
  .loc-dir-route{display:flex;gap:.75rem;align-items:flex-start;margin-top:2rem;background:#f8fafc;border:1px solid #e5e7eb;border-radius:1rem;padding:1.1rem 1.25rem;color:#374151;font-size:.95rem;line-height:1.65}
  .loc-dir-route i,.loc-dir-route svg{flex-shrink:0;color:#7c3aed;margin-top:.2rem;width:1.15rem;height:1.15rem}
  .loc-dir-note{margin-top:1rem;font-size:.82rem;color:#6b7280;line-height:1.6;text-align:center}
  .loc-info-value small{display:block;color:#94a3b8;font-size:.78rem;margin-top:.15rem}
  .loc-info-value a{color:#c4b5fd;font-size:.8rem;font-weight:600;text-decoration:none}
  .loc-info-value a:hover{text-decoration:underline}
.loc-content a{color:#7c3aed;text-decoration:underline}
.faq-item{border:1px solid #e5e7eb;border-radius:.875rem;margin-bottom:.75rem;padding:1.15rem 1.35rem}
.faq-item summary{font-weight:700;color:#1f2937;line-height:1.55;cursor:pointer}
.faq-item p{padding-top:.75rem;color:#4b5563;line-height:1.8}
.loc-dir-card h3 a{color:inherit;text-decoration:none}.loc-dir-card h3 a:hover{text-decoration:underline}
.loc-near{display:flex;flex-wrap:wrap;gap:.75rem;justify-content:center;margin-top:2.5rem}
.loc-near a{border:1px solid #c4b5fd;border-radius:9999px;padding:.6rem 1.1rem;color:#6d28d9;font-weight:600;font-size:.9rem;text-decoration:none}
@media(prefers-reduced-motion:reduce){.loc-hero *,.loc-info-cta{animation:none!important}}
</style>
</head>
<body class="bg-white">
<?php include __DIR__ . '/header.php'; ?>
<nav class="loc-breadcrumb" aria-label="Breadcrumb">
 <div class="container mx-auto px-4"><a href="/">Home</a><span class="bc-sep">›</span><a href="/areas-we-serve">Areas We Serve</a><span class="bc-sep">›</span><span class="bc-cur"><?php echo $name; ?></span></div>
</nav>

<section class="loc-hero">
 <div class="loc-hero-bg" style="background-image:url('<?php echo $t['img']; ?>');"></div>
 <div class="loc-orb loc-orb-1"></div><div class="loc-orb loc-orb-2"></div>
 <div class="container mx-auto loc-hero-inner">
  <h1>TMS Therapy Near <span class="grad"><?php echo $name; ?></span>, CA</h1>
  <p class="loc-hero-sub">TMS is an FDA-cleared treatment for major depression that has not improved enough with medicine. We do not have a clinic in <?php echo $name; ?>. The nearest is in <?php echo $near[0]; ?>, about <?php echo $miles; ?> miles away.</p>
  <div class="loc-hero-btns">
   <a href="tel:+17607605675" class="btn-primary-hero"><i data-lucide="phone" style="width:16px;height:16px"></i>Call 760-760-5675</a>
   <a href="/tms-quiz" class="btn-outline-hero"><i data-lucide="clipboard-list" style="width:16px;height:16px"></i>Am I a Candidate?</a>
  </div>
 </div>
</section>

<section class="loc-main-section">
 <div class="loc-grid container mx-auto">
  <div class="loc-content">
   <h2><?php echo $t['heading']; ?></h2>
   <?php foreach ($t['paras'] as $p): ?>
   <p><?php echo $p; ?></p>
   <?php endforeach; ?>
   <h3>What a TMS course asks of you</h3>
   <p>A course is usually 20 to 36 sessions over four to six weeks, on weekdays. Each takes 20 to 40 minutes. You stay awake and need no sedation. A psychiatrist <a href="/tms-therapy-contraindications">checks that it is safe for you</a> first.</p>
   <p><?php echo $travel; ?></p>
  </div>
  <aside class="loc-sidebar">
   <div class="loc-info-card">
    <h3><i data-lucide="map-pin"></i>Nearest clinic</h3>
    <div class="loc-info-row"><div class="loc-info-value"><a href="<?php echo $near[3]; ?>" style="font-size:1rem"><?php echo $near[0]; ?></a><small><?php echo $address($near); ?></small></div></div>
    <div class="loc-info-row"><div class="loc-info-label">From <?php echo $name; ?></div><div class="loc-info-value">About <?php echo $miles; ?> miles, <?php echo $time; ?></div></div>
    <div class="loc-info-row"><div class="loc-info-label">Hours</div><div class="loc-info-value">Mon–Fri: 9 AM – 5 PM</div></div>
    <div class="loc-info-row"><div class="loc-info-label">Insurance</div><div class="loc-info-value">Medicare, TRICARE, IEHP, many PPO plans<small><a href="/insurance-pricing">See plans</a></small></div></div>
    <a href="/contact-us" class="loc-info-cta">Request an appointment</a>
   </div>
  </aside>
 </div>
</section>

<section class="loc-dir-section" id="how-to-get-here">
 <div class="loc-dir-inner">
  <div class="loc-section-heading"><h2>Clinics and drive times from <?php echo $name; ?></h2></div>
  <div class="loc-dir-grid">
   <?php foreach ($t['dist'] as $i => $d): $c = $clinics[$d[0]]; ?>
   <div class="loc-dir-card<?php echo $i ? '' : ' is-nearest'; ?>">
    <?php if (!$i): ?><span class="loc-dir-badge">Closest</span><?php endif; ?>
    <h3><a href="<?php echo $c[3]; ?>"><?php echo $c[0]; ?></a></h3>
    <p class="loc-dir-addr"><?php echo $address($c); ?></p>
    <div class="loc-dir-stats"><div><span class="loc-dir-num">~<?php echo $d[1]; ?></span><span class="loc-dir-unit">miles</span></div><div><span class="loc-dir-num"><?php echo $d[2]; ?></span><span class="loc-dir-unit">typical drive</span></div></div>
    <a class="loc-dir-link" href="https://www.google.com/maps/dir/?api=1&amp;destination=<?php echo rawurlencode('Karma TMS, ' . $address($c)); ?>" target="_blank" rel="noopener noreferrer">Get directions <i data-lucide="arrow-up-right"></i></a>
   </div>
   <?php endforeach; ?>
  </div>
  <p class="loc-dir-note"><?php if ($t['route']): ?>Usual route to <?php echo $near[0]; ?>: <?php echo $t['route']; ?>. <?php endif; ?>Times are estimates without traffic.</p>
 </div>
</section>

<section class="loc-faq-section">
 <div class="loc-faq-inner">
  <div class="loc-section-heading"><h2>Questions from <?php echo $name; ?></h2></div>
  <?php foreach ($faqs as $f): ?>
  <details class="faq-item"><summary><?php echo $f[0]; ?></summary><p><?php echo $f[1]; ?></p></details>
  <?php endforeach; ?>
  <nav class="loc-near" aria-label="Conditions"><a href="/depression">Depression</a><a href="/tms-for-anxious-depression">Depression with anxiety</a><a href="/postpartum-depression-treatment">Postpartum depression</a><a href="/perimenopause-depression-treatment">Perimenopause depression</a><a href="/ptsd">PTSD</a><a href="/adhd">Adult ADHD testing</a><a href="/conditions">All conditions</a></nav>
  <nav class="loc-near" aria-label="Nearby areas"><?php foreach ($t['near'] as $n): ?><a href="/tms-therapy-<?php echo $n; ?>"><?php echo $towns[$n]['name']; ?></a><?php endforeach; ?><a href="/areas-we-serve">All areas</a></nav>
 </div>
</section>

<section class="loc-cta-section">
 <div class="loc-cta-inner">
  <h2>Find out if TMS suits you</h2>
  <p>Call Monday to Friday, 9 to 5. We will check your insurance and explain the first visit. If you are in crisis, call or text 988, or call 911.</p>
  <div class="loc-cta-btns">
   <a href="/contact-us" class="btn-cta-main">Request an appointment</a>
   <a href="tel:+17607605675" class="btn-cta-phone"><i data-lucide="phone"></i>760-760-5675</a>
  </div>
 </div>
</section>
<?php include __DIR__ . '/footer.php'; ?>
<script>document.addEventListener("DOMContentLoaded",function(){if(typeof lucide!=="undefined") lucide.createIcons();});</script>
<script src="https://mykohi.com/site-capture.js" data-token="cmwmlsrvh0025ojgq41oy90zb" data-forms="direct" data-cc="1" async></script><!-- bp-site-capture -->
</body>
</html>
