#!/bin/bash
# SMARTFIX Database Initialization Script

echo "=== SMARTFIX Setup Script ==="
echo ""
echo "Pilih driver database:"
echo "1. MySQL"
echo "2. PostgreSQL"
read -p "Pilihan (1/2): " db_choice

if [ "$db_choice" = "1" ]; then
    echo ""
    echo "=== Setup MySQL ==="
    read -p "MySQL Host [localhost]: " db_host
    db_host=${db_host:-localhost}
    read -p "MySQL User [root]: " db_user
    db_user=${db_user:-root}
    read -sp "MySQL Password: " db_pass
    echo ""
    
    mysql -h "$db_host" -u "$db_user" -p"$db_pass" <<EOF
CREATE DATABASE IF NOT EXISTS smartfix CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE smartfix;
SOURCE database/schema.sql;
EOF
    
    echo "✅ MySQL database created successfully!"
    
elif [ "$db_choice" = "2" ]; then
    echo ""
    echo "=== Setup PostgreSQL ==="
    read -p "PostgreSQL User [postgres]: " db_user
    db_user=${db_user:-postgres}
    
    psql -U "$db_user" <<EOF
CREATE DATABASE smartfix WITH ENCODING 'UTF8';
\c smartfix
\i database/schema.sql
EOF
    
    echo "✅ PostgreSQL database created successfully!"
else
    echo "❌ Invalid choice"
    exit 1
fi

echo ""
echo "=== Creating Uploads Directories ==="
mkdir -p public/uploads/reports
mkdir -p public/uploads/evidence
chmod 755 public/uploads
chmod 755 public/uploads/reports
chmod 755 public/uploads/evidence

echo "✅ Directories created successfully!"

echo ""
echo "=== Setup Complete ==="
echo ""
echo "Next steps:"
echo "1. Edit config/database.php with your credentials"
echo "2. Set DB_DRIVER in config/constants.php"
echo "3. Visit http://localhost/SMARTFIX/public/"
echo ""
echo "Default credentials:"
echo "Admin: admin@smartfix.local / admin123"
echo "Student: budi@smartfix.local / student123"
echo "Maintenance: teknisi.listrik@smartfix.local / maint123"
