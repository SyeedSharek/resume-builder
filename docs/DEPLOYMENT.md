# Deployment Guide - AI CV Maker

## Deployment Overview

This guide covers deploying the AI CV Maker application to production environments, including server setup, configuration, monitoring, and maintenance procedures.

### Deployment Options
- **Traditional VPS/Dedicated Server** (Ubuntu/CentOS)
- **Cloud Platforms** (AWS, Google Cloud, DigitalOcean)
- **Container Deployment** (Docker, Kubernetes)
- **Platform as a Service** (Laravel Forge, Heroku)

## Pre-Deployment Checklist

### Code Preparation
```bash
# Ensure all tests pass
php artisan test

# Check code quality
./vendor/bin/phpstan analyse
./vendor/bin/pint --test

# Optimize autoloader
composer install --optimize-autoloader --no-dev

# Build production assets
npm run build

# Clear development caches
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

### Environment Configuration
```bash
# Create production environment file
cp .env.example .env.production

# Generate application key
php artisan key:generate --env=production

# Configure production settings
# - Set APP_ENV=production
# - Set APP_DEBUG=false
# - Configure database credentials
# - Set up payment gateway keys
# - Configure AI service keys
# - Set up mail configuration
```

### Security Checklist
- [ ] SSL certificate configured
- [ ] Database credentials secured
- [ ] API keys stored securely
- [ ] File permissions set correctly
- [ ] Firewall configured
- [ ] Backup strategy implemented
- [ ] Monitoring tools configured

## Traditional Server Deployment

### Server Requirements
```bash
# Minimum server specifications
CPU: 2 cores
RAM: 4GB
Storage: 50GB SSD
Bandwidth: 1TB/month

# Recommended specifications
CPU: 4 cores
RAM: 8GB
Storage: 100GB SSD
Bandwidth: 2TB/month
```

### Ubuntu 22.04 Server Setup
```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Install required packages
sudo apt install -y nginx mysql-server redis-server supervisor curl git unzip

# Install PHP 8.1
sudo add-apt-repository ppa:ondrej/php
sudo apt update
sudo apt install -y php8.1-fpm php8.1-mysql php8.1-redis php8.1-gd php8.1-curl \
    php8.1-mbstring php8.1-xml php8.1-zip php8.1-bcmath php8.1-intl php8.1-cli

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Install Node.js 18
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt-get install -y nodejs

# Configure MySQL
sudo mysql_secure_installation
```

### Application Deployment
```bash
# Create application directory
sudo mkdir -p /var/www/ai_cv_maker
cd /var/www/ai_cv_maker

# Clone repository
sudo git clone https://github.com/your-repo/ai_cv_maker.git .

# Set ownership
sudo chown -R www-data:www-data /var/www/ai_cv_maker

# Install dependencies
sudo -u www-data composer install --optimize-autoloader --no-dev
sudo -u www-data npm install --production
sudo -u www-data npm run build

# Set up environment
sudo -u www-data cp .env.production .env
sudo -u www-data php artisan key:generate

# Set permissions
sudo chmod -R 755 /var/www/ai_cv_maker
sudo chmod -R 775 /var/www/ai_cv_maker/storage
sudo chmod -R 775 /var/www/ai_cv_maker/bootstrap/cache

# Create storage link
sudo -u www-data php artisan storage:link

# Run migrations
sudo -u www-data php artisan migrate --force

# Seed essential data
sudo -u www-data php artisan db:seed --class=ProductionSeeder --force

