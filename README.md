# HoneyBee Beauty

An online beauty store built with Laravel. Customers browse products, keep a cart and wishlist, and place orders. Admins manage the shop from their own panel.

## Features

**Store**

- Products, categories, offers and content pages
- Cart and wishlist for logged-in customers
- Checkout with delivery address and payment choice
- Customer profile and contact form

**Admin**

- Products with images, categories and subcategories
- Home page banners
- Orders and their status

## Built with

- PHP 8.2+ and Laravel 10
- MySQL
- Blade, Bootstrap 5 and Vite

## Setup

You need PHP 8.2 or newer, Composer and MySQL. You also need Node.js for the front-end files.

1. Get the code and install the packages:

   ```bash
   git clone https://github.com/renugangwar1/honeyBEE.git
   cd honeyBEE
   composer install
   npm install
   npm run build
   ```

2. Create your settings file and app key:

   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. Create an empty MySQL database, then set its name and login in `.env`:

   ```env
   DB_DATABASE=honeybee
   DB_USERNAME=root
   DB_PASSWORD=
   ```

4. Create the tables, sample pages and the first admin account, and make uploaded images visible:

   ```bash
   php artisan migrate --seed
   php artisan storage:link
   ```

5. Start the app and open <http://127.0.0.1:8000>:

   ```bash
   php artisan serve
   ```

The admin login is set in [`database/seeders/AdminUserSeeder.php`](database/seeders/AdminUserSeeder.php). **Change it there before you run step 4** on any computer other people can reach.

## Good to know

Razorpay and Stripe can be chosen at checkout, but no payment gateway is connected yet. The order is saved with the chosen method and no money is taken.
