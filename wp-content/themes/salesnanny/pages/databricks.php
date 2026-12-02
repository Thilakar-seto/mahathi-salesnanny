<?php
/**
 * <app-databricks> — Databricks page (v8 design: "Talk to Your Data").
 * Converted from databricks-page-v8.html; FAQ items come from inc/data/databricks.php
 * (they also feed the FAQPage schema). The previous v1 page is backed up in git history.
 */
if (!defined('ABSPATH')) { exit; }
?>
<!-- HERO -->
<section class="hero" aria-labelledby="hero-heading">
  <div class="container-fluid px-4">
    <div class="hero-copy">
      <div class="hero-eyebrow">Databricks Bronze Partner</div>
      <h1 id="hero-heading">Talk to Your Data. Turn Questions into Decisions.</h1>
      <p class="hero-sub">Give business users the power to ask questions in plain English, explore answers and make informed decisions. A modern data architecture should deliver a modern business experience. Mahathi enables Data Conversations in your Databricks environment, and delivers the migration, reconciliation and governance that make every answer traceable to trusted enterprise data.</p>
      <div class="hero-cta"><a href="<?= esc_url(mh_url('/contact-us')) ?>" class="btn btn-dark">Talk to a Databricks Expert</a><a class="btn btn-outline" href="#experience">See Client Results</a></div>
    </div>
    <div class="hero-image has-badge"><img class="hero-photo" width="696" height="464" fetchpriority="high" decoding="async" src="<?= mh_asset_url($heroImageSrc) ?>" alt="Business team exploring a Talk to Data conversation with a loss ratio chart on a laptop"><img class="hero-badge" width="130" height="129" decoding="async" src="<?= mh_asset_url($badgeSrc) ?>" alt="Databricks Brickbuilder Partner Network Bronze partner badge"></div>
  </div>
</section>

<!-- STATS -->
<section class="stats" aria-label="Mahathi Databricks proof points">
  <div class="container">
    <div class="stats-grid">
      <div class="stat"><div class="n">40<b>+</b></div><div class="l">Databricks certified practitioners</div></div>
      <div class="stat"><div class="n">5M<b>+</b></div><div class="l">Insurance transactions migrated to Delta Lake</div></div>
      <div class="stat"><div class="n">10<b>+</b></div><div class="l">Successful engagements</div></div>
      <div class="stat"><div class="n">5<b>+</b></div><div class="l">Reusable accelerators</div></div>
    </div>
  </div>
</section>

<!-- INDUSTRY CHALLENGES -->
<section class="sec challenges" id="challenges">
  <div class="container">
    <span class="eyebrow" style="text-align:center;display:block">Industry Challenges</span>
    <h2 class="h2">Why business users still wait for trusted answers</h2>
    <p class="intro">Disconnected data, conflicting numbers and reporting queues keep business users waiting. Turning questions into decisions takes trusted data, business context and the freedom to explore.</p>
    <div class="grid3">
      <article class="card"><div class="tile"><svg viewBox="0 0 24 24"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg></div><h3>Fragmented Data. Incomplete Answers.</h3><p>Policy, claims, billing and distribution data sit across disconnected systems. Business questions require a connected view of the enterprise.</p></article>
      <article class="card"><div class="tile"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></div><h3>Modern Platform. Legacy Experience.</h3><p>Data moves to the Lakehouse, but users still depend on static dashboards, spreadsheets and specialists to answer everyday questions.</p></article>
      <article class="card"><div class="tile"><svg viewBox="0 0 24 24"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1"/></svg></div><h3>Every Question Joins a Queue</h3><p>Information requests arrive by email and take days to answer. Each follow-up creates more manual work and delays decisions.</p></article>
      <article class="card"><div class="tile"><svg viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg></div><h3>Numbers That Do Not Match</h3><p>Conflicting figures and inconsistent KPI definitions undermine confidence. Data must be reconciled and grounded in agreed business meaning.</p></article>
      <article class="card"><div class="tile"><svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div><h3>Answers Without a Clear Source</h3><p>Business users need to understand which data, definitions and query produced an answer, and receive only the information they are authorized to access.</p></article>
      <article class="card"><div class="tile"><svg viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg></div><h3>Migration Risk Slows Progress</h3><p>Unclear dependencies, legacy reporting logic and uncertain data quality make modernization difficult to scope and execute with confidence.</p></article>
    </div>
  </div>
