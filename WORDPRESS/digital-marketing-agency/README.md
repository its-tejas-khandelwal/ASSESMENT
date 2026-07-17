# Digital Marketing Agency — Custom WordPress Theme

No page builder used anywhere. 100% custom PHP templates + vanilla CSS/JS.

## Install
1. Zip the `digital-marketing-agency` folder (already done: `digital-marketing-agency-theme.zip`).
2. WP Admin → Appearance → Themes → Add New → Upload Theme → upload the zip → Activate.
3. Settings → Reading → set "Your homepage displays" to **A static page**. Create/select any
   page as the homepage (front-page.php overrides it automatically, content doesn't matter).
4. Appearance → Menus → create a menu, assign it to "Primary Menu" (and optionally "Footer Menu").

## Where each requirement lives
| Requirement | Where |
|---|---|
| Hero Banner (editable) | `template-parts/hero-banner.php` + `inc/customizer.php` → Appearance → Customize → Homepage Content → Hero Banner |
| Services CPT | `inc/custom-post-types.php` (`service`), fields in `inc/meta-boxes.php`, rendered in `template-parts/services-section.php` |
| Team Members CPT | `inc/custom-post-types.php` (`team_member`), fields in `inc/meta-boxes.php`, rendered in `template-parts/team-section.php` |
| Testimonials + slider | `inc/custom-post-types.php` (`testimonial`), slider JS in `assets/js/main.js`, markup in `template-parts/testimonials-section.php` |
| Contact form | `template-parts/contact-form.php` (markup) + `inc/contact-form.php` (AJAX handler, validation, sanitization) |
| Sales Landing Page | `page-sales-landing.php` — a selectable Page Template (create a Page → Template → "Sales Landing Page") |
| Responsive / performance | `assets/css/main.css` (mobile-first), assets enqueued with versioning + footer-loaded JS in `inc/enqueue.php` |

## One-click demo content (recommended - do this first)
After activating the theme, go to **WP Admin → Tools → Demo Content** and click
**"Install Demo Content."** This automatically creates, with no manual typing:
- 6 sample Services (with icon, title, description)
- 6 sample Team Members (name, designation, social links)
- 4 sample Testimonials (quote, company, star rating)
- A real, **published Page called "Sales Offer - Free Strategy Call"** that uses the
  Sales Landing Page template (`page-sales-landing.php`) — visit it at
  `yoursite.com/sales-offer-free-strategy-call/`

Safe to click more than once (it won't create duplicates). A **"Remove Demo Content"**
button on the same screen deletes everything it created, in case you want to start
clean before your real content/screenshots.

Note: demo Team Members and Testimonials won't have real photos (external image
hotlinking is avoided for reliability) — the theme automatically shows a placeholder
avatar until you upload a Featured Image on each entry.

## Content setup after activation
1. **Services**: WP Admin → Services → Add New. Title = service title, main editor = description,
   sidebar "Service Icon" box = a Dashicon class (e.g. `dashicons-chart-line`, `dashicons-megaphone`).
   Full list: https://developer.wordpress.org/resource/dashicons/
2. **Team Members**: WP Admin → Team Members → Add New. Title = name, Featured Image = photo,
   "Team Member Details" box = designation + social URLs.
3. **Testimonials**: WP Admin → Testimonials → Add New. Title = client name, main editor = quote,
   Featured Image = client photo, "Testimonial Details" box = company + rating.
4. **Hero Banner & Landing Page copy**: Appearance → Customize → Homepage Content.
5. **Sales Landing Page**: Pages → Add New → set Page Attributes → Template → "Sales Landing Page" → Publish.
6. **Contact form recipient**: uses Settings → General → Administration Email Address by default (`wp_mail`).
