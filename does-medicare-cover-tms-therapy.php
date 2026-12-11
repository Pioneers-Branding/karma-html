<?php
$pageUrl = 'https://www.karmatms.com/does-medicare-cover-tms-therapy';
$pageTitle = 'Does Medicare Cover TMS Therapy? Palm Springs | Karma TMS';
$pageDesc = 'Yes, Medicare Part B covers TMS for depression when criteria are met. Learn what you may pay and how Karma TMS in Palm Springs checks your benefits. Call today.';
$faqs = [
    ['Does Medicare Part B cover TMS therapy?', 'Yes. Original Medicare covers TMS for major depressive disorder under Part B when the criteria in your regional Local Coverage Determination are met, such as antidepressant trials that did not help or were not tolerated and an adequate trial of psychotherapy.'],
    ['How much does TMS cost with Medicare?', 'With Original Medicare you typically pay the Part B deductible and then 20% coinsurance on each session. A Medigap plan may cover part of that. Your exact cost depends on your plan, and our intake team can check it for you before you start.'],
    ['Do Medicare Advantage plans cover TMS?', 'Usually, yes, because Medicare Advantage plans must cover what Original Medicare covers. Most require prior authorization and have their own provider networks and copays, so your benefits should be checked before your first session.'],
    ['Does Medicare cover TMS for anxiety or PTSD?', 'Usually not. TMS for PTSD and generalized anxiety disorder is an off-label use, and Medicare coverage is tied to major depressive disorder. If you have depression with anxiety symptoms, the depression itself may still qualify.'],
    ['What CPT codes are used for TMS therapy?', 'TMS is billed with CPT codes 90867, 90868 and 90869. If you call your plan to ask about coverage, give them these codes so they can look up the right benefit.'],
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
                ['@type' => 'MedicalTherapy', 'name' => 'Transcranial magnetic stimulation (TMS)'],
                ['@type' => 'MedicalCondition', 'name' => 'Major depressive disorder'],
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
                ['@type' => 'ListItem', 'position' => 2, 'name' => 'Blog', 'item' => 'https://www.karmatms.com/blog'],
                ['@type' => 'ListItem', 'position' => 3, 'name' => 'Does Medicare Cover TMS Therapy?', 'item' => $pageUrl],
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
    <meta name="keywords" content="does medicare cover tms therapy, medicare tms coverage, tms medicare palm springs, medicare part b tms, medicare advantage tms">
    <link rel="canonical" href="<?= $pageUrl ?>">
    <meta property="og:title" content="Does Medicare Cover TMS Therapy? | Karma TMS">
    <meta property="og:description" content="<?= $pageDesc ?>">
    <meta property="og:image" content="https://www.karmatms.com/assets/images/og-karma-tms-clinic.jpg">
    <meta property="og:type" content="article">
    <meta property="og:url" content="<?= $pageUrl ?>">
    <meta property="og:site_name" content="Karma TMS">
    <meta name="twitter:card" content="summary_large_image">
    <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?></script>
    <script type="application/ld+json">{"@context": "https://schema.org", "@type": "BlogPosting", "headline": "Does Medicare Cover TMS Therapy?", "description": "Medicare Part B covers TMS for depression when criteria are met. What you may pay, what Medicare Advantage needs, and how we check your benefits.", "inLanguage": "en-US", "datePublished": "2026-12-03", "dateModified": "2026-12-03", "mainEntityOfPage": "https://www.karmatms.com/does-medicare-cover-tms-therapy", "image": "https://www.karmatms.com/images/blog/is-tms-therapy-covered-by-insurance-intro.png", "author": {"@type": "Organization", "name": "Karma TMS", "url": "https://www.karmatms.com/"}, "publisher": {"@id": "https://www.karmatms.com/#organization"}, "reviewedBy": {"@type": "Person", "name": "Dr. Keerthy Sunder", "honorificSuffix": "MD", "jobTitle": "Double Board-Certified Psychiatrist", "url": "https://www.karmatms.com/about"}}</script>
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
                <a href="/blog" class="hover:text-purple-500 transition-colors">Blog</a>
                <i data-lucide="chevron-right" class="w-4 h-4 mx-2"></i>
                <span class="text-gray-900 font-medium">Does Medicare Cover TMS Therapy?</span>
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
                        6 min read
                    </span>
                    <span class="flex items-center gap-1 bg-white-10 px-4 py-1.5 rounded-full backdrop-blur-sm">
                        <i data-lucide="user" class="w-4 h-4"></i>
                        Karma TMS Team
                    </span>
                </div>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 leading-tight">
                    Does Medicare Cover TMS Therapy?
                </h1>
                <p class="text-lg mb-6" style="color: rgba(255, 255, 255, 0.92);">Written by Karma TMS Team · Medically reviewed by <a href="/about" style="color: #ffffff; text-decoration: underline;">Dr. Keerthy Sunder, MD</a> · Updated Dec 3, 2026</p>
                <p class="text-xl md:text-2xl text-white/90 mb-8 max-w-3xl mx-auto">
                    Yes, for depression that hasn't improved with standard treatment. Here is what Medicare looks for, what you can expect to pay, and how our team in Palm Springs checks your benefits.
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
                            <button class="toc-button text-gray-600 hover:text-[#572670] transition-colors text-left w-full font-medium" onclick="scrollToSection('intro')">The Short Answer</button>
                            <button class="toc-button text-gray-600 hover:text-[#572670] transition-colors text-left w-full font-medium" onclick="scrollToSection('criteria')">Who Qualifies</button>
                            <button class="toc-button text-gray-600 hover:text-[#572670] transition-colors text-left w-full font-medium" onclick="scrollToSection('costs')">What You Pay</button>
                            <button class="toc-button text-gray-600 hover:text-[#572670] transition-colors text-left w-full font-medium" onclick="scrollToSection('advantage')">Medicare Advantage</button>
                            <button class="toc-button text-gray-600 hover:text-[#572670] transition-colors text-left w-full font-medium" onclick="scrollToSection('medi-medi')">Medicare + Medi-Cal</button>
                            <button class="toc-button text-gray-600 hover:text-[#572670] transition-colors text-left w-full font-medium" onclick="scrollToSection('not-covered')">What Isn't Covered</button>
                            <button class="toc-button text-gray-600 hover:text-[#572670] transition-colors text-left w-full font-medium" onclick="scrollToSection('how-we-help')">How We Help</button>
                            <button class="toc-button text-gray-600 hover:text-[#572670] transition-colors text-left w-full font-medium" onclick="scrollToSection('faq-medicare')">FAQs</button>
                        </nav>
                        <div class="mt-8 pt-4">
                            <a href="/contact-us" class="block w-full text-center py-3 rounded-lg bg-[#572670] text-white font-bold hover:bg-[#451d59] transition-colors">
                                Check My Medicare Benefits
                            </a>
                        </div>
                    </div>
                </div>
            </aside>

            <!-- Article Content -->
            <article class="lg:col-span-3 prose prose-lg max-w-none text-gray-700">
                <!-- Introduction -->
                <div class="mb-12" id="intro">
                    <p class="text-xl leading-relaxed text-gray-700">
                        If you have Medicare and <a href="/depression" class="text-primary hover:underline">depression</a> that hasn't lifted with medication, you may be wondering whether TMS is something you can afford. <strong>The short answer is yes.</strong>
                    </p>
                    <p class="text-gray-700">
                        Original Medicare covers transcranial magnetic stimulation (TMS) for major depressive disorder under Part B. To qualify, your records need to meet the medical-necessity criteria in the Local Coverage Determination for your region.
                    </p>
                    <p class="text-gray-700">
                        A Local Coverage Determination is the rulebook a regional Medicare contractor uses to decide when a treatment is reasonable and necessary. For TMS, those rules look at your diagnosis, the treatments you have already tried, and whether TMS is safe for you.
                    </p>
                    <p class="text-gray-700">
                        TMS is FDA-cleared for major depressive disorder in adults. A magnetic coil placed against the scalp stimulates the areas of the brain involved in mood. You stay awake, there is no anesthesia, and you can drive yourself home. Our <a href="/tms-therapy" class="text-primary hover:underline">TMS therapy page</a> explains how a session works.
                    </p>
                    <img src="/assets/images/img-0ab12df02fae.webp"
                        alt="Exterior of the Karma TMS clinic building where Medicare patients receive TMS therapy"
                        width="1600" height="1200" loading="lazy"
                        class="w-full h-auto object-cover rounded-xl mt-4 shadow-md">
                </div>

                <!-- Section: Criteria -->
                <section id="criteria" class="mb-12 scroll-target">
                    <h2 class="text-3xl font-bold text-primary mb-6">What Medicare Usually Requires for TMS</h2>
                    <p class="mb-6">
                        Each regional policy is worded a little differently, but the criteria tend to look like this:
                    </p>
                    <ul class="list-disc pl-6 space-y-2 text-gray-700 mb-6">
                        <li><strong>A confirmed diagnosis</strong> of major depressive disorder, usually severe, documented by a clinician with a standard rating scale.</li>
                        <li><strong>Antidepressants that didn't work</strong> or that you couldn't tolerate. Policies typically ask for trials of more than one medication at an adequate dose and for an adequate length of time.</li>
                        <li><strong>An adequate trial of psychotherapy</strong>, such as cognitive behavioral therapy, that didn't bring enough relief.</li>
                        <li><strong>No contraindications.</strong> These include non-removable metal in or near the head, such as aneurysm clips or cochlear implants, and a history or high risk of seizures.</li>
                        <li><strong>Treatment by or under a physician</strong>, usually a psychiatrist, who orders and oversees the course.</li>
                    </ul>
                    <p class="mb-6">
                        Not sure your history fits? Our guide on <a href="/who-is-a-good-candidate-for-tms-therapy" class="text-primary hover:underline">who is a good candidate for TMS therapy</a> goes through it in more detail. Many people who qualify have what doctors call <a href="/tms-therapy-for-treatment-resistant-depression" class="text-primary hover:underline">treatment-resistant depression</a>.
                    </p>
                    <div class="bg-blue-50 border-l-4 border-blue-200 p-6 rounded-r-xl mb-6">
                        <h3 class="font-bold text-blue-900 mb-2">Key Takeaway</h3>
                        <p class="text-blue-900">
                            Medicare covers TMS when your medical record shows it is needed. Clear records of the medications and therapy you have already tried are what get a course approved.
                        </p>
                    </div>
                </section>

                <!-- Section: Costs -->
                <section id="costs" class="mb-12 scroll-target">
                    <h2 class="text-3xl font-bold text-primary mb-6">What You Pay With Original Medicare</h2>
                    <p class="mb-4">
                        TMS is billed as an outpatient service under Part B with CPT codes <strong>90867, 90868 and 90869</strong>. These cover the first session with motor threshold mapping, each treatment session after that, and any later re-mapping.
                    </p>
                    <p class="mb-4">With Original Medicare, you typically pay:</p>
                    <ul class="list-disc pl-6 space-y-2 text-gray-700 mb-6">
                        <li>The yearly Part B deductible, if you haven't met it yet.</li>
                        <li>20% coinsurance on the Medicare-approved amount for each session after that.</li>
                    </ul>
                    <p class="mb-4">
                        A standard course is around 36 sessions over six to eight weeks, so that 20% adds up. If you have a Medigap (Medicare Supplement) plan, it may pick up some or all of the coinsurance. What you owe depends on your plan and how much of your deductible you have already used.
                    </p>
                    <p class="mb-6">
                        We go over the numbers with you before you start. For a wider view, read <a href="/how-much-does-tms-therapy-cost-in-the-us" class="text-primary hover:underline">how much TMS therapy costs in the US</a>, or see our <a href="/insurance-pricing" class="text-primary hover:underline">insurance and pricing page</a> for CareCredit, interest-free in-house payment plans and HSA/FSA options.
                    </p>
                </section>

                <!-- Section: Medicare Advantage -->
                <section id="advantage" class="mb-12 scroll-target">
                    <h2 class="text-3xl font-bold text-primary mb-6">Medicare Advantage Plans</h2>
                    <p class="mb-4">
                        Medicare Advantage (Part C) plans are run by private insurers. They have to cover what Original Medicare covers, but they set their own rules for how you get it.
                    </p>
                    <ul class="list-disc pl-6 space-y-2 text-gray-700 mb-6">
                        <li><strong>Prior authorization</strong> is usually required before your first session.</li>
                        <li><strong>Networks</strong> apply. Seeing an in-network provider keeps your costs down.</li>
                        <li><strong>Cost sharing</strong> is set by the plan, often a copay or coinsurance per session, up to the plan's yearly out-of-pocket maximum.</li>
                    </ul>
                    <p class="mb-6">
                        You can call the member services number on your card, or let us check for you. Our article <a href="/is-tms-therapy-covered-by-insurance" class="text-primary hover:underline">Is TMS therapy covered by insurance?</a> explains how private plans review TMS requests.
                    </p>
                </section>

                <!-- Section: Medi-Medi -->
                <section id="medi-medi" class="mb-12 scroll-target">
                    <h2 class="text-3xl font-bold text-primary mb-6">Medicare and Medi-Cal Together (Medi-Medi)</h2>
                    <p class="mb-4">
                        Some people qualify for both Medicare and Medi-Cal, California's Medicaid program. In that case Medicare pays first, and Medi-Cal may cover some or all of what is left, such as the deductible and coinsurance.
                    </p>
                    <p class="mb-6">
                        Many people with both are enrolled in a plan that combines the two. Rules differ by plan, so it is worth having the details checked. Our guide to <a href="/does-medicaid-cover-tms-therapy" class="text-primary hover:underline">Medicaid and Medi-Cal coverage for TMS</a> has more. If you also have military coverage, see <a href="/does-tricare-cover-tms-therapy" class="text-primary hover:underline">whether TRICARE covers TMS</a>.
                    </p>
                </section>

                <!-- Section: Not covered -->
                <section id="not-covered" class="mb-12 scroll-target">
                    <h2 class="text-3xl font-bold text-primary mb-6">What Medicare Usually Doesn't Cover</h2>
                    <p class="mb-4">
                        Medicare coverage for TMS is tied to major depressive disorder. Uses outside the FDA clearance are off-label and are usually not covered. That includes TMS for <a href="/ptsd" class="text-primary hover:underline">PTSD</a> and for generalized <a href="/anxiety" class="text-primary hover:underline">anxiety</a> disorder.
                    </p>
                    <ul class="list-disc pl-6 space-y-2 text-gray-700 mb-6">
                        <li>Treatment started without the required documentation or approval.</li>
                        <li>TMS for OCD is FDA-cleared, but Medicare coverage for it is less consistent and needs a case-by-case check.</li>
                        <li>A repeat course is sometimes covered if you responded to an earlier course and symptoms return, but it needs its own review.</li>
                    </ul>
                    <p class="mb-6">
                        If Medicare won't cover the treatment you want, ask us about self-pay and payment plan options.
                    </p>
                </section>

                <!-- Section: How we help -->
                <section id="how-we-help" class="mb-12 scroll-target">
                    <h2 class="text-3xl font-bold text-primary mb-6">How Karma TMS Handles Medicare for You</h2>
                    <div class="bg-gray-50 p-6 rounded-xl mb-6">
                        <ol class="list-decimal pl-6 space-y-4 text-gray-700">
                            <li><strong>Benefits check.</strong> Share your Medicare card and any Medigap or Advantage card. Our intake team verifies your TMS benefits.</li>
                            <li><strong>Records review.</strong> We gather your medication and therapy history, which is what Medicare reviewers look at most closely.</li>
                            <li><strong>Evaluation.</strong> A psychiatric evaluation confirms the diagnosis and screens for safety. Our practice is led by Dr. Keerthy Sunder, MD, a double board-certified psychiatrist.</li>
                            <li><strong>Prior authorization.</strong> If your plan needs it, we submit the request and follow it through.</li>
                            <li><strong>A clear estimate.</strong> You know what you are likely to owe before your first session.</li>
                        </ol>
                    </div>
                    <p class="mb-6">
                        Many of our Medicare patients are retired. Our guide to <a href="/tms-therapy-for-seniors" class="text-primary hover:underline">TMS therapy for seniors</a> covers safety and day-to-day planning for older adults. We see patients at our offices in <a href="/palm-springs" class="text-primary hover:underline">Palm Springs</a>, <a href="/rancho-mirage" class="text-primary hover:underline">Rancho Mirage</a> and Twentynine Palms.
                    </p>
                </section>

                <!-- FAQ Section -->
                <section class="mb-12 scroll-target" id="faq-medicare">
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
                        <li><a href="https://medlineplus.gov/medicare.html" rel="noopener" target="_blank" class="text-primary hover:underline">MedlinePlus: Medicare</a></li>
                    </ul>
                </section>

                <!-- CTA Section -->
                <div class="bg-gradient-to-br from-[#572670] to-[#7B3FA0] rounded-xl text-white p-8 text-center mb-12 shadow-lg" style="background-color: #572670">
                    <h2 class="text-2xl md:text-3xl font-bold mb-4">
                        Find out what Medicare will cover for you
                    </h2>
                    <p class="text-lg mb-8 text-white/90 max-w-2xl mx-auto">
                        Call our intake team, Monday to Friday, 9 AM to 5 PM. We'll check your TMS benefits and walk you through the next steps.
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
