# SIMPLE PEST SUPPLIES
## Master Project Plan

Document version: 1.0.0
Last updated: December 17, 2026
Project developer: AnthraScale LLC
Project status: Active development
Target launch: December 23, 2026
Launch status: Conditional on testing and client approval

---

## 1. BUSINESS OBJECTIVE

Build a professional B2B ecommerce website for
Simple Pest Supplies, serving pest control businesses
in New York.

Primary objectives:

- Establish a professional online presence.
- Sell pest control products and equipment.
- Provide public product pricing.
- Support professional purchasing requirements.
- Generate customer inquiries.
- Provide product information and customer support.
- Establish a secure, scalable ecommerce foundation.
- Create a future opportunity for AnthraScale AI integration.

AnthraScale AI services are separate from the initial
ecommerce development scope.

## 2. PROJECT MANAGEMENT RULES

- Work one controlled step at a time.
- Inspect existing files before modifying them.
- Verify changes before proceeding.
- Do not repeat completed tasks unnecessarily.
- Protect credentials and customer information.
- Never expose production systems to development tests.
- Prioritize launch-critical functionality.
- Report completed milestones and remaining blockers.
- Update documentation at significant checkpoints.
- Never classify unverified functionality as tested.
- Preserve GitHub and database recovery checkpoints.
- Keep development and production environments separate.

Developer availability: approximately 2-3 hours daily.

## 3. CLIENT REQUIREMENTS

Confirmed or reported:

- Business name: Simple Pest Supplies.
- Target market: professional pest control businesses.
- Primary market: New York.
- Existing website: none at project commencement.
- Existing logo retained.
- Product pricing publicly visible.
- Client reports possessing pesticide distribution permits.
- Permit documentation and applicable scope remain unverified.

Outstanding client requirements:

- Complete product catalog.
- Product prices and inventory.
- Product descriptions and images.
- Manufacturer labels and safety data sheets.
- Product purchasing restrictions.
- Verified distribution permits.
- Shipping and fulfillment arrangements.
- Business telephone number.
- Business email address.
- Business address and operating hours.
- Domain and hosting ownership.
- Payment processor approval.
- Tax collection requirements.
- Approved business and privacy policies.
- Final website approval.

Public pricing does not imply unrestricted purchasing.

## 4. TECHNOLOGY STACK

Platform:
- WordPress
- WooCommerce
- Blocksy parent theme
- Custom Simple Pest Supplies child theme
- Contact Form 7
- Cloudflare Turnstile

Development languages:
- HTML
- CSS
- JavaScript
- PHP
- SQL

Development tools:
- Visual Studio Code
- MAMP
- phpMyAdmin
- Git
- GitHub

Local environment:
- Intel iMac
- macOS Big Sur 11.7.11
- Apache
- PHP 8.3.36
- MySQL

Project directory:
/Applications/MAMP/htdocs/simple-pest-supplies

Local website:
http://localhost:8888/simple-pest-supplies/

Database name:
simple_pest_supplies

GitHub repository:
codecouret/simple-pest-supplies

Primary branch:
main

The local environment is for development only.
Do not store real customer information in it.

## 5. BRAND IDENTITY

Original client logo retained.

Brand colors:

- Primary green: #56852D
- Dark green: #416722
- Charcoal: #292929
- Body text: #454545
- Border: #E2E2E2
- Light gray: #F5F5F5
- Sage background: #E9EEE5
- White: #FFFFFF

Typography:

- Headings: Montserrat
- Body: Inter
- Buttons: Inter

Proposed slogan:
Professional Supplies. Professional Results.

Design principles:

- Professional B2B appearance.
- Clean typography.
- Consistent spacing.
- Accessible color contrast.
- Responsive desktop, tablet and mobile layouts.
- Reusable design components.
- Clear customer navigation.

Client approval of final branding and imagery remains pending.

## 6. WEBSITE ARCHITECTURE

Primary navigation:

- Home
- Shop
- Equipment
- Resources
- About
- Contact

WooCommerce pages:

