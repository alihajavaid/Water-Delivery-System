# OasisFlow SaaS - Deployment Guide

## Development Environment Setup

### Local Development (Windows/Mac/Linux)

1. **Clone and install**
```bash
git clone https://github.com/alihajavaid/Water-Delivery-System.git
cd Water-Delivery-System
composer install
npm install
```

2. **Environment configuration**
```bash
cp .env.example .env
php artisan key:generate
```

3. **Database setup**
```bash
php artisan migrate
php artisan db:seed
```

4. **Run development server**
```bash
php artisan serve
npm run dev
```

Access at: `http://localhost:8000`

---

## Production Deployment

### Shared Hosting (cPanel)

#### Step 1: Upload Files via FTP

```
FTP Connection:
- Host: cpanel.your-domain.com or your-server-ip
- Username: Your cPanel username
- Password: Your cPanel password
- Port: 21
```

Upload to: `public_html/` directory

#### Step 2: Create Database

1. Login to cPanel
2. Go to **MySQL Databases**
3. Create database: `oasisflow_saas`
4. Create user: `oasisflow_user`
5. Set password (strong password)
6. Assign user to database with all privileges

#### Step 3: Configure .env

```ini
APP_NAME="OasisFlow SaaS"
APP_ENV=production
APP_DEBUG=false
APP_KEY=base64:... (run: php artisan key:generate)
APP_URL=https://your-domain.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=oasisflow_saas
DB_USERNAME=oasisflow_user
DB_PASSWORD=your_strong_password

MAIL_MAILER=smtp
MAIL_HOST=mail.your-domain.com
MAIL_PORT=587
MAIL_USERNAME=noreply@your-domain.com
MAIL_PASSWORD=email_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@your-domain.com

TENANT_KEY=tenant_id
```

#### Step 4: Set File Permissions

Via Terminal/SSH:
```bash
chmod 755 storage bootstrap/cache
chmod 644 .env
chown -R nobody:nobody storage bootstrap
```

Via cPanel File Manager:
- `storage/` → Permissions: 755
- `bootstrap/cache/` → Permissions: 755
- `.env` → Permissions: 644

#### Step 5: Run Migrations

Via cPanel Terminal or SSH:
```bash
cd public_html
php artisan migrate --force
php artisan db:seed --force
php artisan optimize
```

#### Step 6: Setup .htaccess

Create/verify `.htaccess` in `public_html/`:
```apache
<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On
    RewriteCond %{HTTP:Authorization} .
    RewriteRule ^(.*)$ index.php [L]
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteRule ^(.*)$ index.php?/$1 [QSA,L]
</IfModule>
```

#### Step 7: Setup Cron Jobs

In cPanel **Cron Jobs**:

Schedule Laravel queue:
```
/usr/bin/php /home/username/public_html/artisan schedule:run >> /dev/null 2>&1
```

Add to: `* * * * *` (Every minute)

#### Step 8: Configure Mail

If using Gmail SMTP:
```env
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
```

