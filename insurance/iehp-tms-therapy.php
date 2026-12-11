<?php
$plan = [
    'slug' => 'insurance-pricing/iehp-tms-therapy',
    'name' => 'IEHP & Medi-Cal',
    'short' => 'IEHP',
    'badge' => 'IEHP Accepted',
    'logo' => '/images/insurances/iehp.png', 'logo_w' => 128, 'logo_h' => 128,
    'title' => 'TMS with IEHP in Palm Springs & 29 Palms | Karma TMS',
    'description' => 'Karma TMS accepts IEHP, the Medi-Cal plan for Riverside and San Bernardino counties. How TMS approval works and what Medi-Cal members usually pay.',
    'h1' => 'TMS Therapy with IEHP in Palm Springs and Twentynine Palms',
    'lead' => 'Karma TMS accepts IEHP (Inland Empire Health Plan), the Medi-Cal plan for Riverside and San Bernardino counties. Approved TMS usually costs Medi-Cal members little or nothing.',
    'intro_title' => 'IEHP TMS Care in the <span>Inland Empire</span>',
    'intro' => [
        'Many Medi-Cal members in the Coachella Valley and Morongo Basin get their benefits through IEHP. IEHP can cover <a href="/tms-therapy">TMS therapy</a> for <a href="/depression">major depression</a> when the medical criteria are met and the treatment is approved in advance.',
        'We verify your IEHP eligibility, prepare the authorization request and keep you updated, so cost is not the reason you go without care.',
    ],
    'how_title' => 'How IEHP Usually Handles <span>TMS</span>',
    'how' => [
        ['Medi-Cal managed care', 'IEHP is a public, non-profit Medi-Cal plan. It follows California Department of Health Care Services rules for what it covers.'],
        ['Prior authorization', 'TMS needs approval from IEHP before your first session. We send the request with your records.'],
        ['Low or no cost', 'For most Medi-Cal members, covered services have no copay or a very small one.'],
        ['Medicare and Medi-Cal', 'If you have both, Medicare pays first and Medi-Cal may cover what is left. See our <a href="/insurance-pricing/medicare-tms-therapy">Medicare page</a>.'],
    ],
    'criteria_title' => 'What IEHP Usually <span>Looks For</span>',
    'criteria_intro' => 'Each request is reviewed on its own, but IEHP usually wants to see:',
    'criteria' => [
        'A confirmed diagnosis of major depressive disorder',
        'Antidepressant trials at an adequate dose and length that did not help enough or were not tolerated',
        'A psychiatric evaluation supporting TMS',
        'No safety reasons that rule out TMS, such as certain metal implants in or near the head',
    ],
    'criteria_note' => '<strong>Other Medi-Cal plans:</strong> we accept Medi-Cal through IEHP, not every Medi-Cal plan. If your Medi-Cal comes through a different plan, call us and we will check it. Our <a href="/does-medicaid-cover-tms-therapy">Medi-Cal and Medicaid guide</a> explains the general rules.',
    'faqs' => [
        ['Does Karma TMS accept IEHP?', 'Yes. Karma TMS accepts IEHP. We verify your eligibility and benefits before treatment starts.'],
        ['Does IEHP cover TMS therapy?', 'IEHP can cover TMS for major depression when medical criteria are met and prior authorization is approved.'],
        ['What will I pay for TMS with IEHP?', 'Most Medi-Cal members pay nothing or a very small copay for covered services. We confirm this during your benefits check.'],
        ['Does Medi-Cal cover TMS?', 'Medi-Cal can cover TMS when it is medically necessary and approved in advance. In our area many members get Medi-Cal through IEHP.'],
        ['How long does IEHP approval take?', 'It depends on how complete the records are. Requests with full medication history tend to move faster, and we keep you updated.'],
        ['Does IEHP cover TMS for anxiety or OCD?', 'Coverage is focused on depression. TMS is FDA-cleared for OCD, and we can check how IEHP handles your diagnosis case by case.'],
    ],
    'guide' => '/does-iehp-cover-tms-therapy',
    'guide_label' => 'Does IEHP cover TMS therapy?',
];
include dirname(__DIR__) . '/includes/insurance-plan-page.php';