- Cart
- Checkout
- My Account

Required policy pages:

- Privacy Policy
- Terms and Conditions
- Returns and Refunds Policy
- Shipping Policy
- Restricted Purchasing Policy

Product categories:

- Insect Control
- Rodent Control
- Equipment
- Safety and PPE
- Traps and Monitoring
- Application Supplies

Category structure remains subject to actual catalog review.

## 7. CUSTOM DEVELOPMENT ARCHITECTURE

Child theme:

wp-content/themes/simple-pest-child/

Primary files:

- style.css
- functions.php
- templates/header-search.php

Custom mandatory safety plugin:

wp-content/mu-plugins/sps-email-safety.php

Reserved custom plugin directory:

wp-content/plugins/simple-pest-custom/

Reusable button classes:

- sps-button-primary
- sps-button-secondary
- sps-cta-primary
- sps-cta-secondary

Existing custom shortcodes:

- sps_product_search
- sps_product_categories
- sps_trust_icon
- sps_resource_icon
- sps_footer_icon
- sps_footer_contact
- sps_value_icon
- sps_contact_information

Child theme stylesheet versioning uses file modification
time to reduce stale browser CSS during development.

## 8. HOMEPAGE DEVELOPMENT

Homepage construction completed.

Sections:

- Professional hero.
- Trust and business benefits.
- Product categories.
- Featured products.
- Company introduction.
- Customer resources.
- Global footer.

Primary CSS classes:

- sps-hero
- sps-hero-image
- sps-trust-section
- sps-trust-columns
- sps-category-section
- sps-featured-section
- sps-about-section
- sps-about-columns
- sps-about-image
- sps-about-benefits
- sps-resources-section
- sps-resources-grid
- sps-resource-card

Product search supports WooCommerce product searches.

Desktop, tablet and mobile navigation tested.

Homepage responsive checks were reported as passed.

Outstanding:

- Replace or approve illustrative generated imagery.
- Confirm actual product catalog.
- Verify footer contact information.
- Complete policy links.
- Verify final responsive layout with actual inventory.
- Remove test products before production.

## 9. ABOUT PAGE DEVELOPMENT

About page construction completed.

Sections:

- Company hero.
- Who We Are.
- Our Mission.
- Company values.
- Customer call to action.

Primary CSS classes:

- sps-about-hero
- sps-who-we-are
- sps-who-we-are-columns
- sps-mission-section
- sps-values-grid
- sps-value-card
- sps-about-cta

Company values:

- Quality First
- Customer Commitment
- Business Success

Responsive image layout tested.

CTA checks reported passed.

Page-specific vertical spacing corrected.

Outstanding final checks:

- Confirm CTA-to-footer spacing visually.
- Confirm value cards have single borders.
- Confirm no mobile overflow or footer clipping.
- Replace or approve illustrative company imagery.

## 10. CONTACT PAGE DEVELOPMENT

Contact page ID: 26

Contact Form 7 form ID: 379

Form name:
Simple Pest Supplies - Customer Inquiry

Completed sections:

- Contact hero.
- Business contact information.
- Customer inquiry form.
- Privacy acknowledgment.
- Development spam protection.
- Email safety controls.

Primary CSS classes:

- sps-contact-hero
- sps-contact-section
- sps-contact-columns
- sps-contact-information
- sps-contact-info-row
- sps-contact-info-icon
- sps-contact-info-content
- sps-contact-form-card
- sps-inquiry-form
- sps-form-privacy
- sps-contact-support

Required form fields:

- Full Name
- Email Address
- Subject
- Message
- Privacy acknowledgment

Optional form fields:

- Company Name
- Phone Number

Inquiry categories:

- Product Questions
- Equipment Inquiries
- Order Support
- Business Accounts
- General Inquiry

Contact form development testing:

- Valid submission: 5/5 checks reported passed.
- Required field validation: passed.
- Invalid email validation: passed.
- Optional field validation: passed.
- Privacy acknowledgment browser enforcement: passed.
- Server-side spam rejection: passed.
- Restored simulated submission: passed.

