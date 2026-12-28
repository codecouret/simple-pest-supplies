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


### Contact Page Completion Checkpoint - 2026-12-17

Customer Support implementation:
- Three-column layout: 6/6 checks passed.
- Card content: 6/6 checks passed.
- Reusable Customer Support SVG shortcode implemented.
- Product, order and business account icons rendered.
- SVG runtime verification: 3/3 visible.
- Responsive CSS verification: 12/12 passed.
- Final Contact page inspection: 22/22 passed.

Application changes:
- functions.php: 73 added lines.
- style.css: 197 added lines.
- Total: 270 added lines.
- PHP syntax validation passed.
- Git diff validation passed.
- Sensitive file exclusion rules verified.

Contact page local construction and QA are complete.
As of December 17, the GitHub and recovery checkpoint remained in progress. Outstanding work was carried forward into the December 18 saving and recovery checkpoint.

Production requirements remain outstanding:
- Actual business contact information.
- Authenticated email sender and recipient.
- Production Turnstile credentials.
- Controlled production email delivery test.
- Privacy policy and form privacy link.

Local email safety controls must remain enabled.
No real customer data or live transactions are authorized.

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

### Updated Launch Roadmap

December 18:
- Complete documentation, GitHub and recovery checkpoint.

December 19:
- Complete policy integration preparation.
- Build remaining Equipment and Resources pages.
- Obtain and prepare the actual product catalog.

December 20:
- Implement product purchasing eligibility controls.
- Configure approved payment, shipping and tax settings.

December 21:
- Test checkout, inventory and order workflows.
- Review security and prepare production hosting.

December 22:
- Production preparation, client review and corrections.

December 23:
- Final verification and conditional launch.

The project is behind schedule.
Prioritize safe, functional ecommerce over cosmetic work.
Postpone live sales if critical launch requirements
cannot be satisfied.

### Outstanding Production Requirements

- Client approval of all five business policies.
- Actual business contact and legal entity information.
- Final product catalog, pricing, images and inventory.
- Verification of distribution permits and their scope.
- Product classification and restricted purchasing controls.
- Customer account strategy approval.
- Shipping, fulfillment and carrier arrangements.
- Payment processor approval and configuration.
- Sales tax configuration.
- Production hosting, domain and HTTPS.
- Authenticated business email and production Turnstile.
- Controlled email and transaction testing.
- Final homepage and About page content approval.
- Removal of test products and development placeholders.
- WooCommerce update review and regression testing.
- Final client approval.

Do not enable live transactions until all applicable
critical requirements have been verified.

Additional software expense reported today: $0.00.
Actual total project costs and labor costs require
separate financial reconciliation.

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

Last updated: December 18, 2026.

### Current Development Status

- Development foundation: complete.
- Branding and architecture: established.
- Homepage construction: complete; final content approval pending.
- About page: built; remaining final visual checks pending.
- Contact page local development: complete.
- Contact support cards: implemented and tested.
- Business policy draft development: 5 of 5 complete.
- Policy integration preparation: 4 of 6 checkpoints complete (66.7%).
- Website construction checkpoint: 50%.
- Formally closed project milestones: 3 of 8 (37.5%).
- Next construction milestone: 62.5%.

Progress percentages represent development checkpoints,
not production readiness.

### Business Policy Development

The following five policies have been created as drafts:

1. Privacy Policy.
2. Terms and Conditions.
3. Refund and Returns Policy.
4. Shipping and Delivery Policy.
5. Restricted Product Purchasing Policy.

All five drafts passed their reported responsive layout checks.
The reusable policy page CSS system is implemented.

No policy has received final client or legal approval.
Do not publish unfinished policies.

### Policy Integration Progress

- F.1: Policy inventory and URL verification complete.
- F.2: WordPress privacy page assignment reported complete.
- F.3: WooCommerce policy assignments inspected.
- F.4: Footer policy navigation preparation complete.
- F.5A: Contact form privacy verification complete.
- F.5B: WooCommerce Accounts & Privacy inspection pending.
- F.5C: Checkout policy preparation pending.
- F.6: Final integration safety verification pending.

Premature policy references were removed from the footer.
Restore functional policy links after approval and publication.

### Current Code and Safety Verification

