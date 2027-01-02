<?php
// Preview of the new home page, shared for review. Kept out of search until it replaces index.php.
header('X-Robots-Tag: noindex, nofollow');
$v = fn($f) => "/assets/new-home/$f?v=" . filemtime(__DIR__ . "/assets/new-home/$f");
// Three layers of desert, back to front, used in the first screen and above the clinics.
$desert = '<div class="desert" aria-hidden="true"><i class="sun"></i>' . implode('', array_map(fn($n) => '<img class="' . $n . '" src="' . $v("$n.svg") . '" alt="">', ['far', 'mid', 'near'])) . '</div>';
$tel = '<a class="nh-go" href="tel:760-760-5675">Call 760-760-5675</a>';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>TMS Therapy Palm Springs &amp; Rancho Mirage, CA | Karma TMS</title>
    <meta name="description" content="Karma TMS PC offers TMS therapy in Palm Springs, Rancho Mirage and Twentynine Palms. FDA-cleared for depression and OCD.">
    <meta property="og:title" content="Karma TMS: when you tune your brain, you tune your life">
    <meta property="og:description" content="TMS therapy in Palm Springs, Rancho Mirage and Twentynine Palms.">
    <meta property="og:image" content="https://www.karmatms.com/assets/images/og-karma-tms-clinic.jpg">
    <?php include 'includes/header-links.php'; ?>
    <link rel="stylesheet" href="<?= $v('page.css') ?>">
    <script type="module" src="<?= $v('scene.js') ?>"></script>
    <script src="<?= $v('page.js') ?>" defer></script>
</head>
<body class="nh-body">
<?php include 'includes/header.php'; ?>
<main class="nh">

<div class="story">
    <div class="rail" aria-hidden="true"><div class="stage"><?= $desert ?><canvas></canvas>
        <div class="tag" data-anchor="front"><span>Left prefrontal cortex</span></div>
        <div class="tag" data-anchor="coil"><span>Treatment coil</span></div>
    </div></div>
    <section class="step hero on" data-step><div class="nh-wrap"><div class="card">
        <h1>When you tune your brain, you tune your life</h1>
        <p>TMS therapy in Palm Springs, Rancho Mirage and Twentynine Palms. FDA-cleared for depression and OCD, with no surgery and no sedation.</p>
        <div class="nh-acts"><?= $tel ?><a class="nh-go ghost" href="/tms-quiz">Take the TMS quiz</a></div>
    </div></div></section>
    <section class="step right" data-step><div class="nh-wrap"><div class="card">
        <h2>Depression can quiet one small area</h2>
        <p>It sits behind the left side of your forehead and helps regulate mood. In many people with depression, it is less active than it should be.</p>
    </div></div></section>
    <section class="step" data-step><div class="nh-wrap"><div class="card">
        <h2>A magnetic coil reaches it from outside</h2>
        <p>The coil rests against your head and sends short pulses to that one area. You are awake, and it feels like tapping.</p>
        <button type="button" class="nh-go pulse">Send a pulse</button>
    </div></div></section>
    <section class="step right" data-step><div class="nh-wrap"><div class="card">
        <h2>From there, the signal travels</h2>
        <p>This area connects to deeper parts of the brain involved in mood. Repeating the pulses over weeks is meant to strengthen those connections.</p>
    </div></div></section>
    <section class="step" data-step><div class="nh-wrap"><div class="card">
        <h2>About 36 short visits</h2>
        <p>Five days a week for roughly 6 to 8 weeks, spaced out near the end. Most visits take 20 to 40 minutes, and you can drive yourself home.</p>
        <div class="visits" role="img" aria-label="A typical course: six full weeks of five visits, then six visits spread over the last weeks"><?php
            for ($i = 0; $i < 40; $i++) { $on = $i < 30 || in_array($i, [30, 32, 34, 36, 38, 39]); echo '<i class="' . ($on ? 'v' : '') . '" style="--i:' . $i . '"></i>'; } ?></div>
    </div></div></section>
</div>

