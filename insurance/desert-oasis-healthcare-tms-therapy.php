<?php
$plan = [
    'slug' => 'insurance-pricing/desert-oasis-healthcare-tms-therapy',
    'name' => 'Desert Oasis Healthcare',
    'short' => 'Desert Oasis Healthcare',
    'badge' => 'Desert Oasis Healthcare Accepted',
    'logo' => '/images/insurances/desert-oasis-logo.webp', 'logo_w' => 200, 'logo_h' => 112,
    'title' => 'TMS with Desert Oasis Healthcare, Palm Springs | Karma TMS',
    'description' => 'Karma TMS accepts Desert Oasis Healthcare. The usual path from your primary care referral to TMS approval, and how we help in Palm Springs.',
    'h1' => 'TMS Therapy with Desert Oasis Healthcare in Palm Springs and Rancho Mirage',
    'lead' => 'Karma TMS accepts Desert Oasis Healthcare. Most members are in HMO or Medicare Advantage plans, so TMS usually starts with a referral from your primary care doctor. We help with every step after that.',
    'intro' => [
        'Desert Oasis Healthcare is a medical group in the Coachella Valley. On many HMO and Medicare Advantage plans, the medical group is where your primary care doctor works and also decides on referrals and specialist care for your health plan.',
        'Members can often have <a href="/tms-therapy">TMS therapy</a> for <a href="/depression">major depression</a> covered once the right steps happen in the right order. Here is how it usually works.',
    ],
    'how_title' => 'How Desert Oasis Usually Handles <span>TMS</span>',
    'how' => [
        ['Primary care first', 'See your Desert Oasis primary care doctor and ask for a referral to Karma TMS for a TMS evaluation.'],
        ['Referral approval', 'Your doctor sends the referral to Desert Oasis Healthcare. Once approved, you usually get a referral or authorization number.'],
        ['Authorization for TMS', 'A referral to see us is not the same as approval for treatment. After your evaluation, we request authorization for the TMS course itself.'],
        ['Medicare Advantage', 'If your plan is Medicare Advantage, it must cover what Original Medicare covers. See our <a href="/insurance-pricing/medicare-tms-therapy">Medicare page</a>.'],
    ],
    'criteria_title' => 'What Usually Gets <span>Approved</span>',
    'criteria_intro' => 'Your health plan\'s rules decide what is covered. TMS requests usually need:',
    'criteria' => [
        'A diagnosis of major depressive disorder',
        'Several antidepressant trials that did not work well enough or could not be tolerated',
        'Your therapy history',
        'An approved referral, then authorization for the TMS course',
    ],
    'criteria_note' => '<strong>Save time:</strong> bring a written list of your medications to your primary care visit, and ask the office to name Karma TMS on the referral. A referral for an evaluation may not cover treatment, and referrals often have an end date or visit limit.',
    'steps' => [
        ['See your primary care doctor', 'Ask your Desert Oasis doctor for a referral to Karma TMS. Bring your medication list to the visit.'],
        ['Call us with your referral', 'Once the referral is approved, call 760-760-5675 with your referral or authorization number and member ID.'],
        ['Psychiatric evaluation', 'We confirm the diagnosis, review your treatment history and decide with you whether TMS is a good fit.'],
        ['We request authorization', 'We send the authorization request for the TMS course and follow it until there is a decision, then schedule your sessions.'],
    ],
    'faqs' => [
        ['Does Karma TMS accept Desert Oasis Healthcare?', 'Yes. Karma TMS accepts Desert Oasis Healthcare and helps members with the referral and authorization steps.'],
        ['Do I need a referral for TMS?', 'Usually, yes. Most members are in HMO or Medicare Advantage plans where the medical group approves specialist referrals first.'],
        ['Is a referral the same as approval for TMS?', 'No. A referral lets you see us for an evaluation. TMS treatment needs its own authorization, which we request after your evaluation.'],
        ['What should I bring to my primary care visit?', 'A written list of your medications with names, doses, rough dates and why each one stopped. It helps both the referral and the later authorization.'],
        ['What if the referral or authorization is denied?', 'Ask why. A missing medication history or therapy record is often the reason, and sending more information can fix it.'],
        ['Is Desert Oasis Healthcare an insurance company?', 'It is a medical group. Your insurance is your health plan, and Desert Oasis manages referrals and authorizations for many of those plans.'],
    ],
    'guide' => '/does-desert-oasis-healthcare-cover-tms-therapy',
    'guide_label' => 'Does Desert Oasis Healthcare cover TMS therapy?',
];
include dirname(__DIR__) . '/includes/insurance-plan-page.php';
