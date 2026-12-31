# Florida Care Team website plan

## Goal and approach

Create an accessible, mobile-friendly public website for Florida Care Team, a Highlands County 501(c)(3) nonprofit supporting mental health and suicide awareness, including connections to professionals and quality-of-life support for first responders and veterans. Provide an easy-to-use administrative portal for maintaining content without a developer. Use the supplied logo's dark navy, teal, and warm orange as visual inspiration while maintaining readable contrast.

The public GitHub repository is named `project-lantern` and initialized with a README. This plan guides implementation. The public website uses Florida Care Team's actual name. A codename does not provide security or conceal the site's identity: public repository content, commit history, and metadata are visible. Never commit secrets, private messages, personal records, production configuration, or unpublished sensitive content.

Build a custom PHP application backed by MySQL/MariaDB and hosted on SiteCritter with Plesk and its GitHub integration. Choose a maintained PHP framework after confirming hosting compatibility; WordPress is out of scope. Keep the editor and event layouts simple. SiteCritter manages server maintenance and existing website backups; application maintenance and verification of what the hosting service covers still need an owner. Prefer existing or free services and obtain approval before incurring additional costs. This plan does not implement the site.

### Hosting information collected

- PHP 8.3.38 is supported, and the database server reports MariaDB 10.11.19. Confirm the selected framework and packages support those versions.
- Plesk shows Composer, but no application has been installed yet. Confirm the deployment can install production dependencies; an empty Composer application list is expected before setup.
- Scheduled tasks are available. SSH/shell access and document-root configuration have not been located; neither should be assumed available. Confirm deployment, migrations, and public document-root options with SiteCritter before selecting a framework or deployment method.
- SiteCritter manages backups covering both databases and uploaded files, and restoration can be performed through its panel. Confirm retention and test the restoration process safely before launch.
- Storage and upload limits and email delivery configuration remain unconfirmed; ask SiteCritter if these settings are not visible in Plesk.
- SiteCritter confirmed that Plesk can deploy with `public` as the document root, install Composer dependencies, and run migrations without SSH. The exact account-specific procedure still needs to be documented.
- Laravel 13 has been selected for the custom PHP foundation; dependencies are resolved against PHP 8.3.38. The initial preview includes database-backed public event and resource displays, but the editing portal, uploads, and contact form remain unimplemented.

## Public website scope

- **Global layout:** Responsive navigation to Home, About Us, Resources, and Contact Us; clear footer with approved contact details and social links. Provide a prominent, accessible crisis notice: for immediate danger call 911; contact the 988 Suicide & Crisis Lifeline by calling or texting 988. Confirm final wording, placement, and linked destination before launch. The site and contact form are not an emergency service.
- **Home:** Mission and audience overview, clear links to resources and contact, an events overview, and a donation call to action. List upcoming events first and past events separately, each linking to its permanent event page. Include appropriate empty states when no events exist. Until a PayPal URL is configured, show a non-clickable “Donations coming soon” placeholder; once configured, link to PayPal's hosted donation page. Do not collect payment details on this site.
- **About Us:** Organization history, mission, services, beneficiaries, and other approved material. Avoid inventing eligibility, claims, or program details.
- **Contact Us:** Display approved contact details and a simple form delivered to a designated organization email address. Do not persist messages in the website's database, admin portal, application logs, or analytics. Clearly warn visitors not to include sensitive health information and not to use the form for emergencies. An email provider may process or retain messages under its own policies; document that limitation. Provide clear success and failure states and spam protection.
- **Resources:** Administrator-managed list of organizations. Each entry requires a name; website URL, phone, and email are independently optional. Display only provided fields using appropriate web, telephone, and email links. Validate values and permit safe link protocols.
- **Event pages:** Each event has one stable public page with a simple two-color layout, event logo, title, date, start and end times, and a full photo gallery at the bottom. Allow optional description, location, address, and directions fields. Use accessible contrasting colors consistent with the final design. An administrator updates the same page for each annual occurrence; gallery photos from all years appear together, not in year-specific galleries. Do not add event registration, ticket sales, or payment processing. Make the current event date and its status clear so past information is not presented as upcoming. Handle multi-day or overnight events deliberately, including timezone and date boundaries.
- **Accessibility and design:** Aim for WCAG 2.2 AA: keyboard and screen-reader access, meaningful image alternatives, sufficient contrast, visible focus, appropriately labeled forms and errors, responsive layouts, and reduced-motion support. Use the supplied image as an initial visual reference; the user will provide additional logos for the final design. Use clearly marked placeholder copy until approved content is supplied.

## Administration and content model

