<?php
/**
 * <app-v3-databricks> — Version 3 design (own URL: /v3/databricks).
 * Converted from Mahathi_Databricks_Page_v5_2.html; FAQ items come from inc/data/v3-databricks.php.
 */
if (!defined('ABSPATH')) { exit; }
?>
<!-- 1. Hero: risk + promise -->
<section class="hero" aria-labelledby="hero-heading">
  <div class="container-fluid px-4">
    <div class="hero-copy">
      <h1 id="hero-heading">Enterprise Databricks Implementation &amp; Migration Services</h1>
      <p class="hero-promise">One governed Lakehouse. Every migrated number proven before go-live.</p>
      <p class="hero-sub">Mahathi moves enterprise data from separate legacy warehouses to one Databricks Lakehouse. We convert legacy SQL with AI, reconcile every data load against the old system and rebuild reporting on Databricks SQL, so your leaders sign off on numbers they can trust.</p>
      <div class="hero-cta"><a href="#assessment" class="btn btn-dark">Book a Readiness Assessment</a><a class="btn btn-outline" href="#proof">See How We Prove the Numbers</a></div>
    </div>
    <div class="hero-image has-badge"><img class="hero-photo" width="696" height="464" fetchpriority="high" decoding="async" src="<?= mh_asset_url($heroImageSrc) ?>" alt="Two stacked green blocks joined by streams of light, showing separate data sources brought together on one platform"><img class="hero-badge" width="130" height="129" decoding="async" src="<?= mh_asset_url($badgeSrc) ?>" alt="Databricks Brickbuilder Partner Network Bronze partner badge"></div>
  </div>
</section>
<!-- 2. Proof points -->
<section class="numbers stats" aria-label="Mahathi Databricks proof points">
  <div class="container-fluid px-4">
    <div class="numbers-grid c4">
              <div class="num-cell"><div class="stat">40<span class="accent">+</span></div><h3>Databricks Certified Practitioners</h3></div>
              <div class="num-cell"><div class="stat">5M<span class="accent">+</span></div><h3>Insurance transactions migrated to Delta Lake</h3></div>
              <div class="num-cell"><div class="stat">10<span class="accent">+</span></div><h3>Successful engagements</h3></div>
              <div class="num-cell"><div class="stat">5<span class="accent">+</span></div><h3>Reusable accelerators</h3></div>
          </div>
  </div>
</section>
<!-- 3. Industry challenges -->
<section class="challenges">
  <div class="container-fluid px-4">
        <div class="sec-head"><h2 class="gw-section-title">Industry Challenges</h2><p>Most enterprise data estates grew one warehouse at a time. The result is siloed data, slow reports and numbers nobody fully trusts, and each of these makes the move to a modern platform harder to plan.</p></div>
        <div class="challenges-grid">
              <article class="challenge">
          <div class="ico" aria-hidden="true"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><ellipse cx="12" cy="5" rx="9" ry="3"></ellipse><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"></path><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"></path></svg></div>
          <h3>Fragmented Data Silos</h3>
          <p>Separate warehouses fed by many source systems each report different numbers. With no single source of truth, teams lose time checking data by hand.</p>
        </article>
              <article class="challenge">
          <div class="ico" aria-hidden="true"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg></div>
          <h3>Slow Reporting</h3>
          <p>Hundreds of legacy reports take hours to refresh. Teams spend much of their week preparing and checking data by hand.</p>
        </article>
              <article class="challenge">
          <div class="ico" aria-hidden="true"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg></div>
          <h3>Unknown Migration Risk</h3>
          <p>An aging platform holds large volumes of data, with no clear view of what runs where. Migration cost and risk cannot be sized.</p>
        </article>
              <article class="challenge">
          <div class="ico" aria-hidden="true"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7"></rect><rect x="14" y="3" width="7" height="7"></rect><rect x="14" y="14" width="7" height="7"></rect><rect x="3" y="14" width="7" height="7"></rect></svg></div>
          <h3>Rising Data Costs</h3>
          <p>Each operating unit runs its own warehouse. Platform cost and data duplication grow across units.</p>
        </article>
              <article class="challenge">
          <div class="ico" aria-hidden="true"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg></div>
          <h3>Data Reconciliation</h3>
          <p>Rounding, blank fields, dates, converted logic, late corrections and mismatched codes change the answer. Every mismatch becomes a debate, sign-off stalls and go-live dates slip.</p>
        </article>
              <article class="challenge">
          <div class="ico" aria-hidden="true"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="2"></rect><rect x="9" y="9" width="6" height="6"></rect><path d="M9 1v3M15 1v3M9 20v3M15 20v3M20 9h3M20 14h3M1 9h3M1 14h3"></path></svg></div>
          <h3>Manual Information Requests</h3>
          <p>Hundreds of information requests a year arrive by email. Each one is researched and answered by hand, often over several days.</p>
        </article>
          </div>
  </div>
</section>
<!-- 4. Mahathi core Databricks capabilities -->
<div class="cap-banner" id="capabilities">
  <div class="container-fluid px-4">