- PHP syntax validation passed for functions.php.
- PHP syntax validation passed for header-search.php.
- PHP syntax validation passed for sps-email-safety.php.
- Reusable policy CSS section marker verified.
- Documentation whitespace issues corrected.
- CSS end-of-file newline corrected.
- Git whitespace validation passed.
- wp-config.php is ignored and untracked.
- WP_ENVIRONMENT_TYPE remains local.
- SPS_ALLOW_OUTBOUND_EMAIL remains false.
- Contact Form 7 skip_mail remains enabled.
- Development Turnstile test configuration retained.

These checks are not a comprehensive security audit.

### Current Saving and Recovery Checkpoint

Latest observed local HEAD and cached origin/main:
5e7b0a9.

The previous Contact page changes and current policy
CSS changes remain uncommitted.

Recovery copies of affected files and Git patches
were created on December 18, 2026.

Remaining checkpoint requirements:

1. Complete documentation and code review.
2. Screen changes for sensitive information.
3. Stage the six intended development files.
4. Commit and push to GitHub.
5. Verify local and live remote commit hashes.
6. Export the complete WordPress database.
7. Create a full website archive outside the webroot.
8. Verify archive integrity and backup checksums.
9. Record the verified checkpoint results.

Do not claim GitHub synchronization or complete
recovery until verification has passed.

### Additional Outstanding Requirements

- Complete the Equipment and Resources pages.
- Obtain and verify product labels and Safety Data Sheets (SDS).
- Verify applicable purchasing and recordkeeping requirements.
- Add the approved Privacy Policy link to the Contact form.
- Complete checkout and order workflow testing.
- Perform an isolated backup restoration test before production launch.

Backup checksum and archive integrity verification do not
constitute a successful restoration test.

### Exact Website Development Resume Point

Step 13.2F.5B - WooCommerce Accounts & Privacy verification.

After completing the saving and recovery checkpoint:

Open WordPress Dashboard > WooCommerce > Settings >
Accounts & Privacy.

Inspect the entire page, including:

- Guest checkout.
- Customer login and registration.
- Password setup options.
- Account erasure requests.
- Registration and checkout privacy notices.
- Personal data retention settings.

Do not change or save these settings until reviewed.

Mandatory customer accounts are a proposed strategy,
not an approved client requirement.

Do not enable automatic data deletion until the
applicable recordkeeping requirements are established.

Do not repeat completed Contact page or policy
draft construction tasks.

## VERIFIED DEVELOPMENT CHECKPOINT - 2026-12-18

This checkpoint supersedes earlier pending saving and
recovery status statements dated December 18 or earlier.

### Verified GitHub Checkpoint

- Branch: main.
- Development commit: 68b8a1941627a4ee06cf5f97a7a9c8d8de7d9630.
- Six intended files committed.
- Local and live remote hashes matched.
- Remote tracking reference matched.
- Working directory was clean.
- PHP syntax and Git formatting checks passed.

### Verified Recovery Backup

- Recovery folder: development-checkpoint-68b8a19.
- Database export: database.sql.
- Database size: approximately 6.4 MB.
- Exported database tables: 52.
- Critical database table checks: 5 of 5 passed.
- Website archive: website-files-175904.zip.
- Website archive size: approximately 102 MB.
- Critical website file checks: 14 of 14 passed.
- Archived media files: 137.
- ZIP integrity verification passed.
- Both SHA-256 checksum checks passed.
- Git directory excluded from the website archive.
- Backup files protected with restricted permissions.
- Total reported backup disk usage: 119 MB.

The website archive preserves development commit 68b8a19
and predates this final documentation closure entry.

### Remaining Recovery Requirements

- Isolated backup restoration testing remains pending.
- Encrypted off-device backup remains pending.
- Backup archives contain private configuration data.
- Never upload database exports or website backups to GitHub.

### Current Development Status

- Contact page local development: 100 percent.
- Business policy draft development: 100 percent.
- Policy integration preparation: 66.7 percent.
- Website construction checkpoint: 50 percent.
- Formally closed project milestones: 3 of 8.
- Next construction milestone: 62.5 percent.
- All five business policies remain unpublished.
- Production launch remains conditional.

### Exact Next Development Step

