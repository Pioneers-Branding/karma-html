<?php
$plan = [
    'slug' => 'insurance-pricing/health-net-tms-therapy',
    'name' => 'Health Net & MHN',
    'short' => 'Health Net',
    'badge' => 'Health Net Accepted',
    'logo' => '/images/insurances/health-net.png', 'logo_w' => 458, 'logo_h' => 218,
    'title' => 'TMS Therapy with Health Net in Palm Springs | Karma TMS',
    'description' => 'Karma TMS accepts Health Net, including plans managed by MHN. How Health Net reviews TMS for depression and how we handle approval in Palm Springs.',
    'h1' => 'TMS Therapy with Health Net and MHN in Palm Springs',
    'lead' => 'Karma TMS accepts Health Net, including plans whose mental health benefits are managed by MHN. We find out who reviews TMS on your plan and handle the approval.',
    'intro' => [
        'Many Health Net plans cover <a href="/tms-therapy">TMS therapy</a> for <a href="/depression">major depression</a> once the plan\'s medical criteria are met and treatment is approved in advance. Health Net offers employer, individual and family, and Medicare Advantage plans in California.',
        'Many of those plans manage mental health benefits through MHN (Managed Health Network), Health Net\'s behavioral health company. When that is the case, MHN usually reviews the TMS request.',
    ],
    'how_title' => 'How Health Net Usually Handles <span>TMS</span>',
    'how' => [
        ['MHN or Health Net', 'If your card or plan documents mention MHN, MHN most likely reviews TMS. Otherwise Health Net\'s own team does. We find out for you.'],
        ['Prior authorization', 'TMS needs approval before your first session. We send the request with your records and follow up.'],
        ['HMO referrals', 'Some HMO plans need a referral from your primary care doctor before a specialist visit.'],
        ['Your costs', 'Copays, coinsurance and deductibles depend on your plan. We explain them before you start.'],
    ],
    'criteria_title' => 'What Health Net Usually <span>Looks For</span>',
    'criteria_intro' => 'Health Net and MHN set their own TMS criteria and update them from time to time. Requests usually include:',
    'criteria' => [
        'A diagnosis of major depressive disorder',
        'Several antidepressant trials that did not help enough or caused side effects you could not tolerate',
        'Your therapy history',
        'A psychiatric evaluation supporting TMS, and prior authorization before the first session',
    ],
    'faqs' => [
        ['Does Karma TMS accept Health Net?', 'Yes. Karma TMS accepts Health Net, including plans managed by MHN. We verify your TMS benefits before you start.'],
        ['Does Health Net cover TMS therapy?', 'Many Health Net plans cover TMS for major depression once the plan\'s criteria are met and treatment is approved in advance.'],
        ['What is MHN?', 'MHN (Managed Health Network) is Health Net\'s behavioral health company. On many plans it manages mental health benefits and reviews TMS requests.'],
        ['Do I need a referral?', 'Some HMO plans need a referral from your primary care doctor. We check your plan and tell you.'],
        ['What if Health Net or MHN says no?', 'A denial is not always final. An incomplete medication history is a frequent cause, and we can send more records or help with an appeal.'],
        ['Is Health Net Medi-Cal accepted?', 'Health Net runs Medi-Cal plans in some counties. Call us and we will check your specific plan.'],
    ],
    'guide' => '/does-health-net-cover-tms-therapy',
    'guide_label' => 'Does Health Net cover TMS therapy?',
];
include dirname(__DIR__) . '/includes/insurance-plan-page.php';
