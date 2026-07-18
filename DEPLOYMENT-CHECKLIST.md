# EZWest Photography Deployment Checklist

## Before staging review

- [ ] Take a fresh UpdraftPlus backup of database, uploads, plugins, themes, and others.
- [ ] Restore the database and uploads to the local/staging WordPress installation.
- [ ] Install and activate EZWest Photography 3.0.0.
- [ ] Run Appearance → EZWest Setup.
- [ ] Resolve every Production Readiness warning that applies to staging.
- [ ] Save Settings → Permalinks once.

## Content and visual review

- [ ] Home, Gallery, About Me, Contact, Booking, and Blog pages open without 404 errors.
- [ ] Primary and footer menus contain the intended pages and no old demo links.
- [ ] Logo, phone, public email, service area, and social links are correct.
- [ ] Homepage hero images and Latest Works use the intended photographs.
- [ ] Gallery filters, lightbox, captions, keyboard arrows, and Escape key work.
- [ ] Portrait and landscape images crop acceptably on phone, tablet, and desktop.
- [ ] No visible `[vc_*]`, `[pt_*]`, or other legacy shortcodes remain.

## Forms and email

- [ ] Contact form saves/sends a test inquiry.
- [ ] Booking form creates a private Booking Request in the dashboard.
- [ ] Preferred dates in the past are rejected.
- [ ] Owner notification arrives through configured SMTP/mail service.
- [ ] Client acknowledgement arrives and does not land in spam.
- [ ] Public email address and Reply-To behavior are correct.

## Production and Cloudflare

- [ ] WordPress Address and Site Address use `https://ezwest.com`.
- [ ] WordPress detects HTTPS behind Cloudflare Tunnel; no redirect loop occurs.
- [ ] `cloudflared` logs show stable connections and no repeated origin failures.
- [ ] PHP OPcache is enabled and the container has adequate CPU/RAM.
- [ ] Cloudflare caches static CSS, JavaScript, and images after the first request.
- [ ] Purge Cloudflare cache after deployment.
- [ ] Test logged-out pages in a private browser window.
- [ ] Test mobile navigation and forms on a real phone.

## Cutover safety

- [ ] Keep Novo and its plugins installed but inactive during the first production verification.
- [ ] Do not delete legacy pages or builder metadata until the new site has been stable and backed up.
- [ ] Verify booking, contact, gallery, blog, search, 404, and admin login after cutover.
- [ ] Create a new post-cutover backup.
