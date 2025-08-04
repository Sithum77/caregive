# Care Link – Hospital & Caregiver Management Platform

A full-stack healthcare service and medical equipment e-commerce web application built with **Laravel (PHP)**, **Eloquent ORM**, and **Bootstrap**. The platform connects patients with certified caregivers, streamlines admin approval workflows, and provides an integrated shopping cart for home-care medical equipment.

## Key Features

### Customer Portal
- **Caregiver Directory & Booking (`/caregiver`, `/book`):** Browse certified caregivers by specialty and service area, and submit care booking requests with patient details and preferred dates.
- **Medical Equipment Shop & Cart (`/sell`, `/cart`):** Browse home-care medical equipment (wheelchairs, walkers, adjustable medical beds), manage item quantities in a live shopping cart, and complete checkout orders.
- **Customer Dashboard (`/dashboard`):** Track submitted caregiver bookings and equipment orders with real-time status updates (`Pending`, `Confirmed`, `Completed`).

### Admin Dashboard (`/admin/dashboard`)
- **Role-Based Access Control:** Protected admin routes separated from standard customer accounts.
- **Caregiver & Product Management (CRUD):** Add, update, and remove caregiver profiles and medical equipment listings with image uploads.
- **Booking & Order Moderation:** Review incoming patient booking requests and equipment orders, updating statuses across the fulfillment lifecycle.

## Tech Stack
- **Backend:** PHP, Laravel (MVC Architecture, Eloquent ORM, Blade)
- **Frontend:** HTML5, CSS3, Bootstrap
- **Database:** SQLite / MySQL

## Local Setup Instructions

1. Clone the repository:
   ```bash
   git clone [https://github.com/Sithum77/caregive.git](https://github.com/Sithum77/caregive.git)
   cd caregive
   ```
2. Install PHP dependencies and configure environment:
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```
3. Run database migrations with sample seed data and start the server:
   ```bash
   php artisan migrate --seed
   php artisan serve
   ```
4. Open `http://127.0.0.1:8000` in your browser.

### Demo Credentials
- **Admin:** `admin@carelink.com` | **Password:** `password123`
- **Customer:** `user@carelink.com` | **Password:** `password123`