- Support multiple individually invited administrators. Each administrator can create, edit, publish, and remove events, edit event dates and images, and add or delete any gallery photo. Administrators can maintain resources, core page text, contact details, and the PayPal URL without editing code. Provide understandable confirmation for destructive actions and visible save, upload, and delivery errors.
- Use straightforward labeled text, date, and time inputs, a logo upload field, and gallery add/delete controls. Provide image alternative-text fields and a preview where practical; avoid a complex page builder. All administrators may add and delete any gallery photos. Do not implement photo-permission collection or a photo review/approval workflow.
- Use a stable event slug; retain existing links or redirect if the slug changes. Determine appropriate publish/unpublish and deletion behavior during implementation, avoiding accidental loss of galleries. Use the event's configured Florida timezone rather than relying on server timezone, accounting for daylight saving.
- Store structured page settings, resource entries, event information, administrator accounts, and image metadata in the database; store uploaded files in persistent, backed-up storage outside the Git deployment target. Constrain image formats and sizes, validate content server-side, safely process images, and prevent uploaded files from executing. Define concrete size/storage limits based on hosting capacity and approval.
- Protect administration with individual accounts, strong authentication, least privilege, secure sessions, throttling, prompt security updates, and multi-factor authentication if supported by the selected approach. Restrict account invitations and admin access management to authorized administrators; document onboarding, revocation, and recovery. No shared accounts or credentials in Git.
- Validate and escape administrator-provided content and URLs, protect authenticated write operations, and ensure the public site cannot modify data. Use HTTPS and secure secrets management, and test authorization and upload boundaries. Do not rely on obscurity or a hidden admin URL.

## Custom PHP architecture

- Use Laravel 13 and maintained packages compatible with the host's PHP and MariaDB versions. Prefer established authentication and mail components over inventing them. Verify PHP extensions, deployment hooks, and the account-specific installation method on SiteCritter.
- Use server-rendered, responsive pages and simple forms unless a specific interaction requires JavaScript. Separate public routes from protected administrative routes; enforce authorization on the server for every administrative operation.
- Model events, gallery photos, resources, editable page content and site settings, and administrator accounts in the database. Use migrations for schema changes. Keep application secrets in server-side configuration outside Git, and store uploads persistently outside the Git deployment target.
- The hosting provider manages servers; an assigned application maintainer must still handle application and dependency security updates, user access, deployments, and troubleshooting. Confirm that boundary with SiteCritter rather than assuming it covers custom code.

## Deployment, operations, and privacy

- Verify SiteCritter/Plesk PHP and database versions, HTTPS, storage and upload limits, outbound email/SMTP, database and filesystem access, scheduled tasks, Git deployment hooks, backup/restore capability, and staging availability. Confirm domain and DNS ownership. Determine how configuration and secrets are provisioned outside the public repository.
- Design deployment so Git pulls only versioned application assets and never deletes or overwrites uploaded photos, production configuration, or the database. Establish a controlled deployment branch and document initial setup, updates, database migrations, rollback, and recovery; verify any build/dependency steps on the host. A Git pull alone does not migrate or back up data.
- Configure reliable transactional email using the existing domain email service if its supported sending method permits it; the provider may be Google but is not yet confirmed. Verify sender authentication, SMTP or other supported credentials, DNS, rate limits, and the receiving address. Do not assume the website can send mail simply because webmail exists. Validate delivery, spam resistance, failures, and non-retention by the application; avoid logging message bodies or exposing personal information.
- SiteCritter already manages website backups. Confirm that the existing service covers the database, uploaded files, and any required configuration, along with frequency, retention, and restoration responsibilities. Verify restoration to a safe environment with the host; address any coverage gaps before launch rather than duplicating backups by default.
- Use the draft notices below as a starting point, replacing placeholders and checking that all statements match actual behavior and applicable nonprofit and donation requirements. Obtain qualified review before publication; do not claim HIPAA compliance without an appropriate assessment. Avoid unnecessary analytics and personal-data collection.
- Document ownership, ongoing updates, administrator access, monitoring, contact-form troubleshooting, content updates, and a handoff guide. Decide whether a staging environment and external monitoring are available within the hosting plan.

## Implementation and verification sequence

