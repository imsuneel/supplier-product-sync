# Laravel Product Supplier Feed Sync System

A Laravel 12 application for synchronizing product data from supplier CSV feeds with support for queue processing and API integration.

## Tech Stack

- **PHP**: ^8.2
- **Laravel Framework**: ^12.0
- **Database**: MySQL/PostgreSQL/MariaDB

## Requirements

- PHP 8.2
- Composer 2.x
- MySQL 5.7+ / PostgreSQL 12+ / MariaDB 10.3+
- Write permissions on `storage` and `bootstrap/cache` directories

## Installation

### 1. Clone Repository
```bash
git clone https://github.com/imsuneel/supplier-product-sync.git
cd <project-directory>
```

### 2. Environment Configuration

Copy the example environment file and configure your database:
```bash
cp .env.example .env
```

Copy product sample file: sample_feed.csv
```bash
cp sample_feed.csv storage/app/private/supplier_feeds/
```

Update the following database configuration in `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=
```

> **Note:** Ensure your database server is running and the database exists before proceeding.

### 3. Install Dependencies

Fulfill application dependencies:
```bash
composer dump-autoloads
```

> **Laravel 12 Note:** If this is a fresh installation, run `composer install` first before `composer dump-autoloads`

### 4. Application Setup

Generate application key (required for first time setup):
```bash
php artisan key:generate
```

Run database migrations:
```bash
php artisan migrate
```

Seed initial product data:
```bash
php artisan db:seed --class=ProductSeeder
```

## Usage

### Product Synchronization via Artisan Commands

#### Option 1: Queue Processing (Recommended for Production)

Process supplier feed asynchronously using Laravel's queue system:
```bash
php artisan supplier:sync --file=supplier_feeds/sample_feed.csv --queue
```

**Expected Response:**
```
Dispatched queued job for supplier_feeds/sample_feed.csv
```

**Start the queue worker** (required for processing queued jobs):
```bash
php artisan queue:work --timeout=30
```

> **Laravel 12 Queue Configuration:** Ensure your `.env` has proper queue configuration:
> ```env
> QUEUE_CONNECTION=database
> ```

#### Option 2: Direct Processing (Synchronous)

Process supplier feed immediately without queue:
```bash
php artisan supplier:sync
```

**Expected Response:**
```
Processed feed directly.
```

### Product Synchronization via API

Upload and process supplier feed via REST API endpoint:

**Endpoint:** `POST /api/v1/supplier-feed`

**Headers:**
```
Accept: application/json
```

**Body:** `multipart/form-data`
- `file`: CSV file (supplier feed)

**cURL Example:**
```bash
curl --location '{{baseUrl}}/api/v1/supplier-feed' \
--header 'Accept: application/json' \
--form 'file=@"/var/www/html/storage/app/private/supplier_feeds/sample_feed.csv"'
```

**Postman/Insomnia:**
- Method: `POST`
- URL: `http://localhost:8000/api/v1/supplier-feed`
- Body: Select "form-data" and attach CSV file with key `file`

## Local Development

### Running Development Server
```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

### Queue Worker for Local Development

Keep the queue worker running in a separate terminal:
```bash
php artisan queue:work --timeout=30
```

**Worker Options:**
- `--timeout=30`: Job timeout in seconds
- `--tries=3`: Number of retry attempts
- `--sleep=3`: Seconds to wait before polling queue

**Monitoring Queues:**
```bash
php artisan queue:failed    # View failed jobs
php artisan queue:retry all  # Retry all failed jobs
php artisan queue:flush      # Clear failed jobs
```

## Project Structure
```
├── app/
│   ├── Console/Commands/           # Custom artisan commands
│   │   └── SyncSupplierProduct.php # supplier:sync command
│   ├── Http/Controllers/Api/V1/       # API controllers
│   ├── Jobs/                       # Queue jobs
│   └── Models/                     # Eloquent models
├── database/
│   ├── migrations/                 # Database migrations
│   └── seeders/
│       └── ProductSeeder.php       # Initial product data seeder
├── routes/
│   └── api.php # API routes
    └── console.php  # Configure command                    
├── storage/
│   └── app/
│       └── private/
│           └── supplier_feeds/     # Supplier CSV feed files
└── tests/                          # PHPUnit tests
```

## Configuration

### Queue Configuration

For production environments, configure queue in `.env`:
```env
QUEUE_CONNECTION=database
QUEUE_FAILED_DRIVER=database
```

Run queue migration if not already done:
```bash
php artisan queue:table
php artisan queue:failed-table
php artisan migrate
```

### File Storage Configuration

Supplier feeds are stored in:
```
storage/app/private/supplier_feeds/
```

Ensure proper permissions:
```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

## Troubleshooting

### Queue Jobs Not Processing

**Solution:** Ensure the queue worker is running:
```bash
php artisan queue:work --timeout=30
```

Check failed jobs:
```bash
php artisan queue:failed
```

### Database Connection Issues

**Verify Database Credentials:**
```bash
# Test database connection
php artisan tinker
>>> DB::connection()->getPdo();
```

**Common Issues:**
- Ensure database server is running
- Verify database name exists
- Check username and password are correct
- Confirm host and port settings

**Create Database (if needed):**
```sql
CREATE DATABASE laravel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### File Upload Permissions
```bash
# Fix storage permissions
php artisan storage:link
chmod -R 775 storage
chown -R www-data:www-data storage
```

### Composer Autoload Issues
```bash
composer dump-autoload
php artisan clear-compiled
php artisan optimize
```

### Laravel 12 Cache Issues
```bash
php artisan optimize:clear  # Clears all caches
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

## API Response Examples

### Success Response
```json
{
    "success": true,
    "data": {
        "processed": 150,
        "errors": []
    }
}
```

### Error Response
```json
{
    "message": "The file field must be a file of type: csv, txt.",
    "errors": {
        "file": [
            "The file field must be a file of type: csv, txt."
        ]
    }
}
```

## Performance Optimization

### For Large CSV Files

1. Use queue processing with chunking
2. Increase PHP memory limit in `.env`:
```env
   MEMORY_LIMIT=512M
```
3. Adjust queue worker timeout based on file size

### Database Optimization
```bash
# Add indexes to frequently queried columns
# Optimize database tables regularly
# Use database query caching where appropriate
```

**MySQL Optimization Tips:**
- Enable query cache
- Use appropriate indexes
- Optimize table structure with `OPTIMIZE TABLE`

## Deployment

### Production Checklist

- [ ] Set `APP_ENV=production` in `.env`
- [ ] Set `APP_DEBUG=false` in `.env`
- [ ] Run `php artisan config:cache`
- [ ] Run `php artisan route:cache`
- [ ] Run `php artisan view:cache`
- [ ] Configure queue worker as system service (Supervisor recommended)
- [ ] Set up proper logging and monitoring
- [ ] Configure backup strategy for database
- [ ] Set up SSL certificate for API endpoints
- [ ] Ensure database credentials are secure

### Supervisor Configuration Example
```ini
[program:laravel-queue-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/artisan queue:work --timeout=30 --tries=3
autostart=true
autorestart=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/path/to/logs/worker.log
```

### Cron to run the scheduler
```
* * * * * php /<project-directory>/artisan schedule:run >> /dev/null 2>&1
```