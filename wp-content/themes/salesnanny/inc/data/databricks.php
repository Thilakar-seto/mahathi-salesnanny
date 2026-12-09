<?php
/**
 * Data for the <app-databricks> component (v8 design, /databricks).
 * The FAQ also feeds the FAQPage schema (inc/seo.php). The previous v1 data is backed up in git history.
 */
return [
    'heroImageSrc' => '/assets/images/databricks-v8-hero.webp',
    'badgeSrc' => '/assets/images/bronze-badge.png',
    'faqs' => [
        [
            'question' => 'Why Databricks for enterprise data?',
            'answerParas' => [
                'Databricks brings reporting, governance and AI onto one Lakehouse. Mahathi uses it to move enterprises from fragmented warehouses to one governed platform, and proves the migrated numbers match.',
            ],
        ],
        [
            'question' => 'What should leaders ask before they migrate to Databricks?',
            'answerParas' => [
                'Ask what each stage delivers and whether it can be checked before the next one starts. The migration runs in four stages: assess and plan to a modernization roadmap, migrate and build a Lakehouse foundation, validate and operate on trusted data, then analyze and innovate with governed self-service.',
            ],
        ],
        [
            'question' => 'How long does a Databricks implementation take?',
            'answerParas' => [
                'Timelines depend on scope. A Databricks readiness assessment took 8 weeks from assessment to an approved, phased roadmap, mapping 150+ jobs and reports.',
            ],
        ],
        [
            'question' => 'How do you prove the migrated numbers match?',
            'answerParas' => [
                'We check three levels of proof on every data load: completeness, accuracy and business meaning. Every converted query must give the same answer as legacy, and business owners verify the KPIs they rely on.',
            ],
        ],
        [
            'question' => 'How does Mahathi find out why a number is off?',
            'answerParas' => [
                'AI and data lineage show why. The issue goes to its owner with full context, and only the affected data is re-run.',
            ],
        ],
        [
            'question' => 'What about data governance?',
            'answerParas' => [
                'Unity Catalog provides governance. Every table has audit-ready proof behind each sign-off, and the sign-off dashboard shows match status for every table in one live view.',
            ],
        ],
        [
            'question' => 'Can we continue using existing BI tools?',
            'answerParas' => [
                'Reports can be rebuilt on Databricks SQL and validated with business users. In one engagement, 400+ SSRS reports were rebuilt in Power BI on Databricks SQL, and refresh time dropped from hours to minutes.',
            ],
        ],
        [
            'question' => 'How much will this cost?',
            'answerParas' => [
                'Cost depends on scope. A readiness assessment sizes migration cost and risk before you commit. For one Fortune 500 enterprise, consolidating four operating units on one Lakehouse brought 75% lower platform cost.',
            ],
        ],
        [
            'question' => 'What does Mahathi bring from week one?',
            'answerParas' => [
                'The same process and tools from week one: a data match engine, an AI SQL converter, an AI root-cause finder and a sign-off dashboard, so go-live stays on track.',
            ],
        ],
    ],
];
