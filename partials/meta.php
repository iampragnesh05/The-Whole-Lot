<?php
$siteTitle = 'Whole Lot Media — Strategy · Culture · Research · Growth';
$metaTitle = !empty($pageTitle) ? $pageTitle . ' — Whole Lot Media' : $siteTitle;
$metaDescription = $pageDescription ?? 'Whole Lot Media is an independent strategy, research and growth practice exploring how people, culture and context shape businesses and the world around them.';
$canonicalUrl = 'https://thewholelotmedia.com' . ($pagePath ?? '/');
$ogImage = $customOgImage ?? 'https://thewholelotmedia.com/assets/img/og/og-image.jpg';
$ogWidth = $customOgWidth ?? '1200';
$ogHeight = $customOgHeight ?? '630';
$ogType = $customOgType ?? 'website';
?>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($metaTitle) ?></title>
<meta name="description" content="<?= htmlspecialchars($metaDescription) ?>">
<?php if (!empty($pageKeywords)): ?>
<meta name="keywords" content="<?= htmlspecialchars($pageKeywords) ?>">
<?php endif; ?>
<link rel="canonical" href="<?= htmlspecialchars($canonicalUrl) ?>">

<!-- OpenGraph / Social Meta -->
<meta property="og:type" content="<?= htmlspecialchars($ogType) ?>">
<meta property="og:site_name" content="Whole Lot Media">
<meta property="og:title" content="<?= htmlspecialchars($metaTitle) ?>">
<meta property="og:description" content="<?= htmlspecialchars($metaDescription) ?>">
<meta property="og:url" content="<?= htmlspecialchars($canonicalUrl) ?>">
<meta property="og:image" content="<?= htmlspecialchars($ogImage) ?>">
<meta property="og:image:width" content="<?= htmlspecialchars((string)$ogWidth) ?>">
<meta property="og:image:height" content="<?= htmlspecialchars((string)$ogHeight) ?>">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= htmlspecialchars($metaTitle) ?>">
<meta name="twitter:description" content="<?= htmlspecialchars($metaDescription) ?>">
<meta name="twitter:image" content="<?= htmlspecialchars($ogImage) ?>">

<!-- Font Preloads (Self-hosted woff2) -->
<link rel="preload" href="/assets/fonts/BebasNeue-Regular.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/assets/fonts/InterTight-Light.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/assets/fonts/InterTight-Regular.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/assets/fonts/InterTight-Bold.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/assets/fonts/Oswald-ExtraLight.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/assets/fonts/DMSans-400.woff2" as="font" type="font/woff2" crossorigin>

<!-- Stylesheet & Favicon -->
<link rel="stylesheet" href="/assets/css/styles.css">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">

<!-- Organization Schema JSON-LD -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Organization",
  "name": "Whole Lot Media",
  "url": "https://thewholelotmedia.com/",
  "logo": "https://thewholelotmedia.com/assets/img/logo.png",
  "description": "An independent strategy, research and growth practice exploring how people, culture and context shape businesses and the world around them.",
  "email": "hello@thewholelotmedia.com",
  "founder": {
    "@type": "Person",
    "name": "Avani Jain"
  }
}
</script>

<?php if (isset($page) && $page === 'about'): ?>
<!-- Person Schema for Founder Avani Jain -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Person",
  "name": "Avani Jain",
  "jobTitle": "Founder & Lead Consultant",
  "worksFor": {
    "@type": "Organization",
    "name": "Whole Lot Media"
  },
  "url": "https://thewholelotmedia.com/about",
  "image": "https://thewholelotmedia.com/assets/img/founder.jpeg",
  "description": "Avani Jain is the founder of The Whole Lot, a cultural intelligence, marketing, communications and research practice based in Bengaluru, and is building Ground Signal, a cultural and business intelligence platform."
}
</script>
<?php endif; ?>
<?php if (!empty($extraJsonLd)): ?>
<?= $extraJsonLd ?>
<?php endif; ?>
