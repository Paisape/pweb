const fs = require('fs');
const path = require('path');
const { execSync } = require('child_process');

const root = __dirname;
const dist = path.join(root, 'dist');
const SITE = 'https://paisape.in';

console.log('--- Starting Cloudflare Pages Build ---');

// 0. Compile minified Tailwind CSS into css/site.css (replaces render-blocking Tailwind Play CDN)
if (fs.existsSync(path.join(root, 'src', 'input.css'))) {
  console.log('Compiling minified Tailwind CSS -> css/site.css ...');
  execSync('npx tailwindcss -i src/input.css -o css/site.css --minify', { cwd: root, stdio: 'inherit' });
  const customStylePath = path.join(root, 'css', 'style.css');
  if (fs.existsSync(customStylePath)) {
    const twCss = fs.readFileSync(path.join(root, 'css', 'site.css'), 'utf8');
    const customCss = fs.readFileSync(customStylePath, 'utf8');
    fs.writeFileSync(path.join(root, 'css', 'site.css'), twCss + '\n' + customCss, 'utf8');
  }
}

// 1. Clean and create dist directory
if (fs.existsSync(dist)) {
  fs.rmSync(dist, { recursive: true, force: true });
}
fs.mkdirSync(dist, { recursive: true });

// 2. Helper to get top blogs HTML for homepage
function getTopBlogsHtml(count = 3) {
  const blogsDataPath = path.join(root, 'includes', 'blogs_data.php');
  if (!fs.existsSync(blogsDataPath)) return '';
  const raw = fs.readFileSync(blogsDataPath, 'utf8');

  const blocks = raw.split(/\[\s*'slug'\s*=>/g).slice(1);
  const blogs = [];

  for (const block of blocks) {
    const slug = block.match(/^\s*'([^']+)'/)?.[1] || block.match(/'slug'\s*=>\s*'([^']+)'/)?.[1] || '';
    const urlM = block.match(/'url'\s*=>\s*'([^']+)'/);
    const titleM = block.match(/'title'\s*=>\s*'([^']+)'/);
    const imgM = block.match(/'image'\s*=>\s*'([^']+)'/);
    const catM = block.match(/'category'\s*=>\s*'([^']+)'/);
    const readM = block.match(/'read_time'\s*=>\s*'([^']+)'/);
    const dateM = block.match(/'date'\s*=>\s*'([^']+)'/);
    const tsM = block.match(/strtotime\(['"]([^'"]+)['"]\)/);
    const descM = block.match(/'description'\s*=>\s*["']([\s\S]*?)["']\s*(\]|,)/);

    if (slug && titleM) {
      const ts = tsM ? Date.parse(tsM[1].replace(' ', 'T')) : (dateM ? Date.parse(dateM[1]) : 0);
      blogs.push({
        url: urlM ? urlM[1] : `/blog/${slug}`,
        title: titleM[1],
        image: imgM ? imgM[1] : '/assets/paisape-og-banner.jpg',
        category: catM ? catM[1] : 'Engineering & Architecture',
        read_time: readM ? readM[1] : '10 min read',
        date: dateM ? dateM[1] : '04 Nov 2026',
        description: descM ? descM[1] : '',
        ts: Number.isNaN(ts) ? 0 : ts
      });
    }
  }

  blogs.sort((a, b) => b.ts - a.ts);
  return blogs.slice(0, count).map(b => `
    <article class="card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">
      <a href="${b.url}" class="block overflow-hidden h-44 bg-slate-100">
        <img src="${b.image}" alt="${b.title}" class="h-full w-full object-cover transition duration-500 hover:scale-105" loading="lazy" />
      </a>
      <div class="flex flex-1 flex-col p-6">
        <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
          <span class="text-brand">${b.category}</span>
          <span class="text-body/50">${b.read_time}</span>
        </div>
        <a href="${b.url}">
          <h3 class="mt-3 font-display text-[15px] font-bold leading-snug text-ink hover:text-brand">${b.title}</h3>
        </a>
        <p class="mt-2 text-[12.5px] leading-relaxed text-body line-clamp-3">${b.description}</p>
        <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
          <span class="text-[11px] text-body/70">${b.date}</span>
          <a href="${b.url}" class="inline-flex items-center gap-1.5 text-[12px] font-semibold text-brand">Read <span class="arrow">&rarr;</span></a>
        </div>
      </div>
    </article>
  `).join('\n');
}

