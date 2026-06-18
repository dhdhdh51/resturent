# Premium Rebrandable Restaurant Website

A beautiful, modern and fully rebrandable restaurant website with a complete admin panel.
Built with **PHP 8+, MySQL, HTML5, CSS3 and vanilla JavaScript** — no frameworks, no Node.js.
Ready to upload to shared hosting or a VPS.

Suitable for any restaurant, cafe, cloud kitchen, bakery, dhaba, hotel restaurant,
fast food outlet or fine dining business.

---

## ✨ Features

- Premium dark + warm theme (charcoal, golden, food-orange, cream) — **all colors editable from the admin panel**
- Large hero with food background, gradient overlays, floating offer card and animated buttons
- Dynamic menu with category filter, veg/non-veg filter, live search and per-item WhatsApp order buttons
- Special offers, food gallery with lightbox, testimonials, FAQ and multiple call-to-action sections
- Table booking form + contact form (saved to the database)
- Blog system with SEO-friendly slugs, related posts and breadcrumbs
- Sticky WhatsApp + mobile call buttons, fully responsive mobile-first design
- Complete SEO: per-page meta, canonical, robots, Open Graph, Twitter cards, JSON-LD schema,
  dynamic `sitemap.xml` and `robots.txt`, Google Analytics / Search Console / Facebook Pixel fields
- Secure admin panel: PDO prepared statements, `password_hash`/`password_verify`, sessions,
  CSRF protection, validated & sanitised image uploads (jpg/jpeg/png/webp/gif only)

---

## 📋 Requirements

- PHP **8.0 or higher** with `pdo_mysql`, `fileinfo` and `gd`/`mbstring` enabled
- MySQL **5.7+** or MariaDB **10.2+**
- Apache (with `mod_rewrite`) or Nginx

---

## 🚀 Installation

### 1. Upload the files
Upload all files to your web root (e.g. `public_html`) or a subfolder.

### 2. Create the database
Create a MySQL database, then import the schema:

```bash
mysql -u YOUR_USER -p YOUR_DATABASE < database.sql
```

Or use **phpMyAdmin → Import → choose `database.sql` → Go**.
The file creates all tables and inserts demo content (menu, offers, gallery, testimonials, blog).

### 3. Configure the connection
Edit **`config.php`** and set your database credentials:

```php
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'restaurant_db');
define('DB_USER', 'your_db_user');
define('DB_PASS', 'your_db_password');
```

> Tip: You can also supply credentials via environment variables
> `APP_DB_DSN`, `APP_DB_USER`, `APP_DB_PASS` (useful for staging/VPS deployments).

### 4. Set folder permissions
Make the uploads folder writable so the admin can upload images:

```bash
chmod -R 755 uploads
```

### 5. Done!
- **Website:** `https://yourdomain.com/`
- **Admin panel:** `https://yourdomain.com/admin/login.php`

---

## 🔐 Default Admin Login

| Username | Password |
|----------|----------|
| `admin`  | `admin123` |

**Please change the password after your first login** (the login page automatically
re-hashes the default credentials, so they always work even if the seed hash is altered).
To set a brand new password, generate a hash and update the `admin_users` table:

```php
// run once: php -r 'echo password_hash("YourNewPassword", PASSWORD_DEFAULT);'
```
```sql
UPDATE admin_users SET password_hash = 'PASTE_HASH_HERE' WHERE username = 'admin';
```

---

## 🎨 Rebranding (no code needed)

Log in to the admin panel → **Site Settings** to change:

- Restaurant name, logo, favicon, tagline
- Primary / secondary / button / cream colors
- Hero heading, subheading and background image
- About content
- WhatsApp number, phone, email, address, Google Map embed, opening hours
- Instagram / Facebook / YouTube links, footer text
- Google Analytics, Search Console and Facebook Pixel
- Default SEO meta title / description / keywords

Use **SEO Manager** to fine-tune SEO for every page, and the **Menu, Categories,
Offers, Gallery, Testimonials and Blog** managers to control all content.

---

## 📂 Project Structure

```
index.php  about.php  menu.php  offers.php  gallery.php
book-table.php  blog.php  post.php  contact.php  thank-you.php
sitemap.php  robots.php
config.php  functions.php  header.php  footer.php  database.sql
assets/css/style.css   assets/js/main.js   assets/images/
uploads/                         (admin-uploaded images)
admin/
  login.php  logout.php  dashboard.php
  settings.php  seo-manager.php
  menu.php  menu-add.php  menu-edit.php  categories.php
  offers.php  offer-add.php  offer-edit.php
  gallery.php  testimonials.php
  bookings.php  enquiries.php
  blog-manager.php  blog-add.php  blog-edit.php
  includes/admin-header.php  includes/admin-footer.php
  assets/admin.css
```

---

## 🔎 SEO Endpoints

- `https://yourdomain.com/sitemap.xml` → dynamic sitemap (also at `sitemap.php`)
- `https://yourdomain.com/robots.txt` → dynamic robots (also at `robots.php`)

The included `.htaccess` rewrites `sitemap.xml` and `robots.txt` to their PHP generators
on Apache. On Nginx, point those URLs to `sitemap.php` / `robots.php`.

---

## 🛡️ Security Notes

- All database access uses **PDO prepared statements**
- Admin forms are protected with **CSRF tokens**
- Image uploads are validated by MIME type and re-checked with `getimagesize()`
- PHP execution is disabled inside `/uploads`
- Output is escaped with `htmlspecialchars`

---

## 💬 WhatsApp Ordering

Every menu item has an order button that opens WhatsApp with a pre-filled message:

> Hi, I want to order [item name] from your restaurant.

Set your WhatsApp number (with country code, digits only — e.g. `919999999999`)
in **Admin → Site Settings**.

---

Enjoy your new premium restaurant website! 🍽️
