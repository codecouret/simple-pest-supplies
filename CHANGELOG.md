# SIMPLE PEST SUPPLIES
## Project Changelog

Maintained by: AnthraScale LLC
Last updated: December 17, 2026
Project status: Active development
Target launch: December 23, 2026

## Changelog Rules

- Record significant development changes.
- Record completed milestones and verification results.
- Record security improvements and corrections.
- Record GitHub commits and recovery checkpoints.
- Distinguish verified results from reported completion.
- Document outstanding issues and production blockers.
- Never include passwords, credentials or customer data.
- Add new dated entries above older entries.

---

## 2026-12-17

### Project Continuity

Added or initiated:

- PROJECT_MASTER_PLAN.md
- PROJECT_HANDOFF.md
- CHANGELOG.md

Purpose:

- Preserve development history.
- Maintain permanent project documentation.
- Enable continuation across ChatGPT conversations.
- Prevent duplication of completed development tasks.
- Preserve technical decisions and security requirements.

Documentation verification and GitHub publication
remain pending.

### Contact Page Development

Implemented:

- Contact hero section.
- Business contact information section.
- Customer inquiry form.
- Responsive form styling.
- Required and optional form fields.
- Privacy acknowledgment.
- Cloudflare Turnstile integration.

Contact page ID: 26
Contact Form 7 ID: 379

Contact form name:

Simple Pest Supplies - Customer Inquiry

### Email Safety

Added mandatory safety plugin:

wp-content/mu-plugins/sps-email-safety.php

Implemented fail-closed outbound WordPress email policy.

Local configuration:

WP_ENVIRONMENT_TYPE = local
SPS_ALLOW_OUTBOUND_EMAIL = false

Contact Form 7 development configuration:

skip_mail: on

Updated Git allowlist to include the mandatory
email safety plugin.

Sensitive configuration remains excluded.

### Email Safety Verification

Isolated regression tests:

12 of 12 passed.

WordPress runtime tests:

6 of 6 passed.

Total:

18 of 18 passed.

Verified scope:

WordPress outbound mail safety policy and filter.

External services bypassing wp_mail have not
been independently tested.

### Contact Form Testing

Completed development tests:

- Valid customer inquiry.
- Required field validation.
- Invalid email rejection.
- Optional field validation.
- Privacy acknowledgment browser enforcement.
- Server-side Turnstile spam rejection.
- Restoration of normal simulated submission.

Observed server rejection:

status: spam

Observed restored submission:

status: mail_sent

Actual email delivery was not tested.

Production Turnstile credentials remain outstanding.

### Customer Support Section

Foundation created and reported complete:

- Full-width Group block.
- Sage background.
- CSS class: sps-contact-support.
- Section label.
- Heading: How Can We Help?
- Green separator.
- Introductory paragraph.

Remaining cards:

- Product Questions.
- Order Support.
- Business Accounts.

Contact page tracked progress: 62.5 percent.

### GitHub Checkpoint

Commit:

7ca6cc3

Description:

Implement Contact page and fail-closed email safety controls

Verification:

- PHP syntax checks passed.
- Git diff checks passed.
- Sensitive configuration excluded.
- Commit pushed successfully.
- Working directory clean at checkpoint.
- Local main and origin/main aligned.

### Database Recovery Checkpoint

Backup directory:

~/Documents/Simple Pest Supplies/Backups/2026-12-17/

Database file:

database.sql

Size: approximately 6.0 MB
Database tables: 52

Verification:

- Restricted permissions: PASS.
- Source comparison: PASS.
- SHA-256 integrity: PASS.

### Website Recovery Checkpoint

Archive:

website-files-131901.zip

Size: approximately 102 MB
Uploaded media files: 137

Critical website files:

8 of 8 verified.

Verification:

- ZIP integrity: PASS.
- SHA-256 integrity: PASS.
- Git directory exclusion: PASS.
- Database checksum reverification: PASS.

Backup integrity milestone completed.

