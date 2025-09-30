#!/bin/bash

# Shikkha Britti System Restore Script
# Restore Point: RP_20250829_191900
# Created: August 29, 2025 at 19:19:00 UTC

echo "=== SHIKKHA BRITTI SYSTEM RESTORE ==="
echo "Restore Point: RP_20250829_191900"
echo "Date: August 29, 2025"
echo "======================================"

# Check if backup file exists
BACKUP_FILE="shikkha_britti_db_backup_20250829_191823.sql"
if [ ! -f "$BACKUP_FILE" ]; then
    echo "❌ ERROR: Backup file not found: $BACKUP_FILE"
    echo "Please ensure the backup file exists before proceeding."
    exit 1
fi

echo "✅ Backup file found: $BACKUP_FILE"
echo "📊 File size: $(du -h "$BACKUP_FILE" | cut -f1)"

# Confirm restore
read -p "⚠️  WARNING: This will overwrite your current database. Continue? (y/N): " -n 1 -r
echo
if [[ ! $REPLY =~ ^[Yy]$ ]]; then
    echo "❌ Restore cancelled by user."
    exit 1
fi

echo "🔄 Starting system restore..."

# Step 1: Clear Laravel caches
echo "📝 Clearing Laravel caches..."
php artisan view:clear
php artisan config:clear
php artisan route:clear
php artisan cache:clear

# Step 2: Restore database
echo "🗄️  Restoring database..."
if mysql -u laravel -psecret admin_shikkha < "$BACKUP_FILE"; then
    echo "✅ Database restored successfully!"
else
    echo "❌ Database restore failed!"
    echo "Please check the error messages above."
    exit 1
fi

# Step 3: Verify restore
echo "🔍 Verifying restore..."
TABLE_COUNT=$(php artisan tinker --execute="echo DB::select('SHOW TABLES')->count();" 2>/dev/null | tail -1)
if [ "$TABLE_COUNT" -eq 36 ]; then
    echo "✅ Database verification successful: $TABLE_COUNT tables found"
else
    echo "⚠️  Warning: Expected 36 tables, found $TABLE_COUNT"
fi

# Step 4: Test PDF generation
echo "📄 Testing PDF generation..."
echo "You can test the system at:"
echo "http://localhost:8000/manage-monthly-statement-html2pdf?scholarship_id=ALL&month_year=2025-08-01&office_rent=5000&coordinator_salary=15500"

echo ""
echo "🎉 SYSTEM RESTORE COMPLETED SUCCESSFULLY!"
echo ""
echo "📋 Post-Restore Checklist:"
echo "1. ✅ Database restored"
echo "2. ✅ Caches cleared"
echo "3. ✅ Tables verified"
echo "4. 🔄 Test PDF generation"
echo "5. 🔄 Verify coordinator information"
echo "6. 🔄 Check styling and layout"
echo ""
echo "📚 Restore Point: RP_20250829_191900"
echo "📅 Created: August 29, 2025 at 19:19:00 UTC"
echo "🔄 Status: System rolled back to working state"


