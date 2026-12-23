const NO_STORE_HEADERS = {
  'Cache-Control': 'no-store, no-cache, must-revalidate',
  'X-Robots-Tag': 'noindex, nofollow'
};

function getAuthorizedUser(request, env) {
  const email = request.headers.get('Cf-Access-Authenticated-User-Email');
  if (email) return email;
  if (env && env.DEV_ORIGIN) return 'dev@localhost';
  return null;
}

function csvCell(val) {
  let s = String(val ?? '');
  if (/^[=+\-@\t\r]/.test(s)) s = `'${s}`;
  return `"${s.replace(/"/g, '""')}"`;
}

export async function onRequestGet(context) {
  const { request, env } = context;

  const user = getAuthorizedUser(request, env);
  if (!user) {
    return new Response(JSON.stringify({ status: 'error', message: 'Unauthorized. Protect /leads and /api/leads with Cloudflare Access.' }), {
      status: 401,
      headers: { 'Content-Type': 'application/json', ...NO_STORE_HEADERS }
    });
  }

  const store = env.LEADS || env.SUBSCRIBERS;
  if (!store) {
    return new Response(JSON.stringify({ status: 'error', message: 'No KV namespace bound (bind LEADS or SUBSCRIBERS).' }), {
      status: 503,
      headers: { 'Content-Type': 'application/json', ...NO_STORE_HEADERS }
    });
  }

  // Collect keys (newest first due to reverse-timestamp key prefix)
  const keys = [];
  let cursor;
  do {
    const page = await store.list({ prefix: 'lead:', limit: 100, cursor });
    for (const k of page.keys) keys.push(k.name);
    cursor = page.list_complete ? undefined : page.cursor;
  } while (cursor && keys.length < 500);

  // Fetch values in small batches to stay well within worker subrequest limits
  const leads = [];
  const batchSize = 25;
  for (let i = 0; i < keys.length; i += batchSize) {
    const chunk = keys.slice(i, i + batchSize);
    const records = await Promise.all(chunk.map((k) => store.get(k, 'json').catch(() => null)));
    for (const r of records) {
      if (r && typeof r === 'object') leads.push(r);
    }
  }

  leads.sort((a, b) => String(b.created_at || '').localeCompare(String(a.created_at || '')));

  const url = new URL(request.url);
  if (url.searchParams.get('format') === 'csv') {
    const header = ['Date', 'Name', 'Email', 'Phone', 'Company', 'Location', 'Email Alert', 'Message'];
    const rows = [header.map(csvCell).join(',')];
    for (const l of leads) {
      rows.push([
        l.created_at || '',
        l.name || '',
        l.email || '',
        l.phone || '',
        l.company || '',
        l.location || '',
        l.email_sent === false ? 'Failed' : 'Sent',
        l.message || ''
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

  return new Response(JSON.stringify({ status: 'success', user, count: leads.length, leads }), {
    status: 200,
    headers: { 'Content-Type': 'application/json', ...NO_STORE_HEADERS }
  });
}