Observed server rejection status:
spam

Observed restored submission status:
mail_sent

The mail_sent response represents simulated success.
Actual email delivery has not been tested.

Customer Support section foundation:

- Group block created.
- CSS class: sps-contact-support
- Background: #E9EEE5
- Label: DEDICATED TO YOUR BUSINESS
- Heading: How Can We Help?
- Green separator.
- Introductory paragraph added.

Foundation completion reported by developer.

Remaining Customer Support cards:

- Product Questions
- Order Support
- Business Accounts

Contact page progress: 62.5 percent
Completed tracked tasks: 5 of 8

Remaining Contact page work:

- Build and style Customer Support cards.
- Complete final responsive and functional inspection.
- Create final GitHub and database checkpoint.

## 11. EMAIL SAFETY ARCHITECTURE

Mandatory safety plugin:

wp-content/mu-plugins/sps-email-safety.php

Development configuration:

WP_ENVIRONMENT_TYPE = local
SPS_ALLOW_OUTBOUND_EMAIL = false

Outbound WordPress email is blocked unless:

- Environment explicitly equals production.
- WordPress environment resolves to production.
- Outbound email authorization is explicitly Boolean true.

Safety enforcement uses the pre_wp_mail filter.

Testing completed:

- Isolated regression tests: 12/12 passed.
- WordPress runtime tests: 6/6 passed.
- Total email safety checks: 18/18 passed.

Contact Form 7 Additional Settings:

skip_mail: on

This provides a separate development safety layer.

Do not disable these protections during development.

The tested scope covers the WordPress mail pathway.
External services that bypass wp_mail require separate
safety assessment.

Production email requirements:

- Verified business recipient.
- Authenticated sender domain.
- Approved email delivery configuration.
- Controlled production authorization.
- Successful delivery and failure testing.
- Removal of skip_mail only when authorized.

## 12. CLOUDFLARE TURNSTILE

Native Contact Form 7 integration configured.

Public dummy credentials used for local development.

Testing completed:

- Browser verification success.
- Server-side rejection with failing test secret.
- Restored simulated submission with passing test secret.

Dummy credentials are not production protection.

Production requirements:

- Client-owned Cloudflare configuration.
- Real domain-specific credentials.
- Production spam rejection testing.
- Review of rate limiting and abuse prevention.

Never publish private production credentials.

## 13. WOOCOMMERCE STATUS

WooCommerce installed and active.

Development product:

Professional Pump Sprayer
SKU: SPS-TEST-001
Price: $89.99

This is a test product, not confirmed inventory.

Remove test inventory before production.

Outstanding:

- Actual product catalog.
- Product images and documentation.
- Inventory configuration.
- Purchasing restrictions.
- Customer eligibility verification where required.
- Payment gateway.
- Shipping configuration.
- Tax configuration.
- Checkout testing.
- Order management testing.
- Refund testing.

WooCommerce update notification observed.

Update deferred until backup, compatibility review
and controlled regression testing.

Do not enable live transactions before approval.

## 14. GIT AND REPOSITORY SECURITY

Private GitHub repository:

codecouret/simple-pest-supplies

Git uses an allowlist-based ignore configuration.

Custom code is tracked.
WordPress core and third-party plugins are excluded.

Sensitive files must remain excluded:

- wp-config.php
- Environment files
- Database exports
- Private keys
- Credentials
- Logs
- Backup archives

Latest verified development code checkpoint:

7ca6cc3

Commit description:

Implement Contact page and fail-closed email safety controls

GitHub does not preserve WordPress database content.

Never treat a Git commit as a complete website backup.

## 15. BACKUP AND RECOVERY

Latest verified recovery checkpoint:

December 17, 2026

Backup directory:

~/Documents/Simple Pest Supplies/Backups/2026-12-17/

Database backup:

database.sql

Size: approximately 6.0 MB
Database tables: 52

Database verification:

- Restricted file permissions.
- Original export comparison passed.
- SHA-256 verification passed.

Website backup:

