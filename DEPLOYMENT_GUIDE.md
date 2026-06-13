# Deployment Guide - SMARTFIX

## Pre-Deployment Checklist

- [ ] Database migrations sudah dijalankan
- [ ] Environment variables sudah dikonfigurasi
- [ ] SSL certificate sudah disiapkan
- [ ] Backup database sudah dilakukan
- [ ] File permissions sudah diset dengan benar
- [ ] Error logs dan monitoring sudah disetup
- [ ] Rate limiting sudah dikonfigurasi
- [ ] Email configuration sudah ditest

## Production Environment Setup

### 1. Server Requirements

**Minimum:**
- PHP 7.4+ (recommended 8.0+)
- MySQL 5.7+ atau PostgreSQL 10+
- 2GB RAM
- 20GB disk space
- Linux/Unix or Windows Server

**Recommended:**
- PHP 8.1+
- MySQL 8.0+ atau PostgreSQL 13+
- 4GB+ RAM
- 50GB+ SSD
- Ubuntu 20.04 LTS atau CentOS 8

### 2. Server Configuration

#### Apache VirtualHost
```apache
<VirtualHost *:80>
    ServerName smartfix.example.com
    ServerAlias www.smartfix.example.com
    
    DocumentRoot /var/www/smartfix/public
    
    <Directory /var/www/smartfix/public>
        AllowOverride All
        Require all granted
        
        <IfModule mod_rewrite.c>
            RewriteEngine On
            RewriteBase /
            RewriteCond %{REQUEST_FILENAME} !-f
            RewriteCond %{REQUEST_FILENAME} !-d
            RewriteRule ^(.*)$ index.php?/$1 [L]
        </IfModule>
    </Directory>
    
    # Logs
    ErrorLog ${APACHE_LOG_DIR}/smartfix_error.log
    CustomLog ${APACHE_LOG_DIR}/smartfix_access.log combined
    
    # Security Headers
    Header set X-Content-Type-Options "nosniff"
    Header set X-Frame-Options "SAMEORIGIN"
    Header set X-XSS-Protection "1; mode=block"
    Header set Referrer-Policy "strict-origin-when-cross-origin"
    Header set Permissions-Policy "geolocation=(), microphone=(), camera=()"
</VirtualHost>

# Redirect HTTP ke HTTPS
<VirtualHost *:80>
    ServerName smartfix.example.com
    ServerAlias www.smartfix.example.com
    Redirect permanent / https://smartfix.example.com/
</VirtualHost>

# HTTPS Configuration
<VirtualHost *:443>
    ServerName smartfix.example.com
    ServerAlias www.smartfix.example.com
    
    DocumentRoot /var/www/smartfix/public
    
    SSLEngine on
    SSLCertificateFile /etc/ssl/certs/smartfix.crt
    SSLCertificateKeyFile /etc/ssl/private/smartfix.key
    SSLCertificateChainFile /etc/ssl/certs/chain.crt
    
    # Konfigurasi SSL Security
    SSLProtocol TLSv1.2 TLSv1.3
    SSLCipherSuite HIGH:!aNULL:!MD5
    SSLHonorCipherOrder on
    
    # Directory configuration sama seperti di atas
    <Directory /var/www/smartfix/public>
        AllowOverride All
        Require all granted
        
        <IfModule mod_rewrite.c>
            RewriteEngine On
            RewriteBase /
            RewriteCond %{REQUEST_FILENAME} !-f
            RewriteCond %{REQUEST_FILENAME} !-d
            RewriteRule ^(.*)$ index.php?/$1 [L]
        </IfModule>
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/smartfix_error.log
    CustomLog ${APACHE_LOG_DIR}/smartfix_access.log combined
</VirtualHost>
```

#### Nginx Configuration
```nginx
upstream php_backend {
    server unix:/run/php/php8.1-fpm.sock;
}

server {
    listen 80;
    server_name smartfix.example.com www.smartfix.example.com;
    
    # Redirect HTTP ke HTTPS
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    server_name smartfix.example.com www.smartfix.example.com;
    
    root /var/www/smartfix/public;
    index index.php;
    
    # SSL Configuration
    ssl_certificate /etc/ssl/certs/smartfix.crt;
    ssl_certificate_key /etc/ssl/private/smartfix.key;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers HIGH:!aNULL:!MD5;
    ssl_prefer_server_ciphers on;
    
    # Security Headers
    add_header X-Content-Type-Options "nosniff";
    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-XSS-Protection "1; mode=block";
    add_header Referrer-Policy "strict-origin-when-cross-origin";
    add_header Permissions-Policy "geolocation=(), microphone=(), camera=()";
    add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;
    
    # Logging
    access_log /var/log/nginx/smartfix_access.log combined;
    error_log /var/log/nginx/smartfix_error.log;
    
    # PHP Processing
    location ~ \.php$ {
        fastcgi_pass php_backend;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        fastcgi_param PATH_INFO $fastcgi_path_info;
        include fastcgi_params;
    }
    
    # Deny access to hidden files
    location ~ /\. {
        deny all;
    }
    
    # URL Rewriting
    location / {
        if (!-e $request_filename) {
            rewrite ^(.*)$ index.php?/$1 break;
        }
    }
    
    # Caching static files
    location ~* \.(js|css|png|jpg|jpeg|gif|ico|svg|woff|woff2|ttf|eot)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }
}
```

