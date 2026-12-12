# Syrina Bee Honey Shop

A complete PHP e-commerce solution for selling honey products online with **Cash on Delivery** payment only.

## Features

### Customer Features
- 🛒 Shopping cart functionality
- 📦 Product browsing and search
- 📝 Easy checkout process
- 💵 Cash on Delivery payment
- 📍 Order tracking
- 📱 Responsive design

### Admin Features
- 📊 Dashboard with statistics
- 📦 Product management (CRUD)
- 📁 Category management
- 📋 Order management with status updates
- 👤 Admin profile management

## Requirements

- PHP 7.4 or higher
- MongoDB PHP Extension
- Composer

## Installation

1. **Clone or copy the project** to your web server directory.

2. **Install PHP dependencies**:
   ```bash
   cd /path/to/annahl/new
   composer install
   ```

3. **Configure the database**:
   - Open `config/config.php`
   - Update `SITE_URL` to match your domain
   - The MongoDB connection is already configured

4. **Create uploads directories** (if not already created):
   ```bash
   mkdir -p uploads/products uploads/categories
   chmod 755 uploads uploads/products uploads/categories
   ```

5. **Access the site**:
   - Frontend: `http://your-domain/annahl/new/`
   - Admin: `http://your-domain/annahl/new/admin/`

## Default Admin Credentials

```
Email: admin@annahl.com
Password: admin123
```

⚠️ **Important**: Change these credentials after first login!

## Project Structure

```
new/
├── admin/                 # Admin panel
│   ├── css/              # Admin styles
│   ├── js/               # Admin scripts
│   ├── includes/         # Admin header/footer
│   ├── index.php         # Dashboard
│   ├── orders.php        # Orders list
│   ├── order-view.php    # Order details
│   ├── products.php      # Products list
│   ├── product-add.php   # Add product
│   ├── product-edit.php  # Edit product
│   ├── categories.php    # Categories list
│   ├── category-add.php  # Add category
│   ├── category-edit.php # Edit category
│   ├── profile.php       # Admin profile
│   ├── login.php         # Admin login
│   └── logout.php        # Admin logout
├── assets/               # Frontend assets
│   ├── css/              # Stylesheets
│   ├── js/               # JavaScript
│   ├── fonts/            # Web fonts
│   └── images/           # Static images
├── config/               # Configuration
│   └── config.php        # Main config file
├── includes/             # PHP includes
│   ├── functions.php     # Helper functions
│   ├── Product.php       # Product model
│   ├── Category.php      # Category model
│   ├── Order.php         # Order model
│   ├── Admin.php         # Admin model
│   ├── header.php        # Frontend header
│   └── footer.php        # Frontend footer
├── uploads/              # User uploads
│   ├── products/         # Product images
│   └── categories/       # Category images
├── index.php             # Homepage
├── shop.php              # Shop page
├── product.php           # Product details
├── cart.php              # Shopping cart
├── checkout.php          # Checkout page
├── order-confirmation.php # Order confirmation
├── track-order.php       # Track order
├── about.php             # About page
├── contact.php           # Contact page
├── composer.json         # Composer dependencies
└── README.md             # This file
```

## MongoDB Collections

### products
- `_id`: ObjectId
- `name`: String
- `slug`: String
- `description`: String
- `short_description`: String
- `price`: Float
- `sale_price`: Float (nullable)
- `image`: String (path)
- `gallery`: Array
- `category_id`: String
- `stock`: Integer
- `weight`: String
- `featured`: Boolean
- `status`: String (active/inactive)
- `created_at`: DateTime
- `updated_at`: DateTime

### categories
- `_id`: ObjectId
- `name`: String
- `slug`: String
- `description`: String
- `image`: String (path)
- `status`: String (active/inactive)
- `created_at`: DateTime
- `updated_at`: DateTime

### orders
- `_id`: ObjectId
- `order_number`: String
- `customer`: Object (name, email, phone, address, city, notes)
- `items`: Array
- `subtotal`: Float
- `shipping`: Float
- `total`: Float
- `payment_method`: String (always 'cod')
- `status`: String (pending/confirmed/processing/shipped/delivered/cancelled)
- `admin_notes`: Array
- `created_at`: DateTime
- `updated_at`: DateTime

### admins
- `_id`: ObjectId
- `name`: String
- `email`: String
- `password`: String (hashed)
- `role`: String (admin/super_admin)
- `status`: String (active/inactive)
- `last_login`: DateTime
- `created_at`: DateTime
- `updated_at`: DateTime

## Shipping

- **Free shipping** for orders over 200 DH
- **30 DH** shipping fee for orders under 200 DH

## Support

For any questions or issues, please contact the development team.

## License

This project is licensed under the MIT License.
