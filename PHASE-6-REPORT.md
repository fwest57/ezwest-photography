# EZWest Photography v3 — Phase 6 Report

Version: 3.0.0-phase6

## SEO and discoverability

- Added canonical URL fallbacks for public pages.
- Added page-aware meta descriptions.
- Added Open Graph and Twitter Card metadata.
- Added featured-image and custom-logo social sharing fallbacks.
- Added noindex rules for search, 404, and private client galleries.
- Removed private booking/contact storage types from WordPress XML sitemaps.
- Expanded JSON-LD into a connected graph for the business, website, posts, pages, and portfolio work.

The fallback metadata can be disabled through `ezwest_output_seo_meta` when a dedicated SEO plugin is active.

## Accessibility

- Improved mobile-menu focus handling.
- Added Escape-key restoration to the menu toggle.
- Added focus transfer for in-page skip and anchor links.
- Preserved visible focus outlines and reduced-motion behavior.
- Automatically protects links that open a new tab.

## Security and privacy

- Removed WordPress version and legacy discovery output.
- Added MIME-sniffing, referrer, permissions, and HTTPS transport headers.
- Added private no-store headers to client galleries.
- Prevented client-gallery indexing and archiving.
- Preserved all existing nonce, capability, validation, and sanitization checks.

## Performance

- Added explicit hero-image fetch priority.
- Added lazy-loading defaults for non-critical attachment images.
- Deferred theme-owned JavaScript.
- Removed the unused classic-theme stylesheet for logged-out visitors.
- Retained file-modification cache busting and conditional page assets.

## Validation

- PHP syntax validation completed for all theme PHP files.
- JavaScript syntax validation completed for all theme scripts.
- ZIP archive integrity validation completed after packaging.
