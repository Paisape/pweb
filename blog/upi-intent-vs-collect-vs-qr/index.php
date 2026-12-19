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
  <link rel="canonical" href="https://paisape.in/blog/upi-intent-vs-collect-vs-qr">
  <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1">
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>UPI Intent vs Collect vs QR: Which to Use in 2026</title>
  <meta name="description" content="NPCI ended P2P collect requests on 1 Oct 2025. Here's how UPI intent, collect and QR differ for merchants, and which to use at checkout." />
  <meta property="og:type" content="article" />
  <meta property="og:title" content="UPI intent, collect or QR: which one should your checkout use?" />
  <meta property="og:description" content="NPCI ended P2P collect requests on 1 Oct 2025. Here's how UPI intent, collect and QR differ for merchants, and which to use at checkout." />
  <meta property="og:image" content="https://paisape.in/assets/blog/blog_dynamic_qr_engine_handwritten.jpg" />
  <meta property="og:url" content="https://paisape.in/blog/upi-intent-vs-collect-vs-qr" />
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="UPI intent, collect or QR: which one should your checkout use?" />
  <meta name="twitter:description" content="NPCI ended P2P collect requests on 1 Oct 2025. Here's how UPI intent, collect and QR differ for merchants, and which to use at checkout." />
  <meta name="twitter:image" content="https://paisape.in/assets/blog/blog_dynamic_qr_engine_handwritten.jpg" />

  <link rel="icon" type="image/svg+xml" href="/assets/paisape-icon.svg" />
  <link rel="icon" type="image/png" sizes="32x32" href="/assets/favicon-32x32.png" />
  <link rel="shortcut icon" href="/favicon.ico" />
  <link rel="apple-touch-icon" sizes="180x180" href="/assets/apple-touch-icon.png" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="/css/site.css" />
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "Article",
      "headline": "UPI intent, collect or QR: which one should your checkout use?",
      "description": "NPCI ended P2P collect requests on 1 Oct 2025. Here's how UPI intent, collect and QR differ for merchants, and which to use at checkout.",
      "image": [
        "https://paisape.in/assets/blog/blog_dynamic_qr_engine_handwritten.jpg"
      ],
      "datePublished": "2026-12-19",
      "dateModified": "2026-12-19",
      "inLanguage": "en-IN",
      "mainEntityOfPage": {
        "@type": "WebPage",
        "@id": "https://paisape.in/blog/upi-intent-vs-collect-vs-qr"
      },
      "author": {
        "@type": "Organization",
        "name": "Paisape Engineering",
        "url": "https://paisape.in/about-us"
      },
      "publisher": {
        "@type": "Organization",
        "name": "Paisape Techfin Private Limited",
        "url": "https://paisape.in",
        "logo": {
          "@type": "ImageObject",
          "url": "https://paisape.in/assets/paisape-logo.png"
        }
      }
    },
    {
      "@type": "FAQPage",
      "mainEntity": [
        {
          "@type": "Question",
          "name": "Is UPI collect banned?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Only person-to-person collect requests, from 1 October 2025, under NPCI circular NPCI/UPI/OC/220/2025-26. Collect requests from verified merchants were reported to continue, but ask your payment provider whether your account still supports them."
          }
        },
        {
          "@type": "Question",
          "name": "Why does intent usually complete more payments than collect?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "The customer never leaves your flow to type a UPI ID or hunt for a notification, so there are fewer points to drop off. Check it on your own checkout by comparing success rates for each flow."
          }
        },
        {
          "@type": "Question",
          "name": "Can I use UPI intent on a desktop website?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "No, because laptops and desktops have no UPI app. Show a dynamic QR that the customer scans with their phone, with collect as a backup."
          }
        }
      ]
    }
  ]
}
</script>
</head>
<body class="bg-[#F8FCFF] text-body antialiased">
<?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/header.php'; ?>

