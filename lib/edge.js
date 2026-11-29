const ALLOWED_ORIGINS = new Set([
  'https://paisape.in',
  'https://www.paisape.in',
  'https://paisape.pages.dev',
  'http://localhost:8788'
]);

export const EMAIL_RE = /^[^\s@<>"]+@[^\s@<>"]+\.[^\s@<>"]+$/;

export function json(status, message, code = 200) {
  return new Response(JSON.stringify({ status, message }), {
    status: code,
    headers: { 'Content-Type': 'application/json' }
  });
}

export function isAllowedOrigin(request) {
  return ALLOWED_ORIGINS.has(request.headers.get('origin') || '');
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