</section>

<!-- MAHATHI EXPERIENCE -->
<section class="exp" id="experience">
  <div class="container">
    <span class="eyebrow" style="text-align:center;display:block">Mahathi Experience</span>
    <h2 class="h2">Enterprise results: faster answers, trusted numbers</h2>
    <p class="intro"><strong style="color:var(--ink)">Trusted Data. Faster Answers. Proven Delivery.</strong><br>Our Databricks experience connects platform modernization with better access to business information—building the trusted data foundation for Data Conversations.</p>
    <div class="pills" role="list">
      <button type="button" class="cap-pill active" data-mh-action="scrollToCap" data-mh-args="[&quot;case-1&quot;]">One Governed View</button>
      <button type="button" class="cap-pill" data-mh-action="scrollToCap" data-mh-args="[&quot;case-2&quot;]">Reporting Wait</button>
      <button type="button" class="cap-pill" data-mh-action="scrollToCap" data-mh-args="[&quot;case-3&quot;]">Clear Path</button>
      <button type="button" class="cap-pill" data-mh-action="scrollToCap" data-mh-args="[&quot;case-4&quot;]">Faster Answers</button>
    </div>
    <div class="grid2">
      <article class="case" id="case-1">
        <div class="case-top">
          <div class="ico"><svg viewBox="0 0 24 24"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>
          <span class="tag">Fortune 500 insurance company · $10B+ annual revenue</span>
        </div>
        <div class="case-body">
          <h3>One Governed View Across the Enterprise</h3>
          <p>Unified data from four operating units and 35+ source systems into one governed Lakehouse. AI-assisted conversion of 1,200+ legacy queries and automated reconciliation established a consistent foundation for reporting and business decisions—with 75% lower platform cost.</p>
          <div class="res"><span>75%</span> lower platform cost</div>
        </div>
      </article>
      <article class="case" id="case-2">
        <div class="case-top">
          <div class="ico"><svg viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg></div>
          <span class="tag">Insurance company business division · $1B+ annual revenue</span>
        </div>
        <div class="case-body">
          <h3>Business Insights Without the Reporting Wait</h3>
          <p>Built curated data tables supporting 5M+ annual transactions and rebuilt 400+ SSRS reports in Power BI on Databricks SQL. Business users validated the reports, reducing refresh times from hours to minutes and manual effort by 60%.</p>
          <div class="res"><span>60%</span> less manual effort</div>
        </div>
      </article>
      <article class="case" id="case-3">
        <div class="case-top">
          <div class="ico"><svg viewBox="0 0 24 24"><circle cx="6" cy="12" r="2.5"/><circle cx="18" cy="6" r="2.5"/><circle cx="18" cy="18" r="2.5"/><path d="M8.2 11l7.6-4M8.2 13l7.6 4"/></svg></div>
          <span class="tag">Public utilities company · $1B+ annual revenue</span>
        </div>
        <div class="case-body">
          <h3>A Clear Path to Trusted Data</h3>
          <p>Assessed an aging platform holding 12 TB of data for 500K+ customers. Mapped dependencies across 150+ jobs and reports and delivered an approved, risk-ranked modernization roadmap in eight weeks—clarifying the path to a reliable foundation for future analytics.</p>
          <div class="res"><span>8 weeks</span> to an approved roadmap</div>
        </div>
      </article>
      <article class="case" id="case-4">
        <div class="case-top">
          <div class="ico"><svg viewBox="0 0 24 24"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></div>
          <span class="tag">Regional insurance group · Five companies, $5B+ revenue</span>
        </div>
        <div class="case-body">
          <h3>From Manual Requests to Faster Answers</h3>
          <p>Created a library of converted queries and used AI to match incoming email requests to the right query, with analyst review before delivery. Turnaround improved from days to the same day, with 70% of requests automatically matched—a practical step toward easier access to trusted answers.</p>
          <div class="res"><span>70%</span> of requests matched automatically</div>
        </div>
      </article>
    </div>
  </div>
</section>

