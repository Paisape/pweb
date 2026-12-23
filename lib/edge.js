const ALLOWED_ORIGINS = new Set([
  'https://paisape.in',
  'https://www.paisape.in',
  'https://paisape.pages.dev'
]);

export const EMAIL_RE = /^[^\s@<>"]+@[^\s@<>"]+\.[^\s@<>"]+$/;

export function json(status, message, code = 200) {
  return new Response(JSON.stringify({ status, message }), {
    status: code,
    headers: { 'Content-Type': 'application/json' }
  });
}

// Local dev: set DEV_ORIGIN (e.g. http://localhost:8788) in .dev.vars; never set it in production.
export function isAllowedOrigin(request, env) {
  const origin = request.headers.get('origin') || '';
  return ALLOWED_ORIGINS.has(origin) || (!!env && !!env.DEV_ORIGIN && origin === env.DEV_ORIGIN);
}

export function escapeHtml(str) {
  return String(str || '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');
}

export async function readFields(request, keys) {
  const type = request.headers.get('content-type') || '';
  const src = type.includes('application/json') ? await request.json() : Object.fromEntries(await request.formData());
  const out = {};
  for (const k of keys) {
    const v = src && src[k];
    out[k] = typeof v === 'string' ? v.trim() : '';
  }
  return out;
}

export function hasMailProvider(env) {
  return !!(env && (env.TEXTZIMAIL_API_KEY || env.RESEND_API_KEY));
}

// Sends via Textzi Mail API when TEXTZIMAIL_API_KEY is set, otherwise falls back to Resend.
export async function sendMail(env, { to, subject, html, text, replyTo }) {
  const recipients = Array.isArray(to) ? to : [to];

  if (env.TEXTZIMAIL_API_KEY) {
    const res = await fetch('https://textzimail.com/api/v1/send', {
      method: 'POST',
      headers: {
        'Authorization': `Bearer ${env.TEXTZIMAIL_API_KEY}`,
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({
        from: env.TEXTZIMAIL_FROM || 'onboarding@mail.paisape.in',
        to: recipients,
        subject: String(subject || '').slice(0, 500),
        text: text || '',
        html
      })
    }).catch(() => null);
    if (res && res.ok) return true;
  }

  if (env.RESEND_API_KEY) {
    const payload = {
      from: 'Paisape Website <notifications@mail.paisape.in>',
      to: recipients,
      subject,
      html
    };
    if (replyTo) payload.reply_to = replyTo;
    const res = await fetch('https://api.resend.com/emails', {
      method: 'POST',
      headers: {
        'Authorization': `Bearer ${env.RESEND_API_KEY}`,
        'Content-Type': 'application/json'
      },
      body: JSON.stringify(payload)
    }).catch(() => null);
    if (res && res.ok) return true;
  }

  return false;
}