# Cache configuration
sudo -u www-data php artisan config:cache
sudo -u www-data php artisan route:cache
sudo -u www-data php artisan view:cache
```

### Nginx Configuration
```nginx
# /etc/nginx/sites-available/ai_cv_maker
server {
    listen 80;
    server_name your-domain.com www.your-domain.com;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    server_name your-domain.com www.your-domain.com;
    root /var/www/ai_cv_maker/public;

    # SSL Configuration
    ssl_certificate /etc/letsencrypt/live/your-domain.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/your-domain.com/privkey.pem;
    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers ECDHE-RSA-AES256-GCM-SHA512:DHE-RSA-AES256-GCM-SHA512:ECDHE-RSA-AES256-GCM-SHA384;
    ssl_prefer_server_ciphers off;

    # Security Headers
    add_header Strict-Transport-Security "max-age=63072000" always;
    add_header X-Frame-Options DENY;
    add_header X-Content-Type-Options nosniff;
    add_header X-XSS-Protection "1; mode=block";
    add_header Referrer-Policy "strict-origin-when-cross-origin";

    # Basic Configuration
    index index.php;
    charset utf-8;

    # Gzip Compression
    gzip on;
    gzip_vary on;
    gzip_min_length 1024;
    gzip_types text/plain text/css text/xml text/javascript application/javascript application/xml+rss application/json;

    # Main Location
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    # PHP Processing
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    # Static Assets
    location ~* \.(js|css|png|jpg|jpeg|gif|ico|svg|woff|woff2|ttf|eot)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
        access_log off;
    }

    # Security
    location ~ /\.(?!well-known).* {
        deny all;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    # File Upload Limits
    client_max_body_size 100M;
    
    # Rate Limiting
    limit_req_zone $binary_remote_addr zone=login:10m rate=5r/m;
    location /login {
        limit_req zone=login burst=5 nodelay;
        try_files $uri $uri/ /index.php?$query_string;
    }

    error_page 404 /index.php;
}
```

Enable the site:
```bash
sudo ln -s /etc/nginx/sites-available/ai_cv_maker /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

### SSL Certificate Setup
```bash
# Install Certbot
sudo apt install certbot python3-certbot-nginx

# Obtain SSL certificate
sudo certbot --nginx -d your-domain.com -d www.your-domain.com

# Set up auto-renewal
sudo crontab -e
# Add: 0 12 * * * /usr/bin/certbot renew --quiet
```

### Queue Worker Setup (Supervisor)
```bash
# Install Supervisor
sudo apt install supervisor

# Create worker configuration
sudo nano /etc/supervisor/conf.d/ai_cv_maker.conf
```

Supervisor configuration:
```ini
[program:ai_cv_maker-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /var/www/ai_cv_maker/artisan queue:work redis --sleep=3 --tries=3 --max-time=3600 --timeout=300
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=4
redirect_stderr=true
stdout_logfile=/var/www/ai_cv_maker/storage/logs/worker.log
stopwaitsecs=3600

[program:ai_cv_maker-scheduler]
process_name=%(program_name)s
command=php /var/www/ai_cv_maker/artisan schedule:work
autostart=true
autorestart=true
user=www-data
redirect_stderr=true
stdout_logfile=/var/www/ai_cv_maker/storage/logs/scheduler.log
```

Start services:
```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start ai_cv_maker-worker:*
sudo supervisorctl start ai_cv_maker-scheduler:*
```

## Cloud Platform Deployment

### AWS Deployment

#### EC2 Instance Setup
```bash
# Launch EC2 instance (t3.medium recommended)
# - Ubuntu 22.04 LTS
# - 4GB RAM, 2 vCPUs
# - 50GB GP3 storage
# - Security group: HTTP, HTTPS, SSH

# Connect to instance
ssh -i your-key.pem ubuntu@your-ec2-ip

# Follow traditional server setup steps above
```

#### RDS Database Setup
```bash
# Create RDS MySQL instance
# - Engine: MySQL 8.0
# - Instance class: db.t3.micro (for testing) or db.t3.small (production)
# - Storage: 20GB GP3
# - Multi-AZ: Yes (for production)
# - Backup retention: 7 days

# Update .env with RDS credentials
DB_HOST=your-rds-endpoint.amazonaws.com
DB_DATABASE=ai_cv_maker
DB_USERNAME=admin
DB_PASSWORD=your-secure-password
```

#### ElastiCache Redis Setup
```bash
# Create ElastiCache Redis cluster
# - Engine: Redis 7.x
# - Node type: cache.t3.micro
# - Number of replicas: 1 (for production)

# Update .env with Redis endpoint
REDIS_HOST=your-redis-cluster.cache.amazonaws.com
REDIS_PORT=6379
```

#### S3 Storage Setup
```bash
# Create S3 bucket for file storage
aws s3 mb s3://your-app-storage-bucket

# Set up IAM user with S3 permissions
# Update .env with S3 credentials
FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=your-access-key
AWS_SECRET_ACCESS_KEY=your-secret-key
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=your-app-storage-bucket
```

