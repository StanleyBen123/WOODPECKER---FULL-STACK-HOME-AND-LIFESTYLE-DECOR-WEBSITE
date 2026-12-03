# Woodpecker – Home & Lifestyle E-Commerce (PHP + MySQL + Tailwind)

## Setup (XAMPP, Windows)
1. Install XAMPP, start **Apache** and **MySQL**.
2. Copy this folder to `C:\xampp\htdocs\woodpecker`.
3. Open http://localhost/phpmyadmin → Import tab → choose `database.sql` → Go.
4. Open http://localhost/woodpecker/
5. Admin login: `admin@woodpecker.com` / `admin123` (change it from Profile after login).

DB credentials are at the top of `config.php` (default XAMPP: root / empty password).

## Structure
- `index.php` shop (search, category, price, stock filters, sort, pagination)
- `product.php`, `cart.php`, `wishlist.php`, `checkout.php`, `orders.php`, `profile.php`
- `login.php`, `register.php`, `logout.php`, `actions.php` (cart / wishlist / review handler)
- `admin/index.php` dashboard, products + inventory, categories, orders, users, sales report
- `inc/` shared layout, `uploads/` product images, `database.sql` schema + sample data

## Adding more products and photos
1. phpMyAdmin → select `woodpecker` → Import → `more_products.sql` (run ONCE). Adds 40 products, 3 new categories.
2. Download photos (free, commercial-safe: unsplash.com, pexels.com, pixabay.com).
3. Rename each to the name in `image_checklist.csv` and put it in `woodpecker/uploads/`.
Missing photos automatically show the emoji tile. You can also upload per product in Admin → Products.

## Latest improvements (run improvements.sql once)
Coupons (WELCOME10, FESTIVE15), printable invoices, order confirmation page, login lock after 5 wrong tries,
search suggestions, recently viewed / related products, home page sections, admin order filters + CSV export,
customer details, coupon management, 404 page. Keep the folder name `woodpecker` (used by the 404 page rule in .htaccess).

## Design update (run design.sql once)
Premium layout: top bar, centered logo + collections mega-menu, full-width slideshow, category tiles,
borderless product tiles with hover add-to-cart, newsletter, callback requests (Admin → Enquiries).
Optional slideshow photos: put hero1.jpg … hero4.jpg in uploads/ (hero.jpg is used for slide 1).
