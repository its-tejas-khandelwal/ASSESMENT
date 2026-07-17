# Digital Marketing Agency - Custom WordPress Theme

A custom-built WordPress theme developed from scratch for a Digital Marketing Agency [cite: 1]. This project was built strictly without page builders (like Elementor) to demonstrate advanced custom theme development, template hierarchy, and strict coding standards [cite: 1].

## ✨ Features Implemented

* **Editable Hero Banner:** Fully manageable via the WordPress Customizer/Admin [cite: 1].
* **Services (Custom Post Type):** Easily add, edit, and delete services [cite: 1]. Each service includes fields for an Icon, Title, and Description [cite: 1].
* **Team Members (Custom Post Type):** A dedicated post type for team members including Name, Designation, Photo, and Social Media Links [cite: 1].
* **Testimonials Slider:** Responsive and dynamic slider pulling from custom testimonial entries [cite: 1].
* **Sales Landing Page:** A custom page template specifically designed and optimized for sales conversions [cite: 1].
* **Custom Contact Form:** A fully functional form (Name, Email, Phone, Message) built from scratch with robust backend validation and data sanitization [cite: 1].
* **Performance Optimized:** Fast loading times, optimized assets, and mobile-first responsive design [cite: 1].

## 📂 Folder Structure & Template Hierarchy

The theme is built using a modular approach for maintainability [cite: 1]:

```text
/agency-theme
│
├── /assets                 # Compiled CSS, JS, and Images
├── /inc                    # Custom Post Types, Enqueues, and Helper functions
├── /template-parts         # Reusable UI components (Hero, Services, Team, etc.)
├── front-page.php          # Homepage template
├── page-sales.php          # Custom template for the Sales Landing Page
├── functions.php           # Theme setup and includes
├── header.php              # Global header
├── footer.php              # Global footer
└── style.css               # Theme declaration and variables
```

## 🛡️ Code Quality & Security Standards

This theme strictly adheres to WordPress coding standards [cite: 1]:
* **Escaping & Sanitization:** All user inputs from the contact form are sanitized using functions like `sanitize_text_field()` and `sanitize_email()` [cite: 1]. All database outputs are escaped using `esc_html()`, `esc_url()`, and `esc_attr()` to prevent XSS attacks [cite: 1].
* **Reusable Components:** DRY (Don't Repeat Yourself) principles applied using `get_template_part()` [cite: 1].
* **Standard Enqueueing:** All scripts and styles are safely enqueued via `wp_enqueue_scripts` [cite: 1].

## ⚙️ Setup & Installation Instructions

To run this project locally, please follow these steps [cite: 1]:

1. **Clone the Repository:**
   Download the `.zip` file from this repository or clone it directly into your local WordPress themes directory:
   `wp-content/themes/agency-theme` [cite: 1]

2. **Activate the Theme:**
   Log in to the WordPress Admin dashboard, navigate to **Appearance > Themes**, and activate the "Digital Marketing Agency" theme [cite: 1].

3. **Import the Database:**
   To see the pre-populated Custom Post Types and configurations, import the provided database dump [cite: 1]:
   * Locate the `database_export.sql` file in the root of this repository [cite: 1].
   * Open your database manager (e.g., phpMyAdmin, TablePlus) [cite: 1].
   * Import the `.sql` file into your local database [cite: 1].
   * *Note: You may need to update the `siteurl` and `home` values in the `wp_options` table to match your local environment (e.g., `http://localhost/agency`) [cite: 1].*

4. **Assign the Pages:**
   * Go to **Settings > Reading** and set "Your homepage displays" to a Static Page [cite: 1].
   * Select "Home" for the Homepage [cite: 1].

## 📬 Contact Form Handling
The custom contact form relies on standard `admin-post.php` or custom AJAX endpoints [cite: 1]. Data is processed securely, validated on both the frontend and backend, and prevents empty or malicious submissions [cite: 1].
