# Crochet Blooms - Online Shopping System

A full-stack e-commerce platform for selling crochet flowers and bouquets, built with PHP, MySQL, HTML5, Bootstrap 5, and JavaScript.

## Project Overview

Crochet Blooms is an e-commerce platform inspired by Shopee and Shein, specifically designed for selling handcrafted crochet flowers and bouquets. The platform features a modern, warm brown gradient design with cream and neutral tones, creating a cozy shopping experience.

## Features

### Customer Features
- ✅ Browse product catalog with filters
- ✅ View detailed product information
- ✅ Shopping cart management
- ✅ User registration and authentication
- ✅ Order history and tracking
- ✅ Responsive design

### Admin Features
- ✅ Product management (CRUD operations)
- ✅ Order management
- ✅ Inventory management
- ✅ Automatic logging system

## Color Scheme

**Warm Brown Gradient Theme:**
- Primary Brown: `#8B6F47`
- Secondary Tan: `#D4A574`
- Dark Brown: `#5F4A3B`
- Cream: `#F5E6D3`
- Off-White: `#FAF8F5`
- Accent: `#C17A4A`

## Project Structure

```
crochet-bloomsv2/
├── config/
│   └── database.php              # Database connection configuration
├── api/
│   ├── auth.php                  # Authentication endpoints
│   ├── products.php              # Product management endpoints
│   └── orders.php                # Order management endpoints
├── includes/
│   └── functions.php             # Helper functions
├── pages/
│   ├── home.php                  # Homepage
│   ├── products.php              # Product listing (with filters)
│   ├── product-detail.php        # Single product page
│   ├── cart.php                  # Shopping cart
│   ├── checkout.php              # Checkout process
│   └── orders.php                # Customer orders history
├── css/
│   ├── global.css                # Global styles (all pages)
│   ├── home.css                  # Homepage specific styles
│   ├── products.css              # Products page styles
│   ├── product-detail.css        # Product detail page styles
│   ├── cart.css                  # Cart page styles
│   ├── checkout.css              # Checkout page styles
│   ├── orders.css                # Orders page styles
│   └── style.css                 # Backward compatibility (imports global.css)
├── js/
│   └── script.js                 # Frontend JavaScript (auth modal, API calls)
├── images/
│   ├── bannerimages/             # Banner/hero images
│   ├── products/                 # Product images (28 product images)
│   └── elements/                 # Decorative elements (logos, flowers)
├── uploads/                      # User-uploaded content directory
├── setup_database.sql            # Database schema
└── index.php                     # Main router
```

## Setup Instructions

### Prerequisites
- XAMPP (or any Apache + MySQL stack)
- PHP 7.4 or higher
- MySQL 5.7 or higher

### Installation

1. **Clone or download the project** into your XAMPP htdocs folder:
   ```
   C:\xampp\htdocs\crochet-bloomsv2\
   ```

2. **Import the database schema**:
   ```bash
   mysql -u root < setup_database.sql
   ```
   Or use phpMyAdmin:
   - Create new database named `crochet_blooms_db`
   - Import `setup_database.sql`

3. **Configure database credentials** (if needed):
   Edit `config/database.php`:
   ```php
   define('DB_HOST', 'localhost');
   define('DB_USER', 'root');          // Your MySQL username
   define('DB_PASS', '');              // Your MySQL password
   define('DB_NAME', 'crochet_blooms_db');
   ```

4. **Start XAMPP**:
   - Open XAMPP Control Panel
   - Start Apache and MySQL services

5. **Access the application**:
   ```
   http://localhost/crochet-bloomsv2/
   ```

## API Endpoints

### Authentication Endpoints
```
POST   /api/auth.php?action=register     # Register new customer
POST   /api/auth.php?action=login        # Login customer
GET    /api/auth.php?action=logout       # Logout customer
GET    /api/auth.php?action=check        # Check login status
```

