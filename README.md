# OxyFit Legal

Standalone public policy site for **https://legal.oxyfit.org**.

Repository: `https://github.com/OxyFit/Legal`

## Structure

- `index.php` — self-contained front controller and Markdown renderer for all policy pages.
- `manifest.php` — version, effective/last-updated dates, company details, revision history and policy catalogue.
- `content/*.md` — OxyFit-specific policy sources (never served directly).
- `assets/legal.css`, `assets/legal.js` — shared OxyFit visual language, responsive layout, print styles and mobile navigation.
- `_domains.php` — copy of the central OxyFit domain configuration for standalone hosting.
- `.htaccess` — cPanel/Hostinger/LiteSpeed/Apache routing and security headers.

## Pages

- `/` — Legal overview, company ownership details and revision history
- `/privacy`
- `/terms`
- `/cookies`
- `/data-processing`
- `/subscription-billing`
- `/refund-cancellation`
- `/acceptable-use`
- `/security`
- `/contact`

## Deployment

Upload the contents of this folder to the document root for `legal.oxyfit.org` (or configure the subdomain document root to this folder). No database, build step, Node.js, Redis or daemon is required. PHP 8.1+ is recommended.

Upload `index.php`, `manifest.php`, `_domains.php`, `assets/` and `content/` (markdown sources are blocked from HTTP by `.htaccess` and by the front controller). Ensure the host document root is the `legal/` directory, not a parent folder.

## Publication status

The policy set is an OxyFit-specific draft for **legal review** before final publication. Do not remove the review notices until qualified counsel has approved the policies and the revision history/effective dates have been updated.