<main id="main" class="relative overflow-hidden bg-gradient-to-b from-[#EAF4FD] via-[#F4FAFE] to-white pt-28 pb-20">
  <div class="pointer-events-none absolute -right-40 -top-40 h-[520px] w-[520px] rounded-full bg-brand/10 blur-3xl"></div>
  <div class="pointer-events-none absolute -left-32 top-40 h-[380px] w-[380px] rounded-full bg-brand/[0.07] blur-3xl"></div>

  <article class="mx-auto max-w-3xl px-5 relative z-10">
    <header class="mb-8 text-left">
      <div class="flex flex-wrap items-center gap-3 mb-4">
        <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-brand/10 text-brand">UPI • Checkout Flows</span>
        <span class="text-xs text-slate-500 font-medium">5 min read &bull; 19 December 2026</span>
      </div>
      <h1 class="font-display text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-ink tracking-tight leading-[1.15] mb-5">
        UPI intent, collect or QR: which one should your checkout use?
      </h1>
      <p class="text-[17px] text-ink2 leading-relaxed font-normal">
        NPCI ended P2P collect requests on 1 Oct 2025. Here's how UPI intent, collect and QR differ for merchants, and which to use at checkout.
      </p>
    </header>

    <div class="space-y-6 text-[16.5px] leading-[1.82] text-body">
      
      <p>If you accept UPI online, your checkout uses one of three flows: intent, collect or QR. All three end the same way, with the customer entering a UPI PIN. They get there differently, though, and that difference decides how many customers actually finish paying.</p>
      <h2 class="font-display text-2xl font-bold text-ink pt-4">What changed in 2025</h2>
      <p>NPCI told banks and UPI apps to stop person-to-person (P2P) collect requests from 1 October 2025, in circular NPCI/UPI/OC/220/2025-26 dated 29 July 2025. Fraudsters had been sending collect requests that looked like incoming money, and people approved them without reading. Collect requests from verified merchants were not part of that ban, as reported at the time. Still, the direction is clear: UPI is moving toward flows where the customer starts the payment, not the other side.</p>
      <h2 class="font-display text-2xl font-bold text-ink pt-4">Intent: best on mobile</h2>
      <p>With intent, your checkout opens the customer&rsquo;s UPI app (Google Pay, PhonePe, Paytm, BHIM and so on) with the payee, amount and order reference already filled in. The customer checks the details, enters the PIN and lands back on your page.</p>
      <p>Under the hood it is a deep link carrying your UPI ID, business name, amount and a transaction reference. Nothing to type means fewer mistakes. The catch: it only works where a UPI app is installed, so it is useless on a laptop.</p>
      <h2 class="font-display text-2xl font-bold text-ink pt-4">Collect: works anywhere, asks more of the customer</h2>
      <p>With collect, the customer types their UPI ID on your page. Your payment provider sends a request to that ID, and the customer has to open their UPI app, find the request and approve it.</p>
      <p>It works on desktop, which is its main strength. Every extra step is a chance to drop off, though: a typo in the UPI ID, a notification that never shows up, or a customer who gets distracted and lets the request expire. If you still offer collect, treat it as the fallback, not the default.</p>
      <h2 class="font-display text-2xl font-bold text-ink pt-4">QR: static for shops, dynamic for orders</h2>
      <p>A static QR carries only your UPI ID, and the customer types the amount. It suits a shop counter. You can make one for free with the <a href="/upi-qr-generator" class="text-brand font-semibold hover:underline">Paisape UPI QR generator</a>.</p>
      <p>A dynamic QR is created for each order and carries the exact amount and a unique reference. It works well for desktop checkout, invoices and billing counters. Because each payment carries its own reference, it also makes <a href="/reconciliation-solution" class="text-brand font-semibold hover:underline">reconciliation</a> much easier. We wrote about how dynamic QR engines work in <a href="/blog/merchant-acquiring-dynamic-qr-engine" class="text-brand font-semibold hover:underline">this engineering post</a>.</p>
      <h2 class="font-display text-2xl font-bold text-ink pt-4">Which flow to use where</h2>
      <div class="overflow-x-auto rounded-2xl border border-slate-200 bg-white">
        <table class="w-full text-left text-[14px]">
          <thead class="bg-slate-50 text-ink"><tr><th class="p-3 font-bold">Where the customer pays</th><th class="p-3 font-bold">Use</th><th class="p-3 font-bold">Fallback</th></tr></thead>
          <tbody class="divide-y divide-slate-100">
            <tr><td class="p-3">Mobile app or mobile website</td><td class="p-3">Intent</td><td class="p-3">Collect with UPI ID</td></tr>
            <tr><td class="p-3">Desktop website</td><td class="p-3">Dynamic QR</td><td class="p-3">Collect</td></tr>
            <tr><td class="p-3">Shop counter</td><td class="p-3">Static or dynamic QR, with a <a href="/soundbox" class="text-brand font-semibold hover:underline">soundbox</a></td><td class="p-3">None needed</td></tr>
            <tr><td class="p-3">Invoice or payment link</td><td class="p-3">Link opening intent on mobile &amp; dynamic QR on desktop</td><td class="p-3">Collect</td></tr>
            <tr><td class="p-3">Subscriptions and EMIs</td><td class="p-3"><a href="/blog/npci-autopay-recurring-mandate-switch" class="text-brand font-semibold hover:underline">UPI AutoPay mandate</a></td><td class="p-3">None</td></tr>
          </tbody>
        </table>
      </div>
      <h2 class="font-display text-2xl font-bold text-ink pt-4">What to ask your payment provider</h2>
      <ul class="list-disc pl-6 space-y-2">
        <li>Does the checkout detect the device and show intent on mobile and a QR on desktop by itself?</li>
        <li>Does every payment carry a unique reference that comes back in the webhook, so payments match orders without manual work?</li>
        <li>How are pending payments handled? A payment that shows pending is not a failure. Check its status before you cancel the order. Our post on <a href="/blog/upi-decline-codes" class="text-brand font-semibold hover:underline">UPI decline codes</a> explains which errors are worth a retry.</li>
        <li>Can you see success rates split by flow? That is the only way to know what works for your customers.</li>
      </ul>
      <p>Paisape&rsquo;s <a href="/upi" class="text-brand font-semibold hover:underline">UPI stack</a> and <a href="/payment-gateway" class="text-brand font-semibold hover:underline">payment gateway</a> support UPI intent and dynamic QR from one integration. If you are not sure which flow fits your checkout, <a href="/contact" class="text-brand font-semibold hover:underline">talk to our team</a>.</p>

      <h2 class="font-display text-2xl font-bold text-ink pt-4">Frequently Asked Questions</h2>
      <div class="space-y-5">
        <div>
          <p class="font-semibold text-ink">Is UPI collect banned?</p>
          <p>Only person-to-person collect requests, from 1 October 2025, under NPCI circular NPCI/UPI/OC/220/2025-26. Collect requests from verified merchants were reported to continue, but ask your payment provider whether your account still supports them.</p>
        </div>
        <div>
          <p class="font-semibold text-ink">Why does intent usually complete more payments than collect?</p>
          <p>The customer never leaves your flow to type a UPI ID or hunt for a notification, so there are fewer points to drop off. Check it on your own checkout by comparing success rates for each flow.</p>
        </div>
        <div>
          <p class="font-semibold text-ink">Can I use UPI intent on a desktop website?</p>
          <p>No, because laptops and desktops have no UPI app. Show a dynamic QR that the customer scans with their phone, with collect as a backup.</p>
        </div>
      </div>

      <div class="rounded-2xl border border-slate-200/80 bg-white p-5 text-[14px] leading-relaxed">
        <p class="font-bold text-ink">Sources</p>
        <ul class="mt-2 list-disc pl-5 space-y-1.5">
          <li><a href="https://teamleaseregtech.com/updates/article/45492/npci-issued-a-notification-regarding-the-discontinuation-of-the-servic/" target="_blank" rel="noopener" class="text-brand hover:underline">Summary of NPCI circular NPCI/UPI/OC/220/2025-26 ending P2P collect</a></li>
          <li><a href="https://www.businesstoday.in/personal-finance/banking/story/npci-to-tighten-upi-rules-peer-to-peer-collect-feature-to-end-in-october-489244-2025-08-13" target="_blank" rel="noopener" class="text-brand hover:underline">Business Today on merchant collect continuing (13 Aug 2025)</a></li>
        </ul>
      </div>
    </div>

    <div class="mt-12 pt-8 border-t border-slate-200 flex flex-col sm:flex-row items-center justify-between gap-4">
      <div class="flex items-center gap-3">
        <div class="h-10 w-10 rounded-full bg-brand/10 flex items-center justify-center font-bold text-brand">PE</div>
        <div>
          <div class="text-sm font-bold text-ink">Paisape Engineering</div>
          <div class="text-xs text-slate-500">Payments &amp; Fintech Infrastructure</div>
        </div>
      </div>
      <a href="/blog" class="inline-flex items-center gap-2 text-sm font-bold text-brand hover:underline">&larr; Back to All Articles</a>
    </div>
  </article>
</main>

<?php include_once $_SERVER['DOCUMENT_ROOT'] . '/includes/footer.php'; ?>
<script src="/js/main.js"></script>
</body>
</html>
