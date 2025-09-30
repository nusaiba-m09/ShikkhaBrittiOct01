# Shikkha Britti - Production Deployment

## 🚀 Quick Deployment Steps

### 1. Upload to cPanel
```bash
# Upload the entire contents of this folder to your cPanel public_html/ directory
# Make sure to set document root to public_html/public/
```

### 2. Install Dependencies
```bash
# Install PHP dependencies
composer install --optimize-autoloader --no-dev

# Install Node.js dependencies
npm install
npm run production
```

### 3. Environment Setup
```bash
# Copy environment file
cp .env.production .env

# Generate application key
php artisan key:generate

# Configure your database credentials in .env
```

### 4. Database Setup
```bash
# Import the database backup
mysql -h localhost -u your_user -p your_database < shikkha_britti_db_backup_2025-09-30_01-55-58.sql
```

### 5. Final Setup
```bash
# Set proper permissions
chmod -R 775 storage/
chmod -R 775 bootstrap/cache/
php artisan storage:link

# Optimize for production
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

### 6. Cron Jobs (cPanel)
```
# Laravel Scheduler
* * * * * php /home/username/public_html/artisan schedule:run >> /dev/null 2>&1

# Queue Worker (if needed)
* * * * * php /home/username/public_html/artisan queue:work --sleep=3 --tries=3 >> /dev/null 2>&1
```

## 📋 What's Included

### ✅ Application Files
- Laravel 8+ application
- All controllers, models, views
- Routes and configurations
- Database migrations and seeders

### ✅ Database Backup
- Complete database dump (4.54 MB)
- Compressed version (1.15 MB)
- All tables, data, and relationships
- Includes Committee Member role and accounts

### ✅ Documentation
- Complete cPanel deployment guide
- Committee Member setup documentation
- Database backup summary

### ✅ Committee Member System
- 6 Committee Member accounts created
- Full access to scholarship management
- Proper role-based permissions

## 🔐 Default Committee Member Accounts

| Name | Phone | Password |
|------|-------|----------|
| Ahsan Kabir | 15127726875 | committee123 |
| Ahsan Habib | 14084312178 | committee123 |
| Masum Serazi | 17326484400 | committee123 |
| Mostofa Patwary | 18477025321 | committee123 |
| Zulfiqer Sekender | 18484445255 | committee123 |
| Nusaiba Al Mullick | 01701878325 | committee123 |

## 🎯 Features Included

- Student management system
- Scholarship application processing
- Monthly statement generation
- Payment tracking
- Renewal management
- Role-based access control
- PDF generation
- Excel export functionality

## 📞 Support

For deployment issues, refer to:
1. `CPANEL_DEPLOYMENT_GUIDE.md` - Complete deployment guide
2. `COMMITTEE_MEMBER_ROLE_SETUP.md` - Role configuration details
3. `BACKUP_SUMMARY_2025-09-30_01-55-58.md` - Database details

---
**Generated:** $(date)
**Version:** Production Ready
