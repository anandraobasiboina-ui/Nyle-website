# Nyle-

## Nyle Engineering Solutions — WordPress Theme & Core Plugin

Complete WordPress conversion (PHP 8+ / WordPress 6+) of the **Nyle Engineering Solutions** website, including:
- **Theme (`nyle-engineering-theme/`)**: Responsive industrial UI, company logo & favicon, SEO metadata & JSON-LD Schema, and multi-discipline sections (**Piping [SP3D & AVEVA E3D]**, **Civil & Structural**, **Electrical & Instrumentation**, **Internships**, **Team**, **Careers**, and **Engineering Services**).
- **Plugin (`nyle-engineering-core/`)**:
  - Custom Post Types for Courses, Internships, Team/Employees, and Job Openings (pre-seeded on activation).
  - Enquiry / Internship / Career submission stored in `wp_nyle_enquiries` with reference IDs.
  - **Admin Mobile Alerts**:
    - Stores every visitor's **Mobile Number** in **WP Admin → Nyle Engineering → Enquiries & Leads** with one-click **Call** and **WhatsApp** links.
    - Emails the Admin (`wp_mail()`) with the visitor's mobile number & details.
    - Optional **SMS / WhatsApp Webhook URL** in **WP Admin → Nyle Engineering → Settings & Alerts** (works with Twilio, Fast2SMS, MSG91, WhatsApp Cloud API, Make, or n8n).
  - **User Registration & Login Mobile Number**:
    - Adds a required **Mobile Number** field to WordPress Registration (`wp-login.php?action=register`) and User Profiles.
    - Automatically notifies Admin with the user's mobile number on registration and login (toggleable in Settings).

## Installation in WordPress

1. Log in to **WordPress Admin** (`yoursite.com/wp-admin`).
2. **Install & Activate the Plugin first**:
   - Go to **Plugins → Add New Plugin → Upload Plugin**
   - From the repository root, create the installable ZIP with `zip -r nyle-engineering-core.zip nyle-engineering-core`, then upload it and click **Activate Plugin**.
3. **Install & Activate the Theme**:
   - Go to **Appearance → Themes → Add New Theme → Upload Theme**
   - From the repository root, create the installable ZIP with `zip -r nyle-engineering-theme.zip nyle-engineering-theme`, then upload it and click **Activate**.
4. **Configure Alerts & Contact Info**:
   - Go to **Nyle Engineering → Settings & Alerts** to set your phone number, admin email, city, Admin WhatsApp number, and optional SMS/WhatsApp webhook URL.
5. **Enable Member Registration (optional)**:
   - Go to **Settings → General** and check **Membership: Anyone can register** if you want visitors to register with their mobile number.

## Deploy on Render

This project includes a Render Blueprint and Dockerfile for running WordPress. Render's static-site service cannot run WordPress/PHP; create a **new Blueprint** from this project instead. The Blueprint creates a public WordPress web service and a private MySQL service on Render's internal network.

1. Push this project folder, including the extracted `nyle-engineering-theme/` and `nyle-engineering-core/` directories, to a Git repository connected to Render.
2. In Render, create a **Blueprint** from the connected repository and deploy `render.yaml`. Render generates the database credentials and WordPress keys automatically.
3. The Blueprint uses paid compute plans and persistent disks for the site uploads and MySQL data. The MySQL service is self-managed (not Render-managed); arrange database backups before using this for production.
4. After deployment, open the generated `onrender.com` URL and complete the WordPress setup. In **Plugins**, activate **Nyle Engineering Core**; in **Appearance → Themes**, activate **Nyle Engineering**.

Database credentials and WordPress keys/salts are generated and kept in Render environment variables; do not commit secrets to the repository.

## Vercel visual preview

The `vercel-preview/` folder is a static-only rendering of the site for sharing a visual preview. It does not submit enquiries, store data, or provide WordPress login/admin functionality.

To deploy it on Vercel, import the Git repository and set **Root Directory** to `vercel-preview`. Vercel serves the static files from `public/`; the shareable `.vercel.app` URL is generated after deployment.

## SEO

- WordPress titles, descriptions, canonical, social tags, structured data, robots and sitemap rules are in `nyle-engineering-theme/inc/seo.php`. They switch off when Yoast, Rank Math, AIOSEO or SEOPress is active.
- Each course, internship and job has its own page (`/courses/...`, `/internships/...`, `/careers/...`). Write its full text in the editor and a short **Excerpt** for the home page card.
- The static copy has its own tags in the `<head>` of `vercel-preview/public/index.html`, plus `robots.txt` and `sitemap.xml`. They name `https://www.nyleengineeringsolutions.com/`, so update them if the domain changes, and keep the course list in the structured data in step with the cards.

## Sharing this project

The repository contains the theme and plugin source folders, the static Vercel preview, and deployment files. ZIP archives and generated Vercel deployment state are intentionally not committed. The Vercel preview is visual-only; use the WordPress theme and plugin for a full WordPress installation.

The local `docker-compose.yml` credentials are demo-only. Change them and the WordPress keys before exposing a self-hosted instance publicly.