Step 13.2F.5B - WooCommerce Accounts & Privacy verification.

Open WordPress Dashboard > WooCommerce > Settings >
Accounts & Privacy.

Inspect all settings before making changes.
Do not enable automatic data deletion.
Do not enable live payments or outbound customer emails.
Do not repeat completed development tasks.

Target launch: December 23, 2026, subject to all
critical production and regulatory requirements.

The development backup is verified.
Final documentation commit and synchronization must
be verified before closing the saving checkpoint.


## VERIFIED DEVELOPMENT CHECKPOINT - 2026-12-23

This checkpoint supersedes earlier development status,
saving status, launch schedules and resume instructions.
Previous entries remain preserved as historical records.

### Completed Development

- WooCommerce Accounts and Privacy preparation completed locally.
- Guest checkout disabled as a proposed purchasing strategy.
- Customer account creation enabled.
- Automatic personal data deletion remains unconfigured.
- Registration and checkout privacy notices prepared.
- All five business policies remain in draft status.
- Equipment page constructed and responsive layout tested.
- Resources page constructed with six resource categories.
- Equipment and Resources SVG shortcode systems implemented.
- EPA, NYS DEC and OSHA resource links added.
- Resources contact and shopping CTA buttons added.
- Resources grid alignment corrected.
- Full-width charcoal footer background corrected.
- Contact page spacing retained by user decision.
- Reusable policy content width restored to 900px.
- Browser stylesheet delivery discrepancy resolved.
- Exact cause of the earlier stale stylesheet remains unconfirmed.

### Development Verification

- Equipment final checks: 16 of 16 reported passed by user.
- Resources responsive checks: 96 of 96 reported passed by user.
- Resources tested at desktop, tablet and mobile widths.
- Raw final Equipment and Resources test outputs were not retained.
- Privacy Policy desktop regression: 8 of 8 verified.
- Privacy Policy mobile regression remains pending.
- Remaining four policy page regressions remain pending.
- PHP syntax validation passed.
- Email safety module syntax validation passed.
- Git whitespace validation passed.
- Minor end-of-file formatting cleanup remains pending.

### Verified GitHub Checkpoint

- Branch: main.
- Development commit: f9a254708522b1a761c8aceb797dd23bc622f13e.
- Two intended child theme files committed.
- 473 insertions and 3 deletions.
- Local and live GitHub commit hashes matched.
- Working directory was clean.
- wp-config.php remains excluded from Git.
- No production deployment performed.

### Verified Recovery Backup

- Backup date: December 23, 2026.
- Recovery folder: development-checkpoint-f9a2547.
- Database export: database.sql.
- Database size: approximately 6.8 MB.
- Database tables: 52.
- Essential database table checks: 5 of 5 passed.
- Original and backup database files matched.
- Database SHA-256 checksum passed.
- Website archive: website-files-095131.zip.
- Website archive size: approximately 102 MB.
- Critical website file checks: 14 of 14 passed.
- Archived media files: 137.
- ZIP archive integrity verification passed.
- Website archive SHA-256 checksum passed.
- Git directory excluded from archive.
- Backup directory permissions: 700.
- Backup file permissions: 600.

The website archive preserves development commit f9a2547
and predates this documentation update.

### Remaining Recovery Requirements

- Commit and push this documentation update.
- Verify the final documentation commit against GitHub.
- Preserve updated documentation in the recovery folder.
- Create the final recovery checkpoint manifest.
- Verify final documentation and backup checksums.
- Isolated restoration testing remains pending.
- Encrypted off-device backup remains pending.
- Never upload database exports or private archives to GitHub.

### Current Project Milestones

- Development foundation: built.
- Branding and design: built, final approval pending.
- Website architecture: built.
- Homepage: built, final content approval pending.
- Business pages and product catalog: in progress.
- Ecommerce functionality: pending completion.
- Security and production deployment: pending.
- Final testing and launch: pending.

Construction milestone indicator: 50 percent.
Formally closed milestones: 3 of 8.
Next construction milestone: 62.5 percent.

These figures represent milestone counts, not measured
production readiness or percentage of remaining labor.

### Outstanding Production Requirements

