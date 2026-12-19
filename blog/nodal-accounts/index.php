<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-MKEB2EGGLG"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-MKEB2EGGLG');
</script>
  <!-- SEO Canonical & Robots Tags -->
  <link rel="canonical" href="https://paisape.in/blog/nodal-accounts">
  <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Escrow Accounts &amp; Settlement Cycles | Paisape</title>
<meta name="description" content="How escrow accounts replaced nodal accounts under RBI's 2025 PA Directions, how T+1 and T+0 settlement work, and what your merchant agreement sets." />
<meta property="og:type" content="article" />
<meta property="og:title" content="Nodal Accounts and Settlement Cycles" />
<meta property="og:description" content="Understanding the RBI guidelines on merchant payouts and money flow." />
<meta property="og:image" content="https://paisape.in/assets/blog/blog_nodal.jpg" />
<meta property="og:url" content="https://paisape.in/blog/nodal-accounts" />
<meta name="twitter:card" content="summary_large_image" />
<meta name="twitter:title" content="Nodal Accounts and Settlement Cycles" />
<meta name="twitter:description" content="Understanding the RBI guidelines on merchant payouts and money flow." />
<meta name="twitter:image" content="https://paisape.in/assets/blog/blog_nodal.jpg" />

<link rel="icon" type="image/svg+xml" href="/assets/paisape-icon.svg" />
<link rel="icon" type="image/png" sizes="32x32" href="/assets/favicon-32x32.png" />
<link rel="shortcut icon" href="/favicon.ico" />
<link rel="apple-touch-icon" sizes="180x180" href="/assets/apple-touch-icon.png" />
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com"></script>
<script src="/js/tailwind.config.js"></script>
<link rel="stylesheet" href="/css/style.css">
  <style>
    body {
      -webkit-user-select: none;
      -moz-user-select: none;
      -ms-user-select: none;
      user-select: none;
    }
  </style>
  <script>
    document.addEventListener('contextmenu', event => event.preventDefault());
    document.addEventListener('copy', event => event.preventDefault());
    document.addEventListener('cut', event => event.preventDefault());
    document.addEventListener('paste', event => event.preventDefault());
    document.onkeydown = function(e) {
      if(e.keyCode == 123) { return false; }
      if(e.ctrlKey && e.shiftKey && (e.keyCode == 73 || e.keyCode == 74)) { return false; }
      if(e.ctrlKey && e.keyCode == 85) { return false; }
    };
  </script>

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "TechArticle",
  "headline": "Nodal Accounts and Settlement Cycles",
  "description": "Understanding the RBI guidelines on merchant payouts and money flow.",
  "image": ["https://paisape.in/assets/blog/blog_nodal.jpg"],
  "datePublished": "12 August 2026",
  "author": {
    "@type": "Organization",
    "name": "Paisape Engineering",
    "url": "https://paisape.in"
  },
  "publisher": {
    "@type": "Organization",
    "name": "Paisape Techfin Private Limited",
    "logo": {
      "@type": "ImageObject",
      "url": "https://paisape.in/assets/paisape-logo.png"
    }
  },
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "https://paisape.in/blog/nodal-accounts"
  }
}
</script>
</head>
<body class="bg-[#F8FCFF] text-body antialiased">
</div>
<?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'; ?>

<main id="main" class="relative overflow-hidden bg-gradient-to-b from-[#EAF4FD] via-[#F4FAFE] to-white pt-28 pb-20">
  <div class="pointer-events-none absolute -right-40 -top-40 h-[520px] w-[520px] rounded-full bg-brand/10 blur-3xl"></div>
  <div class="pointer-events-none absolute -left-32 top-40 h-[380px] w-[380px] rounded-full bg-brand/[0.07] blur-3xl"></div>
  <article class="pt-28 pb-10">
    <div class="mx-auto max-w-4xl px-5">
      <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.16em] mb-4">
        <span class="rounded-full bg-brand px-3 py-1 text-white">Engineering</span>
        <span class="text-body/60">5 min read</span>
      </div>
  
      <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-extrabold leading-tight tracking-tight text-ink">
        Escrow Accounts and Settlement Cycles (Formerly Nodal Accounts)
      </h1>
  
      <p class="mt-4 text-lg text-body leading-relaxed">
        Understanding the RBI guidelines on merchant payouts and money flow.
      </p>
  
      <div class="mt-6 flex items-center justify-between border-y border-slate-100 py-4">
        <div class="flex items-center gap-3">
          <span class="flex h-10 w-10 items-center justify-center rounded-full bg-brandLt font-display text-[13px] font-bold text-brand">PE</span>
          <div>
            <p class="text-[13.5px] font-semibold text-ink">Paisape Engineering</p>
            <p class="text-[12px] text-body/70">Engineering &middot; 12 August 2026</p>
          </div>
        </div>
        <a href="/blog" class="text-xs font-semibold text-brand hover:underline">&larr; Back to all posts</a>
      </div>

      <div class="my-10 overflow-hidden rounded-3xl border border-slate-200 shadow-md">
        <img src="/assets/blog/blog_nodal.jpg" alt="Nodal Accounts and Settlement Cycles — illustration" class="w-full h-auto object-cover" />
      </div>
  
      <div class="prose prose-slate max-w-none space-y-6 text-[15.5px] leading-relaxed text-body">
