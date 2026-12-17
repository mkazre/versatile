# Versatile Products — CodeIgniter 4 store

Full e-commerce platform (storefront + admin panel) for Versatile Products, built on
CodeIgniter 4.7 / PHP 8.2. Built from the `Versatile Products.dc.html` design prototype
and the WooCommerce product export.

## Quick start (local)

```bash
composer install
cp env .env               # already present in this repo copy
php spark key:generate
php spark migrate
php spark db:seed StoreSeeder     # catalogue, settings, shipping zones, coupons, first admin
php spark db:seed DemoSeeder      # OPTIONAL sample customers/orders/reviews (never on production)
php spark serve --host 127.0.0.1 --port 8095
```

* Store: http://localhost:8095
* Admin: http://localhost:8095/admin — `admin@versatileproducts.co.za`; the seeder / installer prints a random password once
* Demo customer (DemoSeeder): `thandi@example.com` / `Customer@2026` (approved business account)
* Local dev uses SQLite (`writable/versatile.db`). Emails are not sent locally — every email is written to `writable/mail/*.html` for preview.

> **OneDrive note:** OneDrive can mark `writable/session` read-only. The app falls back to a temp
> folder automatically, but you can clear it with `attrib -R writable\session`. Production should
> not live in a synced folder.

## Production deployment — DirectAdmin / shared hosting (no Git, no SSH)

1. On your PC: `powershell -ExecutionPolicy Bypass -File build-release.ps1` → `release\versatile-release-<date>.zip`
   (contains `versatile\` = app + vendor, and `public_html\` = web files; no `.env`, no local DB, no uploads).
2. DirectAdmin › File Manager › `/domains/<domain>/` › upload the zip › Extract (overwrite).
3. First time only: copy `versatile/env.production.example` to `versatile/.env`, fill in the domain,
   MySQL and SMTP details and set `installer.key` to a long random value.
4. Visit `https://<domain>/install`, enter the key → runs migrations (and seeds the store on an empty DB).
5. Blank `installer.key` again. `/install` then returns 404.

Updates: build a new zip, upload/extract over the top (your `.env`, uploads, logs and sessions are not in
the zip, so they're kept), then repeat steps 4–5 if the update includes database changes.

## Production deployment — general

1. PHP 8.2+ with `intl`, `mbstring`, `curl`, `mysqli`, `gd`; MySQL 8 / MariaDB 10.6+.
2. Point the web root at `public/` (Apache `.htaccess` included; for Nginx route all requests to `public/index.php`).
3. In `.env`: `CI_ENVIRONMENT = production`, `app.baseURL = 'https://…/'`, `app.forceGlobalSecureRequests = true`,
   switch the database block to MySQL, and set SMTP details.
4. `php spark migrate && php spark db:seed StoreSeeder`
5. Make `writable/` writable by the web server. Back up the database daily.

## PayFast (card / Instant EFT)

Hosted-checkout integration (`app/Libraries/PayFast.php`): signed payment request → PayFast →
ITN callback to `/payfast/itn` which verifies **signature, amount, source IP (live) and a
server-to-server validation** before marking the order paid and moving it to *Processing*.
Duplicate ITNs are ignored; every callback is logged in the order's payment log.

Go-live checklist (Admin › Settings › PayFast shows a live diagnostic of each item):
1. Merchant ID + merchant key from your PayFast dashboard.
2. Set a passphrase in PayFast (*Settings › Security*) and enter the same one in Admin.
3. Untick *Sandbox / test mode*.
4. The site must be on HTTPS on a public domain (PayFast cannot reach `localhost`; while testing
   locally, use **Mark as paid** on the order).

Sandbox defaults to PayFast's public test merchant, so test payments work out of the box.

## Bulk orders & bundles

* **Bulk pricing (Admin › Bulk & bundles)** — store-wide tiers (default 6+ 5%, 12+ 8%, 24+ 12%),
  per-product custom tiers or no discount, units counted per product across all sizes (or per size),
  minimum order qty, “sold in multiples of”, max per online order (above it → quote), and a
  threshold that prompts a bulk quote. Per-product rules are also on each product's edit page with a
  live unit-price preview.
* **Storefront** — bulk price table with live “add N more to save X%” nudge on product pages,
  one-click “add N more” in the cart, live tier pricing on the Bulk order pad, “Save up to X%” on cards.
* **Build-a-bundle** (`/build-a-bundle`) — customers mix any eligible products/sizes into a named
  package; discount by number of different products (default 3+ 5%, 5+ 10%, 7+ 15%). Bundles sit as
  grouped blocks in the cart, are recorded per order line (`bundle_name`), can be saved to the
  account and re-added in one click. Admin controls tiers, minimum items, max lines, eligibility per
  product, and whether bulk tiers stack inside bundles.

## Feature list

Storefront: home, shop with filters/sort/pagination, category pages, product pages (gallery, variants,
server-validated live pricing, reviews, SDS, related/recently viewed, schema.org), cart with AJAX
updates and mini-cart drawer, checkout (guest or account, delivery or collection, PayFast / EFT /
pay-on-account / pay-on-collection), order confirmation, printable SA tax invoice, order tracking,
customer accounts (orders, one-click reorder, addresses, saved lists, quotes, profile, password reset),
about, contact, FAQ, legal, delivery & returns, 404.

Versatile features: facility kit builder, bulk order pad, build-a-bundle, dilution & cost-per-litre
calculator, SDS library, request-a-quote, tiered bulk pricing, saved order lists, business accounts
with credit limits, province delivery estimator, free-delivery meter, instant search, wishlist,
compare, recently viewed, back-in-stock alerts, coupon engine, verified reviews, tax invoices,
order tracking timeline.

Admin: dashboard KPIs & charts, orders (filters, status workflow with stock return, notes, tracking,
record payment, CSV export, invoice), products (variants, images, gallery, SDS, bulk rules, duplicate,
bulk actions), categories, inventory with back-in-stock queue, bulk & bundles, customers (business
account approval, credit limits, CSV export), quotes (price & email), coupons, review moderation,
messages, subscribers, reports, shipping zones, settings, staff roles (admin/manager), WooCommerce
CSV import, audit log.

## Before launch (from the handover)

* Real product photos (currently loaded from the old site's URLs with a branded fallback).
* Confirm contact details, stats, bank details, shipping rates, dilution ratios and product copy in Admin.
* Upload SDS PDFs per product. Have the terms & privacy template text reviewed.