- Obtain actual client business and contact information.
- Obtain approved product catalog, prices and inventory.
- Verify product labels and safety data sheets.
- Verify permits, licenses and purchasing eligibility.
- Implement restricted product purchasing controls.
- Confirm mandatory account strategy with client.
- Configure approved payment processing.
- Configure shipping rules and applicable taxes.
- Remove provisional free shipping where inappropriate.
- Remove test products before production launch.
- Complete checkout and order management testing.
- Review and approve all five business policies.
- Restore approved policy links in footer and checkout.
- Restore approved Privacy Policy link in Contact form.
- Configure production email and Turnstile credentials.
- Review pending software updates and compatibility.
- Complete security, hosting, domain and HTTPS configuration.
- Complete final client acceptance testing.
- Reconcile actual project expenses and labor costs.

### Revised Launch Position

The original December 23, 2026 launch target has not been met.
Do not launch until critical production, regulatory, security
and client approval requirements have been satisfied.

A revised launch date requires confirmation of outstanding
client information and remaining implementation work.

### Exact Next Development Step

First complete the December 23 documentation and recovery
checkpoint, including GitHub synchronization and manifest.

Then resume Step 13.3C.2I:

- Complete Privacy Policy mobile regression testing.
- Test the remaining four policy pages on desktop and mobile.
- Keep all five policies unpublished.
- Complete minor code formatting cleanup and validation.

After regression testing, proceed to Step 13.4:
Product Catalog Development.

Subsequent development priorities:

- Step 13.5: Restricted Product Purchasing.
- Step 13.6: Navigation and approved policy integration.
- Step 14: Payments, Shipping and Taxes.
- Step 15: Checkout and Order Management.
- Step 16: Security and Production Deployment.
- Step 17: Final Client Approval and Launch.

### Mandatory Continuation Rules

- Continue one controlled step at a time.
- Verify actual results before advancing.
- Do not rebuild completed Equipment or Resources pages.
- Do not repeat completed Accounts and Privacy preparation.
- Do not publish unapproved policies.
- Do not enable live payments or outbound customer emails.
- Preserve local email safety controls.
- Protect credentials and private backups.
- Prioritize safe commercial launch readiness.
- Update permanent documentation at significant milestones.
- Distinguish verified results from user-reported results.
- Do not assume access to local files or GitHub.

## POLICY REGRESSION COMPLETION - 2026-12-23

### Current Development Status

This checkpoint supersedes earlier pending policy regression
and formatting cleanup instructions.

### Completed Policy Layout Regression

All five policy pages completed desktop and mobile testing:

| Policy | Desktop | Mobile |
| --- | --- | --- |
| Privacy Policy | 8/8 | 8/8 |
| Terms and Conditions | 8/8 | 8/8 |
| Refund and Returns | 8/8 | 8/8 |
| Shipping and Delivery | 8/8 | 8/8 |
| Restricted Product Purchasing | 8/8 | 8/8 |

Total: 80/80 checks passed.
Console-verified checks: 24.
Developer-confirmed checks without supplied console output: 56.

Desktop testing used a viewport of at least 1025px.
Mobile testing used a 390px viewport.

Regression checks covered heading counts, content widths,
maximum widths, centered content, left-aligned text,
full-width footer and horizontal overflow.

All five policies remain unpublished.
Layout testing does not establish legal compliance.

### Completed Formatting Cleanup

Step 13.3C.2J completed.

Child theme functions.php:
20452 bytes to 20453 bytes.

Child theme style.css:
58708 bytes to 58709 bytes.

Exactly one final newline added to each file.
No functional PHP or CSS changes.

Both original files preserved in:
Backups/2026-12-23/formatting-before-cleanup-112101/

PHP syntax validation: PASS.
Email safety module syntax validation: PASS.
Git whitespace validation: PASS.
Approved file change verification: PASS.

### Recovery Status

December 23 recovery checkpoint completed.
Final recovery checksums: 7/7 PASS.
Final documentation copies: 4/4 PASS.
Backup size: approximately 120 MB.

The recovery checkpoint predates the formatting cleanup
and this policy completion record.

Isolated restoration testing remains pending.
Encrypted off-device backup remains pending.

### Current Git Status

Formatting cleanup and policy completion documentation
must be committed and synchronized before continuing.

### Next Development Step

After Git commit and remote verification:

