<?php
$postsFile = __DIR__ . '/posts.json';
$allPosts = file_exists($postsFile) ? json_decode(file_get_contents($postsFile), true) : [];
if (!is_array($allPosts)) $allPosts = [];

$slug = trim((string)($_GET['slug'] ?? ''), "/ \t\n\r");
$post = null;
$postsBySlug = [];

foreach ($allPosts as $item) {
  $postsBySlug[$item['slug']] = $item;
  if ($item['slug'] === $slug) {
    $post = $item;
  }
}

if (!$post) {
  http_response_code(404);
  require __DIR__ . '/../404.php';
  exit;
}

$page = 'reflections';
$pageTitle = !empty($post['seo']['metaTitle']) ? $post['seo']['metaTitle'] : $post['title'];
$pageDescription = !empty($post['seo']['metaDescription']) ? $post['seo']['metaDescription'] : strip_tags($post['tldr']);
$pagePath = '/reflections/' . $post['slug'];
$customOgImage = !empty($post['banner']) ? 'https://thewholelotmedia.com' . $post['banner'] : null;
$customOgWidth = '1600';
$customOgHeight = '900';
$customOgType = 'article';

$keywords = [];
if (!empty($post['seo']['primaryKeyword'])) $keywords[] = $post['seo']['primaryKeyword'];
if (!empty($post['seo']['secondaryKeywords'])) $keywords[] = str_replace(';', ',', $post['seo']['secondaryKeywords']);
$pageKeywords = implode(', ', $keywords);

$articleSchema = [
  '@context' => 'https://schema.org',
  '@type' => 'Article',
  'headline' => $post['title'],
  'description' => $pageDescription,
  'image' => $customOgImage,
  'datePublished' => $post['datePublished'] ?? '2026-10-15',
  'dateModified' => $post['datePublished'] ?? '2026-10-15',
  'author' => [
    '@type' => 'Person',
    'name' => $post['author'] ?? 'Avani Jain',
    'url' => 'https://thewholelotmedia.com/about',
  ],
  'publisher' => [
    '@type' => 'Organization',
    'name' => 'Whole Lot Media',
    'logo' => [
      '@type' => 'ImageObject',
      'url' => 'https://thewholelotmedia.com/assets/img/logo.png',
    ],
  ],
  'mainEntityOfPage' => [
    '@type' => 'WebPage',
    '@id' => 'https://thewholelotmedia.com' . $pagePath,
  ],
];

