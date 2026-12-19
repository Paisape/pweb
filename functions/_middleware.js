// Redirect www.paisape.in -> paisape.in in a single 301 so only one host is indexable.
export async function onRequest(context) {
  const url = new URL(context.request.url);
  if (url.hostname === 'www.paisape.in') {
    url.hostname = 'paisape.in';
    return Response.redirect(url.toString(), 301);
  }
  return context.next();
}
