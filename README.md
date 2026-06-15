# OasisFlow SaaS - Production-Ready Multi-Tenant Water Delivery Platform

A complete, production-ready multi-tenant SaaS platform for water delivery companies to manage their businesses independently.

## Features

### Multi-Tenancy
- Complete data isolation between tenants
- Subdomain and custom domain support
- Tenant-specific branding and customization
- Trial and subscription management

### Customer Portal
- User registration and authentication
- Order management (create, track, cancel)
- Multiple delivery addresses
- Digital wallet with balance management
- Bottle tracking and deposits
- Subscription management
- Order tracking with real-time updates
- Invoices and receipt generation

### Driver Portal (Mobile-First)
- Assignment and route management
- Real-time GPS tracking
- Delivery completion with photos/signatures
- Bottle collection tracking
- Earnings and payment history
- Performance ratings and statistics

### Admin Dashboard
- Customer management
- Driver management and scheduling
- Order management and fulfillment
- Product inventory management
- Route optimization
- Financial reporting
- Expense tracking
- Payroll management
- Bottle inventory tracking
- Coupon and promotion management
- Analytics and reporting

### Super Admin (SaaS Management)
- Tenant management
- Subscription and billing management
- Revenue analytics
- Feature management per plan
- Platform-wide statistics

### Finance System
- Revenue tracking
- Expense management
- Driver payroll processing
- Wallet transactions
- Payment gateway integration
- Financial reports (PDF/Excel)

### Bottle Tracking
- Issue and track bottles
- Return processing
- Deposit management
- Damage claims
- Complete audit trail

### Notifications
- Email notifications
- WhatsApp integration layer
- Order updates
- Delivery alerts
- Payment confirmations
- Promotional messages

### Payment Methods
- Cash on Delivery
- Digital Wallet
- Bank Transfer
- PayTabs integration
- Telr integration
- Stripe integration

## Tech Stack

### Backend
- **Framework**: Laravel 12
- **Language**: PHP 8.2+
- **Database**: MySQL 8.0+
- **Authentication**: Laravel Sanctum

### Frontend
- **HTML5** & **CSS3**
- **Bootstrap 5**
- **Vanilla JavaScript**
- **Chart.js** (Analytics)
- **Leaflet** (Maps)

### DevOps
- **Hosting**: Shared hosting compatible
- **Package Manager**: Composer, npm
- **Server Requirements**: PHP 8.2, MySQL, Apache/Nginx

## Installation

### Prerequisites
- PHP 8.2 or higher
- MySQL 8.0 or higher
- Composer
- Node.js & npm

### Setup Instructions

1. **Clone the repository**
```bash
git clone https://github.com/alihajavaid/Water-Delivery-System.git
cd Water-Delivery-System
```

2. **Install dependencies**
```bash
composer install
npm install
```

3. **Environment setup**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Configure database**
Edit `.env` file:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=oasisflow_saas
DB_USERNAME=root
DB_PASSWORD=
```

5. **Run migrations**
```bash
php artisan migrate
php artisan db:seed
```

6. **Build assets**
```bash
npm run build
```

7. **Start the application**
```bash
php artisan serve
```

Access at: `http://localhost:8000`

## Default Credentials

After seeding, use these credentials:

**Admin:**
- Email: `admin@oasisflow.local`
- Password: `admin123`

**Driver:**
- Email: `driver1@oasisflow.local`
- Password: `driver123`

**Customer:**
- Email: `customer1@example.com`
- Password: (set during registration)

## Project Structure

```
/
├── app/
│   ├── Controllers/          # Application controllers
│   ├── Models/              # Eloquent models
│   ├── Services/            # Business logic services
│   ├── Middleware/          # Middleware classes
│   └── Traits/              # Reusable traits
├── database/
│   ├── migrations/          # Database migrations
│   └── seeders/             # Database seeders
├── routes/
│   ├── web.php              # Web routes
│   └── api.php              # API routes
├── resources/
│   ├── views/               # Blade templates
│   ├── css/                 # Stylesheets
│   └── js/                  # JavaScript files
├── public/                  # Public assets
├── config/                  # Configuration files
└── bootstrap/               # Bootstrap files
```

## Database Schema

### Core Tables
- `tenants` - Tenant information
- `users` - User accounts
- `customers` - Customer profiles
- `drivers` - Driver profiles
- `products` - Product catalog
- `orders` - Customer orders
- `order_items` - Order line items
- `deliveries` - Delivery tracking
- `routes` - Delivery routes

