# OxyFit Legal Site Changelog

Repository: https://github.com/OxyFit/Legal — site versioning is independent from legal policy versions.

## [Unreleased]
- Synced the shared domain configuration helper with Core/Public/Docs: Application Base URL validation accepts concrete HTTPS public tenant subdomains `https://<subdomain>.oxyfit.app` while continuing to reject apex, nested, non-HTTPS, malformed, literal `*` and reserved-label hosts. Policy content and draft notices are unchanged.

## [2.1.0] — 2026-12-27 — Ecosystem release 2026.12.27 — Policy set 2.1.0
- Aligned the Legal site software version and the displayed policy-set version with Core, Public and Docs (`2.1.0`); policies remain drafts pending qualified legal review.
- Rebuilt header/footer to match Public design language; header contains only Contact/About/Bug Tracker plus policy version badge.
- Removed all legal policy links from the main header; policy navigation remains in the sidebar and Terms/Privacy/Cookies live only in the footer legal section.
- Removed duplicate ownership/CIN blocks from the sidebar, home hero and body; exact CONZEX copyright wording and CIN now appear only in the footer copyright section.
- Renamed the Legal header CTA to Contact Us and resolved all Contact links to https://www.oxyfit.org/contact.
- Added Documentation link and compatibility evidence; preserved all separate policy URLs, revision history, print action and draft legal-review notices.
- Replaced Legal logos, icons and favicons with official OxyFit Brandkit source assets, bundled only the 19 Brandkit source files (five official backgrounds, default avatar, finance/presentation/Word templates and logo preview reference), applied the official brand hero background and added a Brand kit link in the footer Resources column.
- Aligned brand ink (`#0F172B`), brand red (`#DA092D`), Plus Jakarta Sans typography and maximum 10px radius with Core, Public and Docs.
- Policy content still requires qualified legal review before publication; draft notices remain in place.

## [1.0.0] — 2026-12-25 — Ecosystem release 2026.12.25 — Policy set 2.1.0
- Initial OxyFit-specific draft policy set and standalone Legal site.
