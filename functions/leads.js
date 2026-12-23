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
  <title>Leads & Subscribers | Paisape</title>
  <link rel="icon" href="/assets/paisape-icon.svg" type="image/svg+xml" />
  <style>
    :root { --bg:#f8fafc; --card:#fff; --ink:#0a212d; --muted:#475569; --line:#e2e8f0; --brand:#0066ff; --ok:#047857; --ok-bg:#d1fae5; --warn:#b45309; --warn-bg:#fef3c7; --err:#b91c1c; --err-bg:#fee2e2; --wa:#16a34a; }
    * { box-sizing: border-box; }
    body { margin: 0; font-family: system-ui, -apple-system, Segoe UI, Roboto, sans-serif; background: var(--bg); color: var(--ink); }
    header { background: var(--card); border-bottom: 1px solid var(--line); padding: 14px 24px; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; }
    .brand { display: flex; align-items: center; gap: 10px; }
    .brand h1 { font-size: 18px; margin: 0; }
    .meta { font-size: 12.5px; color: var(--muted); }
    .actions { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; }
    button, a.btn, select, input[type="search"], input[type="text"] { font-family: inherit; font-size: 13px; border: 1px solid var(--line); border-radius: 8px; background: #fff; color: var(--ink); }
    button, a.btn { padding: 7px 12px; font-weight: 500; cursor: pointer; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; }
    button:hover, a.btn:hover { background: #f1f5f9; }
    button:disabled { opacity: .6; cursor: not-allowed; }
    a.btn-primary, button.btn-primary { background: var(--brand); border-color: var(--brand); color: #fff; }
    a.btn-primary:hover, button.btn-primary:hover { filter: brightness(.95); background: var(--brand); }
    button.btn-sm, a.btn-sm { padding: 4px 8px; font-size: 12px; border-radius: 6px; }
    button.btn-danger { color: var(--err); border-color: #fecaca; }
    button.btn-danger:hover { background: var(--err-bg); }
    select, input[type="search"] { padding: 7px 10px; }
    input[type="search"] { min-width: 210px; }
    main { max-width: 1440px; margin: 20px auto; padding: 0 24px 48px; }
    .tabs { display: flex; gap: 8px; margin-bottom: 16px; border-bottom: 1px solid var(--line); }
    .tab { border: none; border-bottom: 2px solid transparent; border-radius: 0; padding: 10px 16px; font-size: 14px; font-weight: 600; color: var(--muted); background: transparent; cursor: pointer; }
    .tab:hover { color: var(--ink); background: transparent; }
    .tab.active { color: var(--brand); border-bottom-color: var(--brand); }
    .toolbar { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 14px; align-items: center; justify-content: space-between; }
    .filters { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
    .pill { background: var(--card); border: 1px solid var(--line); border-radius: 999px; padding: 5px 12px; font-size: 12.5px; color: var(--muted); }
    .pill strong { color: var(--ink); }
    .table-wrap { background: var(--card); border: 1px solid var(--line); border-radius: 12px; overflow-x: auto; box-shadow: 0 1px 3px rgba(10,33,45,.04); }
    table { width: 100%; border-collapse: collapse; min-width: 1060px; font-size: 13px; }
    table.sub-table { min-width: 600px; }
    th, td { text-align: left; padding: 11px 12px; border-bottom: 1px solid var(--line); vertical-align: top; }
    th { background: #f1f5f9; font-size: 11.5px; text-transform: uppercase; letter-spacing: .04em; color: var(--muted); white-space: nowrap; }
    tbody tr:last-child td { border-bottom: none; }
    tbody tr:hover { background: #f8fafc; }
    td a { color: var(--brand); text-decoration: none; }
    td a:hover { text-decoration: underline; }
    .msg { max-width: 260px; white-space: pre-wrap; word-break: break-word; line-height: 1.4; color: #334155; }
    .phone-actions { display: flex; flex-wrap: wrap; gap: 4px; margin-top: 4px; }
    .wa-link { color: var(--wa) !important; font-size: 11.5px; font-weight: 600; }
    .nowrap { white-space: nowrap; }
    .stack { display: flex; flex-direction: column; gap: 5px; }
    .note-box { display: flex; gap: 4px; align-items: center; }
    .note-box input { padding: 4px 7px; font-size: 12px; width: 155px; }
    .badge { display: inline-block; padding: 2px 8px; border-radius: 999px; font-size: 11.5px; font-weight: 600; }
    .badge-ok { background: var(--ok-bg); color: var(--ok); }
    .badge-err { background: var(--err-bg); color: var(--err); }
    .empty { text-align: center; padding: 44px 24px; color: var(--muted); font-size: 14px; }
    .banner { padding: 10px 14px; border-radius: 8px; margin-bottom: 14px; font-size: 13px; display: none; }
    .banner-err { background: var(--err-bg); color: var(--err); }
    .banner-ok { background: var(--ok-bg); color: var(--ok); }
    .hidden { display: none !important; }
  </style>
</head>
<body>
  <header>
    <div class="brand">
      <img src="/assets/paisape-icon.svg" alt="Paisape" width="28" height="28" />
      <div>
        <h1>Paisape Leads Dashboard</h1>
        <div class="meta">Signed in as ${safeUser}</div>
      </div>
    </div>
    <div class="actions">
      <button id="refresh" type="button">Refresh</button>
      <a id="exportCsv" class="btn btn-primary" href="/api/leads?format=csv">Export CSV</a>
      <a class="btn" href="/cdn-cgi/access/logout">Logout</a>
    </div>
  </header>

  <main>
    <div id="msgErr" class="banner banner-err"></div>
    <div id="msgOk" class="banner banner-ok"></div>

    <div class="tabs">
      <button id="tabLeads" class="tab active" type="button">Contact Leads (<span id="leadsTotal">0</span>)</button>
      <button id="tabSubs" class="tab" type="button">Newsletter Subscribers (<span id="subsTotal">0</span>)</button>
    </div>

    <section id="panelLeads">
      <div class="toolbar">
        <div class="filters">
          <input id="searchLeads" type="search" placeholder="Search name, email, phone, company, note..." />
          <select id="dateFilter">
            <option value="all">All Dates</option>
            <option value="1">Today</option>
            <option value="7">Last 7 days</option>
            <option value="30">Last 30 days</option>
          </select>
          <select id="statusFilter">
            <option value="all">All Statuses</option>
            <option value="New">New</option>
            <option value="Contacted">Contacted</option>
            <option value="Qualified">Qualified</option>
            <option value="Closed">Closed</option>
            <option value="mail_failed">Mail Alert: Failed</option>
          </select>
          <select id="ownerFilter">
            <option value="all">All Owners</option>
            <option value="">Unassigned</option>
            <option value="rs@paisape.in">rs@paisape.in</option>
            <option value="Chanchal.Zende@paisape.in">Chanchal</option>
          </select>
        </div>
        <span class="pill">Showing: <strong id="leadsCount">—</strong></span>
      </div>

      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Date</th>
              <th>Lead</th>
              <th>Contact</th>
              <th>Company / Message</th>
              <th>Status &amp; Owner</th>
              <th>Internal Note</th>
              <th>Mail Alert</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="leadRows">
            <tr><td colspan="8" class="empty">Loading leads…</td></tr>
          </tbody>
        </table>
      </div>
    </section>

    <section id="panelSubs" class="hidden">
      <div class="toolbar">
        <div class="filters">
          <input id="searchSubs" type="search" placeholder="Search subscriber email or source..." />
        </div>
        <span class="pill">Showing: <strong id="subsCount">—</strong></span>
      </div>
      <div class="table-wrap">
        <table class="sub-table">
          <thead>
            <tr>
              <th>Email</th>
              <th>Source</th>
              <th>Status</th>
              <th>Subscribed At</th>
            </tr>
          </thead>
          <tbody id="subRows">
            <tr><td colspan="4" class="empty">Loading subscribers…</td></tr>
          </tbody>
        </table>
      </div>
    </section>
  </main>

  <script>
    (function () {
      let activeTab = 'leads';
      let allLeads = [];
      let allSubs = [];

      const el = (id) => document.getElementById(id);
      const errBanner = el('msgErr');
      const okBanner = el('msgOk');

      function flash(target, text) {
        errBanner.style.display = 'none';
        okBanner.style.display = 'none';
        if (!text) return;
        target.textContent = text;
        target.style.display = 'block';
        if (target === okBanner) setTimeout(() => { okBanner.style.display = 'none'; }, 3000);
      }

      function formatDate(iso) {
        if (!iso) return '—';
        const d = new Date(iso);
        if (isNaN(d.getTime())) return iso;
        return d.toLocaleString('en-IN', { day: '2-digit', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
      }

      function waUrl(phone) {
        const digits = String(phone || '').replace(/\\D/g, '');
        if (!digits) return '';
        const normalized = digits.length === 10 ? '91' + digits : digits;
        return 'https://wa.me/' + normalized;
      }

      function setTab(tab) {
        activeTab = tab;
        el('tabLeads').classList.toggle('active', tab === 'leads');
        el('tabSubs').classList.toggle('active', tab === 'subscribers');
        el('panelLeads').classList.toggle('hidden', tab !== 'leads');
        el('panelSubs').classList.toggle('hidden', tab !== 'subscribers');
        el('exportCsv').href = tab === 'subscribers' ? '/api/leads?type=subscribers&format=csv' : '/api/leads?format=csv';
      }

      async function patchLead(id, patch) {
        const res = await fetch('/api/leads', {
          method: 'PATCH',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ id, ...patch })
        });
        const data = await res.json();
        if (!res.ok || data.status !== 'success') throw new Error(data.message || 'Update failed');
        const idx = allLeads.findIndex((x) => x.id === id);
        if (idx !== -1) allLeads[idx] = { ...allLeads[idx], ...data.lead };
        flash(okBanner, 'Saved.');
      }

      function renderLeads(list) {
        el('leadsCount').textContent = String(list.length);
        const tbody = el('leadRows');
        tbody.textContent = '';
        if (!list.length) {
          const tr = document.createElement('tr');
          const td = document.createElement('td');
          td.colSpan = 8;
          td.className = 'empty';
          td.textContent = allLeads.length ? 'No leads match current filters.' : 'No contact submissions stored yet.';
          tr.appendChild(td);
          tbody.appendChild(tr);
          return;
        }

        for (const l of list) {
          const tr = document.createElement('tr');

          // Date
          const tdDate = document.createElement('td');
          tdDate.className = 'nowrap';
          tdDate.textContent = formatDate(l.created_at);
          tr.appendChild(tdDate);

          // Lead Name + Location
          const tdLead = document.createElement('td');
          const nameDiv = document.createElement('strong');
          nameDiv.textContent = l.name || '—';
          tdLead.appendChild(nameDiv);
          if (l.location) {
            const locDiv = document.createElement('div');
            locDiv.className = 'meta';
            locDiv.textContent = l.location;
            tdLead.appendChild(locDiv);
          }
          tr.appendChild(tdLead);

          // Contact (email + phone + Call/WhatsApp)
          const tdContact = document.createElement('td');
          tdContact.className = 'nowrap';
          if (l.email) {
            const a = document.createElement('a');
            a.href = 'mailto:' + l.email;
            a.textContent = l.email;
            tdContact.appendChild(a);
          }
          if (l.phone) {
            const phDiv = document.createElement('div');
            phDiv.textContent = l.phone;
            tdContact.appendChild(phDiv);
            const act = document.createElement('div');
            act.className = 'phone-actions';
            const callA = document.createElement('a');
            callA.href = 'tel:' + l.phone;
            callA.className = 'btn btn-sm';
            callA.textContent = 'Call';
            const wa = waUrl(l.phone);
            act.appendChild(callA);
            if (wa) {
              const waA = document.createElement('a');
              waA.href = wa;
              waA.target = '_blank';
              waA.rel = 'noopener noreferrer';
              waA.className = 'btn btn-sm wa-link';
              waA.textContent = 'WhatsApp';
              act.appendChild(waA);
            }
            tdContact.appendChild(act);
          }
          tr.appendChild(tdContact);

          // Company & Message
          const tdMsg = document.createElement('td');
          if (l.company) {
            const comp = document.createElement('div');
            const strong = document.createElement('strong');
            strong.textContent = l.company;
            comp.appendChild(strong);
            tdMsg.appendChild(comp);
          }
          const msgDiv = document.createElement('div');
          msgDiv.className = 'msg';
          msgDiv.textContent = l.message || '';
          tdMsg.appendChild(msgDiv);
          tr.appendChild(tdMsg);

          // Status & Owner dropdowns
          const tdMeta = document.createElement('td');
          const stack = document.createElement('div');
          stack.className = 'stack';
          const statusSel = document.createElement('select');
          ['New', 'Contacted', 'Qualified', 'Closed'].forEach((s) => {
            const o = document.createElement('option');
            o.value = s;
            o.textContent = s;
            if ((l.status || 'New') === s) o.selected = true;
            statusSel.appendChild(o);
          });
          statusSel.addEventListener('change', () => {
            patchLead(l.id, { status: statusSel.value }).catch((e) => flash(errBanner, e.message));
          });

          const ownerSel = document.createElement('select');
          [['', 'Unassigned'], ['rs@paisape.in', 'rs@paisape.in'], ['Chanchal.Zende@paisape.in', 'Chanchal']].forEach(([v, lbl]) => {
            const o = document.createElement('option');
            o.value = v;
            o.textContent = lbl;
            if ((l.owner || '') === v) o.selected = true;
            ownerSel.appendChild(o);
          });
          ownerSel.addEventListener('change', () => {
            patchLead(l.id, { owner: ownerSel.value }).catch((e) => flash(errBanner, e.message));
          });

          stack.appendChild(statusSel);
          stack.appendChild(ownerSel);
          tdMeta.appendChild(stack);
          tr.appendChild(tdMeta);

          // Internal Note
          const tdNote = document.createElement('td');
          const noteBox = document.createElement('div');
          noteBox.className = 'note-box';
          const noteIn = document.createElement('input');
          noteIn.type = 'text';
          noteIn.placeholder = 'Add note...';
          noteIn.value = l.note || '';
          const noteBtn = document.createElement('button');
          noteBtn.type = 'button';
          noteBtn.className = 'btn-sm';
          noteBtn.textContent = 'Save';
          noteBtn.addEventListener('click', () => {
            noteBtn.disabled = true;
            patchLead(l.id, { note: noteIn.value })
              .catch((e) => flash(errBanner, e.message))
              .finally(() => { noteBtn.disabled = false; });
          });
          noteBox.appendChild(noteIn);
          noteBox.appendChild(noteBtn);
          tdNote.appendChild(noteBox);
          tr.appendChild(tdNote);

          // Mail Alert + Retry
          const tdMail = document.createElement('td');
          tdMail.className = 'nowrap';
          const badge = document.createElement('span');
          const ok = l.email_sent !== false;
          badge.className = 'badge ' + (ok ? 'badge-ok' : 'badge-err');
          badge.textContent = ok ? 'Sent' : 'Failed';
          tdMail.appendChild(badge);
          if (!ok) {
            const retryWrap = document.createElement('div');
            retryWrap.style.marginTop = '6px';
            const retryBtn = document.createElement('button');
            retryBtn.type = 'button';
            retryBtn.className = 'btn-sm';
            retryBtn.textContent = 'Retry Email';
            retryBtn.addEventListener('click', async () => {
              retryBtn.disabled = true;
              retryBtn.textContent = 'Sending...';
              try {
                const res = await fetch('/api/leads', {
                  method: 'POST',
                  headers: { 'Content-Type': 'application/json' },
                  body: JSON.stringify({ action: 'retry_email', id: l.id })
                });
                const data = await res.json();
                if (!res.ok || data.status !== 'success') throw new Error(data.message || 'Retry failed');
                const idx = allLeads.findIndex((x) => x.id === l.id);
                if (idx !== -1) allLeads[idx] = { ...allLeads[idx], ...data.lead };
                flash(okBanner, 'Alert email re-sent.');
                applyLeadFilters();
              } catch (e) {
                flash(errBanner, e.message);
                retryBtn.disabled = false;
                retryBtn.textContent = 'Retry Email';
              }
            });
            retryWrap.appendChild(retryBtn);
            tdMail.appendChild(retryWrap);
          }
          tr.appendChild(tdMail);

          // Actions (Delete)
          const tdAct = document.createElement('td');
          tdAct.className = 'nowrap';
          const delBtn = document.createElement('button');
          delBtn.type = 'button';
          delBtn.className = 'btn-sm btn-danger';
          delBtn.textContent = 'Delete';
          delBtn.addEventListener('click', async () => {
            if (!confirm('Delete this lead permanently?')) return;
            delBtn.disabled = true;
            try {
              const res = await fetch('/api/leads?id=' + encodeURIComponent(l.id), { method: 'DELETE' });
              const data = await res.json();
              if (!res.ok || data.status !== 'success') throw new Error(data.message || 'Delete failed');
              allLeads = allLeads.filter((x) => x.id !== l.id);
              el('leadsTotal').textContent = String(allLeads.length);
              flash(okBanner, 'Lead deleted.');
              applyLeadFilters();
            } catch (e) {
              flash(errBanner, e.message);
              delBtn.disabled = false;
            }
          });
          tdAct.appendChild(delBtn);
          tr.appendChild(tdAct);

          tbody.appendChild(tr);
        }
      }

      function applyLeadFilters() {
        const q = el('searchLeads').value.trim().toLowerCase();
        const days = el('dateFilter').value;
        const status = el('statusFilter').value;
        const owner = el('ownerFilter').value;
        const now = Date.now();
        const cutoff = days === 'all' ? 0 : (days === '1' ? new Date().setHours(0, 0, 0, 0) : now - Number(days) * 86400000);

        const filtered = allLeads.filter((l) => {
          if (cutoff) {
            const t = new Date(l.created_at || 0).getTime();
            if (!t || t < cutoff) return false;
          }
          if (status === 'mail_failed') {
            if (l.email_sent !== false) return false;
          } else if (status !== 'all') {
            if ((l.status || 'New') !== status) return false;
          }
          if (owner !== 'all' && (l.owner || '') !== owner) return false;
          if (q) {
            const hay = [l.name, l.email, l.phone, l.company, l.location, l.message, l.note].join(' ').toLowerCase();
            if (!hay.includes(q)) return false;
          }
          return true;
        });
        renderLeads(filtered);
      }

      function renderSubs(list) {
        el('subsCount').textContent = String(list.length);
        const tbody = el('subRows');
        tbody.textContent = '';
        if (!list.length) {
          const tr = document.createElement('tr');
          const td = document.createElement('td');
          td.colSpan = 4;
          td.className = 'empty';
          td.textContent = allSubs.length ? 'No matching subscribers.' : 'No newsletter subscribers yet.';
          tr.appendChild(td);
          tbody.appendChild(tr);
          return;
        }
        for (const s of list) {
          const tr = document.createElement('tr');
          const tdE = document.createElement('td');
          const a = document.createElement('a');
          a.href = 'mailto:' + s.email;
          a.textContent = s.email;
          tdE.appendChild(a);
          const tdS = document.createElement('td');
          tdS.textContent = s.source || 'website';
          const tdSt = document.createElement('td');
          const b = document.createElement('span');
          b.className = 'badge badge-ok';
          b.textContent = s.status || 'active';
          tdSt.appendChild(b);
          const tdD = document.createElement('td');
          tdD.className = 'nowrap';
          tdD.textContent = formatDate(s.subscribed_at);
          tr.appendChild(tdE);
          tr.appendChild(tdS);
          tr.appendChild(tdSt);
          tr.appendChild(tdD);
          tbody.appendChild(tr);
        }
      }

      function applySubFilters() {
        const q = el('searchSubs').value.trim().toLowerCase();
        const filtered = !q ? allSubs : allSubs.filter((s) => (s.email + ' ' + s.source).toLowerCase().includes(q));
        renderSubs(filtered);
      }

      async function loadAll() {
        flash(errBanner, '');
        try {
          const [leadsRes, subsRes] = await Promise.all([
            fetch('/api/leads', { cache: 'no-store' }),
            fetch('/api/leads?type=subscribers', { cache: 'no-store' })
          ]);
          const leadsData = await leadsRes.json();
          if (!leadsRes.ok || leadsData.status !== 'success') throw new Error(leadsData.message || 'Failed to load leads');
          allLeads = Array.isArray(leadsData.leads) ? leadsData.leads : [];
          el('leadsTotal').textContent = String(allLeads.length);
          applyLeadFilters();

          const subsData = await subsRes.json().catch(() => ({}));
          allSubs = subsRes.ok && Array.isArray(subsData.subscribers) ? subsData.subscribers : [];
          el('subsTotal').textContent = String(allSubs.length);
          applySubFilters();
        } catch (err) {
          flash(errBanner, err.message || 'Unable to load dashboard data.');
          el('leadRows').innerHTML = '<tr><td colspan="8" class="empty">Unable to load leads.</td></tr>';
        }
      }

      el('tabLeads').addEventListener('click', () => setTab('leads'));
      el('tabSubs').addEventListener('click', () => setTab('subscribers'));
      el('searchLeads').addEventListener('input', applyLeadFilters);
      el('dateFilter').addEventListener('change', applyLeadFilters);
      el('statusFilter').addEventListener('change', applyLeadFilters);
      el('ownerFilter').addEventListener('change', applyLeadFilters);
      el('searchSubs').addEventListener('input', applySubFilters);
      el('refresh').addEventListener('click', loadAll);
      loadAll();
    })();
  </script>
</body>
</html>`;

  return new Response(html, {
    status: 200,
    headers: { 'Content-Type': 'text/html; charset=utf-8', ...NO_STORE_HEADERS }
  });
}
