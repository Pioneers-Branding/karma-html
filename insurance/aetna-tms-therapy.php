<?php
$plan = [
    'slug' => 'insurance-pricing/aetna-tms-therapy',
    'name' => 'Aetna',
    'short' => 'Aetna',
    'badge' => 'Aetna Accepted',
    'logo' => '/images/insurances/aetna.webp', 'logo_w' => 127, 'logo_h' => 68,
    'title' => 'TMS Therapy with Aetna in Palm Springs | Karma TMS',
    'description' => 'Karma TMS accepts Aetna. See how Aetna reviews TMS for depression, what precertification needs, and how our team checks your benefits in Palm Springs.',
    'h1' => 'TMS Therapy with Aetna in Palm Springs',
    'lead' => 'Karma TMS works with Aetna plans. We check your benefits, gather the medication history Aetna asks for and handle precertification at our Palm Springs, Rancho Mirage and Twentynine Palms offices.',
    'intro' => [
        'Aetna covers <a href="/tms-therapy">TMS therapy</a> for <a href="/depression">major depression</a> when its written criteria are met, and Karma TMS is an accepted provider. Aetna plans vary a lot, though: employer PPOs, HMOs, individual plans and Aetna Medicare Advantage all have their own benefits and cost-sharing.',
        'That is why we verify your exact plan before anything else. You will know whether TMS is covered, whether approval is needed first and what you may owe before your first session.',
    ],
    'how_title' => 'How Aetna Usually Handles <span>TMS</span>',
    'how' => [
        ['Precertification', 'Aetna reviews TMS before treatment starts. Aetna calls this precertification, and our team submits it for you.'],
        ['Written criteria', 'Aetna uses a published clinical policy for TMS. It focuses on a psychiatrist\'s diagnosis, medication history and rating scale scores.'],
        ['PPO and HMO plans', 'PPO plans usually let you see a specialist without a referral. HMO plans may need a referral from your primary care doctor first.'],
        ['Medicare Advantage', 'Aetna Medicare Advantage plans generally follow Medicare\'s TMS coverage rules rather than Aetna\'s commercial policy. See our <a href="/insurance-pricing/medicare-tms-therapy">Medicare page</a>.'],
    ],
    'criteria_title' => 'What Aetna Usually <span>Looks For</span>',
    'criteria_intro' => 'Aetna\'s criteria are among the more detailed ones, especially around medication history. For adults, the current policy generally asks for:',
    'criteria' => [
        'A diagnosis of severe major depressive disorder from a psychiatrist, confirmed with standard rating scales',
        'Two antidepressants from different classes that did not work, each taken for at least 8 weeks at the highest dose you could tolerate',
        'An augmentation trial of at least 8 weeks, meaning a second medicine added to boost an antidepressant',
        'No safety reasons that rule out TMS, such as certain metal implants in or near the head',
    ],
    'criteria_note' => '<strong>OCD:</strong> TMS is FDA-cleared for OCD, but Aetna\'s current policy does not cover it for OCD. If you have Aetna and OCD, ask us about other options on our <a href="/ocd">OCD page</a>.',
    'faqs' => [
        ['Does Karma TMS accept Aetna?', 'Yes. Karma TMS works with Aetna plans. Benefits vary by plan, so we verify your coverage for TMS before you start.'],
        ['Does Aetna require prior authorization for TMS?', 'Yes. Aetna reviews TMS through precertification before treatment starts. Our team prepares and submits the request with your records.'],
        ['How many medications do I need to have tried?', 'For adults, Aetna\'s current policy asks for two antidepressants from different classes, each for at least 8 weeks at the highest tolerated dose, plus an augmentation trial of at least 8 weeks.'],
        ['Does Aetna cover TMS for OCD?', 'Not under its current policy. Even though TMS is FDA-cleared for OCD, Aetna lists OCD among the conditions where it considers TMS unproven.'],
        ['What will I pay with Aetna?', 'It depends on your plan\'s deductible, copay or coinsurance and out-of-pocket maximum. We check these during your free benefits verification and tell you before treatment starts.'],
        ['What if Aetna denies my request?', 'A denial is not always final. Missing medication details are a common reason, and we can send more records or help with an appeal.'],
    ],
    'guide' => '/does-aetna-cover-tms-therapy',
    'guide_label' => 'Does Aetna cover TMS therapy?',
];
include dirname(__DIR__) . '/includes/insurance-plan-page.php';
