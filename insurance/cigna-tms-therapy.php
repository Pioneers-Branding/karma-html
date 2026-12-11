<?php
$plan = [
    'slug' => 'insurance-pricing/cigna-tms-therapy',
    'name' => 'Cigna & Evernorth',
    'short' => 'Cigna',
    'badge' => 'Cigna & Evernorth Accepted',
    'logo' => '/images/insurances/cigna.webp', 'logo_w' => 139, 'logo_h' => 78,
    'title' => 'TMS Therapy with Cigna in Palm Springs | Karma TMS',
    'description' => 'Karma TMS accepts Cigna and Evernorth. How Cigna covers TMS for depression and OCD, its therapy requirement, and how we check your benefits.',
    'h1' => 'TMS Therapy with Cigna and Evernorth in Palm Springs',
    'lead' => 'Karma TMS works with Cigna plans, whose behavioral health benefits are managed by Evernorth. Cigna is one of the few major insurers with written TMS criteria for both depression and OCD.',
    'intro' => [
        'Cigna covers <a href="/tms-therapy">TMS therapy</a> when its criteria are met. Its behavioral health benefits are run by Evernorth, which sets the TMS coverage policy and handles reviews.',
        'Two things stand out about Cigna: it covers deep TMS for <a href="/ocd">OCD</a>, and for depression it asks for a trial of therapy as well as medication. We help you document both.',
    ],
    'how_title' => 'How Cigna Usually Handles <span>TMS</span>',
    'how' => [
        ['Evernorth reviews', 'Evernorth, Cigna\'s behavioral health company, manages TMS coverage under its written TMS policy.'],
        ['Prior authorization', 'Evernorth announced it would drop prior authorization for TMS with in-network providers from March 2026. Some plans still set their own rules, so we confirm yours.'],
        ['Depression and OCD', 'Cigna has written criteria for both major depression and, for deep TMS, OCD in adults.'],
        ['Your costs', 'Deductibles, copays and coinsurance depend on your plan. We explain them during the benefits check.'],
    ],
    'criteria_title' => 'What Cigna Usually <span>Looks For</span>',
    'criteria_intro' => 'For adults with depression, Cigna\'s policy generally asks for these in the current episode:',
    'criteria' => [
        'A diagnosis of major depressive disorder',
        'Two or more antidepressant trials from two separate classes that did not work, each at an adequate dose for at least four weeks, or stopped because of side effects',
        'An adequate trial of an evidence-based psychotherapy that did not bring significant improvement',
        'No safety reasons that rule out TMS, such as certain metal implants in or near the head',
    ],
    'criteria_note' => '<strong>OCD:</strong> Cigna covers deep TMS for adults with OCD who have tried at least two OCD medicines for eight weeks or more and an evidence-based therapy such as exposure and response prevention, with Y-BOCS scores taken before and after.',
    'faqs' => [
        ['Does Karma TMS accept Cigna?', 'Yes. Karma TMS works with Cigna and Evernorth plans and verifies your TMS benefits before you start.'],
        ['Does Cigna cover TMS for OCD?', 'Yes, under its current policy Cigna covers deep TMS for adults with OCD who meet its medication and therapy criteria.'],
        ['Does Cigna require therapy before TMS?', 'For depression, yes. Cigna asks for an adequate trial of an evidence-based psychotherapy in the current episode, as well as medication trials.'],
        ['Does Cigna still need prior authorization for TMS?', 'Evernorth said it would remove prior authorization for TMS with in-network providers from March 6, 2026, but some plans set their own rules. We confirm this during your benefits check.'],
        ['What is Evernorth?', 'Evernorth is Cigna\'s health services company. It manages Cigna\'s behavioral health benefits, including TMS.'],
        ['What if Cigna denies my request?', 'Read the denial letter for the reason. Missing therapy or medication records are common, and we can send more information or help with an appeal.'],
    ],
    'guide' => '/does-cigna-cover-tms-therapy',
    'guide_label' => 'Does Cigna cover TMS therapy?',
];
include dirname(__DIR__) . '/includes/insurance-plan-page.php';
