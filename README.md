# Project Lantern

An early preview of the Florida Care Team website. See [PLAN.md](PLAN.md) for the agreed scope and outstanding decisions.

**Not ready for public launch.** The contact form, events and galleries, resource editing, donations, and administrator portal have not been implemented. Text and branding need approval. The preview displays a notice and requests search engines not to index it; neither is access control.

## View the preview on your computer

You need PHP installed. From the project folder run:

```sh
php -S 127.0.0.1:8000 -t public
```

Open `http://127.0.0.1:8000/`. Stop the server with Ctrl+C. This preview does not require Composer or a database.

## Plesk / SiteCritter preview

Do not replace an existing live site with this unfinished preview. Use a separate staging domain or subdomain protected by Plesk password protection, if available. Ask SiteCritter to help create one if needed.

1. In Plesk, open the staging site and choose **Git**. Connect this GitHub repository and select the branch containing the preview. Set deployment to the staging site only. Plesk's exact labels can differ by version and hosting permissions.
2. Set the staging site's **document root** (the folder the web server publishes) to the `public` folder inside the deployed checkout. If you cannot choose it, ask SiteCritter to configure it; do not make the entire repository publicly accessible. The checkout must remain on the server when Git deployment runs.
3. Use PHP 8.3 for the staging site and enable HTTPS. The preview does not need a database, Composer, scheduled tasks, or email.
4. Visit the staging address and confirm that all four navigation links work and the yellow preview notice is visible. The `PLAN.md` and `README.md` files must not be accessible at the staging site's root. Ask SiteCritter for help if they are.

If Git deployment or the document root is unavailable, contact SiteCritter rather than copying the entire repository into a public folder. Do not upload passwords or configuration secrets to this public repository.

These are preview instructions only. The finished application will require additional, documented setup for the database, administrative accounts, persistent photo storage, and contact email. The framework and production deployment method still need confirmation against SiteCritter's capabilities.