Step 13.4 - WooCommerce Product Catalog Development.

Begin with a read-only catalog inventory and category audit.

Do not create unverified commercial product listings.
Do not assume product prices, availability, regulatory
classification, shipping eligibility or supplier approval.

The existing test product is development-only.

Subsequent steps:

13.5 - Restricted Purchasing Controls.
13.6 - Final Navigation Integration.
14 - Payments, Shipping and Taxes.
15 - Checkout and Order Testing.
16 - Security and Production Deployment.
17 - Final Client Approval and Launch.

### Project Progress

Policy layout regression: 100 percent.
Website construction milestone indicator: 50 percent.
Next construction milestone: 62.5 percent.

The original launch target was not met.
Production readiness remains incomplete.

### Safety Requirements

Keep all five policies unpublished pending approval.
Preserve outbound email safety controls.
Do not enable live payments.
Do not deploy to production.
Do not expose private configuration or backups.
Do not permit unverified restricted product purchases.

Continue one controlled development step at a time.


## INVENTORY PROTECTION REGRESSION COMPLETION - 2026-12-27

### Project identity

- Project: Simple Pest Supplies
- Developer: AnthraScale LLC
- Environment: Local development only
- Platform: WordPress and WooCommerce
- WooCommerce version: 11.3.1
- PHP version: 8.3.36
- Git branch: main
- Previous recovery checkpoint: 2c1a638
- Production deployment: Not authorized

### Defect SPS-DEF-001

Status: Technically resolved within tested cart scenarios.
Formal closure pending Git commit and remote verification.

Original observed behavior:
An excessive cart quantity could persist in the WooCommerce
cart session despite an insufficient inventory error.

Demonstration product:

- Product: Professional Pump Sprayer
- SKU: SPS-TEST-001
- Unit price: $89.99
- Managed stock: 10
- Backorders: Disabled
- Excessive requested quantity: 11
- Original invalid persisted subtotal: $989.89

The original defect did not establish that an invalid order
could successfully complete checkout.

### Implemented solution

Created Simple Pest Custom plugin version 1.0.0.

Source files:

- wp-content/plugins/simple-pest-custom/simple-pest-custom.php
- wp-content/plugins/simple-pest-custom/includes/inventory-validation.php
- wp-content/plugins/simple-pest-custom/tests/inventory-validation-test.php

Implementation includes:

- Dependency-aware plugin initialization.
- Server-side cart quantity increase validation.
- Preservation of previous validation failures.
- Managed inventory and backorder policy checks.
- Sold-individually and stock-status validation.
- Shared inventory aggregation.
- Held stock consideration.
- Current-order reservation exclusion.
- Conservative sequential cart-update validation.
- Corrective reduction and removal support.
- Validator-level malformed quantity handling.
- Native resulting-cart stock verification.
- Duplicate resulting-cart notice prevention.

Registered hooks:

- woocommerce_update_cart_validation
- woocommerce_update_cart_action_cart_updated

The resulting-cart verification reports native inventory
errors without independently rolling back cart mutations.

Native WooCommerce checkout validation remains responsible
for rejecting invalid inventory during classic checkout.

### Source integrity

- Plugin bootstrap: 69 lines.
- Inventory module: 324 lines.
- Permanent regression suite: 593 lines.
- Total: 986 lines.

All three files passed PHP syntax validation.

SHA-256 fingerprints:

Bootstrap:
c86e7adedd630d2740ace66002102d1e5bf97b422b78f19174574fce51d6412d

Inventory module:
7db3b6e2b3611af48e78f9b8276b3bfc7ec5af02360213c831c409e05f6196a1

Permanent regression suite:
255f04cc5378b8f3ad5ae45bc60faf80d9d562d1769d8a85102db103cc52a4f0

### Verified regression results

| Test suite | Passed |
|---|---:|
| Cart mutation and persistence | 64/64 |
| Isolated checkout runtime | 34/34 |
| Final browser session integrity | 15/15 |
| Permanent plugin regression rerun | 47/47 |
| Total selected assertions | 160/160 |

These counts exclude other preliminary checks and do not
represent 160 unique test scenarios.

Permanent regression coverage:

