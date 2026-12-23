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

const DEFAULT_ACCESS_TEAM_DOMAIN = 'https://cclxin.cloudflareaccess.com';
let jwksCache = { url: '', keys: [], fetchedAt: 0 };

function base64UrlToBytes(b64u) {
  const pad = '='.repeat((4 - (b64u.length % 4)) % 4);
  const bin = atob((b64u + pad).replace(/-/g, '+').replace(/_/g, '/'));
  const out = new Uint8Array(bin.length);
  for (let i = 0; i < bin.length; i++) out[i] = bin.charCodeAt(i);
  return out;
}

function getCookie(request, name) {
  const cookie = request.headers.get('cookie') || '';
  for (const part of cookie.split(';')) {
    const idx = part.indexOf('=');
    if (idx === -1) continue;
    if (part.slice(0, idx).trim() === name) return decodeURIComponent(part.slice(idx + 1).trim());
  }
  return '';
}

async function getAccessCerts(teamDomain) {
  const url = `${teamDomain}/cdn-cgi/access/certs`;
  const now = Date.now();
  if (jwksCache.url === url && jwksCache.keys.length && now - jwksCache.fetchedAt < 300000) {
    return jwksCache.keys;
  }
  const res = await fetch(url).catch(() => null);
  if (!res || !res.ok) return [];
  const data = await res.json().catch(() => null);
  const keys = Array.isArray(data && data.keys) ? data.keys : [];
  if (keys.length) jwksCache = { url, keys, fetchedAt: now };
  return keys;
}

// Verifies Cloudflare Access JWT (header or CF_Authorization cookie) using RS256 JWKS.
export async function getAccessUser(request, env) {
  if (env && env.DEV_ORIGIN) return 'dev@localhost';

  const token = request.headers.get('Cf-Access-Jwt-Assertion') || getCookie(request, 'CF_Authorization');
  if (token) {
    const parts = token.split('.');
    if (parts.length === 3) {
      try {
        const header = JSON.parse(new TextDecoder().decode(base64UrlToBytes(parts[0])));
        const payload = JSON.parse(new TextDecoder().decode(base64UrlToBytes(parts[1])));
        const teamDomain = (env && env.CF_ACCESS_TEAM_DOMAIN ? env.CF_ACCESS_TEAM_DOMAIN : DEFAULT_ACCESS_TEAM_DOMAIN).replace(/\/+$/, '');
        const nowSec = Math.floor(Date.now() / 1000);
        const expectedAud = env && env.CF_ACCESS_AUD ? env.CF_ACCESS_AUD : '';
        const audOk = !expectedAud || (Array.isArray(payload.aud) ? payload.aud.includes(expectedAud) : payload.aud === expectedAud);

        if (header.alg === 'RS256' && payload.iss === teamDomain && payload.exp > nowSec && audOk) {
          const certs = await getAccessCerts(teamDomain);
          const jwk = certs.find((k) => k.kid === header.kid);
          if (jwk) {
            const key = await crypto.subtle.importKey(
              'jwk',
              jwk,
              { name: 'RSASSA-PKCS1-v1_5', hash: 'SHA-256' },
              false,
              ['verify']
            );
            const sigOk = await crypto.subtle.verify(
              'RSASSA-PKCS1-v1_5',
              key,
              base64UrlToBytes(parts[2]),
              new TextEncoder().encode(`${parts[0]}.${parts[1]}`)
            );
            const email = typeof payload.email === 'string' ? payload.email.toLowerCase() : '';
            if (sigOk && email.endsWith('@paisape.in')) return email;
          }
        }
      } catch {
        // Invalid JWT falls through to fail-closed return null.
      }
    }
  }

  return null;
}