// Blog registry map for related links & structured data
const FREE_TOOL_SLUGS = new Set([
  'excel-reconciliation-tool',
  'upi-qr-generator',
  'card-bin-lookup',
  'ifsc-finder',
  'hsn-sac-finder',
  'gst-invoice-generator',
  'mcc-finder'
]);

const PRODUCT_SLUGS = new Set([
  'payment-orchestrator',
  'payout',
  'connected-banking',
  'payment-gateway',
  'upi-switch',
  'neobanking',
  'qr-code-solution',
  'soundbox',
  'pos-solution',
  'bbps',
  'upi',
  'aeps',
  'onboarding-solution',
  'reconciliation-solution',
  'switching-solution',
  'sms-solution',
  'waba-solution'
]);

// Map blog topic keywords -> primary product CTA + related articles
function getBlogProductMapping(slug) {
  if (/upi-switch|active-active|upi-circle|upi-lite|upi-icd|upi-autopay|autopay|credit-line|rupay-credit|upi-mdr|upi-decline|upi-success|dispute|hello-upi|erupi|cross-border-fast/.test(slug)) {
    return {
      productUrl: '/upi-switch',
      productName: 'Paisape Enterprise UPI Switch',
      ctaText: 'Build resilient, sub-80ms UPI infrastructure with Paisape Enterprise UPI Switch &rarr;'
    };
  }
  if (/failover|routing|orchestration|chargeback|fraud|mulehunter|mid-and-tid|tokenisation|pci-dss|pa-cb/.test(slug)) {
    return {
      productUrl: '/payment-orchestrator',
      productName: 'Paisape Payment Orchestrator',
      ctaText: 'Boost checkout success rates by up to 14% with Paisape Payment Orchestrator &rarr;'
    };
  }
  if (/reconciliation|nodal|audit|iso-20022|bharat-connect/.test(slug)) {
    return {
      productUrl: '/reconciliation-solution',
      productName: 'Paisape Automated Reconciliation',
      ctaText: 'Automate T+0 multi-bank settlement reconciliation with Paisape &rarr;'
    };
  }
  if (/soundbox|softpos|pos-terminal/.test(slug)) {
    return {
      productUrl: '/soundbox',
      productName: 'Paisape Soundbox & POS Solutions',
      ctaText: 'Explore Paisape Audio Soundbox &amp; SmartPOS acquiring infrastructure &rarr;'
    };
  }
  if (/aeps/.test(slug)) {
    return {
      productUrl: '/aeps',
      productName: 'Paisape AePS Stack',
      ctaText: 'Deploy NPCI-compliant AePS rails with Paisape &rarr;'
    };
  }
  if (/bbps/.test(slug)) {
    return {
      productUrl: '/bbps',
      productName: 'Paisape BBPS Infrastructure',
      ctaText: 'Launch Bharat BillPay (BBPS) collections with Paisape &rarr;'
    };
  }
  if (/waba|textzi|sms/.test(slug)) {
    return {
      productUrl: '/waba-solution',
      productName: 'Paisape WABA & SMS Notification Rails',
      ctaText: 'Deliver sub-second payment alerts with Paisape WABA &amp; SMS Rails &rarr;'
    };
  }
  if (/neobanking|account-aggregator|ocen|uli|kyc|facerd|dpdpa/.test(slug)) {
    return {
      productUrl: '/connected-banking',
      productName: 'Paisape Connected Banking & Onboarding',
      ctaText: 'Explore Paisape Connected Banking &amp; Digital Onboarding APIs &rarr;'
    };
  }
  return {
    productUrl: '/payment-gateway',
    productName: 'Paisape Payment Gateway',
    ctaText: 'Scale payments, payouts &amp; orchestration on Paisape Financial Infrastructure &rarr;'
  };
}