<section class="room" data-grow>
    <div class="room-pin">
        <figure class="room-pic"><img src="/assets/images/hero-tms-session.webp" srcset="<?= $v('session-900.webp') ?> 900w, /assets/images/hero-tms-session.webp 1900w" sizes="100vw" width="1900" height="1248" loading="lazy" alt="A patient resting under a blanket in the treatment chair at Karma TMS with the coil at the side of the head"></figure>
        <h2>This is what a session looks like</h2>
    </div>
</section>

<section class="day"><div class="nh-wrap">
    <div class="day-head"><h2>What happens in the chair</h2><p>Your first treatment visit runs longer, because we find the right spot and strength for you. After that, every visit follows the same steps.</p></div>
    <ol>
        <li><h3>Sit back</h3><p>Take off earrings, hair clips and glasses, then settle into a padded chair.</p></li>
        <li><h3>Earplugs in</h3><p>The machine makes a loud clicking sound, so we protect your hearing.</p></li>
        <li><h3>Feel the tapping</h3><p>Pulses come in bursts. You can talk, listen to music or simply rest.</p></li>
        <li><h3>Get on with your day</h3><p>There is no sedation to wear off. Drive home, or go straight back to work.</p></li>
    </ol>
    <p class="fine">The most common side effects are scalp discomfort and mild headache. Seizure is a rare risk, and we screen for it before treatment. TMS may not be safe with some metal or electronic implants near the head. <a href="/is-tms-therapy-safe">Read about TMS safety</a></p>
</div></section>

<section class="rooms" aria-label="Photos of our clinics"><div class="ring">
<?php foreach ([['ES6A5323', 'Green treatment chair beside the TMS machine'], ['ES6A5663', 'Lounge with sofas and a patterned rug'], ['ES6A5175', 'White treatment chair in a purple room'], ['karma-tms-building', 'The Karma Doctors and Karma TMS building'], ['ES6A5586', 'Blue treatment chair by a window'], ['ES6A5277', 'Team members at the front desk'], ['ES6A5625', 'Treatment room with a daybed and a pink lamp'], ['ES6A5122', 'Reception window on a purple wall']] as [$f, $alt]): ?>
    <figure><img src="/assets/gallery/thumbs/<?= $f ?>.webp" alt="<?= $alt ?>" loading="lazy" width="800" height="533"></figure>
<?php endforeach; ?>
</div></section>

<section class="treat"><div class="nh-wrap">
    <h2>What we help with</h2>
    <ul>
        <li><a href="/depression"><b>Depression</b><span>TMS is FDA-cleared for major depression, often used when medication has not helped enough.</span></a></li>
        <li><a href="/ocd"><b>OCD</b><span>Deep TMS is FDA-cleared for OCD, as an add-on to other treatment.</span></a></li>
        <li><a href="/anxiety"><b>Anxiety</b><span>We look at the full picture first, including anxiety that comes with depression.</span></a></li>
        <li><a href="/ptsd"><b>PTSD</b><span>Care for veterans, military families and first responders, close to the base in Twentynine Palms.</span></a></li>
        <li><a href="/womens-mood"><b>Women's mood</b><span>Support through pregnancy, after birth and around menopause.</span></a></li>
    </ul>
    <p class="fine">TMS is not FDA-cleared for every condition listed here. Your psychiatrist will tell you whether it fits, and what else could help. <a href="/conditions">See all conditions</a></p>
</div></section>

