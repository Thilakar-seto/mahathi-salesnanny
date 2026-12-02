<?php
/**
 * Data for the <app-dashboard> component (converted from src/app/dashboard/dashboard.component.ts).
 */
return [
    /*
     * Home hero carousel (replaces the old background video).
     * Each slide: accent colour, photo (swap 'image' when the final pictures arrive),
     * copy, chips, CTAs and the animated concept card on the right ('visual').
     * 'href' => '' hides the secondary button until the topic page exists.
     */
    'heroSlides' => [
        [
            'key'      => 'overhead',
            'accent'   => '#94A88C',
            'accent2'  => '#76A379',
            'image'    => 'images/Future-of-AI.jpg',
            'imageAlt' => 'Robotic hand connecting automated software services around an AI core',
            'tab'      => 'Software Overhead',
            'eyebrow'  => 'Managed Platform Operations',
            'title'    => 'Eliminate Software <em>Management Overhead.</em>',
            'sub'      => 'Upgrades, patches, licences and integrations take the hours your teams should spend on policyholders. Mahathi runs the platform layer end to end, so your people stay on the business.',
            'chips'    => ['Upgrades &amp; patching handled', 'Integrations monitored', 'One accountable team'],
            'cta2'     => ['label' => 'How we run it', 'href' => ''],
        ],
        [
            'key'      => 'connected',
            'accent'   => '#7FB6CC',
            'accent2'  => '#AECFDD',
            'image'    => 'images/Ai_Services.jpeg',
            'imageAlt' => 'Glowing circuit network connecting systems to one intelligent core',
            'tab'      => 'Connected Insurance',
            'eyebrow'  => 'InsuranceAI Ecosystem',
            'title'    => 'Connected Insurance. <em>Built for Agility.</em>',
            'sub'      => 'One intelligent layer across the whole insurance operation. It reads the mail, works the submission, opens the claim and answers the data question, over the policy and claims systems you already run.',
            'chips'    => ['Six layers, one ecosystem', 'Your systems stay the record', 'A person approves what matters'],
            'cta2'     => ['label' => 'Explore InsuranceAI', 'href' => 'https://insuresai.netlify.app/', 'external' => true],
        ],
        [
            'key'      => 'saas',
            'accent'   => '#D07A8B',
            'accent2'  => '#B55A6B',
            'image'    => 'images/unnamed.jpg',
            'imageAlt' => 'Flowing waves of colourful data released across a dark grid',
            'tab'      => 'Break Free from SaaS',
            'eyebrow'  => 'Own Your Platform',
            'title'    => 'Break Free <em>from SaaS.</em>',
            'sub'      => 'Stop renting the core of your business. We build and run insurance platforms inside your environment, so you own the code, the data and the roadmap, and per-seat pricing stops setting your limits.',
            'chips'    => ['Your code, your IP', 'Runs in your cloud', 'No vendor lock-in'],
            'cta2'     => ['label' => 'See the approach', 'href' => ''],
        ],
        [
            'key'      => 'underwrite',
            'accent'   => '#E76F3E',
            'accent2'  => '#F2A176',
            'image'    => 'images/linkedIN-1920x1080-1.jpg',
            'imageAlt' => 'Underwriter reviewing risk dashboards and documents on a digital workbench',
            'tab'      => 'Underwrite Smarter',
            'eyebrow'  => 'AI-Assisted Underwriting',
            'title'    => 'Underwrite Smarter. <em>Decide Faster.</em>',
            'sub'      => 'One underwriting workbench over every policy system. AI reads the submission, pulls the data and flags the risk, and your underwriter makes the call with everything in one view.',
            'chips'    => ['Submission intake automated', 'Risk signals in one view', 'Underwriter in control'],
            'cta2'     => ['label' => 'See the workbench', 'href' => ''],
        ],
    ],
    // Service quick links shown in the strip under the hero.
    'heroQuickLinks' => [
        ['label' => 'Integrated Mailroom', 'href' => '/integrated-mailroom'],
        ['label' => 'Workbench Solutions', 'href' => '/workbench-solution'],
        ['label' => 'Compliance as a Service', 'href' => '/compliance'],
        ['label' => 'SIU &amp; Investigative Services', 'href' => '/siu-investigative'],
        ['label' => 'Litigation Support Services', 'href' => '/litigation'],
    ],
    'currentTabIndex' => 0,
    'dashboardTabs' => [
        [
            'label' => 'WORKERS COMP',
            'active' => true,
        ],
        [
            'label' => 'P&C AND PERSONAL LINES',
        ],
        [
            'label' => 'Managed Care Organizations',
        ],
        [
            'label' => 'LIFE & ANNUITY',
        ],
        [
            'label' => 'HEALTHCARE SOLUTIONS',
        ],
        [
            'label' => 'Reinsurance',
        ],
    ],
    'dashboardHeading' => '',
    'dashboardGridItems' => [],
    'dashboardHeadingMap' => [
        '0' => 'We bring over a decade of deep Workers\' Comp expertise supporting 30+ carriers',
        '1' => 'Combining broad experience across the insurance value chain and exceptional technical capabilities',
        '2' => 'Helping claims examiners and supervisors manage total claims expenses across claims and files',
        '3' => 'Delivered unified insurance portals streamlining experiences for Underwriters, Policyholders, Agents, Providers, and Third Parties',
        '4' => 'Bringing deep experience in Payor and PBM domains, delivering solutions across claims processing',
        '5' => 'A modular, à la carte regulatory and compliance practice purpose-built for Workers\' Compensation carriers, TPAs, self-insureds, MGAs',
    ],
    'dashboardGridMap' => [
        '0' => [
            [
                'type' => 'image',
                'image' => 'assets/images/workers_comp_1.jpg',
            ],
            [
                'type' => 'card',
                'label' => 'Carrier Enablement at Scale',
                'link' => '#',
                'color' => '#f5f5f5',
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/workers_comp_2.jpg',
            ],
            [
                'type' => 'card',
                'label' => 'Policy Administration',
                'link' => '#',
                'color' => '#e8f0fe',
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/workers_comp_3.jpg',
            ],
            [
                'type' => 'card',
                'label' => 'Billing Solutions',
                'link' => '#',
                'color' => '#fff3e0',
            ],
            [
                'type' => 'card',
                'label' => 'Claims Management',
                'link' => '#',
                'color' => '#e0f7fa',
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/workers_comp_4.jpg',
            ],
            [
                'type' => 'card',
                'label' => 'Investigative Services',
                'link' => '#',
                'color' => '#fce4ec',
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/workers_comp_5.jpg',
            ],
            [
                'type' => 'card',
                'label' => 'Medical & Pharmacy Management',
                'link' => '#',
                'color' => '#f3e5f5',
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/workers_comp_6.jpg',
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/workers_comp_7.jpg',
            ],
            [
                'type' => 'card',
                'label' => 'Litigation Management',
                'link' => '#',
                'color' => '#ede7f6',
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/workers_comp_8.jpg',
            ],
            [
                'type' => 'card',
                'label' => 'Regulatory & Compliance',
                'link' => '#',
                'color' => '#e0f2f1',
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/workers_comp_9.jpg',
            ],
            [
                'type' => 'card',
                'label' => 'Loss Control Services',
                'link' => '#',
                'color' => '#fffde7',
            ],
        ],
        '1' => [
            [
                'type' => 'card',
                'label' => 'Admitted Package Lines',
                'link' => '#',
                'color' => '#fffde7',
                'rowSpan' => 2,
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/pcpl1.jpg',
            ],
            [
                'type' => 'card',
                'label' => 'Exess & Surplus',
                'link' => '#',
                'color' => '#e0f7fa',
                'rowSpan' => 2,
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/pcpl2.jpg',
            ],
            [
                'type' => 'card',
                'label' => 'Specialty Products',
                'link' => '#',
                'color' => '#f3e5f5',
                'rowSpan' => 2,
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/pcpl3.jpg',
            ],
            [
                'type' => 'card',
                'label' => 'Service Center Enablement',
                'link' => '#',
                'color' => '#fce4ec',
                'rowSpan' => 2,
            ],
            [
                'type' => 'card',
                'label' => 'Claims,Policy & Billing Management',
                'link' => '#',
                'color' => '#e0f7fa',
                'rowSpan' => 2,
            ],
            [
                'type' => 'card',
                'label' => 'Litigation Management',
                'link' => '#',
                'color' => '#fffde7',
                'rowSpan' => 2,
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/pcpl4.jpg',
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/pcpl5.jpg',
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/workers_comp_7.jpg',
            ],
        ],
        '2' => [
            [
                'type' => 'card',
                'label' => 'Medication Intervention',
                'link' => '#',
                'color' => '#e0f7fa',
                'colSpan' => 2,
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/mco1.jpg',
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/workers_comp_6.jpg',
            ],
            [
                'type' => 'card',
                'label' => 'Case Management Optimization',
                'link' => '#',
                'color' => '#f3e5f5',
                'colSpan' => 2,
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/mco2.jpg',
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/workers_comp_5.jpg',
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/mco3.jpg',
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/workers_comp_7.jpg',
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/mco4.jpg',
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/mco5.jpg',
            ],
            [
                'type' => 'card',
                'label' => 'PBM Accelerators​',
                'link' => '#',
                'color' => '#e0f2f1',
                'colSpan' => 2,
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/mco6.jpg',
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/workers_comp_4.jpg',
            ],
            [
                'type' => 'card',
                'label' => 'Revenue Loss Prevention​',
                'link' => '#',
                'color' => '#fffde7',
                'colSpan' => 2,
            ],
        ],
        '3' => [
            [
                'type' => 'image',
                'image' => 'assets/images/workers_comp_2.jpg',
            ],
            [
                'type' => 'card',
                'label' => 'Claims Transformation​',
                'link' => '#',
                'color' => '#e0f2f1',
                'colSpan' => 2,
            ],
            [
                'type' => 'card',
                'label' => 'Digital Platform Management',
                'link' => '#',
                'color' => '#fffde7',
                'colSpan' => 2,
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/la1.jpg',
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/la6.jpg',
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/la2.jpg',
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/workers_comp_5.jpg',
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/la3.jpg',
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/workers_comp_7.jpg',
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/la4.jpg',
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/workers_comp_5.jpg',
            ],
            [
                'type' => 'card',
                'label' => 'Actuarial PracticeTransformation​​',
                'link' => '#',
                'color' => '#f3e5f5',
                'colSpan' => 2,
            ],
            [
                'type' => 'card',
                'label' => 'Insurance Modernization​',
                'link' => '#',
                'color' => '#e0f7fa',
                'colSpan' => 2,
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/la5.jpg',
            ],
        ],
        '4' => [
            [
                'type' => 'card',
                'label' => 'Core Healthcare Platform Management​',
                'link' => '#',
                'color' => '#e0f7fa',
                'colSpan' => 2,
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/hcs1.jpg',
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/hcs2.jpg',
            ],
            [
                'type' => 'card',
                'label' => 'Claims, Revenue & Financial Operations​',
                'link' => '#',
                'color' => '#e0f2f1',
                'colSpan' => 2,
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/hcs3.jpg',
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/workers_comp_6.jpg',
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/hcs4.jpg',
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/workers_comp_7.jpg',
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/hcs5.jpg',
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/hcs6.jpg',
            ],
            [
                'type' => 'card',
                'label' => 'Clinical,Pharmacy & Care Management​​',
                'link' => '#',
                'color' => '#f3e5f5',
                'colSpan' => 2,
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/hcs7.jpg',
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/hcs8.jpg',
            ],
            [
                'type' => 'card',
                'label' => 'Data, AI,Compliance & Risk​​',
                'link' => '#',
                'color' => '#e0f2f1',
                'colSpan' => 2,
            ],
        ],
        '5' => [
            [
                'type' => 'image',
                'image' => 'assets/images/workers_comp_1.jpg',
            ],
            [
                'type' => 'card',
                'label' => 'Policy Services',
                'link' => '#',
                'color' => '#f5f5f5',
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/workers_comp_2.jpg',
            ],
            [
                'type' => 'card',
                'label' => 'Billing Management',
                'link' => '#',
                'color' => '#e8f0fe',
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/workers_comp_3.jpg',
            ],
            [
                'type' => 'card',
                'label' => 'Agent Services',
                'link' => '#',
                'color' => '#fff3e0',
            ],
            [
                'type' => 'card',
                'label' => 'Administration Services',
                'link' => '#',
                'color' => '#e0f7fa',
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/workers_comp_4.jpg',
            ],
            [
                'type' => 'card',
                'label' => 'Pay-out Services',
                'link' => '#',
                'color' => '#fce4ec',
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/workers_comp_5.jpg',
            ],
            [
                'type' => 'card',
                'label' => 'Billing Services',
                'link' => '#',
                'color' => '#f3e5f5',
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/workers_comp_6.jpg',
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/workers_comp_7.jpg',
            ],
            [
                'type' => 'card',
                'label' => 'Finance & Accounting Services',
                'link' => '#',
                'color' => '#ede7f6',
            ],
            [
                'type' => 'image',
                'image' => 'assets/images/workers_comp_8.jpg',
            ],
            [
                'type' => 'card',
                'label' => 'Claim Management',
                'link' => '#',
                'color' => '#e0f2f1',
            ],
        ],
    ],
    'impactInterval' => null,
    'labelToCtaMap' => [
        'Carrier Enablement at Scale' => 'CarrierEnablementAtScale',
        'Policy Administration' => 'PolicyAdministration',
        'Billing Solutions' => 'BillingSolutions',
        'Claims Management' => 'ClaimsManagement',
        'Investigative Services' => 'InvestigativeServices',
        'Medical & Pharmacy Management' => 'MedicalPharmacyManagement',
        'Litigation Management' => 'LitigationManagement',
        'Regulatory & Compliance' => 'RegulatoryCompliance',
        'Loss Control Services' => 'LossControlServices',
        'Admitted Package Lines' => 'AdmittedPackageLines',
        'Exess & Surplus' => 'ExcessSurplus',
        'Specialty Products' => 'SpecialtyProducts',
        'Service Center Enablement' => 'ServiceCenterEnablement',
        'Claims,Policy & Billing Management' => 'ClaimsManagement',
        'Medication Intervention' => 'MedicationIntervention',
        'Case Management Optimization' => 'CaseManagementOptimization',
        'PBM Accelerators' => 'PBMAccelerators',
        'Revenue Loss Prevention' => 'RevenueLossPrevention',
        'Claims Transformation' => 'ClaimsTransformation',
        'Digital Platform Management' => 'DigitalPlatformManagement',
        'Actuarial PracticeTransformation' => 'ActuarialPracticeTransformation',
        'Insurance Modernization' => 'InsuranceModernization',
        'Core Healthcare Platform Management' => 'CoreHealthcarePlatformManagement',
        'Claims, Revenue & Financial Operations' => 'ClaimsRevenueFinancialOperations',
        'Clinical,Pharmacy & Care Management' => 'ClinicalPharmacyCareManagement',
        'Data, AI,Compliance & Risk' => 'DataAIComplianceRisk',
    ],
    'labelToRouteMap' => [
        'Carrier Enablement at Scale' => '/insurance/workers-compensation',
        'Policy Administration' => '/insurance/workers-compensation',
        'Billing Solutions' => '/insurance/workers-compensation',
        'Claims Management' => '/insurance/workers-compensation',
        'Investigative Services' => '/insurance/workers-compensation',
        'Medical & Pharmacy Management' => '/insurance/workers-compensation',
        'Litigation Management' => '/insurance/workers-compensation',
        'Regulatory & Compliance' => '/insurance/workers-compensation',
        'Loss Control Services' => '/insurance/workers-compensation',
        'Admitted Package Lines' => '/insurance/p-and-c-solution',
        'Exess & Surplus' => '/insurance/p-and-c-solution',
        'Specialty Products' => '/insurance/p-and-c-solution',
        'Service Center Enablement' => '/insurance/p-and-c-solution',
        'Claims,Policy & Billing Management' => '/insurance/p-and-c-solution',
        'Medication Intervention' => '/insurance/managed-care-organization',
        'Case Management Optimization' => '/insurance/managed-care-organization',
        'PBM Accelerators' => '/insurance/managed-care-organization',
        'Revenue Loss Prevention' => '/insurance/managed-care-organization',
        'Claims Transformation' => '/insurance/life-and-annuity',
        'Digital Platform Management' => '/insurance/life-and-annuity',
        'Actuarial PracticeTransformation' => '/insurance/life-and-annuity',
        'Insurance Modernization' => '/insurance/life-and-annuity',
        'Core Healthcare Platform Management' => '/healthcare',
        'Claims, Revenue & Financial Operations' => '/healthcare?tab=1#healthcare-tabs',
        'Clinical,Pharmacy & Care Management' => '/healthcare?tab=2#healthcare-tabs',
        'Data, AI,Compliance & Risk' => '/healthcare?tab=3#healthcare-tabs',
    ],
];