function getProductRelatedBlogs(slug) {
  const map = {
    'payment-gateway': [
      { url: '/blog/payment-gateway-settlement-time', title: 'Payment Gateway Settlement Time: What T+1 Means & Why Delays Happen' },
      { url: '/blog/payment-aggregator-vs-payment-gateway', title: 'Payment Aggregator vs Payment Gateway: RBI 2025 Rules Explained' },
      { url: '/blog/upi-intent-vs-collect-vs-qr', title: 'UPI Intent, Collect or QR: Which Should Your Checkout Use?' },
      { url: '/blog/payment-gateway-failover-architecture', title: 'Payment Gateway Failover Architecture & Zero-Downtime Routing' }
    ],
    'upi': [
      { url: '/blog/upi-intent-vs-collect-vs-qr', title: 'UPI Intent, Collect or QR: Which Should Your Checkout Use?' },
      { url: '/blog/npci-upi-dispute-rules-nov-2026-merchants', title: 'NPCI UPI Dispute Rules (Nov 25, 2026) — What Changes for Merchants' },
      { url: '/blog/upi-decline-codes', title: 'Complete Guide to UPI Decline & Error Codes' }
    ],
    'onboarding-solution': [
      { url: '/blog/penny-drop-bank-account-verification', title: 'Penny Drop Verification: How Bank Account Checks Work' },
      { url: '/blog/payment-aggregator-vs-payment-gateway', title: 'Payment Aggregator vs Payment Gateway: Merchant KYC Under RBI 2025 Rules' },
      { url: '/blog/aadhaar-ekyc-vs-ckyc-vcip', title: 'Aadhaar eKYC vs CKYC vs V-CIP: Which KYC Method to Choose?' }
    ],
    'payment-orchestrator': [
      { url: '/blog/payment-orchestration', title: 'Enterprise Payment Orchestration: Multi-Acquirer Routing Blueprint' },
      { url: '/blog/smart-dynamic-routing-multi-acquirer-gateways', title: 'Smart Dynamic Routing: Thompson Sampling & Health Probes' },
      { url: '/blog/upi-success-rate-drops', title: 'Why Your UPI Success Rate Drops at 9 PM — And What Routing Can Do' },
      { url: '/blog/ai-chargeback-arbitration-prevention-engine', title: 'Real-Time AI Chargeback Defense & Visa CE 3.0' }
    ],
    'upi-switch': [
      { url: '/blog/upi-switch-active-active-multi-region-architecture', title: 'Active-Active Multi-Region UPI Switch Architecture' },
      { url: '/blog/npci-upi-dispute-rules-nov-2026-merchants', title: 'NPCI UPI Dispute Rules (Nov 25, 2026) — What Changes for Merchants' },
      { url: '/blog/upi-decline-codes', title: 'Complete Guide to UPI Decline & Error Codes' },
      { url: '/blog/npci-autopay-recurring-mandate-switch', title: 'NPCI UPI AutoPay Recurring Mandate Switch Architecture' }
    ],
    'payout': [
      { url: '/blog/imps-neft-rtgs-upi-payouts', title: 'IMPS, NEFT, RTGS or UPI: Which Rail Should Your Payouts Use?' },
      { url: '/blog/penny-drop-bank-account-verification', title: 'Penny Drop Verification: How to Check a Bank Account Before You Pay' },
      { url: '/blog/nodal-accounts', title: 'Escrow Accounts & Settlement Cycles (Formerly Nodal Accounts)' }
    ],
    'connected-banking': [
      { url: '/blog/neobanking-api-architecture', title: 'Neobanking API Architecture & Virtual Account Rails' },
      { url: '/blog/account-aggregator-fiu-architecture', title: 'Account Aggregator (AA) FIU Integration Blueprint' },
      { url: '/blog/multi-bank-reconciliation-engine', title: 'Multi-Bank Reconciliation Engine for Corporate Treasury' }
    ],
    'reconciliation-solution': [
      { url: '/blog/multi-bank-reconciliation-engine', title: 'Multi-Bank Automated Reconciliation Engine' },
      { url: '/blog/audit-trails', title: 'Immutable Payment Audit Trails & Ledger Integrity' },
      { url: '/blog/nodal-accounts', title: 'Nodal Account Settlement & T+0 Reconciliation' }
    ],
    'soundbox': [
      { url: '/blog/soundbox-audio-notification-rails', title: 'Inside Audio Soundbox Real-Time Notification Rails' },
      { url: '/blog/soundbox-vs-pos-retail', title: 'Soundbox vs SmartPOS for Indian Retail Merchants' },
      { url: '/blog/merchant-acquiring-dynamic-qr-engine', title: 'Merchant Acquiring Dynamic QR Engine Architecture' }
    ],
    'aeps': [
      { url: '/blog/aeps-mechanics', title: 'How Aadhaar Enabled Payment System (AePS) Works' },
      { url: '/blog/aeps-security-update-2026', title: 'AePS Security & Liveness Updates in 2026' }
    ],
    'bbps': [
      { url: '/blog/bbps-integration', title: 'BBPS API Integration Blueprint for Biller & Agent Institutions' },
      { url: '/blog/bharat-connect-b2b-invoice-settlement', title: 'Bharat Connect B2B Invoice Settlement Rails' }
    ]
  };
  return map[slug] || [
    { url: '/blog/npci-upi-dispute-rules-nov-2026-merchants', title: 'NPCI UPI Dispute Rules (Nov 25, 2026) — What Changes for Merchants' },
    { url: '/blog/post-quantum-security-in-fintech', title: 'Post-Quantum Security in Fintech: Why Indian Payment Infrastructure Must Prepare Today' },
    { url: '/blog/payment-orchestration', title: 'Enterprise Payment Orchestration & Smart Routing Guide' }
  ];
}

