## 1. Our approach

Security is a shared responsibility between OxyFit and each subscribing business. OxyFit is designed with multi-tenant isolation, server-side role and branch authorisation, password hashing, session controls, CSRF protection, invisible signed form tokens, rate limiting, audit logging, encrypted storage of sensitive configuration secrets and payment verification controls.

We do not claim certifications, audit attestations or regulatory compliance unless those have been independently verified and expressly stated in a signed agreement. Security is reviewed and improved as the product evolves, and deployment security also depends on hosting configuration, patching, TLS and customer administration.

## 2. Deployment responsibilities

Customers and hosting operators should keep PHP, the web server, database and operating system patched, enforce HTTPS, protect configuration files and database backups, use strong unique administrator credentials, enable MFA where available, restrict server and database access, and monitor logs. The application key and database credentials must be kept confidential and backed up securely.

## 3. Reporting a vulnerability

If you believe you have found a security issue, please email enquiry@oxyfit.org with a clear subject such as "Security disclosure". Include enough detail to reproduce and understand the issue, such as the affected page or endpoint, steps to reproduce, impact and any supporting screenshots or requests. Please do not include another person's private data, credentials or production member records.

Do not access, modify or delete data that does not belong to you, do not disrupt the service, and do not publicly disclose the issue before we have had a reasonable opportunity to investigate and respond. We will acknowledge reports where possible and work with researchers acting in good faith. We do not currently operate a paid bug-bounty programme unless separately announced in writing.

## 4. What to expect

We review reports in good faith and may ask for clarification or reproduction details. Remediation timelines depend on severity, complexity and deployment considerations. We may credit researchers with their permission where appropriate.

## 5. Out of scope

Reports based solely on automated scanner output without a demonstrated impact, social engineering of customers or staff, physical attacks, denial-of-service testing against production, or issues in third-party services outside our control are generally out of scope unless they demonstrate a concrete OxyFit security impact.

## 6. Contact

Use the details in [Contact & Legal Enquiries](contact) for general security enquiries.