#### CloudFront CDN Setup
```bash
# Create CloudFront distribution
# - Origin: S3 bucket
# - Viewer Protocol Policy: Redirect HTTP to HTTPS
# - Compress Objects Automatically: Yes
# - Price Class: Use All Edge Locations

# Update .env with CDN URL
CDN_URL=https://your-cloudfront-domain.cloudfront.net
```

### DigitalOcean Deployment

#### Droplet Setup
```bash
# Create Droplet
# - Ubuntu 22.04 LTS
# - 4GB RAM, 2 vCPUs ($24/month)
# - Add SSH key
# - Enable monitoring and backups

# Follow traditional server setup steps
```

#### Managed Database
```bash
# Create Managed MySQL Database
# - MySQL 8
# - Basic plan: 1GB RAM, 1 vCPU, 10GB storage
# - Enable automatic backups

# Update .env with database credentials
DB_HOST=your-db-cluster.db.ondigitalocean.com
DB_PORT=25060
DB_DATABASE=ai_cv_maker
DB_USERNAME=doadmin
DB_PASSWORD=your-generated-password
```

#### Spaces Object Storage
```bash
# Create Spaces bucket
# - Choose region closest to your users
# - Enable CDN

# Update .env for Spaces
FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=your-spaces-key
AWS_SECRET_ACCESS_KEY=your-spaces-secret
AWS_DEFAULT_REGION=nyc3
AWS_BUCKET=your-spaces-bucket
AWS_ENDPOINT=https://nyc3.digitaloceanspaces.com
AWS_URL=https://your-spaces-bucket.nyc3.cdn.digitaloceanspaces.com
```

## Container Deployment

### Docker Setup

#### Dockerfile
```dockerfile
FROM php:8.1-fpm-alpine

# Install system dependencies
RUN apk add --no-cache \
    nginx \
    supervisor \
    mysql-client \
    redis \
    nodejs \
    npm \
    git \
    curl \
    zip \
    unzip

# Install PHP extensions
RUN docker-php-ext-install pdo pdo_mysql bcmath gd

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www/html

# Copy application files
COPY . .

# Install dependencies
RUN composer install --optimize-autoloader --no-dev
RUN npm install --production && npm run build

# Set permissions
RUN chown -R www-data:www-data /var/www/html
RUN chmod -R 775 storage bootstrap/cache

# Copy configuration files
COPY docker/nginx.conf /etc/nginx/nginx.conf
COPY docker/supervisord.conf /etc/supervisor/conf.d/supervisord.conf
COPY docker/php.ini /usr/local/etc/php/php.ini

# Expose port
EXPOSE 80

# Start supervisor
CMD ["/usr/bin/supervisord", "-c", "/etc/supervisor/conf.d/supervisord.conf"]
```

#### Docker Compose
```yaml
version: '3.8'

services:
  app:
    build: .
    ports:
      - "80:80"
      - "443:443"
    environment:
      - APP_ENV=production
      - APP_DEBUG=false
    volumes:
      - storage_data:/var/www/html/storage
    depends_on:
      - mysql
      - redis
    networks:
      - app_network

  mysql:
    image: mysql:8.0
    environment:
      MYSQL_ROOT_PASSWORD: ${DB_PASSWORD}
      MYSQL_DATABASE: ${DB_DATABASE}
      MYSQL_USER: ${DB_USERNAME}
      MYSQL_PASSWORD: ${DB_PASSWORD}
    volumes:
      - mysql_data:/var/lib/mysql
    networks:
      - app_network

  redis:
    image: redis:alpine
    volumes:
      - redis_data:/data
    networks:
      - app_network

  nginx:
    image: nginx:alpine
    ports:
      - "80:80"
      - "443:443"
    volumes:
      - ./docker/nginx.conf:/etc/nginx/nginx.conf
      - ./ssl:/etc/nginx/ssl
    depends_on:
      - app
    networks:
      - app_network

volumes:
  mysql_data:
  redis_data:
  storage_data:

networks:
  app_network:
    driver: bridge
```

### Kubernetes Deployment

