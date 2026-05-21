# M-Konekt Laravel Backend API

Backend API for the M-Konekt / Mkulima Connect Global Trading Flutter app.

It includes:

- Phone/password auth with Laravel Sanctum tokens
- OTP send/verify development flow
- Marketplace products and categories
- My listings
- Orders
- Campaigns and value-chain programs
- Mchongo Pembejeo educational campaign entries
- Forum categories, posts, replies, likes
- News and events
- Weather advisories
- Testimonials and gallery items

## 1. Install

```bash
cd mkonekt_backend
composer install
cp .env.example .env
php artisan key:generate
```

## 2. Create MySQL database

```bash
mysql -u root -p -e "CREATE DATABASE mkonekt CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Then edit `.env` if your MySQL username/password is different.

## 3. Migrate and seed

```bash
php artisan migrate:fresh --seed
```

Default test users:

| Role | Phone | Password |
|---|---|---|
| Admin | 0760184537 | password123 |
| Farmer | 0712345678 | password123 |
| Buyer | 0723456789 | password123 |

## 4. Run API for Android phone

```bash
php artisan serve --host=0.0.0.0 --port=8000
```

Find your laptop IP:

```bash
hostname -I | awk '{print $1}'
```

In Flutter, change:

```dart
static const baseUrl = 'https://api.mkonekt.mcgt.co.tz/api/v1';
```

to:

```dart
static const baseUrl = 'http://YOUR_LAPTOP_IP:8000/api/v1';
```

Example:

```dart
static const baseUrl = 'http://192.168.1.45:8000/api/v1';
```

Your phone and laptop must be on the same Wi-Fi network.

## 5. Main API routes

### Auth

```text
POST   /api/v1/auth/register
POST   /api/v1/auth/login
POST   /api/v1/auth/otp/send
POST   /api/v1/auth/otp/verify
GET    /api/v1/auth/profile          Bearer token
PUT    /api/v1/auth/profile          Bearer token
POST   /api/v1/auth/logout           Bearer token
```

### Marketplace

```text
GET    /api/v1/products
GET    /api/v1/products/categories
GET    /api/v1/products/{id}
POST   /api/v1/products              Bearer token
PUT    /api/v1/products/{id}          Bearer token
DELETE /api/v1/products/{id}          Bearer token
GET    /api/v1/products/my-listings   Bearer token
```

### Campaigns and Mchongo

```text
GET    /api/v1/campaigns
GET    /api/v1/campaigns/{slug}
POST   /api/v1/mchongo/enter          Bearer token
GET    /api/v1/mchongo/my-status      Bearer token
GET    /api/v1/mchongo/winners
```

### Forum

```text
GET    /api/v1/forum/categories
GET    /api/v1/forum/posts
GET    /api/v1/forum/posts/{id}
POST   /api/v1/forum/posts            Bearer token
POST   /api/v1/forum/posts/{id}/replies Bearer token
POST   /api/v1/forum/posts/{id}/like  Bearer token
```

### Content

```text
GET    /api/v1/news
GET    /api/v1/events
GET    /api/v1/weather
GET    /api/v1/testimonials
GET    /api/v1/gallery
```

## 6. Test with curl

Register:

```bash
curl -X POST http://127.0.0.1:8000/api/v1/auth/register \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"name":"Test User","phone":"0799999999","password":"password123","role":"farmer"}'
```

Login:

```bash
curl -X POST http://127.0.0.1:8000/api/v1/auth/login \
  -H "Accept: application/json" \
  -H "Content-Type: application/json" \
  -d '{"phone":"0712345678","password":"password123"}'
```

Products:

```bash
curl http://127.0.0.1:8000/api/v1/products
```

## Notes

The `mchongo` module is implemented as an educational campaign/quiz entry system. It does not include betting, paid entries, odds, or gambling payment flows.
