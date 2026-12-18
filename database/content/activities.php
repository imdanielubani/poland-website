<?php

/*
|--------------------------------------------------------------------------
| Business activity areas — canonical content source
|--------------------------------------------------------------------------
| Each area maps to codes actually registered in KRS (PKD 2025). Scope
| notes record the registered limits so copy never overstates them.
| Seeded into the business_activities table; also used for navigation.
*/

return [
    [
        'slug' => 'energy-and-commodities',
        'name' => 'Energy & Commodities',
        'short' => 'Wholesale of solid, liquid and gaseous fuels and related products — the company\'s principal registered activity.',
        'pkd' => ['46.81.Z'],
        'image' => 'energy-infrastructure',
    ],
    [
        'slug' => 'wholesale-trade',
        'name' => 'Wholesale Trade',
        'short' => 'Business-to-business trade in fuels and fuel-derived products, organised around reliable counterparties and documented supply.',
        'pkd' => ['46.81.Z'],
        'image' => 'wholesale-logistics',
    ],
    [
        'slug' => 'real-estate-and-property',
        'name' => 'Real Estate & Property',
        'short' => 'Renting and operating of the company\'s own or leased real estate.',
        'pkd' => ['68.20.Z'],
        'image' => 'real-estate-commercial',
    ],
    [
        'slug' => 'financial-activities',
        'name' => 'Financial Activities',
        'short' => 'Non-insurance financial service activities and activities auxiliary to financial services.',
        'pkd' => ['64.99.Z', '66.19.Z'],
        'image' => 'finance-environment',
    ],
    [
        'slug' => 'business-consulting',
        'name' => 'Business Consulting',
        'short' => 'Business and management consultancy drawing on the company\'s own operating experience.',
        'pkd' => ['70.20.Z'],
        'image' => 'consulting-meeting',
    ],
    [
        'slug' => 'corporate-management',
        'name' => 'Corporate Management',
        'short' => 'Head-office activities: governance, oversight and coordination of the company\'s holdings and business areas.',
        'pkd' => ['70.10.A'],
        'image' => 'management-office',
    ],
    [
        'slug' => 'recruitment-and-employment',
        'name' => 'Recruitment & Employment',
        'short' => 'Employment placement activities — matching professional candidates with suitable roles.',
        'pkd' => ['78.10.Z'],
        'image' => 'recruitment',
    ],
    [
        'slug' => 'public-relations-and-communications',
        'name' => 'Public Relations & Communications',
        'short' => 'Public relations and corporate communication activities.',
        'pkd' => ['73.30.B'],
        'image' => 'public-relations',
    ],
    [
        'slug' => 'professional-and-technical-services',
        'name' => 'Professional & Technical Services',
        'short' => 'Other professional, scientific and technical activities, together with accounting and bookkeeping.',
        'pkd' => ['74.99.Z', '69.20.A'],
        'image' => 'professional-services',
    ],
];
