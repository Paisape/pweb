<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="robots" content="noindex, follow" />
  <title>404 — Page Not Found | Paisape</title>
  <link rel="icon" type="image/svg+xml" href="/assets/paisape-icon.svg" />
  <link rel="icon" type="image/png" sizes="32x32" href="/assets/favicon-32x32.png" />
  <link rel="shortcut icon" href="/favicon.ico" />
  <link rel="apple-touch-icon" sizes="180x180" href="/assets/apple-touch-icon.png" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@700;800&family=Inter:wght@400;600&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/css/site.css">
</head>
<body class="bg-[#F8FCFF] text-body antialiased">
<?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'; ?>

<main id="main" class="pt-32 pb-24">
  <section class="mx-auto max-w-2xl px-5 text-center">
    <p class="inline-flex items-center gap-2 rounded-full border border-brand/20 bg-white px-4 py-1.5 font-mono text-xs font-bold uppercase tracking-widest text-brand shadow-sm">
      HTTP 404 &bull; Route Not Found
    </p>
    <h1 class="mt-6 font-display text-4xl font-extrabold tracking-tight text-ink sm:text-5xl">
      This page doesn&rsquo;t exist.
    </h1>
    <p class="mt-4 text-base leading-relaxed text-body">
      The link may be outdated or the URL may have been typed incorrectly. Jump back into Paisape&rsquo;s platform below.
    </p>

    <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
      <a href="/" class="rounded-full bg-brand px-6 py-3 text-sm font-bold text-white shadow-lg shadow-brand/25 transition hover:-translate-y-0.5 hover:bg-brandDk">
        Go to Home
      </a>
      <a href="/payment-orchestrator" class="rounded-full border border-slate-200 bg-white px-6 py-3 text-sm font-bold text-ink transition hover:border-brand hover:text-brand">
        Products
      </a>
      <a href="/blog" class="rounded-full border border-slate-200 bg-white px-6 py-3 text-sm font-bold text-ink transition hover:border-brand hover:text-brand">
        Engineering Blog
      </a>
      <a href="/contact" class="rounded-full border border-slate-200 bg-white px-6 py-3 text-sm font-bold text-ink transition hover:border-brand hover:text-brand">
        Contact Us
      </a>
    </div>
  </section>
</main>

<?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
<script src="/js/main.js"></script>
</body>
</html>
