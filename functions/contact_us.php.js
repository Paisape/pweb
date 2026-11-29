import { json, isAllowedOrigin, escapeHtml, readFields, EMAIL_RE } from '../lib/edge.js';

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
    const resendApiKey = env.RESEND_API_KEY;
    if (!turnstileSecret || !resendApiKey) {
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

    const emailResponse = await fetch('https://api.resend.com/emails', {
      method: 'POST',
      headers: { 'Authorization': `Bearer ${resendApiKey}`, 'Content-Type': 'application/json' },
      body: JSON.stringify({
        from: 'Paisape Website <notifications@mail.paisape.in>',
        to: ['info@paisape.in'],
        reply_to: email,
        subject: `New Lead: ${name} (${company || 'Paisape Inquirer'})`,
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
      })
    });

    if (!emailResponse.ok) {
      return json('error', 'Failed to dispatch email.', 502);
    }

    return json('success', SUCCESS);
  } catch {
    return json('error', 'Unable to process request.', 500);
  }
}
