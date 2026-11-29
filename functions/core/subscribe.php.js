import { json, isAllowedOrigin, escapeHtml, readFields, EMAIL_RE } from '../../lib/edge.js';

export async function onRequestPost(context) {
  try {
    if (!isAllowedOrigin(context.request, context.env)) {
      return json('error', 'Cross-origin request rejected.', 403);
    }

    const { email: rawEmail, source: rawSource } = await readFields(context.request, ['email', 'source']);
    const email = rawEmail.toLowerCase();
    const source = /^[a-z0-9_-]{1,32}$/i.test(rawSource) ? rawSource : 'website';

    if (email.length > 254 || !EMAIL_RE.test(email)) {
      return json('error', 'Please enter a valid email address.', 400);
    }

    const success = json('success', 'Thank you for subscribing! You are on the list.');
    let recorded = false;

    // Durable store: bind a KV namespace named SUBSCRIBERS in Cloudflare Pages settings.
    const store = context.env.SUBSCRIBERS;
    if (store) {
      // Already subscribed: same visitor message, but no rewrite and no notification email.
      const existing = await store.get(email, 'json').catch(() => null);
      if (existing && existing.status === 'active') return success;
      await store.put(email, JSON.stringify({ source, status: 'active', subscribed_at: new Date().toISOString() }));
      recorded = true;
    }

    const resendApiKey = context.env.RESEND_API_KEY;
    if (resendApiKey) {
      const safeEmail = escapeHtml(email);
      const res = await fetch('https://api.resend.com/emails', {
        method: 'POST',
        headers: { 'Authorization': `Bearer ${resendApiKey}`, 'Content-Type': 'application/json' },
        body: JSON.stringify({
          from: 'Paisape Website <notifications@mail.paisape.in>',
          to: ['info@paisape.in'],
          subject: `New Newsletter Subscriber: ${email}`,
          html: `<p>New subscriber joined the newsletter list (source: ${escapeHtml(source)}):</p><p><strong>${safeEmail}</strong></p>`
        })
      }).catch(() => null);
      if (res && res.ok) recorded = true;
    }

    if (!recorded) {
      return json('error', 'Subscription is temporarily unavailable. Please try again later.', 503);
    }

    return success;
  } catch {
    return json('error', 'Subscription failed. Please try again.', 500);
  }
}