website-files-131901.zip

Size: approximately 102 MB
Uploaded media files: 137
Critical website files verified: 8/8

Website verification:

- ZIP integrity passed.
- SHA-256 verification passed.
- Git directory exclusion passed.
- Restricted file permissions.

Verification manifests:

- database-verification.txt
- website-verification.txt

Configuration backup also preserved separately.

Backup integrity milestone: 100 percent.

Remaining recovery requirements:

- Full restoration test.
- Encrypted off-device backup.
- New database backup after subsequent page changes.

The December 17 backup predates the latest Customer
Support section foundation.

Backup archives contain sensitive configuration.
Never upload them to GitHub or publicly share them.

## 16. PROJECT MILESTONES

Milestone 1: Development foundation
Status: Completed.

Milestone 2: Branding and research
Status: Development decisions completed.
Client approval and research verification outstanding.

Milestone 3: Website architecture
Status: Completed.

Milestone 4: Homepage
Status: Built and tested.
Final content and approval outstanding.

Milestone 5: Business pages and catalog
Status: In progress.

Milestone 6: Ecommerce functionality
Status: Pending completion.

Milestone 7: Security and production deployment
Status: Partially implemented.

Milestone 8: Final testing and launch
Status: Pending.

Formally closed milestone count: 3 of 8.
Formal milestone progress: 37.5 percent.

Including homepage construction: 4 of 8.
Construction checkpoint: 50 percent.

These percentages represent milestone counts,
not measured production readiness.

## 17. LAUNCH ROADMAP

December 17:
- Complete Contact page.
- Establish permanent project documentation.
- Begin remaining business pages as time permits.

December 18:
- Product catalog and purchasing restrictions.
- Outstanding business pages and policies.

December 19:
- Payments, shipping and tax configuration.

December 20:
- Checkout, inventory and security testing.

December 21:
- Hosting, deployment and integration testing.

December 22:
- Client review and corrections.

December 23:
- Final approval and conditional launch.

Schedule is compressed and subject to client dependencies.
Do not sacrifice security or regulatory requirements
to meet the target date.

## 18. PROJECT FINANCIAL TRACKING

Current development software stack uses free tools.

No additional software expense recorded for today's
backup, safety testing or documentation work.

Actual total project expenses require reconciliation.

Proposed commercial terms previously discussed:

- Website development: $12,500
- Maintenance: $299 per month
- Future AnthraScale service: $199-$499 per month
- Optional marketing: $750-$1,500 per month

These are proposals, not confirmed contracted revenue.

Hosting, domain, payment processing and other production
expenses remain subject to confirmation.

## 19. PRODUCTION LAUNCH BLOCKERS

- Verified client business information.
- Product catalog and inventory.
- Regulatory and purchasing eligibility review.
- Approved product labels and safety documentation.
- Payment processor approval.
- Shipping and tax configuration.
- Production hosting and domain.
- HTTPS and production security configuration.
- Approved legal and privacy policies.
- Authenticated production email.
- Production Turnstile credentials.
- Complete checkout and order testing.
- Backup restoration testing.
- Client approval.

## 20. PROJECT CONTINUITY

Documentation files:

- README.md
- PROJECT_MASTER_PLAN.md
- PROJECT_HANDOFF.md
- CHANGELOG.md

Update documentation after significant milestones
and before transitioning to a new conversation.

A new conversation must review the Master Project Plan
and Project Handoff before continuing development.

GitHub preserves custom code and documentation.
Database and website backups preserve site state.

All three layers must be maintained.

## 21. CURRENT DEVELOPMENT POSITION

Documentation has been created and is undergoing
final verification and GitHub publication.

Next website development task:

Step 12.2E.2
Build the three Customer Support cards.

- Product Questions
- Order Support
- Business Accounts

Do not recreate the existing section foundation.

Contact page progress: 62.5 percent.

Before resuming website development, confirm that
the documentation checkpoint has been committed
and pushed successfully.

Continue one controlled step at a time.

END OF MASTER PROJECT PLAN
