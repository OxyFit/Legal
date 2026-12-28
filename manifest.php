<?php
/**
 * OxyFit Legal — policy manifest.
 * All policies are publication-ready drafts and require legal review before publication.
 */
return [
    'siteVersion' => '2.1.0',
    'ecosystemRelease' => '2026.12.27',
    'version' => '2.1.0',
    'effectiveDate' => '2026-12-27',
    'lastUpdated' => '2026-12-27',
    'reviewStatus' => 'Draft for legal review — not yet approved for final publication',
    'company' => [
        'product' => 'OxyFit',
        'legalName' => 'CONZEX GLOBAL PRIVATE LIMITED',
        'cin' => 'U62090PN2024PTC233073',
        'website' => 'https://www.conzex.com',
        'productWebsite' => 'https://www.oxyfit.org',
        'docs' => 'https://docs.oxyfit.org',
        'contactEmail' => 'enquiry@oxyfit.org',
    ],
    'revisions' => [
        ['version' => '2.1.0', 'date' => '2026-12-27', 'status' => 'Draft for legal review', 'summary' => 'OxyFit-specific policy set aligned with the 2.1.0 software release and prepared for legal review.'],
    ],
    'policies' => [
        'privacy' => [
            'title' => 'Privacy Policy',
            'nav' => 'Privacy Policy',
            'icon' => 'privacy_tip',
            'summary' => 'How OxyFit handles personal data for subscribing businesses, their members, website visitors and demo users.',
            'file' => 'privacy.md',
        ],
        'terms' => [
            'title' => 'Terms & Conditions',
            'nav' => 'Terms & Conditions',
            'icon' => 'gavel',
            'summary' => 'The terms that apply when a business subscribes to OxyFit or uses the OxyFit website and demo.',
            'file' => 'terms.md',
        ],
        'cookies' => [
            'title' => 'Cookie Policy',
            'nav' => 'Cookie Policy',
            'icon' => 'cookie',
            'summary' => 'How OxyFit uses cookies and similar storage for sign-in, security, preferences and form protection.',
            'file' => 'cookies.md',
        ],
        'data-processing' => [
            'title' => 'Data Processing & Protection',
            'nav' => 'Data Processing & Protection',
            'icon' => 'security',
            'summary' => 'How OxyFit processes customer data, supports data protection requests and protects tenant isolation.',
            'file' => 'data-processing.md',
        ],
        'subscription-billing' => [
            'title' => 'Subscription & Billing',
            'nav' => 'Subscription & Billing',
            'icon' => 'receipt_long',
            'summary' => 'How OxyFit subscriptions, branch add-ons, billing cycles, taxes and renewals are quoted and invoiced.',
            'file' => 'subscription-billing.md',
        ],
        'refund-cancellation' => [
            'title' => 'Refund & Cancellation',
            'nav' => 'Refund & Cancellation',
            'icon' => 'currency_exchange',
            'summary' => 'How cancellations, non-renewal, billing adjustments and refund requests are handled.',
            'file' => 'refund-cancellation.md',
        ],
        'acceptable-use' => [
            'title' => 'Acceptable Use Policy',
            'nav' => 'Acceptable Use',
            'icon' => 'rule',
            'summary' => 'The standards that apply to use of OxyFit so every workspace remains safe, lawful and reliable.',
            'file' => 'acceptable-use.md',
        ],
        'security' => [
            'title' => 'Security & Responsible Disclosure',
            'nav' => 'Security & Responsible Disclosure',
            'icon' => 'shield_lock',
            'summary' => 'How OxyFit approaches security and how researchers can report vulnerabilities responsibly.',
            'file' => 'security.md',
        ],
        'contact' => [
            'title' => 'Contact & Legal Enquiries',
            'nav' => 'Contact & Legal Enquiries',
            'icon' => 'contact_support',
            'summary' => 'How to contact OxyFit about legal, privacy, security and billing matters.',
            'file' => 'contact.md',
        ],
    ],
];
