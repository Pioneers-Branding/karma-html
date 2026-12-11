<?php
$plan = [
    'slug' => 'insurance-pricing/blue-shield-of-california-tms-therapy',
    'name' => 'Blue Shield of California',
    'short' => 'Blue Shield',
    'badge' => 'Blue Shield of California Accepted',
    'logo' => '/images/insurances/blue-california.webp', 'logo_w' => 104, 'logo_h' => 104,
    'title' => 'TMS with Blue Shield of California, Palm Springs | Karma TMS',
    'description' => 'Karma TMS accepts Blue Shield of California. How Blue Shield reviews TMS for depression, what records it wants, and how we handle prior authorization.',
    'h1' => 'TMS Therapy with Blue Shield of California in Palm Springs',
    'lead' => 'Karma TMS works with Blue Shield of California plans. We check your benefits, gather the treatment history Blue Shield asks for and handle prior authorization.',
    'intro' => [
        'Blue Shield of California covers <a href="/tms-therapy">TMS therapy</a> for <a href="/depression">major depression</a> when its criteria are met. Its policy offers more than one way to qualify, which helps people whose history does not fit a single checklist.',
        'We verify your plan, sort out your medication history with you and send a complete request, so you can start as soon as you are approved.',
    ],
    'how_title' => 'How Blue Shield Usually Handles <span>TMS</span>',
    'how' => [
        ['Prior authorization', 'TMS needs approval before your first session. We prepare and submit the request.'],
        ['More than one path', 'Blue Shield\'s policy considers medication trials, therapy history and medication tolerability, rather than only one fixed requirement.'],
        ['Course length', 'The policy describes a first course of up to 30 sessions, often followed by 6 tapered sessions over 3 weeks.'],
        ['Your costs', 'Copays, coinsurance and deductibles vary by plan. We explain yours during the benefits check.'],
    ],
    'criteria_title' => 'What Blue Shield Usually <span>Looks For</span>',
    'criteria_intro' => 'Blue Shield\'s TMS policy is written for major depressive disorder. A request usually includes:',
    'criteria' => [
        'A diagnosis of major depressive disorder',
        'Antidepressant trials that did not help enough, each typically at least 6 weeks at accepted doses, or medicines you could not tolerate',
        'Your therapy history, since TMS is typically recommended after first-line therapy and medication have not worked',
        'No safety reasons that rule out TMS, such as certain metal implants in or near the head',
    ],
    'criteria_note' => '<strong>OCD:</strong> Blue Shield\'s TMS policy covers major depression and does not set out criteria for OCD. We can check how your plan handles an OCD request.',
    'faqs' => [
        ['Does Karma TMS accept Blue Shield of California?', 'Yes. Karma TMS works with Blue Shield of California plans and verifies your TMS benefits before you start.'],
        ['Does Blue Shield cover TMS therapy?', 'Yes, for major depression when its criteria are met and prior authorization is approved.'],
        ['What counts as an adequate medication trial?', 'Blue Shield\'s policy describes it as typically at least 6 weeks at generally accepted doses, or as long as your prescriber judged sufficient.'],
        ['Does Blue Shield cover TMS for OCD?', 'Its TMS policy covers major depression and does not set out criteria for OCD. We can check how your specific plan handles it.'],
        ['How many sessions does Blue Shield cover?', 'The policy describes up to 30 sessions for a first course, often followed by 6 tapered sessions over 3 weeks.'],
        ['What if my medication history is incomplete?', 'Bring pharmacy printouts or prescriber names. Gaps in medication dates are the most common problem, and we help fill them in.'],
    ],
    'guide' => '/does-blue-shield-cover-tms-therapy',
    'guide_label' => 'Does Blue Shield of California cover TMS therapy?',
];
include dirname(__DIR__) . '/includes/insurance-plan-page.php';