#### Deployment YAML
```yaml
apiVersion: apps/v1
kind: Deployment
metadata:
  name: ai-cv-maker
  labels:
    app: ai-cv-maker
spec:
  replicas: 3
  selector:
    matchLabels:
      app: ai-cv-maker
  template:
    metadata:
      labels:
        app: ai-cv-maker
    spec:
      containers:
      - name: ai-cv-maker
        image: your-registry/ai-cv-maker:latest
        ports:
        - containerPort: 80
        env:
        - name: APP_ENV
          value: "production"
        - name: DB_HOST
          valueFrom:
            secretKeyRef:
              name: app-secrets
              key: db-host
        - name: DB_PASSWORD
          valueFrom:
            secretKeyRef:
              name: app-secrets
              key: db-password
        resources:
          requests:
            memory: "512Mi"
            cpu: "250m"
          limits:
            memory: "1Gi"
            cpu: "500m"
        livenessProbe:
          httpGet:
            path: /health
            port: 80
          initialDelaySeconds: 30
          periodSeconds: 10
        readinessProbe:
          httpGet:
            path: /ready
            port: 80
          initialDelaySeconds: 5
          periodSeconds: 5
---
apiVersion: v1
kind: Service
metadata:
  name: ai-cv-maker-service
spec:
  selector:
    app: ai-cv-maker
  ports:
    - protocol: TCP
      port: 80
      targetPort: 80
  type: LoadBalancer
```

## Monitoring & Logging

### Application Monitoring

#### Laravel Telescope (Development)
```bash
# Install Telescope
composer require laravel/telescope --dev

# Publish assets
php artisan telescope:install

# Migrate
php artisan migrate
```

#### New Relic Setup
```bash
# Install New Relic PHP agent
curl -Ls https://download.newrelic.com/php_agent/scripts/newrelic-install | sudo bash

# Configure New Relic
sudo nano /etc/php/8.1/fpm/conf.d/newrelic.ini
```

New Relic configuration:
```ini
extension=newrelic.so
newrelic.license="your-license-key"
newrelic.appname="AI CV Maker"
newrelic.daemon.logfile="/var/log/newrelic/newrelic-daemon.log"
newrelic.logfile="/var/log/newrelic/php_agent.log"
newrelic.loglevel="info"
```

#### Sentry Error Tracking
```bash
# Install Sentry
composer require sentry/sentry-laravel

# Publish config
php artisan vendor:publish --provider="Sentry\Laravel\ServiceProvider"
```

Update .env:
```env
SENTRY_LARAVEL_DSN=https://your-dsn@sentry.io/project-id
SENTRY_TRACES_SAMPLE_RATE=0.2
```

### Server Monitoring

#### Prometheus + Grafana Setup
```yaml
# docker-compose.monitoring.yml
version: '3.8'

services:
  prometheus:
    image: prom/prometheus
    ports:
      - "9090:9090"
    volumes:
      - ./monitoring/prometheus.yml:/etc/prometheus/prometheus.yml
      - prometheus_data:/prometheus

  grafana:
    image: grafana/grafana
    ports:
      - "3000:3000"
    environment:
      - GF_SECURITY_ADMIN_PASSWORD=admin
    volumes:
      - grafana_data:/var/lib/grafana

  node-exporter:
    image: prom/node-exporter
    ports:
      - "9100:9100"

volumes:
  prometheus_data:
  grafana_data:
```

#### Log Management
```bash
# Configure log rotation
sudo nano /etc/logrotate.d/ai_cv_maker
```

Log rotation configuration:
```
/var/www/ai_cv_maker/storage/logs/*.log {
    daily
    missingok
    rotate 14
    compress
    notifempty
    create 0644 www-data www-data
    postrotate
        sudo systemctl reload php8.1-fpm
    endscript
}
```

## Backup Strategy

### Database Backup
```bash
#!/bin/bash
# backup-database.sh

BACKUP_DIR="/var/backups/mysql"
DATE=$(date +%Y%m%d_%H%M%S)
DB_NAME="ai_cv_maker"
DB_USER="backup_user"
DB_PASS="backup_password"

# Create backup directory
mkdir -p $BACKUP_DIR

# Create backup
mysqldump -u $DB_USER -p$DB_PASS $DB_NAME | gzip > $BACKUP_DIR/ai_cv_maker_$DATE.sql.gz

# Remove backups older than 30 days
find $BACKUP_DIR -name "ai_cv_maker_*.sql.gz" -mtime +30 -delete

# Upload to S3 (optional)
aws s3 cp $BACKUP_DIR/ai_cv_maker_$DATE.sql.gz s3://your-backup-bucket/database/
```

