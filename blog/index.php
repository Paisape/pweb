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
  <link rel="canonical" href="https://paisape.in/blog">
  <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Blog — Paisape</title>
<meta name="description" content="Field notes on routing strategy, UPI mechanics, settlement and reconciliation from the Paisape engineering team." />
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
    // Disable right-click
    document.addEventListener('contextmenu', event => event.preventDefault());
    
    // Disable copy, cut, paste
    document.addEventListener('copy', event => event.preventDefault());
    document.addEventListener('cut', event => event.preventDefault());
    document.addEventListener('paste', event => event.preventDefault());
    
    // Disable F12, Ctrl+Shift+I, Ctrl+Shift+J, Ctrl+U (Inspect Element & View Source)
    document.onkeydown = function(e) {
      if(e.keyCode == 123) { return false; }
      if(e.ctrlKey && e.shiftKey && (e.keyCode == 73 || e.keyCode == 74)) { return false; }
      if(e.ctrlKey && e.keyCode == 85) { return false; }
    };
  </script>

  <meta property="og:image" content="https://paisape.in/assets/paisape-og-banner.jpg" />
  <meta property="og:image:width" content="1200" />
  <meta property="og:image:height" content="630" />
  <meta property="og:title" content="Engineering Blog — Paisape" />
  <meta property="og:description" content="Deep-dive articles on fintech engineering, payments, DPDPA compliance, UPI, AEPS, KYC and more." />
  <meta property="og:type" content="website" />
</head>

<body class="bg-[#F8FCFF] text-body antialiased">
<?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'; ?>

<main id="main">

<section class="relative overflow-hidden bg-gradient-to-b from-[#EAF4FD] via-[#F4FAFE] to-white pt-36 pb-14 md:pt-44 md:pb-16">
  <div class="pointer-events-none absolute -right-40 -top-40 h-[520px] w-[520px] rounded-full bg-brand/10 blur-3xl"></div>
  <div class="pointer-events-none absolute -left-32 top-40 h-[380px] w-[380px] rounded-full bg-brand/[0.07] blur-3xl"></div>

  <div class="relative mx-auto max-w-3xl px-5 text-center">
    <p data-reveal class="mb-5 inline-flex items-center gap-2 rounded-full border border-brand/20 bg-white/70 px-4 py-1.5 text-[11px] font-semibold uppercase tracking-[0.16em] text-brand backdrop-blur">
      <span class="relative flex h-2 w-2">
        <span class="absolute inline-flex h-full w-full rounded-full bg-brand animate-ring"></span>
        <span class="relative inline-flex h-2 w-2 rounded-full bg-brand"></span>
      </span>
      New post every Thursday
    </p>
    <h1 class="font-display text-[36px] font-extrabold leading-[1.12] tracking-tight text-ink sm:text-[46px]">
      <span data-reveal data-delay="60" class="block">Field notes from India's</span>
      <span data-reveal data-delay="160" class="block text-brand">payment rails.</span>
    </h1>
    <p data-reveal data-delay="260" class="mx-auto mt-6 max-w-xl text-[15.5px] leading-relaxed text-body">
      Routing strategy, UPI mechanics, settlement math and reconciliation war stories &mdash; written by the engineers who run the switch.
    </p>

    <div data-reveal data-delay="360" class="mx-auto mt-8 flex max-w-md items-center gap-2 rounded-full border border-slate-200 bg-white px-5 py-3 shadow-sm transition focus-within:border-brand focus-within:shadow-lg focus-within:shadow-brand/10">
      <svg class="h-4 w-4 shrink-0 text-body/60" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
      <label for="search" class="sr-only">Search articles</label>
      <input id="search" type="search" placeholder="Search articles" class="w-full bg-transparent text-[14px] text-ink placeholder:text-slate-400 focus:outline-none">
    </div>
  </div>
</section>

<section class="bg-white pb-4">
  <div class="mx-auto max-w-site px-5">
    <article data-reveal="zoom" class="card-lift overflow-hidden rounded-3xl border border-slate-100 bg-white shadow-[0_30px_70px_-40px_rgba(22,35,59,.35)]">
      <div class="grid lg:grid-cols-[1.05fr_.95fr]">
        <div class="order-2 p-8 sm:p-10 lg:order-1">
          <div class="flex flex-wrap items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="rounded-full bg-brand px-3 py-1 text-white">Featured</span>
            <span class="text-brand">Orchestration</span>
            <span class="text-body/60">12 min read</span>
          </div>
          <h2 class="mt-5 font-display text-[24px] font-extrabold leading-snug tracking-tight text-ink sm:text-[30px]">
            Why your UPI success rate drops at 9 PM &mdash; and what routing can do about it
          </h2>
          <p class="mt-4 max-w-xl text-[14.5px] leading-relaxed text-body">
            Peak-hour declines are rarely a customer problem. We pulled 40 million transactions across eight
            acquirers to show where the failures actually originate, how long each bank takes to recover, and the
            retry window that recovers the most revenue without annoying the payer.
          </p>
          <div class="mt-7 flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-brandLt font-display text-[13px] font-bold text-brand">RK</span>
            <div>
              <p class="text-[13px] font-semibold text-ink">Rohit Kulkarni</p>
              <p class="text-[12px] text-body/70">Head of Payments Engineering &middot; 24 July 2026</p>
            </div>
          </div>
          <a href="/blog/upi-success-rate-drops" class="mt-7 inline-flex items-center gap-2 rounded-full bg-brand px-6 py-3 text-[14px] font-semibold text-white shadow-lg shadow-brand/25 transition hover:-translate-y-1 hover:bg-brandDk">
            Read article <span class="arrow">&rarr;</span>
          </a>
        </div>
        <div class="order-1 overflow-hidden bg-gradient-to-br from-[#0D1B2A] to-[#153B5C] lg:order-2">
          <svg class="thumb-art h-full min-h-[240px] w-full" viewBox="0 0 400 320" preserveAspectRatio="xMidYMid slice" role="img" aria-label="Illustration of a payment routing fan-out">
            <defs><linearGradient id="fg" x1="0" y1="0" x2="1" y2="1"><stop offset="0%" stop-color="#0E9BEE"/><stop offset="100%" stop-color="#2ECFB4"/></linearGradient></defs>
            <g stroke="url(#fg)" stroke-width="1.6" fill="none" opacity=".75">
              <path d="M60 160 C150 160 150 70 320 70"/><path d="M60 160 C150 160 150 120 320 120"/>
              <path d="M60 160 C150 160 150 200 320 200"/><path d="M60 160 C150 160 150 250 320 250"/>
            </g>
            <circle cx="60" cy="160" r="13" fill="#0E9BEE"/>
            <circle cx="60" cy="160" r="24" fill="none" stroke="#0E9BEE" stroke-width="1.2" opacity=".45"/>
            <g fill="#2ECFB4"><circle cx="320" cy="70" r="7"/><circle cx="320" cy="120" r="7"/><circle cx="320" cy="200" r="7"/><circle cx="320" cy="250" r="7" opacity=".35"/></g>
            <g font-family="JetBrains Mono, monospace" font-size="9" fill="#7FC7F0">
              <text x="336" y="74">PSP A</text><text x="336" y="124">PSP B</text>
              <text x="336" y="204">PSP C</text><text x="336" y="254" opacity=".5">DOWN</text><text x="24" y="196">payer</text>
            </g>
          </svg>
        </div>
      </div>
    </article>
  </div>
</section>

<section class="bg-white py-8" aria-label="Topics we cover">
  <div class="marquee">
    <div class="track animate-marquee-l gap-3 pr-3">
      <div class="flex shrink-0 gap-3 pr-3" data-mq-group>
        <span class="whitespace-nowrap rounded-lg border border-brand/15 bg-brandLt/60 px-3.5 py-1.5 text-[12px] font-semibold text-ink2">&rarr; Smart routing</span>
        <span class="whitespace-nowrap rounded-lg border border-brand/15 bg-brandLt/60 px-3.5 py-1.5 text-[12px] font-semibold text-ink2">&rarr; UPI mechanics</span>
        <span class="whitespace-nowrap rounded-lg border border-brand/15 bg-brandLt/60 px-3.5 py-1.5 text-[12px] font-semibold text-ink2">&rarr; Settlement cycles</span>
        <span class="whitespace-nowrap rounded-lg border border-brand/15 bg-brandLt/60 px-3.5 py-1.5 text-[12px] font-semibold text-ink2">&rarr; Reconciliation</span>
        <span class="whitespace-nowrap rounded-lg border border-brand/15 bg-brandLt/60 px-3.5 py-1.5 text-[12px] font-semibold text-ink2">&rarr; NACH mandates</span>
        <span class="whitespace-nowrap rounded-lg border border-brand/15 bg-brandLt/60 px-3.5 py-1.5 text-[12px] font-semibold text-ink2">&rarr; Chargebacks</span>
        <span class="whitespace-nowrap rounded-lg border border-brand/15 bg-brandLt/60 px-3.5 py-1.5 text-[12px] font-semibold text-ink2">&rarr; RBI compliance</span>
        <span class="whitespace-nowrap rounded-lg border border-brand/15 bg-brandLt/60 px-3.5 py-1.5 text-[12px] font-semibold text-ink2">&rarr; Tokenisation</span>
        <span class="whitespace-nowrap rounded-lg border border-brand/15 bg-brandLt/60 px-3.5 py-1.5 text-[12px] font-semibold text-ink2">&rarr; Payout rails</span>
        <span class="whitespace-nowrap rounded-lg border border-brand/15 bg-brandLt/60 px-3.5 py-1.5 text-[12px] font-semibold text-ink2">&rarr; Failover design</span>
      </div>
      <div class="flex shrink-0 gap-3 pr-3" data-mq-clone aria-hidden="true"></div>
    </div>
  </div>