<section class="doc"><div class="nh-wrap">
    <figure data-tilt><img src="/assets/images/dr-keerthy-sunder.webp" width="800" height="708" loading="lazy" alt="Dr. Keerthy Sunder"></figure>
    <div><h2>Dr. Keerthy Sunder leads your care</h2>
    <p>Dr. Sunder is board-certified in psychiatry and addiction medicine, teaches at the UC Riverside School of Medicine and sits on the board of the Society for Brain Mapping &amp; Therapeutics.</p>
    <p>Treatment starts with a psychiatric evaluation and a safety check, so you know whether TMS is right for you before you commit.</p>
    <a class="under" href="/team">Meet the whole team</a></div>
    <div class="films his">
        <button type="button" data-film="xewffol4oOQ" aria-label="Play video: Dr. Sunder shows Sandie Newton how TMS works"><img src="https://i.ytimg.com/vi/xewffol4oOQ/maxresdefault.jpg" alt="" loading="lazy" width="1280" height="720"><span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 4.5v15l12.5-7.5z"/></svg>Dr. Sunder shows Sandie Newton how TMS works</span></button>
        <div>
            <blockquote>“Now is the time to be able to embrace this as another part of the body that needs gentle care.”<cite>Dr. Sunder on the brain, from the interview</cite></blockquote>
            <button type="button" data-film="KxP-eKwR4N8" aria-label="Play video: Dr. Sunder on music and the brain, at Joshua Tree"><img src="https://i.ytimg.com/vi/KxP-eKwR4N8/hq3.jpg" alt="" loading="lazy" width="480" height="360"><span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 4.5v15l12.5-7.5z"/></svg>Music and the brain, at Joshua Tree</span></button>
        </div>
    </div>
</div></section>

<section class="heard"><div class="nh-wrap">
    <h2>Patients, in their own words</h2>
    <div class="films">
    <?php foreach ([['4VAmD4_X-4k', 'A journey back to wellness'], ['E1UtmX2ciOM', 'Finding relief with TMS'], ['-7v6n0t-kgI', 'Hope, restored']] as [$id, $t]): ?>
        <button type="button" data-film="<?= $id ?>" data-tilt aria-label="Play video: <?= $t ?>"><img src="https://i.ytimg.com/vi/<?= $id ?>/hq2.jpg" alt="" loading="lazy" width="480" height="360"><span><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 4.5v15l12.5-7.5z"/></svg><?= $t ?></span></button>
    <?php endforeach; ?>
    </div>
    <p class="fine">These are individual experiences. Results vary from person to person.</p>
</div></section>

<section class="cover"><div class="nh-wrap">
    <div><h2>We check your insurance before you start</h2><p>Send us your plan details. We verify your benefits and handle prior authorization if your plan asks for it.</p><a class="under" href="/insurance-pricing">See plans and pricing</a></div>
    <ul>
    <?php foreach (['medicare.webp' => 'Medicare', 'iehp.png' => 'IEHP', 'tricare.webp' => 'TRICARE', 'triwest.png' => 'TriWest', 'anthem.webp' => 'Anthem', 'blue-california.webp' => 'Blue Shield of California', 'aetna.webp' => 'Aetna', 'cigna.webp' => 'Cigna', 'health-net.png' => 'Health Net'] as $f => $n): ?>
        <li><img src="/images/insurances/<?= $f ?>" alt="<?= $n ?>" loading="lazy"></li>
    <?php endforeach; ?>
    </ul>
</div></section>

<section class="land"><?= $desert ?><div class="nh-wrap">
    <h2>Three clinics across the desert</h2>
    <ul class="places">
        <li><a href="/palm-springs"><b>Palm Springs</b>560 S. Paseo Dorotea, Suite 4-B</a></li>
        <li><a href="/rancho-mirage"><b>Rancho Mirage</b>35400 Bob Hope Dr., Suite 206-B</a></li>
        <li><a href="/twentynine-palms"><b>Twentynine Palms</b>72724 29 Palms Hwy., Suite 107-B</a></li>
    </ul>
</div></section>

<section class="start" id="start"><div class="nh-wrap">
    <div><h2>Start with a conversation</h2>
        <p>Call us, or leave your details and we will call you back.</p>
        <a class="tel" href="tel:760-760-5675">760-760-5675</a>
        <p>Monday to Friday, 9 am to 5 pm</p>
        <p class="fine">In crisis? Call or text 988 any time.</p>
    </div>
    <div class="form"><iframe src="https://api.leadconnectorhq.com/widget/form/A7LynR0MrYIYDzI14jsu" title="Request a callback" loading="lazy"></iframe></div>
</div></section>
</main>
<?php include 'includes/footer.php'; ?>
</body>
</html>
