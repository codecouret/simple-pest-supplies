# Simple Pest Supplies

Professional B2B ecommerce website developed by
AnthraScale LLC for Simple Pest Supplies.

## Project Overview

A secure, responsive ecommerce platform serving
professional pest control businesses in New York.

## Technology Stack

- WordPress
- WooCommerce
- Blocksy custom child theme
- Contact Form 7
- Cloudflare Turnstile
- PHP, HTML, CSS, JavaScript and MySQL
- MAMP
- Git and GitHub

## Project Documentation

- [Master Project Plan](PROJECT_MASTER_PLAN.md)
- [Project Handoff](PROJECT_HANDOFF.md)
- [Development Changelog](CHANGELOG.md)

Read the Master Project Plan and Project Handoff
before continuing development.

The Project Handoff identifies the current task,
completed work and exact continuation instructions.

## Local Development

Project directory:

/Applications/MAMP/htdocs/simple-pest-supplies

Local website:

http://localhost:8888/simple-pest-supplies/

Start MAMP before accessing the local website.

## Custom Development

Child theme:

wp-content/themes/simple-pest-child/

Mandatory email safety plugin:

wp-content/mu-plugins/sps-email-safety.php

## Security Requirements

- Never commit credentials or private configuration.
- Never commit database exports or backup archives.
- Maintain development email safety controls.
- Keep development and production environments separate.
- Never use production customer information for testing.
- Never enable live transactions without authorization.
- Replace public Turnstile test credentials before launch.

## Backup and Recovery

GitHub preserves custom code and documentation.

WordPress content, settings, uploaded media and
database records require separate backups.

Refer to PROJECT_MASTER_PLAN.md for recovery
checkpoints and verification results.

## Development Workflow

1. Review the current project handoff.
2. Inspect existing functionality.
3. Complete one controlled development step.
4. Verify changes and test functionality.
5. Update project documentation.
6. Commit approved changes.
7. Maintain database and website recovery checkpoints.

## Project Status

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

## Ownership

Private client development project.

Developed by AnthraScale LLC.

Unauthorized distribution is prohibited.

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
