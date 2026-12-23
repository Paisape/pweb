import { getAccessUser, escapeHtml, hasMailProvider, sendMail } from '../../lib/edge.js';

const NO_STORE_HEADERS = {
  'Cache-Control': 'no-store, no-cache, must-revalidate',
  'X-Robots-Tag': 'noindex, nofollow'
};

const VALID_STATUSES = new Set(['New', 'Contacted', 'Qualified', 'Closed']);
const VALID_OWNERS = new Set(['', 'rs@paisape.in', 'Chanchal.Zende@paisape.in']);
const RECIPIENTS = ['rs@paisape.in', 'Chanchal.Zende@paisape.in'];

function jsonRes(body, status = 200) {
  return new Response(JSON.stringify(body), {
    status,
    headers: { 'Content-Type': 'application/json', ...NO_STORE_HEADERS }
  });
}

function csvCell(val) {
  let s = String(val ?? '');
  if (/^[=+\-@\t\r]/.test(s)) s = `'${s}`;
  return `"${s.replace(/"/g, '""')}"`;
}

async function listKeys(store, prefix = '', max = 500) {
  const keys = [];
  let cursor;
  do {
    const opts = { limit: 100, cursor };
    if (prefix) opts.prefix = prefix;
    const page = await store.list(opts);
    for (const k of page.keys) keys.push(k.name);
    cursor = page.list_complete ? undefined : page.cursor;
  } while (cursor && keys.length < max);
  return keys;
}

async function getBatchJson(store, keys, batchSize = 25) {
  const out = [];
  for (let i = 0; i < keys.length; i += batchSize) {
    const chunk = keys.slice(i, i + batchSize);
    const vals = await Promise.all(chunk.map((k) => store.get(k, 'json').catch(() => null)));
    for (let j = 0; j < chunk.length; j++) {
      out.push({ key: chunk[j], value: vals[j] });
    }
  }
  return out;
}

function buildLeadEmail(lead) {
  const safeName = escapeHtml(lead.name);
  const safeEmail = escapeHtml(lead.email);
  const safeCompany = escapeHtml(lead.company);
  return {
    to: RECIPIENTS,
    subject: `New Lead: ${lead.name} (${lead.company || 'Paisape Inquirer'})`,
    text: `New Inquiry from Paisape Contact Form\nName: ${lead.name}\nEmail: ${lead.email}\nPhone: ${lead.phone || 'N/A'}\nCompany: ${lead.company || 'N/A'}\nLocation: ${lead.location || 'Unknown'}\n\nMessage:\n${lead.message}`,
    html: `
      <div style="font-family: Arial, sans-serif; max-width: 600px; padding: 20px; border: 1px solid #e2e8f0; border-radius: 8px;">
        <h2 style="color: #0066FF; margin-top: 0;">New Inquiry from Paisape Contact Form</h2>
        <p><strong>Name:</strong> ${safeName}</p>
        <p><strong>Email:</strong> <a href="mailto:${safeEmail}">${safeEmail}</a></p>
        <p><strong>Phone:</strong> ${escapeHtml(lead.phone) || 'N/A'}</p>
        <p><strong>Company:</strong> ${safeCompany || 'N/A'}</p>
        <p><strong>Location:</strong> ${escapeHtml(lead.location) || 'Unknown'}</p>
        <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 20px 0;" />
        <h3 style="color: #0A212D; font-size: 15px;">Message:</h3>
        <p style="background: #f8fafc; padding: 15px; border-radius: 6px; line-height: 1.6;">${escapeHtml(lead.message).replace(/\n/g, '<br/>')}</p>
      </div>
    `
  };
}

export async function onRequestGet(context) {
  const { request, env } = context;
  const user = await getAccessUser(request, env);
  if (!user) return jsonRes({ status: 'error', message: 'Unauthorized.' }, 401);

  const url = new URL(request.url);
  const type = url.searchParams.get('type') === 'subscribers' ? 'subscribers' : 'leads';
  const format = url.searchParams.get('format') || 'json';

  if (type === 'subscribers') {
    const subStore = env.SUBSCRIBERS;
    if (!subStore) return jsonRes({ status: 'error', message: 'No SUBSCRIBERS KV bound.' }, 503);

    const allKeys = await listKeys(subStore, '', 1000);
    const subKeys = allKeys.filter((k) => !k.startsWith('lead:'));
    const entries = await getBatchJson(subStore, subKeys);
    const subscribers = entries.map(({ key, value }) => ({
      email: key,
      source: value && value.source ? value.source : 'website',
      status: value && value.status ? value.status : 'active',
      subscribed_at: value && value.subscribed_at ? value.subscribed_at : ''
    }));
    subscribers.sort((a, b) => String(b.subscribed_at || '').localeCompare(String(a.subscribed_at || '')));

    if (format === 'csv') {
      const rows = [['Email', 'Source', 'Status', 'Subscribed At'].map(csvCell).join(',')];
      for (const s of subscribers) {
        rows.push([s.email, s.source, s.status, s.subscribed_at].map(csvCell).join(','));
      }
      return new Response(rows.join('\r\n'), {
        status: 200,
        headers: {
          'Content-Type': 'text/csv; charset=utf-8',
          'Content-Disposition': `attachment; filename="paisape-subscribers-${new Date().toISOString().slice(0, 10)}.csv"`,
          ...NO_STORE_HEADERS
        }
      });
    }
    return jsonRes({ status: 'success', user, count: subscribers.length, subscribers });
  }

  const store = env.LEADS || env.SUBSCRIBERS;
  if (!store) return jsonRes({ status: 'error', message: 'No KV namespace bound (LEADS or SUBSCRIBERS).' }, 503);

  const keys = await listKeys(store, 'lead:', 500);
  const entries = await getBatchJson(store, keys);
  const leads = [];
  for (const { key, value } of entries) {
    if (value && typeof value === 'object') {
      leads.push({
        id: value.id || key.replace(/^lead:/, ''),
        name: value.name || '',
        email: value.email || '',
        phone: value.phone || '',
        company: value.company || '',
        location: value.location || '',
        message: value.message || '',
        status: VALID_STATUSES.has(value.status) ? value.status : 'New',
        owner: value.owner || '',
        note: value.note || '',
        email_sent: value.email_sent !== false,
        created_at: value.created_at || '',
        updated_at: value.updated_at || '',
        updated_by: value.updated_by || ''
      });
    }
  }
  leads.sort((a, b) => String(b.created_at || '').localeCompare(String(a.created_at || '')));

  if (format === 'csv') {
    const header = ['Date', 'Name', 'Email', 'Phone', 'Company', 'Location', 'Status', 'Owner', 'Mail Alert', 'Note', 'Message'];
    const rows = [header.map(csvCell).join(',')];
    for (const l of leads) {
      rows.push([
        l.created_at,
        l.name,
        l.email,
        l.phone,
        l.company,
        l.location,
        l.status,
        l.owner,
        l.email_sent ? 'Sent' : 'Failed',
        l.note,
        l.message
      ].map(csvCell).join(','));
    }
    return new Response(rows.join('\r\n'), {
      status: 200,
      headers: {
        'Content-Type': 'text/csv; charset=utf-8',
        'Content-Disposition': `attachment; filename="paisape-leads-${new Date().toISOString().slice(0, 10)}.csv"`,
        ...NO_STORE_HEADERS
      }
    });
  }

  return jsonRes({ status: 'success', user, count: leads.length, leads });
}