</section>

<section id="articles" class="bg-gradient-to-b from-white via-[#F5FAFE] to-white py-10 md:py-14">
  <div class="mx-auto max-w-site px-5">
    <div class="flex flex-col items-start justify-between gap-5 sm:flex-row sm:items-center">
      <h2 data-reveal="left" class="font-display text-[22px] font-extrabold tracking-tight text-ink sm:text-[26px]">All articles</h2>
      <div data-reveal="right" class="flex flex-wrap gap-2" role="group" aria-label="Filter articles by topic">
        <button class="filter-btn rounded-full border border-slate-200 bg-white px-4 py-2 text-[13px] font-semibold text-ink2" data-filter="all" aria-pressed="true">All</button>
        <button class="filter-btn rounded-full border border-slate-200 bg-white px-4 py-2 text-[13px] font-semibold text-ink2" data-filter="orchestration" aria-pressed="false">Orchestration</button>
        <button class="filter-btn rounded-full border border-slate-200 bg-white px-4 py-2 text-[13px] font-semibold text-ink2" data-filter="upi" aria-pressed="false">UPI</button>
        <button class="filter-btn rounded-full border border-slate-200 bg-white px-4 py-2 text-[13px] font-semibold text-ink2" data-filter="engineering" aria-pressed="false">Engineering</button>
        <button class="filter-btn rounded-full border border-slate-200 bg-white px-4 py-2 text-[13px] font-semibold text-ink2" data-filter="compliance" aria-pressed="false">Compliance</button>
      </div>
    </div>

    <div id="grid" class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">

      <!-- UPI Hit a Record 824 Million Payments a Day in November -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="upi" data-reveal data-delay="0">
        <a href="/blog/upi-record-824-million-payments-a-day" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/2026-12-28-upi-record-824-million-daily.jpg" alt="Paisape notebook graphic for payment gateway India: UPI hit a record 824 million payments a day in November 2026." class="h-full w-full object-cover transition duration-500 hover:scale-105" loading="lazy" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">UPI &bull; Payment Gateway</span>
            <span class="text-body/50">4 min read</span>
          </div>
          <a href="/blog/upi-record-824-million-payments-a-day">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">UPI Hits a Record 824 Million Payments a Day</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">UPI averaged a record 824 million payments a day in November 2026. What the NPCI numbers mean for success rates and your payment gateway in India.</p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">28 Dec 2026</span>
            <a href="/blog/upi-record-824-million-payments-a-day" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>

      <!-- UPI Fraud Crossed ₹1,701 Crore in Just Eight Months of FY27 -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="upi" data-reveal data-delay="0">
        <a href="/blog/upi-fraud-fy27-1701-crore" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/2026-12-27-upi-fraud-fy27.jpg" alt="Notebook style chart showing UPI fraud in India rising to ₹1,701 crore in the first eight months of FY27." class="h-full w-full object-cover transition duration-500 hover:scale-105" loading="lazy" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">Security &bull; UPI Fraud</span>
            <span class="text-body/50">5 min read</span>
          </div>
          <a href="/blog/upi-fraud-fy27-1701-crore">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">UPI Fraud Hits &#8377;1,701 Crore in 8 Months of FY27</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">UPI fraud crossed &#8377;1,701 crore from April to November 2026, more than all of FY26. What the numbers show and how to keep your UPI PIN safe.</p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">27 Dec 2026</span>
            <a href="/blog/upi-fraud-fy27-1701-crore" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>

      <!-- UPI's 30% Cap Due Dec 31: Why Payment Orchestration Matters -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="orchestration" data-reveal data-delay="0">
        <a href="/blog/upi-market-share-cap-payment-orchestration" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/2026-12-24-upi-market-share-cap-payment-orchestration.jpg" alt="Paisape notebook graphic on payment orchestration and the UPI 30% market share cap due on December 31, 2026." class="h-full w-full object-cover transition duration-500 hover:scale-105" loading="lazy" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">UPI &bull; Payment Orchestration</span>
            <span class="text-body/50">4 min read</span>
          </div>
          <a href="/blog/upi-market-share-cap-payment-orchestration">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">UPI&rsquo;s 30% Cap Due Dec 31: Why Payment Orchestration Matters</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">NPCI&rsquo;s 30% UPI app cap is due on Dec 31, 2026, with another delay under talks. What it means for merchants and why payment orchestration helps.</p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">24 Dec 2026</span>
            <a href="/blog/upi-market-share-cap-payment-orchestration" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>

      <!-- Payment Gateway Without GST in India -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="compliance" data-reveal data-delay="0">
        <a href="/blog/payment-gateway-without-gst" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_rbi_dpsc_2026_handwritten.jpg" alt="Payment gateway without GST onboarding rules under RBI 2025 small merchant guidelines" class="h-full w-full object-cover transition duration-500 hover:scale-105" loading="lazy" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">Small Business &bull; Onboarding</span>
            <span class="text-body/50">4 min read</span>
          </div>
          <a href="/blog/payment-gateway-without-gst">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">Payment Gateway Without GST in India: What New Businesses Need</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">Can you get a payment gateway without GST in India? Learn the RBI 2025 small merchant route, required documents, limits, and how to go live.</p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">22 Dec 2026</span>
            <a href="/blog/payment-gateway-without-gst" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>

      <!-- RBI Two-Factor Rules: Who Pays When UPI Fraud Happens? -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="compliance" data-reveal data-delay="0">
        <a href="/blog/rbi-two-factor-authentication-rules-upi-fraud" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_rbi_two_factor_rules_upi_fraud.jpg" alt="Notebook-style graphic on UPI fraud and RBI two-factor rules" class="h-full w-full object-cover transition duration-500 hover:scale-105" loading="lazy" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">Security &bull; RBI Guidelines</span>
            <span class="text-body/50">4 min read</span>
          </div>
          <a href="/blog/rbi-two-factor-authentication-rules-upi-fraud">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">RBI&rsquo;s Two-Factor Rules: Who Pays When UPI Fraud Happens?</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">
            RBI&rsquo;s 2026 rules need two checks on every UPI, card and wallet payment. Learn what changed, why OTP alone isn&rsquo;t enough, and who bears the loss.
          </p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">20 Dec 2026</span>
            <a href="/blog/rbi-two-factor-authentication-rules-upi-fraud" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>


      <!-- UPI Intent vs Collect vs QR: Which to Use in 2026 -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="upi" data-reveal data-delay="0">
        <a href="/blog/upi-intent-vs-collect-vs-qr" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_dynamic_qr_engine_handwritten.jpg" alt="UPI intent, collect or QR: which one should your checkout use?" class="h-full w-full object-cover transition duration-500 hover:scale-105" loading="lazy" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">UPI &bull; Checkout Flows</span>
            <span class="text-body/50">5 min read</span>
          </div>
          <a href="/blog/upi-intent-vs-collect-vs-qr">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">UPI intent, collect or QR: which one should your checkout use?</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">NPCI ended P2P collect requests on 1 Oct 2025. Here's how UPI intent, collect and QR differ for merchants, and which to use at checkout.</p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">19 Dec 2026</span>
            <a href="/blog/upi-intent-vs-collect-vs-qr" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>

      <!-- IMPS vs NEFT vs RTGS vs UPI: Payout Rails Compared -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="engineering" data-reveal data-delay="0">
        <a href="/blog/imps-neft-rtgs-upi-payouts" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_upi_active_active_handwritten.jpg" alt="IMPS, NEFT, RTGS or UPI: which rail should your payouts use?" class="h-full w-full object-cover transition duration-500 hover:scale-105" loading="lazy" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">Payouts &bull; Banking Rails</span>
            <span class="text-body/50">5 min read</span>
          </div>
          <a href="/blog/imps-neft-rtgs-upi-payouts">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">IMPS, NEFT, RTGS or UPI: which rail should your payouts use?</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">Limits, timings and charges for IMPS, NEFT, RTGS and UPI, and which rail to use for vendor, salary and customer payouts in India.</p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">19 Dec 2026</span>
            <a href="/blog/imps-neft-rtgs-upi-payouts" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>

      <!-- Penny Drop Verification: How Bank Account Checks Work -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="compliance" data-reveal data-delay="0">
        <a href="/blog/penny-drop-bank-account-verification" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_kyc_comparison.jpg" alt="Penny drop verification: how to check a bank account before you pay" class="h-full w-full object-cover transition duration-500 hover:scale-105" loading="lazy" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">Onboarding &bull; Verification</span>
            <span class="text-body/50">5 min read</span>
          </div>
          <a href="/blog/penny-drop-bank-account-verification">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">Penny drop verification: how to check a bank account before you pay</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">How penny drop, reverse penny drop and RBI's name lookup confirm a bank account before you pay, and what to do when the name doesn't match.</p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">19 Dec 2026</span>
            <a href="/blog/penny-drop-bank-account-verification" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>

      <!-- Payment Gateway Settlement Time in India: T+1 Explained -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="compliance" data-reveal data-delay="0">
        <a href="/blog/payment-gateway-settlement-time" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_nodal.jpg" alt="Payment gateway settlement time: what T+1 means and why money gets delayed" class="h-full w-full object-cover transition duration-500 hover:scale-105" loading="lazy" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">Settlement &bull; Payments</span>
            <span class="text-body/50">5 min read</span>
          </div>
          <a href="/blog/payment-gateway-settlement-time">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">Payment gateway settlement time: what T+1 means and why money gets delayed</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">What T+1 and T+0 settlement mean, what RBI's 2025 rules say about escrow, and the usual reasons money reaches your bank later than expected.</p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">19 Dec 2026</span>
            <a href="/blog/payment-gateway-settlement-time" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>

      <!-- Payment Aggregator vs Payment Gateway: RBI Rules 2025 -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="compliance" data-reveal data-delay="0">
        <a href="/blog/payment-aggregator-vs-payment-gateway" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_rbi_dpsc_2026_handwritten.jpg" alt="Payment aggregator vs payment gateway: what RBI's 2025 rules mean for merchants" class="h-full w-full object-cover transition duration-500 hover:scale-105" loading="lazy" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">Regulation &bull; RBI 2025</span>
            <span class="text-body/50">5 min read</span>
          </div>
          <a href="/blog/payment-aggregator-vs-payment-gateway">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">Payment aggregator vs payment gateway: what RBI's 2025 rules mean for merchants</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">What separates a payment aggregator from a payment gateway under RBI's 2025 Directions, and what the rules change for merchant KYC and money.</p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">19 Dec 2026</span>
            <a href="/blog/payment-aggregator-vs-payment-gateway" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>


      <!-- Post-Quantum Security in Fintech -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="compliance" data-reveal data-delay="0">
        <a href="/blog/post-quantum-security-in-fintech" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_post_quantum_security_fintech.png" alt="Post-Quantum Security in Fintech" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">Security &bull; Post-Quantum Cryptography</span>
            <span class="text-body/50">5 min read</span>
          </div>
          <a href="/blog/post-quantum-security-in-fintech">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">Post-Quantum Security in Fintech: Why Indian Payment Infrastructure Must Prepare Today</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">
            Why banks, NBFCs, and Indian payment infrastructure providers must prepare for Post-Quantum Cryptography (PQC) today &mdash; covering Harvest Now, Decrypt Later (HNDL), NIST ML-KEM &amp; ML-DSA standards, crypto-agility, and hybrid TLS.
          </p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">07 Dec 2026</span>
            <a href="/blog/post-quantum-security-in-fintech" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>

      <!-- NPCI Just Rewrote UPI Dispute Rules (Effective Nov 25) -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="upi" data-reveal data-delay="0">
        <a href="/blog/npci-upi-dispute-rules-nov-2026-merchants" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_npci_upi_dispute_rules_handwritten.jpg" alt="NPCI UPI Dispute Rules OC 240 and 241 Handwritten Sketchnote" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">Fintech News &bull; NPCI Circular</span>
            <span class="text-body/50">7 min read</span>
          </div>
          <a href="/blog/npci-upi-dispute-rules-nov-2026-merchants">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">NPCI Just Rewrote UPI Dispute Rules (Effective Nov 25) &mdash; Here&rsquo;s What Actually Changes for Merchants</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">
            Two quiet circulars from NPCI &mdash; OC No. 240 and OC No. 241 &mdash; went live in the UPI dispute switch this week. Here is the plain-English breakdown of Wrong Payment Reversal Requests, deemed-approved TCC rules, new URCS reason codes, and the evidence merchants must keep ready.
          </p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">29 Nov 2026</span>
            <a href="/blog/npci-upi-dispute-rules-nov-2026-merchants" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>

      <!-- Real-Time AI Chargeback Defense: Visa CE 3.0 & Automated Dispute Arbitration -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="compliance" data-reveal data-delay="0">
        <a href="/blog/ai-chargeback-arbitration-prevention-engine" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_chargeback_defense_handwritten.jpg" alt="Real-Time AI Chargeback Defense Visa CE 3.0 Blueprint" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">Fraud Defense &bull; Dispute Switch</span>
            <span class="text-body/50">10 min read</span>
          </div>
          <a href="/blog/ai-chargeback-arbitration-prevention-engine">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">Real-Time AI Chargeback Defense: Visa CE 3.0 &amp; Automated Dispute Arbitration</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">
            Technical guide to engineering real-time chargeback deflection engines — Visa Compelling Evidence 3.0 (CE 3.0), Ethoca and Verifi pre-dispute API webhooks, digital footprint correlation graphs, and automated merchant liability shifts.
          </p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">11 Nov 2026</span>
            <a href="/blog/ai-chargeback-arbitration-prevention-engine" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>

      <!-- SmartPOS Terminal Fleet Security: Remote Key Injection (RKI) & DUKPT -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="engineering" data-reveal data-delay="0">
        <a href="/blog/pos-terminal-firmware-remote-key-injection" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_pos_remote_key_injection_handwritten.jpg" alt="SmartPOS Terminal Fleet Security Remote Key Injection Blueprint" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">POS Engineering &bull; Hardware Security</span>
            <span class="text-body/50">9 min read</span>
          </div>
          <a href="/blog/pos-terminal-firmware-remote-key-injection">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">SmartPOS Terminal Fleet Security: Remote Key Injection (RKI) &amp; DUKPT</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">
            Technical guide to securing large-scale Android SmartPOS terminal fleets — TR-34 Remote Key Injection (RKI), ANSI X9.24 DUKPT key derivation, active hardware tamper mesh circuits, and PCI PTS 6.x compliance.
          </p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">10 Nov 2026</span>
            <a href="/blog/pos-terminal-firmware-remote-key-injection" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>

      <!-- ISO 20022 Core Banking Migration: Translating MT103 to MX pacs.008 Rails -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="orchestration" data-reveal data-delay="0">
        <a href="/blog/iso-20022-cbs-migration-pacs008-pacs002" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_iso20022_cbs_migration_handwritten.jpg" alt="ISO 20022 Core Banking Migration pacs.008 Blueprint" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">Core Banking &bull; ISO 20022</span>
            <span class="text-body/50">11 min read</span>
          </div>
          <a href="/blog/iso-20022-cbs-migration-pacs008-pacs002">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">ISO 20022 Core Banking Migration: Translating MT103 to MX pacs.008 Rails</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">
            An in-depth engineering blueprint of ISO 20022 MX message migration for enterprise bank switches — converting unformatted SWIFT MT103 telegraphic blocks into structured pacs.008 XML payloads with real-time sanctions screening.
          </p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">08 Nov 2026</span>
            <a href="/blog/iso-20022-cbs-migration-pacs008-pacs002" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>

      <!-- UPI-ICD (Interoperable Cash Deposit): ATM Cash-In Rails & ISO 8583 Architecture -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="upi" data-reveal data-delay="0">
        <a href="/blog/upi-icd-interoperable-cash-deposit-atms" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_upi_icd_cash_deposit_handwritten.jpg" alt="UPI-ICD Interoperable Cash Deposit ATM Architecture Blueprint" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">ATM Rails &bull; Cash-In Architecture</span>
            <span class="text-body/50">10 min read</span>
          </div>
          <a href="/blog/upi-icd-interoperable-cash-deposit-atms">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">UPI-ICD (Interoperable Cash Deposit): ATM Cash-In Rails &amp; ISO 8583 Architecture</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">
            A comprehensive engineering breakdown of NPCI's UPI Interoperable Cash Deposit (UPI-ICD) rails at Cash Recycler ATMs — cardless dynamic QR authentication, physical note validation sensors, ISO 8583 cash-in messages, and instant CBS balance updates.
          </p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">06 Nov 2026</span>
            <a href="/blog/upi-icd-interoperable-cash-deposit-atms" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>

      <!-- Aadhaar FaceRD 2.0 & Passive 3D AI Liveness -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="compliance" data-reveal data-delay="0">
        <a href="/blog/aadhaar-facerd-passive-liveness-ekyc" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_facerd_passive_liveness_handwritten.jpg" alt="Aadhaar FaceRD 2.0 Passive 3D AI Liveness Architecture" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">Identity &bull; AI Liveness</span>
            <span class="text-body/50">10 min read</span>
          </div>
          <a href="/blog/aadhaar-facerd-passive-liveness-ekyc">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">Aadhaar FaceRD 2.0 &amp; Passive 3D AI Liveness: Zero-Sensor Spoof Prevention in Digital Onboarding</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">
            Technical guide to UIDAI Aadhaar FaceRD 2.0 integration — single-frame passive 3D AI liveness detection, presentation attack detection (PAD), PID block encryption, and zero-sensor hardware onboarding.
          </p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">04 Nov 2026</span>
            <a href="/blog/aadhaar-facerd-passive-liveness-ekyc" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>

      <!-- Smart Dynamic Routing in Multi-Acquirer Payment Gateways -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="orchestration" data-reveal data-delay="0">
        <a href="/blog/smart-dynamic-routing-multi-acquirer-gateways" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_smart_routing_thompson_handwritten.jpg" alt="Smart Dynamic Routing in Multi-Acquirer Payment Gateways" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">Payment Gateway &bull; Routing</span>
            <span class="text-body/50">9 min read</span>
          </div>
          <a href="/blog/smart-dynamic-routing-multi-acquirer-gateways">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">Smart Dynamic Routing in Multi-Acquirer Payment Gateways: Thompson Sampling &amp; Automated Health Pings</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">
            Engineering high-availability multi-acquirer payment gateways — implementing Bayesian Thompson Sampling algorithms, active synthetic health probes, and sub-second circuit breaking for maximum SR.
          </p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">02 Nov 2026</span>
            <a href="/blog/smart-dynamic-routing-multi-acquirer-gateways" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>

      <!-- Cross-Border Real-Time Fast Payment Linkages -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="upi" data-reveal data-delay="0">
        <a href="/blog/cross-border-fast-payments-upi-paynow-aani" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_cross_border_upi_paynow_handwritten.jpg" alt="Cross-Border Fast Payment Linkages UPI PayNow Aani" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">Cross-Border &bull; ISO 20022</span>
            <span class="text-body/50">10 min read</span>
          </div>
          <a href="/blog/cross-border-fast-payments-upi-paynow-aani">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">Cross-Border Real-Time Fast Payment Linkages: UPI-PayNow &amp; UPI-Aani Rails with ISO 20022</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">
            Technical analysis of cross-border real-time payment linkages connecting India's UPI with Singapore's PayNow and UAE's Aani — ISO 20022 message transformation, FX liquidity switches, and sub-30s settlements.
          </p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">31 Oct 2026</span>
            <a href="/blog/cross-border-fast-payments-upi-paynow-aani" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>

      <!-- NPCI AutoPay 2.0 & Recurring Mandate Switches -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="upi" data-reveal data-delay="0">
        <a href="/blog/npci-autopay-recurring-mandate-switch" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_autopay_mandate_switch_handwritten.jpg" alt="NPCI AutoPay 2.0 Recurring Mandate Switch Architecture" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">AutoPay &bull; Mandate Engine</span>
            <span class="text-body/50">9 min read</span>
          </div>
          <a href="/blog/npci-autopay-recurring-mandate-switch">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">NPCI AutoPay 2.0 &amp; Recurring Mandate Switches: Automated Retry Queues &amp; Presentation Windows</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">
            Technical guide to engineering high-volume recurring subscription billing switches on NPCI AutoPay 2.0 — mandate lifecycle management, pre-debit notification webhooks, and intelligent retry queues.
          </p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">29 Oct 2026</span>
            <a href="/blog/npci-autopay-recurring-mandate-switch" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>

      <!-- Pre-Sanctioned Credit Lines on UPI -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="upi" data-reveal data-delay="0">
        <a href="/blog/credit-lines-on-upi-shadow-ledgers" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_credit_line_upi_shadow_handwritten.jpg" alt="Pre-Sanctioned Credit Lines on UPI Shadow Ledgers" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">UPI &bull; Credit Architecture</span>
            <span class="text-body/50">9 min read</span>
          </div>
          <a href="/blog/credit-lines-on-upi-shadow-ledgers">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">Pre-Sanctioned Credit Lines on UPI: Core Banking Shadow Ledgers &amp; Instant Reversal Switches</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">
            An in-depth engineering blueprint of RBI &amp; NPCI pre-sanctioned credit lines on UPI — in-memory shadow ledgers, atomic hold reservations, dynamic interest accrual engines, and sub-10ms reversal rails.
          </p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">27 Oct 2026</span>
            <a href="/blog/credit-lines-on-upi-shadow-ledgers" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>

      <!-- OCEN 4.0 Embedded MSME Lending APIs -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="engineering" data-reveal data-delay="0">
        <a href="/blog/ocen-4-embedded-msme-lending-apis" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_ocen4_lending_handwritten.jpg" alt="OCEN 4.0 Embedded MSME Lending Architecture" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">Lending &bull; Embedded Finance</span>
            <span class="text-body/50">10 min read</span>
          </div>
          <a href="/blog/ocen-4-embedded-msme-lending-apis">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">OCEN 4.0 (Open Credit Enablement Network): Embedded MSME Lending APIs &amp; Sub-3-Minute Disbursal Rails</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">
            A comprehensive engineering guide to iSPIRT's OCEN 4.0 specification — connecting Loan Service Providers (LSPs), Derived Credential verifiers, cash-flow underwriting switches, and sub-3-minute MSME loan disbursals.
          </p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">25 Oct 2026</span>
            <a href="/blog/ocen-4-embedded-msme-lending-apis" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>

      <!-- UPI Switch Active-Active Multi-Region Architecture -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="upi" data-reveal data-delay="0">
        <a href="/blog/upi-switch-active-active-multi-region-architecture" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_upi_active_active_handwritten.jpg" alt="UPI Switch Active-Active Multi-Region Architecture" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">UPI &bull; High-Scale Switch</span>
            <span class="text-body/50">11 min read</span>
          </div>
          <a href="/blog/upi-switch-active-active-multi-region-architecture">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">UPI Switch Active-Active Multi-Region Architecture: Achieving 100,000 TPS &amp; Sub-20ms P99 Latency</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">
            How to architect an enterprise-grade Active-Active multi-datacenter UPI Switch capable of handling 100,000+ peak Transactions Per Second (TPS) with cross-region Raft state machines and sub-20ms P99 latency.
          </p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">23 Oct 2026</span>
            <a href="/blog/upi-switch-active-active-multi-region-architecture" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>

      <!-- RBI MuleHunter AI & Digital Intelligence Unit -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="compliance" data-reveal data-delay="0">
        <a href="/blog/rbi-mulehunter-ai-fraud-quarantine" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_rbi_mulehunter_handwritten.jpg" alt="RBI MuleHunter AI Fraud Quarantine Architecture" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">Compliance &bull; Fraud AI</span>
            <span class="text-body/50">10 min read</span>
          </div>
          <a href="/blog/rbi-mulehunter-ai-fraud-quarantine">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">RBI MuleHunter AI &amp; Digital Intelligence Unit: Real-Time Mule Account Freezing &amp; CFCFRMS 1930 Integration</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">
            A deep technical blueprint of RBI and DIU MuleHunter AI frameworks — graph neural network mule detection, real-time lien imposition, and sub-second automated freeze webhooks with Citizen Financial Cyber Fraud Reporting System (CFCFRMS / 1930).
          </p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">21 Oct 2026</span>
            <a href="/blog/rbi-mulehunter-ai-fraud-quarantine" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>

      <!-- Conversational Payments & Hello! UPI -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="upi" data-reveal data-delay="0">
        <a href="/blog/conversational-payments-hello-upi-voice-switch" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_conversational_upi_voice_handwritten.jpg" alt="Conversational Payments Hello! UPI Voice AI Architecture" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">UPI &bull; AI Voice Rails</span>
            <span class="text-body/50">12 min read</span>
          </div>
          <a href="/blog/conversational-payments-hello-upi-voice-switch">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">Conversational Payments &amp; Hello! UPI: Voice-to-Payment AI Architecture &amp; Bhashini ASR</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">
            An engineering breakdown of NPCI's 'Hello! UPI' conversational payment switch — edge voice pre-processing, Bhashini multilingual speech recognition, intent parsing, and real-time audio soundbox confirmation.
          </p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">19 Oct 2026</span>
            <a href="/blog/conversational-payments-hello-upi-voice-switch" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>

      <!-- SoftPOS & NFC Tap-to-Phone -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="engineering" data-reveal data-delay="0">
        <a href="/blog/softpos-tap-to-phone-architecture" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_softpos_tap_to_phone_handwritten.jpg" alt="SoftPOS Tap to Phone NFC Architecture" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">Acquiring &bull; POS Engineering</span>
            <span class="text-body/50">12 min read</span>
          </div>
          <a href="/blog/softpos-tap-to-phone-architecture">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">SoftPOS &amp; NFC Tap-to-Phone: Host Card Emulation (HCE) &amp; EMV MPoC Compliance</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">
            A comprehensive technical guide to transforming off-the-shelf Android smartphones into certified payment terminals — PCI MPoC security compliance, Host Card Emulation (HCE), RuPay/Visa L2 contactless kernels, and TEE attestation.
          </p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">17 Oct 2026</span>
            <a href="/blog/softpos-tap-to-phone-architecture" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>

      <!-- Bharat Connect B2B Invoicing -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="engineering" data-reveal data-delay="0">
        <a href="/blog/bharat-connect-b2b-invoice-settlement" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_bharat_connect_b2b_handwritten.jpg" alt="Bharat Connect BBPS B2B Invoicing and Escrow" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">Enterprise &bull; B2B Settlement</span>
            <span class="text-body/50">10 min read</span>
          </div>
          <a href="/blog/bharat-connect-b2b-invoice-settlement">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">Bharat Connect (BBPS B2B) Invoicing Rails: ERP Switch Integration &amp; Supply Chain Escrow</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">
            An engineering breakdown of NPCI Bharat Connect's B2B electronic invoice presentment and payment (EIPP) rails — integrating SAP/Oracle ERPs, automated GSTN cross-checks, dynamic early-payment discounts, and nodal escrow settlement switches.
          </p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">15 Oct 2026</span>
            <a href="/blog/bharat-connect-b2b-invoice-settlement" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>

      <!-- Account Aggregator AA 2.0 -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="compliance" data-reveal data-delay="0">
        <a href="/blog/account-aggregator-fiu-architecture" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_account_aggregator_aa2_handwritten.jpg" alt="Account Aggregator AA 2.0 and FIU Architecture" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">Banking &bull; Data &amp; Underwriting</span>
            <span class="text-body/50">11 min read</span>
          </div>
          <a href="/blog/account-aggregator-fiu-architecture">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">Account Aggregator (AA 2.0) &amp; FIU Architecture: End-to-End Encryption &amp; Real-Time Underwriting</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">
            A deep architectural breakdown of India's Account Aggregator (AA 2.0) rails — handling digitally signed consent handles, Elliptic Curve Diffie-Hellman (ECDH) payload encryption, asynchronous financial data pipelines, and sub-15 second credit scoring switches.
          </p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">13 Oct 2026</span>
            <a href="/blog/account-aggregator-fiu-architecture" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>

      <!-- Happy Navratri 2026 -->
      
      <!-- PCI-DSS v4.0.1 Compliance & Vault Tokenization -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="engineering" data-reveal data-delay="0">
        <a href="/blog/pci-dss-v4-vault-tokenization-architecture" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_pci_dss_v4_tokenization_handwritten.jpg" alt="PCI-DSS v4.0.1 Compliance &amp; Vault Tokenization Architecture" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">Engineering &bull; Security</span>
            <span class="text-body/50">12 min read</span>
          </div>
          <a href="/blog/pci-dss-v4-vault-tokenization-architecture">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">PCI-DSS v4.0.1 Compliance &amp; Vault Tokenization Architecture for Indian Payment Switches</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">
            A complete technical blueprint for PCI-DSS v4.0.1 compliance in Indian payment switches — secure card vault tokenization, HSM key management, network micro-segmentation, and zero-trust payload encryption.
          </p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">05 Oct 2026</span>
            <a href="/blog/pci-dss-v4-vault-tokenization-architecture" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>

      <!-- RBI Digital Payment Security Controls (DPSC 2026) -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="compliance" data-reveal data-delay="0">
        <a href="/blog/rbi-digital-payment-security-controls-2026" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_rbi_dpsc_2026_handwritten.jpg" alt="RBI Digital Payment Security Controls (DPSC 2026)" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">Security &bull; RBI Compliance</span>
            <span class="text-body/50">11 min read</span>
          </div>
          <a href="/blog/rbi-digital-payment-security-controls-2026">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">RBI Digital Payment Security Controls (DPSC 2026): Switch Security &amp; Audit Controls</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">
            An engineering breakdown of RBI's updated Digital Payment Security Controls framework — MFA standards, HSM key rotation, continuous API scanning, and real-time fraud monitoring compliance.
          </p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">03 Oct 2026</span>
            <a href="/blog/rbi-digital-payment-security-controls-2026" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>

      <!-- Programmable e-RUPI Vouchers & Digital Rupee (CBDC) -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="engineering" data-reveal data-delay="0">
        <a href="/blog/programmable-erupi-cbdc-interoperability" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_erupi_cbdc_interop_handwritten.jpg" alt="Programmable e-RUPI Vouchers & Digital Rupee (CBDC) Switch Architecture" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">CBDC &bull; Programmable</span>
            <span class="text-body/50">12 min read</span>
          </div>
          <a href="/blog/programmable-erupi-cbdc-interoperability">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">Programmable e-RUPI Vouchers &amp; Digital Rupee (CBDC) Interoperability</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">
            A complete technical engineering guide to programmable e-RUPI digital vouchers and RBI's Retail CBDC (Digital Rupee) — offline QR tokenization, merchant redemption switches, and core banking ledger reconciliation.
          </p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">01 Oct 2026</span>
            <a href="/blog/programmable-erupi-cbdc-interoperability" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>

      <!-- PA-CB (Payment Aggregator Cross-Border) -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="engineering" data-reveal data-delay="0">
        <a href="/blog/pa-cb-cross-border-payment-aggregator" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_pacb_cross_border_handwritten.jpg" alt="PA-CB Cross-Border Payment Aggregator API Switch Architecture" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">Cross-Border &bull; Forex</span>
            <span class="text-body/50">10 min read</span>
          </div>
          <a href="/blog/pa-cb-cross-border-payment-aggregator">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">PA-CB (Payment Aggregator Cross-Border): Inward &amp; Outward API Switch Architecture</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">
            An engineering deep-dive into RBI's PA-CB regulatory framework — managing Authorised Dealer Category-1 bank escrow accounts, LRS reporting, real-time FX rate locks, and domestic merchant settlement.
          </p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">30 Sep 2026</span>
            <a href="/blog/pa-cb-cross-border-payment-aggregator" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>

      <!-- RBI Unified Lending Interface (ULI) -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="engineering" data-reveal data-delay="0">
        <a href="/blog/rbi-uli-credit-origination-architecture" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_rbi_uli_handwritten.jpg" alt="RBI Unified Lending Interface (ULI) API Switch Architecture" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">Lending &bull; API Switch</span>
            <span class="text-body/50">11 min read</span>
          </div>
          <a href="/blog/rbi-uli-credit-origination-architecture">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">RBI Unified Lending Interface (ULI): API Mechanics &amp; Instant Credit Origination</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">
            An engineering guide to RBI's Unified Lending Interface (ULI) switch — consent artefact validation, multi-FIP data orchestration (GSTN, land records, credit bureaus), and sub-5 minute loan disbursal switches.
          </p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">28 Sep 2026</span>
            <a href="/blog/rbi-uli-credit-origination-architecture" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>

      <!-- Real-Time Payment Fraud Prevention Engine -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="engineering" data-reveal data-delay="0">
        <a href="/blog/real-time-payment-fraud-prevention-engine" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_fraud_prevention_handwritten.jpg" alt="Real-Time Payment Fraud Prevention Engine Sub-50ms" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">Engineering &bull; Risk</span>
            <span class="text-body/50">12 min read</span>
          </div>
          <a href="/blog/real-time-payment-fraud-prevention-engine">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">Real-Time Payment Fraud Prevention: Velocity Rules, Mule Account Detection &amp; Sub-50ms Risk Engines</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">
            A technical architecture guide to building sub-50ms payment fraud prevention systems — Kafka event streams, Redis velocity evaluation, XGBoost ML risk models, and automated mule account freeze hooks.
          </p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">26 Sep 2026</span>
            <a href="/blog/real-time-payment-fraud-prevention-engine" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>


      <!-- RuPay Credit Card on UPI -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="upi" data-reveal data-delay="0">
        <a href="/blog/rupay-credit-card-on-upi" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_rupay_cc_upi_handwritten.jpg" alt="RuPay Credit Card on UPI Issuer Switch Rails" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">UPI &bull; Credit Cards</span>
            <span class="text-body/50">11 min read</span>
          </div>
          <a href="/blog/rupay-credit-card-on-upi">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">RuPay Credit Card on UPI: Issuer Switch Rails, Interchange Fee Mechanics &amp; ISO 8583 Authorization</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">
            A deep technical breakdown of RuPay Credit Cards linked to UPI — translating XML/JSON payment payloads into ISO 8583 credit issuer switch messages, interchange revenue distribution, and merchant MDR rules.
          </p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">26 Sep 2026</span>
            <a href="/blog/rupay-credit-card-on-upi" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>

      <!-- NPCI UPI Circle Delegated Payments -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="upi" data-reveal data-delay="0">
        <a href="/blog/upi-circle-delegated-payments" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_upi_circle_handwritten.jpg" alt="NPCI UPI Circle Delegated Payment Architecture" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">UPI &bull; Delegated</span>
            <span class="text-body/50">10 min read</span>
          </div>
          <a href="/blog/upi-circle-delegated-payments">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">NPCI UPI Circle: Delegated Payments API Architecture, Permission Mechanics &amp; Spent Limit Enforcement</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">
            An engineering guide to NPCI's UPI Circle framework — linking primary VPAs with secondary delegates, managing full vs. partial delegation modes, enforcing real-time velocity limits, and handling instant revocation hooks.
          </p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">26 Sep 2026</span>
            <a href="/blog/upi-circle-delegated-payments" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>

      <!-- NPCI's Revised UPI MDR Framework (Oct 2026) -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="compliance" data-reveal data-delay="0">
        <a href="/blog/upi-mdr-effects" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog_upi_mdr.jpg" alt="UPI Merchant Discount Rate (MDR) Pricing Engine Flow" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">Policy &amp; Architecture</span>
            <span class="text-body/50">8 min read</span>
          </div>
          <a href="/blog/upi-mdr-effects">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">NPCI's Revised UPI MDR Framework (Oct 2026): Technical &amp; Business Impact</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">
            An engineering and financial breakdown of NPCI's new Merchant Discount Rate (MDR) rules effective 15 October 2026, 0.4% transaction fee tiers, ₹300 caps, 18% GST Input Tax Credit, and payment switch adaptations.
          </p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">18 Sep 2026</span>
            <a href="/blog/upi-mdr-effects" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>

      <!-- Merchant Acquiring & Dynamic QR Code Engine -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="acquiring" data-reveal data-delay="0">
        <a href="/blog/merchant-acquiring-dynamic-qr-engine" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_dynamic_qr_engine_handwritten.jpg" alt="Dynamic UPI QR Code Generation &amp; Merchant Acquiring Engine Technical Whiteboard Diagram" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">Acquiring &bull; UPI QR</span>
            <span class="text-body/50">10 min read</span>
          </div>
          <a href="/blog/merchant-acquiring-dynamic-qr-engine">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">Merchant Acquiring &amp; Dynamic QR Code Engine: High-Throughput NPCI Payload Generation</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">
            An engineering guide to dynamic UPI QR code generation — EMVCo specification, Base64 payload encoding, transaction reference binding, instant webhook callback hooks, and acquirer switch integration.
          </p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">08 Sep 2026</span>
            <a href="/blog/merchant-acquiring-dynamic-qr-engine" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>

      <!-- Soundbox Audio Notification Rails -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="hardware" data-reveal data-delay="0">
        <a href="/blog/soundbox-audio-notification-rails" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_soundbox_rails_handwritten.jpg" alt="Retail Soundbox Audio Notification Rails Technical Whiteboard Diagram" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">Hardware &bull; Cellular IoT</span>
            <span class="text-body/50">10 min read</span>
          </div>
          <a href="/blog/soundbox-audio-notification-rails">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">Soundbox Audio Notification Rails: Cellular SIM Telemetry &amp; Real-Time Broadcast Architecture</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">
            A complete technical engineering guide to Soundbox audio terminals — MQTT telemetry pipelines, LTE-M/NB-IoT SIM data exchange, speaker-only hardware security, and sub-300ms audio alerts.
          </p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">06 Sep 2026</span>
            <a href="/blog/soundbox-audio-notification-rails" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>

      <!-- Multi-Bank Reconciliation Engine -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="engineering" data-reveal data-delay="0">
        <a href="/blog/multi-bank-reconciliation-engine" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_recon_engine_handwritten.jpg" alt="Multi-Bank Settlement &amp; Automated Reconciliation Engine Technical Whiteboard Diagram" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">Engineering &bull; Reconciliation</span>
            <span class="text-body/50">11 min read</span>
          </div>
          <a href="/blog/multi-bank-reconciliation-engine">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">Automated Multi-Bank Reconciliation Engine: T+0 Batch Settlement &amp; Discrepancy Resolution</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">
            An engineering guide to multi-bank automated reconciliation architecture — 3-way matching algorithms, PG MIS parsing, T+0 ledger updates, and automated exception bucket workflows.
          </p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">02 Sep 2026</span>
            <a href="/blog/multi-bank-reconciliation-engine" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>


      <!-- Payment Gateway Switch Failover Architecture -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="engineering" data-reveal data-delay="0">
        <a href="/blog/payment-gateway-failover-architecture" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_failover_architecture.jpg" alt="Payment Gateway Switch Failover System Whiteboard Architecture Diagram" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">Engineering &bull; Routing</span>
            <span class="text-body/50">9 min read</span>
          </div>
          <a href="/blog/payment-gateway-failover-architecture">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">Payment Gateway Switch Failover Architecture: How Intelligent Routing Achieves 99.99% Uptime</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">
            A complete technical guide to payment gateway failover architecture — sub-second health checks, automated switch rerouting, latency budgets, and 99.99% uptime strategy for Indian fintechs.
          </p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">28 Aug 2026</span>
            <a href="/blog/payment-gateway-failover-architecture" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>
      <!-- MID & TID Post -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="engineering" data-reveal data-delay="0">
        <a href="/blog/what-is-mid-and-tid" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_mid_tid.jpg" alt="What is MID and TID in Digital Payments?" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">engineering &bull; payments</span><span class="text-body/50">8 min read</span>
          </div>
          <a href="/blog/what-is-mid-and-tid">
            <h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">What is MID and TID in Digital Payments? Merchant ID &amp; Terminal ID Explained</h3>
          </a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">
            A complete guide to MID and TID in payment processing: definitions, 15-digit vs 8-digit structure, acquiring bank routing, and settlement reconciliation.
          </p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">26 Aug 2026</span>
            <a href="/blog/what-is-mid-and-tid" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a>
          </div>
        </div>
      </article>

      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="upi" data-reveal data-delay="0">
        <a href="/blog/upi-lite-x-offline-payments" class="block overflow-hidden h-48 bg-slate-100"><img src="/assets/blog/blog_upi_lite_x.jpg" alt="UPI Lite X Offline Payments" class="h-full w-full object-cover transition duration-500 hover:scale-105" /></a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]"><span class="text-brand">upi · offline</span><span class="text-body/50">8 min read</span></div>
          <a href="/blog/upi-lite-x-offline-payments"><h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">UPI Lite X &amp; Offline Payments: Technical Mechanics, On-Device Wallets &amp; NFC Infrastructure</h3></a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">Engineering guide to NPCI UPI Lite X — offline wallet architecture, Secure Element storage, NFC peer-to-peer data exchange, and batch sync settlement.</p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4"><span class="text-[12px] text-body/70">25 Aug 2026</span><a href="/blog/upi-lite-x-offline-payments" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a></div>
        </div>
      </article>
            <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="engineering" data-reveal data-delay="0">
        <a href="/blog/waba-business-api" class="block overflow-hidden h-48 bg-slate-100"><img src="/assets/blog/blog_waba_api.jpg" alt="WhatsApp Business API WABA Engineering Guide" class="h-full w-full object-cover transition duration-500 hover:scale-105" /></a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]"><span class="text-brand">engineering · whatsapp</span><span class="text-body/50">12 min read</span></div>
          <a href="/blog/waba-business-api"><h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">WhatsApp Business API (WABA): Complete Engineering Guide for Indian Fintechs</h3></a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">Architecture, message templates, interactive buttons, webhooks, TRAI compliance, conversation billing, and real fintech use cases for WABA integration.</p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4"><span class="text-[12px] text-body/70">25 Aug 2026</span><a href="/blog/waba-business-api" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a></div>
        </div>
      </article>
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="compliance" data-reveal data-delay="0">
        <a href="/blog/aadhaar-ekyc-vs-ckyc-vcip" class="block overflow-hidden h-48 bg-slate-100"><img src="/assets/blog/blog_kyc_comparison.jpg" alt="Aadhaar eKYC vs CKYC vs V-CIP" class="h-full w-full object-cover transition duration-500 hover:scale-105" /></a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]"><span class="text-brand">compliance · kyc</span><span class="text-body/50">10 min read</span></div>
          <a href="/blog/aadhaar-ekyc-vs-ckyc-vcip"><h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">Aadhaar eKYC vs CKYC vs V-CIP: Which KYC Method Should Your Fintech Choose?</h3></a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">Engineering and compliance guide to India's three KYC methods with cost comparison, decision framework, and waterfall fallback architecture.</p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4"><span class="text-[12px] text-body/70">23 Aug 2026</span><a href="/blog/aadhaar-ekyc-vs-ckyc-vcip" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read &rarr;</a></div>
        </div>
      </article>

      <!-- DPDPA Post: Building DPDPA-Compliant Consent Engines & 22-Language Notices -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="compliance" data-reveal data-delay="0">
        <a href="/blog/dpdpa-consent-architecture" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_dpdpa_consent.jpg" alt="Building DPDPA-Compliant Consent Engines & 22-Language Notices" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">compliance</span><span class="text-body/50">9 min read</span>
          </div>
          <a href="/blog/dpdpa-consent-architecture"><h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">Building DPDPA-Compliant Consent Engines &amp; 22-Language Notices</h3></a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">A deep engineering guide to building DPDPA-compliant consent collection UI, Consent Vault databases, and multilingual notice systems.</p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">19 Aug 2026</span>
            <a href="/blog/dpdpa-consent-architecture" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read <span class="arrow">&rarr;</span></a>
          </div>
        </div>
      </article>

      <!-- DPDPA Post: Right to Erasure vs. 10-Year KYC Retention: Resolving the Fintech Conflict -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="compliance" data-reveal data-delay="0">
        <a href="/blog/dpdpa-erasure-vs-pmla" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_dpdpa_erasure.jpg" alt="Right to Erasure vs. 10-Year KYC Retention: Resolving the Fintech Conflict" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">compliance</span><span class="text-body/50">9 min read</span>
          </div>
          <a href="/blog/dpdpa-erasure-vs-pmla"><h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">Right to Erasure vs. 10-Year KYC Retention: Resolving the Fintech Conflict</h3></a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">How DPDPA Section 8(7) resolves the conflict between a user's Right to Erasure and mandatory RBI/PMLA retention.</p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">19 Aug 2026</span>
            <a href="/blog/dpdpa-erasure-vs-pmla" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read <span class="arrow">&rarr;</span></a>
          </div>
        </div>
      </article>

      <!-- DPDPA Post: Securing Data Processors: DPA Requirements for Cloud, SMS & WhatsApp APIs -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="compliance" data-reveal data-delay="0">
        <a href="/blog/dpdpa-vendor-dpa-apis" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_dpdpa_vendor.jpg" alt="Securing Data Processors: DPA Requirements for Cloud, SMS & WhatsApp APIs" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">compliance</span><span class="text-body/50">8 min read</span>
          </div>
          <a href="/blog/dpdpa-vendor-dpa-apis"><h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">Securing Data Processors: DPA Requirements for Cloud, SMS &amp; WhatsApp APIs</h3></a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">How to legally bind cloud hosts, SMS gateways, WhatsApp WABA providers, and bank switch APIs under DPDPA-compliant Data Processing Agreements.</p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">19 Aug 2026</span>
            <a href="/blog/dpdpa-vendor-dpa-apis" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read <span class="arrow">&rarr;</span></a>
          </div>
        </div>
      </article>

      <!-- DPDPA Post: Data Breach Management: How to Report Incidents to DPBI to Avoid Rs 200 Cr Fines -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="compliance" data-reveal data-delay="0">
        <a href="/blog/dpdpa-breach-response" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_dpdpa_breach.jpg" alt="Data Breach Management: How to Report Incidents to DPBI to Avoid Rs 200 Cr Fines" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">compliance</span><span class="text-body/50">10 min read</span>
          </div>
          <a href="/blog/dpdpa-breach-response"><h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">Data Breach Management: How to Report Incidents to DPBI to Avoid Rs 200 Cr Fines</h3></a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">A step-by-step DPDPA incident response SOP for Indian fintechs to detect, assess, and report data breaches to the Data Protection Board within legal timeframes.</p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">19 Aug 2026</span>
            <a href="/blog/dpdpa-breach-response" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read <span class="arrow">&rarr;</span></a>
          </div>
        </div>
      </article>

      <!-- DPDPA Post: Privacy by Design in Payment Devices: Soundboxes, POS and Cellular Telemetry -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="compliance" data-reveal data-delay="0">
        <a href="/blog/dpdpa-hardware-privacy" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_dpdpa_hardware.jpg" alt="Privacy by Design in Payment Devices: Soundboxes, POS and Cellular Telemetry" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">compliance</span><span class="text-body/50">8 min read</span>
          </div>
          <a href="/blog/dpdpa-hardware-privacy"><h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">Privacy by Design in Payment Devices: Soundboxes, POS and Cellular Telemetry</h3></a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">How DPDPA applies to payment hardware including audio soundboxes, POS terminals, and cellular telemetry with engineering guidelines for privacy-by-design.</p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">19 Aug 2026</span>
            <a href="/blog/dpdpa-hardware-privacy" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read <span class="arrow">&rarr;</span></a>
          </div>
        </div>
      </article>

      <!-- DPDPA Compliance Guide Post -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="compliance" data-reveal data-delay="0">
        <a href="/blog/dpdpa-guide" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_dpdpa.jpg" alt="The Complete DPDPA Guide" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">compliance</span><span class="text-body/50">8 min read</span>
          </div>
          <a href="/blog/dpdpa-guide"><h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">The Complete DPDPA Guide: Data Privacy for Indian Fintechs & Merchants</h3></a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">A deep dive into India's Digital Personal Data Protection Act (DPDPA), consent architectures, legal rights, statutory penalties, and compliance checklists.</p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">18 Aug 2026</span>
            <a href="/blog/dpdpa-guide" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read <span class="arrow">&rarr;</span></a>
          </div>
        </div>
      </article>


      <!-- Neobanking API Architecture Post -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="engineering" data-reveal data-delay="0">
        <a href="/blog/neobanking-api-architecture" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_neobanking.jpg" alt="Building the Future of Finance" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">engineering</span><span class="text-body/50">6 min read</span>
          </div>
          <a href="/blog/neobanking-api-architecture"><h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">Building the Future of Finance: API-Driven Neobanking Architectures</h3></a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">Explore how modern fintechs and enterprises launch prepaid cards, digital wallets, and virtual accounts using banking APIs.</p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">17 Aug 2026</span>
            <a href="/blog/neobanking-api-architecture" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read <span class="arrow">&rarr;</span></a>
          </div>
        </div>
      </article>


