# Sevens Gold - Premium Jewelry Website

A PHP-MySQL based premium jewelry website for Sevens Gold, featuring a complete e-commerce showcase with admin panel.

## Features

### Frontend
- **Home Page**: Hero banners, featured products, new arrivals, categories
- **Collections**: Product catalog with filters (category, metal type, gender)
- **Bridal Jewelry**: Curated bridal sets with testimonials
- **Custom Design**: Interactive form for bespoke jewelry requests
- **Offers & Promotions**: Seasonal discounts and loyalty program
- **Contact Us**: Store locator, map integration, WhatsApp chat
- **Blog**: Jewelry guides and styling tips
- **Live Gold Rate**: Real-time gold rate display

### Admin Panel
- Secure login system
- Dashboard with analytics
- Product management
- Banner/slider management
- Gold rate management
- Enquiry management with export
- SEO meta tag management
- Settings management

## Technology Stack

- **Backend**: PHP 8.x with custom MVC architecture
- **Database**: MySQL
- **Frontend**: HTML5, CSS3, JavaScript, Bootstrap 5
- **jQuery** for interactive elements

## Installation (XAMPP)

1. Clone the repository to `htdocs/sevens-gold`
2. Import `database/sevens_gold.sql` via phpMyAdmin
3. Update database credentials in `config/config.php`
4. Access at `http://localhost/sevens-gold`

### Default Admin Login
- **Username**: admin
- **Password**: admin123

## Directory Structure

```
sevens-gold/
├── config/          # Configuration files
├── controllers/     # MVC Controllers
├── core/           # Core classes (Database, Router, Controller)
├── database/       # SQL schema
├── models/         # Data models
├── public/         # Static assets (CSS, JS, images)
├── views/          # Template files
│   ├── admin/      # Admin panel views
│   ├── layouts/    # Layout templates
│   └── pages/      # Frontend page templates
└── index.php       # Entry point
```

## Security Features

- CSRF protection
- SQL injection prevention (PDO prepared statements)
- XSS protection (output escaping)
- Secure password hashing (bcrypt)
- Session security

## Customization

### Festive Themes
Add theme class to body: `onam-theme`, `vishu-theme`

### Gold Rate Update
Update via Admin Panel > Gold Rates

## License

Proprietary - Sevens Gold
