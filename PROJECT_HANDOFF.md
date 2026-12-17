# SIMPLE PEST SUPPLIES
## Project Handoff

Version: 1.0.0
Last updated: December 17, 2026
Developer: AnthraScale LLC
Target launch: December 23, 2026
Launch status: Conditional
Project status: Active development

## 1. PURPOSE

This document allows development to continue in a
new ChatGPT conversation without losing progress.

Read PROJECT_MASTER_PLAN.md completely before
continuing development.

Do not restart the project or repeat completed work.

## 2. DEVELOPMENT RULES

- Work one controlled step at a time.
- Provide clear instructions and terminal commands.
- Inspect existing code before modifying it.
- Verify changes before continuing.
- Preserve existing working functionality.
- Protect credentials and customer information.
- Never authorize production activity during testing.
- Prioritize launch-critical tasks.
- Report completed milestones and blockers.
- Report progress toward the next milestone.
- Update project documentation at major checkpoints.
- Do not assume unverified tests have passed.

Developer availability: 2-3 hours daily.

## 3. DEVELOPMENT ENVIRONMENT

Computer: Intel iMac
Operating system: macOS Big Sur 11.7.11
Editor: Visual Studio Code
Local server: MAMP
Web server: Apache
PHP: 8.3.36
Database: MySQL

Project directory:
/Applications/MAMP/htdocs/simple-pest-supplies

Local website:
http://localhost:8888/simple-pest-supplies/

Database:
simple_pest_supplies

GitHub repository:
codecouret/simple-pest-supplies

Branch:
main

Technology:
WordPress, WooCommerce, Blocksy child theme,
Contact Form 7 and Cloudflare Turnstile.

## 4. CURRENT PROJECT STATUS

Development foundation: Complete.
Branding decisions: Established.
Website architecture: Complete.
Homepage: Built and tested.
About page: Built, final inspection outstanding.
Contact page: In progress.
Equipment page: Pending.
Resources page: Pending.
Business policies: Pending completion.
Product catalog: Pending client information.
Ecommerce configuration: Incomplete.
Production deployment: Pending.

Formally closed milestones: 3 of 8.
Formal milestone progress: 37.5 percent.

Including homepage construction: 4 of 8.
Construction checkpoint: 50 percent.

Contact page tracked progress: 62.5 percent.

These percentages are milestone counts,
not production readiness measurements.

## 5. LATEST CODE CHECKPOINT

Commit:
7ca6cc3

Description:
Implement Contact page and fail-closed email safety controls

Local main and origin/main were aligned
at the latest inspection.

Git working directory was clean before
creating project documentation.

## 6. LATEST RECOVERY CHECKPOINT

Date: December 17, 2026

Backup directory:
~/Documents/Simple Pest Supplies/Backups/2026-12-17/

Database:
database.sql

Database size: 6.0 MB
Database tables: 52

Website archive:
website-files-131901.zip

Website archive size: 102 MB
Uploaded media files: 137
Critical website files verified: 8/8

Verification results:

- Database source comparison: PASS.
- Database SHA-256: PASS.
- ZIP integrity: PASS.
- Website SHA-256: PASS.
- Git directory exclusion: PASS.

Backup integrity milestone: 100 percent.

Full restoration and encrypted off-device backup
remain outstanding.

Latest Customer Support foundation changes occurred
after this database backup.

## 7. SECURITY CONTROLS

Mandatory email safety plugin:

wp-content/mu-plugins/sps-email-safety.php

Local configuration:

WP_ENVIRONMENT_TYPE = local
SPS_ALLOW_OUTBOUND_EMAIL = false

Contact Form 7 Additional Settings:

skip_mail: on

Email safety tests:

- Isolated regression tests: 12/12 passed.
- WordPress runtime tests: 6/6 passed.
- Total: 18/18 passed.

Do not disable these safeguards during development.

The tested safety scope is the WordPress mail pathway.
Other outbound services require separate assessment.

Cloudflare Turnstile:

- Public development test credentials configured.
- Server-side rejection successfully tested.
- Passing development configuration restored.
- Simulated successful submission confirmed.

Observed rejection response:
status: spam

Observed restored response:
status: mail_sent

Actual production email delivery has not been tested.

Real production Turnstile credentials are required
before launch.

## 8. CONTACT PAGE STATUS

WordPress page ID: 26
Contact Form 7 ID: 379

Form name:
Simple Pest Supplies - Customer Inquiry

Completed:

- Contact hero.
- Contact information section.
- Customer inquiry form.
- Responsive form styling.
- Privacy acknowledgment.
- Required and optional field validation.
- Email safety implementation.
- Development Turnstile testing.

Customer Support section foundation:

- Group block created.
- Full-width layout.
- Background: #E9EEE5.
- Padding: 80px vertical, 24px horizontal.
- CSS class: sps-contact-support.
- Label: DEDICATED TO YOUR BUSINESS.
- H2: How Can We Help?
- Green separator.
- Introductory paragraph.

Foundation completion reported by developer.

Do not recreate this section.

## 9. EXACT NEXT WEBSITE DEVELOPMENT STEP

Step 12.2E.2
Build the three Customer Support cards.

Card 1:
Product Questions

Description:
Get assistance with product information,
equipment and supplies.

Card 2:
Order Support

Description:
Receive help with orders, shipping and
product availability.

Card 3:
Business Accounts

Description:
Learn how we can support your professional
purchasing needs.

Design direction:

- Three equal-width desktop cards.
- White card backgrounds.
- Subtle green borders.
- Rounded corners.
- Consistent internal spacing.
- Green SVG icons.
- Centered headings and descriptions.
- Responsive mobile stacking.
- Reusable CSS and PHP where appropriate.

Inspect existing reusable icon functions and
card styles before introducing new code.

After building the cards:

- Apply responsive styling.
- Verify desktop, tablet and mobile layouts.
- Complete Contact page inspection.
- Commit custom code to GitHub.
- Create updated database backup.
- Update project documentation.
- Continue remaining business pages.

## 10. ACTIVE DOCUMENTATION TASK

Project continuity documentation has been created.

The secure Git allowlist has been verified.

Final documentation review and GitHub publication
remain pending until confirmed by terminal output.

After confirming the documentation checkpoint,
resume website development at:

Step 12.2E.2
Build the three Customer Support cards.

Do not repeat completed development tasks.

## 11. LAUNCH BLOCKERS

- Actual client product catalog.
- Verified inventory and pricing.
- Regulatory purchasing requirements.
- Verified distribution permits.
- Product labels and safety documentation.
- Actual business contact information.
- Shipping and fulfillment.
- Payment processor approval.
- Tax configuration.
- Production hosting and domain.
- Approved privacy and business policies.
- Production email delivery.
- Production Turnstile credentials.
- Checkout and order testing.
- Backup restoration testing.
- Final client approval.

Do not launch live transactions until applicable
requirements have been satisfied.

## 12. NEW CHAT CONTINUATION INSTRUCTIONS

Upload these documents into the new conversation:

- PROJECT_MASTER_PLAN.md
- PROJECT_HANDOFF.md
- CHANGELOG.md

Ask ChatGPT to read all documents before continuing.

Continue from the exact active task.

Do not repeat completed work.

Do not assume access to local files or GitHub.
Request relevant terminal output when verification
is necessary.

Preserve security controls and project decisions.

Update this handoff whenever a significant milestone
is completed or before starting a new conversation.

END OF PROJECT HANDOFF
