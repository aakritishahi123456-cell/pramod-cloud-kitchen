# Pramod Kitchen - Production Deployment Guide

## 🚀 Production Setup

### Step 1: Environment Configuration

1. **Update .env for Production**
   ```bash
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://yourdomain.com
   ```

2. **Database Configuration**
   ```bash
   DB_CONNECTION=mysql
   DB_HOST=your_database_host
   DB_DATABASE=pramod_kitchen_prod
   DB_USERNAME=your_db_username
   DB_PASSWORD=your_db_password
   ```

3. **Security Settings**
   ```bash
   # Generate production key
   php artisan key:generate
   ```

### Step 2: Production Dependencies

1. **Install Production Dependencies**
   ```bash
   composer install --optimize-autoloader --no-dev
   npm ci --production
   ```

2. **Build Assets**
   ```bash
   npm run build
   ```

### Step 3: Database Setup

1. **Production Database**
   ```bash
   php artisan migrate --force
   php artisan db:seed --class=AdminSeeder --force
   ```

2. **Optimize Database**
   ```bash
   php artisan db:show --database=pramod_kitchen_prod
   ```

### Step 4: Cache Optimization

1. **Clear All Caches**
   ```bash
   php artisan config:clear
   php artisan cache:clear
   php artisan route:clear
   php artisan view:clear
   ```

2. **Optimize for Production**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   php artisan optimize
   ```

### Step 5: File Permissions

1. **Set Proper Permissions**
   ```bash
   chmod -R 755 storage
   chmod -R 755 bootstrap/cache
   chmod -R 644 storage/logs
   ```

### Step 6: Web Server Configuration

#### Apache (.htaccess)
```apache
<IfModule mod_rewrite.c>
    <IfModule mod_negotiation.c>
        Options -MultiViews -Indexes
    </IfModule>

    RewriteEngine On
    RewriteCond %{REQUEST_FILENAME} -d [OR]
    RewriteCond %{REQUEST_FILENAME} -f [OR]
    RewriteCond %{REQUEST_FILENAME} -l
    RewriteRule ^ ^$ index.php [L]
    RewriteRule ^ index.php [L]
</IfModule>
```

#### Nginx
```nginx
server {
    listen 80;
    server_name yourdomain.com www.yourdomain.com;
    root /var/www/pramod-kitchen/public;
    index index.php index.html;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

### Step 7: SSL/HTTPS Setup

1. **Install SSL Certificate**
   - Use Let's Encrypt (free)
   - Or purchase from certificate authority

2. **Force HTTPS**
   ```bash
   # In .env
   APP_URL=https://yourdomain.com
   ```

### Step 8: Production Security

1. **File Upload Security**
   - Validate file types
   - Limit file sizes
   - Scan for malware

2. **Application Security**
   - Enable CSRF protection
   - Use HTTPS everywhere
   - Regular security updates

### Step 9: Monitoring & Logging

1. **Error Logging**
   ```bash
   # Monitor logs
   tail -f storage/logs/laravel.log
   ```

2. **Performance Monitoring**
   - Set up uptime monitoring
   - Monitor server resources
   - Track application performance

### Step 10: Backup Strategy

1. **Database Backups**
   ```bash
   # Daily backup
   mysqldump -u username -p pramod_kitchen_prod > backup_$(date +%Y%m%d).sql
   ```

2. **File Backups**
   - Backup storage directory
   - Backup uploaded images
   - Store offsite

## 🌐 Deployment Options

### Option 1: Shared Hosting
- Upload files via FTP/cPanel
- Run composer install via terminal
- Set up database via cPanel

### Option 2: VPS/Dedicated Server
- Install LAMP/LEMP stack
- Deploy via Git
- Configure web server

### Option 3: Cloud Platform (Recommended)
- **DigitalOcean**: Easy deployment
- **AWS EC2**: Scalable option
- **Vultr**: Good performance
- **Heroku**: Simple deployment

### Option 4: Laravel Forge (Easiest)
- Automated Laravel deployment
- Server management included
- SSL certificates auto-renew
- Database management

## 🔧 Quick Deploy Commands

```bash
# Final production setup
git pull origin main
composer install --optimize-autoloader --no-dev
npm ci --production
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan migrate --force
php artisan optimize
```

## 🎯 Production Checklist

- [ ] APP_ENV=production
- [ ] APP_DEBUG=false
- [ ] Database configured
- [ ] SSL certificate installed
- [ ] File permissions set
- [ ] Caches optimized
- [ ] Error logging enabled
- [ ] Backup strategy in place
- [ ] Monitoring configured
- [ ] Security headers set
- [ ] Performance optimized

## 📞 Support

For production issues:
1. Check Laravel logs: `storage/logs/laravel.log`
2. Verify file permissions
3. Test database connection
4. Monitor server resources
5. Check SSL certificate validity

---

**Ready to go live! 🚀**
