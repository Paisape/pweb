import { escapeHtml, getAccessUser } from '../lib/edge.js';

const NO_STORE_HEADERS = {
  'Cache-Control': 'no-store, no-cache, must-revalidate',
  'X-Robots-Tag': 'noindex, nofollow'
};

export async function onRequestGet(context) {
  const { request, env } = context;

  const user = await getAccessUser(request, env);
  if (!user) {
    return new Response(
      `<!doctype html><html lang="en"><head><meta charset="utf-8"/><meta name="viewport" content="width=device-width,initial-scale=1"/><meta name="robots" content="noindex,nofollow"/><title>Access Required | Paisape Leads</title><style>body{font-family:system-ui,-apple-system,sans-serif;background:#f8fafc;color:#0f172a;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;padding:24px}.card{background:#fff;border:1px solid #e2e8f0;border-radius:12px;max-width:440px;padding:28px;box-shadow:0 4px 16px rgba(15,23,42,.06)}h1{font-size:20px;margin:0 0 8px}p{font-size:14px;color:#475569;line-height:1.5;margin:0}</style></head><body><div class="card"><h1>Authentication required</h1><p>This page is restricted to authorized <strong>@paisape.in</strong> team members via Cloudflare Access.</p></div></body></html>`,
      { status: 401, headers: { 'Content-Type': 'text/html; charset=utf-8', ...NO_STORE_HEADERS } }
    );
  }

  const safeUser = escapeHtml(user);
  const html = `<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <meta name="robots" content="noindex, nofollow" />
  <title>Leads Dashboard | Paisape</title>
  <link rel="icon" href="/assets/paisape-icon.svg" type="image/svg+xml" />
  <style>
    :root { --bg:#f8fafc; --card:#fff; --ink:#0a212d; --muted:#475569; --line:#e2e8f0; --brand:#0066ff; --ok:#047857; --ok-bg:#d1fae5; --err:#b91c1c; --err-bg:#fee2e2; }
    * { box-sizing: border-box; }
    body { margin: 0; font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; background: var(--bg); color: var(--ink); }
    header { background: var(--card); border-bottom: 1px solid var(--line); padding: 16px 24px; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; }
    .brand { display: flex; align-items: center; gap: 10px; }
    .brand h1 { font-size: 18px; margin: 0; }
    .meta { font-size: 13px; color: var(--muted); }
    .actions { display: flex; flex-wrap: wrap; align-items: center; gap: 10px; }
    input[type="search"] { padding: 8px 12px; border: 1px solid var(--line); border-radius: 8px; font-size: 14px; min-width: 220px; background: #fff; color: var(--ink); }
    button, a.btn { padding: 8px 14px; border-radius: 8px; border: 1px solid var(--line); background: #fff; color: var(--ink); font-size: 14px; font-weight: 500; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; }
    a.btn-primary { background: var(--brand); border-color: var(--brand); color: #fff; }
    a.btn-primary:hover { filter: brightness(.95); }
    button:hover { background: #f1f5f9; }
    main { max-width: 1280px; margin: 24px auto; padding: 0 24px 48px; }
    .stats { display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 16px; align-items: center; justify-content: space-between; }
    .pill { background: var(--card); border: 1px solid var(--line); border-radius: 999px; padding: 6px 14px; font-size: 13px; color: var(--muted); }
    .pill strong { color: var(--ink); }
    .table-wrap { background: var(--card); border: 1px solid var(--line); border-radius: 12px; overflow-x: auto; box-shadow: 0 1px 3px rgba(10,33,45,.04); }
    table { width: 100%; border-collapse: collapse; min-width: 820px; font-size: 14px; }
    th, td { text-align: left; padding: 12px 14px; border-bottom: 1px solid var(--line); vertical-align: top; }
    th { background: #f1f5f9; font-size: 12px; text-transform: uppercase; letter-spacing: .04em; color: var(--muted); position: sticky; top: 0; }
    tbody tr:last-child td { border-bottom: none; }
    tbody tr:hover { background: #f8fafc; }
    td a { color: var(--brand); text-decoration: none; }
    td a:hover { text-decoration: underline; }
    .msg { max-width: 360px; white-space: pre-wrap; word-break: break-word; line-height: 1.45; color: #334155; }
    .nowrap { white-space: nowrap; }
    .badge { display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 12px; font-weight: 600; }
    .badge-ok { background: var(--ok-bg); color: var(--ok); }
    .badge-err { background: var(--err-bg); color: var(--err); }
    .empty { text-align: center; padding: 48px 24px; color: var(--muted); font-size: 14px; }
    .err-banner { background: var(--err-bg); color: var(--err); padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; font-size: 14px; display: none; }
  </style>
</head>
<body>
  <header>
    <div class="brand">
      <img src="/assets/paisape-icon.svg" alt="Paisape" width="28" height="28" />
      <div>
        <h1>Contact Leads</h1>
        <div class="meta">Signed in as ${safeUser}</div>
      </div>
    </div>
    <div class="actions">
      <input id="search" type="search" placeholder="Search name, email, company..." />
      <button id="refresh" type="button">Refresh</button>
      <a class="btn btn-primary" href="/api/leads?format=csv">Export CSV</a>
      <a class="btn" href="/cdn-cgi/access/logout">Logout</a>
    </div>
  </header>

  <main>
    <div id="err" class="err-banner"></div>
    <div class="stats">
      <span class="pill">Total leads: <strong id="count">—</strong></span>
      <span class="pill" id="updated">Loading…</span>
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Date</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Company</th>
            <th>Message</th>
            <th>Mail Alert</th>
          </tr>
        </thead>
        <tbody id="rows">
          <tr><td colspan="7" class="empty">Loading leads…</td></tr>
        </tbody>
      </table>
    </div>
  </main>

  <script>
    (function () {
      let allLeads = [];
      const rowsEl = document.getElementById('rows');
      const countEl = document.getElementById('count');
      const updatedEl = document.getElementById('updated');
      const errEl = document.getElementById('err');
      const searchEl = document.getElementById('search');

      function formatDate(iso) {
        if (!iso) return '—';
        const d = new Date(iso);
        if (isNaN(d.getTime())) return iso;
        return d.toLocaleString('en-IN', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
      }

      function render(list) {
        countEl.textContent = String(list.length);
        rowsEl.textContent = '';
        if (!list.length) {
          const tr = document.createElement('tr');
          const td = document.createElement('td');
          td.colSpan = 7;
          td.className = 'empty';
          td.textContent = allLeads.length ? 'No matching leads found.' : 'No contact submissions stored yet.';
          tr.appendChild(td);
          rowsEl.appendChild(tr);
          return;
        }
        for (const l of list) {
          const tr = document.createElement('tr');

          const tdDate = document.createElement('td');
          tdDate.className = 'nowrap';
          tdDate.textContent = formatDate(l.created_at);
          tr.appendChild(tdDate);

          const tdName = document.createElement('td');
          tdName.className = 'nowrap';
          tdName.textContent = l.name || '—';
          tr.appendChild(tdName);

          const tdEmail = document.createElement('td');
          if (l.email) {
            const a = document.createElement('a');
            a.href = 'mailto:' + l.email;
            a.textContent = l.email;
            tdEmail.appendChild(a);
          } else {
            tdEmail.textContent = '—';
          }
          tr.appendChild(tdEmail);

          const tdPhone = document.createElement('td');
          tdPhone.className = 'nowrap';
          if (l.phone) {
            const a = document.createElement('a');
            a.href = 'tel:' + l.phone;
            a.textContent = l.phone;
            tdPhone.appendChild(a);
          } else {
            tdPhone.textContent = '—';
          }
          tr.appendChild(tdPhone);

          const tdCompany = document.createElement('td');
          tdCompany.textContent = l.company || '—';
          tr.appendChild(tdCompany);

          const tdMsg = document.createElement('td');
          tdMsg.className = 'msg';
          tdMsg.textContent = l.message || '';
          tr.appendChild(tdMsg);

          const tdStatus = document.createElement('td');
          tdStatus.className = 'nowrap';
          const badge = document.createElement('span');
          const ok = l.email_sent !== false;
          badge.className = 'badge ' + (ok ? 'badge-ok' : 'badge-err');
          badge.textContent = ok ? 'Sent' : 'Failed';
          tdStatus.appendChild(badge);
          tr.appendChild(tdStatus);

          rowsEl.appendChild(tr);
        }
      }

      function applyFilter() {
        const q = searchEl.value.trim().toLowerCase();
        if (!q) return render(allLeads);
        const filtered = allLeads.filter((l) =>
          [l.name, l.email, l.phone, l.company, l.location, l.message]
            .some((v) => String(v || '').toLowerCase().includes(q))
        );
        render(filtered);
      }

      async function load() {
        errEl.style.display = 'none';
        try {
          const res = await fetch('/api/leads', { cache: 'no-store' });
          const data = await res.json();
          if (!res.ok || data.status !== 'success') throw new Error(data.message || 'Failed to load leads');
          allLeads = Array.isArray(data.leads) ? data.leads : [];
          updatedEl.textContent = 'Updated ' + new Date().toLocaleTimeString('en-IN');
          applyFilter();
        } catch (err) {
          errEl.textContent = err.message || 'Unable to load leads.';
          errEl.style.display = 'block';
          rowsEl.innerHTML = '<tr><td colspan="7" class="empty">Unable to load leads.</td></tr>';
          updatedEl.textContent = 'Error';
        }
      }

      searchEl.addEventListener('input', applyFilter);
      document.getElementById('refresh').addEventListener('click', load);
      load();
    })();
  </script>
</body>
</html>`;

  return new Response(html, {
    status: 200,
    headers: { 'Content-Type': 'text/html; charset=utf-8', ...NO_STORE_HEADERS }
  });
}
