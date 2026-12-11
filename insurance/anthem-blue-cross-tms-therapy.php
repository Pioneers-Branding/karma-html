<?php
$plan = [
    'slug' => 'insurance-pricing/anthem-blue-cross-tms-therapy',
    'name' => 'Anthem Blue Cross',
    'short' => 'Anthem',
    'badge' => 'Anthem Blue Cross Accepted',
    'logo' => '/images/insurances/anthem.webp', 'logo_w' => 204, 'logo_h' => 68,
    'title' => 'TMS with Anthem Blue Cross, Coachella Valley | Karma TMS',
    'description' => 'Karma TMS accepts Anthem Blue Cross. How Anthem reviews TMS for depression, what prior authorization needs, and how we check your benefits.',
    'h1' => 'TMS Therapy with Anthem Blue Cross in the Coachella Valley',
    'lead' => 'Karma TMS works with Anthem Blue Cross plans. We confirm your TMS benefits, collect the records Anthem asks for and handle prior authorization from start to finish.',
    'intro' => [
        'Anthem Blue Cross has covered <a href="/tms-therapy">TMS therapy</a> for <a href="/depression">major depression</a> when plan criteria are met and prior authorization is approved. Anthem offers employer, individual and Medicare Advantage plans, and each has its own benefits.',
        'Our intake team checks your exact plan first, so you know what is covered and what you may owe before treatment starts.',
    ],
    'how_title' => 'How Anthem Usually Handles <span>TMS</span>',
    'how' => [
        ['Prior authorization', 'Anthem plans generally require approval before TMS starts. We submit the request and follow it until there is a decision.'],
        ['Medical criteria', 'Anthem looks at your diagnosis, medication history and therapy history to decide whether TMS is medically necessary.'],
        ['PPO and HMO plans', 'PPO plans usually do not need a referral to see us. HMO plans may need one from your primary care doctor.'],
        ['Your costs', 'Deductibles, copays and coinsurance depend on your plan. We explain them during your benefits check.'],
    ],
    'criteria_title' => 'What Anthem Usually <span>Looks For</span>',
    'criteria_intro' => 'Most commercial TMS policies, Anthem\'s included, have a similar shape:',
    'criteria' => [
        'A confirmed diagnosis of major depressive disorder, usually severe enough to affect daily life',
        'Several antidepressant trials from different classes at an adequate dose and length that did not help, or caused side effects you could not tolerate',
        'Evidence that you tried an evidence-based therapy, such as CBT',
        'No safety reasons that rule out TMS, such as certain metal implants in or near the head',
    ],
    'faqs' => [
        ['Does Karma TMS accept Anthem Blue Cross?', 'Yes. Karma TMS works with Anthem Blue Cross plans. We verify your TMS benefits before you start.'],
        ['Does Anthem Blue Cross cover TMS therapy?', 'Anthem has covered TMS for major depression when plan criteria are met and prior authorization is approved.'],
        ['Do I need prior authorization for TMS with Anthem?', 'Plans generally require approval before TMS starts. Our team prepares and submits it with your records.'],
        ['How many medications do I need to have tried?', 'Plans usually ask for several antidepressant trials that did not help or were not tolerated. Your plan\'s policy sets the exact number.'],
        ['How long does Anthem approval take?', 'The plan decides the timing. Requests with full medication and therapy history tend to move faster, and we update you as soon as we hear.'],
        ['What if Anthem denies my request?', 'A denial is not always final. We review the reason, send missing records and can help with an appeal.'],
    ],
    'guide' => '/does-anthem-blue-cross-cover-tms-therapy',
    'guide_label' => 'Does Anthem Blue Cross cover TMS therapy?',
];
include dirname(__DIR__) . '/includes/insurance-plan-page.php';
