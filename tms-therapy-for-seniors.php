<?php
$pageUrl = 'https://www.karmatms.com/tms-therapy-for-seniors';
$pageTitle = 'TMS Therapy for Seniors in the Coachella Valley | Karma TMS';
$pageDesc = 'Depression is not a normal part of aging. TMS treats it without new pills or anesthesia, and Medicare may cover it. Call Karma TMS in Palm Springs to learn how.';
$faqs = [
    ['Is TMS safe for older adults?', 'TMS is generally well tolerated by older adults. It involves no medication, no anesthesia and no sedation. Every patient is screened first for metal implants in or near the head, seizure history and other medical issues.'],
    ['Can I have TMS if I have a pacemaker?', 'Often, yes. Pacemakers are generally not a barrier because the TMS coil is applied to the head, not the chest. Our team still reviews every implant before treatment, and metal in or near the head, such as cochlear implants or aneurysm clips, needs closer review.'],
    ['Does TMS affect memory?', 'TMS has not been linked to the memory problems that can follow ECT. Most people go straight back to their usual activities after each session, and many drive themselves home.'],
    ['Does Medicare cover TMS for seniors?', 'Original Medicare Part B covers TMS for major depressive disorder when medical-necessity criteria are met. You typically pay the Part B deductible and then 20% coinsurance, depending on your plan. Our intake team verifies benefits and handles prior authorization.'],
    ['Do I need someone to drive me to TMS appointments?', 'No. TMS does not use anesthesia or sedation, so most patients drive themselves. A spouse, family member or caregiver is welcome to drive or come along if that is easier.'],
    ['Can I keep taking my other medications during TMS?', 'Usually, yes. TMS can be given alongside most medications. Tell us everything you take, because a few medications affect seizure risk and need review.'],
];
$schema = [
    '@context' => 'https://schema.org',
    '@graph' => [
        [
            '@type' => 'MedicalWebPage',
            '@id' => $pageUrl . '#webpage',
            'url' => $pageUrl,
            'name' => $pageTitle,
            'description' => $pageDesc,
            'inLanguage' => 'en-US',
            'about' => [
                ['@type' => 'MedicalCondition', 'name' => 'Late-life depression'],
                ['@type' => 'MedicalTherapy', 'name' => 'Transcranial magnetic stimulation (TMS)'],
            ],
            'publisher' => ['@id' => 'https://www.karmatms.com/#organization'],
            'lastReviewed' => '2026-12-03',
            'reviewedBy' => ['@type' => 'Person', 'name' => 'Dr. Keerthy Sunder', 'honorificSuffix' => 'MD', 'jobTitle' => 'Double Board-Certified Psychiatrist', 'url' => 'https://www.karmatms.com/about'],
        ],
        [
            '@type' => 'MedicalBusiness',
            '@id' => 'https://www.karmatms.com/#organization',
            'name' => 'Karma TMS PC',
            'url' => 'https://www.karmatms.com/',
            'telephone' => '+1-760-760-5675',
            'email' => '<!--email_off-->contact@karmatms.com<!--/email_off-->',
            'address' => ['@type' => 'PostalAddress', 'streetAddress' => '560 S. Paseo Dorotea, Suite 4-B', 'addressLocality' => 'Palm Springs', 'addressRegion' => 'CA', 'postalCode' => '92264', 'addressCountry' => 'US'],
        ],
        [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => 'https://www.karmatms.com/'],
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Conditions', 'item' => 'https://www.karmatms.com/conditions'],
                ['@type' => 'ListItem', 'position' => 3, 'name' => 'TMS Therapy for Seniors', 'item' => $pageUrl],
            ],
        ],
        [
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn($f) => ['@type' => 'Question', 'name' => $f[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f[1]]], $faqs),
        ],
    ],
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?></title>
    <meta name="description" content="<?= $pageDesc ?>">
    <meta name="keywords" content="tms therapy for seniors, tms for older adults, late-life depression treatment coachella valley, depression in older adults palm springs, medicare tms">
    <link rel="canonical" href="<?= $pageUrl ?>">
    <meta property="og:title" content="TMS Therapy for Seniors | Karma TMS">
    <meta property="og:description" content="<?= $pageDesc ?>">
    <meta property="og:image" content="https://www.karmatms.com/assets/images/og-karma-tms-clinic.jpg">
    <meta property="og:type" content="article">
    <meta property="og:url" content="<?= $pageUrl ?>">
    <meta property="og:site_name" content="Karma TMS">
    <meta name="twitter:card" content="summary_large_image">
    <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
    <script type="application/ld+json">{"@context": "https://schema.org", "@type": "BlogPosting", "headline": "TMS Therapy for Seniors and Older Adults", "description": "Depression is not a normal part of aging. How TMS treats it without new pills or anesthesia, safety checks for older adults, and Medicare.", "inLanguage": "en-US", "datePublished": "2026-12-03", "dateModified": "2026-12-03", "mainEntityOfPage": "https://www.karmatms.com/tms-therapy-for-seniors", "image": "https://www.karmatms.com/assets/images/img-40bc88067423.jpg", "author": {"@type": "Organization", "name": "Karma TMS", "url": "https://www.karmatms.com/"}, "publisher": {"@id": "https://www.karmatms.com/#organization"}, "reviewedBy": {"@type": "Person", "name": "Dr. Keerthy Sunder", "honorificSuffix": "MD", "jobTitle": "Double Board-Certified Psychiatrist", "url": "https://www.karmatms.com/about"}}</script>
    <?php include 'includes/header-links.php'; ?>

    <style>
        html {
            scroll-behavior: smooth;
        }

        .sticky-toc {
            position: sticky;
            top: 120px;
        }

        .toc-button {
            display: block;
            width: 100%;
            text-align: left;
            padding: 0.5rem 0.75rem;
            border-radius: 0.375rem;
            font-size: 0.875rem;
            transition: all 0.2s;
            color: #374151;
            background: transparent;
            border: none;
            cursor: pointer;
        }

        .toc-button:hover {
            background-color: rgba(87, 38, 112, 0.1);
            color: #572670;
        }

        .toc-button.active {
            background-color: #572670;
            color: white;
            font-weight: 500;
        }

        /* Accordion Styles */
        .accordion-item {
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            margin-bottom: 0.5rem;
        }

        .accordion-item[data-state="open"] {
            border-color: #572670;
        }

        .accordion-trigger {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1.25rem;
            font-weight: 700;
            font-size: 1rem;
            text-align: left;
            background: none;
            border: none;
            cursor: pointer;
            color: #1f2937;
        }

        .accordion-trigger:hover {
            color: #572670;
        }

        .accordion-content {
            max-height: 0;
            opacity: 0;
            overflow: hidden;
            transition: max-height 0.3s ease-out, opacity 0.3s ease-out;
        }

        .accordion-item[data-state="open"] .accordion-content {
            opacity: 1;
        }

        .accordion-inner {
            padding: 0 1.25rem 1.25rem 1.25rem;
            color: #374151;
        }
        
        .accordion-header {
            font-size: 1.05rem;
        }

        .accordion-icon {
            transition: transform 0.3s ease;
        }

        .accordion-item[data-state="open"] .accordion-icon {
            transform: rotate(180deg);
        }

        /* Proportional prose styles */
        .prose p {
            margin-bottom: 1.5rem;
            line-height: 1.75;
        }
        .prose ul {
            margin-bottom: 1.5rem;
            padding-left: 1.5rem;
            list-style-type: disc;
        }
        .prose li {
            margin-bottom: 0.5rem;
        }
        .prose table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
        }
        .prose th, .prose td {
            border: 1px solid #e5e7eb;
            padding: 0.75rem;
            text-align: left;
        }
        .prose th {
            background-color: #f9fafb;
            font-weight: 600;
            color: #572670;
        }

        a {
            text-decoration: none;
        }

        /* Hero Gradient Fix */
        .bg-hero-gradient {
            background: linear-gradient(135deg, #572670 0%, #7B3FA0 100%);
        }
        
        .bg-white-10 {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .backdrop-blur-sm {
            backdrop-filter: blur(4px);
            -webkit-backdrop-filter: blur(4px);
        }

        /* Custom Grid Fixes */
        @media (min-width: 1024px) {
            .lg\:grid-cols-4 {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
            .lg\:col-span-1 {
                grid-column: span 1 / span 1;
            }
            .lg\:col-span-3 {
                grid-column: span 3 / span 3;
            }
        }
        
        /* Utility missing fixes */
        .border-l-4 {
            border-left-width: 4px;
        }
        
        .rounded-r-xl {
            border-top-right-radius: 0.75rem;
            border-bottom-right-radius: 0.75rem;
        }

        .bg-blue-50 { background-color: #eff6ff; }
        .border-blue-200 { border-color: #bfdbfe; }
        .text-blue-900 { color: #1e3a8a; }
        .text-blue-600 { color: #2563eb; }

        .border-purple-500 { border-color: #a855f7; }
        .text-purple-500 { color: #a855f7; }

        .bg-amber-50 { background-color: #fffbeb; }
        .border-amber-200 { border-color: #fde68a; }
        .text-amber-900 { color: #78350f; }
        
        .bg-green-50 { background-color: #f0fdf4; }
        .border-green-100 { border-color: #dcfce7; }
        .text-green-600 { color: #16a34a; }

        .bg-purple-50 { background-color: #faf5ff; }
        .border-purple-100 { border-color: #f3e8ff; }

        .shadow-sm {
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        }
        
        .shadow-md {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        
        /* Explicit Utility Overrides */
        .border {
            border-width: 1px !important;
            border-style: solid !important;
        }
        .border-2 {
            border-width: 2px !important;
            border-style: solid !important;
        }
        .border-primary {
            border-color: #572670 !important;
        }
        .bg-primary {
            background-color: #572670 !important;
        }
        .text-primary {
            color: #572670 !important;
        }
        .rounded-xl {
            border-radius: 0.75rem !important;
        }
        .rounded-full {
            border-radius: 9999px !important;
        }
        .border-gray-200 {
            border-color: #e5e7eb !important;
        }
        .text-gray-900 {
            color: #111827 !important;
        }
        .gap-6 {
            gap: 1.5rem !important;
        }
    </style>
</head>

<body>
    <?php include 'includes/header.php'; ?>

    <!-- Breadcrumb -->
    <div class="bg-gray-50 border-b relative z-10" style="margin-top: 55px;">
        <div class="container mx-auto px-4 py-3">
            <nav class="flex items-center text-xs text-gray-500" aria-label="Breadcrumb">
                <a href="/" class="hover:text-purple-500 transition-colors">Home</a>
                <i data-lucide="chevron-right" class="w-4 h-4 mx-2"></i>
                <a href="/conditions" class="hover:text-purple-500 transition-colors">Conditions</a>
                <i data-lucide="chevron-right" class="w-4 h-4 mx-2"></i>
                <span class="text-gray-900 font-medium">TMS Therapy for Seniors</span>
            </nav>
        </div>
    </div>

    <!-- Hero Section -->
    <section class="relative bg-hero-gradient text-white py-20 overflow-hidden">
        <div class="absolute inset-0 bg-black/20"></div>
        <div class="container mx-auto px-4 relative z-10">
            <div class="max-w-4xl mx-auto text-center">
                <div class="flex flex-wrap justify-center gap-4 mb-6 text-sm">
                    <span class="flex items-center gap-1 bg-white-10 px-4 py-1.5 rounded-full backdrop-blur-sm">
                        <i data-lucide="calendar" class="w-4 h-4"></i>
                        December 3, 2026
                    </span>
                    <span class="flex items-center gap-1 bg-white-10 px-4 py-1.5 rounded-full backdrop-blur-sm">
                        <i data-lucide="clock" class="w-4 h-4"></i>
                        7 min read
                    </span>
                    <span class="flex items-center gap-1 bg-white-10 px-4 py-1.5 rounded-full backdrop-blur-sm">
                        <i data-lucide="user" class="w-4 h-4"></i>
                        Karma TMS Team
                    </span>
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 leading-tight">
                    TMS Therapy for Seniors in the Coachella Valley
                </h1>
                <p class="text-lg mb-6" style="color: rgba(255, 255, 255, 0.92);">Written by Karma TMS Team · Medically reviewed by <a href="/about" style="color: #ffffff; text-decoration: underline;">Dr. Keerthy Sunder, MD</a> · Updated Dec 3, 2026</p>
                <p class="text-xl md:text-2xl text-white/90 mb-8 max-w-3xl mx-auto">
                    Depression later in life is common, and it is treatable. TMS adds no new medication and needs no anesthesia, and Medicare covers it when criteria are met.
                </p>
                <div class="flex flex-wrap justify-center gap-4">
                    <a href="tel:760-760-5675" class="btn bg-white hover:bg-gray-100 font-bold px-8 py-3 text-lg" style="color: #572670 !important;">
                        Call 760-760-5675
                    </a>
                    <a href="/contact-us" class="btn border-2 border-white text-white hover:bg-white/10 font-bold px-8 py-3 text-lg">
                        Request a consult
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-20">
        <div class="grid lg:grid-cols-4 gap-8">
            <!-- Table of Contents - Sticky Sidebar -->
            <aside class="lg:col-span-1">
                <div class="sticky-toc lg:sticky lg:top-32">
                    <div class="bg-white rounded-2xl border border-gray-800 shadow-none overflow-hidden p-6">
                        <h2 class="font-bold text-xl mb-6 text-[#572670]">Table of Contents</h2>
                        <nav class="space-y-4" id="toc-nav">
                            <button class="toc-button text-gray-600 hover:text-[#572670] transition-colors text-left w-full font-medium" onclick="scrollToSection('intro')">Not a Normal Part of Aging</button>
                            <button class="toc-button text-gray-600 hover:text-[#572670] transition-colors text-left w-full font-medium" onclick="scrollToSection('medication')">Medication Later in Life</button>
                            <button class="toc-button text-gray-600 hover:text-[#572670] transition-colors text-left w-full font-medium" onclick="scrollToSection('how-tms-differs')">How TMS Is Different</button>
                            <button class="toc-button text-gray-600 hover:text-[#572670] transition-colors text-left w-full font-medium" onclick="scrollToSection('safety')">Safety Screening</button>
                            <button class="toc-button text-gray-600 hover:text-[#572670] transition-colors text-left w-full font-medium" onclick="scrollToSection('tms-vs-ect')">TMS or ECT?</button>
                            <button class="toc-button text-gray-600 hover:text-[#572670] transition-colors text-left w-full font-medium" onclick="scrollToSection('medicare')">Medicare Coverage</button>
                            <button class="toc-button text-gray-600 hover:text-[#572670] transition-colors text-left w-full font-medium" onclick="scrollToSection('practical')">Planning Your Course</button>
                            <button class="toc-button text-gray-600 hover:text-[#572670] transition-colors text-left w-full font-medium" onclick="scrollToSection('faq-seniors')">FAQs</button>
                        </nav>
                        <div class="mt-8 pt-4">
                            <a href="/contact-us" class="block w-full text-center py-3 rounded-lg bg-[#572670] text-white font-bold hover:bg-[#451d59] transition-colors">
                                Request a Consult
                            </a>
                        </div>
                    </div>
                </div>
            </aside>

            <!-- Article Content -->
            <article class="lg:col-span-3 prose prose-lg max-w-none text-gray-700">
                <!-- Introduction -->
                <div class="mb-12" id="intro">
                    <h2 class="text-3xl font-bold text-primary mb-6">Depression Is Not a Normal Part of Aging</h2>
                    <p class="text-xl leading-relaxed text-gray-700">
                        Feeling low for weeks, losing interest in things you used to enjoy, sleeping badly, pulling away from friends. These are not just signs of getting older. They can be symptoms of depression, and depression in later life is common and treatable.
                    </p>
                    <p class="text-gray-700">
                        In older adults it often looks different. It may show up as tiredness, aches, irritability, trouble concentrating or memory complaints rather than sadness. It can follow the loss of a spouse, a move, retirement or a new health problem. It can also arrive with no clear cause at all.
                    </p>
                    <p class="text-gray-700">
                        If this sounds familiar, a proper evaluation is worth your time. You can read more about <a href="/depression" class="text-primary hover:underline">depression and how we treat it</a>.
                    </p>
                </div>

                <!-- Section: Medication -->
                <section id="medication" class="mb-12 scroll-target">
                    <h2 class="text-3xl font-bold text-primary mb-6">Why Antidepressants Can Be Harder Later in Life</h2>
                    <p class="mb-4">
                        Antidepressants help many people and remain a first-line treatment. For older adults, though, they can bring extra challenges:
                    </p>
                    <ul class="list-disc pl-6 space-y-2 text-gray-700 mb-6">
                        <li><strong>More prescriptions.</strong> Many people over 65 already take medicine for blood pressure, the heart, diabetes or pain. Each new drug raises the chance of an interaction.</li>
                        <li><strong>Side effects that matter more.</strong> Dizziness, drowsiness, low sodium and unsteadiness can raise the risk of a fall.</li>
                        <li><strong>Greater sensitivity.</strong> The body often processes drugs more slowly with age, so doses start low and rise slowly. That can mean a long wait to feel better.</li>
                        <li><strong>Several tries.</strong> It is common to go through more than one medication before finding one that helps.</li>
                    </ul>
                    <p class="mb-6">
                        Our <a href="/medication-management" class="text-primary hover:underline">psychiatric medication management</a> looks at everything you take, not just your antidepressant.
                    </p>
                </section>

                <!-- Section: How TMS differs -->
                <section id="how-tms-differs" class="mb-12 scroll-target">
                    <h2 class="text-3xl font-bold text-primary mb-6">How TMS Is Different</h2>
                    <p class="mb-4">
                        <a href="/tms-therapy" class="text-primary hover:underline">Transcranial magnetic stimulation (TMS)</a> uses a magnetic coil placed against the scalp to stimulate the parts of the brain involved in mood. It is FDA-cleared for major depressive disorder in adults.
                    </p>
                    <ul class="list-disc pl-6 space-y-2 text-gray-700 mb-6">
                        <li><strong>No systemic medication.</strong> Nothing travels through your bloodstream, so TMS doesn't interact with your other prescriptions.</li>
                        <li><strong>No anesthesia or sedation.</strong> You are awake and seated the whole time.</li>
                        <li><strong>You can drive yourself.</strong> Most people go straight back to their day.</li>
                        <li><strong>No reported memory effects</strong> like those linked to ECT.</li>
                    </ul>
                    <p class="mb-4">
                        The most common side effects are scalp discomfort and headache, mostly in the first sessions, and they usually ease as treatment goes on. Our page on <a href="/tms-therapy-side-effects" class="text-primary hover:underline">TMS therapy side effects</a> has the full list.
                    </p>
                    <p class="mb-6">
                        TMS can be given alongside your current medication, so you don't have to stop what is already helping. And despite what some people assume, <a href="/is-tms-shock-therapy" class="text-primary hover:underline">TMS is not shock therapy</a>.
                    </p>
                </section>

                <!-- Section: Safety -->
                <section id="safety" class="mb-12 scroll-target">
                    <h2 class="text-3xl font-bold text-primary mb-6">Safety Screening for Older Adults</h2>
                    <p class="mb-4">
                        Our team screens every patient before treatment. For older adults, we look closely at implants and medical history:
                    </p>
                    <ul class="list-disc pl-6 space-y-2 text-gray-700 mb-6">
                        <li><strong>Pacemakers and implanted heart devices</strong> are generally not a barrier, because the coil sits on the head, well away from the chest. We still want to know about them.</li>
                        <li><strong>Metal in or near the head</strong> needs review. That includes cochlear implants, aneurysm clips, some stents or coils in the head or neck, and deep brain stimulators.</li>
                        <li><strong>Seizure history</strong>, past stroke and other neurological conditions need a careful look, along with medicines that can lower the seizure threshold.</li>
                        <li><strong>Dental fillings and crowns</strong> are generally fine.</li>
                    </ul>
                    <p class="mb-6">
                        Bring a list of your implants and medications to your first visit, plus any device cards. Some patients also have <a href="/brain-mapping" class="text-primary hover:underline">qEEG brain mapping</a>, which helps us personalize treatment.
                    </p>
                </section>

                <!-- Section: TMS vs ECT -->
                <section id="tms-vs-ect" class="mb-12 scroll-target">
                    <h2 class="text-3xl font-bold text-primary mb-6">TMS or ECT for Severe Depression?</h2>
                    <p class="mb-4">
                        Electroconvulsive therapy (ECT) is still one of the most effective treatments for very severe depression. That is especially true for depression with psychotic features, or when someone has stopped eating and drinking. It needs anesthesia and can cause short-term memory problems.
                    </p>
                    <table>
                        <thead>
                            <tr><th></th><th>TMS</th><th>ECT</th></tr>
                        </thead>
                        <tbody>
                            <tr><td>Anesthesia</td><td>No</td><td>Yes</td></tr>
                            <tr><td>Drive yourself home</td><td>Yes</td><td>No, someone must drive you</td></tr>
                            <tr><td>Memory effects</td><td>Not reported</td><td>Short-term memory loss can occur</td></tr>
                            <tr><td>Often used for</td><td>Depression that hasn't responded to medication</td><td>Very severe or psychotic depression</td></tr>
                        </tbody>
                    </table>
                    <p class="mb-6">
                        TMS is often a good fit for people whose depression hasn't responded to medication but who don't need hospital-level care. If your depression is severe or includes psychotic symptoms, we will talk openly about whether ECT is the safer choice and point you toward it.
                    </p>
                </section>

                <!-- Section: Medicare -->
                <section id="medicare" class="mb-12 scroll-target">
                    <h2 class="text-3xl font-bold text-primary mb-6">Does Medicare Cover TMS for Seniors?</h2>
                    <p class="mb-4">
                        Yes. Original Medicare Part B covers TMS for major depressive disorder when medical-necessity criteria are met. Those usually include past antidepressant trials and a trial of psychotherapy.
                    </p>
                    <p class="mb-6">
                        You typically pay the Part B deductible and then 20% coinsurance, and a Medigap plan may cover part of that. Medicare Advantage plans usually require prior authorization. Our intake team verifies your benefits and handles the paperwork. For the details, read <a href="/does-medicare-cover-tms-therapy" class="text-primary hover:underline">Does Medicare cover TMS therapy?</a>
                    </p>
                </section>

                <!-- Section: Practical -->
                <section id="practical" class="mb-12 scroll-target">
                    <h2 class="text-3xl font-bold text-primary mb-6">Planning Your Course in Palm Springs, Rancho Mirage and Palm Desert</h2>
                    <p class="mb-4">
                        A standard TMS course is daily: five days a week, about 20 to 40 minutes a session, for roughly six weeks, around 36 sessions in all. It helps to plan for that before you start.
                    </p>
                    <img src="/assets/images/img-40bc88067423.jpg"
                        alt="Palm-lined street in Palm Springs with the San Jacinto Mountains behind, near the Karma TMS clinic"
                        width="1600" height="1143" loading="lazy"
                        class="w-full h-auto object-cover rounded-xl mb-6 shadow-md">
                    <ul class="list-disc pl-6 space-y-2 text-gray-700 mb-6">
                        <li><strong>Pick the closer office.</strong> We have clinics in <a href="/palm-springs" class="text-primary hover:underline">Palm Springs</a> on S. Paseo Dorotea and in <a href="/rancho-mirage" class="text-primary hover:underline">Rancho Mirage</a> on Bob Hope Drive, the nearest office for many Palm Desert residents. High desert patients can use our Twentynine Palms office on 29 Palms Highway.</li>
                        <li><strong>Keep a regular time.</strong> We are open Monday to Friday, 9 AM to 5 PM. A fixed slot makes the routine easier.</li>
                        <li><strong>Driving.</strong> Most patients drive themselves. A spouse, family member or caregiver is welcome to drive or come along, but it isn't required.</li>
                        <li><strong>Hearing aids.</strong> You take them out during sessions and wear earplugs, because the coil makes a loud clicking sound.</li>
                        <li><strong>Seasonal residents.</strong> If you split the year between the desert and somewhere else, plan the six weeks for a stretch when you will be here.</li>
                    </ul>
                </section>

                <!-- Crisis note -->
                <div class="bg-amber-50 border-l-4 border-amber-200 p-6 rounded-r-xl mb-12">
                    <h3 class="font-bold text-amber-900 mb-2">If you are thinking about suicide</h3>
                    <p class="text-amber-900">
                        Call or text <a href="tel:988" class="font-bold underline">988</a> to reach the 988 Suicide &amp; Crisis Lifeline, any time, day or night. In an emergency, call 911. Older men have some of the highest suicide rates in the US, so take any talk of not wanting to live seriously, including your own.
                    </p>
                </div>

                <!-- FAQ Section -->
                <section class="mb-12 scroll-target" id="faq-seniors">
                    <h2 class="text-3xl font-bold text-primary mb-8">
                        Frequently Asked Questions (FAQs)
                    </h2>

                    <div class="space-y-4">
<?php foreach ($faqs as $faq): ?>
                        <div class="accordion-item" data-state="closed">
                            <button class="accordion-trigger" onclick="toggleBlogFAQ(this)">
                                <span><?= htmlspecialchars($faq[0]) ?></span>
                                <i data-lucide="chevron-down" class="accordion-icon w-5 h-5"></i>
                            </button>
                            <div class="accordion-content">
                                <div class="accordion-inner">
                                    <?= htmlspecialchars($faq[1]) ?>
                                </div>
                            </div>
                        </div>
<?php endforeach; ?>
                    </div>
                </section>

                <!-- Sources -->
                <section class="mb-12" id="sources">
                    <h2 class="text-2xl font-bold text-primary mb-4">Sources</h2>
                    <ul class="text-gray-700" style="list-style: disc; padding-left: 1.25rem; line-height: 1.9;">
                        <li><a href="https://www.nimh.nih.gov/health/topics/brain-stimulation-therapies/brain-stimulation-therapies" rel="noopener" target="_blank" class="text-primary hover:underline">National Institute of Mental Health: Brain Stimulation Therapies</a></li>
                        <li><a href="https://my.clevelandclinic.org/health/treatments/17827-transcranial-magnetic-stimulation-tms" rel="noopener" target="_blank" class="text-primary hover:underline">Cleveland Clinic: Transcranial Magnetic Stimulation (TMS)</a></li>
                        <li><a href="https://www.nimh.nih.gov/health/topics/older-adults-and-mental-health" rel="noopener" target="_blank" class="text-primary hover:underline">National Institute of Mental Health: Older Adults and Mental Health</a></li>
                        <li><a href="https://medlineplus.gov/olderadultmentalhealth.html" rel="noopener" target="_blank" class="text-primary hover:underline">MedlinePlus: Older Adult Mental Health</a></li>
                    </ul>
                </section>

                <!-- CTA Section -->
                <div class="bg-gradient-to-br from-[#572670] to-[#7B3FA0] rounded-xl text-white p-8 text-center mb-12 shadow-lg" style="background-color: #572670">
                    <h2 class="text-2xl md:text-3xl font-bold mb-4">
                        Talk with us about TMS
                    </h2>
                    <p class="text-lg mb-8 text-white/90 max-w-2xl mx-auto">
                        Call Monday to Friday, 9 AM to 5 PM. We'll answer your questions, check your Medicare benefits and book an evaluation at the office closest to you.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4 justify-center">
                        <a href="tel:760-760-5675" class="btn bg-white hover:bg-gray-100 font-semibold px-8 py-3" style="color: #572670 !important;">
                            Call 760-760-5675
                        </a>
                        <a href="/contact-us" class="btn border-2 border-white text-white hover:bg-white/10 font-semibold px-8 py-3">
                            Request a consult
                        </a>
                    </div>
                </div>
            </article>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>

    <script>
        function scrollToSection(id) {
            const element = document.getElementById(id);
            if (element) {
                const offset = 120; // Adjust based on sticky header height
                const bodyRect = document.body.getBoundingClientRect().top;
                const elementRect = element.getBoundingClientRect().top;
                const elementPosition = elementRect - bodyRect;
                const offsetPosition = elementPosition - offset;

                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });

                // Set active state on click
                const navButtons = document.querySelectorAll('.toc-button');
                navButtons.forEach(button => {
                    button.classList.remove('active');
                    if (button.getAttribute('onclick').includes(id)) {
                        button.classList.add('active');
                    }
                });
            }
        }

        // FAQ Toggle Logic
        function toggleBlogFAQ(button) {
            const item = button.parentElement;
            const content = item.querySelector('.accordion-content');
            const isOpen = item.getAttribute('data-state') === 'open';
            
            // Close all other items
            document.querySelectorAll('.accordion-item').forEach(otherItem => {
                if (otherItem !== item) {
                    otherItem.setAttribute('data-state', 'closed');
                    otherItem.querySelector('.accordion-content').style.maxHeight = '0px';
                }
            });

            // Toggle current item
            if (isOpen) {
                item.setAttribute('data-state', 'closed');
                content.style.maxHeight = '0px';
            } else {
                item.setAttribute('data-state', 'open');
                content.style.maxHeight = content.scrollHeight + 'px';
            }
        }
    </script>
<script src="https://mykohi.com/site-capture.js" data-token="cmwmlsrvh0025ojgq41oy90zb" data-forms="direct" data-cc="1" async></script><!-- bp-site-capture -->
</body>
</html>
