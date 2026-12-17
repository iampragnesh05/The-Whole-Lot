<?php
$page = 'reflections';
$pageTitle = 'Reflections';
$pageDescription = 'Reflections from Whole Lot Media: observations about people, culture, business, memory, behaviour and change.';
$pagePath = '/reflections';

$postsFile = __DIR__ . '/reflections/posts.json';
$posts = file_exists($postsFile) ? json_decode(file_get_contents($postsFile), true) : [];
if (!is_array($posts)) $posts = [];

$categories = [
  'All Notes',
  'Hidden in Plain Sight',
  'Stories That Built Us',
  'Marketing, But Human',
  'Field Notes',
  'Whole Lot Media Thinking',
  'Making Whole Lot Media',
  'Right Now',
];
?>
<!doctype html>
<html lang="en">
<head>
<?php include __DIR__ . '/partials/meta.php'; ?>
</head>
<body>
<div class="site-shell">
<?php include __DIR__ . '/partials/header.php'; ?>

<main id="main-content">
  <!-- 1. Hero -->
  <section class="page-hero" aria-label="Reflections Hero">
    <div class="container">
      <span class="eyebrow">REFLECTIONS</span>
      <h1 class="display">
        THINGS WE NOTICE WHEN <br>
        <span class="pink">WE’RE PAYING ATTENTION.</span>
      </h1>
      <p class="intro">
        A growing collection of observations about people, culture, business, memory, behaviour and change. Not answers. Just better questions.
      </p>
    </div>
  </section>

  <!-- 2. What Lives Here -->
  <section class="section" aria-label="About Reflections">
    <div class="container grid-2" data-reveal>
      <div>
        <span class="eyebrow">WHAT LIVES HERE</span>
        <h2 class="display small">
          SOMETIMES SOMETHING SMALL TELLS YOU <span class="pink">SOMETHING MUCH LARGER.</span>
        </h2>
      </div>
      <div>
        <p class="lead" style="font-size: 1.25rem;">
          A billboard. A conversation with a cab driver. A grandmother’s superstition. Something strange in an advertisement. A behaviour we all accept without remembering why. A city changing around its people. A product becoming a cultural symbol.
        </p>
        <p class="muted">
          Reflections is where we follow those threads.
        </p>
      </div>
    </div>
  </section>

  <!-- 3. Category Filter Bar & Reflections Grid -->
  <section class="section paper" aria-label="Reflections Archive">
    <div class="container">
      <span class="eyebrow">CATEGORIES</span>

      <!-- Category Filter Bar -->
      <div class="reflections-filter-bar" role="group" aria-label="Filter reflections by category" data-reveal>
        <?php foreach ($categories as $idx => $cat): ?>
          <button
            type="button"
            class="filter-btn <?= $idx === 0 ? 'active' : '' ?>"
            data-filter="<?= htmlspecialchars($cat) ?>"
            aria-pressed="<?= $idx === 0 ? 'true' : 'false' ?>"
          ><?= htmlspecialchars($cat) ?></button>
        <?php endforeach; ?>
      </div>

      <!-- Published Reflections Grid -->
      <div class="reflections-grid" id="reflections-grid">
        <?php foreach ($posts as $idx => $post): ?>
          <article
            class="reflection-card <?= $idx === 0 ? 'is-featured' : '' ?>"
            data-category="<?= htmlspecialchars($post['category']) ?>"
            data-reveal
          >
            <a href="<?= htmlspecialchars($post['url']) ?>" class="reflection-card-link">
              <?php if (!empty($post['banner'])): ?>
              <div class="reflection-card-img-box">
                <img
                  src="<?= htmlspecialchars($post['banner']) ?>"
                  alt="<?= htmlspecialchars($post['title']) ?>"
                  width="1600"
                  height="900"
                  loading="<?= $idx < 2 ? 'eager' : 'lazy' ?>"
                >
              </div>
              <?php endif; ?>

              <div class="reflection-card-body">
                <div class="reflection-card-top">
                  <span class="eyebrow" style="margin-bottom: 10px;"><?= htmlspecialchars($post['category']) ?></span>
                  <h2 class="reflection-card-title"><?= htmlspecialchars($post['title']) ?></h2>
                  <p class="reflection-card-excerpt"><?= htmlspecialchars(html_entity_decode(strip_tags($post['tldr']), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?></p>
                </div>

                <div class="reflection-card-footer">
                  <span class="reflection-card-meta">
                    <?= htmlspecialchars($post['date']) ?> · <?= htmlspecialchars($post['readTime']) ?>
                  </span>
                  <span class="reflection-card-cta">Read →</span>
                </div>
              </div>
            </a>
          </article>
        <?php endforeach; ?>
      </div>

      <!-- Empty Filter State -->
      <div class="reflections-filter-empty" id="reflections-filter-empty" hidden>
        <p class="muted">No reflections found in this category yet.</p>
      </div>

      <!-- Newsletter Dispatch -->
      <div class="reflections-empty-state" style="margin-top: 64px;" data-reveal>
        <div class="kicker" style="color: var(--pink-ink);">Editorial Dispatch</div>
        <h3>Receive new reflections when they land.</h3>
        <p class="muted" style="max-width: 540px; margin: 0 auto 24px;">
          We don’t publish because the internet needs more content. It doesn’t. We publish when an observation has somewhere meaningful to go.
        </p>

        <form class="newsletter-form" id="newsletter-form">
          <input type="email" class="newsletter-input" placeholder="Enter your email address" required aria-label="Email address for reflections dispatch">
          <button type="submit" class="btn pink">Join the List</button>
        </form>
        <p class="newsletter-status" id="newsletter-status" aria-live="polite" hidden></p>
      </div>
    </div>
  </section>
</main>

<?php include __DIR__ . '/partials/footer.php'; ?>
</div>
<script src="/assets/js/main.js" defer></script>
</body>
</html>
