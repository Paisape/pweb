<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="robots" content="noindex, nofollow" />
  <title>Paisape v2 Preview — Accept Payments. Send Payouts. Grow Faster.</title>
  <link rel="icon" type="image/svg+xml" href="/assets/paisape-icon.svg" />
  <link rel="shortcut icon" href="/favicon.ico" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    :root {
      --bg: #f8fcff;
      --card: #ffffff;
      --ink: #0a212d;
      --body: #475569;
      --line: #e2e8f0;
      --blue: #0066ff;
      --blue-soft: #eff6ff;
      --teal: #2bb5c4;
      --teal-soft: #ecfeff;
      --green: #059669;
      --green-soft: #d1fae5;
      --amber: #b45309;
      --amber-soft: #fef3c7;
      --red: #dc2626;
      --red-soft: #fee2e2;
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: 'Inter', system-ui, -apple-system, sans-serif;
      background: var(--bg);
      color: var(--body);
      -webkit-font-smoothing: antialiased;
    }
    h1, h2, h3, .font-display { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; color: var(--ink); }
    a { text-decoration: none; color: inherit; }

    /* Preview bar */
    .preview-bar {
      background: #0a212d;
      color: #e2e8f0;
      font-size: 12.5px;
      padding: 8px 16px;
      text-align: center;
    }
    .preview-bar a { color: #38bdf8; font-weight: 600; text-decoration: underline; margin-left: 8px; }

    /* Container */
    .wrap { max-width: 1180px; margin: 0 auto; padding: 0 20px; }

    /* Nav */
    header.v2-nav {
      position: sticky;
      top: 0;
      z-index: 40;
      background: rgba(255,255,255,0.92);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid var(--line);
    }
    .nav-inner {
      display: flex;
      align-items: center;
      justify-content: space-between;
      height: 68px;
      gap: 20px;
    }
    .brand { display: flex; align-items: center; gap: 10px; font-weight: 800; font-size: 19px; color: var(--ink); }
    .brand img { width: 32px; height: 32px; }
    nav.links { display: flex; align-items: center; gap: 24px; font-size: 14px; font-weight: 500; color: #334155; }
    nav.links a:hover { color: var(--blue); }
    .nav-cta { display: flex; align-items: center; gap: 12px; }
    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      padding: 10px 18px;
      border-radius: 10px;
      font-size: 14px;
      font-weight: 600;
      border: 1px solid transparent;
      cursor: pointer;
      transition: transform .15s ease, box-shadow .15s ease, background .15s ease;
    }
    .btn:active { transform: scale(.98); }
    .btn-primary { background: var(--blue); color: #fff; box-shadow: 0 8px 20px -8px rgba(0,102,255,.55); }
    .btn-primary:hover { background: #0052cc; }
    .btn-outline { background: #fff; color: var(--ink); border-color: var(--line); }
    .btn-outline:hover { border-color: #94a3b8; background: #f8fafc; }
    .btn-ghost { background: transparent; color: var(--ink); padding: 8px 12px; }
    .btn-ghost:hover { color: var(--blue); }

    /* Hero */
    .hero {
      position: relative;
      padding: 64px 0 56px;
      background:
        radial-gradient(600px 320px at 82% 35%, rgba(43,181,196,.12), transparent 70%),
        radial-gradient(500px 280px at 15% 15%, rgba(0,102,255,.08), transparent 70%),
        linear-gradient(180deg, #f0f7ff 0%, var(--bg) 100%);
      border-bottom: 1px solid var(--line);
      overflow: hidden;
    }
    .hero-grid {
      display: grid;
      grid-template-columns: 1.02fr 1fr;
      gap: 48px;
      align-items: center;
    }
    .eyebrow {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 6px 12px;
      border-radius: 999px;
      background: #e0f2fe;
      color: #0369a1;
      font-size: 12px;
      font-weight: 700;
      letter-spacing: .01em;
    }
    .hero h1 {
      margin: 18px 0 0;
      font-size: clamp(36px, 4.5vw, 54px);
      line-height: 1.08;
      font-weight: 800;
      letter-spacing: -0.025em;
    }
    .hero p.sub {
      margin: 18px 0 0;
      font-size: 17px;
      line-height: 1.65;
      color: #475569;
      max-width: 500px;
    }
    .hero-actions { display: flex; flex-wrap: wrap; gap: 12px; margin-top: 28px; }
    .trust-strip {
      margin-top: 28px;
      font-size: 12.5px;
      color: #64748b;
      font-weight: 500;
      display: flex;
      flex-wrap: wrap;
      gap: 8px 14px;
      align-items: center;
    }
    .trust-dot { width: 4px; height: 4px; border-radius: 999px; background: #cbd5e1; }

    /* Orchestrator Live Routing Card */
    .orch-card {
      background: #fff;
      border: 1px solid var(--line);
      border-radius: 22px;
      padding: 22px 22px 18px;
      box-shadow: 0 24px 60px -28px rgba(10,33,45,.18);
    }
    .orch-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      margin-bottom: 10px;
    }
    .orch-title { font-size: 14px; font-weight: 700; color: var(--ink); display: flex; align-items: center; gap: 8px; }
    .live-dot {
      width: 8px;
      height: 8px;
      border-radius: 999px;
      background: #10b981;
      box-shadow: 0 0 0 0 rgba(16,185,129,.7);
      animation: livePulse 2s infinite;
    }
    @keyframes livePulse {
      0% { box-shadow: 0 0 0 0 rgba(16,185,129,.6); }
      70% { box-shadow: 0 0 0 8px rgba(16,185,129,0); }
      100% { box-shadow: 0 0 0 0 rgba(16,185,129,0); }
    }
    .sim-btn {
      font-size: 11.5px;
      font-weight: 600;
      padding: 5px 10px;
      border-radius: 999px;
      border: 1px solid var(--line);
      background: #f8fafc;
      color: var(--ink);
      cursor: pointer;
    }
    .sim-btn:hover { border-color: var(--blue); color: var(--blue); }
    .sim-btn.active { background: var(--amber-soft); border-color: #fcd34d; color: var(--amber); }

    .orch-stage {
      width: 100%;
      aspect-ratio: 520 / 280;
      position: relative;
    }
    .orch-svg { width: 100%; height: 100%; display: block; overflow: visible; }

    /* Animated flow strokes */
    .flow-line {
      fill: none;
      stroke-width: 2.5;
      stroke-linecap: round;
      transition: stroke .35s ease, opacity .35s ease;
    }
    .flow-dash {
      fill: none;
      stroke-width: 3;
      stroke-linecap: round;
      stroke-dasharray: 8 18;
      animation: dashMove 1.4s linear infinite;
      transition: stroke .35s ease, opacity .35s ease;
    }
    .flow-dash.slow { animation-duration: 2.2s; }
    @keyframes dashMove {
      from { stroke-dashoffset: 52; }
      to { stroke-dashoffset: 0; }
    }
    .hub-ring {
      transform-origin: 240px 140px;
      animation: hubBreath 2.6s ease-in-out infinite;
    }
    @keyframes hubBreath {
      0%, 100% { transform: scale(1); opacity: .45; }
      50% { transform: scale(1.13); opacity: .12; }
    }

    /* Failover state */
    .is-failover .line-easebuzz,
    .is-failover .dash-easebuzz { stroke: #ef4444 !important; opacity: .35; }
    .is-failover .dash-easebuzz { animation-play-state: paused; opacity: 0; }
    .is-failover .packet-easebuzz { opacity: 0; }
    .is-failover .line-zaakpay { stroke: #0d9488 !important; opacity: 1 !important; }
    .is-failover .dash-zaakpay { stroke: #14b8a6 !important; opacity: 1 !important; }

    .node-box {
      fill: #fff;
      stroke: #e2e8f0;
      stroke-width: 1.5;
      filter: drop-shadow(0 8px 18px rgba(10,33,45,.07));
      transition: stroke .35s ease;
    }
    .is-failover .node-easebuzz { stroke: #fca5a5; }
    .is-failover .node-zaakpay { stroke: #14b8a6; stroke-width: 2; }

    .orch-foot {
      margin-top: 12px;
      padding-top: 12px;
      border-top: 1px solid #f1f5f9;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 8px;
    }
    .chip {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 5px 11px;
      border-radius: 999px;
      background: #f8fafc;
      border: 1px solid var(--line);
      font-size: 12px;
      font-weight: 600;
      color: var(--ink);
    }
    .orch-status-msg { font-size: 12px; color: var(--green); font-weight: 600; }
    .orch-status-msg.warn { color: var(--amber); }

    /* Sections */
    section.block { padding: 64px 0; }
    .sec-head { text-align: center; max-width: 620px; margin: 0 auto 38px; }
    .sec-head h2 { margin: 0; font-size: clamp(26px, 3vw, 34px); letter-spacing: -0.02em; }
    .sec-head p { margin: 10px 0 0; font-size: 15px; color: var(--body); }

    .stage-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
    .card {
      background: var(--card);
      border: 1px solid var(--line);
      border-radius: 18px;
      padding: 26px;
      transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
    }
    .card:hover { transform: translateY(-2px); border-color: #cbd5e1; box-shadow: 0 18px 36px -24px rgba(10,33,45,.18); }
    .icon-box {
      width: 44px;
      height: 44px;
      border-radius: 12px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: var(--teal-soft);
      color: #0e7490;
      margin-bottom: 16px;
    }
    .icon-box.blue { background: var(--blue-soft); color: var(--blue); }
    .card h3 { margin: 0; font-size: 18px; font-weight: 700; }
    .card p { margin: 8px 0 0; font-size: 14px; line-height: 1.6; }

    /* Product tabs */
    .tabs-wrap { background: #fff; border-top: 1px solid var(--line); border-bottom: 1px solid var(--line); }
    .tab-bar {
      display: inline-flex;
      gap: 6px;
      padding: 5px;
      border-radius: 999px;
      background: #f1f5f9;
      margin: 0 auto 30px;
    }
    .tab-center { text-align: center; }
    .tab-btn {
      padding: 9px 20px;
      border-radius: 999px;
      border: none;
      background: transparent;
      color: #475569;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      transition: background .15s ease, color .15s ease;
    }
    .tab-btn.active { background: var(--blue); color: #fff; box-shadow: 0 6px 14px -6px rgba(0,102,255,.5); }
    .prod-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 18px; }
    .prod-grid.hidden { display: none; }
    .prod-link { display: inline-flex; align-items: center; gap: 6px; margin-top: 14px; font-size: 13.5px; font-weight: 600; color: var(--blue); }
    .prod-link:hover { text-decoration: underline; }

    /* Free tools strip */
    .tools-strip {
      background: #f1f5f9;
      border: 1px solid var(--line);
      border-radius: 16px;
      padding: 18px 22px;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: center;
      gap: 10px;
    }
    .tools-strip strong { color: var(--ink); font-size: 14px; margin-right: 6px; }
    .tool-pill {
      padding: 7px 14px;
      border-radius: 999px;
      background: #fff;
      border: 1px solid var(--line);
      font-size: 13px;
      font-weight: 500;
      color: var(--ink);
    }
    .tool-pill:hover { border-color: var(--blue); color: var(--blue); }

    footer.v2-foot { padding: 36px 0 48px; text-align: center; font-size: 13px; color: #64748b; }
    footer.v2-foot a { color: var(--blue); font-weight: 600; }

    @media (max-width: 960px) {
      nav.links { display: none; }
      .hero-grid { grid-template-columns: 1fr; gap: 36px; }
      .stage-grid { grid-template-columns: 1fr; }
      .prod-grid { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>

  <div class="preview-bar">
    <strong>Paisape v2 Design Preview</strong> — Live homepage is unchanged.
    <a href="/">Back to current homepage &rarr;</a>
  </div>

  <header class="v2-nav">
    <div class="wrap nav-inner">
      <a href="/v2-preview" class="brand">
        <img src="/assets/paisape-icon.svg" alt="Paisape" />
        <span>Paisape</span>
      </a>
      <nav class="links">
        <a href="#products">Collect</a>
        <a href="#products">Pay &amp; Verify</a>
        <a href="#products">Scale</a>
        <a href="#tools">Free Tools</a>
        <a href="/blog">Blog</a>
      </nav>
      <div class="nav-cta">
        <a href="https://app.paisape.in" class="btn btn-ghost">Login</a>
        <a href="/contact" class="btn btn-primary">Start Free</a>
      </div>
    </div>
  </header>

  <main>
    <!-- Hero -->
    <section class="hero">
      <div class="wrap hero-grid">
        <div>
          <span class="eyebrow">Built for Indian Startups &amp; MSMEs</span>
          <h1>Accept Payments.<br />Send Payouts.<br />Grow Faster.</h1>
          <p class="sub">
            Payment gateway, UPI collections, instant payouts, and smart routing across multiple acquirers — live in days.
          </p>
          <div class="hero-actions">
            <a href="/contact" class="btn btn-primary">Start Free &rarr;</a>
            <a href="/contact" class="btn btn-outline">Talk to Sales</a>
          </div>
          <div class="trust-strip">
            <span>ISO 9001:2015</span>
            <span class="trust-dot"></span>
            <span>ISO 27001:2022</span>
            <span class="trust-dot"></span>
            <span>DPIIT Startup India</span>
            <span class="trust-dot"></span>
            <span>PayU &amp; Easebuzz Partner</span>
          </div>
        </div>

        <!-- Live Animated Payment Orchestrator Diagram -->
        <div class="orch-card" id="orchCard">
          <div class="orch-head">
            <div class="orch-title">
              <span class="live-dot"></span>
              Payment Orchestrator Live Routing
            </div>
            <button type="button" class="sim-btn" id="failoverBtn">Simulate Failover</button>
          </div>

          <div class="orch-stage">
            <svg class="orch-svg" viewBox="0 0 520 280" role="img" aria-label="Animated payment orchestration routing diagram showing traffic flowing from checkout to Paisape Orchestrator and across PayU, Easebuzz, and Zaakpay">
              <defs>
                <linearGradient id="hubGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                  <stop offset="0%" stop-color="#2bb5c4" />
                  <stop offset="100%" stop-color="#0066ff" />
                </linearGradient>
                <path id="pIn" d="M 118 140 L 188 140" />
                <path id="pPayU" d="M 292 140 C 338 140, 336 52, 378 52" />
                <path id="pEasebuzz" d="M 292 140 L 378 140" />
                <path id="pZaakpay" d="M 292 140 C 338 140, 336 228, 378 228" />
              </defs>

              <!-- Base connector lines -->
              <use href="#pIn" class="flow-line" stroke="#bfdbfe" />
              <use href="#pPayU" class="flow-line" stroke="#a7f3d0" />
              <use href="#pEasebuzz" class="flow-line line-easebuzz" stroke="#99f6e4" />
              <use href="#pZaakpay" class="flow-line line-zaakpay" stroke="#fde68a" opacity="0.7" />

              <!-- Animated dashed flow overlays -->
              <use href="#pIn" class="flow-dash" stroke="#0066ff" />
              <use href="#pPayU" class="flow-dash slow" stroke="#10b981" />
              <use href="#pEasebuzz" class="flow-dash dash-easebuzz" stroke="#0d9488" />
              <use href="#pZaakpay" class="flow-dash slow dash-zaakpay" stroke="#f59e0b" opacity="0.4" />

              <!-- Moving payment packets (pure SVG SMIL animateMotion) -->
              <circle r="4.5" fill="#0066ff">
                <animateMotion dur="1.3s" repeatCount="indefinite"><mpath href="#pIn" /></animateMotion>
              </circle>
              <circle r="4" fill="#10b981">
                <animateMotion dur="1.9s" begin="0.2s" repeatCount="indefinite"><mpath href="#pPayU" /></animateMotion>
              </circle>
              <circle class="packet-easebuzz" r="4.5" fill="#0d9488">
                <animateMotion dur="1.4s" begin="0.1s" repeatCount="indefinite"><mpath href="#pEasebuzz" /></animateMotion>
              </circle>
              <circle r="4" fill="#0d9488">
                <animateMotion dur="1.8s" begin="0.6s" repeatCount="indefinite"><mpath href="#pZaakpay" /></animateMotion>
              </circle>

              <!-- Input node -->
              <rect x="10" y="106" width="110" height="68" rx="14" class="node-box" />
              <text x="65" y="135" text-anchor="middle" font-size="12" font-weight="700" fill="#0a212d">Checkout /</text>
              <text x="65" y="153" text-anchor="middle" font-size="12" font-weight="700" fill="#0a212d">API Request</text>
              <circle cx="118" cy="140" r="5" fill="#0066ff" />

              <!-- Central Paisape Orchestrator Hub -->
              <circle cx="240" cy="140" r="58" fill="url(#hubGrad)" class="hub-ring" />
              <circle cx="240" cy="140" r="48" fill="#ffffff" stroke="url(#hubGrad)" stroke-width="3" />
              <image href="/assets/paisape-icon.svg" x="223" y="106" width="34" height="34" />
              <text x="240" y="156" text-anchor="middle" font-size="12.5" font-weight="800" fill="#0a212d">Paisape</text>
              <text x="240" y="170" text-anchor="middle" font-size="9.5" font-weight="600" fill="#64748b">Orchestrator</text>
              <text x="240" y="212" text-anchor="middle" font-size="10" font-weight="600" fill="#64748b">Smart Routing &bull; Failover</text>

              <!-- PayU node -->
              <rect x="378" y="20" width="132" height="64" rx="14" class="node-box" />
              <text x="394" y="47" font-size="13" font-weight="700" fill="#0a212d">PayU</text>
              <rect x="394" y="56" width="76" height="18" rx="9" fill="#d1fae5" />
              <text x="432" y="68.5" text-anchor="middle" font-size="9.5" font-weight="700" fill="#047857">Active Route</text>

              <!-- Easebuzz node -->
              <rect x="378" y="108" width="132" height="64" rx="14" class="node-box node-easebuzz" />
              <text x="394" y="135" font-size="13" font-weight="700" fill="#0a212d">Easebuzz</text>
              <rect id="ezBadgeBg" x="394" y="144" width="84" height="18" rx="9" fill="#ccfbf1" />
              <text id="ezBadgeTxt" x="436" y="156.5" text-anchor="middle" font-size="9.5" font-weight="700" fill="#0f766e">Primary Route</text>

              <!-- Zaakpay node -->
              <rect x="378" y="196" width="132" height="64" rx="14" class="node-box node-zaakpay" />
              <text x="394" y="223" font-size="13" font-weight="700" fill="#0a212d">Zaakpay</text>
              <rect id="zkBadgeBg" x="394" y="232" width="82" height="18" rx="9" fill="#fef3c7" />
              <text id="zkBadgeTxt" x="435" y="244.5" text-anchor="middle" font-size="9.5" font-weight="700" fill="#b45309">Auto Failover</text>
            </svg>
          </div>

          <div class="orch-foot">
            <div style="display:flex;gap:8px;flex-wrap:wrap">
              <span class="chip">&lt; 80ms Routing</span>
              <span class="chip">Zero Single-Point Failure</span>
            </div>
            <span class="orch-status-msg" id="orchStatus">All 3 routes healthy</span>
          </div>
        </div>
      </div>
    </section>

    <!-- Built for every stage -->
    <section class="block">
      <div class="wrap">
        <div class="sec-head">
          <h2>Built for every stage</h2>
          <p>Simple enough for a new business going live today. Strong enough for multi-acquirer scale.</p>
        </div>
        <div class="stage-grid">
          <div class="card">
            <div class="icon-box">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M9 22V12h6v10"/></svg>
            </div>
            <h3>New Businesses &amp; MSMEs</h3>
            <p>Start accepting UPI, cards, and QR payments with clear onboarding docs and human support.</p>
          </div>
          <div class="card">
            <div class="icon-box blue">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="14" rx="2"/><path d="M8 20h8M12 18v2"/></svg>
            </div>
            <h3>Online Platforms &amp; SaaS</h3>
            <p>Automate collections, vendor payouts, webhooks, and multi-gateway failover from one API.</p>
          </div>
          <div class="card">
            <div class="icon-box">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21h18M3 10h18M5 6l7-3 7 3M4 10v11M20 10v11M8 14v3M12 14v3M16 14v3"/></svg>
            </div>
            <h3>Banks &amp; Fintechs</h3>
            <p>Deploy switching, connected banking, reconciliation, and custom routing built for high volume.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Product suite tabs -->
    <section class="block tabs-wrap" id="products">
      <div class="wrap">
        <div class="tab-center">
          <div class="tab-bar" role="tablist">
            <button type="button" class="tab-btn active" data-tab="collect">Collect</button>
            <button type="button" class="tab-btn" data-tab="pay">Pay &amp; Verify</button>
            <button type="button" class="tab-btn" data-tab="scale">Scale</button>
          </div>
        </div>

        <div class="prod-grid" data-panel="collect">
          <div class="card">
            <h3>Payment Gateway</h3>
            <p>Accept UPI, cards, and netbanking with smooth mobile and desktop checkout flows.</p>
            <a href="/payment-gateway" class="prod-link">Explore &rarr;</a>
          </div>
          <div class="card">
            <h3>UPI &amp; Dynamic QR</h3>
            <p>Collect instant UPI intent and order-specific dynamic QR payments with webhook alerts.</p>
            <a href="/upi" class="prod-link">Explore &rarr;</a>
          </div>
          <div class="card">
            <h3>BBPS Bill Payments</h3>
            <p>Offer utility, recharge, and recurring bill collection rails across India.</p>
            <a href="/bbps" class="prod-link">Explore &rarr;</a>
          </div>
          <div class="card">
            <h3>UPI Soundbox &amp; POS</h3>
            <p>Instant voice alerts and Android POS devices built for retail shop counters.</p>
            <a href="/soundbox" class="prod-link">Explore &rarr;</a>
          </div>
        </div>

        <div class="prod-grid hidden" data-panel="pay">
          <div class="card">
            <h3>Instant Payouts API</h3>
            <p>Automate 24&times;7 vendor, salary, and refund payouts via IMPS, NEFT, RTGS, and UPI.</p>
            <a href="/payout" class="prod-link">Explore &rarr;</a>
          </div>
          <div class="card">
            <h3>Connected Banking</h3>
            <p>Unify business bank accounts, virtual accounts, and ERP cashflow syncing.</p>
            <a href="/connected-banking" class="prod-link">Explore &rarr;</a>
          </div>
          <div class="card">
            <h3>Reconciliation Engine</h3>
            <p>Match gateway settlements, bank statements, and order IDs automatically.</p>
            <a href="/reconciliation-solution" class="prod-link">Explore &rarr;</a>
          </div>
          <div class="card">
            <h3>Onboarding &amp; eKYC</h3>
            <p>Verify merchants and bank accounts with penny drop and digital KYC flows.</p>
            <a href="/onboarding-solution" class="prod-link">Explore &rarr;</a>
          </div>
        </div>

        <div class="prod-grid hidden" data-panel="scale">
          <div class="card">
            <h3>Payment Orchestrator</h3>
            <p>Route payments dynamically across multiple acquirers to reduce downtime and failures.</p>
            <a href="/payment-orchestrator" class="prod-link">Explore &rarr;</a>
          </div>
          <div class="card">
            <h3>UPI Switch</h3>
            <p>Active-active switching infrastructure built for banks, PSPs, and high-TPS platforms.</p>
            <a href="/upi-switch" class="prod-link">Explore &rarr;</a>
          </div>
          <div class="card">
            <h3>AePS &amp; Micro ATM</h3>
            <p>Enable Aadhaar-based cash withdrawal, balance check, and assisted banking APIs.</p>
            <a href="/aeps" class="prod-link">Explore &rarr;</a>
          </div>
          <div class="card">
            <h3>WhatsApp &amp; SMS Alerts</h3>
            <p>Deliver OTPs, payment confirmations, and settlement updates reliably.</p>
            <a href="/waba-solution" class="prod-link">Explore &rarr;</a>
          </div>
        </div>
      </div>
    </section>

    <!-- Free tools strip -->
    <section class="block" id="tools">
      <div class="wrap">
        <div class="tools-strip">
          <strong>Free Tools:</strong>
          <a class="tool-pill" href="/ifsc-finder">IFSC Finder</a>
          <a class="tool-pill" href="/upi-qr-generator">UPI QR Generator</a>
          <a class="tool-pill" href="/hsn-sac-finder">HSN/SAC Finder</a>
          <a class="tool-pill" href="/gst-invoice-generator">GST Invoice</a>
          <a class="tool-pill" href="/mcc-finder">MCC Finder</a>
          <a class="tool-pill" href="/card-bin-lookup">Card BIN Lookup</a>
          <a class="tool-pill" href="/excel-reconciliation-tool">Excel Recon</a>
        </div>
      </div>
    </section>
  </main>

  <footer class="v2-foot">
    <div class="wrap">
      Paisape v2 Preview &bull; <a href="/">View current live homepage</a> &bull; Not indexed by search engines
    </div>
  </footer>

  <script>
    (function () {
      // Product tabs
      const tabBtns = document.querySelectorAll('.tab-btn');
      const panels = document.querySelectorAll('[data-panel]');
      tabBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
          const target = btn.getAttribute('data-tab');
          tabBtns.forEach((b) => b.classList.toggle('active', b === btn));
          panels.forEach((p) => p.classList.toggle('hidden', p.getAttribute('data-panel') !== target));
        });
      });

      // Interactive failover simulation
      const card = document.getElementById('orchCard');
      const btn = document.getElementById('failoverBtn');
      const status = document.getElementById('orchStatus');
      const ezBg = document.getElementById('ezBadgeBg');
      const ezTxt = document.getElementById('ezBadgeTxt');
      const zkBg = document.getElementById('zkBadgeBg');
      const zkTxt = document.getElementById('zkBadgeTxt');
      let failover = false;

      btn.addEventListener('click', () => {
        failover = !failover;
        card.classList.toggle('is-failover', failover);
        btn.classList.toggle('active', failover);
        if (failover) {
          btn.textContent = 'Restore Primary';
          ezBg.setAttribute('fill', '#fee2e2');
          ezTxt.setAttribute('fill', '#b91c1c');
          ezTxt.textContent = 'Degraded';
          zkBg.setAttribute('fill', '#ccfbf1');
          zkTxt.setAttribute('fill', '#0f766e');
          zkTxt.textContent = 'Taking Traffic';
          status.textContent = 'Auto-shifted traffic to Zaakpay';
          status.classList.add('warn');
        } else {
          btn.textContent = 'Simulate Failover';
          ezBg.setAttribute('fill', '#ccfbf1');
          ezTxt.setAttribute('fill', '#0f766e');
          ezTxt.textContent = 'Primary Route';
          zkBg.setAttribute('fill', '#fef3c7');
          zkTxt.setAttribute('fill', '#b45309');
          zkTxt.textContent = 'Auto Failover';
          status.textContent = 'All 3 routes healthy';
          status.classList.remove('warn');
        }
      });
    })();
  </script>
</body>
</html>
