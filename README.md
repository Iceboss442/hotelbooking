# Aurelia Hotels Collection

A premium, full-stack hotel booking website built with **PHP + MySQL + Tailwind CSS + Vanilla JavaScript**.

## Features

- **Stunning, mobile-first design** — luxury navy/gold palette, elegant typography (Cormorant Garamond + Inter), glassmorphism, smooth animations
- **Public pages** — homepage with hero search, featured hotels, destinations, testimonials, newsletter
- **Hotel search** — filterable listing with price range, star rating, amenity filters
- **Hotel detail** — image gallery, amenities, rooms with pricing, reviews with star ratings
- **Booking flow** — multi-step form (dates → guest details → confirmation), live price calculator
- **User auth** — register, login, logout with bcrypt password hashing
- **User dashboard** — view upcoming and past bookings
- **Admin panel** — manage hotels, rooms, and bookings with a clean sidebar layout
- **Secure** — CSRF tokens, prepared statements, password hashing, input sanitization
- **6 demo hotels** with real Unsplash images, 12 rooms, 9 reviews, 18 amenities

## Tech Stack

| Layer     | Technology                                                        |
|-----------|-------------------------------------------------------------------|
| Frontend  | HTML5 + [Tailwind CSS v3](https://tailwindcss.com) (via CDN) + Vanilla JS |
| Backend   | PHP 8.4 (procedural, no frameworks)                               |
| Database  | MySQL / MariaDB 11.x                                              |
| Assets    | Google Fonts (Inter, Cormorant Garamond), Unsplash images         |

## Quick Start

### 1. Prerequisites

- PHP 8.0+ with `pdo_mysql`, `mbstring` extensions
- MySQL or MariaDB 10.5+
- Composer (optional)

### 2. Setup Database

```bash
# Create the database and apply schema
mysql -u root -p < database/schema.sql

# Seed demo users (bcrypt-hashed passwords)
php database/seed_users.php
```

### 3. Run the Dev Server

```bash
php -S 0.0.0.0:8011 -t .
```

Visit **http://localhost:8011** in your browser.

> **Note:** The built-in PHP server serves the project root directly. No Apache/Nginx required for development.

### 4. Demo Credentials

| Role   | Email             | Password   |
|--------|-------------------|------------|
| Guest  | guest@demo.com    | password   |
| Admin  | admin@demo.com    | admin123   |

## Project Structure

```
hotelbooking/
├── admin/               # Admin panel pages
│   ├── inc.php         # Admin auth layout wrapper
│   ├── login.php       # Admin login
│   ├── dashboard.php   # Admin overview
│   ├── hotels.php      # CRUD hotels
│   ├── rooms.php       # CRUD rooms
│   └── bookings.php    # View/update bookings
├── assets/
│   ├── css/app.css     # Custom styles (luxury design layer)
│   └── js/app.js       # All client-side interactivity
├── config/
│   ├── app.php         # App helpers, sessions, flash messages
│   └── database.php    # PDO connection
├── database/
│   ├── schema.sql      # Full schema + seed data
│   └── seed_users.php  # Demo user passwords (bcrypt)
├── includes/
│   ├── auth.php        # Login, register, logout functions
│   ├── bootstrap.php   # Entry loader for public pages
│   ├── layout.php      # render_header() / render_footer()
│   └── models.php      # Data-access functions
├── uploads/            # Static directory
├── index.php           # Homepage
├── search.php          # Hotel listing with filters
├── hotel.php           # Hotel detail + rooms + reviews
├── booking.php         # Booking form + confirmation
├── login.php           # Login page
├── register.php        # Registration
├── logout.php          # Logout handler
├── dashboard.php       # User bookings dashboard
├── about.php           # About page
├── contact.php         # Contact form
└── review-submit.php   # Review submission handler
```

## Database Schema

Seven tables with foreign keys:

- **users** — guests and admin accounts
- **hotels** — property details, gallery, location
- **rooms** — room types per hotel with pricing/capacity
- **amenities** — master list (Free WiFi, Pool, Spa, etc.)
- **room_amenities** — many-to-many room ↔ amenity
- **bookings** — reservation records with status tracking
- **reviews** — user reviews with star ratings

## Design System

- **Color palette:** Navy (#0b1220 / #111a2e), Gold (#c9a662), Cream (#f7f1e6)
- **Typography:** Cormorant Garamond (display headings), Inter (body/copy)
- **Components:** Glassmorphism search bar, subtle shadows, gold gradients, pill badges
- **Responsive:** Mobile-first. The entire site works beautifully on phones first, then scales up to tablets/desktops
- **Micro-interactions:** Card hover lifts, image zoom, button transitions, mobile slide menu, fade-in on scroll

## License

MIT