<!-- HOW WE BUILD CONFIDENCE -->
<section class="sec approach" id="approach">
  <div class="container">
    <span class="eyebrow" style="text-align:center;display:block">From Trusted Data to Data Conversations</span>
    <h2 class="h2">How We Build Confidence in Every Answer</h2>
    <p class="intro">Trust starts with reconciled data and extends to how questions are understood, information is accessed and answers are produced. Mahathi brings purpose-built accelerators to each step.</p>
    <div class="grid3">
      <div class="step"><div class="n">01</div><div class="stage">Completeness</div><h3>Account for every source record</h3><p>Compare record counts and match records between source systems and Databricks. Identify missing, extra or duplicate records after each load.</p><div class="acc"><b>Accelerator:</b> Data Match Engine</div><div class="conf">Confidence that the data is complete.</div></div>
      <div class="step"><div class="n">02</div><div class="stage">Accuracy</div><h3>Reconcile the values behind the numbers</h3><p>Compare source and target values, reconcile key totals within business-approved tolerances and investigate differences so the right owners can resolve them.</p><div class="acc"><b>Accelerators:</b> Data Match Engine · AI Root-Cause Finder</div><div class="conf">Confidence that the numbers hold up.</div></div>
      <div class="step"><div class="n">03</div><div class="stage">Business Meaning</div><h3>Make the metrics mean the same thing</h3><p>Convert legacy queries, validate their results and confirm KPI definitions with business owners—from earned premium and incurred losses to loss ratios.</p><div class="acc"><b>Accelerators:</b> AI SQL Converter · Sign-off Dashboard</div><div class="conf">Confidence that the answer reflects the business.</div></div>
      <div class="step"><div class="n">04</div><div class="stage">Business Context</div><h3>Connect everyday questions to agreed definitions</h3><p>Configure Talk to Data around your terminology, KPIs and data relationships. Validate representative questions with business users and clarify ambiguous requests.</p><div class="acc"><b>Accelerator:</b> Talk to Data</div><div class="conf">Ask in your language. Explore in your business context.</div></div>
      <div class="step"><div class="n">05</div><div class="stage">Governed Access</div><h3>Carry access controls into the conversation</h3><p>Connect Talk to Data to governed datasets and apply the user’s authorized permissions. Business users explore within the enterprise’s access rules.</p><div class="acc"><b>Accelerator:</b> Talk to Data<br><b>Platform foundation:</b> Databricks Unity Catalog</div><div class="conf">More freedom to explore, with the same access rules.</div></div>
      <div class="step"><div class="n">06</div><div class="stage">Traceable Answers</div><h3>Show what sits behind the response</h3><p>Present answers through clear charts and tables, with the underlying query and governed source available for review. Users can inspect the answer and explore further through follow-up questions.</p><div class="acc"><b>Accelerator:</b> Talk to Data</div><div class="conf">Turn questions into decisions with evidence behind the answer.</div></div>
    </div>
  </div>
</section>

<!-- CTA PANEL -->
<div class="cta-wrap" id="contact">
  <div class="container">
    <div class="cta">
      <div>
        <span class="eyebrow">Get in touch</span>
        <h2>Turn your data into decisions</h2>
        <p>Tell us where reporting and reconciliation slow your decisions down. Our solutions specialists will come back with the questions needed to scope the work.</p>
      </div>
      <a class="btn btn-sage" href="<?= esc_url(mh_url('/contact-us')) ?>">Speak to our team
        <svg class="arrow" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 8h10M9 4l4 4-4 4"/></svg></a>
    </div>
  </div>
</div>

<!-- FAQ -->
<section class="sec" id="faq" style="padding-top:0">
  <div class="container">
    <span class="eyebrow" style="text-align:center;display:block">FAQ</span>
    <h2 class="h2" style="margin-bottom:56px">Questions leaders ask before they migrate</h2>
    <div class="faq">
      <?php foreach (mh_list($faqs) as $i => $item) : $open = (0 === $i); ?>
        <div class="faq-item<?= $open ? ' open' : '' ?>"><button class="faq-summary" type="button" aria-expanded="<?= $open ? 'true' : 'false' ?>" data-mh-action="toggleFaq"><?= mh_e($item['question'] ?? null) ?> <span class="faq-icon" aria-hidden="true"><?= $open ? '×' : '+' ?></span></button><div class="faq-answer<?= $open ? ' is-open' : '' ?>">
          <?php foreach (mh_list($item['answerParas'] ?? null) as $para) : ?>
            <?= mh_e($para) ?>
          <?php endforeach; ?>
        </div></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
