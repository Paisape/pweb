<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="robots" content="noindex, nofollow" />
  <title>Paisape v2 Preview — Payment Infrastructure Built for Scale</title>
  <link rel="icon" type="image/svg+xml" href="/assets/paisape-icon.svg" />
  <link rel="shortcut icon" href="/favicon.ico" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
  <style>
    :root {
      --white: #ffffff;
      --ice: #f0f9ff;
      --ink: #0f172a;
      --body: #475569;
      --line: #e2e8f0;
      --cyan: #0891b2;
      --blue: #0066ff;
      --teal-a: #007e9e;
      --teal-b: #074b66;
      --dark-bg: #0f1318;
      --green: #10b981;
      --amber: #f59e0b;
      --red: #ef4444;
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: 'Inter', system-ui, -apple-system, sans-serif;
      background: var(--white);
      color: var(--body);
      -webkit-font-smoothing: antialiased;
      overflow-x: hidden;
    }
    h1, h2, h3, h4, .display { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; color: var(--ink); }
    a { text-decoration: none; color: inherit; }
    .wrap { max-width: 1180px; margin: 0 auto; padding: 0 20px; }

    /* Preview top ribbon */
    .preview-strip {
      background: #0b1120;
      color: #cbd5e1;
      text-align: center;
      font-size: 12px;
      padding: 7px 14px;
    }
    .preview-strip a { color: #38bdf8; font-weight: 600; text-decoration: underline; margin-left: 8px; }

    /* Floating frosted pill navbar */
    .nav-shell {
      position: sticky;
      top: 12px;
      z-index: 50;
      padding: 0 16px;
      margin-top: 12px;
    }
    .pill-nav {
      max-width: 1140px;
      margin: 0 auto;
      height: 64px;
      padding: 0 18px 0 20px;
      border-radius: 999px;
      background: rgba(255,255,255,.86);
      backdrop-filter: blur(14px);
      border: 1px solid rgba(226,232,240,.9);
      box-shadow: 0 12px 35px -16px rgba(7,75,102,.22);
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
    }
    .brand { display: flex; align-items: center; gap: 10px; font-weight: 800; font-size: 18px; color: var(--ink); }
    .brand img { width: 30px; height: 30px; }
    .nav-links { display: flex; align-items: center; gap: 22px; font-size: 14px; font-weight: 500; color: #334155; }
    .nav-links a:hover, .nav-links a.active { color: var(--teal-a); font-weight: 600; }
    .nav-actions { display: flex; align-items: center; gap: 8px; }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 7px;
      padding: 10px 18px;
      border-radius: 999px;
      font-size: 13.5px;
      font-weight: 600;
      border: 1px solid transparent;
      cursor: pointer;
      transition: transform .15s ease, box-shadow .2s ease, background .2s ease;
    }
    .btn:active { transform: scale(.98); }
    .btn-teal {
      background: linear-gradient(135deg, var(--teal-a), var(--teal-b));
      color: #fff;
      box-shadow: 0 10px 24px -10px rgba(0,126,158,.55);
    }
    .btn-teal:hover { filter: brightness(1.06); transform: translateY(-1px); }
    .btn-white { background: #fff; color: var(--teal-b); box-shadow: 0 10px 24px -12px rgba(0,0,0,.3); }
    .btn-white:hover { background: #f8fafc; transform: translateY(-1px); }
    .btn-ghost { background: transparent; color: var(--ink); padding: 8px 12px; }
    .btn-ghost:hover { color: var(--teal-a); }
    .btn-outline { background: #fff; color: var(--ink); border-color: var(--line); }
    .btn-outline:hover { border-color: #94a3b8; }

    /* Hero centered atmospheric section */
    .hero {
      padding: 58px 0 44px;
      margin-top: -76px;
      padding-top: 132px;
      background:
        radial-gradient(820px 380px at 50% 0%, rgba(14,165,233,.16), transparent 68%),
        radial-gradient(520px 300px at 80% 35%, rgba(0,126,158,.10), transparent 70%),
        linear-gradient(180deg, #e8f6fb 0%, #ffffff 78%);
      text-align: center;
    }
    .hero-badge {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 6px 14px;
      border-radius: 999px;
      background: #fff;
      border: 1px solid #bae6fd;
      color: var(--teal-b);
      font-size: 12px;
      font-weight: 700;
      box-shadow: 0 6px 18px -12px rgba(0,126,158,.4);
    }
    .hero h1 {
      margin: 20px auto 0;
      max-width: 780px;
      font-size: clamp(38px, 5vw, 60px);
      line-height: 1.07;
      font-weight: 800;
      letter-spacing: -0.03em;
    }
    .hero h1 span {
      background: linear-gradient(135deg, var(--teal-a), var(--blue));
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
    }
    .hero p.lead {
      margin: 18px auto 0;
      max-width: 620px;
      font-size: 17px;
      line-height: 1.65;
      color: #475569;
    }
    .hero-cta { display: flex; justify-content: center; flex-wrap: wrap; gap: 12px; margin-top: 28px; }

    /* Hero interactive ecosystem visual */
    .hero-stage {
      margin: 42px auto 0;
      max-width: 1080px;
      border-radius: 26px;
      background: linear-gradient(180deg, #f8fcff 0%, #ffffff 100%);
      border: 1px solid #dbeafe;
      box-shadow: 0 32px 80px -36px rgba(7,75,102,.28);
      padding: 20px;
      position: relative;
      overflow: hidden;
    }
    .stage-top {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 10px;
      margin-bottom: 10px;
      padding: 0 4px;
    }
    .stage-pill {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-size: 12.5px;
      font-weight: 700;
      color: var(--ink);
    }
    .live-dot {
      width: 9px;
      height: 9px;
      border-radius: 999px;
      background: var(--green);
      box-shadow: 0 0 0 0 rgba(16,185,129,.7);
      animation: pulse 2s infinite;
    }
    @keyframes pulse {
      0% { box-shadow: 0 0 0 0 rgba(16,185,129,.6); }
      70% { box-shadow: 0 0 0 8px rgba(16,185,129,0); }
      100% { box-shadow: 0 0 0 0 rgba(16,185,129,0); }
    }
    .sim-btn {
      font-size: 12px;
      font-weight: 600;
      padding: 6px 12px;
      border-radius: 999px;
      border: 1px solid var(--line);
      background: #fff;
      color: var(--ink);
      cursor: pointer;
    }
    .sim-btn:hover { border-color: var(--teal-a); color: var(--teal-a); }
    .sim-btn.active { background: #fef3c7; border-color: #fcd34d; color: #b45309; }

    .eco-svg { width: 100%; height: auto; display: block; }
    .dash-flow {
      fill: none;
      stroke-width: 2.5;
      stroke-linecap: round;
      stroke-dasharray: 8 14;
      animation: flow 1.6s linear infinite;
    }
    .dash-flow.rev { animation-duration: 2.1s; }
    @keyframes flow { from { stroke-dashoffset: 44; } to { stroke-dashoffset: 0; } }
    .hub-pulse { transform-origin: 480px 185px; animation: hubScale 2.8s ease-in-out infinite; }
    @keyframes hubScale { 0%,100% { transform: scale(1); opacity: .35; } 50% { transform: scale(1.16); opacity: .08; } }
    .is-failover .line-ez, .is-failover .dash-ez { stroke: #ef4444 !important; opacity: .35; }
    .is-failover .dash-ez { animation-play-state: paused; opacity: 0; }
    .is-failover .pkt-ez { opacity: 0; }
    .is-failover .line-zk { stroke: #0d9488 !important; opacity: 1 !important; }
    .is-failover .dash-zk { stroke: #14b8a6 !important; opacity: 1 !important; }

    /* KPI + Partner marquee */
    .kpi-band { padding: 36px 0 60px; text-align: center; }
    .partner-strip {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      align-items: center;
      gap: 28px;
      margin-bottom: 36px;
      padding: 18px 20px;
      border-top: 1px solid var(--line);
      border-bottom: 1px solid var(--line);
    }
    .partner-strip img { height: 22px; width: auto; opacity: .88; }
    .partner-tag { font-size: 11px; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; color: #64748b; }
    .kpi-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; }
    .kpi-item {
      padding: 22px 16px;
      border-radius: 16px;
      background: #f8fcff;
      border: 1px solid #e0f2fe;
    }
    .kpi-num {
      font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
      font-size: clamp(28px, 3vw, 38px);
      font-weight: 800;
      color: var(--teal-b);
      letter-spacing: -0.02em;
    }
    .kpi-lbl { margin-top: 6px; font-size: 13px; color: #475569; font-weight: 500; }

    /* Problem 2-col staggered grid */
    section.sec { padding: 64px 0; }
    .problem-grid { display: grid; grid-template-columns: 0.9fr 1.1fr; gap: 40px; align-items: center; }
    .sec-eyebrow { font-size: 11.5px; font-weight: 700; letter-spacing: .14em; text-transform: uppercase; color: var(--teal-a); }
    .sec-h2 { margin: 10px 0 14px; font-size: clamp(28px, 3.2vw, 38px); line-height: 1.15; letter-spacing: -0.025em; }
    .prob-cards { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
    .p-card {
      background: #fff;
      border: 1px solid var(--line);
      border-radius: 18px;
      padding: 22px;
      box-shadow: 0 10px 30px -24px rgba(15,23,42,.2);
    }
    .p-card:nth-child(2), .p-card:nth-child(4) { transform: translateY(16px); }
    .p-icon {
      width: 40px; height: 40px; border-radius: 12px;
      background: #e0f2fe; color: var(--teal-a);
      display: flex; align-items: center; justify-content: center;
      margin-bottom: 14px; font-weight: 800;
    }
    .p-card h3 { margin: 0 0 6px; font-size: 16px; }
    .p-card p { margin: 0; font-size: 13.5px; line-height: 1.55; }

    /* Deep teal radar "Why Us" showcase */
    .teal-panel {
      border-radius: 28px;
      background: linear-gradient(145deg, var(--teal-a) 0%, var(--teal-b) 100%);
      color: #fff;
      padding: 58px 40px;
      position: relative;
      overflow: hidden;
      box-shadow: 0 32px 70px -30px rgba(7,75,102,.48);
    }
    .teal-panel::before {
      content: "";
      position: absolute;
      inset: 0;
      background:
        radial-gradient(circle at 50% 50%, rgba(255,255,255,.14) 0, rgba(255,255,255,.04) 170px, transparent 171px),
        radial-gradient(circle at 50% 50%, transparent 0, transparent 250px, rgba(255,255,255,.07) 251px, transparent 252px),
        radial-gradient(circle at 50% 50%, transparent 0, transparent 340px, rgba(255,255,255,.06) 341px, transparent 342px);
      pointer-events: none;
    }
    .radar-grid {
      position: relative;
      z-index: 1;
      display: grid;
      grid-template-columns: 1fr 220px 1fr;
      gap: 28px;
      align-items: center;
    }
    .radar-col { display: flex; flex-direction: column; gap: 22px; }
    .radar-item {
      padding: 16px 18px;
      border-radius: 16px;
      background: rgba(255,255,255,.1);
      border: 1px solid rgba(255,255,255,.18);
      backdrop-filter: blur(8px);
    }
    .radar-item small { display: block; font-size: 11px; font-weight: 700; letter-spacing: .12em; color: #bae6fd; margin-bottom: 4px; }
    .radar-item strong { display: block; font-size: 15px; color: #fff; margin-bottom: 3px; }
    .radar-item span { font-size: 12.5px; color: rgba(255,255,255,.82); line-height: 1.45; }
    .radar-center {
      width: 196px; height: 196px; margin: 0 auto;
      border-radius: 999px;
      background: #fff;
      display: flex; flex-direction: column; align-items: center; justify-content: center;
      box-shadow: 0 0 0 18px rgba(255,255,255,.12), 0 0 0 38px rgba(255,255,255,.06);
      text-align: center;
    }
    .radar-center img { width: 52px; height: 52px; margin-bottom: 8px; }
    .radar-center strong { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; font-size: 18px; color: var(--ink); }
    .radar-center span { font-size: 12px; color: var(--teal-a); font-weight: 600; }

    /* Bento Value Grid */
    .bento { display: grid; grid-template-columns: 1fr 1.25fr; gap: 20px; }
    .bento-right { display: grid; gap: 20px; }
    .b-card {
      background: #f8fcff;
      border: 1px solid #dbeafe;
      border-radius: 22px;
      padding: 28px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }
    .b-card h3 { margin: 0 0 8px; font-size: 20px; }
    .b-card p { margin: 0; font-size: 14px; line-height: 1.55; }
    .mini-flow {
      margin-top: 22px;
      background: #fff;
      border: 1px solid var(--line);
      border-radius: 16px;
      padding: 16px;
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      font-size: 12px;
      font-weight: 600;
      color: var(--ink);
    }
    .pill-chip { padding: 6px 11px; border-radius: 999px; background: #e0f2fe; color: var(--teal-b); font-size: 11.5px; font-weight: 700; }
    .pill-chip.ok { background: #d1fae5; color: #047857; }

    /* Product Showcase Alternating Rows */
    .showcase-row {
      display: grid;
      grid-template-columns: 1.15fr 0.85fr;
      gap: 40px;
      align-items: center;
      margin-top: 38px;
    }
    .showcase-row.flip { grid-template-columns: 0.85fr 1.15fr; }
    .showcase-row.flip .sc-visual { order: 2; }
    .sc-visual {
      border-radius: 24px;
      background: linear-gradient(145deg, var(--teal-a), var(--teal-b));
      padding: 26px;
      box-shadow: 0 24px 60px -28px rgba(7,75,102,.42);
    }
    .mock-win {
      background: #fff;
      border-radius: 16px;
      padding: 18px;
      box-shadow: 0 18px 40px -20px rgba(0,0,0,.35);
      color: var(--ink);
    }
    .mock-bar { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #f1f5f9; padding-bottom: 10px; margin-bottom: 14px; font-size: 12px; font-weight: 700; }
    .mock-kpis { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 14px; }
    .mk { background: #f8fcff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 10px; }
    .mk small { display: block; font-size: 10px; color: #64748b; }
    .mk strong { font-size: 15px; color: var(--ink); }
    .mock-row { display: flex; justify-content: space-between; padding: 8px 0; border-top: 1px solid #f1f5f9; font-size: 12px; }
    .sc-pills { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 14px; }
    .glass-pill {
      padding: 5px 11px; border-radius: 999px;
      background: rgba(255,255,255,.16);
      border: 1px solid rgba(255,255,255,.26);
      color: #fff; font-size: 11.5px; font-weight: 600;
    }
    .sc-copy h3 { margin: 8px 0 12px; font-size: clamp(24px, 2.8vw, 32px); }
    .sc-copy p { font-size: 15px; line-height: 1.65; margin: 0 0 18px; }

    /* Industries 1-4 glassmorphic */
    .ind-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; position: relative; z-index: 1; margin-top: 28px; }
    .ind-card {
      border-radius: 18px;
      padding: 24px 20px;
      background: rgba(255,255,255,.11);
      border: 1px solid rgba(255,255,255,.2);
      backdrop-filter: blur(8px);
    }
    .ind-num {
      font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
      font-size: 40px;
      font-weight: 800;
      line-height: 1;
      background: linear-gradient(180deg, #ffffff 0%, rgba(255,255,255,.35) 100%);
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
      margin-bottom: 12px;
    }
    .ind-card h3 { margin: 0 0 6px; font-size: 16px; color: #fff; }
    .ind-card p { margin: 0; font-size: 13px; color: rgba(255,255,255,.82); line-height: 1.5; }

    /* Blog cards */
    .blog-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
    .blog-card { background: #fff; border: 1px solid var(--line); border-radius: 18px; overflow: hidden; display: flex; flex-direction: column; transition: transform .18s ease, box-shadow .18s ease; }
    .blog-card:hover { transform: translateY(-3px); box-shadow: 0 18px 38px -24px rgba(15,23,42,.22); }
    .blog-card img { width: 100%; height: 195px; object-fit: cover; display: block; background: #f1f5f9; }
    .blog-body { padding: 20px; display: flex; flex-direction: column; flex: 1; }
    .blog-meta { font-size: 11px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: var(--teal-a); }
    .blog-body h3 { margin: 8px 0; font-size: 16px; line-height: 1.35; }
    .blog-body p { margin: 0; font-size: 13.5px; line-height: 1.55; flex: 1; }
    .blog-foot { margin-top: 14px; padding-top: 12px; border-top: 1px solid #f1f5f9; display: flex; justify-content: space-between; font-size: 12px; color: #64748b; }
    .blog-foot a { color: var(--teal-a); font-weight: 700; font-size: 13px; }

    /* FAQ Accordion */
    .faq-grid { display: grid; grid-template-columns: 0.85fr 1.15fr; gap: 38px; align-items: start; }
    .faq-list { display: flex; flex-direction: column; gap: 12px; }
    .faq-item { border: 1px solid var(--line); border-radius: 16px; background: #fff; overflow: hidden; }
    .faq-q {
      width: 100%; text-align: left; padding: 18px 20px;
      background: #fff; border: none; cursor: pointer;
      display: flex; align-items: center; justify-content: space-between; gap: 14px;
      font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
      font-size: 15px; font-weight: 700; color: var(--ink);
    }
    .faq-q span.num { color: var(--teal-a); margin-right: 10px; }
    .faq-a { display: none; padding: 0 20px 18px 48px; font-size: 14px; line-height: 1.65; color: var(--body); }
    .faq-item.open .faq-a { display: block; }
    .faq-item.open { border-color: #7dd3fc; box-shadow: 0 12px 26px -20px rgba(0,126,158,.4); }

    /* Contact Form */
    .contact-grid { display: grid; grid-template-columns: 0.9fr 1.1fr; gap: 32px; align-items: start; }
    .c-form { background: #f8fcff; border: 1px solid #dbeafe; border-radius: 22px; padding: 28px; }
    .fg { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .field { display: flex; flex-direction: column; gap: 5px; margin-bottom: 12px; }
    .field label { font-size: 12px; font-weight: 600; color: var(--ink); }
    .field input, .field textarea {
      width: 100%; padding: 10px 12px; border-radius: 10px;
      border: 1px solid #cbd5e1; background: #fff; font-family: inherit; font-size: 14px; color: var(--ink);
    }
    .field input:focus, .field textarea:focus { outline: none; border-color: var(--teal-a); box-shadow: 0 0 0 3px rgba(0,126,158,.12); }
    .form-msg { padding: 10px 12px; border-radius: 10px; font-size: 13px; margin-bottom: 12px; display: none; }
    .form-msg.err { background: #fee2e2; color: #b91c1c; display: block; }
    .form-msg.ok { background: #d1fae5; color: #047857; display: block; }

    /* Free tools */
    .tools-strip { display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; margin-top: 18px; }
    .tool-pill { padding: 8px 15px; border-radius: 999px; background: #f8fcff; border: 1px solid #dbeafe; font-size: 13px; font-weight: 600; color: var(--ink); }
    .tool-pill:hover { border-color: var(--teal-a); color: var(--teal-a); }

    /* Bottom CTA */
    .cta-box { text-align: center; padding: 56px 28px; }
    .cta-box h2 { color: #fff; font-size: clamp(28px, 3.6vw, 40px); margin: 0 auto 12px; max-width: 680px; }
    .cta-box p { color: rgba(255,255,255,.85); font-size: 16px; margin: 0 auto 24px; max-width: 560px; }

    /* Dark Footer */
    footer.v2-foot { background: var(--dark-bg); color: #cbd5e1; margin-top: 56px; }
    .foot-grid { display: grid; grid-template-columns: 1.7fr 1fr 1fr 1fr 1fr; gap: 30px; padding: 56px 0 40px; }
    .foot-logo { height: 34px; width: auto; }
    .foot-desc { margin: 14px 0 0; font-size: 13px; line-height: 1.6; color: #94a3b8; max-width: 280px; }
    .foot-h { margin: 0 0 14px; font-size: 13px; font-weight: 700; color: #fff; }
    .foot-list { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 10px; font-size: 13px; }
    .foot-list a:hover { color: #38bdf8; }
    .partner-row { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 10px; }
    .partner-chip { background: rgba(255,255,255,.94); border-radius: 6px; padding: 5px 8px; display: inline-flex; align-items: center; }
    .partner-chip img { height: 14px; width: auto; }
    .qr-card { margin-top: 14px; display: flex; align-items: center; gap: 10px; border: 1px solid rgba(255,255,255,.12); background: rgba(255,255,255,.05); border-radius: 12px; padding: 10px; max-width: 270px; }
    .qr-card img { width: 48px; height: 48px; border-radius: 6px; background: #fff; padding: 2px; }
    .qr-card strong { display: block; font-size: 11.5px; color: #fff; }
    .qr-card span { display: block; font-size: 11px; color: #94a3b8; margin-top: 2px; }
    .foot-bottom { border-top: 1px solid rgba(255,255,255,.08); background: #090c10; }
    .foot-bottom-inner { padding: 18px 0; display: flex; flex-wrap: wrap; justify-content: space-between; gap: 10px; font-size: 12px; color: #94a3b8; }

    @media (max-width: 980px) {
      .nav-links { display: none; }
      .kpi-grid, .ind-grid { grid-template-columns: repeat(2, 1fr); }
      .problem-grid, .radar-grid, .bento, .showcase-row, .showcase-row.flip, .blog-grid, .faq-grid, .contact-grid { grid-template-columns: 1fr; }
      .showcase-row.flip .sc-visual { order: 0; }
      .p-card:nth-child(2), .p-card:nth-child(4) { transform: none; }
      .foot-grid { grid-template-columns: 1fr 1fr; }
    }
    @media (max-width: 560px) {
      .kpi-grid, .ind-grid, .prob-cards, .fg, .foot-grid { grid-template-columns: 1fr; }
      .teal-panel { padding: 36px 20px; }
    }
  </style>
</head>
<body>

  <div class="preview-strip">
    <strong>Paisape v2 Design Preview</strong> (UrbanRupee-inspired layout) — Live homepage is untouched.
    <a href="/">Back to live homepage &rarr;</a>
  </div>

  <!-- Floating Frosted Pill Header -->
  <div class="nav-shell">
    <header class="pill-nav">
      <a href="/v2-preview" class="brand">
        <img src="/assets/paisape-icon.svg" alt="Paisape" />
        <span>Paisape</span>
      </a>
      <nav class="nav-links">
        <a href="#top" class="active">Home</a>
        <a href="#solutions">Solutions</a>
        <a href="#why">Why Us</a>
        <a href="#blog">Blog</a>
        <a href="#tools">Free Tools</a>
        <a href="#contact">Contact</a>
      </nav>
      <div class="nav-actions">
        <a href="https://portal.paisape.in/login" class="btn btn-ghost">Login</a>
        <a href="https://portal.paisape.in/signup" class="btn btn-teal">Sign Up &rsaquo;</a>
      </div>
    </header>
  </div>

  <main id="top">
    <!-- Centered Atmospheric Hero -->
    <section class="hero">
      <div class="wrap">
        <span class="hero-badge"><span class="live-dot"></span> Built for Indian Startups, MSMEs &amp; Scale</span>
        <h1>The Payment Infrastructure <span>Built for Scale.</span></h1>
        <p class="lead">
          Accept UPI, cards &amp; netbanking, route dynamically across multiple acquirers, send 24&times;7 instant payouts, and reconcile automatically — from one unified platform.
        </p>
        <div class="hero-cta">
          <a href="https://portal.paisape.in/signup" class="btn btn-teal">Get Started Free &rsaquo;</a>
          <a href="#contact" class="btn btn-outline">Talk to an Expert</a>
        </div>

        <!-- Live Interactive Orchestrator Ecosystem Diagram -->
        <div class="hero-stage" id="heroStage">
          <div class="stage-top">
            <span class="stage-pill"><span class="live-dot"></span> Live Payment Orchestrator &amp; Multi-Acquirer Routing</span>
            <button type="button" class="sim-btn" id="failoverBtn">Simulate Failover</button>
          </div>
          <svg class="eco-svg" viewBox="0 0 960 360" role="img" aria-label="Animated Paisape payment orchestration ecosystem connecting Checkout, Intelligent Routing, Analytics, PayU, Easebuzz, and Zaakpay">
            <defs>
              <linearGradient id="chipGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#007e9e" />
                <stop offset="100%" stop-color="#074b66" />
              </linearGradient>
              <linearGradient id="glowGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                <stop offset="0%" stop-color="#38bdf8" />
                <stop offset="100%" stop-color="#007e9e" />
              </linearGradient>
              <path id="cLeft" d="M 235 205 C 310 205, 330 185, 412 185" />
              <path id="cTopL" d="M 280 86 C 345 86, 360 155, 418 168" />
              <path id="cTopR" d="M 542 168 C 600 155, 615 86, 680 86" />
              <path id="cPayU" d="M 548 185 C 618 185, 622 145, 700 145" />
              <path id="cEase" d="M 548 185 L 700 185" />
              <path id="cZaak" d="M 548 185 C 618 185, 622 280, 700 280" />
            </defs>

            <!-- Base circuit paths -->
            <use href="#cLeft" fill="none" stroke="#bae6fd" stroke-width="2.5" />
            <use href="#cTopL" fill="none" stroke="#bae6fd" stroke-width="2" />
            <use href="#cTopR" fill="none" stroke="#bae6fd" stroke-width="2" />
            <use href="#cPayU" fill="none" stroke="#a7f3d0" stroke-width="2.5" />
            <use href="#cEase" class="line-ez" fill="none" stroke="#99f6e4" stroke-width="2.5" />
            <use href="#cZaak" class="line-zk" fill="none" stroke="#fde68a" stroke-width="2.5" opacity="0.7" />

            <!-- Animated dashed overlays -->
            <use href="#cLeft" class="dash-flow" stroke="#0066ff" />
            <use href="#cTopL" class="dash-flow rev" stroke="#0891b2" />
            <use href="#cTopR" class="dash-flow rev" stroke="#0891b2" />
            <use href="#cPayU" class="dash-flow" stroke="#10b981" />
            <use href="#cEase" class="dash-flow dash-ez" stroke="#0d9488" />
            <use href="#cZaak" class="dash-flow rev dash-zk" stroke="#f59e0b" opacity="0.4" />

            <!-- Moving packets -->
            <circle r="5" fill="#0066ff"><animateMotion dur="1.5s" repeatCount="indefinite"><mpath href="#cLeft" /></animateMotion></circle>
            <circle r="4.5" fill="#10b981"><animateMotion dur="1.8s" begin="0.2s" repeatCount="indefinite"><mpath href="#cPayU" /></animateMotion></circle>
            <circle class="pkt-ez" r="5" fill="#0d9488"><animateMotion dur="1.3s" repeatCount="indefinite"><mpath href="#cEase" /></animateMotion></circle>
            <circle r="4.5" fill="#0d9488"><animateMotion dur="1.9s" begin="0.5s" repeatCount="indefinite"><mpath href="#cZaak" /></animateMotion></circle>

            <!-- Top-left card: Intelligent Routing -->
            <rect x="34" y="28" width="248" height="106" rx="16" fill="#fff" stroke="#e2e8f0" stroke-width="1.5" />
            <text x="52" y="54" font-size="12" font-weight="700" fill="#0f172a">Intelligent Routing</text>
            <rect x="52" y="66" width="96" height="22" rx="11" fill="#d1fae5" />
            <text x="100" y="81" text-anchor="middle" font-size="10.5" font-weight="700" fill="#047857">Active &bull; &lt;80ms</text>
            <rect x="158" y="66" width="106" height="22" rx="11" fill="#e0f2fe" />
            <text x="211" y="81" text-anchor="middle" font-size="10.5" font-weight="700" fill="#0369a1">Auto Retry ON</text>
            <text x="52" y="114" font-size="11" fill="#64748b">Live health checks across all rails</text>

            <!-- Bottom-left card: Checkout Mockup -->
            <rect x="34" y="154" width="204" height="178" rx="18" fill="#fff" stroke="#cbd5e1" stroke-width="1.5" />
            <rect x="50" y="170" width="172" height="28" rx="8" fill="#f0f9ff" />
            <text x="62" y="188" font-size="11" font-weight="700" fill="#074b66">Order Checkout</text>
            <text x="210" y="188" text-anchor="end" font-size="11" font-weight="800" fill="#0f172a">&#8377;2,499</text>
            <rect x="50" y="210" width="172" height="28" rx="8" fill="#f8fafc" stroke="#e2e8f0" />
            <text x="64" y="228" font-size="11" font-weight="600" fill="#0f172a">UPI Intent / Dynamic QR</text>
            <rect x="50" y="246" width="172" height="28" rx="8" fill="#f8fafc" stroke="#e2e8f0" />
            <text x="64" y="264" font-size="11" font-weight="500" fill="#475569">Cards &bull; Netbanking</text>
            <rect x="50" y="286" width="172" height="32" rx="16" fill="url(#chipGrad)" />
            <text x="136" y="306" text-anchor="middle" font-size="12" font-weight="700" fill="#fff">Pay &#8377;2,499 &rsaquo;</text>

            <!-- Center glowing Paisape Hub -->
            <circle cx="480" cy="185" r="88" fill="url(#glowGrad)" class="hub-pulse" />
            <circle cx="480" cy="185" r="70" fill="url(#chipGrad)" />
            <circle cx="480" cy="185" r="60" fill="#ffffff" />
            <image href="/assets/paisape-icon.svg" x="454" y="138" width="52" height="52" />
            <text x="480" y="206" text-anchor="middle" font-size="14" font-weight="800" fill="#0f172a">Paisape</text>
            <text x="480" y="222" text-anchor="middle" font-size="10.5" font-weight="700" fill="#0891b2">ORCHESTRATOR</text>

            <!-- Top-right card: Live Analytics -->
            <rect x="678" y="28" width="248" height="88" rx="16" fill="#fff" stroke="#e2e8f0" stroke-width="1.5" />
            <text x="696" y="54" font-size="12" font-weight="700" fill="#0f172a">Unified Settlement View</text>
            <text x="696" y="76" font-size="11" fill="#64748b">Single ledger &bull; Auto recon</text>
            <rect x="696" y="88" width="140" height="8" rx="4" fill="#e0f2fe" />
            <rect x="696" y="88" width="112" height="8" rx="4" fill="#0891b2" />
            <text x="848" y="96" font-size="10.5" font-weight="700" fill="#0f172a">T+1</text>

            <!-- PayU Node -->
            <rect x="700" y="128" width="226" height="54" rx="14" fill="#fff" stroke="#a7f3d0" stroke-width="1.5" />
            <text x="720" y="159" font-size="13.5" font-weight="800" fill="#0f172a">PayU</text>
            <rect x="822" y="143" width="88" height="24" rx="12" fill="#d1fae5" />
            <text x="866" y="159" text-anchor="middle" font-size="10.5" font-weight="700" fill="#047857">Active Route</text>

            <!-- Easebuzz Node -->
            <rect id="ezRect" x="700" y="196" width="226" height="54" rx="14" fill="#fff" stroke="#99f6e4" stroke-width="1.5" />
            <text x="720" y="227" font-size="13.5" font-weight="800" fill="#0f172a">Easebuzz</text>
            <rect id="ezBg" x="816" y="211" width="94" height="24" rx="12" fill="#ccfbf1" />
            <text id="ezTxt" x="863" y="227" text-anchor="middle" font-size="10.5" font-weight="700" fill="#0f766e">Primary Route</text>

            <!-- Zaakpay Node -->
            <rect id="zkRect" x="700" y="264" width="226" height="54" rx="14" fill="#fff" stroke="#fde68a" stroke-width="1.5" />
            <text x="720" y="295" font-size="13.5" font-weight="800" fill="#0f172a">Zaakpay</text>
            <rect id="zkBg" x="816" y="279" width="94" height="24" rx="12" fill="#fef3c7" />
            <text id="zkTxt" x="863" y="295" text-anchor="middle" font-size="10.5" font-weight="700" fill="#b45309">Auto Failover</text>
          </svg>
        </div>
      </div>
    </section>

    <!-- Trust & KPI Strip -->
    <section class="kpi-band">
      <div class="wrap">
        <div class="partner-strip">
          <span class="partner-tag">Integrated Rails &amp; Partners</span>
          <img src="/assets/payu-logo.svg" alt="PayU" />
          <img src="/assets/easebuzz-logo.svg" alt="Easebuzz" />
          <img src="/assets/zaakpay-logo.svg" alt="Zaakpay" />
          <span class="partner-tag">ISO 9001:2015 &bull; ISO 27001:2022 &bull; DPIIT DIPP282292</span>
        </div>
        <div class="kpi-grid">
          <div class="kpi-item"><div class="kpi-num">99.9%</div><div class="kpi-lbl">Target Platform Availability</div></div>
          <div class="kpi-item"><div class="kpi-num">&lt;80ms</div><div class="kpi-lbl">Routing Decision Layer</div></div>
          <div class="kpi-item"><div class="kpi-num">24&times;7</div><div class="kpi-lbl">IMPS, NEFT &amp; UPI Payout Rails</div></div>
          <div class="kpi-item"><div class="kpi-num">100%</div><div class="kpi-lbl">In-Country Data Localization</div></div>
        </div>
      </div>
    </section>

    <!-- Problem Grid -->
    <section class="sec" style="padding-top:20px">
      <div class="wrap problem-grid">
        <div>
          <span class="sec-eyebrow">The Bottleneck</span>
          <h2 class="sec-h2">Your payments are working. Your setup is holding you back.</h2>
          <p style="font-size:15.5px;line-height:1.65">Relying on a single gateway means every peak-hour bank slowdown turns into lost sales and manual reconciliation work.</p>
          <a href="#contact" class="btn btn-teal" style="margin-top:16px">Fix your routing &rsaquo;</a>
        </div>
        <div class="prob-cards">
          <div class="p-card"><div class="p-icon">01</div><h3>Single Gateway Risk</h3><p>One outage or policy hold can pause your entire online checkout.</p></div>
          <div class="p-card"><div class="p-icon">02</div><h3>Failed Peak Payments</h3><p>Evening rushes expose slow issuer banks and dropped transactions.</p></div>
          <div class="p-card"><div class="p-icon">03</div><h3>Scattered Dashboards</h3><p>Multiple providers mean separate settlements, logs, and webhooks.</p></div>
          <div class="p-card"><div class="p-icon">04</div><h3>Manual Reconciliation</h3><p>Matching UTRs, order IDs, and refunds in spreadsheets wastes hours.</p></div>
        </div>
      </div>
    </section>

    <!-- Deep Teal Concentric Radar: Why Us -->
    <section class="sec" id="why">
      <div class="wrap">
        <div class="teal-panel">
          <div style="text-align:center;position:relative;z-index:1;margin-bottom:36px">
            <h2 style="color:#fff;font-size:clamp(28px,3.2vw,38px);margin:0">Everything You Need in One Stack</h2>
          </div>
          <div class="radar-grid">
            <div class="radar-col">
              <div class="radar-item"><small>01 &bull; COLLECT</small><strong>Payment Gateway</strong><span>UPI Intent, Dynamic QR, cards, and netbanking.</span></div>
              <div class="radar-item"><small>02 &bull; ORCHESTRATE</small><strong>Smart Routing</strong><span>Automatic multi-acquirer failover in milliseconds.</span></div>
              <div class="radar-item"><small>03 &bull; CHECKOUT</small><strong>Fast Conversions</strong><span>Device-aware UPI on mobile and QR on desktop.</span></div>
            </div>
            <div class="radar-center">
              <img src="/assets/paisape-icon.svg" alt="Paisape" />
              <strong>Why Paisape</strong>
              <span>Unified Rails</span>
            </div>
            <div class="radar-col">
              <div class="radar-item"><small>04 &bull; PAYOUT</small><strong>Instant Disbursements</strong><span>24&times;7 vendor, salary &amp; refund payouts via API.</span></div>
              <div class="radar-item"><small>05 &bull; RECONCILE</small><strong>Auto Settlement Match</strong><span>One view of transactions, payouts &amp; refunds.</span></div>
              <div class="radar-item"><small>06 &bull; VERIFY</small><strong>Onboarding &amp; KYC</strong><span>Penny drop checks &amp; RBI-aligned merchant flows.</span></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Bento Grid -->
    <section class="sec">
      <div class="wrap">
        <div style="text-align:center;max-width:620px;margin:0 auto 36px">
          <span class="sec-eyebrow">Performance &amp; Control</span>
          <h2 class="sec-h2">Payments that perform. Operations that scale.</h2>
        </div>
        <div class="bento">
          <div class="b-card">
            <div>
              <h3>More Control Over Every Route</h3>
              <p>Decide which acquirer handles UPI, cards, or high-value tickets using simple rules — no code deploys needed.</p>
            </div>
            <div class="mini-flow" style="flex-direction:column;align-items:stretch;gap:10px">
              <div style="display:flex;justify-content:space-between"><span>UPI Intent</span><span class="pill-chip ok">OPTIMIZED ROUTE</span></div>
              <div style="display:flex;justify-content:space-between"><span>Cards &amp; EMI</span><span class="pill-chip">Smart Split</span></div>
              <div style="display:flex;justify-content:space-between"><span>Netbanking</span><span class="pill-chip">Auto Fallback</span></div>
            </div>
          </div>
          <div class="bento-right">
            <div class="b-card">
              <h3>Higher Payment Success</h3>
              <p>Recover soft timeouts automatically before the customer abandons checkout.</p>
              <div class="mini-flow">
                <span class="pill-chip">Incoming Attempt</span>
                <span>&rarr;</span>
                <span class="pill-chip">Smart Retry</span>
                <span>&rarr;</span>
                <span class="pill-chip ok">Payment Captured</span>
              </div>
            </div>
            <div class="b-card">
              <h3>Faster &amp; Cleaner Reconciliation</h3>
              <p>Unify transactions, settlements, and refunds from every rail into one clear ledger.</p>
              <div class="mini-flow">
                <span>Transactions + Settlements + Refunds</span>
                <span>&rarr;</span>
                <span class="pill-chip ok">Reconciled in One Place</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Product Showcase Panels -->
    <section class="sec" id="solutions" style="background:#f8fcff;border-top:1px solid var(--line);border-bottom:1px solid var(--line)">
      <div class="wrap">
        <div style="text-align:center;max-width:640px;margin:0 auto">
          <span class="sec-eyebrow">Product Suite</span>
          <h2 class="sec-h2">Everything You Need to Power Payments.</h2>
        </div>

        <div class="showcase-row">
          <div class="sc-visual">
            <div class="mock-win">
              <div class="mock-bar"><span>Paisape Merchant Dashboard</span><span style="color:#059669">&bull; Live</span></div>
              <div class="mock-kpis">
                <div class="mk"><small>Collections</small><strong>&#8377;24.18L</strong></div>
                <div class="mk"><small>Success Rate</small><strong style="color:#059669">99.2%</strong></div>
                <div class="mk"><small>Active Rails</small><strong>3 Rails</strong></div>
              </div>
              <div class="mock-row"><span>Vendor Payout #8841</span><strong style="color:#059669">Settled</strong></div>
              <div class="mock-row"><span>Dynamic QR #9920</span><strong style="color:#059669">Captured</strong></div>
              <div class="mock-row"><span>AutoPay Mandate</span><strong style="color:#0891b2">Verified</strong></div>
            </div>
            <div class="sc-pills">
              <span class="glass-pill">PayU Integrated</span>
              <span class="glass-pill">Easebuzz Integrated</span>
              <span class="glass-pill">Zaakpay Integrated</span>
            </div>
          </div>
          <div class="sc-copy">
            <span class="sec-eyebrow">Collect &amp; Manage</span>
            <h3>Payment Gateway &amp; Smart Checkout</h3>
            <p>Go live with UPI, cards, netbanking, and dynamic QR in days — built for startups, MSMEs, and high-growth online platforms.</p>
            <a href="/payment-gateway" class="btn btn-teal">Explore Payment Gateway &rsaquo;</a>
          </div>
        </div>

        <div class="showcase-row flip">
          <div class="sc-visual">
            <div class="mock-win">
              <div class="mock-bar"><span>Instant Payout API</span><span style="color:#0891b2">24&times;7 Rails</span></div>
              <div class="mock-row"><span><strong>IMPS</strong> &bull; Instant bank payout</span><strong>Up to &#8377;5L</strong></div>
              <div class="mock-row"><span><strong>UPI</strong> &bull; Individual transfer</span><strong>Up to &#8377;1L</strong></div>
              <div class="mock-row"><span><strong>NEFT / RTGS</strong> &bull; Bulk vendor batch</span><strong>24&times;7</strong></div>
              <div class="mock-row"><span><strong>Penny Drop</strong> &bull; Account verify</span><strong style="color:#059669">Enabled</strong></div>
            </div>
            <div class="sc-pills">
              <span class="glass-pill">Bulk Payouts</span>
              <span class="glass-pill">Connected Banking</span>
              <span class="glass-pill">Auto Reconciliation</span>
            </div>
          </div>
          <div class="sc-copy">
            <span class="sec-eyebrow">Pay &amp; Verify</span>
            <h3>Instant Payouts &amp; Connected Banking</h3>
            <p>Automate vendor payments, salaries, refunds, and beneficiary verification through one clean REST API and dashboard.</p>
            <a href="/payout" class="btn btn-teal">Explore Payout API &rsaquo;</a>
          </div>
        </div>
      </div>
    </section>

    <!-- Industries 1-4 Glassmorphic Banner -->
    <section class="sec">
      <div class="wrap">
        <div class="teal-panel">
          <div style="text-align:center;position:relative;z-index:1">
            <h2 style="color:#fff;font-size:clamp(26px,3vw,36px);margin:0">Built for Businesses That Move Money</h2>
          </div>
          <div class="ind-grid">
            <div class="ind-card"><div class="ind-num">1</div><h3>Startups &amp; MSMEs</h3><p>Fast onboarding, clean docs, and zero-stress UPI &amp; card collections.</p></div>
            <div class="ind-card"><div class="ind-num">2</div><h3>E-Commerce &amp; D2C</h3><p>Higher checkout conversion with device-aware UPI and smart retries.</p></div>
            <div class="ind-card"><div class="ind-num">3</div><h3>Fintechs &amp; Platforms</h3><p>Orchestration, payouts, BBPS, AePS, and automated reconciliation.</p></div>
            <div class="ind-card"><div class="ind-num">4</div><h3>Banks &amp; Enterprises</h3><p>Active-active UPI switch, connected banking, and custom integrations.</p></div>
          </div>
        </div>
      </div>
    </section>

    <!-- Latest Blog Posts -->
    <section class="sec" id="blog" style="padding-top:10px">
      <div class="wrap">
        <div style="display:flex;justify-content:space-between;align-items:end;flex-wrap:wrap;gap:12px;margin-bottom:28px">
          <div>
            <span class="sec-eyebrow">Insights</span>
            <h2 class="sec-h2" style="margin-bottom:0">Latest from our Blog</h2>
          </div>
          <a href="/blog" class="btn btn-outline">View all articles &rarr;</a>
        </div>
        <div class="blog-grid">
          <article class="blog-card">
            <a href="/blog/upi-record-824-million-payments-a-day"><img src="/assets/blog/2026-12-28-upi-record-824-million-daily.jpg" alt="UPI record 824 million daily payments" loading="lazy" /></a>
            <div class="blog-body">
              <div class="blog-meta">UPI &bull; Payment Gateway</div>
              <a href="/blog/upi-record-824-million-payments-a-day"><h3>UPI Hits a Record 824 Million Payments a Day</h3></a>
              <p>What the November 2026 NPCI numbers mean for success rates and peak-hour routing.</p>
              <div class="blog-foot"><span>28 Dec 2026</span><a href="/blog/upi-record-824-million-payments-a-day">Read &rarr;</a></div>
            </div>
          </article>
          <article class="blog-card">
            <a href="/blog/upi-fraud-fy27-1701-crore"><img src="/assets/blog/2026-12-27-upi-fraud-fy27.jpg" alt="UPI fraud FY27 ₹1,701 crore" loading="lazy" /></a>
            <div class="blog-body">
              <div class="blog-meta">Security &bull; UPI Fraud</div>
              <a href="/blog/upi-fraud-fy27-1701-crore"><h3>UPI Fraud Hits &#8377;1,701 Crore in 8 Months of FY27</h3></a>
              <p>What government data shows and practical habits to keep payments safe.</p>
              <div class="blog-foot"><span>27 Dec 2026</span><a href="/blog/upi-fraud-fy27-1701-crore">Read &rarr;</a></div>
            </div>
          </article>
          <article class="blog-card">
            <a href="/blog/upi-market-share-cap-payment-orchestration"><img src="/assets/blog/2026-12-24-upi-market-share-cap-payment-orchestration.jpg" alt="UPI 30% market share cap" loading="lazy" /></a>
            <div class="blog-body">
              <div class="blog-meta">UPI &bull; Orchestration</div>
              <a href="/blog/upi-market-share-cap-payment-orchestration"><h3>UPI&rsquo;s 30% Cap Due Dec 31: Why Orchestration Matters</h3></a>
              <p>Why single-provider setups carry risk and how multi-acquirer routing helps.</p>
              <div class="blog-foot"><span>24 Dec 2026</span><a href="/blog/upi-market-share-cap-payment-orchestration">Read &rarr;</a></div>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- Free Tools -->
    <section class="sec" id="tools" style="padding-top:8px">
      <div class="wrap" style="text-align:center">
        <span class="sec-eyebrow">Free Merchant Utilities</span>
        <div class="tools-strip">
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

    <!-- FAQ Accordion -->
    <section class="sec" style="background:#f8fcff;border-top:1px solid var(--line);border-bottom:1px solid var(--line)">
      <div class="wrap faq-grid">
        <div>
          <span class="sec-eyebrow">FAQ</span>
          <h2 class="sec-h2">Got questions? We&rsquo;ve got answers.</h2>
          <p style="font-size:15px;line-height:1.6">Everything new businesses and tech teams ask before going live on Paisape.</p>
        </div>
        <div class="faq-list">
          <div class="faq-item open">
            <button type="button" class="faq-q"><span><span class="num">01</span>What is Paisape Payment Orchestrator?</span><span>&minus;</span></button>
            <div class="faq-a">A single layer connecting multiple payment gateways and acquirers (including PayU, Easebuzz, and Zaakpay) with smart routing and automatic failover.</div>
          </div>
          <div class="faq-item">
            <button type="button" class="faq-q"><span><span class="num">02</span>Can small businesses or startups without GST sign up?</span><span>+</span></button>
            <div class="faq-a">Yes, eligible small merchants under the applicable turnover threshold can onboard through the simplified small-merchant route. See our guide on payment gateway without GST.</div>
          </div>
          <div class="faq-item">
            <button type="button" class="faq-q"><span><span class="num">03</span>Which payout rails do you support?</span><span>+</span></button>
            <div class="faq-a">IMPS (up to &#8377;5 lakh per transaction), UPI transfers to individuals (up to &#8377;1 lakh), NEFT, and RTGS — 24&times;7 with webhook updates.</div>
          </div>
          <div class="faq-item">
            <button type="button" class="faq-q"><span><span class="num">04</span>How do I get started?</span><span>+</span></button>
            <div class="faq-a">Click Sign Up to create your portal account or fill out the contact form below and our team will reach out within one business day.</div>
          </div>
        </div>
      </div>
    </section>

    <!-- Contact Us Form -->
    <section class="sec" id="contact">
      <div class="wrap contact-grid">
        <div>
          <span class="sec-eyebrow">Contact Sales</span>
          <h2 class="sec-h2">Ready to talk? Send us your requirement.</h2>
          <p style="font-size:15px;line-height:1.65">Our team responds within one business day for onboarding, API integration, and custom routing.</p>
          <p style="font-size:14px;margin-top:18px"><strong>Email:</strong> <a href="mailto:info@paisape.in" style="color:var(--teal-a)">info@paisape.in</a><br /><strong>Phone:</strong> <a href="tel:02268833223" style="color:var(--teal-a)">022 68833223</a></p>
        </div>
        <form id="v2ContactForm" class="c-form" action="/contact_us.php" method="POST">
          <input type="text" name="fax" style="display:none" tabindex="-1" autocomplete="off" />
          <div id="v2FormMsg" class="form-msg"></div>
          <div class="fg">
            <div class="field"><label for="v2name">Full Name *</label><input id="v2name" name="name" required placeholder="Your name" /></div>
            <div class="field"><label for="v2email">Business Email *</label><input id="v2email" name="email" type="email" required placeholder="you@company.com" /></div>
          </div>
          <div class="fg">
            <div class="field"><label for="v2phone">Mobile Number *</label><input id="v2phone" name="phone" required placeholder="10-digit mobile" /></div>
            <div class="field"><label for="v2company">Company</label><input id="v2company" name="company" placeholder="Your business" /></div>
          </div>
          <div class="field"><label for="v2msg">Message *</label><textarea id="v2msg" name="message" rows="3" required placeholder="Tell us what you need..."></textarea></div>
          <div class="cf-turnstile" data-sitekey="0x4AAAAAAEK5xfziz4tzXcoo" data-action="turnstile-spin-v2" style="margin:10px 0"></div>
          <button id="v2Submit" type="submit" class="btn btn-teal" style="width:100%;padding:12px">Send Inquiry &rsaquo;</button>
        </form>
      </div>
    </section>

    <!-- Bottom Deep-Teal CTA Banner -->
    <section class="sec" style="padding-top:8px">
      <div class="wrap">
        <div class="teal-panel cta-box">
          <h2>Ready to Build a Better Payment Infrastructure?</h2>
          <p>Unify collections, payouts, smart routing, and reconciliation on Paisape.</p>
          <a href="https://portal.paisape.in/signup" class="btn btn-white">Create Free Account &rsaquo;</a>
        </div>
      </div>
    </section>
  </main>

  <!-- Full Dark Footer -->
  <footer class="v2-foot">
    <div class="wrap">
      <div class="foot-grid">
        <div>
          <img src="/assets/logo-white.svg" alt="Paisape" class="foot-logo" />
          <p class="foot-desc">Payments. Everytime. Everywhere. Payment gateway, instant payouts, connected banking, and orchestration for Indian businesses.</p>
          <div class="partner-row">
            <a href="https://pmny.in/er1smJcqj6z5" target="_blank" rel="noopener" class="partner-chip"><img src="/assets/payu-logo.svg" alt="PayU" /></a>
            <a href="https://easebuzz.in/merchant/signup/Paisape1BU" target="_blank" rel="noopener" class="partner-chip"><img src="/assets/easebuzz-logo.svg" alt="Easebuzz" /></a>
            <span class="partner-chip"><img src="/assets/zaakpay-logo.svg" alt="Zaakpay" /></span>
          </div>
          <a href="https://g.page/r/CQtkbB5VM2iYEBM/review" target="_blank" rel="noopener" class="qr-card">
            <img src="/assets/google-review-qr.png" alt="Scan to review Paisape on Google" loading="lazy" />
            <div><strong>Review us on Google &#9733;&#9733;&#9733;&#9733;&#9733;</strong><span>Scan QR or tap to review &rarr;</span></div>
          </a>
        </div>
        <div>
          <h3 class="foot-h">Company</h3>
          <ul class="foot-list">
            <li><a href="/about-us">About Us</a></li>
            <li><a href="/blog">Blog</a></li>
            <li><a href="/contact">Contact Us</a></li>
            <li><a href="https://portal.paisape.in/login">Login</a></li>
            <li><a href="https://portal.paisape.in/signup">Sign Up</a></li>
          </ul>
        </div>
        <div>
          <h3 class="foot-h">Legal &amp; Certs</h3>
          <ul class="foot-list">
            <li><a href="/privacy">Privacy Policy</a></li>
            <li><a href="/refund-policy">Refund Policy</a></li>
            <li><a href="/terms-and-conditions">Terms &amp; Conditions</a></li>
            <li><a href="https://www.iafcertsearch.org/certification/RC4pwKgEYuifFY9MQAMuaxjM" target="_blank" rel="noopener">ISO 9001:2015 QMS</a></li>
            <li><a href="https://www.iafcertsearch.org/certification/EMahmahDvCLJcoeJoGLB1BaY" target="_blank" rel="noopener">ISO 27001:2022 ISMS</a></li>
            <li><a href="/assets/startup-india-certificate.pdf" target="_blank" rel="noopener">DPIIT Startup India</a></li>
            <li><a href="/assets/pci-dss-certificate.pdf" target="_blank" rel="noopener">PCI-DSS v4.0.1 (EU Cert)</a></li>
          </ul>
        </div>
        <div>
          <h3 class="foot-h">Free Tools</h3>
          <ul class="foot-list">
            <li><a href="/upi-qr-generator">UPI QR Generator</a></li>
            <li><a href="/card-bin-lookup">Card BIN Lookup</a></li>
            <li><a href="/ifsc-finder">IFSC Code Finder</a></li>
            <li><a href="/hsn-sac-finder">HSN &amp; SAC Finder</a></li>
            <li><a href="/gst-invoice-generator">GST Invoice Generator</a></li>
            <li><a href="/mcc-finder">MCC Code Finder</a></li>
            <li><a href="/excel-reconciliation-tool">Excel Reconciliation</a></li>
          </ul>
        </div>
        <div>
          <h3 class="foot-h">Solutions</h3>
          <ul class="foot-list">
            <li><a href="/payment-orchestrator">Payment Orchestrator</a></li>
            <li><a href="/payout">Instant Payouts</a></li>
            <li><a href="/connected-banking">Connected Banking</a></li>
            <li><a href="/payment-gateway">Payment Gateway</a></li>
            <li><a href="/upi-switch">UPI Switch</a></li>
            <li><a href="/neobanking">Issuing Solution</a></li>
            <li><a href="/qr-code-solution">Merchant Acquiring</a></li>
          </ul>
        </div>
      </div>
    </div>
    <div class="foot-bottom">
      <div class="wrap foot-bottom-inner">
        <div><strong style="color:#fff">Paisape Techfin Private Limited</strong> &bull; 409, Fortune Emporio, Mira Road East, Mumbai, Maharashtra 401107</div>
        <div><a href="mailto:info@paisape.in">info@paisape.in</a> &bull; <a href="tel:02268833223">022 68833223</a> &bull; &copy; 2026</div>
      </div>
    </div>
  </footer>

  <script>
    (function () {
      // Failover toggle
      const stage = document.getElementById('heroStage');
      const btn = document.getElementById('failoverBtn');
      const ezBg = document.getElementById('ezBg');
      const ezTxt = document.getElementById('ezTxt');
      const zkBg = document.getElementById('zkBg');
      const zkTxt = document.getElementById('zkTxt');
      let fail = false;
      btn.addEventListener('click', () => {
        fail = !fail;
        stage.classList.toggle('is-failover', fail);
        btn.classList.toggle('active', fail);
        if (fail) {
          btn.textContent = 'Restore Primary';
          ezBg.setAttribute('fill', '#fee2e2'); ezTxt.setAttribute('fill', '#b91c1c'); ezTxt.textContent = 'Degraded';
          zkBg.setAttribute('fill', '#ccfbf1'); zkTxt.setAttribute('fill', '#0f766e'); zkTxt.textContent = 'Taking Traffic';
        } else {
          btn.textContent = 'Simulate Failover';
          ezBg.setAttribute('fill', '#ccfbf1'); ezTxt.setAttribute('fill', '#0f766e'); ezTxt.textContent = 'Primary Route';
          zkBg.setAttribute('fill', '#fef3c7'); zkTxt.setAttribute('fill', '#b45309'); zkTxt.textContent = 'Auto Failover';
        }
      });

      // FAQ accordion
      document.querySelectorAll('.faq-item').forEach((item) => {
        item.querySelector('.faq-q').addEventListener('click', () => {
          const wasOpen = item.classList.contains('open');
          document.querySelectorAll('.faq-item').forEach((i) => {
            i.classList.remove('open');
            i.querySelector('.faq-q > span:last-child').textContent = '+';
          });
          if (!wasOpen) {
            item.classList.add('open');
            item.querySelector('.faq-q > span:last-child').textContent = '−';
          }
        });
      });

      // Contact form
      const form = document.getElementById('v2ContactForm');
      const msg = document.getElementById('v2FormMsg');
      const sub = document.getElementById('v2Submit');
      form.addEventListener('submit', async (e) => {
        e.preventDefault();
        msg.className = 'form-msg';
        sub.disabled = true; sub.textContent = 'Sending...';
        try {
          const res = await fetch('/contact_us.php', { method: 'POST', body: new FormData(form) });
          const data = await res.json();
          if (res.ok && data.status === 'success') {
            msg.textContent = data.message || 'Thank you! We will connect shortly.';
            msg.className = 'form-msg ok';
            form.reset();
          } else {
            msg.textContent = data.message || 'Unable to send right now.';
            msg.className = 'form-msg err';
          }
        } catch {
          msg.textContent = 'Network error. Please try again.';
          msg.className = 'form-msg err';
        } finally {
          if (window.turnstile) { try { window.turnstile.reset(); } catch {} }
          sub.disabled = false; sub.innerHTML = 'Send Inquiry &rsaquo;';
        }
      });
    })();
  </script>
</body>
</html>
