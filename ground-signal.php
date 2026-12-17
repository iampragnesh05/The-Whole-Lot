<?php
$page = 'ground-signal';
$pageTitle = 'Ground Signal — Cultural & Business Intelligence Platform';
$pageDescription = 'Ground Signal is a cultural and business intelligence platform built on 300+ live data sources, Indian language NLP and confidence-scored insights. It tells brands why their numbers move and what to do next.';
$pagePath = '/ground-signal';
?>
<!doctype html>
<html lang="en">
<head>
<?php include __DIR__ . '/partials/meta.php'; ?>
</head>
<body>
<div class="site-shell">
<?php include __DIR__ . '/partials/header.php'; ?>

<main id="main-content" class="gs-page">
  <!-- Hero -->
  <section class="gs-hero" aria-label="Ground Signal">
    <div class="container gs-hero-grid">
      <div>
        <span class="eyebrow">WHOLE LOT MEDIA · PLATFORM · EARLY ACCESS</span>
        <h1 class="gs-hero-title">GROUND SIGNAL</h1>
        <p class="gs-hero-sub">Cultural and business intelligence. Built on data. Delivered with proof.</p>
        <div class="actions">
          <a class="btn signal" href="#early-access">Request early access →</a>
          <a class="btn signal-ghost" href="#modules">See the modules</a>
        </div>
      </div>
      <div class="gs-hero-art">
