<?php

/*
|--------------------------------------------------------------------------
| RAVHOLD corporate facts
|--------------------------------------------------------------------------
|
| Verified registry facts only (source: KRS open-data extract, accessed
| 2026-12-18 — see research/company-research.md). This file is the single
| source of truth for legal identifiers shown in the footer, the About
| page, structured data and corporate documents.
|
| Deliberately absent: registered address, seat, branch address, telephone
| numbers and e-mail addresses. They must never be rendered publicly.
|
*/

return [

    'name' => 'RAVHOLD',

    'legal_name' => 'RAVHOLD Spółka z ograniczoną odpowiedzialnością',

    'legal_name_upper' => 'RAVHOLD SPÓŁKA Z OGRANICZONĄ ODPOWIEDZIALNOŚCIĄ',

    'short_legal_name' => 'RAVHOLD Sp. z o.o.',

    'legal_form' => [
        'pl' => 'spółka z ograniczoną odpowiedzialnością',
        'en' => 'limited liability company',
    ],

    'jurisdiction' => 'Republic of Poland',

    'identifiers' => [
        'krs' => '0000327549',
        'nip' => '7010177519',
        'regon' => '141801015',
    ],

    'share_capital' => [
        'amount' => 50000,
        'currency' => 'PLN',
        'display' => 'PLN 50,000.00',
    ],

    'registered_on' => '2009-04-06',

    'registered_year' => 2009,

    /*
    | Registered PKD 2025 activity codes (KRS entry of 29.09.2025).
    */
    'pkd' => [
        '46.81.Z' => ['main' => true, 'en' => 'Wholesale of solid, liquid and gaseous fuels and related products'],
        '64.99.Z' => ['main' => false, 'en' => 'Other financial service activities, except insurance and pension funding, n.e.c.'],
        '66.19.Z' => ['main' => false, 'en' => 'Other activities auxiliary to financial services, except insurance and pension funding'],
        '68.20.Z' => ['main' => false, 'en' => 'Renting and operating of own or leased real estate'],
        '69.20.A' => ['main' => false, 'en' => 'Accounting and bookkeeping activities'],
        '70.10.A' => ['main' => false, 'en' => 'Activities of head offices'],
        '70.20.Z' => ['main' => false, 'en' => 'Business and other management consultancy activities'],
        '73.30.B' => ['main' => false, 'en' => 'Other public relations and communication activities'],
        '74.99.Z' => ['main' => false, 'en' => 'All other professional, scientific and technical activities n.e.c.'],
        '78.10.Z' => ['main' => false, 'en' => 'Activities of employment placement agencies'],
    ],

    /*
    | Public registry lookup (official Ministry of Justice search).
    */
    'registry_url' => 'https://wyszukiwarka-krs.ms.gov.pl/',

    /*
    | Internal notification recipient. Read from the environment, never shown.
    */
    'notify_address' => env('RAVHOLD_NOTIFY_ADDRESS'),

];