### 3. PHP Configuration

Edit `/etc/php/8.1/fpm/php.ini`:

```ini
; Memory dan Execution
memory_limit = 512M
max_execution_time = 300
max_input_time = 300

; File Upload
post_max_size = 20M
upload_max_filesize = 20M
max_file_uploads = 20

; Security
display_errors = Off
log_errors = On
error_log = /var/log/php-errors.log
error_reporting = E_ALL & ~E_DEPRECATED & ~E_STRICT

; Session
session.save_path = "/var/lib/php/sessions"
session.gc_maxlifetime = 3600

; Timezone
date.timezone = Asia/Jakarta

; Database
extension = pdo_mysql
extension = pdo_pgsql

; Extensions
extension = curl
extension = gd
extension = mbstring
extension = json

; Production Optimizations
realpath_cache_size = 4096K
realpath_cache_ttl = 600
opcache.enable = 1
opcache.memory_consumption = 256
opcache.interned_strings_buffer = 8
opcache.max_accelerated_files = 10000
opcache.revalidate_freq = 60
```

### 4. Database Setup

#### MySQL
```bash
# Create database
mysql -u root -p <<EOF
CREATE DATABASE smartfix CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'smartfix_user'@'localhost' IDENTIFIED BY 'secure_password_here';
GRANT ALL PRIVILEGES ON smartfix.* TO 'smartfix_user'@'localhost';
FLUSH PRIVILEGES;
EOF

# Import schema
mysql -u smartfix_user -p smartfix < database/schema.sql
```

#### PostgreSQL
```bash
# Create database
sudo -u postgres psql <<EOF
CREATE DATABASE smartfix WITH ENCODING 'UTF8';
CREATE USER smartfix_user WITH PASSWORD 'secure_password_here';
GRANT ALL PRIVILEGES ON DATABASE smartfix TO smartfix_user;
EOF

# Import schema
psql -U smartfix_user -d smartfix -f database/schema.sql
```

### 5. File Permissions

```bash
# Set ownership
sudo chown -R www-data:www-data /var/www/smartfix

# Set permissions
sudo chmod -R 755 /var/www/smartfix
sudo chmod -R 775 /var/www/smartfix/public/uploads
sudo chmod -R 775 /var/www/smartfix/storage

# Set config file permissions (read-only)
sudo chmod 600 /var/www/smartfix/config/database.php
sudo chmod 600 /var/www/smartfix/config/.env
```

### 6. Environment Configuration

Create `.env.production`:

```bash
# Application
APP_ENV=production
APP_DEBUG=false
APP_URL=https://smartfix.example.com
APP_KEY=your-secure-application-key-here

# Database
DB_DRIVER=mysql
DB_HOST=localhost
DB_DATABASE=smartfix
DB_USERNAME=smartfix_user
DB_PASSWORD=secure_password_here
DB_PORT=3306
DB_CHARSET=utf8mb4

# JWT
JWT_SECRET=your-long-secure-jwt-secret-key-minimum-32-characters
JWT_EXPIRE=7200

# Email
MAIL_DRIVER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_FROM_ADDRESS=noreply@smartfix.example.com
MAIL_FROM_NAME="SMARTFIX System"
MAIL_ENCRYPTION=tls

# Security
CORS_ORIGINS=https://smartfix.example.com,https://www.smartfix.example.com
SESSION_SECURE=true
SESSION_HTTPONLY=true
SESSION_SAMESITE=Strict

# Logging
LOG_LEVEL=warning
LOG_CHANNEL=file
LOG_PATH=/var/log/smartfix

# Backup
BACKUP_ENABLED=true
BACKUP_PATH=/var/backups/smartfix
BACKUP_SCHEDULE=daily
```

### 7. Backup Strategy

#### Automated Daily Backup
```bash
# Create backup script: /usr/local/bin/backup-smartfix.sh
#!/bin/bash

BACKUP_DIR="/var/backups/smartfix"
DATE=$(date +"%Y%m%d_%H%M%S")
DB_NAME="smartfix"
DB_USER="smartfix_user"

# Create backup directory
mkdir -p $BACKUP_DIR

# Backup database
mysqldump -u $DB_USER -p$DB_PASSWORD $DB_NAME | gzip > $BACKUP_DIR/db_$DATE.sql.gz

# Backup files
tar -czf $BACKUP_DIR/files_$DATE.tar.gz \
    --exclude='node_modules' \
    --exclude='vendor' \
    --exclude='public/uploads' \
    /var/www/smartfix

# Keep only last 30 days
find $BACKUP_DIR -name "*.gz" -mtime +30 -delete

echo "Backup completed: $DATE"

# Crontab entry (runs daily at 2 AM)
# 0 2 * * * /usr/local/bin/backup-smartfix.sh
```

### 8. Monitoring & Logging

