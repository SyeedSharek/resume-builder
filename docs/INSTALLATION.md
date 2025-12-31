# Installation Guide - AI CV Maker

## System Requirements

### Server Requirements
- **PHP**: 8.1 or higher with extensions:
  - BCMath PHP Extension
  - Ctype PHP Extension
  - Fileinfo PHP Extension
  - JSON PHP Extension
  - Mbstring PHP Extension
  - OpenSSL PHP Extension
  - PDO PHP Extension
  - Tokenizer PHP Extension
  - XML PHP Extension
  - GD PHP Extension
  - cURL PHP Extension

### Database Requirements
- **MySQL**: 8.0 or higher
- **Redis**: 6.0+ (for caching and queues)

### Development Tools
- **Composer**: Latest version
- **Node.js**: 16.x or higher
- **NPM**: 8.x or higher
- **Git**: Latest version

### Recommended Environment
- **Memory**: 2GB RAM minimum
- **Storage**: 10GB available space
- **Web Server**: Nginx or Apache

## Installation Methods

### Method 1: Local Development (Recommended)

#### Step 1: Clone Repository
```bash
# Clone the repository
git clone https://github.com/your-repo/ai_cv_maker.git
cd ai_cv_maker

# Or download and extract ZIP file
```

#### Step 2: Install Dependencies
```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install

# Install development dependencies (optional)
composer install --dev
```

#### Step 3: Environment Configuration
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

#### Step 4: Configure Environment Variables
Edit the `.env` file with your configuration:

```env
# Application Configuration
APP_NAME="AI CV Maker"
APP_ENV=local
APP_KEY=base64:your-generated-key
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database Configuration
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ai_cv_maker
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Redis Configuration
REDIS_HOST=127.0.0.1
REDIS_PASSWORD=null
REDIS_PORT=6379

# Mail Configuration
MAIL_MAILER=smtp
MAIL_HOST=mailpit
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"

# Payment Configuration (Stripe)
STRIPE_KEY=your_stripe_publishable_key
STRIPE_SECRET=your_stripe_secret_key
STRIPE_WEBHOOK_SECRET=your_webhook_secret

# AI Configuration
OPENAI_API_KEY=your_openai_api_key
OPENAI_ORGANIZATION=your_openai_organization

# File Storage
FILESYSTEM_DISK=local
# For AWS S3 (optional)
AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=
AWS_USE_PATH_STYLE_ENDPOINT=false
```

#### Step 5: Database Setup
```bash
# Create database (MySQL)
mysql -u root -p
CREATE DATABASE ai_cv_maker;
exit

# Run migrations
php artisan migrate

# Seed database with sample data
php artisan db:seed

# Or run migrations with seeding in one command
php artisan migrate:fresh --seed
```

#### Step 6: Storage Setup
```bash
# Create symbolic link for storage
php artisan storage:link

# Set proper permissions (Linux/Mac)
chmod -R 775 storage
chmod -R 775 bootstrap/cache

# For Windows, ensure proper folder permissions
```

#### Step 7: Asset Compilation
```bash
# Compile assets for development
npm run dev

# Or compile for production
npm run build

# Watch for changes during development
npm run dev --watch
```

#### Step 8: Start Development Server
```bash
# Start Laravel development server
php artisan serve

# Start queue worker (in separate terminal)
php artisan queue:work

# Start Redis server (if not running as service)
redis-server
```

### Method 2: Docker Installation

#### Prerequisites
- Docker Desktop installed
- Docker Compose available

#### Docker Setup
```bash
# Clone repository
git clone https://github.com/your-repo/ai_cv_maker.git
cd ai_cv_maker

# Copy environment file
cp .env.example .env

# Build and start containers
docker-compose up -d

# Install dependencies inside container
docker-compose exec app composer install
docker-compose exec app npm install

# Generate application key
docker-compose exec app php artisan key:generate

# Run migrations
docker-compose exec app php artisan migrate --seed

# Create storage link
docker-compose exec app php artisan storage:link
```