### Finance Tables
- `wallets` - Customer wallets
- `wallet_transactions` - Wallet activity
- `payments` - Payment records
- `expenses` - Operational expenses
- `payroll` - Driver payments

### Operational Tables
- `vehicles` - Fleet management
- `coupons` - Discount codes
- `bottles` - Bottle inventory
- `subscriptions` - Recurring orders
- `addresses` - Customer locations
- `notifications` - System notifications
- `audit_logs` - Change tracking

## API Documentation

### Authentication
All API endpoints require Bearer token authentication:
```
Authorization: Bearer {sanctum_token}
```

### Customer Endpoints
- `GET /api/customer/orders` - List customer orders
- `POST /api/customer/orders` - Create new order
- `GET /api/customer/orders/{id}` - Get order details
- `GET /api/customer/wallet` - Get wallet balance
- `GET /api/customer/addresses` - List addresses

### Driver Endpoints
- `GET /api/driver/deliveries` - List assigned deliveries
- `GET /api/driver/deliveries/{id}` - Get delivery details
- `POST /api/driver/deliveries/{id}/start` - Start delivery
- `POST /api/driver/deliveries/{id}/complete` - Complete delivery
- `POST /api/driver/location` - Update GPS location
- `GET /api/driver/earnings` - Get earnings

### Public Endpoints
- `GET /api/public/products` - List products
- `GET /api/public/tenant-info` - Get tenant information

## Configuration

### Tenant Branding
In the admin panel, customize:
- Logo and favicon
- Primary and secondary colors
- Domain configuration
- Contact information

### Payment Gateway Setup

Edit `.env`:
```
STRIPE_PUBLIC_KEY=your_key
STRIPE_SECRET_KEY=your_key

PAYPAL_CLIENT_ID=your_id
PAYPAL_CLIENT_SECRET=your_secret

TWILIO_ACCOUNT_SID=your_sid
TWILIO_AUTH_TOKEN=your_token
TWILIO_PHONE_NUMBER=your_number
```

## Security Features

- ✅ CSRF protection
- ✅ XSS protection
- ✅ SQL injection prevention (Prepared statements)
- ✅ Password hashing (bcrypt/argon2)
- ✅ Role-Based Access Control (RBAC)
- ✅ Secure session management
- ✅ Rate limiting
- ✅ Audit logging
- ✅ Two-factor authentication ready
- ✅ CORS protection

## Performance Optimization

- Database query optimization with proper indexing
- Eager loading to prevent N+1 queries
- Caching strategies implemented
- Lazy loading of assets
- Minified CSS/JS
- Image optimization
- Database connection pooling ready

## Deployment

### Shared Hosting Deployment

1. **Upload files** via FTP
2. **Create database** via cPanel
3. **Set file permissions**:
   ```bash
   chmod 755 storage bootstrap
   chmod 644 .env
   ```
4. **Run migrations**:
   ```bash
   php artisan migrate --force
   ```
5. **Configure .htaccess** for clean URLs
6. **Set cron job** for scheduled tasks

### Environment Variables

Production `.env` setup:
```
APP_ENV=production
APP_DEBUG=false
DB_HOST=localhost
MAIL_MAILER=smtp
CACHE_DRIVER=redis
SESSION_DRIVER=cookie
```

## Monitoring & Maintenance

- Enable error logging in `config/logging.php`
- Monitor database performance
- Regular backup strategy
- Update dependencies periodically
- Monitor server resources

## Support & Documentation

For detailed documentation on specific features, refer to:
- [API Documentation](./docs/API.md)
- [Admin Guide](./docs/ADMIN.md)
- [Driver Guide](./docs/DRIVER.md)
- [Customer Guide](./docs/CUSTOMER.md)

## License

Proprietary - OasisFlow SaaS

## Version

Current Version: 1.0.0
Release Date: June 2026

## Credits

- **Architecture**: Senior SaaS Architect
- **Development**: Senior Full Stack Engineer
- **Backend**: Senior PHP Architect
- **Design**: Senior UI/UX Designer
- **Database**: Database Architect
- **DevOps**: DevOps Engineer
- **Security**: Security Engineer
- **Product**: Product Manager

---

**Built with ❤️ for water delivery businesses worldwide.**