#### Log Rotation
```bash
# Create /etc/logrotate.d/smartfix
/var/log/smartfix/*.log {
    daily
    rotate 30
    compress
    delaycompress
    notifempty
    create 0640 www-data www-data
    sharedscripts
    postrotate
        systemctl reload php8.1-fpm > /dev/null 2>&1 || true
    endscript
}
```

#### Health Check
```bash
# Add to crontab (every 5 minutes)
*/5 * * * * curl -s https://smartfix.example.com/health-check.php | grep -q "ok" || send_alert

# Or use Uptime Monitoring Service (e.g., UptimeRobot, Pingdom)
```

### 9. Security Hardening

#### Firewall Rules (UFW)
```bash
sudo ufw default deny incoming
sudo ufw default allow outgoing
sudo ufw allow 22/tcp      # SSH
sudo ufw allow 80/tcp      # HTTP
sudo ufw allow 443/tcp     # HTTPS
sudo ufw allow 3306/tcp from 127.0.0.1  # MySQL local
sudo ufw enable
```

#### Fail2Ban Configuration
```bash
# /etc/fail2ban/jail.local
[DEFAULT]
bantime = 3600
findtime = 600
maxretry = 5

[sshd]
enabled = true

[apache-auth]
enabled = true

[apache-noscript]
enabled = true

[apache-badbots]
enabled = true

[apache-shellshock]
enabled = true
```

### 10. Performance Optimization

#### Caching Setup
```bash
# Install Redis (optional but recommended)
sudo apt-get install redis-server

# Start Redis
sudo systemctl start redis-server
sudo systemctl enable redis-server
```

Update `config/constants.php`:
```php
define('CACHE_DRIVER', 'redis');
define('REDIS_HOST', 'localhost');
define('REDIS_PORT', 6379);
define('CACHE_TTL', 3600);
```

#### CDN Setup (for static files)
- Upload static assets ke CloudFlare/AWS CloudFront
- Ubah URL di views: `https://cdn.smartfix.example.com/css/style.css`

## Deployment Process

### 1. Local Testing
```bash
# Run tests
composer test

# Check security vulnerabilities
composer audit

# Code style check
composer cs-check
```

### 2. Staging Deployment
```bash
# Clone repo to staging server
git clone https://github.com/your-repo/smartfix.git /var/www/smartfix-staging

# Install dependencies
cd /var/www/smartfix-staging
composer install --no-dev

# Run migrations
php index.php migrate

# Test
curl https://staging.smartfix.example.com
```

### 3. Production Deployment
```bash
# Backup current production
tar -czf /var/backups/smartfix_$(date +%Y%m%d).tar.gz /var/www/smartfix
mysqldump smartfix | gzip > /var/backups/smartfix_db_$(date +%Y%m%d).sql.gz

# Pull latest code
cd /var/www/smartfix
git pull origin main

# Install dependencies
composer install --no-dev --optimize-autoloader

# Clear cache
rm -rf storage/cache/*

# Run migrations
php index.php migrate

# Set permissions
sudo chown -R www-data:www-data /var/www/smartfix
sudo chmod -R 755 /var/www/smartfix
sudo chmod -R 775 /var/www/smartfix/public/uploads

# Restart services
sudo systemctl restart php8.1-fpm
sudo systemctl restart nginx
# atau
sudo systemctl restart apache2

# Verify
curl https://smartfix.example.com/health-check.php
```

### 4. Rollback Procedure
```bash
# If deployment fails, rollback:
cd /var/www/smartfix
git revert HEAD --no-edit
git push origin main

# Restore database
mysql smartfix < /var/backups/smartfix_db_$(date +%Y%m%d).sql.gz

# Clear cache
rm -rf storage/cache/*

# Restart
sudo systemctl restart php8.1-fpm nginx
```

## Post-Deployment

- [ ] Test login functionality
- [ ] Verify database connectivity
- [ ] Check file uploads working
- [ ] Test email notifications
- [ ] Verify API endpoints
- [ ] Check error logs
- [ ] Monitor performance
- [ ] Setup monitoring alerts
- [ ] Document any issues
- [ ] Announce to users

## Support & Troubleshooting

### Common Issues

**Issue: 500 Internal Server Error**
```bash
# Check PHP error logs
tail -f /var/log/php-errors.log
tail -f /var/log/apache2/smartfix_error.log
```

**Issue: Database Connection Failed**
```bash
# Verify credentials
mysql -h localhost -u smartfix_user -p smartfix -e "SELECT 1;"

# Check MySQL is running
sudo systemctl status mysql
```

**Issue: Uploads not working**
```bash
# Check permissions
ls -la /var/www/smartfix/public/uploads/

# Fix if needed
sudo chmod 775 /var/www/smartfix/public/uploads
sudo chown www-data:www-data /var/www/smartfix/public/uploads
```

**Issue: Slow performance**
```bash
# Check PHP-FPM pool settings
grep -i "pm.max_children\|pm.start_servers" /etc/php/8.1/fpm/pool.d/www.conf

# Increase if needed (adjust based on RAM)
```

---

**Last Updated**: January 2024  
**Version**: 1.0