### File Backup
```bash
#!/bin/bash
# backup-files.sh

BACKUP_DIR="/var/backups/files"
DATE=$(date +%Y%m%d_%H%M%S)
APP_DIR="/var/www/ai_cv_maker"

# Create backup directory
mkdir -p $BACKUP_DIR

# Backup storage directory
tar -czf $BACKUP_DIR/storage_$DATE.tar.gz -C $APP_DIR storage/app/public

# Backup uploads
tar -czf $BACKUP_DIR/uploads_$DATE.tar.gz -C $APP_DIR/public uploads

# Remove backups older than 7 days
find $BACKUP_DIR -name "*.tar.gz" -mtime +7 -delete

# Upload to S3 (optional)
aws s3 cp $BACKUP_DIR/storage_$DATE.tar.gz s3://your-backup-bucket/files/
aws s3 cp $BACKUP_DIR/uploads_$DATE.tar.gz s3://your-backup-bucket/files/
```

### Automated Backup Cron
```bash
# Add to crontab
sudo crontab -e

# Database backup every 6 hours
0 */6 * * * /var/www/ai_cv_maker/scripts/backup-database.sh

# File backup daily at 2 AM
0 2 * * * /var/www/ai_cv_maker/scripts/backup-files.sh

# Application backup weekly
0 3 * * 0 /var/www/ai_cv_maker/scripts/backup-application.sh
```

## Performance Optimization

### PHP-FPM Optimization
```ini
# /etc/php/8.1/fpm/pool.d/www.conf
[www]
user = www-data
group = www-data
listen = /var/run/php/php8.1-fpm.sock
listen.owner = www-data
listen.group = www-data
listen.mode = 0660

pm = dynamic
pm.max_children = 50
pm.start_servers = 5
pm.min_spare_servers = 5
pm.max_spare_servers = 35
pm.max_requests = 1000

request_terminate_timeout = 300
request_slowlog_timeout = 10s
slowlog = /var/log/php8.1-fpm-slow.log

php_admin_value[error_log] = /var/log/php8.1-fpm.log
php_admin_flag[log_errors] = on
php_admin_value[memory_limit] = 256M
php_admin_value[max_execution_time] = 300
php_admin_value[upload_max_filesize] = 100M
php_admin_value[post_max_size] = 100M
```

### MySQL Optimization
```ini
# /etc/mysql/mysql.conf.d/mysqld.cnf
[mysqld]
innodb_buffer_pool_size = 2G
innodb_log_file_size = 256M
innodb_flush_log_at_trx_commit = 2
innodb_flush_method = O_DIRECT

query_cache_type = 1
query_cache_size = 256M
query_cache_limit = 2M

max_connections = 200
thread_cache_size = 16
table_open_cache = 4000

slow_query_log = 1
slow_query_log_file = /var/log/mysql/slow.log
long_query_time = 2
```

### Redis Optimization
```ini
# /etc/redis/redis.conf
maxmemory 1gb
maxmemory-policy allkeys-lru
save 900 1
save 300 10
save 60 10000
```

## Security Hardening

### Server Security
```bash
# Update system packages
sudo apt update && sudo apt upgrade -y

# Configure firewall
sudo ufw default deny incoming
sudo ufw default allow outgoing
sudo ufw allow ssh
sudo ufw allow 'Nginx Full'
sudo ufw enable

# Disable root login
sudo nano /etc/ssh/sshd_config
# Set: PermitRootLogin no
# Set: PasswordAuthentication no
sudo systemctl restart ssh

# Install fail2ban
sudo apt install fail2ban
sudo systemctl enable fail2ban
```

### Application Security
```bash
# Set secure file permissions
find /var/www/ai_cv_maker -type f -exec chmod 644 {} \;
find /var/www/ai_cv_maker -type d -exec chmod 755 {} \;
chmod -R 775 /var/www/ai_cv_maker/storage
chmod -R 775 /var/www/ai_cv_maker/bootstrap/cache
chmod 600 /var/www/ai_cv_maker/.env

# Secure sensitive files
sudo chown root:root /var/www/ai_cv_maker/.env
sudo chmod 600 /var/www/ai_cv_maker/.env
```

## Deployment Automation