<!-- Independence Day Post -->
      
      <!-- Soundbox Post -->
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="engineering" data-reveal data-delay="80">
        <a href="/blog/soundbox-retail-revolution" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_soundbox_retail.jpg" alt="The Rise of Soundbox Technology" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">engineering</span><span class="text-body/50">5 min</span>
          </div>
          <a href="/blog/soundbox-retail-revolution"><h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">The Rise of Soundbox Technology: Why Every Retailer Needs Audio Alerts</h3></a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">Exploring the psychology and security benefits of audio confirmations in busy retail environments.</p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">14 Aug 2026</span>
            <a href="/blog/soundbox-retail-revolution" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read <span class="arrow">&rarr;</span></a>
          </div>
        </div>
      </article>

      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="engineering" data-reveal data-delay="0">
        <a href="/blog/textzi-sms-waba-notification-rails" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_textzi_waba.jpg" alt="SMS vs WhatsApp Business API: High-Throughput Payment & OTP Rails" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">engineering</span><span class="text-body/50">10 min</span>
          </div>
          <a href="/blog/textzi-sms-waba-notification-rails"><h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">SMS vs WhatsApp Business API: High-Throughput Payment &amp; OTP Rails</h3></a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">Technical comparison of DLT-compliant SMS vs WhatsApp Cloud API infrastructure for payment OTPs and customer alerts.</p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">11 Aug 2026</span>
            <a href="/blog/textzi-sms-waba-notification-rails" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read <span class="arrow">&rarr;</span></a>
          </div>
        </div>
      </article>
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="compliance" data-reveal data-delay="80">
        <a href="/blog/aeps-security-update-2026" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_aeps_security.jpg" alt="AePS 2.0 Security Mandates: Biometric L1 Upgrades & 2FA Agent Authentication" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">compliance</span><span class="text-body/50">8 min</span>
          </div>
          <a href="/blog/aeps-security-update-2026"><h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">AePS 2.0 Security Mandates: Biometric L1 Upgrades & 2FA Agent Authentication</h3></a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">NPCI & RBI's latest AePS security directives — mandatory L1 biometric devices, agent 2FA, and real-time fraud checks.</p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">09 Aug 2026</span>
            <a href="/blog/aeps-security-update-2026" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read <span class="arrow">&rarr;</span></a>
          </div>
        </div>
      </article>
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="engineering" data-reveal data-delay="80">
        <a href="/blog/soundbox-vs-pos-retail" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_soundbox_pos.jpg" alt="Soundbox vs POS Terminals: Acoustic Verification in High-Velocity Indian Retail" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">engineering</span><span class="text-body/50">10 min</span>
          </div>
          <a href="/blog/soundbox-vs-pos-retail"><h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">Soundbox vs POS Terminals: Acoustic Verification in High-Velocity Indian Retail</h3></a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">Acoustic instant voice alerts vs traditional card terminals — analyzing network latency, merchant trust, and unit economics.</p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">07 Aug 2026</span>
            <a href="/blog/soundbox-vs-pos-retail" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read <span class="arrow">&rarr;</span></a>
          </div>
        </div>
      </article>
            <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="orchestration" data-reveal data-delay="0">
        <a href="/blog/payment-orchestration" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_orchestration.jpg" alt="The Ultimate Guide to Payment Orchestration in India" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">orchestration</span><span class="text-body/50">12 min</span>
          </div>
          <a href="/blog/payment-orchestration"><h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">The Ultimate Guide to Payment Orchestration in India</h3></a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">How dynamic routing saves MDR, boosts success rates, and prevents massive revenue leaks during PSP downtimes.</p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">03 Aug 2026</span>
            <a href="/blog/payment-orchestration" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read <span class="arrow">&rarr;</span></a>
          </div>
        </div>
      </article>
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="engineering" data-reveal data-delay="80">
        <a href="/blog/aeps-mechanics" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_aeps.jpg" alt="Decoding AEPS: The Aadhaar Enabled Payment System" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">engineering</span><span class="text-body/50">9 min</span>
          </div>
          <a href="/blog/aeps-mechanics"><h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">Decoding AEPS: The Aadhaar Enabled Payment System</h3></a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">Architecture, challenges, and implementation strategies for rural FinTechs utilizing biometric authentication.</p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">01 Aug 2026</span>
            <a href="/blog/aeps-mechanics" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read <span class="arrow">&rarr;</span></a>
          </div>
        </div>
      </article>
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="engineering" data-reveal data-delay="160">
        <a href="/blog/bbps-integration" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_bbps.jpg" alt="BBPS (Bharat Bill Payment System) Integration Guide" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">engineering</span><span class="text-body/50">7 min</span>
          </div>
          <a href="/blog/bbps-integration"><h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">BBPS (Bharat Bill Payment System) Integration Guide</h3></a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">How to integrate and earn commissions on utility payments through the centralized BBPS network.</p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">28 Jul 2026</span>
            <a href="/blog/bbps-integration" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read <span class="arrow">&rarr;</span></a>
          </div>
        </div>
      </article>
                  <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="upi" data-reveal data-delay="160">
        <a href="/blog/upi-decline-codes" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_decline_codes.jpg" alt="Reading a UPI Decline Code Without Guessing" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">upi</span><span class="text-body/50">7 min</span>
          </div>
          <a href="/blog/upi-decline-codes"><h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">Reading a UPI Decline Code Without Guessing</h3></a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">The 11 most common NPCI/bank decline codes and how to handle them gracefully.</p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">18 Jul 2026</span>
            <a href="/blog/upi-decline-codes" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read <span class="arrow">&rarr;</span></a>
          </div>
        </div>
      </article>
            <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="compliance" data-reveal data-delay="80">
        <a href="/blog/nodal-accounts" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_nodal.jpg" alt="Nodal Accounts and Settlement Cycles" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">compliance</span><span class="text-body/50">8 min</span>
          </div>
          <a href="/blog/nodal-accounts"><h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">Nodal Accounts and Settlement Cycles</h3></a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">Understanding the RBI guidelines on merchant payouts and money flow.</p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">08 Jul 2026</span>
            <a href="/blog/nodal-accounts" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read <span class="arrow">&rarr;</span></a>
          </div>
        </div>
      </article>
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="compliance" data-reveal data-delay="160">
        <a href="/blog/card-tokenisation" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_tokenisation.jpg" alt="Card Tokenisation (CoFT) Explained" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">compliance</span><span class="text-body/50">10 min</span>
          </div>
          <a href="/blog/card-tokenisation"><h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">Card Tokenisation (CoFT) Explained</h3></a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">How the RBI mandate changes saved card flows and secured the ecosystem.</p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">27 Jun 2026</span>
            <a href="/blog/card-tokenisation" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read <span class="arrow">&rarr;</span></a>
          </div>
        </div>
      </article>
      <article class="post card-lift flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm" data-cat="compliance" data-reveal data-delay="0">
        <a href="/blog/audit-trails" class="block overflow-hidden h-48 bg-slate-100">
          <img src="/assets/blog/blog_audit.jpg" alt="Audit Trails Your Regulator Will Actually Accept" class="h-full w-full object-cover transition duration-500 hover:scale-105" />
        </a>
        <div class="flex flex-1 flex-col p-6">
          <div class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.14em]">
            <span class="text-brand">compliance</span><span class="text-body/50">8 min</span>
          </div>
          <a href="/blog/audit-trails"><h3 class="mt-3 font-display text-[16px] font-bold leading-snug text-ink hover:text-brand">Audit Trails Your Regulator Will Actually Accept</h3></a>
          <p class="mt-2.5 flex-1 text-[13.5px] leading-relaxed text-body">What to log at each hop, how long to keep it, and the gaps that turn a routine inspection into a long quarter.</p>
          <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
            <span class="text-[12px] text-body/70">15 Jun 2026</span>
            <a href="/blog/audit-trails" class="inline-flex items-center gap-1.5 text-[13px] font-semibold text-brand">Read <span class="arrow">&rarr;</span></a>
          </div>
        </div>
      </article>
    </div>

    <p id="empty" class="mt-14 hidden text-center text-[14px] text-body">
      No articles match that search yet. Try a different word, or clear the filter to see everything.
    </p>

    <div class="mt-12 text-center">
      <button id="loadMore" class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-7 py-3.5 text-[15px] font-semibold text-ink transition hover:-translate-y-1 hover:border-brand hover:text-brand">
        Load older posts
      </button>
    </div>
  </div>