- Basic quantity validation: 9/9
- Inventory policy validation: 6/6
- Stock reservation logic: 6/6
- Shared inventory validation: 6/6
- Invalid cart recovery: 3/3
- Malformed input validation: 9/9
- Resulting-cart verification: 8/8

Permanent tests use simulated WordPress and WooCommerce
dependencies and do not prove live concurrent reservations.

### Actual storefront cart regression

| Starting quantity | Requested | Persisted | Result |
|---:|---:|---:|---|
| 2 | 11 | 2 | Rejected |
| 2 | 5 | 5 | Accepted |
| 5 | 10 | 10 | Accepted |
| 10 | 11 | 10 | Rejected |
| 10 | 2 | 2 | Accepted |

Independent server retrieval confirmed persistence.

Excessive boundary requests produced the custom inventory
error without a misleading cart update success notice.

Final verified browser state:

- Product quantity: 2
- Default quantity: 2
- Minimum quantity: 0
- Maximum quantity: 10
- Quantity increment: 1
- Subtotal: $179.98
- WooCommerce error notices: None
- Unexpected success notices: None
- Cart endpoint unchanged

### Native checkout validation

Installed WooCommerce source inspection confirmed:

- Checkout invokes native cart validation.
- Native stock validation considers aggregate and held stock.
- Inventory failures produce WooCommerce error notices.
- Classic checkout order creation requires zero error notices.

Isolated runtime validation used actual installed WooCommerce
classes, the demonstration product, an in-memory session
and an isolated cart.

Results:

- Quantity 2: Accepted, zero errors.
- Quantity 10: Accepted, zero errors.
- Quantity 11: Rejected, one inventory error.
- Corrective quantity 2: Accepted, zero errors.

The error-count portion of the native order creation gate
was evaluated successfully.

Full checkout processing and order creation were not invoked.
No payment was submitted.

Original runtime references were restored.
Product stock and price remained unchanged.
Final browser cart integrity passed 15/15.

### Recovery and safety

Previous full recovery checkpoint:

Backups/2026-12-25/pre-inventory-protection-2c1a638

Database export and website archive integrity were verified
during checkpoint creation.

Full restoration and off-device backup verification remain
outstanding.

All three plugin fingerprints matched before and after
the final permanent regression execution.

Local outbound email remains disabled.

### Development shell compatibility

The initial documentation update stopped during preflight
because of likely Zsh scalar word-splitting incompatibility.

Recovery preflight confirmed no tracked or staged changes,
no partial documentation records and intact plugin sources.

Future multi-file scripts should explicitly use Bash with
properly quoted arrays, compatible with macOS Bash 3.2.

### Outstanding requirements

- Responsive purchasing and quantity-control usability.
- Hidden duplicate quantity-input validation issue.
- Production packaging exclusion of development tests.
- Full checkout integration testing.
- Concurrent purchasing and actual stock reservation testing.
- Verified commercial product specifications and images.
- Supplier, pricing and fulfillment approval.
- Restricted product purchasing and regulatory controls.
- Payment, shipping and taxation configuration.
- Production security and deployment verification.
- Client and legal policy approval.

No production readiness claim is made.

### Project progress

- Inventory technical regression: 9/9 stages complete.
- Inventory defect: Technically resolved in tested scope.
- Formal milestone closure: Documentation and Git pending.
- Custom plugin milestone: Approximately 75% before closure.
- Professional product page: Approximately 40%.
- Product catalog development: Approximately 50%.
- Overall website construction: Approximately 50%.

Construction percentages are planning estimates, not
production-readiness measurements.

### Exact continuation point

Current step:
13.4E.5E.6E.3H.1B - Corrected documentation update.

Next steps:

1. Verify documentation changes and recovery backups.
2. Stage only approved plugin and documentation files.
3. Review staged changes and source fingerprints.
4. Commit the inventory protection implementation.
5. Push and verify the remote GitHub checkpoint.
6. Formally close SPS-DEF-001 within its tested scope.
7. Resume 13.4E.5F - Responsive purchasing functionality.

Responsive testing must cover desktop, tablet and mobile,
including quantity controls, cart totals, overflow,
AJAX behavior and hidden input validation.

Continue one controlled step at a time.
Verify each result before proceeding.
Protect local data, credentials and production systems.

