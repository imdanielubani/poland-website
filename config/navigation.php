<?php

/*
| Primary navigation. Business-activity children are injected from the
| activities content source by App\View\Composers\NavigationComposer.
*/

return [
    'primary' => [
        ['label' => 'About', 'route' => 'about'],
        ['label' => 'Business Activities', 'route' => 'activities.index', 'mega' => 'activities'],
        ['label' => 'Investments', 'route' => 'investments'],
        ['label' => 'Projects', 'route' => 'projects.index'],
        ['label' => 'Insights', 'route' => 'insights.index'],
        ['label' => 'Careers', 'route' => 'careers.index'],
    ],

    'cta' => ['label' => 'Make an enquiry', 'route' => 'contact'],

    'footer' => [
        'Company' => [
            ['label' => 'About RAVHOLD', 'route' => 'about'],
            ['label' => 'Investments & Development', 'route' => 'investments'],
            ['label' => 'Projects', 'route' => 'projects.index'],
            ['label' => 'Insights', 'route' => 'insights.index'],
            ['label' => 'Careers', 'route' => 'careers.index'],
            ['label' => 'Contact', 'route' => 'contact'],
        ],
        'Legal' => [
            ['label' => 'Privacy Policy', 'route' => 'legal.show', 'params' => ['privacy-policy']],
            ['label' => 'Cookie Policy', 'route' => 'legal.show', 'params' => ['cookie-policy']],
            ['label' => 'Terms of Use', 'route' => 'legal.show', 'params' => ['terms-of-use']],
            ['label' => 'GDPR Information', 'route' => 'legal.show', 'params' => ['gdpr']],
            ['label' => 'Accessibility', 'route' => 'legal.show', 'params' => ['accessibility']],
        ],
    ],
];