1. **Discovery and framework selection:** Verify hosting specifications and existing email and backup capabilities; choose a maintained compatible PHP framework and agree on any costs. Gather placeholder requirements, assets, domain and contact information, and confirm application deployment and maintenance ownership. The user chooses the repository's license.
2. **Foundation:** Use the public repository and README; establish project structure and deployment strategy, configure a safe development/staging environment, authentication, persistent database and file storage, and secrets handling.
3. **Content and portal:** Implement core editable content, resources, events, galleries, administration and permissions, including validation, safe uploads, and date handling. Seed only approved non-sensitive example content.
4. **Public experience:** Implement navigation and the four main pages, home-page events overview, permanent event pages and gallery, donation placeholder/configuration, crisis guidance, accessibility, and responsive styling.
5. **Communication and operations:** Configure contact email and spam defenses; confirm HTTPS and existing SiteCritter backup coverage and restoration; document deployment/rollback procedures, privacy notices, application maintenance, and admin guidance.
6. **Verification and launch:** Test visitor flows and admin operations including multiple admins, event updates across years, past/upcoming classification near timezone boundaries, image additions and deletions, optional resource fields, donation placeholder and PayPal link, email success/failure and non-retention, security controls, accessible navigation and contrast, mobile layouts, deploy persistence, and backup restoration. Obtain organization approval of copy, links, photos, and contact details before publishing. Launch only after operational ownership is confirmed.

## Open decisions and inputs

- SiteCritter's exact no-SSH deployment procedure, required PHP extensions, and remaining hosting capabilities.
- Final public repo name availability, licensing, GitHub ownership/access, and who handles application deployments, updates, access, and troubleshooting.
- Approved mission/history/service text; resource organizations and contacts; event details, logos and photos; clean brand assets; public contact information; donation URL; organization social links; domain and crisis-notice wording.
- Organization email recipient and confirmed provider and sending method; costs, hosting/storage limits, existing backup coverage/retention, and administrator invitation/recovery procedures.
- Approval and factual verification of legal and privacy copy and any analytics. If event requirements later expand to registration or sensitive intake, scope that as a separate project.

## Draft legal and privacy notices

These are starter text, not legal advice or a determination of compliance. Do not publish bracketed placeholders or statements that do not match actual practices. The organization should verify the text and obtain appropriate legal review, including any Florida charitable-solicitation disclosures required for its circumstances. Link the final notices from the footer. Do not invent a registration number, exemption, tax-deductibility statement, contact detail, or effective date.

### Privacy notice draft

**Effective date:** [DATE]

Florida Care Team, Inc. (“we,” “us,” or “our”) operates [WEBSITE ADDRESS]. This notice describes how we handle information submitted through this website.

**Information you provide.** If you use our contact form, we receive the information you enter, such as your name, email address, and message. Please do not send medical records, other sensitive health information, or emergency requests through the form.

**How we use and share information.** We use contact information to respond to your inquiry and administer our services. Our website hosting and email providers may process information as necessary to provide their services. [DESCRIBE ANY OTHER ACTUAL USES OR RECIPIENTS BEFORE PUBLICATION.] We do not intentionally store contact-form messages in the website database; messages sent by email may be retained by email providers and recipients according to their practices.

**Technical information and cookies.** [DESCRIBE ACTUAL SERVER LOGS, SECURITY COOKIES, ANALYTICS, AND RETENTION PERIODS AFTER CONFIGURATION. REMOVE INAPPLICABLE ITEMS; DO NOT CLAIM COOKIES OR TRACKING ARE ABSENT WITHOUT VERIFICATION.]

**Donations and external links.** When a donation link is available, it directs visitors to PayPal, which processes donations under its own terms and privacy notice. We do not collect payment-card details through this website. Links to other organizations lead to independent websites with their own privacy practices.

**Security and retention.** We use reasonable safeguards appropriate to the services we operate, but no internet transmission or storage method is completely secure. [DESCRIBE ACTUAL EMAIL, SERVER-LOG, AND OTHER RELEVANT RETENTION AND DELETION PRACTICES.]

**Questions.** To ask about this notice or request a correction or deletion, contact [ORGANIZATION CONTACT DETAILS]. We will consider requests subject to applicable law and operational requirements.

### Website and donation notice draft

Florida Care Team, Inc. is a Florida nonprofit organization described by the organization as exempt under Section 501(c)(3) of the Internal Revenue Code. [VERIFY LEGAL NAME AND TAX STATUS BEFORE PUBLICATION.]

Information on this website is provided for general informational purposes and is not a substitute for professional medical, mental-health, or legal advice. Contacting us through this website does not create a professional treatment relationship, and the contact form is not monitored for emergencies. If you or someone else is in immediate danger, call 911. In the United States, call or text 988 to reach the Suicide & Crisis Lifeline.

Links to outside organizations are provided for convenience; Florida Care Team does not control their websites or services. [ADD ANY ACCURATE ORGANIZATION-SPECIFIC DISCLOSURES.]

When donations are available, they are processed by PayPal under its own terms. [INSERT VERIFIED TAX AND CHARITABLE-SOLICITATION DISCLOSURES, INCLUDING ANY FLORIDA-SPECIFIC NOTICE OR EXEMPTION LANGUAGE THAT APPLIES, AFTER REVIEW.] For questions about the organization or donations, contact [ORGANIZATION CONTACT DETAILS].
