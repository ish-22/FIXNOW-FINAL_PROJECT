# FIXNOW SEO Deployment Guide

## Code changes included

- Unique page titles and descriptions in the shared public header
- Canonical URLs for public and specialist pages
- Open Graph and Twitter metadata
- Organization structured data
- `noindex` for account, booking, payment, chat, and profile pages
- `noindex, nofollow` for the custom 404 page
- `robots.txt` and `sitemap.xml`
- Direct Vercel routing for `robots.txt` and `sitemap.xml`

## Deploy

1. Commit and push all workspace changes.
2. Wait for the Vercel deployment to finish.
3. Open `https://fixnow-web-ruddy.vercel.app/robots.txt`.
4. Open `https://fixnow-web-ruddy.vercel.app/sitemap.xml`.
5. Visit a public page and confirm the title, description, robots, and canonical tags with View Page Source.

## Google Search Console

1. Open Search Console and add the Vercel URL as a URL-prefix property.
2. Verify ownership using a DNS TXT record or HTML verification file.
3. Submit `https://fixnow-web-ruddy.vercel.app/sitemap.xml` under Sitemaps.
4. Use URL Inspection on `/`, `/services.php`, `/vendors.php`, and `/vendors-details.php?vendor_id=...`.
5. Click Request Indexing for important public pages after deployment.

## Bing Webmaster Tools

1. Import the Google Search Console property or add the Vercel property directly.
2. Submit the sitemap URL.
3. Use URL Inspection or URL Submission for important pages.

## Recommended custom domain

A custom domain is strongly recommended for branding and long-term rankings.

1. Purchase a domain such as `fixnow.lk`.
2. In Vercel, open Settings > Domains and add the domain.
3. Add the DNS records Vercel provides.
4. Enable HTTPS and redirect `www` and HTTP to the primary domain.
5. Replace `https://fixnow-web-ruddy.vercel.app` in `partials/header.php`, `robots.txt`, `sitemap.xml`, and Organization structured data with the primary domain.
6. Redeploy and submit the new-domain sitemap.

Do not submit both a Vercel subdomain and custom-domain sitemap as separate competing properties. Choose one canonical public domain.

## Ongoing optimization

1. Generate a dynamic sitemap that includes confirmed specialist profiles instead of maintaining the static file manually.
2. Create indexable Sri Lanka service-area pages, such as electrician-in-Colombo or plumber-in-Kandy.
3. Ensure every public page has one H1, useful content, internal links, compressed images, and descriptive image alt text.
4. Add real LocalBusiness or Service structured data only after confirmed business name, address, phone number and operating information are available.
5. Add genuine customer reviews only when the reviews are visible and independently submitted.
6. Track Core Web Vitals in Search Console after indexing begins.
7. Add Google Analytics and Search Console conversions for bookings and enquiries.

## Important deployment note

SEO changes require redeployment. Search engines can take several days or weeks to recrawl and display updated titles and descriptions.
