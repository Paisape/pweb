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
  return !!(env && env.TEXTZIMAIL_API_KEY);
}

// Sends transactional email via Textzi Mail API v1.
export async function sendMail(env, { to, subject, html, text }) {
  if (!env || !env.TEXTZIMAIL_API_KEY) return false;
  const recipients = Array.isArray(to) ? to : [to];

  const res = await fetch('https://textzimail.com/api/v1/send', {
    method: 'POST',
    headers: {
      'Authorization': `Bearer ${env.TEXTZIMAIL_API_KEY}`,
      'Content-Type': 'application/json'
    },
    body: JSON.stringify({
      from: env.TEXTZIMAIL_FROM || 'noreply@mail.paisape.in',
      to: recipients,
      subject: String(subject || '').slice(0, 500),
      text: text || '',
      html
    })
  }).catch(() => null);

  return !!(res && res.ok);
}
