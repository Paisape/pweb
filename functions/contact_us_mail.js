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
    const contentType = context.request.headers.get('content-type') || '';
    let name = '';
    let email = '';
    let phone = '';
    let message = '';

    if (contentType.includes('application/json')) {
      const body = await context.request.json();
      name = (body.name || '').trim();
      email = (body.email || '').trim();
      phone = (body.phone || '').trim();
      message = (body.message || '').trim();
    } else {
      const formData = await context.request.formData();
      name = (formData.get('name') || '').trim();
      email = (formData.get('email') || '').trim();
      phone = (formData.get('phone') || '').trim();
      message = (formData.get('message') || '').trim();
    }

    if (!name || !email || !message) {
      return new Response(JSON.stringify({ status: 'error', message: 'Please fill all required fields.' }), {
        status: 400,
        headers: { 'Content-Type': 'application/json' }
      });
    }

    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
      return new Response(JSON.stringify({ status: 'error', message: 'Please provide a valid email address.' }), {
        status: 400,
        headers: { 'Content-Type': 'application/json' }
      });
    }

    const resendApiKey = context.env.RESEND_API_KEY;
    if (!resendApiKey) {
      return new Response(JSON.stringify({ status: 'error', message: 'Mail delivery service configuration is missing.' }), {
        status: 503,
        headers: { 'Content-Type': 'application/json' }
      });
    }

    const safeName = escapeHtml(name);
    const safeEmail = escapeHtml(email);
    const safePhone = escapeHtml(phone);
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
        subject: `New Lead from Website: ${safeName}`,
        html: `
          <h2>New Contact Inquiry</h2>
          <p><strong>Name:</strong> ${safeName}</p>
          <p><strong>Email:</strong> ${safeEmail}</p>
          <p><strong>Phone:</strong> ${safePhone}</p>
          <p><strong>Message:</strong></p>
          <p>${safeMessage}</p>
        `
      })
    });

    if (!emailResponse.ok) {
      return new Response(JSON.stringify({ status: 'error', message: 'Failed to dispatch email notification.' }), {
        status: 502,
        headers: { 'Content-Type': 'application/json' }
      });
    }

    return new Response(JSON.stringify({ status: 'success', message: 'Thank you! Your message has been received.' }), {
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