[Generate Gmail App Password](https://myaccount.google.com/apppasswords)

---

### VPS/Dedicated Server Deployment (Ubuntu 22.04)

#### Step 1: System Setup

```bash
sudo apt update && sudo apt upgrade -y

# Install PHP and extensions
sudo apt install -y php8.2 php8.2-cli php8.2-fpm php8.2-mysql \
    php8.2-curl php8.2-gd php8.2-zip php8.2-xml php8.2-bcmath

# Install MySQL
sudo apt install -y mysql-server

# Install Nginx
sudo apt install -y nginx

# Install Composer
sudo apt install -y composer

# Install Node.js
curl -fsSL https://deb.nodesource.com/setup_20.x | sudo -E bash -
sudo apt install -y nodejs
```

#### Step 2: MySQL Setup

```bash
sudo mysql_secure_installation

# Create database and user
mysql -u root -p
```

```sql
CREATE DATABASE oasisflow_saas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'oasisflow_user'@'localhost' IDENTIFIED BY 'strong_password';
GRANT ALL PRIVILEGES ON oasisflow_saas.* TO 'oasisflow_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

#### Step 3: Deploy Application

```bash
cd /var/www
git clone https://github.com/alihajavaid/Water-Delivery-System.git oasisflow
cd oasisflow

# Install dependencies
composer install --optimize-autoloader --no-dev
npm install
npm run build

# Set permissions
sudo chown -R www-data:www-data /var/www/oasisflow
sudo chmod -R 755 storage bootstrap/cache
```

#### Step 4: Nginx Configuration

Create `/etc/nginx/sites-available/oasisflow`:

```nginx
server {
    listen 80;
    listen [::]:80;

    server_name oasisflow.com www.oasisflow.com;
    root /var/www/oasisflow/public;

    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;

    index index.html index.htm index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

Enable site:
```bash
sudo ln -s /etc/nginx/sites-available/oasisflow /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl restart nginx
```

#### Step 5: SSL Certificate (Let's Encrypt)

```bash
sudo apt install -y certbot python3-certbot-nginx
sudo certbot --nginx -d oasisflow.com -d www.oasisflow.com
```

#### Step 6: Run Migrations

```bash
cd /var/www/oasisflow
php artisan migrate --force
php artisan db:seed --force
php artisan optimize
```

#### Step 7: Systemd Service for Queue

Create `/etc/systemd/system/oasisflow-queue.service`:

```ini
[Unit]
Description=OasisFlow Queue Worker
After=network.target

[Service]
Type=simple
User=www-data
WorkingDirectory=/var/www/oasisflow
ExecStart=/usr/bin/php /var/www/oasisflow/artisan queue:work
Restart=unless-stopped

[Install]
WantedBy=multi-user.target
```

```bash
sudo systemctl enable oasisflow-queue
sudo systemctl start oasisflow-queue
```

#### Step 8: Cron Job

```bash
sudo crontab -e
```

Add:
```
* * * * * php /var/www/oasisflow/artisan schedule:run >> /dev/null 2>&1
```

---

## Multi-Tenant Configuration

### Subdomain Setup

1. **Add Wildcard DNS Record**
```
DNS Type: A
Name: *.oasisflow.com
Value: Your Server IP
TTL: 3600
```

2. **Update Nginx Configuration**

Modify the Nginx config to handle wildcards:

```nginx
server_name ~^(?<subdomain>.+)\.oasisflow\.com$ oasisflow.com www.oasisflow.com;
```

3. **Register Custom Domains**

Tenants can register custom domains. Update DNS to point to your server, then update the tenant record in the database:

```sql
UPDATE tenants SET domain = 'tenant-domain.com' WHERE id = 1;
```

---

## Database Backups

### Automated Backup Script

Create `/root/backup-database.sh`:

```bash
#!/bin/bash

DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/backups/oasisflow"
DB_NAME="oasisflow_saas"
DB_USER="oasisflow_user"
DB_PASS="your_password"

mkdir -p $BACKUP_DIR

mysqldump -u $DB_USER -p$DB_PASS $DB_NAME | \
    gzip > $BACKUP_DIR/oasisflow_$DATE.sql.gz

# Keep only last 30 days of backups
find $BACKUP_DIR -name "*.sql.gz" -mtime +30 -delete

echo "Backup completed: $BACKUP_DIR/oasisflow_$DATE.sql.gz"
```

Add to cron:
```bash
0 2 * * * /root/backup-database.sh
```

---

## Monitoring & Health Check

### Status Endpoints

- Health check: `https://your-domain.com/up`
- API status: `https://your-domain.com/api/health`

### Monitor with Uptime Monitoring Service

Add to Uptime Robot or similar:
```
https://your-domain.com/up
```

---

## Performance Tuning

### PHP Configuration

Edit `/etc/php/8.2/fpm/php.ini`:

```ini
max_execution_time = 300
max_input_time = 300
memory_limit = 512M
upload_max_filesize = 100M
post_max_size = 100M
```

### MySQL Tuning

Edit `/etc/mysql/mysql.conf.d/mysqld.cnf`:

```ini
max_connections = 200
innodb_buffer_pool_size = 2G
innodb_log_file_size = 512M
```

### Nginx Tuning

```nginx
worker_processes auto;
worker_connections 2048;
```

---

## Troubleshooting

### 500 Internal Server Error

1. Check logs: `storage/logs/laravel.log`
2. Verify permissions: `chmod 755 storage`
3. Clear cache: `php artisan cache:clear`

### Database Connection Error

1. Verify credentials in `.env`
2. Check MySQL service: `systemctl status mysql`
3. Test connection: `php artisan tinker`

### Mail Not Sending

1. Verify SMTP credentials
2. Check logs: `storage/logs/laravel.log`
3. Test with: `php artisan tinker` → `Mail::raw('test', fn($m) => $m->to('test@example.com'));`

### Upload Issues

1. Check permissions: `chmod 755 storage`
2. Verify disk space: `df -h`
3. Check upload limits in PHP

---

## Security Hardening

### SSL/TLS Setup
✅ Completed via Let's Encrypt (see above)

### Firewall Configuration
```bash
sudo ufw enable
sudo ufw allow 22/tcp
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp
```

### Database Security
- Use strong passwords
- Limit remote access
- Regular backups
- Monitor access logs

### Application Security
✅ CSRF tokens enabled
✅ XSS protection enabled
✅ SQL injection prevention
✅ Rate limiting configured
✅ Session security hardened

---

## Post-Deployment Checklist

- [ ] SSL certificate installed
- [ ] Database migrated and seeded
- [ ] Environment variables configured
- [ ] File permissions set correctly
- [ ] Cron jobs configured
- [ ] Email service configured
- [ ] Payment gateways configured
- [ ] Backup system configured
- [ ] Monitoring alerts configured
- [ ] Performance optimization completed
- [ ] Security audit passed
- [ ] DNS records configured for all tenants
- [ ] Staging environment tested
- [ ] Production deployment tested

---

## Support

For deployment issues, contact: support@oasisflow.com