<h2 class="gw-section-title">Mahathi Core Databricks Capabilities</h2>
        <div class="cap-pills" role="list"><button type="button" class="cap-pill active" data-mh-action="scrollToCap" data-mh-args="[&quot;cap-0&quot;]">Lakehouse Migration &amp; Consolidation</button><button type="button" class="cap-pill" data-mh-action="scrollToCap" data-mh-args="[&quot;cap-1&quot;]">Reporting Modernization</button><button type="button" class="cap-pill" data-mh-action="scrollToCap" data-mh-args="[&quot;cap-2&quot;]">AI-Assisted Query Conversion</button><button type="button" class="cap-pill" data-mh-action="scrollToCap" data-mh-args="[&quot;cap-3&quot;]">Governance &amp; Audit-Ready Sign-off</button><button type="button" class="cap-pill" data-mh-action="scrollToCap" data-mh-args="[&quot;cap-4&quot;]">Source Reconciliation on Every Load</button><button type="button" class="cap-pill" data-mh-action="scrollToCap" data-mh-args="[&quot;cap-5&quot;]">Databricks Readiness Assessment</button></div>
  </div>
</div>
<section class="cap-area" aria-label="Mahathi Core Databricks Capabilities">
  <div class="container-fluid px-4">
    <div class="cap-grid caps" style="--rows:3">
              <article class="cap-card" id="cap-0">
          <div class="cap-img"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><ellipse cx="12" cy="5" rx="9" ry="3"></ellipse><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"></path><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"></path></svg></div>          <div class="cap-body">
            <h3>Lakehouse Migration &amp; Consolidation</h3>
            <p class="lead plain">Consolidate separate warehouses on one Lakehouse, built on the Medallion architecture and governed in Unity Catalog. Legacy SQL is converted with AI and every load is reconciled.</p>
          </div>
        </article>
              <article class="cap-card" id="cap-1">
          <div class="cap-img"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg></div>          <div class="cap-body">
            <h3>Reporting Modernization</h3>
            <p class="lead plain">Curated Gold tables on Delta Lake become one source for reporting. Reports are rebuilt in Power BI on Databricks SQL and validated with business users.</p>
          </div>
        </article>
              <article class="cap-card" id="cap-2">
          <div class="cap-img"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="4" y="4" width="16" height="16" rx="2"></rect><rect x="9" y="9" width="6" height="6"></rect><path d="M9 1v3M15 1v3M9 20v3M15 20v3M20 9h3M20 14h3M1 9h3M1 14h3"></path></svg></div>          <div class="cap-body">
            <h3>AI-Assisted Query Conversion</h3>
            <p class="lead plain">AI converts legacy SQL into Databricks SQL, and a query goes live only when it matches legacy output. AI also reads each email request and matches it to the right query, and an analyst reviews the output before it is sent.</p>
          </div>
        </article>
              <article class="cap-card" id="cap-3">
          <div class="cap-img"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path></svg></div>          <div class="cap-body">
            <h3>Governance &amp; Audit-Ready Sign-off</h3>
            <p class="lead plain">Unity Catalog provides unified data governance. Every table carries audit-ready proof from three levels of checks: completeness, accuracy and business meaning.</p>
          </div>
        </article>
              <article class="cap-card" id="cap-4">
          <div class="cap-img"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"></path><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"></path></svg></div>          <div class="cap-body">
            <h3>Source Reconciliation on Every Load</h3>
            <p class="lead plain">Reconcile 35+ source systems on every data load. Record counts, one-to-one ID matching and key-total checks catch missing, extra or changed records the same day, not at go-live.</p>
          </div>
        </article>
              <article class="cap-card" id="cap-5">
          <div class="cap-img"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="2" width="20" height="8" rx="2"></rect><rect x="2" y="14" width="20" height="8" rx="2"></rect><line x1="6" y1="6" x2="6.01" y2="6"></line><line x1="6" y1="18" x2="6.01" y2="18"></line></svg></div>          <div class="cap-body">
            <h3>Databricks Readiness Assessment</h3>
            <p class="lead plain">Inventory every source, map dependencies across jobs and reports, and build a risk-ranked, phased roadmap, so migration cost and risk can be sized.</p>
          </div>
        </article>
          </div>
  </div>
