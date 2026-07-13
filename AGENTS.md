# Mebel Maaff — Custom Furniture E-Commerce (D2C)

## Project
Laravel 11 app built with Tailwind CSS v4. SQLite database.

## Laravel Setup
- PHP 8.4, Laravel 11
- Run: `php artisan serve` (starts on localhost:8000)
- DB: `database/database.sqlite`
- Commands: `php artisan migrate`, `php artisan make:model`, `php artisan make:controller`, `php artisan make:migration`

## Key Features to Build (from PDF spec)

### 1. Custom Order Builder (Configurator)
- Choose product type: Cabinet (lemari), Door (pintu)
- Dimensions: Length, Width, Thickness (cm)
- Material: Teak (jati), Mahogany (mahoni)
- Finishing: Natural, Duco, Melamine
- Auto-calculate price: area × material_cost + finishing_cost + labor
- Show estimated price instantly via JS (live update on input change)

### 2. Database Models
- **Product** — name, slug, description, base_price, images
- **Order** — customer name, email, phone, shipping_address, city, total_amount, dp_amount (50%), status (pending, production, qc, ready, shipped, delivered), created_at
- **OrderItem** — order_id, product_type, length, width, thickness, material, finishing, quantity, unit_price, subtotal
- **TrackingUpdate** — order_id, stage, description, photo_url, created_at

### 3. Order Management + Split Payment
- DP 50% at checkout, remaining 50% after production
- Invoice system
- Order status workflow: pending → production → qc → ready → shipped → delivered

### 4. Live Tracking Dashboard
- Track order by order ID / phone
- Show production stages with photo evidence
- Stages: Menunggu Bahan → Pemotongan & Perakitan → Finishing → Quality Check → Siap Kirim

### 5. Cargo Shipping Integration
- Shipping cost based on destination city zone
- Admin enters delivery info (vehicle, driver, waybill)
- Cities: Jakarta, Surabaya, Bandung, Yogyakarta, Semarang, Medan

### 6. Portfolio Page
- Gallery of completed furniture with photos and descriptions

## Design System
- Font display: Libre Caslon Text (serif)
- Font body: Hanken Grotesk (sans-serif)
- Material Symbols for icons
- Colors: warm earth tones (brown primary #322214, rust secondary #904c2e)
- Layout: max-width 1280px, 24px gutter, 64px desktop margin
- Mobile-friendly with bottom nav bar

## Routes
- `/` — Home
- `/portfolio` — Portfolio gallery
- `/configurator` — Order builder configurator
- `/tracking` — Order tracking dashboard
- `/about` — About page
- `/order/save` — POST - save order from configurator
- `/tracking/lookup` — POST - look up order by ID/phone

## Tech Stack
- Laravel 11 + Blade templating
- Tailwind CSS v4
- SQLite
- No auth needed (admin routes use simple guard/session)
