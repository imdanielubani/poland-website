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
        'status' => 'principal',
        'seo_title' => 'Energy & Commodities: Fuel Wholesale',
        'seo_description' => 'Wholesale of solid, liquid and gaseous fuels and related products is the principal registered activity of RAVHOLD Sp. z o.o., a Polish limited company.',
        'hero_title' => 'Energy markets, approached with discipline and care.',
        'hero_lead' => 'The wholesale of solid, liquid and gaseous fuels and related products is RAVHOLD\'s principal registered activity. We view it from the perspective of the wider energy market: regulated, essential and built on trust.',
        'intro' => [
            'Since September 2025, the wholesale of fuels has been recorded in the National Court Register as the company\'s principal activity. The registered scope covers solid, liquid and gaseous fuels and products derived from them, traded between businesses rather than sold to consumers.',
            'Energy sits naturally within a diversified company. It is a sector in which governance, documentation and financial prudence matter as much as market knowledge, and in which the disciplines RAVHOLD applies across its other business areas are a precondition for operating responsibly.',
        ],
        'scope' => [
            'title' => 'What the registered activity covers',
            'items' => [
                'Wholesale of solid fuels, such as coal, coke and wood-based fuels',
                'Wholesale of liquid fuels, including fuel oils, diesel and motor spirit',
                'Wholesale of gaseous fuels, such as liquefied petroleum gas',
                'Wholesale of fuel-derived and related products, including lubricants and oils',
            ],
        ],
        'approach' => [
            ['title' => 'Compliance before commerce', 'text' => 'Fuel markets are closely regulated. Any specific trading activity is structured around the authorisations, registrations and reporting obligations that apply to it, and is undertaken only once those are in place.'],
            ['title' => 'Understanding the market', 'text' => 'Decisions are informed by an understanding of supply conditions, pricing mechanisms and the regulatory framework, rather than by short-term opportunity.'],
            ['title' => 'Prudent risk management', 'text' => 'Price, credit and counterparty risk are assessed before any commitment is made. Commitments are entered into only where they can be met.'],
            ['title' => 'Long-term perspective', 'text' => 'Energy relationships are approached over years rather than single transactions, with continuity and reliability valued above volume.'],
        ],
        'context' => [
            'title' => 'The fuels market in Poland and the European Union',
            'paragraphs' => [
                'Poland\'s fuels market operates within a framework of national and European rules covering licensing, mandatory stocks, fuel quality, excise duty and the monitoring of road transport of goods. Participants are expected to demonstrate both financial standing and careful record-keeping.',
                'At European level, energy policy continues to evolve towards security of supply, market transparency and the gradual decarbonisation of the energy mix. For wholesale participants, this means operating in a market that rewards compliance, transparency and the ability to adapt to regulatory change.',
            ],
        ],
        'considerations' => [
            'Trading in liquid fuels in Poland generally requires a concession from the Energy Regulatory Office (URE) and related registrations. Specific trading activity is undertaken only with the required authorisations in place.',
            'Fuel trading is also subject to excise, fuel quality and transport monitoring rules, which are taken into account in the structuring of any transaction.',
            'Registration of the activity code defines what the company may undertake; it does not in itself indicate that a particular product or service is currently available.',
        ],
        'faq' => [
            ['q' => 'Is fuel wholesale RAVHOLD\'s main activity?', 'a' => 'Yes. Since September 2025, PKD 46.81.Z (wholesale of solid, liquid and gaseous fuels and related products) has been registered in the National Court Register as the company\'s principal activity.'],
            ['q' => 'Does RAVHOLD sell fuel to consumers?', 'a' => 'No. The registered activity is wholesale, meaning trade between businesses. Retail sale of fuel to consumers is not part of the registered scope.'],
            ['q' => 'How are enquiries about fuel supply handled?', 'a' => 'Enquiries are reviewed individually. Any engagement depends on the products concerned, the applicable regulatory requirements and the outcome of counterparty diligence.'],
        ],
        'cta' => [
            'title' => 'Discuss an energy matter with RAVHOLD.',
            'text' => 'Use our enquiry form to describe the products and the nature of your enquiry. Each submission is reviewed by the management office.',
        ],
        'caption' => 'Illustrative: energy infrastructure. The image does not depict RAVHOLD facilities.',
    ],
    [
        'slug' => 'wholesale-trade',
        'name' => 'Wholesale Trade',
        'short' => 'Business-to-business trade in fuels and fuel-derived products, organised around reliable counterparties and documented supply.',
        'pkd' => ['46.81.Z'],
        'image' => 'wholesale-logistics',
        'status' => 'registered',
        'seo_title' => 'Wholesale Trade in Fuels and Related Products',
        'seo_description' => 'How RAVHOLD Sp. z o.o. approaches business-to-business fuel wholesale: counterparty diligence, clear contracts, complete documentation and careful logistics.',
        'hero_title' => 'The discipline of trade, from counterparty to contract.',
        'hero_lead' => 'Wholesale is a discipline as much as a market. Within its registered fuel wholesale activity, RAVHOLD places diligence, contractual clarity and complete documentation at the centre of every transaction.',
        'intro' => [
            'The company\'s registered wholesale activity is limited to fuels and related products. This page describes the trading discipline behind it: how counterparties are assessed, how terms are agreed and how each transaction is documented from first enquiry to final settlement.',
            'A diversified company is only as reliable as the processes behind its transactions. The same standards of governance, record-keeping and accountability that apply across RAVHOLD\'s business areas shape how any wholesale arrangement is prepared and carried out.',
        ],
        'scope' => [
            'title' => 'What the registered activity covers',
            'items' => [
                'Business-to-business sale of solid, liquid and gaseous fuels',
                'Wholesale of fuel-derived and related products',
                'Trade on own account between commercial parties',
                'Excludes retail sale to consumers and general merchandise wholesale',
            ],
        ],
        'approach' => [
            ['title' => 'Counterparty diligence', 'text' => 'Before terms are discussed, counterparties are identified and verified, including their registration, authorisations and standing, in line with applicable anti-money-laundering expectations.'],
            ['title' => 'Clear contractual terms', 'text' => 'Specifications, quantities, pricing mechanisms, delivery terms and responsibilities are agreed in writing, so that each party knows exactly what has been committed.'],
            ['title' => 'Complete documentation', 'text' => 'Every stage of a transaction is recorded in a way that would satisfy an auditor, a partner and a regulator alike.'],
            ['title' => 'Coordinated logistics', 'text' => 'Transport, storage and delivery are coordinated through appropriately authorised third-party providers, with responsibilities and transfer of risk set out in advance.'],
        ],
        'context' => [
            'title' => 'Wholesale trade in a regulated sector',
            'paragraphs' => [
                'Wholesale trade in fuels connects producers and importers with commercial users and distributors. In Poland and across the European Union, it is shaped by rules on licensing, tax, product quality and the traceability of goods in transit.',
                'For counterparties, the practical consequence is that the quality of documentation and the reliability of a trading partner are as important as price. Careful, well-documented trade reduces risk for everyone involved in the supply chain.',
            ],
        ],
        'considerations' => [
            'The company\'s registered wholesale activity covers fuels and related products only; no general wholesale code is registered.',
            'Trading in liquid fuels in Poland generally requires a concession from the Energy Regulatory Office (URE) and related registrations. Specific trading activity is undertaken only with the required authorisations in place.',
            'Transport and storage are arranged through third parties holding the authorisations required for the goods concerned.',
        ],
        'faq' => [
            ['q' => 'What products does the wholesale activity cover?', 'a' => 'The registered activity covers solid, liquid and gaseous fuels and related products. The company is not registered for general wholesale trade in other goods.'],
            ['q' => 'What information is needed from a prospective counterparty?', 'a' => 'Typically company registration details, relevant authorisations and information needed for identity and diligence checks. Specific requirements are confirmed when an enquiry is reviewed.'],
            ['q' => 'Does RAVHOLD operate its own transport fleet?', 'a' => 'Logistics are coordinated through appropriately authorised third-party providers, with arrangements agreed individually for each engagement.'],
        ],
        'cta' => [
            'title' => 'Start a wholesale enquiry.',
            'text' => 'Describe the products, the expected arrangement and your organisation through our enquiry form. Engagements are agreed individually following review.',
        ],
        'caption' => 'Illustrative: wholesale logistics. The image does not depict RAVHOLD operations.',
    ],
    [
        'slug' => 'real-estate-and-property',
        'name' => 'Real Estate & Property',
        'short' => 'Renting and operating of the company\'s own or leased real estate.',
        'pkd' => ['68.20.Z'],
        'image' => 'real-estate-commercial',
        'status' => 'registered',
        'seo_title' => 'Real Estate & Property: Own or Leased Property',
        'seo_description' => 'RAVHOLD Sp. z o.o. is registered to rent and operate real estate that it owns or leases, treating property as a long-term asset managed with care and clarity.',
        'hero_title' => 'Property held as a long-term asset, not a transaction.',
        'hero_lead' => 'RAVHOLD is registered to rent and operate real estate that it owns or leases. Property is approached with patience, maintained with care and let on clear, fair terms.',
        'intro' => [
            'The registered activity covers the renting and operation of real estate owned or leased by the company itself. It does not extend to brokerage, to the management of property on behalf of others, or to the buying and selling of property as a trading activity.',
            'Property complements a diversified company well. It is a long-horizon asset that rewards the same qualities RAVHOLD applies elsewhere: prudence, sound documentation and a preference for durable relationships over short-term gain.',
        ],
        'scope' => [
            'title' => 'What the registered activity covers',
            'items' => [
                'Renting of own or leased commercial or residential real estate',
                'Operation of own or leased property, including letting arrangements',
                'Subletting of property held under lease',
                'Excludes brokerage and management on behalf of third parties',
            ],
        ],
        'approach' => [
            ['title' => 'Long-term stewardship', 'text' => 'Property is maintained and operated with a view measured in years, preserving its condition and value over time.'],
            ['title' => 'Clear letting terms', 'text' => 'Rights and obligations are set out in written agreements that are straightforward to understand and consistent with Polish law.'],
            ['title' => 'Responsible operation', 'text' => 'Technical, safety and administrative obligations attached to a property are treated as part of the responsibility of holding it.'],
        ],
        'context' => [
            'title' => 'Property in a diversified structure',
            'paragraphs' => [
                'In Poland, commercial and residential letting is governed by the Civil Code and, for residential premises, by specific tenant protection legislation. Owners and leaseholders also carry obligations relating to building safety, technical inspections and local taxes.',
                'Across Europe, expectations of property owners continue to rise, particularly in relation to energy performance and transparent dealings with occupiers. A careful, compliance-minded approach is increasingly the standard rather than the exception.',
            ],
        ],
        'considerations' => [
            'The registered activity is limited to the company\'s own or leased property. RAVHOLD does not act as an estate agent or broker and does not manage property on behalf of third parties.',
            'Specific properties and availability are not published on this website; any letting is agreed individually.',
        ],
        'faq' => [
            ['q' => 'Does RAVHOLD act as an estate agent?', 'a' => 'No. Real estate brokerage is not part of the company\'s registered activity. The registered scope is limited to renting and operating property the company owns or leases.'],
            ['q' => 'Can RAVHOLD manage my property for me?', 'a' => 'No. Management of real estate on behalf of third parties is not part of the registered scope.'],
            ['q' => 'How can I enquire about a letting?', 'a' => 'Use the enquiry form to describe your requirements. Enquiries are reviewed individually and any arrangement depends on suitable property being available.'],
        ],
        'cta' => [
            'title' => 'Enquire about property matters.',
            'text' => 'Tell us about your requirements through the enquiry form. Each enquiry is reviewed by the management office and answered individually.',
        ],
        'caption' => 'Illustrative: commercial architecture. The image does not depict property owned or leased by RAVHOLD.',
    ],
    [
        'slug' => 'financial-activities',
        'name' => 'Financial Activities',
        'short' => 'Non-insurance financial service activities and activities auxiliary to financial services.',
        'pkd' => ['64.99.Z', '66.19.Z'],
        'image' => 'finance-environment',
        'status' => 'registered',
        'seo_title' => 'Financial Activities: Scope and Limits',
        'seo_description' => 'RAVHOLD Sp. z o.o. is registered for other financial service activities and activities auxiliary to financial services, conducted within regulatory limits.',
        'hero_title' => 'Financial activity, defined as carefully as it is conducted.',
        'hero_lead' => 'The company is registered for financial service activities outside insurance and pension funding, and for activities auxiliary to financial services. Both are approached conservatively and within clear regulatory limits.',
        'intro' => [
            'These registered codes describe financial activities that fall outside banking, insurance and pension funding, together with activities that support financial services without themselves being regulated financial products. In practice, they relate principally to the structuring and administration of the company\'s own business and holdings.',
            'For a diversified company, a sound financial function is foundational. It allows capital to be allocated prudently between business areas and ensures that every commitment rests on a clear understanding of its financial consequences.',
        ],
        'scope' => [
            'title' => 'What the registered activities cover',
            'items' => [
                'Other financial service activities, except insurance and pension funding, not classified elsewhere',
                'Investment activities conducted on the company\'s own account',
                'Activities auxiliary to financial services, except insurance and pension funding',
                'Supporting financial administration and transaction structuring',
            ],
        ],
        'approach' => [
            ['title' => 'Regulatory boundaries first', 'text' => 'The line between permitted activity and regulated services is identified before anything else. Activities requiring authorisation are not undertaken without it.'],
            ['title' => 'Conservative capital allocation', 'text' => 'Resources are committed with caution, after assessing risk, liquidity and the effect on the company as a whole.'],
            ['title' => 'Transparent records', 'text' => 'Financial decisions are documented and traceable, supporting accurate reporting and proper oversight.'],
        ],
        'context' => [
            'title' => 'Financial activity in a regulated environment',
            'paragraphs' => [
                'In Poland, financial services are supervised by the Polish Financial Supervision Authority (KNF), and many activities, including lending, payment services and investment advice, may be carried out only with the appropriate authorisation or registration.',
                'European rules on anti-money-laundering, market conduct and consumer protection add further obligations. For any company with registered financial activities, clarity about what it does not do is as important as clarity about what it does.',
            ],
        ],
        'considerations' => [
            'No regulated financial services, such as lending, payment services or investment advice, are offered unless the required authorisation is held.',
            'RAVHOLD does not offer financial services to consumers through this website.',
            'Lending and financial leasing codes previously registered by the company have been removed from its registered scope.',
        ],
        'faq' => [
            ['q' => 'Does RAVHOLD provide loans or credit?', 'a' => 'No. Lending is not part of the company\'s registered scope, and no regulated financial service is offered without the required authorisation.'],
            ['q' => 'Does RAVHOLD provide investment advice?', 'a' => 'No. Investment advice is a regulated activity in Poland and is not offered by the company.'],
            ['q' => 'What do these registered activities mean in practice?', 'a' => 'They principally support the financial structuring and administration of the company\'s own business. Any other matter is assessed individually against the applicable regulatory framework.'],
        ],
        'cta' => [
            'title' => 'Raise a financial or corporate matter.',
            'text' => 'If you have a business matter relating to this area, describe it through our enquiry form. It will be reviewed individually by the management office.',
        ],
        'caption' => 'Illustrative: a financial district. The image does not depict RAVHOLD premises.',
    ],
    [
        'slug' => 'business-consulting',
        'name' => 'Business Consulting',
        'short' => 'Business and management consultancy drawing on the company\'s own operating experience.',
        'pkd' => ['70.20.Z'],
        'image' => 'consulting-meeting',
        'status' => 'registered',
        'seo_title' => 'Business and Management Consultancy',
        'seo_description' => 'RAVHOLD Sp. z o.o. is registered for business and management consultancy: practical, structured advice grounded in how companies are actually organised and run.',
        'hero_title' => 'Practical counsel, grounded in how companies are run.',
        'hero_lead' => 'Business and management consultancy is part of RAVHOLD\'s registered scope. Our perspective is that of an operating company: structured, practical and attentive to governance.',
        'intro' => [
            'Business consultancy was the company\'s principal registered activity for many years, and it remains part of its registered scope today. The activity covers advice and assistance to businesses on matters of strategy, organisation, operations and management.',
            'Within a diversified company, consultancy and operations inform one another. Experience of structuring and governing different business areas shapes the advice given, and the discipline of advising others sharpens how the company organises itself.',
        ],
        'scope' => [
            'title' => 'What the registered activity covers',
            'items' => [
                'Advice on business strategy and organisational structure',
                'Management consultancy on operations and processes',
                'Assistance with business planning and restructuring',
                'Advisory support on governance and decision-making',
            ],
        ],
        'approach' => [
            ['title' => 'Understanding before advising', 'text' => 'Each engagement begins with a careful understanding of the organisation, its constraints and its objectives.'],
            ['title' => 'Structured, documented work', 'text' => 'Scope, deliverables and responsibilities are agreed in writing at the outset, so that expectations are clear on both sides.'],
            ['title' => 'Confidentiality', 'text' => 'Information shared in the course of an engagement is treated as confidential and handled with care.'],
            ['title' => 'Practical recommendations', 'text' => 'Advice is shaped to be implementable, taking account of the resources and realities of the organisation concerned.'],
        ],
        'context' => [
            'title' => 'Consultancy in a changing European environment',
            'paragraphs' => [
                'Polish companies operate within a European regulatory environment that continues to evolve, from reporting and governance expectations to rules on data protection and supply chains. Many organisations look for structured outside perspective as they adapt.',
                'Good consultancy in this setting is less about generic frameworks and more about judgement: understanding the specific circumstances of a business and helping it make sound, well-documented decisions.',
            ],
        ],
        'considerations' => [
            'Consultancy does not include legal advice, tax advice or audit, which are reserved professions in Poland.',
            'Engagements are agreed individually, with scope and terms confirmed in writing.',
        ],
        'faq' => [
            ['q' => 'What kind of consultancy is within RAVHOLD\'s registered scope?', 'a' => 'Business and other management consultancy, including advice on strategy, organisation, operations and management.'],
            ['q' => 'Does consultancy include legal or tax advice?', 'a' => 'No. Legal and tax advice are regulated professions in Poland and are not provided as part of this activity.'],
            ['q' => 'How is an engagement agreed?', 'a' => 'Following an initial enquiry and review, scope, deliverables and terms are agreed individually and confirmed in writing.'],
        ],
        'cta' => [
            'title' => 'Discuss a business question.',
            'text' => 'Outline your organisation and the matter you would like to discuss through our enquiry form. Every enquiry is reviewed individually.',
        ],
        'caption' => 'Illustrative: a business meeting. The image does not depict RAVHOLD staff or clients.',
    ],
    [
        'slug' => 'corporate-management',
        'name' => 'Corporate Management',
        'short' => 'Head-office activities: governance, oversight and coordination of the company\'s holdings and business areas.',
        'pkd' => ['70.10.A'],
        'image' => 'management-office',
        'status' => 'registered',
        'seo_title' => 'Corporate Management: Head-Office Activities',
        'seo_description' => 'Head-office activities at RAVHOLD Sp. z o.o.: governance, oversight and coordination of the company\'s holdings and business areas under one corporate framework.',
        'hero_title' => 'The governance that holds a diversified company together.',
        'hero_lead' => 'Head-office activities give RAVHOLD its structure: oversight, coordination and accountability across every business area and holding.',
        'intro' => [
            'The registered head-office activity covers the oversight and management of the company\'s own units and holdings: strategic planning, organisational decisions and the coordination of resources across business areas. Head-office activity provides the framework for overseeing any holdings the company maintains.',
            'For a company with several areas of activity, this is the function that keeps the whole accountable. It ensures that each area operates under the same standards of governance, documentation and financial discipline.',
        ],
        'scope' => [
            'title' => 'What the registered activity covers',
            'items' => [
                'Oversight and management of the company\'s own business units',
                'Strategic and organisational planning and decision-making',
                'Coordination of resources across business areas',
                'Exercise of rights attached to holdings in other companies',
            ],
        ],
        'approach' => [
            ['title' => 'One standard of governance', 'text' => 'Every business area is held to the same expectations of oversight, documentation and accountability.'],
            ['title' => 'Clear responsibilities', 'text' => 'Decision rights and responsibilities are defined, so that it is always clear who is accountable for what.'],
            ['title' => 'Measured development', 'text' => 'New activity is introduced in stages, each of which has to justify the next.'],
            ['title' => 'Reliable reporting', 'text' => 'Records are kept to a standard that supports statutory reporting and informed decision-making.'],
        ],
        'context' => [
            'title' => 'Corporate governance in Poland',
            'paragraphs' => [
                'Polish limited liability companies are governed by the Commercial Companies Code, which sets out the roles of the management board and shareholders and the obligations attached to them, including the filing of annual financial statements with the National Court Register.',
                'Across Europe, expectations of corporate transparency continue to grow, from beneficial ownership registers to reporting duties. A clear head-office function is the natural way for a company to meet them consistently.',
            ],
        ],
        'considerations' => [
            'Head-office activities are internal to the company and its holdings; they are not offered as a service to third parties.',
            'Details of holdings and of the management board are available from the public National Court Register.',
        ],
        'faq' => [
            ['q' => 'What does "activities of head offices" mean?', 'a' => 'It is the official classification for the oversight, planning and management of a company\'s own units and holdings.'],
            ['q' => 'Does RAVHOLD hold shares in other companies?', 'a' => 'Yes. According to the National Court Register, RAVHOLD holds 50 shares in another Polish limited liability company. The register is the authoritative source for current details.'],
            ['q' => 'Is corporate management offered as a service?', 'a' => 'No. Head-office activities relate to the company\'s own organisation and holdings. Advisory work for other businesses falls under business consulting.'],
        ],
        'cta' => [
            'title' => 'Contact the management office.',
            'text' => 'Corporate and governance matters can be raised through our enquiry form, which is reviewed by the management office.',
        ],
        'caption' => 'Illustrative: a corporate office interior. The image does not depict RAVHOLD premises.',
    ],
    [
        'slug' => 'recruitment-and-employment',
        'name' => 'Recruitment & Employment',
        'short' => 'Employment placement activities — matching professional candidates with suitable roles.',
        'pkd' => ['78.10.Z'],
        'image' => 'recruitment',
        'status' => 'registered',
        'seo_title' => 'Recruitment & Employment Placement',
        'seo_description' => 'RAVHOLD Sp. z o.o. is registered for employment placement activities: identifying, assessing and introducing candidates for roles with care and fairness.',
        'hero_title' => 'Placing people well is a matter of care and judgement.',
        'hero_lead' => 'Employment placement is part of RAVHOLD\'s registered scope. We approach it as a responsibility to candidates and employers alike, grounded in fairness, confidentiality and compliance.',
        'intro' => [
            'The registered activity covers employment placement: listing vacancies, identifying and assessing candidates, and referring them to employers. It does not cover temporary staffing or the provision of workers to other businesses, which is no longer part of the company\'s registered scope.',
            'Recruitment belongs in a diversified company because every business area depends on people. The care RAVHOLD takes in governance and documentation applies equally to how candidates and their personal data are treated.',
        ],
        'scope' => [
            'title' => 'What the registered activity covers',
            'items' => [
                'Listing employment vacancies and identifying candidates',
                'Assessment and selection of candidates for roles',
                'Referral and placement of candidates with employers',
                'Excludes temporary staffing and provision of workers',
            ],
        ],
        'approach' => [
            ['title' => 'Fairness and equal treatment', 'text' => 'Candidates are assessed on relevant criteria only, consistent with Polish and European rules on non-discrimination.'],
            ['title' => 'Protection of personal data', 'text' => 'Candidate information is processed lawfully, kept confidential and retained no longer than necessary, in line with the GDPR.'],
            ['title' => 'Transparency with candidates', 'text' => 'Candidates are told clearly how their information will be used and with whom it may be shared.'],
        ],
        'context' => [
            'title' => 'Recruitment in Poland and the European Union',
            'paragraphs' => [
                'Employment placement in Poland is regulated by legislation on the labour market and employment agencies. Agencies providing such services must be entered in the register maintained by the competent regional authorities.',
                'Across the European Union, recruitment practices are shaped by data protection law, equal treatment rules and growing expectations of transparency, particularly where candidates cross borders.',
            ],
        ],
        'considerations' => [
            'Employment agency services in Poland require entry in the register of employment agencies (KRAZ). Please confirm the current registration status before any engagement.',
            'Temporary staffing and the provision of workers to third parties are not part of the company\'s registered scope.',
        ],
        'faq' => [
            ['q' => 'Does RAVHOLD provide temporary workers?', 'a' => 'No. Temporary staffing and the provision of workers are not part of the company\'s current registered scope.'],
            ['q' => 'Do candidates pay for placement?', 'a' => 'As a rule, no. Polish law generally prohibits employment agencies from charging candidates for placement services.'],
            ['q' => 'Is RAVHOLD entered in the register of employment agencies?', 'a' => 'Registration status should be confirmed before any engagement. Please raise this when submitting an enquiry.'],
        ],
        'cta' => [
            'title' => 'Enquire about recruitment.',
            'text' => 'Employers and candidates may use our enquiry form to describe their requirements. Please do not include sensitive personal data in your first message.',
        ],
        'caption' => 'Illustrative: a professional interview setting. The image does not depict RAVHOLD staff or candidates.',
    ],
    [
        'slug' => 'public-relations-and-communications',
        'name' => 'Public Relations & Communications',
        'short' => 'Public relations and corporate communication activities.',
        'pkd' => ['73.30.B'],
        'image' => 'public-relations',
        'status' => 'registered',
        'seo_title' => 'Public Relations & Corporate Communications',
        'seo_description' => 'RAVHOLD Sp. z o.o. is registered for public relations and communication activities, approached with accuracy, clarity and respect for verified information.',
        'hero_title' => 'Communication that says what is true, and says it clearly.',
        'hero_lead' => 'Public relations and communication activities are part of RAVHOLD\'s registered scope. Our principle is simple: corporate communication should be accurate, measured and verifiable.',
        'intro' => [
            'The registered activity covers public relations and communication: shaping how an organisation presents itself to the public, the media, partners and other stakeholders. It encompasses corporate messaging, communication planning and the preparation of materials.',
            'In a diversified company, consistent communication is part of governance. It ensures that each business area is described accurately and that public statements are limited to what can be supported by facts.',
        ],
        'scope' => [
            'title' => 'What the registered activity covers',
            'items' => [
                'Public relations and corporate communication activities',
                'Planning and coordination of communication with stakeholders',
                'Preparation of corporate statements and communication materials',
                'Support for reputation and stakeholder relations',
            ],
        ],
        'approach' => [
            ['title' => 'Accuracy above impression', 'text' => 'Statements are limited to what can be verified. Claims that cannot be supported are not made.'],
            ['title' => 'Clarity of message', 'text' => 'Communication is written to be understood, avoiding exaggeration and unnecessary jargon.'],
            ['title' => 'Consistency', 'text' => 'Messages are aligned across channels and over time, so that stakeholders receive a coherent picture.'],
        ],
        'context' => [
            'title' => 'Corporate communication in Europe',
            'paragraphs' => [
                'European rules on unfair commercial practices, consumer protection and, increasingly, sustainability-related claims place clear limits on what organisations may say about themselves. Accuracy is no longer only good practice; it is a legal expectation.',
                'At the same time, stakeholders expect organisations to communicate openly and consistently. The value of good communication lies in trust built over time.',
            ],
        ],
        'considerations' => [
            'Communication activity respects Polish and European rules on advertising, unfair competition and the protection of personal data.',
            'Engagements are agreed individually, with scope and approval processes confirmed in writing.',
        ],
        'faq' => [
            ['q' => 'What does the registered communication activity include?', 'a' => 'Public relations and communication activities, including communication planning, corporate messaging and the preparation of materials.'],
            ['q' => 'Does this include advertising or media buying?', 'a' => 'No. Advertising agency and media representation activities are classified separately and are not part of this registered activity.'],
            ['q' => 'How are communication enquiries handled?', 'a' => 'Each enquiry is reviewed individually, and any engagement is agreed with a defined scope and approval process.'],
        ],
        'cta' => [
            'title' => 'Discuss a communication matter.',
            'text' => 'Use our enquiry form to describe your organisation and the communication matter in question. Enquiries are reviewed individually.',
        ],
        'caption' => 'Illustrative: a corporate communication setting. The image does not depict RAVHOLD activities.',
    ],
    [
        'slug' => 'professional-and-technical-services',
        'name' => 'Professional & Technical Services',
        'short' => 'Other professional, scientific and technical activities, together with accounting and bookkeeping.',
        'pkd' => ['74.99.Z', '69.20.A'],
        'image' => 'professional-services',
        'status' => 'registered',
        'seo_title' => 'Professional, Technical and Accounting Services',
        'seo_description' => 'RAVHOLD Sp. z o.o. is registered for other professional and technical activities and for accounting and bookkeeping, carried out under Polish accounting law.',
        'hero_title' => 'Precision in the work that keeps a business in order.',
        'hero_lead' => 'Other professional, scientific and technical activities, together with accounting and bookkeeping, are part of RAVHOLD\'s registered scope. Both rest on accuracy, method and careful records.',
        'intro' => [
            'This area brings together two registered activities. The first covers professional, scientific and technical work not classified elsewhere, such as specialist expert assistance and advisory work outside other classifications. The second covers accounting and bookkeeping: recording transactions, maintaining accounts and preparing financial records.',
            'These activities support a diversified company from within. Reliable books and careful professional work are the basis on which every other business area can be governed and reported on with confidence.',
        ],
        'scope' => [
            'title' => 'What the registered activities cover',
            'items' => [
                'Other professional, scientific and technical activities not classified elsewhere',
                'Specialist consultancy and expert assistance outside other classifications',
                'Bookkeeping and the recording of business transactions',
                'Preparation of accounts and financial records',
            ],
        ],
        'approach' => [
            ['title' => 'Method and accuracy', 'text' => 'Work is carried out methodically, with attention to detail and with every entry traceable to its source.'],
            ['title' => 'Compliance with accounting law', 'text' => 'Accounting work follows the Polish Accounting Act and related regulations, including requirements for documentation and retention.'],
            ['title' => 'Confidentiality', 'text' => 'Financial and business information is handled securely and disclosed only where required or authorised.'],
        ],
        'context' => [
            'title' => 'Accounting and professional work in Poland',
            'paragraphs' => [
                'Accounting in Poland is governed by the Accounting Act, supplemented by tax regulations and, increasingly, by electronic reporting obligations such as structured tax files and the national e-invoicing system.',
                'These requirements reward organisations that keep orderly, complete and timely records. Careful bookkeeping is both a statutory duty and the foundation of sound management.',
            ],
        ],
        'considerations' => [
            'Accounting and bookkeeping are performed in accordance with Polish accounting regulations.',
            'Statutory audit and tax advisory services are reserved professions in Poland and are not part of this activity.',
            'Engagements, where undertaken, are agreed individually with scope and responsibilities confirmed in writing.',
        ],
        'faq' => [
            ['q' => 'Does RAVHOLD carry out statutory audits?', 'a' => 'No. Statutory audit is a reserved profession in Poland and is not part of the company\'s registered activities.'],
            ['q' => 'What does "other professional and technical activities" mean?', 'a' => 'It is an official classification for professional, scientific and technical work that is not covered by more specific codes.'],
            ['q' => 'How are enquiries in this area handled?', 'a' => 'Each enquiry is reviewed individually, and any engagement is agreed with a defined scope.'],
        ],
        'cta' => [
            'title' => 'Enquire about professional services.',
            'text' => 'Describe your organisation and the matter in question through our enquiry form. The management office reviews each enquiry individually.',
        ],
        'caption' => 'Illustrative: a professional working environment. The image does not depict RAVHOLD premises.',
    ],
];
