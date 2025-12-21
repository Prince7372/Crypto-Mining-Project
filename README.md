# CryptoMine Pro - Crypto Mining Machine Store

A professional PHP + MySQL e-commerce website for selling cryptocurrency mining equipment, inspired by IndiaMART's B2B design.

## Features

### Frontend
- **Home Page**: Hero banner, featured products, trust badges, category showcase
- **Products Page**: 5-column grid layout, category filter, search, pagination
- **Product Detail**: Full specifications, image gallery, enquiry form
- **About Us**: Company info, stats, certifications, trust badges
- **Services**: Mining sales, consultation, hosting, repair, warranty
- **Contact**: Contact form, Google Maps, WhatsApp integration

### Admin Panel
- Secure login (default: admin / admin123)
- Dashboard with stats and quick actions
- Product management (CRUD, image upload)
- Category management
- Enquiry management with status tracking
- Site settings configuration

### Technical Features
- Responsive design (5/4/3/2/1 columns based on screen size)
- Bootstrap 5 UI framework
- WhatsApp floating button
- Lazy loading images
- SEO-friendly URLs
- Form validation

## Installation

### Requirements
- PHP 7.4+
- MySQL 5.7+
- Apache with mod_rewrite (XAMPP/WAMP/LAMP)

### Setup Steps

1. **Create Database**
   ```sql
   CREATE DATABASE crypto_mining_store;
   ```

2. **Import SQL**
   - Import `database/crypto_store.sql` into your MySQL database
   - This creates all tables and sample data

3. **Configure Database**
   - Edit `config/database.php`
   - Update DB_HOST, DB_USER, DB_PASS, DB_NAME
   - Update SITE_URL to match your installation path

4. **Set Permissions**
   ```bash
   chmod 755 uploads/products/
   ```

5. **Access the Site**
   - Frontend: `http://localhost/crypto-store/`
   - Admin: `http://localhost/crypto-store/admin/`

## Default Admin Login
- **Username**: admin
- **Password**: admin123

⚠️ Change the password after first login!

## File Structure

```
crypto-store/
├── admin/
│   ├── includes/
│   │   ├── header.php
│   │   └── footer.php
│   ├── index.php (login)
│   ├── dashboard.php
│   ├── products.php
│   ├── categories.php
│   ├── enquiries.php
│   ├── settings.php
│   └── logout.php
├── assets/
│   ├── css/
│   │   └── style.css
│   └── js/
│       └── main.js
├── config/
│   └── database.php
├── database/
│   └── crypto_store.sql
├── includes/
│   ├── header.php
│   └── footer.php
├── uploads/
│   └── products/
├── index.php
├── about.php
├── services.php
├── products.php
├── product.php
├── contact.php
└── README.md
```

## Database Tables

- **admins**: Admin user accounts
- **categories**: Product categories (ASIC, GPU, Accessories)
- **products**: Mining machines and equipment
- **enquiries**: Customer enquiries and messages
- **settings**: Site configuration (name, contact, social links)

## Customization

### Change Site Name/Logo
1. Go to Admin > Settings
2. Update "Site Name" and "Site Tagline"

### Add Products
1. Go to Admin > Products > Add Product
2. Fill in details, upload image, set price
3. Mark as "Featured" to show on homepage

### Update Contact Info
1. Go to Admin > Settings
2. Update email, phone, WhatsApp, address
3. Update social media links

## Product Grid Layout

| Screen Size | Columns |
|-------------|---------|
| Desktop (>1200px) | 5 |
| Large Tablet (992-1200px) | 4 |
| Tablet (768-992px) | 3 |
| Mobile (576-768px) | 2 |
| Small Mobile (<576px) | 1 |

## Security Notes

- Change default admin password immediately
- Use prepared statements for all database queries
- Validate and sanitize all user inputs
- Keep PHP and MySQL updated
- Use HTTPS in production

## License

This project is for educational and commercial use.

---

Built with ❤️ for the crypto mining community
