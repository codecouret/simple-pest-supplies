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

## 2026-12-18

### Business Policy Development

- Completed five local business policy drafts.
- Implemented reusable responsive policy page CSS.
- Completed reported desktop, tablet and mobile checks.
- Removed the unused Sample Page to the trash.
- Retained all required WooCommerce system pages.
- Kept all five policies unpublished.

### Policy Integration Preparation

- Verified policy page inventory.
- WordPress privacy page assignment reported complete.
- Inspected WooCommerce policy assignments.
- Retained the existing refund policy assignment.
- Deferred Terms and Conditions assignment until approval.
- Removed the premature Returns and Refunds footer link.
- Removed unpublished privacy and terms footer references.
- Preserved copyright and existing footer design.
- Verified required contact form privacy acknowledgment.
- Confirmed Contact Form 7 skip_mail remains enabled.

### Code and Documentation Corrections

- Identified previous Contact page changes still staged.
- Preserved affected files and staged/unstaged Git patches.
- Corrected trailing blank lines in CHANGELOG.md
  and PROJECT_MASTER_PLAN.md.
- Corrected missing final newline in style.css.
- Verified the actual reusable policy CSS section marker.
- Passed PHP syntax checks for three custom PHP files.
- Verified local email safety configuration.
- Confirmed wp-config.php remains ignored and untracked.
- Passed Git whitespace validation.

### Recovery and Continuity

- Updated the permanent project documentation.
- GitHub publication and full recovery backup remain pending.
- Exact website development resume point:

Step 13.2F.5B - WooCommerce Accounts & Privacy verification.

All policy drafts remain subject to approval.
No live payments or outbound customer emails enabled.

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
