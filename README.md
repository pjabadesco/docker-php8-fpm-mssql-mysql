# PHP 8.2 with Full Database Support

Docker image with PHP 8.2-FPM, Nginx, and comprehensive database support including MySQL, MSSQL (SQL Server 2008-latest), PostgreSQL, and Redis.

## Features

- **PHP 8.2-FPM** with OPcache
- **Nginx** web server
- **Database Support:**
  - MySQL/MariaDB (mysqli, PDO)
  - MSSQL/SQL Server (SQLSRV, PDO_SQLSRV) - supports SQL Server 2008 R2 through latest
  - PostgreSQL (PDO)
  - Redis
- **PHP Extensions:**
  - Core: curl, gd, zip, opcache
  - XML: soap, xml, xsl, SimpleXML
  - Internationalization: mbstring
  - Database: mysqli, pdo_mysql, pdo_pgsql, sqlsrv, pdo_sqlsrv, redis
- **Process Management:** Supervisor
- **Health Check:** Built-in `/health` endpoint
- **Customizable Configuration:** Support for custom nginx and PHP configs

## Building the Image

### Standard Build
```bash
docker build -t php8-fpm-mssql-mysql:latest .
```

### Multi-platform Build (for Apple Silicon/ARM Macs)
```bash
docker buildx build --platform=linux/amd64 --tag=php8-fpm-mssql-mysql:latest --load .
```

### Build with Legacy TLS Support (for SQL Server 2008 R2)
```bash
docker buildx build --platform=linux/amd64 --build-arg LEGACY_TLS=true --tag=php8-fpm-mssql-mysql:latest --load .
```

## Running the Container

### Basic Usage
```bash
docker run -d -p 8080:80 -v ./www:/var/www/html php8-fpm-mssql-mysql:latest
```

### With Custom Configuration
```bash
docker run -d -p 8080:80 \
  -v ./www:/var/www/html \
  -v ./config/php/php.ini:/usr/local/etc/php/php.ini \
  -v ./config/nginx/default.conf:/etc/nginx/conf.d/default.conf \
  php8-fpm-mssql-mysql:latest
```

## Custom Configuration

The image supports mounting custom configuration files:

### PHP Configuration
Mount your custom `php.ini` to `/usr/local/etc/php/php.ini`:
```bash
-v /path/to/your/php.ini:/usr/local/etc/php/php.ini
```

Example configuration provided in `config/php/php.ini`

### Nginx Configuration
Mount your custom nginx config to `/etc/nginx/conf.d/`:
```bash
-v /path/to/your/nginx.conf:/etc/nginx/conf.d/default.conf
```

Example configuration provided in `config/nginx/default.conf`

### Additional PHP INI Files
Mount additional PHP configuration files to `/usr/local/etc/php/conf.d/`:
```bash
-v /path/to/your/custom.ini:/usr/local/etc/php/conf.d/99-custom.ini
```

## Database Connection Examples

### MSSQL/SQL Server

#### SQLSRV Native
```php
$serverName = "localhost,1433";
$connectionInfo = array(
    "Database" => "your_database",
    "UID" => "your_username", 
    "PWD" => "your_password",
    "Encrypt" => "Optional",
    "TrustServerCertificate" => "Yes",
    "LoginTimeout" => 15
);

$conn = sqlsrv_connect($serverName, $connectionInfo);
```

#### PDO SQLSRV
```php
$host = "localhost";
$db = "your_database";
$dsn = "sqlsrv:Server=tcp:$host,1433;Database=$db;Encrypt=Optional;TrustServerCertificate=Yes;LoginTimeout=15";

$pdo = new PDO($dsn, $username, $password);
```

### MySQL
```php
$mysqli = new mysqli("localhost", "username", "password", "database");

// or PDO
$pdo = new PDO("mysql:host=localhost;dbname=database", "username", "password");
```

### PostgreSQL
```php
$pdo = new PDO("pgsql:host=localhost;dbname=database", "username", "password");
```

### Redis
```php
$redis = new Redis();
$redis->connect('localhost', 6379);
```

## Testing

Test pages are available in the `www` directory:
- `index.php` - Hello World test
- `extensions_test.php` - Test PHP extensions (SOAP, XML, mbstring)
- `mssql_test.php` - Test MSSQL/SQLSRV functionality

Access health check endpoint:
```bash
curl http://localhost:8080/health
```

## Docker Hub / GitHub Registry

### Push to Docker Hub
```bash
docker tag php8-fpm-mssql-mysql:latest pjabadesco/php8-fpm-mssql-mysql:latest
docker push pjabadesco/php8-fpm-mssql-mysql:latest
```

### Push to GitHub Container Registry
```bash
docker tag php8-fpm-mssql-mysql:latest ghcr.io/pjabadesco/php8-fpm-mssql-mysql:latest
docker push ghcr.io/pjabadesco/php8-fpm-mssql-mysql:latest
```

## Troubleshooting

### SQL Server 2008 R2 Connection Issues
If connecting to SQL Server 2008 R2, ensure you:
1. Build with `--build-arg LEGACY_TLS=true`
2. Use `Encrypt=Optional` and `TrustServerCertificate=Yes` in connection strings

### ARM/Apple Silicon Compatibility
MSSQL extensions require x86_64 architecture. Use `--platform=linux/amd64` when building on ARM systems.

## License

MIT