<p><strong>Updated December 2026:</strong> This guide has been refreshed to reflect the <em>RBI Master Direction on Regulation of Payment Aggregators</em> (issued 15 September 2025), which repealed the legacy 2009 nodal account directions and replaced the framework with dedicated <strong>escrow accounts</strong>.</p>

<h2>The Architecture of Trust in Fintech</h2>
<p>In the complex ecosystem of digital payments, money rarely moves directly from a customer&rsquo;s bank account to a merchant&rsquo;s account. It traverses payment gateways, payment aggregators, acquiring banks, card networks, and settlement systems. Ensuring that collected funds are ring-fenced and never co-mingled with an intermediary&rsquo;s operating capital is the bedrock of Indian payments compliance.</p>

<h2>Why Escrow Accounts Replaced Nodal Accounts</h2>
<p>Under the legacy 2009 directions, intermediaries held collected funds in a bank-operated <em>nodal account</em>. RBI&rsquo;s 2025 Payment Aggregator Directions repealed those older directions (along with the 2020 and 2021 guidelines) and require non-bank payment aggregators to maintain collected merchant funds in a separate <strong>escrow account</strong> with a scheduled commercial bank.</p>
<p>At the end of every day, the escrow balance must hold at least the amount owed to merchants that has not yet been settled. Those funds are strictly ring-fenced from the aggregator&rsquo;s own corporate expenses and payroll. Read our breakdown of <a href="/blog/payment-aggregator-vs-payment-gateway" class="text-brand font-semibold hover:underline">payment aggregator vs payment gateway under RBI&rsquo;s 2025 rules</a> for the legal split between handling money and routing transactions.</p>

<h2>The Mechanics of Settlement: T+1 and Merchant Agreements</h2>
<p>Every online payment has two phases: <strong>Authorization</strong> (the customer&rsquo;s bank approves the debit in real time) and <strong>Settlement</strong> (the actual net funds reach the merchant&rsquo;s bank account).</p>
<p>Common practice in India is a <strong>T+1</strong> cycle (Transaction Day + 1 business day). However, <strong>RBI&rsquo;s 2025 Directions do not mandate a fixed T+1 deadline</strong>. Instead, they require that settlement happen as per the written merchant agreement, which must clearly state timelines for settlement, refunds, failed transactions, and reconciliation.</p>
<ol>
  <li><strong>Day T (Transaction Day):</strong> The customer pays; the acquiring bank captures the transaction.</li>
  <li><strong>Day T+1 (Settlement Day):</strong> Funds arrive in the scheduled commercial bank escrow account and are netted against agreed fees, taxes, refunds, and chargebacks.</li>
  <li><strong>Settlement Payout:</strong> Net funds are transferred to the merchant&rsquo;s verified settlement bank account per the agreed schedule.</li>
</ol>
<p>For a practical merchant guide to delays and reserve holds, read <a href="/blog/payment-gateway-settlement-time" class="text-brand font-semibold hover:underline">payment gateway settlement time: what T+1 means</a>.</p>

<h2>How T+0 (Instant Settlement) Works</h2>
<p>Because acquiring banks settle consolidated batches on business-day schedules, instant or same-day (T+0) settlement is typically provided as an advance or accelerated payout from a separate pool of funds, then reconciled against incoming escrow settlements. That requires real-time fraud screening and double-entry ledger tracking for earned, advanced, and settling balances.</p>

<h2>Marketplaces and Split Payments</h2>
<p>When a single ₹1,000 marketplace order must be split among a seller (₹800), delivery partner (₹100), and platform commission (₹100), double-entry ledgers ensure every fractional rupee is tracked accurately and the escrow balance reconciles cleanly at the end of every day. See how <a href="/reconciliation-solution" class="text-brand font-semibold hover:underline">Paisape Automated Reconciliation</a> and <a href="/payment-gateway" class="text-brand font-semibold hover:underline">Paisape Payment Gateway</a> handle settlement reporting with bank UTR references.</p>
      </div>
    </div>
  </article>
</main>
<?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
<script src="/js/main.js"></script>
</body>
</html>