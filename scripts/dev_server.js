const http = require('http');
const fs = require('fs');
const path = require('path');
const url = require('url');

const PORT = 8088;
const ROOT = path.resolve(__dirname, '..');

const MIME_TYPES = {
  '.html': 'text/html; charset=utf-8',
  '.php': 'text/html; charset=utf-8',
  '.css': 'text/css; charset=utf-8',
  '.js': 'application/javascript; charset=utf-8',
  '.json': 'application/json; charset=utf-8',
  '.svg': 'image/svg+xml',
  '.png': 'image/png',
  '.jpg': 'image/jpeg',
  '.jpeg': 'image/jpeg',
  '.webp': 'image/webp',
  '.woff2': 'font/woff2',
  '.xml': 'application/xml',
  '.txt': 'text/plain; charset=utf-8'
};

function renderPhpSimple(filePath, query = {}) {
  let content = fs.readFileSync(filePath, 'utf8');
  const baseDir = path.dirname(filePath);

  // Extract variables
  const pageMatch = content.match(/\$page\s*=\s*['"]([^'"]+)['"]/);
  const page = pageMatch ? pageMatch[1] : '';
  const pageTitleMatch = content.match(/\$pageTitle\s*=\s*['"]([^'"]+)['"]/);
  const pageTitle = pageTitleMatch ? pageTitleMatch[1] : '';
  const pageDescMatch = content.match(/\$pageDescription\s*=\s*['"]([^'"]+)['"]/);
  const pageDescription = pageDescMatch ? pageDescMatch[1] : '';
  const pagePathMatch = content.match(/\$pagePath\s*=\s*['"]([^'"]+)['"]/);
  const pagePath = pagePathMatch ? pagePathMatch[1] : '/';
  const initialType = query.type || 'Start a Project';
  const status = query.status || '';

  // Process includes recursively
  content = content.replace(/<\?php\s+include\s+__DIR__\s*\.\s*['"]([^'"]+)['"];\s*\?>/g, (m, inc) => {
    const incPath = path.resolve(baseDir, '.' + inc);
    if (fs.existsSync(incPath)) {
      let incContent = fs.readFileSync(incPath, 'utf8');
      return incContent;
    }
    return '';
  });

  // Handle meta variables
  const siteTitle = 'Whole Lot Media — Strategy · Culture · Research · Growth';
  const metaTitle = pageTitle ? pageTitle + ' — Whole Lot Media' : siteTitle;
  const metaDesc = pageDescription || 'Whole Lot Media is an independent strategy, research and growth practice exploring how people, culture and context shape businesses and the world around them.';

  content = content.replace(/<\?=\s*htmlspecialchars\(\$metaTitle\)\s*\?>/g, metaTitle);
  content = content.replace(/<\?=\s*htmlspecialchars\(\$metaDescription\)\s*\?>/g, metaDesc);
  content = content.replace(/<\?=\s*htmlspecialchars\(\$canonicalUrl\)\s*\?>/g, 'https://thewholelotmedia.com' + pagePath);
  content = content.replace(/<\?=\s*htmlspecialchars\(\$ogImage\)\s*\?>/g, 'https://thewholelotmedia.com/assets/img/og/og-image.jpg');

  // Handle conditional active classes in header/nav
  const isInitiativeActive = ['founders-lab', 'reflections'].includes(page);
  content = content.replace(/<\?=\s*\$page\s*===\s*'([^']+)'\s*\?\s*'active'\s*:\s*''\s*\?>/g, (m, p) => p === page ? 'active' : '');
  content = content.replace(/<\?=\s*\$page\s*===\s*'([^']+)'\s*\?\s*'pink'\s*:\s*''\s*\?>/g, (m, p) => p === page ? 'pink' : '');
  content = content.replace(/<\?=\s*\$page\s*===\s*'([^']+)'\s*\?\s*'aria-current="page"'\s*:\s*''\s*\?>/g, (m, p) => p === page ? 'aria-current="page"' : '');
  content = content.replace(/<\?=\s*\$isInitiativeActive\s*\?\s*'active'\s*:\s*''\s*\?>/g, isInitiativeActive ? 'active' : '');

  // Handle contact form helpers
  content = content.replace(/<\?=\s*\$initialType\s*===\s*'([^']+)'\s*\?\s*'active'\s*:\s*''\s*\?>/g, (m, val) => initialType === val ? 'active' : '');
  content = content.replace(/<\?=\s*stripos\(\$initialType,\s*'([^']+)'\)\s*!==\s*false\s*\?\s*'active'\s*:\s*''\s*\?>/g, (m, val) => initialType.toLowerCase().includes(val.toLowerCase()) ? 'active' : '');
  content = content.replace(/<\?=\s*stripos\(\$initialType,\s*'([^']+)'\)\s*!==\s*false\s*\?\s*'selected'\s*:\s*''\s*\?>/g, (m, val) => initialType.toLowerCase().includes(val.toLowerCase()) ? 'selected' : '');
  content = content.replace(/<\?=\s*\(\$initialType\s*===\s*'Something Else'\s*\|\|\s*\$initialType\s*===\s*'Tell Us About It'\)\s*\?\s*'selected'\s*:\s*''\s*\?>/g, (initialType === 'Something Else' || initialType === 'Tell Us About It') ? 'selected' : '');

  // Status alerts in contact
  content = content.replace(/<\?php\s+if\s*\(\$status\s*===\s*'missing'\):\s*\?>([\s\S]*?)<\?php\s+elseif\s*\(\$status\s*===\s*'turnstile'\):\s*\?>([\s\S]*?)<\?php\s+elseif\s*\(\$status\s*===\s*'mail'\):\s*\?>([\s\S]*?)<\?php\s+endif;\s*\?>/g, (m, c1, c2, c3) => {
    if (status === 'missing') return c1;
    if (status === 'turnstile') return c2;
    if (status === 'mail') return c3;
    return '';
  });

  // Schema condition on about page
  content = content.replace(/<\?php\s+if\s*\(isset\(\$page\)\s*&&\s*\$page\s*===\s*'about'\):\s*\?>([\s\S]*?)<\?php\s+endif;\s*\?>/g, (m, schema) => {
    return page === 'about' ? schema : '';
  });

  // Clean remaining PHP open/close tags
  content = content.replace(/<\?php[\s\S]*?\?>/g, '');
  content = content.replace(/<\?=\s*[\s\S]*?\?>/g, '');

  return content;
}