</section>
<!-- 5. Reconciliation with evidence -->
<section class="proof" id="proof">
  <div class="container-fluid px-4">
    <div class="sec-head"><h2 class="gw-section-title">How We Prove Every Number Matches</h2><p>Moving the data is routine. Proving it is right is the hard part. We check three levels of proof on every data load, so go-live is decided on evidence, not opinion.</p></div>
    <div class="proof-table">
      <div class="proof-head" aria-hidden="true"><span>Level of proof</span><span>How we check it</span><span>What it gives you</span></div>
      <div class="proof-row">
        <div class="proof-level"><span class="proof-ico"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 11l3 3L22 4"></path><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"></path></svg></span><div><span class="proof-step">Level 1</span><h3>Completeness</h3><p>Nothing lost or counted twice</p></div></div>
        <div class="proof-how-cell"><span class="proof-cell-label">How we check it</span><ul class="proof-how"><li>Records are counted in both systems, table by table</li><li>Each record is matched to its source, so missing, extra or duplicate records show up at once</li></ul></div>
        <div class="proof-why"><span class="proof-cell-label">What it gives you</span><p class="proof-why-box"><span class="proof-why-ico"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg></span><span>Every source record is accounted for</span></p></div>
      </div>
      <div class="proof-row">
        <div class="proof-level"><span class="proof-ico"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"></circle><circle cx="12" cy="12" r="6"></circle><circle cx="12" cy="12" r="2"></circle></svg></span><div><span class="proof-step">Level 2</span><h3>Accuracy</h3><p>Every value is right</p></div></div>
        <div class="proof-how-cell"><span class="proof-cell-label">How we check it</span><ul class="proof-how"><li>Each record is compared value by value with the legacy system</li><li>Key totals must agree within limits the business sets</li></ul></div>
        <div class="proof-why"><span class="proof-cell-label">What it gives you</span><p class="proof-why-box"><span class="proof-why-ico"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg></span><span>Finance can trust the totals without re-checking by hand</span></p></div>
      </div>
      <div class="proof-row">
        <div class="proof-level"><span class="proof-ico"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 3v18h18"></path><path d="M7 15l4-4 3 3 5-6"></path></svg></span><div><span class="proof-step">Level 3</span><h3>Business meaning</h3><p>Reports tell the same story</p></div></div>
        <div class="proof-how-cell"><span class="proof-cell-label">How we check it</span><ul class="proof-how"><li>Every converted query must give the same answer as legacy</li><li>Business owners verify the KPIs they rely on</li></ul></div>
        <div class="proof-why"><span class="proof-cell-label">What it gives you</span><p class="proof-why-box"><span class="proof-why-ico"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg></span><span>Leaders approve numbers they can trace and trust</span></p></div>
      </div>
    </div>
  </div>
</section>
<!-- 6. Accelerators -->
<section class="accel" aria-labelledby="accel-heading">
  <div class="container-fluid px-4">
    <div class="sec-head"><h2 class="gw-section-title" id="accel-heading">Our Accelerators</h2><p>We bring the same process and tools from week one, so go-live stays on track.</p></div>
    <div class="accel-grid"><article class="acc"><div class="acc-ico"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><ellipse cx="12" cy="5" rx="9" ry="3"></ellipse><path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"></path><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"></path></svg></div><h3>Data match engine</h3><ul><li>Matches legacy and Databricks data, row by row</li><li>Runs after every load, with no manual effort</li></ul></article><article class="acc"><div class="acc-ico"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="16 18 22 12 16 6"></polyline><polyline points="8 6 2 12 8 18"></polyline></svg></div><h3>AI SQL converter</h3><ul><li>Converts legacy SQL into Databricks SQL</li><li>A query goes live only when it matches legacy output</li></ul></article><article class="acc"><div class="acc-ico"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="7"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg></div><h3>AI root-cause finder</h3><ul><li>Explains why a number is off, not just that it is</li><li>Routes each issue to its owner with full context</li></ul></article><article class="acc"><div class="acc-ico"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"></rect><path d="M7 14l3 3 7-8"></path></svg></div><h3>Sign-off dashboard</h3><ul><li>One live view of match status for every table</li><li>Audit-ready evidence behind every sign-off</li></ul></article></div>
  </div>
</section>
<!-- 7. CTA: readiness assessment -->
<section class="assess" id="assessment" aria-labelledby="assess-heading">
  <div class="container-fluid px-4">
    <div class="assess-card">
      <div class="assess-copy">
        <h2 id="assess-heading">Start with a Databricks Readiness Assessment</h2>
        <p>Size migration cost and risk before you commit. You get a clear view of what runs where, and a plan your leadership can approve.</p>
        <div class="hero-cta"><a class="sol-cta-btn" href="<?= esc_url(mh_url('/contact-us')) ?>">Talk to a Databricks Expert <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg></a></div>
      </div>
      <div class="assess-get">
        <span class="case-label light">What you get</span>
        <ul class="assess-list">
          <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg><span>An inventory of every source system</span></li>
          <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg><span>A dependency map across jobs and reports</span></li>
          <li><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg><span>A risk-ranked, phased migration roadmap</span></li>
        </ul>
      </div>
    </div>
  </div>
</section>
<!-- 8. FAQ -->
<section class="faq">
  <div class="container-fluid px-4">
    <div class="faq-head"><h2 class="gw-section-title">Frequently Asked Questions</h2><p>Common questions about Databricks implementation, migration, and platform capabilities.</p></div>
    <div class="faq-list">
      <?php foreach (mh_list($faqs) as $item) : ?>
        <div class="faq-item"><button type="button" class="faq-summary" aria-expanded="false" data-mh-action="toggleFaq"><?= mh_e($item['question'] ?? null) ?><span class="faq-icon" aria-hidden="true">+</span></button><div class="faq-answer"><div class="faq-answer__inner">
          <?php foreach (mh_list($item['answerParas'] ?? null) as $para) : ?>
            <p><?= mh_e($para) ?></p>
          <?php endforeach; ?>
        </div></div></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