</section>

<section class="bg-white pb-20 md:pb-10">
  <div class="mx-auto max-w-site px-5">
    <div data-reveal="zoom" class="relative overflow-hidden rounded-3xl bg-night px-8 py-14 text-center sm:px-14">
      <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-brand/20 blur-3xl"></div>
      <div class="pointer-events-none absolute -bottom-24 -left-24 h-72 w-72 rounded-full bg-mint/10 blur-3xl"></div>
      <div class="relative">
        <p class="text-[11px] font-bold uppercase tracking-[0.24em] text-mint">The Thursday note</p>
        <h2 class="mx-auto mt-4 max-w-lg font-display text-[26px] font-extrabold leading-tight tracking-tight text-white sm:text-[32px]">
          One payments idea, every week.
        </h2>
        <p class="mx-auto mt-4 max-w-md text-[14.5px] leading-relaxed text-slate-400">
          Short, technical, no product pitch. Read by engineering and finance teams at 900+ Indian businesses.
        </p>
        <form id="subscribeForm" class="mx-auto mt-8 flex max-w-md flex-col gap-3 sm:flex-row" onsubmit="handleSubscribe(event)">
          <label for="nl" class="sr-only">Email address</label>
          <input id="nl" name="email" type="email" required placeholder="you@company.com" class="w-full rounded-full border border-white/15 bg-white/5 px-5 py-3.5 text-[14px] text-white placeholder:text-slate-500 focus:border-brand focus:outline-none">
          <button type="submit" id="subBtn" class="shrink-0 rounded-full bg-mint px-7 py-3.5 text-[14px] font-bold text-night transition hover:-translate-y-1 hover:bg-mint/90">Subscribe</button>
        </form>
        <p id="subMsg" class="mt-3 text-sm hidden font-medium"></p>
        <script>
        function handleSubscribe(e) {
          e.preventDefault();
          const input = document.getElementById('nl');
          const btn = document.getElementById('subBtn');
          const msg = document.getElementById('subMsg');
          if(!input.value) return;

          btn.disabled = true;
          btn.innerText = 'Subscribing...';
          
          fetch('/core/subscribe.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'email=' + encodeURIComponent(input.value) + '&source=blog'
          })
          .then(res => res.json())
          .then(data => {
            msg.classList.remove('hidden');
            if(data.status === 'success') {
              msg.className = 'mt-3 text-sm text-emerald-400 font-semibold';
              msg.innerText = data.message;
              input.value = '';
            } else {
              msg.className = 'mt-3 text-sm text-rose-400 font-semibold';
              msg.innerText = data.message;
            }
          })
          .catch(() => {
            msg.classList.remove('hidden');
            msg.className = 'mt-3 text-sm text-rose-400 font-semibold';
            msg.innerText = 'Something went wrong. Please try again.';
          })
          .finally(() => {
            btn.disabled = false;
            btn.innerText = 'Subscribe';
          });
        }
        </script>
      </div>
    </div>
  </div>