$extraJsonLd = '<script type="application/ld+json">' . json_encode($articleSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';

if (!empty($post['faqs'])) {
  $faqEntities = [];
  foreach ($post['faqs'] as $faq) {
    $faqEntities[] = [
      '@type' => 'Question',
      'name' => $faq['q'],
      'acceptedAnswer' => [
        '@type' => 'Answer',
        'text' => $faq['a'],
      ],
    ];
  }
  $faqSchema = [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => $faqEntities,
  ];
  $extraJsonLd .= "\n" . '<script type="application/ld+json">' . json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
}
?>
<!doctype html>
<html lang="en">
<head>
<?php include __DIR__ . '/../partials/meta.php'; ?>
</head>
<body>
<!-- Reading Progress Bar -->
<div class="reading-progress-bar" aria-hidden="true"></div>

<div class="site-shell">
<?php include __DIR__ . '/../partials/header.php'; ?>

<main id="main-content">
  <!-- Article Header -->
  <header class="article-header">
    <div class="container-article">
      <div style="margin-bottom: 24px;">
        <a href="/reflections" class="kicker" style="color: var(--pink-ink); display: inline-flex; align-items: center; gap: 6px;">
          ← Back to Reflections
        </a>
      </div>
      <span class="eyebrow"><?= htmlspecialchars(strtoupper($post['category'])) ?></span>
      <h1 class="display article-title-display">
        <?= htmlspecialchars($post['title']) ?>
      </h1>
      <div class="article-meta-row">
        <span>By <strong><?= htmlspecialchars($post['author']) ?></strong>, <?= htmlspecialchars($post['authorRole']) ?></span>
        <span aria-hidden="true">•</span>
        <span>Updated <?= htmlspecialchars($post['date']) ?></span>
        <span aria-hidden="true">•</span>
        <span><?= htmlspecialchars($post['readTime']) ?></span>
      </div>
    </div>

    <?php if (!empty($post['banner'])): ?>
    <div class="container-narrow article-banner-wrap">
      <img
        src="<?= htmlspecialchars($post['banner']) ?>"
        alt="<?= htmlspecialchars($post['title']) ?>"
        width="1600"
        height="900"
        loading="eager"
        fetchpriority="high"
        class="article-banner-img"
      >
    </div>
    <?php endif; ?>
  </header>

  <!-- Article Body -->
  <article class="article-body">
    <div class="container-article">

      <?php if (!empty($post['tldr'])): ?>
      <div class="article-tldr">
        <div class="kicker" style="color: var(--pink-ink); margin-bottom: 8px;">In Brief</div>
        <p class="statement article-tldr-text"><?= $post['tldr'] ?></p>
      </div>
      <?php endif; ?>

      <?php if (!empty($post['keyTakeaways'])): ?>
      <section class="article-takeaways" aria-label="Key takeaways">
        <h2 class="article-takeaways-heading">Key Takeaways</h2>
        <ul>
          <?php foreach ($post['keyTakeaways'] as $point): ?>
            <li><?= $point ?></li>
          <?php endforeach; ?>
        </ul>
      </section>
      <?php endif; ?>

      <?php foreach ($post['sections'] as $section): ?>
      <section class="article-section">
        <h2 class="display small article-h2"><?= htmlspecialchars($section['heading']) ?></h2>
        <?php foreach ($section['blocks'] as $block): ?>
          <?php if ($block['type'] === 'p'): ?>
            <p><?= $block['html'] ?></p>
          <?php elseif ($block['type'] === 'ul'): ?>
            <ul class="article-list">
              <?php foreach ($block['items'] as $li): ?>
                <li><?= $li ?></li>
              <?php endforeach; ?>
            </ul>
          <?php elseif ($block['type'] === 'table'): ?>
            <div class="table-scroll">
              <table class="article-table">
                <?php if (!empty($block['header'])): ?>
                <thead>
                  <tr>
                    <?php foreach ($block['header'] as $th): ?>
                      <th><?= $th ?></th>
                    <?php endforeach; ?>
                  </tr>
                </thead>
                <?php endif; ?>
                <tbody>
                  <?php foreach ($block['rows'] as $row): ?>
                    <tr>
                      <?php foreach ($row as $td): ?>
                        <td><?= $td ?></td>
                      <?php endforeach; ?>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        <?php endforeach; ?>
      </section>
      <?php endforeach; ?>

      <?php if (!empty($post['faqs'])): ?>
      <section class="article-faq" aria-label="Frequently asked questions">
        <h2 class="display small article-h2">Frequently Asked Questions</h2>
        <div class="faq-list">
          <?php foreach ($post['faqs'] as $faq): ?>
          <div class="faq-item">
            <h3 class="faq-question"><?= htmlspecialchars($faq['q']) ?></h3>
            <p class="faq-answer"><?= $faq['aHtml'] ?></p>
          </div>
          <?php endforeach; ?>
        </div>
      </section>
      <?php endif; ?>

      <?php if (!empty($post['sources'])): ?>
      <section class="article-sources" aria-label="Sources and references">
        <h2 class="kicker" style="color: var(--ink); margin-bottom: 16px;">Sources</h2>
        <ol class="sources-list">
          <?php foreach ($post['sources'] as $src): ?>
            <li><?= $src ?></li>
          <?php endforeach; ?>
        </ol>
      </section>
      <?php endif; ?>

      <!-- About the Author -->
      <div class="article-author-box">
        <div class="kicker">About the author</div>
        <p style="font-size: 0.9375rem; margin-bottom: 0;">
          <strong>Avani Jain</strong> is the founder of Whole Lot Media. She works at the intersection of brand strategy, cultural research and human behaviour. <a href="/about" class="article-inline-link">Read more about Avani →</a>
        </p>
      </div>

      <?php if (!empty($post['relatedSlugs'])): ?>
      <section class="article-related" aria-label="Related reflections">
        <div class="kicker" style="color: var(--pink-ink); margin-bottom: 16px;">Related Reflections</div>
        <div class="related-grid">
          <?php foreach ($post['relatedSlugs'] as $relSlug): ?>
            <?php if (!empty($postsBySlug[$relSlug])): $rel = $postsBySlug[$relSlug]; ?>
            <a href="<?= htmlspecialchars($rel['url']) ?>" class="related-card">
              <span class="eyebrow" style="margin-bottom: 8px;"><?= htmlspecialchars($rel['category']) ?></span>
              <h3><?= htmlspecialchars($rel['title']) ?></h3>
              <span class="related-card-meta"><?= htmlspecialchars($rel['readTime']) ?> →</span>
            </a>
            <?php endif; ?>
          <?php endforeach; ?>
        </div>
      </section>
      <?php endif; ?>

      <div class="actions" style="margin-top: 40px;">
        <a class="btn dark" href="/contact">Discuss This Perspective →</a>
        <a class="btn" href="/reflections">Browse All Reflections</a>
      </div>
    </div>
  </article>
</main>

<?php include __DIR__ . '/../partials/footer.php'; ?>
</div>
<script src="/assets/js/main.js" defer></script>
</body>
</html>
