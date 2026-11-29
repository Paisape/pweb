function escapeHtml(str) {
  return String(str || '')
    .replace(/&/g, '&amp;')
    .replace(/</g, '&lt;')
    .replace(/>/g, '&gt;')
    .replace(/"/g, '&quot;')
    .replace(/'/g, '&#39;');
}

export async function onRequestPost(context) {
  try {
    // Cross-origin request forgery protection
    const origin = context.request.headers.get('origin') || '';
    if (origin && !origin.includes('paisape.in') && !origin.includes('paisape.pages.dev') && !origin.includes('localhost')) {
      return new Response(JSON.stringify({ status: 'error', message: 'Cross-origin request rejected.' }), {
        status: 403,
        headers: { 'Content-Type': 'application/json' }
      });
    }

    const contentType = context.request.headers.get('content-type') || '';
    let name = '';
    let email = '';
    let phone = '';
    let company = '';
    let message = '';
    let location = '';
    let honeypot = '';
    let turnstileToken = '';

    if (contentType.includes('application/json')) {
      const body = await context.request.json();
      name = (body.name || '').trim();
      email = (body.email || '').trim();
      phone = (body.phone || body.Phone || '').trim();
      company = (body.company || body.subject || '').trim();
      message = (body.message || '').trim();
      location = (body.location || '').trim();
      honeypot = (body.fax || '').trim();
      turnstileToken = (body['cf-turnstile-response'] || '').trim();
    } else {
      const formData = await context.request.formData();
      name = (formData.get('name') || '').trim();
      email = (formData.get('email') || '').trim();
      phone = (formData.get('phone') || formData.get('Phone') || '').trim();
      company = (formData.get('company') || formData.get('subject') || '').trim();
      message = (formData.get('message') || '').trim();
      location = (formData.get('location') || '').trim();
      honeypot = (formData.get('fax') || '').trim();
      turnstileToken = (formData.get('cf-turnstile-response') || '').trim();
    }

    // Bot honeypot trap
    if (honeypot) {
      return new Response(JSON.stringify({ status: 'success', message: 'Thank you! We will connect with you shortly.' }), {
        status: 200,
        headers: { 'Content-Type': 'application/json' }
      });
    }

    if (!name || !email || !message) {
      return new Response(JSON.stringify({ status: 'error', message: 'Please fill in all required fields.' }), {
        status: 400,
        headers: { 'Content-Type': 'application/json' }
      });
    }

    if (name.length > 100 || email.length > 254 || phone.length > 20 || company.length > 100 || message.length > 5000) {
      return new Response(JSON.stringify({ status: 'error', message: 'Input exceeds maximum allowed length.' }), {
        status: 400,
        headers: { 'Content-Type': 'application/json' }
      });
    }

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
      return new Response(JSON.stringify({ status: 'error', message: 'Please enter a valid business email address.' }), {
        status: 400,
        headers: { 'Content-Type': 'application/json' }
      });
    }

    // Turnstile check if secret is configured in Cloudflare
    const turnstileSecret = context.env.TURNSTILE_SECRET;
    if (turnstileSecret) {
      if (!turnstileToken) {
        return new Response(JSON.stringify({ status: 'error', message: 'Please complete the verification challenge.' }), {
          status: 400,
          headers: { 'Content-Type': 'application/json' }
        });
      }

      const clientIp = context.request.headers.get('cf-connecting-ip') || '';
      const turnstileRes = await fetch('https://challenges.cloudflare.com/turnstile/v0/siteverify', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: new URLSearchParams({
          secret: turnstileSecret,
          response: turnstileToken,
          remoteip: clientIp
        })
      });

      const outcome = await turnstileRes.json();
      if (!outcome.success) {
        return new Response(JSON.stringify({ status: 'error', message: 'Security verification failed. Please try again.' }), {
          status: 400,
          headers: { 'Content-Type': 'application/json' }
        });
      }
    }

    const resendApiKey = context.env.RESEND_API_KEY;
    if (!resendApiKey) {
      return new Response(JSON.stringify({ status: 'error', message: 'Email service configuration missing.' }), {
        status: 503,
        headers: { 'Content-Type': 'application/json' }
      });
    }

    const safeName = escapeHtml(name);
    const safeEmail = escapeHtml(email);
    const safePhone = escapeHtml(phone);
    const safeCompany = escapeHtml(company);
    const safeLocation = escapeHtml(location);
    const safeMessage = escapeHtml(message).replace(/\n/g, '<br/>');

    const emailResponse = await fetch('https://api.resend.com/emails', {
      method: 'POST',
      headers: {
        'Authorization': `Bearer ${resendApiKey}`,
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({
        from: 'Paisape Website <notifications@mail.paisape.in>',
        to: ['info@paisape.in'],
        reply_to: email,
        subject: `New Lead: ${safeName} (${safeCompany || 'Paisape Inquirer'})`,
        html: `
          <div style="font-family: Arial, sans-serif; max-width: 600px; padding: 20px; border: 1px solid #e2e8f0; border-radius: 8px;">
            <h2 style="color: #0066FF; margin-top: 0;">New Inquiry from Paisape Contact Form</h2>
            <p><strong>Name:</strong> ${safeName}</p>
            <p><strong>Email:</strong> <a href="mailto:${safeEmail}">${safeEmail}</a></p>
            <p><strong>Phone:</strong> ${safePhone || 'N/A'}</p>
            <p><strong>Company:</strong> ${safeCompany || 'N/A'}</p>
            <p><strong>Location:</strong> ${safeLocation || 'Unknown'}</p>
            <hr style="border: none; border-top: 1px solid #e2e8f0; margin: 20px 0;" />
            <h3 style="color: #0A212D; font-size: 15px;">Message:</h3>
            <p style="background: #f8fafc; padding: 15px; border-radius: 6px; line-height: 1.6;">${safeMessage}</p>
          </div>
        `
      })
    });

    if (!emailResponse.ok) {
      return new Response(JSON.stringify({ status: 'error', message: 'Failed to dispatch email.' }), {
        status: 502,
        headers: { 'Content-Type': 'application/json' }
      });
    }

    return new Response(JSON.stringify({ status: 'success', message: 'Thank you! We will connect with you shortly.' }), {
      status: 200,
      headers: { 'Content-Type': 'application/json' }
    });
  } catch (error) {
    return new Response(JSON.stringify({ status: 'error', message: 'Unable to process request.' }), {
      status: 500,
      headers: { 'Content-Type': 'application/json' }
    });
  }
}