#### Docker Compose Configuration
Create `docker-compose.yml`:

```yaml
version: '3.8'

services:
  app:
    build:
      context: .
      dockerfile: Dockerfile
    ports:
      - "8000:8000"
    volumes:
      - .:/var/www/html
    environment:
      - APP_ENV=local
    depends_on:
      - mysql
      - redis

  mysql:
    image: mysql:8.0
    ports:
      - "3306:3306"
    environment:
      MYSQL_ROOT_PASSWORD: root
      MYSQL_DATABASE: ai_cv_maker
      MYSQL_USER: laravel
      MYSQL_PASSWORD: password
    volumes:
      - mysql_data:/var/lib/mysql

  redis:
    image: redis:alpine
    ports:
      - "6379:6379"

  nginx:
    image: nginx:alpine
    ports:
      - "80:80"
    volumes:
      - .:/var/www/html
      - ./docker/nginx.conf:/etc/nginx/conf.d/default.conf
    depends_on:
      - app

volumes:
  mysql_data:
```

### Method 3: Production Server Installation

#### Prerequisites
- Ubuntu 20.04+ or CentOS 8+
- Root or sudo access
- Domain name configured

#### Server Setup (Ubuntu)
```bash
# Update system
sudo apt update && sudo apt upgrade -y

# Install PHP 8.1
sudo apt install software-properties-common
sudo add-apt-repository ppa:ondrej/php
sudo apt update
sudo apt install php8.1 php8.1-fpm php8.1-mysql php8.1-redis php8.1-gd php8.1-curl php8.1-mbstring php8.1-xml php8.1-zip php8.1-bcmath

# Install MySQL
sudo apt install mysql-server
sudo mysql_secure_installation

# Install Redis
sudo apt install redis-server

# Install Nginx
sudo apt install nginx

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Install Node.js
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt-get install -y nodejs
```

#### Application Deployment
```bash
# Clone application
cd /var/www
sudo git clone https://github.com/your-repo/ai_cv_maker.git
cd ai_cv_maker

# Set permissions
sudo chown -R www-data:www-data /var/www/ai_cv_maker
sudo chmod -R 755 /var/www/ai_cv_maker
sudo chmod -R 775 /var/www/ai_cv_maker/storage
sudo chmod -R 775 /var/www/ai_cv_maker/bootstrap/cache

# Install dependencies
composer install --optimize-autoloader --no-dev
npm install --production
npm run build

# Environment setup
cp .env.example .env
php artisan key:generate

# Database setup
mysql -u root -p
CREATE DATABASE ai_cv_maker;
CREATE USER 'ai_cv_user'@'localhost' IDENTIFIED BY 'secure_password';
GRANT ALL PRIVILEGES ON ai_cv_maker.* TO 'ai_cv_user'@'localhost';
FLUSH PRIVILEGES;
exit

# Configure .env for production
nano .env

# Run migrations
php artisan migrate --force
php artisan db:seed --force

# Optimize application
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan storage:link
```

#### Nginx Configuration
Create `/etc/nginx/sites-available/ai_cv_maker`:

```nginx
server {
    listen 80;
    server_name your-domain.com www.your-domain.com;
    root /var/www/ai_cv_maker/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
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
sudo ln -s /etc/nginx/sites-available/ai_cv_maker /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

#### SSL Certificate (Let's Encrypt)
```bash
# Install Certbot
sudo apt install certbot python3-certbot-nginx

# Obtain SSL certificate
sudo certbot --nginx -d your-domain.com -d www.your-domain.com

# Auto-renewal
sudo crontab -e
# Add: 0 12 * * * /usr/bin/certbot renew --quiet
```

#### Process Management (Supervisor)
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
command=php /var/www/ai_cv_maker/artisan queue:work redis --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=8
redirect_stderr=true
stdout_logfile=/var/www/ai_cv_maker/storage/logs/worker.log
stopwaitsecs=3600
```

