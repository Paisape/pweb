# Paisape — Website & CMS

This is the Paisape corporate website and Content Management System (CMS). It is built using PHP, Tailwind CSS, and a MariaDB database to manage dynamic content like Blogs and Settings.

---

## 1. Local Development (Docker Setup)

The easiest way to run this project on your local machine is using Docker. You do not need to install PHP, Apache, or MySQL locally.

### Prerequisites:
- **Docker Desktop** installed and running on your PC.
> [!WARNING]
> **Drive Installation Note:** Do NOT install Docker, your IDE, or clone this repository into the `C:\` drive. The `C:\` drive is reserved strictly for Windows system files. Please install Docker and clone this project onto your `D:\` drive (or `F:\` drive) for all development work.

### Installation Steps:
1. Open your terminal in the project folder.
2. Run:
   ```bash
   docker-compose up -d --build
   ```
3. Docker starts Apache + PHP 8.2 on port 8000 and a MariaDB database. `core/db.php` creates the tables it needs on first connection.

### Viewing the Site:
- **Public Website:** `http://localhost:8000`
- **Admin:** `/admin` redirects to the Paisape portal (`portal.paisape.in`). There is no local admin login and no default credentials.

To stop the servers, run:
```bash
docker-compose down
```

---

## 2. Deployment

### Cloudflare Pages (primary)
- **Build command:** `npm run build` (runs `node build.js`, which turns the PHP pages into static HTML in `dist/`).
- **Output directory:** `dist`
- Server-only PHP files (`contact_us.php`, `unsubscribe.php`, `api/`, `core/`, `admin/`) are not built. Their edge equivalents live in `functions/`:
  - `functions/contact_us.php.js` handles the contact form.
  - `functions/core/subscribe.php.js` handles newsletter sign-ups.
  - `functions/email-banner.png.js` serves the day-wise email banner.
- **Required environment variables / bindings:**
  - `TEXTZIMAIL_API_KEY` (secret) for sending mail via Textzi Mail API v1 (optional `TEXTZIMAIL_FROM`, defaults to `noreply@mail.paisape.in`).
  - `TURNSTILE_SECRET` (secret). The contact form rejects every submission while this is missing.
  - `SUBSCRIBERS` KV namespace binding to store newsletter subscribers. Sign-up and contact alerts are emailed to `rs@paisape.in` and `Chanchal.Zende@paisape.in`.
- Edge handlers accept POSTs only from `https://paisape.in`, `https://www.paisape.in`, `https://paisape.pages.dev` and `http://localhost:8788` (see `lib/edge.js`).

### Coolify / Docker (PHP)
1. Deploy with the root `Dockerfile`.
2. Provision a MariaDB database and set `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`.
3. Set the SMTP variables used by `core/mail.php` and `TURNSTILE_SECRET` as environment variables. Never commit credentials.

---

## 3. Folder Structure

```
pweb/
├── index.php                 Home / landing
├── build.js                  Cloudflare Pages static build
├── functions/                Cloudflare Pages edge handlers
├── lib/edge.js               Shared helpers for the edge handlers
├── core/
│   ├── db.php                Database connection (PDO) and schema
│   ├── mail.php              SMTP email sending
│   └── subscribe.php         Newsletter sign-up (PHP deploy)
├── blog/                     Public blog
├── contact/                  Contact Us page
├── contact_us.php            Contact form processor (PHP deploy)
├── css/style.css             Custom CSS
├── docker/                   Local Docker environment files
└── docker-compose.yml        Docker service configuration
```

---

## 4. Replacing the Logo

Drop your files in `assets/` using the same names and nothing else changes:

| File | Where it appears | Recommended |
|---|---|---|
| `assets/logo.svg` | Navbar (light background) | SVG or PNG @2x, ~200×52 |
| `assets/logo-white.svg` | Footer (dark background) | white/light version |
| `assets/paisape-logo.png` | Browser tab | square |

---

## 5. Changing colours and fonts

Everything lives in `js/tailwind.config.js`. Change one value, all pages update:

```js
brand:   '#0E9BEE',   // primary blue — buttons, links, highlights
mint:    '#2ECFB4',   // secondary — mega menu arrows
ink:     '#16233B',   // headings
body:    '#5C6B84',   // paragraphs
```

Fonts are loaded from Google Fonts in each page's `<head>` — Plus Jakarta Sans (headings), Inter (body), JetBrains Mono (terminal).

---

## 6. Animations

| Effect | How to use it |
|---|---|
| Fade up on scroll | `data-reveal` |
| Slide in from left/right | `data-reveal="left"` / `data-reveal="right"` |
| Zoom in | `data-reveal="zoom"` |
| Stagger | `data-delay="120"` (milliseconds) |

Marquees loop seamlessly because `js/main.js` clones the `[data-mq-group]` block into `[data-mq-clone]`. Hovering pauses the scroll.

---

## 7. Contact Form Telemetry

The Contact Us form (`contact_us.php`) includes built-in telemetry tracking. When a user submits the form, it captures:
- Screen Resolution
- Timezone
- Browser Language
- User IP Address
- User-Agent

This data is automatically appended to the internal notification email sent to the sales team, helping you understand your leads better.