export async function onRequestPatch(context) {
  const { request, env } = context;
  const user = await getAccessUser(request, env);
  if (!user) return jsonRes({ status: 'error', message: 'Unauthorized.' }, 401);

  const store = env.LEADS || env.SUBSCRIBERS;
  if (!store) return jsonRes({ status: 'error', message: 'No KV namespace bound.' }, 503);

  const body = await request.json().catch(() => null);
  const id = body && typeof body.id === 'string' ? body.id.trim() : '';
  if (!id || !/^[a-z0-9-]+$/i.test(id)) return jsonRes({ status: 'error', message: 'Invalid lead id.' }, 400);

  const key = `lead:${id}`;
  const existing = await store.get(key, 'json').catch(() => null);
  if (!existing || typeof existing !== 'object') return jsonRes({ status: 'error', message: 'Lead not found.' }, 404);

  const updated = { ...existing, id };
  if (body.status !== undefined) {
    if (!VALID_STATUSES.has(body.status)) return jsonRes({ status: 'error', message: 'Invalid status.' }, 400);
    updated.status = body.status;
  }
  if (body.owner !== undefined) {
    if (!VALID_OWNERS.has(body.owner)) return jsonRes({ status: 'error', message: 'Invalid owner.' }, 400);
    updated.owner = body.owner;
  }
  if (body.note !== undefined) {
    updated.note = String(body.note || '').trim().slice(0, 1000);
  }
  updated.updated_at = new Date().toISOString();
  updated.updated_by = user;

  await store.put(key, JSON.stringify(updated));
  return jsonRes({ status: 'success', lead: updated });
}

export async function onRequestPost(context) {
  const { request, env } = context;
  const user = await getAccessUser(request, env);
  if (!user) return jsonRes({ status: 'error', message: 'Unauthorized.' }, 401);

  const store = env.LEADS || env.SUBSCRIBERS;
  if (!store) return jsonRes({ status: 'error', message: 'No KV namespace bound.' }, 503);

  const body = await request.json().catch(() => null);
  const action = body && body.action;
  const id = body && typeof body.id === 'string' ? body.id.trim() : '';

  if (action !== 'retry_email' || !id || !/^[a-z0-9-]+$/i.test(id)) {
    return jsonRes({ status: 'error', message: 'Invalid action or id.' }, 400);
  }

  if (!hasMailProvider(env)) {
    return jsonRes({ status: 'error', message: 'Mail provider key is not configured.' }, 503);
  }

  const key = `lead:${id}`;
  const existing = await store.get(key, 'json').catch(() => null);
  if (!existing || typeof existing !== 'object') return jsonRes({ status: 'error', message: 'Lead not found.' }, 404);

  const sent = await sendMail(env, buildLeadEmail(existing));
  const updated = {
    ...existing,
    id,
    email_sent: !!sent,
    updated_at: new Date().toISOString(),
    updated_by: user
  };
  await store.put(key, JSON.stringify(updated));

  if (!sent) return jsonRes({ status: 'error', message: 'Textzi Mail failed to send. Check TEXTZIMAIL_API_KEY.' }, 502);
  return jsonRes({ status: 'success', lead: updated });
}

export async function onRequestDelete(context) {
  const { request, env } = context;
  const user = await getAccessUser(request, env);
  if (!user) return jsonRes({ status: 'error', message: 'Unauthorized.' }, 401);

  const store = env.LEADS || env.SUBSCRIBERS;
  if (!store) return jsonRes({ status: 'error', message: 'No KV namespace bound.' }, 503);

  const url = new URL(request.url);
  const id = (url.searchParams.get('id') || '').trim();
  if (!id || !/^[a-z0-9-]+$/i.test(id)) return jsonRes({ status: 'error', message: 'Invalid lead id.' }, 400);

  await store.delete(`lead:${id}`);
  return jsonRes({ status: 'success', deleted: id });
}