### GitHub Actions CI/CD
```yaml
# .github/workflows/deploy.yml
name: Deploy to Production

on:
  push:
    branches: [ main ]

jobs:
  test:
    runs-on: ubuntu-latest
    steps:
    - uses: actions/checkout@v3
    - name: Setup PHP
      uses: shivammathur/setup-php@v2
      with:
        php-version: '8.1'
    - name: Install dependencies
      run: composer install
    - name: Run tests
      run: php artisan test

  deploy:
    needs: test
    runs-on: ubuntu-latest
    if: github.ref == 'refs/heads/main'
    steps:
    - name: Deploy to server
      uses: appleboy/ssh-action@v0.1.5
      with:
        host: ${{ secrets.HOST }}
        username: ${{ secrets.USERNAME }}
        key: ${{ secrets.SSH_KEY }}
        script: |
          cd /var/www/ai_cv_maker
          git pull origin main
          composer install --optimize-autoloader --no-dev
          npm install --production
          npm run build
          php artisan migrate --force
          php artisan config:cache
          php artisan route:cache
          php artisan view:cache
          sudo supervisorctl restart ai_cv_maker-worker:*
          sudo systemctl reload php8.1-fpm
          sudo systemctl reload nginx
```

### Deployment Script
```bash
#!/bin/bash
# deploy.sh

set -e

echo "Starting deployment..."

# Pull latest code
git pull origin main

# Install dependencies
composer install --optimize-autoloader --no-dev
npm install --production
npm run build

# Run migrations
php artisan migrate --force

# Clear and cache
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Restart services
sudo supervisorctl restart ai_cv_maker-worker:*
sudo systemctl reload php8.1-fpm
sudo systemctl reload nginx

echo "Deployment completed successfully!"
```

## Rollback Procedures

### Quick Rollback Script
```bash
#!/bin/bash
# rollback.sh

BACKUP_DIR="/var/backups/releases"
CURRENT_RELEASE=$(git rev-parse HEAD)
PREVIOUS_RELEASE=$1

if [ -z "$PREVIOUS_RELEASE" ]; then
    echo "Usage: ./rollback.sh <commit-hash>"
    exit 1
fi

echo "Rolling back from $CURRENT_RELEASE to $PREVIOUS_RELEASE"

# Backup current state
mkdir -p $BACKUP_DIR
cp -r /var/www/ai_cv_maker $BACKUP_DIR/backup_$(date +%Y%m%d_%H%M%S)

# Rollback code
cd /var/www/ai_cv_maker
git checkout $PREVIOUS_RELEASE

# Rollback database (if needed)
# php artisan migrate:rollback --step=1

# Clear caches
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Restart services
sudo supervisorctl restart ai_cv_maker-worker:*
sudo systemctl reload php8.1-fpm

echo "Rollback completed!"
```

## Health Checks

### Application Health Check
```php
<?php
// routes/web.php
Route::get('/health', function () {
    $checks = [
        'database' => false,
        'redis' => false,
        'storage' => false,
        'queue' => false,
    ];
    
    try {
        DB::connection()->getPdo();
        $checks['database'] = true;
    } catch (Exception $e) {
        // Database check failed
    }
    
    try {
        Redis::ping();
        $checks['redis'] = true;
    } catch (Exception $e) {
        // Redis check failed
    }
    
    try {
        Storage::disk('local')->put('health-check.txt', 'OK');
        Storage::disk('local')->delete('health-check.txt');
        $checks['storage'] = true;
    } catch (Exception $e) {
        // Storage check failed
    }
    
    $allHealthy = !in_array(false, $checks);
    
    return response()->json([
        'status' => $allHealthy ? 'healthy' : 'unhealthy',
        'checks' => $checks,
        'timestamp' => now()->toISOString(),
    ], $allHealthy ? 200 : 503);
});
```

### Monitoring Script
```bash
#!/bin/bash
# monitor.sh

URL="https://your-domain.com/health"
SLACK_WEBHOOK="your-slack-webhook-url"

response=$(curl -s -o /dev/null -w "%{http_code}" $URL)

if [ $response -ne 200 ]; then
    message="🚨 AI CV Maker health check failed! HTTP Status: $response"
    curl -X POST -H 'Content-type: application/json' \
        --data "{\"text\":\"$message\"}" \
        $SLACK_WEBHOOK
fi
```

For additional deployment information, see the [Configuration Guide](CONFIGURATION.md) and [FAQ](FAQ.md).