</section>

<section class="bg-white pb-10" aria-label="Industries we serve">
  <div class="marquee">
    <div class="track animate-marquee-r gap-8 pr-8">
      <div class="flex shrink-0 gap-8 pr-8" data-mq-group>
        <span class="whitespace-nowrap text-[12.5px] font-bold text-brand">+ Healthcare</span>
        <span class="whitespace-nowrap text-[12.5px] font-bold text-brand">+ EdTech</span>
        <span class="whitespace-nowrap text-[12.5px] font-bold text-brand">+ Travel &amp; Hospitality</span>
        <span class="whitespace-nowrap text-[12.5px] font-bold text-brand">+ NBFC &amp; Lending</span>
        <span class="whitespace-nowrap text-[12.5px] font-bold text-brand">+ SaaS &amp; Subscriptions</span>
        <span class="whitespace-nowrap text-[12.5px] font-bold text-brand">+ Logistics</span>
        <span class="whitespace-nowrap text-[12.5px] font-bold text-brand">+ Insurance</span>
        <span class="whitespace-nowrap text-[12.5px] font-bold text-brand">+ Real Estate</span>
        <span class="whitespace-nowrap text-[12.5px] font-bold text-brand">+ Automotive</span>
        <span class="whitespace-nowrap text-[12.5px] font-bold text-brand">+ Food Delivery</span>
      </div>
      <div class="flex shrink-0 gap-8 pr-8" data-mq-clone aria-hidden="true"></div>
    </div>
  </div>
</section>
</main>

<?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>

<button id="toTop" aria-label="Back to top"
  class="fixed bottom-6 right-6 z-40 flex h-11 w-11 translate-y-4 items-center justify-center rounded-full bg-mint text-night opacity-0 shadow-xl transition-all duration-300 hover:-translate-y-1">
  <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M12 19V5M5 12l7-7 7 7"/></svg>
</button>

<script src="/js/main.js"></script>
</body>
</html>