Outstanding:

- Full restoration test.
- Encrypted off-device backup.
- Updated database backup after subsequent page edits.

### Maintenance Decision

WooCommerce update notification observed.

Update deferred pending:

- Compatibility review.
- Verified recovery checkpoint.
- Controlled regression testing.

No live payment processing authorized.

---

## 2026-12-16

### About Page

Implemented:

- Company hero.
- Who We Are section.
- Mission section.
- Company values.
- Customer call to action.

Company values:

- Quality First.
- Customer Commitment.
- Business Success.

Added reusable button styling.

Implemented responsive image layout.

Corrected page-specific vertical spacing.

Responsive image and CTA checks reported passed.

Outstanding:

- Final visual inspection.
- Confirm single card borders.
- Confirm footer spacing and mobile overflow.
- Client approval of illustrative imagery.

### GitHub Checkpoint

Commit:

4d13c96

Description:

Implement reusable button system and responsive About page hero

Subsequent About page changes were reported committed.

### Database Backup

Backup directory:

~/Documents/Simple Pest Supplies/Backups/2026-12-16/

Database size: approximately 5.5 MB
Database tables: 52

SHA-256 verification: PASS.

Earlier database export preserved outside webroot.

### Contact Page

Started Contact page development.

Established page layout and section architecture.

---

## 2026-12-15

### Homepage Development

Homepage construction and responsive review.

Sections implemented during homepage development:

- Professional hero.
- Trust and business benefits.
- Product category cards.
- Featured products.
- Company introduction.
- Customer resources.
- Global footer.

Responsive checks reported:

- Desktop: 8 checks.
- Tablet: 15 checks.
- Mobile: 18 checks.
- Total: 41 checks.

Final client content and production catalog
verification remain outstanding.

### Recovery Checkpoint

Backup directory:

~/Documents/Simple Pest Supplies/Backups/2026-12-15/

Database backup: approximately 3.1 MB.
Website archive: approximately 76 MB.

Full integrity verification was not confirmed
for this earlier checkpoint.

A newer verified recovery checkpoint was
established on December 17.

---

## 2026-12-03 through 2026-12-14

### Development Foundation

Established:

- Local MAMP development environment.
- WordPress installation.
- MySQL database.
- Blocksy parent theme.
- Custom child theme.
- WooCommerce installation.
- Private GitHub repository.
- SSH authentication.
- Secure Git ignore configuration.

### Brand Identity

Retained original client logo.

Established brand colors:

- Primary green: #56852D
- Dark green: #416722
- Charcoal: #292929
- Body text: #454545
- Border: #E2E2E2
- Light gray: #F5F5F5
- Sage: #E9EEE5
- White: #FFFFFF

Typography:

- Montserrat headings.
- Inter body and buttons.

### Website Architecture

Established primary navigation:

- Home.
- Shop.
- Equipment.
- Resources.
- About.
- Contact.

Established WooCommerce pages:

- Cart.
- Checkout.
- My Account.

Created product categories.

Implemented desktop product search and
responsive mobile navigation.

### Ecommerce Foundation

WooCommerce installed.

Created development test product:

Professional Pump Sprayer
SKU: SPS-TEST-001
Price: $89.99

Test inventory must be removed before production.

Payments, shipping, tax and purchasing
restrictions remain incomplete.

---

## CURRENT DEVELOPMENT POSITION

Project continuity documentation created:

- README.md
- PROJECT_MASTER_PLAN.md
- PROJECT_HANDOFF.md
- CHANGELOG.md

Documentation Git allowlist verified.
Sensitive file exclusions verified.
Final review and GitHub publication pending.

Next website development task:

Step 12.2E.2
Build the three Customer Support cards.

Contact page progress: 62.5 percent.
Formal milestone progress: 37.5 percent.
Construction checkpoint: 50 percent.

Target launch: December 23, 2026.

Launch remains conditional on security, regulatory,
ecommerce testing and client approval requirements.

END OF CHANGELOG