<?php include __DIR__ . '/partials/constellation-hero.php'; ?>
      </div>
    </div>
  </section>

  <!-- Section 1: The problem -->
  <section class="gs-section" aria-label="The problem">
    <div class="container grid-2" data-reveal>
      <div>
        <span class="eyebrow">THE PROBLEM</span>
        <h2 class="display small">EVERY BRAND HAS DATA. <span class="pink">ALMOST NONE OF IT EXPLAINS WHY.</span></h2>
      </div>
      <div>
        <p class="lead">Your ROAS report tells you a campaign underperformed. It does not tell you that your audience’s mood shifted three weeks ago, that a competitor’s pricing move changed the category frame, or that the platform algorithm now penalises the hook format you are running.</p>
        <p>Those answers live in signals most tools never touch: what people search for at 2am, what music is trending in your target city, what comedians are joking about, what a regulatory body quietly flagged last Tuesday. Ground Signal reads all of it.</p>
      </div>
    </div>
  </section>

  <!-- Section 2: What Ground Signal is -->
  <section class="gs-section alt" aria-label="What Ground Signal is">
    <div class="container grid-2" data-reveal>
      <div>
        <span class="eyebrow">WHAT GROUND SIGNAL IS</span>
        <h2 class="display small">AN INTELLIGENCE ENGINE, <span class="pink">NOT A DASHBOARD.</span></h2>
      </div>
      <div>
        <p class="lead">Dashboards show you what happened. Ground Signal tells you why it happened, what your audience is feeling, and what to do next.</p>
        <p>Every insight is confidence-scored: Verified, Strong, Directional or Hypothesis. You always know how much weight to put on a recommendation.</p>
        <div class="gs-badges" role="list" aria-label="Confidence levels">
          <span class="gs-badge gs-badge--verified" role="listitem">Verified</span>
          <span class="gs-badge gs-badge--strong" role="listitem">Strong</span>
          <span class="gs-badge gs-badge--directional" role="listitem">Directional</span>
          <span class="gs-badge gs-badge--hypothesis" role="listitem">Hypothesis</span>
        </div>
      </div>
    </div>
  </section>

  <!-- Section 3: The technology -->
  <section class="gs-section" aria-label="The technology">
    <div class="container">
      <span class="eyebrow">THE TECHNOLOGY</span>
      <h2 class="display small">WHAT <span class="pink">POWERS IT.</span></h2>

      <div class="gs-tech-grid" data-reveal>
        <article class="gs-card">
          <span class="gs-card-kicker gs-mono">01 · Sources</span>
          <h3>300+ live data sources</h3>
          <p>Economic filings, spatial footfall, social discourse, OTT and music trends, influencer signals, news, policy and legal rulings. Eight signal layers, continuously monitored.</p>
        </article>
        <article class="gs-card">
          <span class="gs-card-kicker gs-mono">02 · Language</span>
          <h3>Indian language NLP</h3>
          <p>Purpose-built natural language processing for Hindi, Hinglish, Tamil, Telugu, Kannada, Marathi, Bengali and more. Trained to read sarcasm, code-switching and cultural context, not just keywords.</p>
        </article>
        <article class="gs-card">
          <span class="gs-card-kicker gs-mono">03 · Proof</span>
          <h3>Confidence-scored output</h3>
          <p>Every claim carries a confidence tag. No invented statistics, no unverified quotes. When there is not enough signal, we say so. The system abstains rather than guesses.</p>
        </article>
      </div>
    </div>
  </section>

  <!-- Section 4: The modules -->
  <section class="gs-section dark" id="modules" aria-label="The modules">
    <div class="container">
      <span class="eyebrow">WHAT IT DOES</span>
      <h2 class="display small">THE <span class="pink">MODULES.</span></h2>

      <div class="gs-modules" data-reveal>
        <article class="gs-module">
          <div class="gs-module-head"><h3>ROAS X-ray</h3><span class="gs-status gs-status--live">Live</span></div>
          <p>Platform vs store ROAS, breakeven analysis, five leaks diagnosed, then actions ranked by impact.</p>
        </article>
        <article class="gs-module">
          <div class="gs-module-head"><h3>Market Read</h3><span class="gs-status gs-status--live">Live</span></div>
          <p>City-level cultural and economic intelligence for any cohort, category and decision.</p>
        </article>
        <article class="gs-module">
          <div class="gs-module-head"><h3>Message Lab</h3><span class="gs-status">Coming soon</span></div>
          <p>Scores your live ads against your audience’s current mood. Keep, fix or replace.</p>
        </article>
        <article class="gs-module">
          <div class="gs-module-head"><h3>Ad Builder</h3><span class="gs-status">Coming soon</span></div>
          <p>Finds saturated and ownable language in your category. Builds hooks and briefs.</p>
        </article>
        <article class="gs-module">
          <div class="gs-module-head"><h3>RTO Map</h3><span class="gs-status">Coming soon</span></div>
          <p>Return-to-origin rates by city, money lost, likely causes, fixes.</p>
        </article>
        <article class="gs-module">
          <div class="gs-module-head"><h3>Channel Fit</h3><span class="gs-status">Coming soon</span></div>
          <p>Should you go on quick commerce, marketplaces or modern trade? Unit economics and city mix decide.</p>
        </article>
        <article class="gs-module">
          <div class="gs-module-head"><h3>Claim Check</h3><span class="gs-status">Coming soon</span></div>
          <p>Flags risky ad and influencer claims against 14 regulatory rules before you post.</p>
        </article>
        <article class="gs-module">
          <div class="gs-module-head"><h3>Social Listening</h3><span class="gs-status">Coming soon</span></div>
          <p>Reads comments, reviews and DMs for sentiment, sarcasm, Hinglish intent and risk.</p>
        </article>
      </div>
    </div>
  </section>

  <!-- Section 5: Who it is for -->
  <section class="gs-section" aria-label="Who it is for">
    <div class="container">
      <span class="eyebrow">WHO IT IS FOR</span>
      <h2 class="display small">BUILT FOR PEOPLE <span class="pink">WHO SELL THINGS.</span></h2>

      <div class="gs-audience" data-reveal>
        <div class="gs-audience-item">
          <h3>D2C founders and MSMEs</h3>
          <p>who need answers fast and cannot afford a six-week consulting engagement.</p>
        </div>
        <div class="gs-audience-item">
          <h3>Growth and marketing agencies</h3>
          <p>managing multiple brand accounts who need cultural context alongside performance data.</p>
        </div>
        <div class="gs-audience-item">
          <h3>In-house marketing and business teams</h3>
          <p>who want to understand why a campaign stopped working.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Section 6: Closing CTA -->
  <section class="gs-cta" id="early-access" aria-label="Request early access">
    <img class="gs-cta-art" src="/assets/img/ground-signal/constellation.svg" width="640" height="560" alt="" aria-hidden="true" loading="lazy">
    <div class="container" data-reveal>
      <span class="eyebrow on-dark">EARLY ACCESS</span>
      <h2 class="display small">SEE WHAT YOUR DATA <span class="pink">IS NOT TELLING YOU.</span></h2>
      <p class="lead">Ground Signal is in early access. If you run a consumer brand in India, we would like to show you what a read on your category looks like.</p>
      <div class="actions">
        <a class="btn signal" href="mailto:avajain15@gmail.com?subject=Ground%20Signal%20early%20access">Request early access →</a>
      </div>
    </div>
  </section>
</main>

<?php include __DIR__ . '/partials/footer.php'; ?>
</div>
<script src="/assets/js/main.js" defer></script>
</body>
</html>