**Request Example (Register):**
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "phone": "09123456789",
  "address": "123 Main St, City",
  "password": "securepass123"
}
```

### Product Endpoints
```
GET    /api/products.php?action=list&page=1         # Get products (paginated)
GET    /api/products.php?action=detail&id=1         # Get product details
GET    /api/products.php?action=search&q=rose       # Search products
POST   /api/products.php?action=create              # Create product (Admin)
POST   /api/products.php?action=update              # Update product (Admin)
POST   /api/products.php?action=delete&id=1        # Delete product (Admin)
```

### Order Endpoints
```
POST   /api/orders.php?action=create                # Create order
GET    /api/orders.php?action=list                  # Get customer orders
GET    /api/orders.php?action=detail&id=1          # Get order details
POST   /api/orders.php?action=add-product           # Add product to order
POST   /api/orders.php?action=update-status         # Update order status (Admin)
```

## Database Schema

### Tables
- **Admin** - Admin user accounts
- **Customer** - Customer accounts with authentication
- **Product** - Product catalog
- **Inventory** - Material/stock management
- **Orders** - Order records
- **Order_Product** - Order items (many-to-many)
- **Transaction** - Payment transactions
- **Logs** - Automatic audit logs

### Sample Data Included
- 2 Admin accounts
- 4 Customer test accounts (with hashed passwords)
- 8 Product listings with stock
- Sample transactions

**Test Credentials:**
```
Email: hannahb123@yahoo.com
Password: password (after hashing)
```

## Technologies Used

- **Backend**: PHP 7.4+
- **Database**: MySQL
- **Frontend**: HTML5, Bootstrap 5, Vanilla JavaScript
- **Server**: Apache (XAMPP recommended)
- **Authentication**: PHP Sessions, Password Hashing (bcrypt)
- **Images**: 28+ product images included

## Phase Completion Status

### Phase 1 ✅ - Backend Setup
- [x] Database schema created & enhanced
- [x] PHP MVC folder structure
- [x] Database connection configured
- [x] Authentication API (register, login, logout)
- [x] Products API (CRUD, search, list)
- [x] Orders API (CRUD, status management)
- [x] Helper functions

### Phase 2 ✅ - Frontend with Design System
- [x] Separate CSS file per page
- [x] Warm brown gradient color scheme
- [x] Global CSS with brand colors
- [x] Beautiful navigation bar
- [x] Responsive card designs
- [x] Product images integrated (28 products)
- [x] Banner images in hero section
- [x] Product listing with filters
- [x] Product detail page
- [x] Shopping cart page
- [x] Checkout page (multi-step form)
- [x] Orders history page
- [x] Authentication modal
- [x] Footer on all pages
- [x] Smooth animations and transitions

### Phase 3 - Features (In Progress)
- [ ] Working shopping cart (localStorage persistence)
- [ ] Payment gateway integration (GCash, PayMaya)
- [ ] SMS/Email notifications
- [ ] Shipping tracking
- [ ] Admin dashboard
- [ ] Review and rating system
- [ ] Wishlist functionality
- [ ] Product recommendations

## File Sizes & Assets

- **Product Images**: 28 high-quality images
- **Banner Images**: 3 hero images
- **Decorative Elements**: Logo and flower graphics
- **Total CSS**: 7 CSS files (global + 6 page-specific)
- **Total Pages**: 6 main pages + API endpoints

## Responsive Design

All pages are fully responsive and optimized for:
- Desktop (1920px - 1440px)
- Laptop (1439px - 1024px)
- Tablet (1023px - 768px)
- Mobile (767px and below)

## Performance Optimizations

- Bootstrap 5 CDN for faster loading
- Minified CSS and deferred JavaScript
- Image optimization in product catalog
- Sticky navigation for better UX
- Smooth animations with CSS transitions

## Security Features

- Password hashing with bcrypt
- SQL-safe input sanitization
- Session-based authentication
- CSRF protection ready
- Email validation
- Admin route protection (template ready)

## Known Limitations & TODOs

- Cart functionality uses client-side only (localStorage needed)
- Payment gateway not yet integrated
- Email notifications not configured
- SMS notifications not configured
- Admin authentication checks marked as TODO
- Product images mapped manually (database integration needed for phase 3)

## Future Enhancements

1. **Phase 3 Priority**:
   - Implement shopping cart persistence
   - Integrate payment gateways
   - Add email/SMS notifications
   - Build admin dashboard

2. **Phase 4**:
   - User reviews and ratings
   - Wishlist system
   - Product recommendations
   - Search analytics

3. **Phase 5**:
   - Mobile app version
   - AI product recommendations
   - Customer support chat
   - Seller management (multi-vendor)

## Team Members

- Hannah Faye Bayno
- Lord Zedric Cabuyoc
- Geridyz Fermin
- Keith Alexander Vallente

**Course**: CCE104L Information Management – Final Project

## License

Private - Crochet Blooms © 2026

---

**Last Updated**: March 3, 2026
**Current Version**: Phase 2 - Frontend Complete

#   C r o c h e t - B l o o m s - S y s t e m  
 