<?php
$plan = [
    'slug' => 'insurance-pricing/tricare-tms-therapy',
    'name' => 'TRICARE & TriWest',
    'short' => 'TRICARE',
    'badge' => 'TRICARE & TriWest Accepted',
    'logo' => '/images/insurances/tricare.webp', 'logo_w' => 1513, 'logo_h' => 756,
    'title' => 'TMS Therapy with TRICARE in Twentynine Palms | Karma TMS',
    'description' => 'Karma TMS accepts TRICARE and works with TriWest. TMS for depression for service members, veterans and families near Twentynine Palms and Palm Springs.',
    'h1' => 'TMS Therapy with TRICARE and TriWest in Twentynine Palms',
    'lead' => 'For active duty service members, veterans and military families. We handle the referral and authorization steps, with an office minutes from the Marine Corps base in Twentynine Palms.',
    'intro_title' => 'TRICARE TMS Care Near <span>Twentynine Palms</span>',
    'intro' => [
        'Karma TMS accepts TRICARE and works with TriWest Healthcare Alliance, which runs the TRICARE West Region and VA Community Care in our area. <a href="/tms-therapy">TMS therapy</a> is drug-free and non-sedating, so most people go straight back to duty, work or family after each session.',
        'Our <a href="/twentynine-palms">Twentynine Palms office</a> serves the Morongo Basin and Marine Corps Air Ground Combat Center community, and our Palm Springs and Rancho Mirage offices serve the Coachella Valley. Learn more on our <a href="/veterans">veterans page</a>.',
    ],
    'how_title' => 'How TRICARE Usually Handles <span>TMS</span>',
    'how' => [
        ['TRICARE Prime', 'Prime members usually need a referral from their primary care manager (PCM) before seeing us, then authorization for TMS.'],
        ['TRICARE Select', 'Select members can usually see an authorized provider without a referral, but TMS still needs prior authorization.'],
        ['TriWest', 'TriWest Healthcare Alliance administers TRICARE in the West Region and VA Community Care for veterans. It processes referrals and authorizations.'],
        ['Cost-sharing', 'What you pay depends on your plan and status. Active duty service members generally pay nothing for covered care.'],
    ],
    'criteria_title' => 'What TRICARE Usually <span>Looks For</span>',
    'criteria_intro' => 'TRICARE covers TMS for depression that has not responded to medication. Requests usually need:',
    'criteria' => [
        'A diagnosis of major depressive disorder',
        'Documented trials of several antidepressants from different classes that did not help enough or were not tolerated',
        'A psychiatric evaluation supporting TMS',
        'A referral where your plan requires one, and prior authorization before the first session',
    ],
    'extra' => [
        'title' => 'TMS Therapy with TRICARE in Twentynine Palms | Karma TMS',
        'paras' => [
            'Veterans enrolled in VA health care may be able to get TMS with us through the VA Community Care Network, which TriWest administers in our region. The VA must approve the referral first.',
            'Ask your VA care team about a community care referral for TMS, then call us at 760-760-5675. We will tell you what we need from the VA to get started.',
        ],
    ],
    'faqs' => [
        ['Does Karma TMS accept TRICARE?', 'Yes. Karma TMS accepts TRICARE and works with TriWest. We verify your benefits and handle referral and authorization paperwork.'],
        ['Do I need a referral for TMS with TRICARE?', 'TRICARE Prime members usually need a referral from their PCM. Select members usually do not, but TMS still needs prior authorization.'],
        ['What is TriWest?', 'TriWest Healthcare Alliance administers TRICARE in the West Region and VA Community Care for veterans in our area. It handles referrals and authorizations.'],
        ['Will TMS affect my duty status?', 'TMS is non-sedating and drug-free, so most people return to normal activities right after each session. Talk with your command and medical team about your situation.'],
        ['Can veterans get TMS through the VA?', 'Often, yes, through a VA Community Care referral. The VA must approve the referral before treatment starts.'],
        ['Where is your office near the base?', 'Our Twentynine Palms office is at 72724 29 Palms Hwy., Suite 107-B, close to the Marine Corps Air Ground Combat Center.'],
    ],
    'guide' => '/does-tricare-cover-tms-therapy',
    'guide_label' => 'Does TRICARE cover TMS therapy?',
];
include dirname(__DIR__) . '/includes/insurance-plan-page.php';
