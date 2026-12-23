import { json, isAllowedOrigin, escapeHtml, readFields, hasMailProvider, sendMail, EMAIL_RE } from '../lib/edge.js';

const SUCCESS = 'Thank you! We will connect with you shortly.';

export async function onRequestPost(context) {
  try {
    const { request, env } = context;

    if (!isAllowedOrigin(request, env)) {
      return json('error', 'Cross-origin request rejected.', 403);
    }

    const f = await readFields(request, ['name', 'email', 'phone', 'Phone', 'company', 'subject', 'message', 'location', 'fax', 'cf-turnstile-response']);
    const name = f.name;
    const email = f.email;
    const phone = f.phone || f.Phone;
    const company = f.company || f.subject;
    const message = f.message;
    const location = f.location;

    // Bot honeypot trap
    if (f.fax) return json('success', SUCCESS);

    if (!name || !email || !message) {
      return json('error', 'Please fill in all required fields.', 400);
    }

    if (name.length > 100 || email.length > 254 || phone.length > 20 || company.length > 100 || location.length > 100 || message.length > 5000) {
      return json('error', 'Input exceeds maximum allowed length.', 400);
    }

    if (!EMAIL_RE.test(email)) {
      return json('error', 'Please enter a valid business email address.', 400);
    }

    // Fail closed: never send mail without a verified Turnstile challenge.
    const turnstileSecret = env.TURNSTILE_SECRET;
    if (!turnstileSecret || !hasMailProvider(env)) {
      return json('error', 'Contact service is temporarily unavailable.', 503);
    }

    const turnstileToken = f['cf-turnstile-response'];
    if (!turnstileToken) {
      return json('error', 'Please complete the verification challenge.', 400);
    }

    const turnstileRes = await fetch('https://challenges.cloudflare.com/turnstile/v0/siteverify', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: new URLSearchParams({
        secret: turnstileSecret,
        response: turnstileToken,
        remoteip: request.headers.get('cf-connecting-ip') || ''
      })
    });
    const outcome = turnstileRes.ok ? await turnstileRes.json() : {};
    if (!outcome.success) {
      return json('error', 'Security verification failed. Please try again.', 400);
    }

    const safeName = escapeHtml(name);
    const safeEmail = escapeHtml(email);
    const safeCompany = escapeHtml(company);

    const sent = await sendMail(env, {
      to: ['rs@paisape.in', 'Chanchal.Zende@paisape.in'],
      subject: `New Lead: ${name} (${company || 'Paisape Inquirer'})`,
      text: `New Inquiry from Paisape Contact Form\nName: ${name}\nEmail: ${email}\nPhone: ${phone || 'N/A'}\nCompany: ${company || 'N/A'}\nLocation: ${location || 'Unknown'}\n\nMessage:\n${message}`,
      html: `
          <div style="font-family: Arial, sans-serif; max-width: 600px; padding: 20px; border: 1px solid #e2e8f0; border-radius: 8px;">
            <h2 style="color: #0066FF; margin-top: 0;">New Inquiry from Paisape Contact Form</h2>
            <p><strong>Name:</strong> ${safeName}</p>
            <p><strong>Email:</strong> <a href="mailto:${safeEmail}">${safeEmail}</a></p>
            <p><strong>Phone:</strong> ${escapeHtml(phone) || 'N/A'}</p>
            <p><strong>Company:</strong> ${safeCompany || 'N/A'}</p>
            <p><strong>Location:</strong> ${escapeHtml(location) || 'Unknown'}</p>
            <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 20px 0;" />
            <h3 style="color: #0A212D; font-size: 15px;">Message:</h3>
            <p style="background: #f8fafc; padding: 15px; border-radius: 6px; line-height: 1.6;">${escapeHtml(message).replace(/\n/g, '<br/>')}</p>
          </div>
        `
    });

    // Store lead in Cloudflare KV (uses dedicated LEADS binding if present, otherwise existing SUBSCRIBERS).
    const store = env.LEADS || env.SUBSCRIBERS;
    if (store) {
      const now = Date.now();
      const id = `${String(9999999999999 - now).padStart(13, '0')}-${crypto.randomUUID().slice(0, 8)}`;
      const record = {
        id,
        name,
        email,
        phone,
        company,
        location,
        message,
        status: 'New',
        owner: '',
        note: '',
        email_sent: !!sent,
        created_at: new Date(now).toISOString()
      };
      await store.put(`lead:${id}`, JSON.stringify(record)).catch(() => {});
    }

    if (!sent) {
      return json('error', 'Failed to dispatch email.', 502);
    }

    return json('success', SUCCESS);
  } catch {
    return json('error', 'Unable to process request.', 500);
  }
}
