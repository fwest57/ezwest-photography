# EZWest Photography 3.0.0

A standalone, responsive WordPress photography theme created for EZWest Photography. It does not require Astra, Novo, Elementor, WPBakery, or another parent theme.

## Highlights

- Photography-focused homepage, services, about, blog, contact, booking, portfolio, and private client-gallery experiences
- Persistent light/dark mode with system preference fallback
- Native portfolio projects, categories, AJAX filtering, load-more pagination, masonry layouts, and accessible lightbox controls
- Guided booking packages, private booking records, workflow statuses, internal notes, and email acknowledgements
- Password-protected client galleries with expiration, favorites/proofing, and verified downloads
- WordPress Customizer settings for business details and social profiles
- Connected schema, canonical/social metadata, private-content no-index rules, responsive images, deferred theme scripts, reduced-motion support, and keyboard navigation
- Guided setup and migration tools under **Appearance → EZWest Setup**

## Requirements

- WordPress 6.6 or newer
- PHP 8.1 or newer
- HTTPS recommended for production

## Installation

1. Back up the existing WordPress site, database, uploads, plugins, and themes.
2. In WordPress, open **Appearance → Themes → Add New → Upload Theme**.
3. Upload `ezwest-photography-v3.0.0.zip`, install it, and activate it.
4. Open **Appearance → EZWest Setup**.
5. Map restored pages or create the recommended Home, Gallery, About, Contact, Booking, and Blog pages.
6. Assign the logo and business details in **Appearance → Customize**.
7. Open **Settings → Permalinks** and save once.
8. Review the Production Readiness table before launch.

## Content setup

- Add public work under **Portfolio** and assign portfolio categories.
- Add private deliveries under **Client Galleries**, set a password, choose images, and enable downloads only when needed.
- Review incoming requests under **Booking Requests**.
- Use featured images on posts and portfolio projects for the best layouts and social previews.

## Migration safety

The setup wizard does not delete restored content. It preserves legacy builder content in post metadata before applying native templates. Keep the former theme and builder plugins installed but inactive until the replacement site has been verified and backed up.

## Documentation

- `INSTALLATION.md` — installation and initial configuration
- `USER-GUIDE.md` — daily content and client workflow
- `DEPLOYMENT-CHECKLIST.md` — staging and production verification
- `MIGRATION-GUIDE.md` — moving from the former Novo site
- `RELEASE-NOTES.md` — version 3.0.0 summary
- `CHANGELOG.md` — development history

## Support boundaries

This theme provides the website presentation and native request/gallery workflows. Reliable outbound email requires a correctly configured WordPress mail or SMTP service. Payment processing and real-time calendar synchronization require separately selected services or plugins.
