#!/bin/bash

# Shikkha Britti GitHub Deployment Preparation Script
# This script prepares the Laravel application for GitHub deployment

echo "🚀 Preparing Shikkha Britti for GitHub Deployment"
echo "=================================================="

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Create deployment directory
echo -e "${BLUE}📁 Creating deployment directory...${NC}"
DEPLOY_DIR="shikkha_britti_deployment_$(date +%Y%m%d_%H%M%S)"
mkdir -p "$DEPLOY_DIR"
cd "$DEPLOY_DIR"

# Copy project files
echo -e "${BLUE}📋 Copying project files...${NC}"
cp -r ../app .
cp -r ../bootstrap .
cp -r ../config .
cp -r ../database .
cp -r ../public .
cp -r ../resources .
cp -r ../routes .
cp -r ../storage .
cp -r ../stubs .
cp -r ../tests .

# Copy essential files
cp ../artisan .
cp ../composer.json .
cp ../composer.lock .
cp ../package.json .
cp ../package-lock.json .
cp ../phpunit.xml .
cp ../server.php .
cp ../webpack.mix.js .
cp ../tailwind.config.js .
cp ../postcss.config.js .
cp ../.gitignore.production .gitignore

# Copy documentation
cp ../CPANEL_DEPLOYMENT_GUIDE.md .
cp ../COMMITTEE_MEMBER_ROLE_SETUP.md .
cp ../COMMITTEE_MEMBERS_CREATED.md .
cp ../COMMITTEE_MEMBER_FIXES.md .

# Copy database backup
echo -e "${BLUE}🗄️  Copying database backup...${NC}"
cp ../shikkha_britti_db_backup_2025-09-30_01-55-58.sql .
cp ../shikkha_britti_db_backup_2025-09-30_01-55-58.sql.gz .
cp ../BACKUP_SUMMARY_2025-09-30_01-55-58.md .

# Create production .env.example
echo -e "${BLUE}⚙️  Creating production environment template...${NC}"
cat > .env.production << 'EOF'
APP_NAME=Shikkha_Britti
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://yourdomain.com

# Database Configuration
DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password

# Mail Configuration
MAIL_MAILER=smtp
MAIL_HOST=your_smtp_host
MAIL_PORT=587
MAIL_USERNAME=your_email@domain.com
MAIL_PASSWORD=your_email_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your_email@domain.com
MAIL_FROM_NAME="${APP_NAME}"

# File Storage
FILESYSTEM_DISK=public

# Queue Configuration (optional)
QUEUE_CONNECTION=database

# Cache Configuration
CACHE_DRIVER=file
SESSION_DRIVER=file

# Redis (optional)
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379
EOF

# Create deployment README
echo -e "${BLUE}📖 Creating deployment README...${NC}"
cat > DEPLOYMENT_README.md << 'EOF'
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
EOF

# Create .gitkeep files for empty directories
echo -e "${BLUE}📁 Setting up directory structure...${NC}"
mkdir -p storage/app/public
mkdir -p storage/framework/cache
mkdir -p storage/framework/sessions
mkdir -p storage/framework/views
mkdir -p storage/logs

# Create .gitkeep files
touch storage/app/public/.gitkeep
touch storage/framework/cache/.gitkeep
touch storage/framework/sessions/.gitkeep
touch storage/framework/views/.gitkeep
touch storage/logs/.gitkeep

# Create deployment zip
echo -e "${BLUE}📦 Creating deployment package...${NC}"
cd ..
DEPLOY_ZIP="shikkha_britti_github_deployment_$(date +%Y%m%d_%H%M%S).zip"
zip -r "$DEPLOY_ZIP" "$DEPLOY_DIR" -x "*.git*" "*.DS_Store" "*__MACOSX*" "*.tmp"

echo -e "${GREEN}✅ Deployment package created successfully!${NC}"
echo -e "${YELLOW}📁 Deployment Directory:${NC} $DEPLOY_DIR"
echo -e "${YELLOW}📦 Deployment ZIP:${NC} $DEPLOY_ZIP"
echo ""
echo -e "${BLUE}🚀 Next Steps:${NC}"
echo "1. Upload the contents of '$DEPLOY_DIR' to your GitHub repository"
echo "2. Or upload '$DEPLOY_ZIP' to GitHub as a release"
echo "3. Follow the deployment guide in CPANEL_DEPLOYMENT_GUIDE.md"
echo ""
echo -e "${GREEN}🎉 Ready for GitHub deployment!${NC}"