function escapeJsonStr(s) {
  return String(s || '').replace(/<[^>]+>/g, '').replace(/\s+/g, ' ').trim();
}

function buildAutoJsonLd(urlPath, html) {
  const blocks = [];
  const titleM = html.match(/<title>([\s\S]*?)<\/title>/i);
  const descM = html.match(/<meta\s+name="description"\s+content="([^"]*)"/i) || html.match(/<meta\s+name='description'\s+content='([^']*)'/i);
  const imgM = html.match(/<meta\s+property=["']og:image["']\s+content="([^"]*)"/i);
  const pageTitle = titleM ? escapeJsonStr(titleM[1]).replace(/\s*[—|\-]\s*Paisape.*$/i, '') : 'Paisape';
  const pageDesc = descM ? escapeJsonStr(descM[1]) : 'Enterprise financial infrastructure platform in India.';
  const pageImg = imgM ? imgM[1] : `${SITE}/assets/paisape-og-banner.jpg`;
  const canonicalUrl = urlPath === '/' ? `${SITE}/` : `${SITE}${urlPath}`;

  // Home page: add Organization + WebSite
  if (urlPath === '/') {
    if (!html.includes('"@type": "Organization"')) {
      blocks.push({
        '@context': 'https://schema.org',
        '@type': 'Organization',
        name: 'Paisape Techfin Private Limited',
        alternateName: 'Paisape',
        url: `${SITE}/`,
        logo: `${SITE}/assets/paisape-logo.png`,
        address: {
          '@type': 'PostalAddress',
          streetAddress: '409, Fortune Emporio, Opposite Thakur Mall, Western Express Hwy, Mira Road East',
          addressLocality: 'Mira Bhayandar',
          addressRegion: 'Maharashtra',
          postalCode: '401107',
          addressCountry: 'IN'
        },
        contactPoint: {
          '@type': 'ContactPoint',
          telephone: '+91-22-68833223',
          email: 'info@paisape.in',
          contactType: 'sales',
          areaServed: 'IN'
        }
      });
    }
    if (!html.includes('"@type": "WebSite"')) {
      blocks.push({
        '@context': 'https://schema.org',
        '@type': 'WebSite',
        name: 'Paisape',
        alternateName: 'Paisape Techfin Private Limited',
        url: `${SITE}/`
      });
    }
  }

  // BreadcrumbList for all inner pages (skip 404)
  if (urlPath !== '/' && urlPath !== '/404' && !html.includes('"@type": "BreadcrumbList"')) {
    const segs = urlPath.replace(/^\//, '').split('/');
    const items = [{ '@type': 'ListItem', position: 1, name: 'Home', item: `${SITE}/` }];
    if (segs.length === 2 && segs[0] === 'blog') {
      items.push({ '@type': 'ListItem', position: 2, name: 'Blog', item: `${SITE}/blog` });
      items.push({ '@type': 'ListItem', position: 3, name: pageTitle, item: canonicalUrl });
    } else {
      items.push({ '@type': 'ListItem', position: 2, name: pageTitle, item: canonicalUrl });
    }
    blocks.push({
      '@context': 'https://schema.org',
      '@type': 'BreadcrumbList',
      itemListElement: items
    });
  }

  // BlogPosting for blog posts that don't already have TechArticle / NewsArticle / BlogPosting
  if (urlPath.startsWith('/blog/') && !html.includes('"@type": "BlogPosting"') && !html.includes('"@type": "TechArticle"') && !html.includes('"@type": "NewsArticle"')) {
    blocks.push({
      '@context': 'https://schema.org',
      '@type': 'BlogPosting',
      headline: pageTitle,
      description: pageDesc,
      image: [pageImg],
      author: { '@type': 'Organization', name: 'Paisape Engineering Team', url: `${SITE}/about-us` },
      publisher: {
        '@type': 'Organization',
        name: 'Paisape Techfin Private Limited',
        logo: { '@type': 'ImageObject', url: `${SITE}/assets/paisape-logo.png` }
      },
      mainEntityOfPage: { '@type': 'WebPage', '@id': canonicalUrl }
    });
  }

  // WebApplication for free tool pages
  const topSlug = urlPath.replace(/^\//, '');
  if (FREE_TOOL_SLUGS.has(topSlug) && !html.includes('"@type": "WebApplication"')) {
    blocks.push({
      '@context': 'https://schema.org',
      '@type': 'WebApplication',
      name: pageTitle,
      url: canonicalUrl,
      description: pageDesc,
      applicationCategory: 'FinanceApplication',
      operatingSystem: 'All',
      offers: { '@type': 'Offer', price: '0', priceCurrency: 'INR' }
    });
  }

  if (!blocks.length) return '';
  return blocks.map(b => `<script type="application/ld+json">\n${JSON.stringify(b)}\n</script>`).join('\n');
}

// 3. Parser function to process PHP includes & SEO optimizations into static HTML
function renderPhpToHtml(content, filePath, urlPath) {
  const headerPath = path.join(root, 'includes', 'header.php');
  const footerPath = path.join(root, 'includes', 'footer.php');

  let headerHtml = fs.existsSync(headerPath) ? fs.readFileSync(headerPath, 'utf8') : '';
  let footerHtml = fs.existsSync(footerPath) ? fs.readFileSync(footerPath, 'utf8') : '';

  headerHtml = headerHtml.replace(/<\?=([\s\S]*?)\?>/g, '').replace(/<\?php[\s\S]*?\?>/g, '');
  footerHtml = footerHtml.replace(/<\?=([\s\S]*?)\?>/g, '').replace(/<\?php[\s\S]*?\?>/g, '');

  // Handle PHP 301 redirects
  const redirectMatch = content.match(/header\s*\(\s*["']Location:\s*([^"']+)["']/i);
  if (redirectMatch) {
    const target = redirectMatch[1];
    return `<!DOCTYPE html><html><head><meta name="robots" content="noindex"><meta http-equiv="refresh" content="0;url=${target}"><link rel="canonical" href="${target}"></head><body><script>window.location.href="${target}";</script></body></html>`;
  }

  // Replace Header & Footer includes
  content = content.replace(/<\?php\s*(include_once|include|require_once|require)\s+\$_SERVER\['DOCUMENT_ROOT'\]\s*\.\s*['"]\/includes\/header\.php['"]\s*;\s*\?>/gi, headerHtml);
  content = content.replace(/<\?php\s*(include_once|include|require_once|require)\s+\$_SERVER\['DOCUMENT_ROOT'\]\s*\.\s*['"]\/includes\/footer\.php['"]\s*;\s*\?>/gi, footerHtml);
  content = content.replace(/(include_once|include|require_once|require)\s+\$_SERVER\['DOCUMENT_ROOT'\]\s*\.\s*['"]\/includes\/header\.php['"]\s*;/gi, headerHtml);
  content = content.replace(/(include_once|include|require_once|require)\s+\$_SERVER\['DOCUMENT_ROOT'\]\s*\.\s*['"]\/includes\/footer\.php['"]\s*;/gi, footerHtml);

  // Replace Homepage blogs loop
  content = content.replace(/<\?php[\s\S]*?blogs_data\.php[\s\S]*?endforeach;\s*\?>/i, getTopBlogsHtml(3));

  // Strip core/db or auth checks & remaining standalone PHP tags
  content = content.replace(/<\?php\s*require_once[\s\S]*?\?>/gi, '');
  content = content.replace(/<\?=([\s\S]*?)\?>/g, '');
  content = content.replace(/<\?php[\s\S]*?\?>/g, '');

  // SEO/Speed Fix #3: Replace render-blocking Tailwind Play CDN + tailwind.config.js + style.css with single minified /css/site.css
  if (content.includes('cdn.tailwindcss.com')) {
    content = content.replace(/[ \t]*<script[^>]*cdn\.tailwindcss\.com[^>]*><\/script>\r?\n?/gi, '');
    content = content.replace(/[ \t]*<script[^>]*\/js\/tailwind\.config\.js[^>]*><\/script>\r?\n?/gi, '');
    content = content.replace(/<link\s+rel=["']stylesheet["']\s+href=["']\/css\/style\.css["']\s*\/?>/gi, '<link rel="stylesheet" href="/css/site.css" />');
    if (!content.includes('/css/site.css')) {
      content = content.replace('</head>', '  <link rel="stylesheet" href="/css/site.css" />\n</head>');
    }
  }

  // SEO/Speed Fix #11: Trim Google Fonts to used weights only (keeps font-display: swap)
  content = content.replace(
    /https:\/\/fonts\.googleapis\.com\/css2\?family=Plus\+Jakarta\+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&family=JetBrains\+Mono:wght@400;500;700(&display=swap)?/g,
    'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500&display=swap'
  );

  // SEO/Speed Fix #4: Remove data-reveal from the hero <section> on inner pages so hero H1/CTA paint at t=0
  content = content.replace(/(<section[^>]*class="[^"]*from-\[#EAF4FD\][^"]*"[^>]*>[\s\S]*?<\/section>)/i, (heroBlock) => {
    return heroBlock
      .replace(/\s+data-reveal(?:="[^"]*")?/g, '')
      .replace(/\s+data-delay="[^"]*"/g, '');
  });

  // SEO Fix #6: Auto-inject contextual Product CTA + Related Articles inside blog posts
  if (urlPath.startsWith('/blog/') && content.includes('</article>')) {
    const slug = urlPath.replace(/^\/blog\//, '');
    const mapping = getBlogProductMapping(slug);
    let injected = '';
    if (!content.includes(`href="${mapping.productUrl}"`)) {
      injected += `
    <div class="mt-10 rounded-2xl border border-brand/20 bg-gradient-to-r from-brand/5 via-white to-brandLt/60 p-6 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
      <div>
        <p class="text-[11px] font-bold uppercase tracking-wider text-brand">Paisape Infrastructure</p>
        <p class="mt-1 text-sm font-semibold text-ink">${mapping.ctaText}</p>
      </div>
      <a href="${mapping.productUrl}" class="shrink-0 rounded-full bg-brand px-5 py-2.5 text-xs font-bold text-white shadow-md shadow-brand/20 transition hover:bg-brandDk">
        Explore ${mapping.productName} &rarr;
      </a>
    </div>
`;
    }
    if (!content.includes('data-related-articles')) {
      const topProductSlug = mapping.productUrl.replace(/^\//, '');
      const candidates = getProductRelatedBlogs(topProductSlug)
        .filter(r => r.url !== urlPath)
        .concat([
          { url: '/blog/rbi-two-factor-authentication-rules-upi-fraud', title: 'RBI’s Two-Factor Rules: Who Pays When UPI Fraud Happens?' },
          { url: '/blog/npci-upi-dispute-rules-nov-2026-merchants', title: 'NPCI UPI Dispute Rules (Nov 25, 2026) — What Changes for Merchants' },
          { url: '/blog/post-quantum-security-in-fintech', title: 'Post-Quantum Security in Fintech: Why Indian Payment Infrastructure Must Prepare Today' }
        ].filter(r => r.url !== urlPath));
      const seen = new Set();
      const picks = candidates.filter(r => (seen.has(r.url) ? false : (seen.add(r.url), true))).slice(0, 3);
      injected += `
    <section data-related-articles class="mt-10 pt-8 border-t border-slate-200">
      <h2 class="font-display text-lg font-extrabold text-ink mb-4">Related Articles</h2>
      <div class="grid gap-4 sm:grid-cols-3">
        ${picks.map(r => `<a href="${r.url}" class="group rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:border-brand/40 hover:shadow-md flex flex-col justify-between">
          <span class="font-display text-[13.5px] font-bold text-ink group-hover:text-brand leading-snug">${r.title}</span>
          <span class="mt-2.5 inline-flex items-center gap-1 text-xs font-semibold text-brand">Read article &rarr;</span>
        </a>`).join('\n        ')}
      </div>
    </section>
`;
    }
    if (injected) {
      content = content.replace('</article>', injected + '  </article>');
    }
  }

  // SEO Fix #6: Auto-inject Related Technical Guides + Related Solutions on product pages
  const topSlug = urlPath.replace(/^\//, '');
  if (PRODUCT_SLUGS.has(topSlug) && content.includes('</main>') && !content.includes('data-related-blogs')) {
    const related = getProductRelatedBlogs(topSlug);
    const RELATED_PRODUCTS = {
      'payment-gateway': [
        { url: '/payment-orchestrator', name: 'Payment Orchestrator', desc: 'Smart multi-gateway routing & auto-failover' },
        { url: '/payout', name: 'Instant Payouts', desc: '24x7 IMPS, UPI, NEFT & RTGS disbursals' },
        { url: '/reconciliation-solution', name: 'Automated Reconciliation', desc: 'AI-powered 2-way & 3-way settlement matching' }
      ],
      'payment-orchestrator': [
        { url: '/payment-gateway', name: 'Payment Gateway', desc: 'Unified checkout for UPI, cards & NetBanking' },
        { url: '/upi-switch', name: 'Enterprise UPI Switch', desc: 'Active-Active 100k+ TPS switching engine' },
        { url: '/reconciliation-solution', name: 'Automated Reconciliation', desc: 'Real-time T+0 settlement & ledger sync' }
      ],
      'upi-switch': [
        { url: '/payment-orchestrator', name: 'Payment Orchestrator', desc: 'Multi-acquirer smart routing layer' },
        { url: '/payout', name: 'Instant Payouts', desc: 'High-throughput 24x7 bank & VPA disbursals' },
        { url: '/soundbox', name: 'Audio Soundbox', desc: 'Instant voice alerts for merchant QR payments' }
      ],
      'payout': [
        { url: '/connected-banking', name: 'Connected Banking', desc: 'ERP banking & Smart Virtual Accounts' },
        { url: '/reconciliation-solution', name: 'Automated Reconciliation', desc: 'Match every payout UTR automatically' },
        { url: '/payment-orchestrator', name: 'Payment Orchestrator', desc: 'Unify collections & payouts on one API' }
      ],
      'connected-banking': [
        { url: '/payout', name: 'Instant Payouts', desc: 'Automated vendor & payroll disbursals' },
        { url: '/reconciliation-solution', name: 'Automated Reconciliation', desc: '100% automated bank statement matching' },
        { url: '/neobanking', name: 'Neobanking Solution', desc: 'Embed virtual accounts & corporate cards' }
      ]
    };
    const relProds = (RELATED_PRODUCTS[topSlug] || [
      { url: '/payment-orchestrator', name: 'Payment Orchestrator', desc: 'Multi-gateway smart routing & failover' },
      { url: '/payout', name: 'Instant Payouts', desc: '24x7 automated IMPS, UPI, NEFT & RTGS' },
      { url: '/connected-banking', name: 'Connected Banking', desc: 'Virtual accounts & ERP bank integration' }
    ]).filter(p => p.url !== urlPath);
    const relatedHtml = `
<section data-related-blogs class="bg-slate-50/70 border-t border-slate-100 py-14">
  <div class="mx-auto max-w-site px-5">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-7">
      <div>
        <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand">Engineering Deep Dives</p>
        <h2 class="mt-1 font-display text-2xl font-extrabold text-ink">Related Technical Guides</h2>
      </div>
      <a href="/blog" class="text-sm font-bold text-brand hover:underline">View all articles &rarr;</a>
    </div>
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
      ${related.slice(0, 3).map(r => `<a href="${r.url}" class="group rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-brand/40 hover:shadow-md flex flex-col justify-between">
        <span class="font-display text-[15px] font-bold text-ink group-hover:text-brand leading-snug">${r.title}</span>
        <span class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-brand">Read guide &rarr;</span>
      </a>`).join('\n      ')}
    </div>
    <div class="mt-10 pt-8 border-t border-slate-200/80">
      <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-brand mb-4">Related Solutions</p>
      <div class="grid gap-4 sm:grid-cols-3">
        ${relProds.slice(0, 3).map(p => `<a href="${p.url}" class="group rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm transition hover:-translate-y-0.5 hover:border-brand/40 hover:shadow-md">
          <div class="font-display text-[14.5px] font-bold text-ink group-hover:text-brand">${p.name} &rarr;</div>
          <p class="mt-1 text-xs text-body">${p.desc}</p>
        </a>`).join('\n        ')}
      </div>
    </div>
  </div>
</section>
`;
    content = content.replace('</main>', relatedHtml + '</main>');
  }

  // SEO Fix #5: Auto-inject missing JSON-LD blocks
  const jsonLd = buildAutoJsonLd(urlPath, content);
  if (jsonLd && content.includes('</head>')) {
    content = content.replace('</head>', `${jsonLd}\n</head>`);
  }

  return content;
}

// 4. Copy static directories
const staticDirs = ['assets', 'css', 'js'];
staticDirs.forEach(dir => {
  const src = path.join(root, dir);
  const dest = path.join(dist, dir);
  if (fs.existsSync(src)) {
    fs.cpSync(src, dest, { recursive: true });
    console.log(`Copied static directory: ${dir}/`);
  }
});

// 5. Copy root static files
const staticFiles = [
  'robots.txt',
  'llms.txt',
  'llms-full.txt',
  'c89a42f61e7845d09b3c582e01df7689.txt',
  'favicon.ico',
  '_redirects',
  '_headers'
];
staticFiles.forEach(file => {
  const src = path.join(root, file);
  if (fs.existsSync(src)) {
    fs.copyFileSync(src, path.join(dist, file));
    console.log(`Copied root file: ${file}`);
  }
});

// 6. Walk and compile all PHP / HTML pages using FLAT no-slash output for Cloudflare Pages!
//    - root index.php -> dist/index.html (URL: /)
//    - 404.php -> dist/404.html (real HTTP 404 on Cloudflare Pages)
//    - payment-gateway/index.php -> dist/payment-gateway.html (URL: /payment-gateway -> 200 OK, no slash redirect!)
//    - blog/index.php -> dist/blog.html (URL: /blog -> 200 OK)
//    - blog/<slug>/index.php -> dist/blog/<slug>.html (URL: /blog/<slug> -> 200 OK)
const sitemapEntries = [];
const SKIP_DIRS = new Set(['node_modules', '.git', '.github', 'dist', 'admin', 'includes', 'core', 'scripts', '.agents', 'api', 'functions', 'lib', 'docker', 'src', '.wrangler']);
const SKIP_FILES = new Set(['contact_us.php', 'contact_us_mail.php', 'contact_autoreply_mail.php', 'include.php', 'config.php', 'unsubscribe.php']);

function walkAndCompile(dir) {
  let count = 0;
  const list = fs.readdirSync(dir);
  for (const item of list) {
    if (SKIP_DIRS.has(item)) continue;
    const fullPath = path.join(dir, item);
    const stat = fs.statSync(fullPath);
    if (stat.isDirectory()) {
      count += walkAndCompile(fullPath);
    } else if (item.endsWith('.php') || item.endsWith('.html')) {
      if (SKIP_FILES.has(item)) continue;
      const relPosix = path.relative(root, fullPath).split(path.sep).join('/');

      let outRelPath;
      let urlPath;
      if (relPosix === 'index.php' || relPosix === 'index.html') {
        outRelPath = 'index.html';
        urlPath = '/';
      } else if (relPosix === '404.php' || relPosix === '404.html') {
        outRelPath = '404.html';
        urlPath = '/404';
      } else if (relPosix.endsWith('/index.php') || relPosix.endsWith('/index.html')) {
        // Flatten dir/index.php -> dir.html so Cloudflare serves /dir directly at HTTP 200!
        const dirSlug = relPosix.replace(/\/index\.(php|html)$/, '');
        outRelPath = `${dirSlug}.html`;
        urlPath = `/${dirSlug}`;
      } else {
        outRelPath = relPosix.replace(/\.php$/, '.html');
        urlPath = `/${outRelPath.replace(/\.html$/, '')}`;
      }

      const raw = fs.readFileSync(fullPath, 'utf8');
      const compiled = renderPhpToHtml(raw, fullPath, urlPath);

      const outPath = path.join(dist, outRelPath);
      fs.mkdirSync(path.dirname(outPath), { recursive: true });
      fs.writeFileSync(outPath, compiled, 'utf8');
      count++;

      // Collect indexable pages for auto-generated sitemap.xml
      const isNoindex = /<meta[^>]*name=["']robots["'][^>]*noindex/i.test(compiled);
      const isRedirect = /http-equiv=["']refresh["']/i.test(compiled);
      if (!isNoindex && !isRedirect && urlPath !== '/404') {
        const mtime = stat.mtime.toISOString().slice(0, 10);
        sitemapEntries.push({
          loc: urlPath === '/' ? `${SITE}/` : `${SITE}${urlPath}`,
          lastmod: mtime
        });
      }
    }
  }
  return count;
}

const pageCount = walkAndCompile(root);

// 7. Auto-generate sitemap.xml from real compiled indexable pages (Fix #13)
sitemapEntries.sort((a, b) => (a.loc === `${SITE}/` ? -1 : b.loc === `${SITE}/` ? 1 : a.loc.localeCompare(b.loc)));
const sitemapXml = `<?xml version="1.0" encoding="UTF-8"?>\n<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n${sitemapEntries.map(e => `  <url>\n    <loc>${e.loc}</loc>\n    <lastmod>${e.lastmod}</lastmod>\n  </url>`).join('\n')}\n</urlset>\n`;
fs.writeFileSync(path.join(dist, 'sitemap.xml'), sitemapXml, 'utf8');
fs.writeFileSync(path.join(root, 'sitemap.xml'), sitemapXml, 'utf8');
console.log(`Generated sitemap.xml with ${sitemapEntries.length} canonical URLs.`);

console.log(`Compiled ${pageCount} pages into dist/ successfully!`);
console.log('--- Cloudflare Pages Build Complete ---');
