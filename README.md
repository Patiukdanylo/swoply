# Swoply — Marketplace

A modern, second-hand marketplace built with the TALL stack (Tailwind CSS, Alpine.js, Livewire, Laravel). Swoply lets users swipe through listings, save favorites, message sellers, and complete purchases with Stripe integration.

**Stack:** Laravel 12 · Livewire · Alpine.js · Tailwind CSS · MySQL · Stripe · Laravel Fortify (2FA)

<sub>Built solo as my individual project for the Web Development course at Thomas More University (2025–26). ~90 commits from empty starter kit to the app below.</sub>



## Features

### For guest
- **Browse** - Browse listings with an intuitive swipe interface (like/pass)
- **Create Account** - Create an account to save liked items, message sellers, and complete purchases
- **Login** - Login to save liked items, message sellers, and complete purchases


### For Users
- **Swipe Discovery** - Browse listings with an intuitive swipe interface (like/pass)
- **Create Listings** - Sell items with multiple photos, categories, conditions, and locations
- **Favorites** - Save liked items for later
- **Messaging** - Chat directly with sellers about listings
- **Checkout** - Secure purchases with Stripe payment integration
- **Order Tracking** - Track orders from purchase to delivery
- **Profile Management** - Update profile, avatar, and address details
- **Two-Factor Authentication** - Enhanced account security
- **Dark/Light Theme** - Appearance customization

### For Admins
- **Dashboard** - Overview of platform statistics
- **User Management** - View, edit roles, ban/unban users
- **Listing Management** - Moderate and manage all listings
- **Category Management** - Full CRUD for product categories


## Installation

1. Clone the repository

2. Install PHP dependencies
   ```bash
   composer install
   ```

3. Install Node dependencies
   ```bash
   npm install
   ```

4. Configure environment
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. Set up Stripe
   ```env
   STRIPE_KEY=your_publishable_key
   STRIPE_SECRET=your_secret_key
   ```

6. Create storage link
   ```bash
   php artisan storage:link
   ```

7. Run migrations and seed database
   ```bash
   php artisan migrate --seed
   ```

8. Start development server
   ```bash
   npm run dev & php artisan serve
   ```

## Test Credentials

### Admin Account
| Email | Password |
|-------|----------|
| admin@swipe.test | password |

### Regular Users
| Email | Password |
|-------|----------|
| user1@swipe.test | password |
| user2@swipe.test | password |
| user3@swipe.test | password |
| user4@swipe.test | password |
| user5@swipe.test | password |

### Stripe Test Cards
| Type | Card Number |
|------|-------------|
| Success | 4242 4242 4242 4242 |
| Decline | 4000 0000 0000 0002 |
| Requires Auth | 4000 0025 0000 3155 |

## Screenshots

![Screenshot 1](screenshots/screen1.png)

![Screenshot 2](screenshots/screen2.png)

![Screenshot 3](screenshots/screen3.png)

![Screenshot 4](screenshots/screen4.png)

![Screenshot 5](screenshots/screen5.png)

![Screenshot 6](screenshots/screen6.png)