<?php
/**
 * Home hero carousel — four rolling topics (replaces the old background video).
 * Slides and quick links come from inc/data/dashboard.php ('heroSlides', 'heroQuickLinks').
 * Behaviour: assets/js/mahathi.js (homeHero module). Styles: assets/css/components/home-hero.css.
 */
if (!defined('ABSPATH')) { exit; }

$slides     = isset($slides) && is_array($slides) ? $slides : [];
$quickLinks = isset($quickLinks) && is_array($quickLinks) ? $quickLinks : [];
$total      = count($slides);
$arrow      = '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6"/></svg>';
$check      = '<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"/></svg>';
?>
<section class="hh" id="mh-home-hero" aria-roledescription="carousel" aria-label="Mahathi highlights" data-hh>
  <div class="hh-stage">
    <?php foreach ($slides as $i => $s) :
      $n     = str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT);
      $style = '--hh-accent:' . esc_attr($s['accent']) . ';--hh-accent2:' . esc_attr($s['accent2']) . ';';
      $cta2  = $s['cta2'] ?? [];
    ?>
    <article class="hh-slide hh-slide--<?= esc_attr($s['key']) ?><?= 0 === $i ? ' is-active' : '' ?>" id="hh-slide-<?= $i ?>" style="<?= $style ?>" role="tabpanel" aria-roledescription="slide" aria-label="<?= $n ?> of <?= str_pad((string) $total, 2, '0', STR_PAD_LEFT) ?>: <?= esc_attr($s['tab']) ?>" aria-labelledby="hh-tab-<?= $i ?>"<?= 0 === $i ? '' : ' aria-hidden="true"' ?> data-hh-slide>
      <div class="hh-bg" aria-hidden="true">
        <img class="hh-bg-img" src="<?= mh_asset_url($s['image']) ?>" alt="" width="1600" height="900" decoding="async"<?= 0 === $i ? ' fetchpriority="high"' : ' loading="lazy"' ?>>
        <span class="hh-bg-shade"></span>
        <span class="hh-bg-glow"></span>
        <span class="hh-bg-grid"></span>
      </div>

      <div class="hh-inner">
        <div class="hh-copy">
          <p class="hh-eyebrow"><span class="hh-num"><?= $n ?></span><span class="hh-eyebrow-line" aria-hidden="true"></span><?= esc_html($s['eyebrow']) ?></p>
          <?= 0 === $i ? '<h1' : '<h2' ?> class="hh-title"><?= wp_kses($s['title'], ['em' => []]) ?><?= 0 === $i ? '</h1>' : '</h2>' ?>
          <p class="hh-sub"><?= esc_html($s['sub']) ?></p>
          <ul class="hh-chips">
            <?php foreach ($s['chips'] as $chip) : ?>
              <li><span class="hh-chip-ico"><?= $check ?></span><?= wp_kses($chip, []) ?></li>
            <?php endforeach; ?>
          </ul>
          <div class="hh-cta">
            <button type="button" class="hh-btn hh-btn--solid" data-mh-action="open-contact">Talk to an Expert <?= $arrow ?></button>
            <?php if (!empty($cta2['href'])) :
              $ext  = !empty($cta2['external']);
              $href = $ext ? $cta2['href'] : mh_url($cta2['href']);
            ?>
              <a class="hh-btn hh-btn--ghost" href="<?= esc_url($href) ?>"<?= $ext ? ' target="_blank" rel="noopener"' : '' ?>><?= esc_html($cta2['label']) ?> <?= $arrow ?></a>
            <?php endif; ?>
          </div>
        </div>

        <div class="hh-visual" aria-hidden="true">
          <?php if ('overhead' === $s['key']) : ?>
            <div class="hh-card hh-ops">
              <div class="hh-card-head">
                <span class="hh-dots"><i></i><i></i><i></i></span>
                <span class="hh-card-title">Platform operations queue</span>
                <span class="hh-badge">Managed by Mahathi</span>
              </div>
              <?php foreach ([['Core platform version upgrade', 'Release'], ['Quarterly security patch', 'Security'], ['Vendor licence renewal', 'Licensing'], ['Integration health check', 'Integrations']] as $k => $row) : ?>
                <div class="hh-ops-row" style="--d:<?= $k ?>">
                  <span class="hh-ops-ico"><?= $check ?></span>
                  <span class="hh-ops-label"><strong><?= esc_html($row[0]) ?></strong><small><?= esc_html($row[1]) ?></small></span>
                  <span class="hh-ops-state"><span class="is-wait">Your team</span><span class="is-done">Handled</span></span>
                </div>
              <?php endforeach; ?>
              <div class="hh-ops-foot">
                <span>Team time back on the business</span>
                <span class="hh-meter"><span></span></span>
              </div>
            </div>
            <div class="hh-float hh-float--a"><span class="hh-pulse"></span>Always-on platform support</div>

          <?php elseif ('connected' === $s['key']) :
            $layers = ['Intake', 'Underwriting', 'Claims', 'Digital', 'Data', 'Run'];
          ?>
            <div class="hh-orbit">
              <svg class="hh-orbit-svg" viewBox="0 0 420 420">
                <circle class="hh-orbit-ring hh-orbit-ring--outer" cx="210" cy="210" r="196"/>
                <circle class="hh-orbit-ring" cx="210" cy="210" r="150"/>
                <?php foreach ($layers as $k => $layer) :
                  $a = deg2rad(-90 + 60 * $k);
                  $x = round(210 + 150 * cos($a), 1);
                  $y = round(210 + 150 * sin($a), 1);
                ?>
                  <line class="hh-orbit-link" style="--d:<?= $k ?>" x1="210" y1="210" x2="<?= $x ?>" y2="<?= $y ?>"/>
                <?php endforeach; ?>
              </svg>
              <div class="hh-orbit-hub"><span>Insurance<b>AI</b></span><small>One intelligent layer</small></div>
              <?php foreach ($layers as $k => $layer) :
                $a = deg2rad(-90 + 60 * $k);
                $x = round(50 + 35.7 * cos($a), 2);
                $y = round(50 + 35.7 * sin($a), 2);
              ?>
                <span class="hh-orbit-node" style="left:<?= $x ?>%;top:<?= $y ?>%;--d:<?= $k ?>"><?= esc_html($layer) ?></span>
              <?php endforeach; ?>
            </div>
            <div class="hh-float hh-float--b"><span class="hh-pulse"></span>Over the systems you already run</div>

          <?php elseif ('saas' === $s['key']) : ?>
            <div class="hh-card hh-cost">
              <div class="hh-card-head">
                <span class="hh-card-title">Cost of the core platform over time</span>
                <span class="hh-badge hh-badge--muted">Illustrative</span>
              </div>
              <svg class="hh-cost-svg" viewBox="0 0 360 190">
                <g class="hh-cost-grid"><line x1="20" y1="40" x2="350" y2="40"/><line x1="20" y1="90" x2="350" y2="90"/><line x1="20" y1="140" x2="350" y2="140"/><line x1="20" y1="170" x2="350" y2="170"/></g>
                <path class="hh-cost-line hh-cost-line--saas" d="M20 150 H80 V128 H140 V104 H200 V80 H260 V54 H320 V30 H350"/>
                <path class="hh-cost-line hh-cost-line--own" d="M20 118 C70 100 100 120 140 126 S260 128 350 126"/>
                <circle class="hh-cost-dot hh-cost-dot--saas" cx="350" cy="30" r="5"/>
                <circle class="hh-cost-dot hh-cost-dot--own" cx="350" cy="126" r="5"/>
              </svg>
              <div class="hh-legend">
                <span><i class="is-saas"></i>Rented SaaS: renewals and per-seat growth</span>
                <span><i class="is-own"></i>Owned platform: you control the curve</span>
              </div>
            </div>
            <div class="hh-chain">
              <svg viewBox="0 0 120 60" width="120" height="60">
                <g class="hh-chain-l"><rect x="6" y="18" width="52" height="24" rx="12"/></g>
                <g class="hh-chain-r"><rect x="62" y="18" width="52" height="24" rx="12"/></g>
              </svg>
              <span>Lock-in released</span>
            </div>

          <?php else : ?>
            <div class="hh-card hh-uw">
              <div class="hh-card-head">
                <span class="hh-card-title">New submission &middot; Commercial Property</span>
                <span class="hh-badge hh-badge--muted">Sample</span>
              </div>
              <div class="hh-uw-body">
                <ul class="hh-uw-fields">
                  <?php foreach (['Insured &amp; locations', 'Schedule of values', 'Loss history', 'Broker notes'] as $k => $f) : ?>
                    <li style="--d:<?= $k ?>"><span><?= wp_kses($f, []) ?></span><em><?= $check ?>Read by AI</em></li>
                  <?php endforeach; ?>
                </ul>
                <div class="hh-gauge">
                  <svg viewBox="0 0 120 70">
                    <path class="hh-gauge-track" d="M10 62 A50 50 0 0 1 110 62"/>
                    <path class="hh-gauge-fill" d="M10 62 A50 50 0 0 1 110 62"/>
                  </svg>
                  <strong>3</strong>
                  <small>risk signals flagged</small>
                </div>
              </div>
              <div class="hh-uw-foot"><span class="hh-pulse"></span>Ready for underwriter decision</div>
            </div>
            <div class="hh-float hh-float--c"><span class="hh-pulse"></span>Underwriter stays in control</div>
          <?php endif; ?>
        </div>
      </div>
    </article>
    <?php endforeach; ?>
  </div>

  <div class="hh-nav">
    <div class="hh-tabs" role="tablist" aria-label="Choose a topic">
      <?php foreach ($slides as $i => $s) : ?>
        <button type="button" class="hh-tab<?= 0 === $i ? ' is-active' : '' ?>" id="hh-tab-<?= $i ?>" role="tab" aria-controls="hh-slide-<?= $i ?>" aria-selected="<?= 0 === $i ? 'true' : 'false' ?>" tabindex="<?= 0 === $i ? '0' : '-1' ?>" style="--hh-accent:<?= esc_attr($s['accent']) ?>" data-hh-tab="<?= $i ?>">
          <span class="hh-tab-bar"><span></span></span>
          <span class="hh-tab-num"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
          <span class="hh-tab-label"><?= esc_html($s['tab']) ?></span>
        </button>
      <?php endforeach; ?>
    </div>
    <div class="hh-controls">
      <button type="button" class="hh-ctrl" data-hh-prev aria-label="Previous topic"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M19 12H5M11 6l-6 6 6 6"/></svg></button>
      <button type="button" class="hh-ctrl" data-hh-toggle aria-label="Pause the carousel"><svg class="i-pause" viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/></svg><svg class="i-play" viewBox="0 0 24 24" width="16" height="16" fill="currentColor" aria-hidden="true"><path d="M7 5v14l12-7z"/></svg></button>
      <button type="button" class="hh-ctrl" data-hh-next aria-label="Next topic"><?= $arrow ?></button>
    </div>
  </div>
</section>

<?php if ($quickLinks) : ?>
<nav class="hh-quick" aria-label="Featured services">
  <div class="hh-quick-inner">
    <span class="hh-quick-title">Featured services</span>
    <ul>
      <?php foreach ($quickLinks as $l) : ?>
        <li><a href="<?= esc_url(mh_url($l['href'])) ?>"><?= wp_kses($l['label'], []) ?><?= $arrow ?></a></li>
      <?php endforeach; ?>
    </ul>
  </div>
</nav>
<?php endif; ?>
