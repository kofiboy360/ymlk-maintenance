# YMLK Maintenance

A beautiful, interactive maintenance / coming-soon page for WordPress by **YMLK Technologies**.
Install it on any client site while you build it: the site stays private even on the live domain.

## What it does
- **Brands itself automatically** – uses each site's logo, name and a large photo from the site (or pick your own logo, photo and accent colour).
- **Interactive page** – animated particle network that reacts to the mouse, soft aurora glow, slow-zoom background photo, glass card, optional launch countdown and progress bar. System fonts only (no Google Fonts – GDPR friendly).
- **Team & client login on the page** – a "Team login" panel lets approved accounts sign in and browse the real site. Choose which roles get access (Administrators always; Shop Managers by default).
- **Secret preview link** – share a link with a client who has no account; it unlocks the site in their browser for a set number of days. One click makes a new link and turns the old one off.
- **Launch list** – optional "Notify me" email box (honeypot + rate limited). Download the list as CSV.
- **Safe by default** – wp-admin, the login page, REST API, AJAX, cron and payment callbacks (`/wc-api/`, `?wc-api`, `?wc-ajax`) always work. Add more open paths (e.g. `client-portal`).
- Proper **503 + Retry-After** in Maintenance mode (SEO safe) or **200** in Coming-soon mode, `noindex` always.
- Red **"Maintenance mode is ON"** reminder in the admin bar.
- "Developed by YMLK Technologies" credit in the footer.

## Install
1. Download `ymlk-maintenance.zip` from the latest release (or zip this folder).
2. WordPress → Plugins → Add New → Upload Plugin → choose the zip → Activate.
3. Settings → **YMLK Maintenance** → switch it on → Save. Use **Preview page** to see it.

### Note for sites using ASE "Change Login URL"
Add `/` to ASE → Security → Change Login URL → *Allow login from*, so people can sign in from the maintenance page.

## Requirements
WordPress 6.0+, PHP 7.4+.

## Licence
GPL-2.0-or-later © YMLK Technologies – https://ymlktechnologies.com