function escHtml(s) {
  return String(s || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
}

function decodeEntities(s) {
  return String(s || '').replace(/&quot;/g, '"').replace(/&#39;/g, "'").replace(/&amp;/g, '&').replace(/&lt;/g, '<').replace(/&gt;/g, '>');
}

function renderReflectionsHub() {
  const posts = JSON.parse(fs.readFileSync(path.join(ROOT, 'reflections', 'posts.json'), 'utf8'));
  const categories = [
    'All Notes', 'Hidden in Plain Sight', 'Stories That Built Us', 'Marketing, But Human',
    'Field Notes', 'Whole Lot Media Thinking', 'Making Whole Lot Media', 'Right Now'
  ];
  const filterBtns = categories.map((cat, idx) =>
    `<button type="button" class="filter-btn ${idx === 0 ? 'active' : ''}" data-filter="${escHtml(cat)}" aria-pressed="${idx === 0 ? 'true' : 'false'}">${escHtml(cat)}</button>`
  ).join('\n        ');
  const cards = posts.map((post, idx) => `
          <article class="reflection-card ${idx === 0 ? 'is-featured' : ''}" data-category="${escHtml(post.category)}" data-reveal>
            <a href="${escHtml(post.url)}" class="reflection-card-link">
              ${post.banner ? `<div class="reflection-card-img-box"><img src="${escHtml(post.banner)}" alt="${escHtml(post.title)}" width="1600" height="900" loading="${idx < 2 ? 'eager' : 'lazy'}"></div>` : ''}
              <div class="reflection-card-body">
                <div class="reflection-card-top">
                  <span class="eyebrow" style="margin-bottom: 10px;">${escHtml(post.category)}</span>
                  <h2 class="reflection-card-title">${escHtml(post.title)}</h2>
                  <p class="reflection-card-excerpt">${escHtml(decodeEntities(String(post.tldr || '').replace(/<[^>]+>/g, '')))}</p>
                </div>
                <div class="reflection-card-footer">
                  <span class="reflection-card-meta">${escHtml(post.date)} · ${escHtml(post.readTime)}</span>
                  <span class="reflection-card-cta">Read →</span>
                </div>
              </div>
            </a>
          </article>`).join('\n');

  let html = renderPhpSimple(path.join(ROOT, 'reflections.php'));
  html = html.replace(/<div class="reflections-filter-bar"[\s\S]*?<\/div>\s*<!-- Published Reflections Grid -->[\s\S]*?<\/div>\s*<!-- Empty Filter State -->/, `<div class="reflections-filter-bar" role="group" aria-label="Filter reflections by category" data-reveal>${filterBtns}</div>\n<div class="reflections-grid" id="reflections-grid">${cards}</div>\n<!-- Empty Filter State -->`);
  return html;
}

function renderReflectionPost(slug) {
  const posts = JSON.parse(fs.readFileSync(path.join(ROOT, 'reflections', 'posts.json'), 'utf8'));
  const bySlug = Object.fromEntries(posts.map(p => [p.slug, p]));
  const post = bySlug[slug];
  if (!post) return null;

  const metaHtml = renderPhpSimple(path.join(ROOT, 'partials', 'meta.php'))
    .replace(/<title>[\s\S]*?<\/title>/, `<title>${escHtml((post.seo && post.seo.metaTitle) || post.title)} — Whole Lot Media</title>`)
    .replace(/<meta name="description"[^>]*>/, `<meta name="description" content="${escHtml((post.seo && post.seo.metaDescription) || '')}">`);
  const headerHtml = renderPhpSimple(path.join(ROOT, 'partials', 'header.php'))
    .replace('class=""', 'class="active"');
  const footerHtml = renderPhpSimple(path.join(ROOT, 'partials', 'footer.php'));

  const sectionsHtml = (post.sections || []).map(sec => {
    const blocksHtml = (sec.blocks || []).map(b => {
      if (b.type === 'p') return `<p>${b.html}</p>`;
      if (b.type === 'ul') return `<ul class="article-list">${b.items.map(li => `<li>${li}</li>`).join('')}</ul>`;
      if (b.type === 'table') {
        const thead = b.header && b.header.length ? `<thead><tr>${b.header.map(h => `<th>${h}</th>`).join('')}</tr></thead>` : '';
        const tbody = `<tbody>${(b.rows || []).map(r => `<tr>${r.map(c => `<td>${c}</td>`).join('')}</tr>`).join('')}</tbody>`;
        return `<div class="table-scroll"><table class="article-table">${thead}${tbody}</table></div>`;
      }
      return '';
    }).join('\n');
    return `<section class="article-section"><h2 class="display small article-h2">${escHtml(sec.heading)}</h2>${blocksHtml}</section>`;
  }).join('\n');

  const faqHtml = (post.faqs && post.faqs.length) ? `<section class="article-faq"><h2 class="display small article-h2">Frequently Asked Questions</h2><div class="faq-list">${post.faqs.map(f => `<div class="faq-item"><h3 class="faq-question">${escHtml(f.q)}</h3><p class="faq-answer">${f.aHtml}</p></div>`).join('')}</div></section>` : '';
  const srcHtml = (post.sources && post.sources.length) ? `<section class="article-sources"><h2 class="kicker" style="color: var(--ink); margin-bottom: 16px;">Sources</h2><ol class="sources-list">${post.sources.map(s => `<li>${s}</li>`).join('')}</ol></section>` : '';
  const relHtml = (post.relatedSlugs && post.relatedSlugs.length) ? `<section class="article-related"><div class="kicker" style="color: var(--pink-ink); margin-bottom: 16px;">Related Reflections</div><div class="related-grid">${post.relatedSlugs.map(rs => bySlug[rs]).filter(Boolean).map(r => `<a href="${escHtml(r.url)}" class="related-card"><span class="eyebrow" style="margin-bottom: 8px;">${escHtml(r.category)}</span><h3>${escHtml(r.title)}</h3><span class="related-card-meta">${escHtml(r.readTime)} →</span></a>`).join('')}</div></section>` : '';

  return `<!doctype html><html lang="en"><head>${metaHtml}</head><body><div class="reading-progress-bar" aria-hidden="true"></div><div class="site-shell">${headerHtml}<main id="main-content"><header class="article-header"><div class="container-article"><div style="margin-bottom: 24px;"><a href="/reflections" class="kicker" style="color: var(--pink-ink); display: inline-flex; align-items: center; gap: 6px;">← Back to Reflections</a></div><span class="eyebrow">${escHtml(post.category.toUpperCase())}</span><h1 class="display article-title-display">${escHtml(post.title)}</h1><div class="article-meta-row"><span>By <strong>${escHtml(post.author)}</strong>, ${escHtml(post.authorRole)}</span><span>•</span><span>Updated ${escHtml(post.date)}</span><span>•</span><span>${escHtml(post.readTime)}</span></div></div>${post.banner ? `<div class="container-narrow article-banner-wrap"><img src="${escHtml(post.banner)}" alt="${escHtml(post.title)}" width="1600" height="900" class="article-banner-img"></div>` : ''}</header><article class="article-body"><div class="container-article">${post.tldr ? `<div class="article-tldr"><div class="kicker" style="color: var(--pink-ink); margin-bottom: 8px;">In Brief</div><p class="statement article-tldr-text">${post.tldr}</p></div>` : ''}${post.keyTakeaways && post.keyTakeaways.length ? `<section class="article-takeaways"><h2 class="article-takeaways-heading">Key Takeaways</h2><ul>${post.keyTakeaways.map(k => `<li>${k}</li>`).join('')}</ul></section>` : ''}${sectionsHtml}${faqHtml}${srcHtml}<div class="article-author-box"><div class="kicker">About the author</div><p style="font-size: 0.9375rem; margin-bottom: 0;"><strong>Avani Jain</strong> is the founder of Whole Lot Media. She works at the intersection of brand strategy, cultural research and human behaviour. <a href="/about" class="article-inline-link">Read more about Avani →</a></p></div>${relHtml}<div class="actions" style="margin-top: 40px;"><a class="btn dark" href="/contact">Discuss This Perspective →</a><a class="btn" href="/reflections">Browse All Reflections</a></div></div></article></main>${footerHtml}</div><script src="/assets/js/main.js" defer></script></body></html>`;
}

const server = http.createServer((req, res) => {
  const parsedUrl = url.parse(req.url, true);
  let pathname = parsedUrl.pathname;

  if (pathname === '/blog' || pathname === '/blog/') {
    res.writeHead(301, { Location: '/reflections' });
    return res.end();
  }
  const blogMatch = pathname.match(/^\/blog\/([a-z0-9-]+)\/?$/);
  if (blogMatch) {
    res.writeHead(301, { Location: '/reflections/' + blogMatch[1] });
    return res.end();
  }
  if (pathname === '/reflections' || pathname === '/reflections/') {
    res.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8' });
    return res.end(renderReflectionsHub());
  }
  const postMatch = pathname.match(/^\/reflections\/([a-z0-9-]+)\/?$/);
  if (postMatch && !fs.existsSync(path.join(ROOT, pathname + '.php'))) {
    const html = renderReflectionPost(postMatch[1]);
    if (html) {
      res.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8' });
      return res.end(html);
    }
  }

  // Extensionless routing
  if (pathname === '/') {
    pathname = '/index.php';
  } else if (!path.extname(pathname)) {
    if (fs.existsSync(path.join(ROOT, pathname + '.php'))) {
      pathname = pathname + '.php';
    } else if (fs.existsSync(path.join(ROOT, pathname, 'index.php'))) {
      pathname = path.join(pathname, 'index.php');
    }
  }

  const filePath = path.join(ROOT, pathname);

  if (!fs.existsSync(filePath)) {
    const notFoundPath = path.join(ROOT, '404.php');
    if (fs.existsSync(notFoundPath)) {
      const body = renderPhpSimple(notFoundPath, parsedUrl.query);
      res.writeHead(404, { 'Content-Type': 'text/html; charset=utf-8' });
      return res.end(body);
    }
    res.writeHead(404, { 'Content-Type': 'text/plain' });
    return res.end('404 Not Found');
  }

  const ext = path.extname(filePath).toLowerCase();

  if (ext === '.php') {
    try {
      const html = renderPhpSimple(filePath, parsedUrl.query);
      res.writeHead(200, { 'Content-Type': 'text/html; charset=utf-8' });
      return res.end(html);
    } catch (err) {
      console.error(err);
      res.writeHead(500, { 'Content-Type': 'text/plain' });
      return res.end('500 Internal Error');
    }
  }

  const contentType = MIME_TYPES[ext] || 'application/octet-stream';
  res.writeHead(200, { 'Content-Type': contentType });
  fs.createReadStream(filePath).pipe(res);
});

server.listen(PORT, '127.0.0.1', () => {
  console.log(`Development preview server running at http://127.0.0.1:${PORT}`);
});