## INVENTORY RECOVERY CHECKPOINT SECURED - 2026-12-27

### Final milestone status

- Inventory recovery checkpoint milestone: COMPLETE.
- SPS-DEF-001: RESOLVED within the tested cart-update scope.
- Technical regression: 9/9 phases completed.
- Selected regression assertions: 160/160 passed.
- Permanent inventory regression suite: 47/47 passed.
- The selected assertion count includes repeated checks.
- Local Git staging and commit: verified.
- GitHub push and independent remote verification: verified.
- Local and remote branches synchronized.
- Working tree clean at inventory checkpoint completion.

### Verified inventory recovery commit

- Branch: main
- Previous commit: 2c1a6386668a4c4876e59b4ec30a26ee09d39ed0
- Inventory commit: 0f0a17e2b538348428fd0a7834f8db09afa43bdc
- Commit message: Implement server-side inventory protection and regression coverage
- Seven files committed.
- 2014 insertions and zero deletions.

### Outstanding production requirements

- Full checkout and order lifecycle integration testing.
- Concurrent inventory reservation testing.
- Responsive cart and purchasing regression.
- Hidden duplicate quantity-input usability investigation.
- Exclude development regression tests from production packaging.
- Complete commercial product and regulatory verification.
- Complete payment, shipping, tax and security configuration.
- Verify full backup restoration and off-device recovery.

The inventory checkpoint does not constitute production approval.
No checkout order or payment was submitted during milestone closure.

### Exact continuation point

- Complete documentation-only Git checkpoint and remote verification.
- Resume Step 13.4E.5F: Responsive Purchasing Functionality.
- Begin with desktop purchasing baseline inspection.
- Continue tablet and mobile purchasing regression.
- Investigate hidden duplicate quantity-input behavior.
- Complete final purchasing regression.
- Continue professional product information and specifications.

Continue one controlled step at a time.
Do not repeat completed inventory implementation or regression work
unless source changes or new evidence require it.


## DEVELOPMENT CHECKPOINT - 2026-12-28

### Overall status

- Estimated website construction: 70%.
- This estimate is not a production-readiness certification.
- Development remains local through MAMP.
- Coming Soon must remain enabled.
- No real customer transactions authorized.

### Product catalog infrastructure

- Seven parent categories and 25 child categories established.
- Eight global product attributes established.
- 53 attribute terms configured.
- Master product catalog workbook preserved.
- CSV product import workflow demonstrated successfully.
- One published development product and five draft demo products.
- All demonstration products remain unauthorized for commercial sale.

### Professional product and shop design

- Professional product page template constructed.
- Product description and technical specification structure established.
- Branded Shop banner configured.
- Product cards and responsive catalog layout configured.
- Shop category navigation established.
- Price, availability, application method and target pest filter blocks configured.
- Application Method filter displayed Spraying on storefront.
- Left sidebar adjustment reported complete by developer.
- Final visual confirmation and functional filter regression remain pending.

### Responsive cart quantity protection

- Custom cart-quantity.js implementation created.
- Cart-specific script registration added to child theme functions.php.
- Single-product responsive quantity synchronization tested.
- Hidden duplicate quantity input validation addressed.
- Invalid quantity and cart update recovery tested.
- Quantity 2 and subtotal $179.98 confirmed after refresh.
- SPS-DEF-003 remains open pending remaining edge-case tests.
- Multi-product, sold-individually and AJAX replacement coverage pending.
- Server-side inventory validation remains required.

### Next development phase

Step 13.5A - Restricted Product Purchasing Infrastructure.

Proposed classifications:
- Standard.
- Restricted.
- Pending verification.

Unverified classifications must fail closed.
Purchasing authorization must be enforced server-side.
Applicable regulatory requirements and product documentation
must be verified before commercial use.

### Remaining roadmap

1. Restricted purchasing and customer eligibility.
2. Navigation and catalog refinements.
3. Payments, shipping and tax configuration.
4. Checkout, accounts and order lifecycle.
5. Security, hosting and deployment.
6. Final regression and client acceptance.

### Launch planning

- Revised conditional target: January 10, 2027.
- Available development time: 2-3 hours per day.
- Client product information and approvals remain dependencies.
- No live launch until required safety and commercial checks pass.
