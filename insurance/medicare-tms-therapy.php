<?php
$plan = [
    'slug' => 'insurance-pricing/medicare-tms-therapy',
    'name' => 'Medicare',
    'short' => 'Medicare',
    'badge' => 'Medicare Accepted',
    'logo' => '/images/insurances/medicare.webp', 'logo_w' => 167, 'logo_h' => 96,
    'title' => 'TMS Therapy with Medicare in Palm Springs | Karma TMS',
    'description' => 'Karma TMS accepts Medicare. Learn how Part B covers TMS for depression, what you may pay, and how Medicare Advantage approval works in Palm Springs.',
    'h1' => 'TMS Therapy That Accepts Medicare in Palm Springs',
    'lead' => 'Original Medicare covers TMS for depression under Part B when medical criteria are met. We check your benefits, including any Medigap or Medicare Advantage plan, before you come in.',
    'intro' => [
        'If depression has not lifted with medication, <a href="/tms-therapy">TMS therapy</a> may be an option that Medicare helps pay for. Karma TMS accepts Medicare at our Palm Springs, Rancho Mirage and Twentynine Palms offices, and many of our patients are Medicare members.',
        'TMS needs no anesthesia and has no memory side effects, which matters to many older adults. You drive yourself to and from each session.',
    ],
    'how_title' => 'How Medicare Usually Handles <span>TMS</span>',
    'how' => [
        ['Original Medicare (Part B)', 'TMS is billed as an outpatient service under Part B. Your local Medicare contractor\'s policy sets the medical criteria.'],
        ['What you pay', 'With Original Medicare you typically pay the yearly Part B deductible, then 20% coinsurance on the Medicare-approved amount for each session.'],
        ['Medigap plans', 'A Medicare Supplement (Medigap) plan may pick up some or all of the 20% coinsurance.'],
        ['Medicare Advantage', 'Advantage (Part C) plans must cover what Original Medicare covers, but usually require prior authorization and use their own network and copays.'],
    ],
    'criteria_title' => 'What Medicare Usually <span>Looks For</span>',
    'criteria_intro' => 'Medicare reviewers look most closely at your treatment history. Policies typically ask for:',
    'criteria' => [
        'A diagnosis of major depressive disorder',
        'Trials of more than one antidepressant at an adequate dose and for an adequate length of time that did not help enough, or that you could not tolerate',
        'An adequate trial of psychotherapy, such as cognitive behavioral therapy, that did not bring enough relief',
        'No safety reasons that rule out TMS, such as certain metal implants in or near the head',
    ],
    'criteria_note' => '<strong>Medicare and Medi-Cal together:</strong> if you have both, Medicare pays first and Medi-Cal may cover some or all of what is left, such as the deductible and coinsurance.',
    'faqs' => [
        ['Does Karma TMS accept Medicare?', 'Yes. Karma TMS accepts Original Medicare and works with many Medicare Advantage plans. We verify your benefits before treatment.'],
        ['Does Medicare cover TMS therapy?', 'Yes. Original Medicare covers TMS for major depression under Part B when the medical criteria are met and documented.'],
        ['How much will I pay with Original Medicare?', 'Typically the yearly Part B deductible, then 20% coinsurance per session. A Medigap plan may cover some or all of that coinsurance.'],
        ['I have a Medicare Advantage plan. Can I still come?', 'Often, yes. Advantage plans must cover what Original Medicare covers, but most need prior authorization and some use referrals. We check your plan and handle the request.'],
        ['Does Medicare cover TMS for OCD?', 'TMS is FDA-cleared for OCD, but Medicare coverage for it is less consistent. We check it case by case.'],
        ['Is TMS safe for older adults?', 'TMS needs no anesthesia, does not affect memory, and you can drive yourself home. Your evaluation checks for anything that would make it unsafe for you.'],
    ],
    'guide' => '/does-medicare-cover-tms-therapy',
    'guide_label' => 'Does Medicare cover TMS therapy?',
];
include dirname(__DIR__) . '/includes/insurance-plan-page.php';