Start supervisor:
```bash
sudo supervisorctl reread
sudo supervisorctl update
sudo supervisorctl start ai_cv_maker-worker:*
```

## Post-Installation Configuration

### Admin Account Setup
```bash
# Create admin user
php artisan tinker

# In tinker console:
$user = new App\Models\User();
$user->name = 'Admin User';
$user->email = 'wrappernetwork@gmail.com';
$user->password = bcrypt('secure_password');
$user->role_id = 1; // Admin role
$user->save();
```

### Cron Jobs Setup
```bash
# Edit crontab
crontab -e

# Add Laravel scheduler
* * * * * cd /var/www/ai_cv_maker && php artisan schedule:run >> /dev/null 2>&1
```

### File Permissions (Production)
```bash
# Set proper ownership
sudo chown -R www-data:www-data /var/www/ai_cv_maker

# Set directory permissions
sudo find /var/www/ai_cv_maker -type d -exec chmod 755 {} \;

# Set file permissions
sudo find /var/www/ai_cv_maker -type f -exec chmod 644 {} \;

# Set executable permissions
sudo chmod +x /var/www/ai_cv_maker/artisan

# Set writable directories
sudo chmod -R 775 /var/www/ai_cv_maker/storage
sudo chmod -R 775 /var/www/ai_cv_maker/bootstrap/cache
```

## Verification & Testing

### Application Health Check
```bash
# Check application status
php artisan about

# Test database connection
php artisan migrate:status

# Test queue system
php artisan queue:work --once

# Test cache system
php artisan cache:clear
php artisan config:cache
```

### Access Points
- **Frontend**: http://your-domain.com
- **Admin Panel**: http://your-domain.com/admin
- **Customer Dashboard**: http://your-domain.com/customer/dashboard

### Default Credentials
After seeding, use these credentials:
- **Admin**: wrappernetwork@gmail.com / password
- **Customer**: customer@example.com / password
- **Instructor**: instructor@example.com / password
- **Vendor**: vendor@example.com / password

## Troubleshooting

### Common Issues

#### Permission Errors
```bash
# Fix storage permissions
sudo chmod -R 775 storage bootstrap/cache
sudo chown -R www-data:www-data storage bootstrap/cache
```

#### Database Connection Issues
```bash
# Check MySQL service
sudo systemctl status mysql

# Test connection
mysql -u username -p -h localhost database_name
```

#### Queue Not Processing
```bash
# Check queue worker
php artisan queue:work --verbose

# Restart queue workers
sudo supervisorctl restart ai_cv_maker-worker:*
```

#### Asset Compilation Issues
```bash
# Clear npm cache
npm cache clean --force

# Reinstall dependencies
rm -rf node_modules package-lock.json
npm install
npm run build
```

### Log Files
- **Application Logs**: `storage/logs/laravel.log`
- **Nginx Logs**: `/var/log/nginx/error.log`
- **PHP-FPM Logs**: `/var/log/php8.1-fpm.log`
- **MySQL Logs**: `/var/log/mysql/error.log`

### Performance Optimization
```bash
# Optimize autoloader
composer dump-autoload --optimize

# Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Enable OPcache (production)
# Add to php.ini:
opcache.enable=1
opcache.memory_consumption=128
opcache.interned_strings_buffer=8
opcache.max_accelerated_files=4000
opcache.revalidate_freq=2
```

## Next Steps

1. Review [Configuration Guide](CONFIGURATION.md) for detailed settings
2. Check [Database Documentation](DATABASE.md) for schema details
3. Explore [API Documentation](ROUTES.md) for integration
4. Set up monitoring and backup procedures
5. Configure SSL certificates for production
6. Implement security best practices

For additional support, consult the [FAQ](FAQ.md) or contact technical support.