## OLD

docker-compose build
docker build -t pjabadesco/php8-fpm-mssql-mysql:0.1 .

## NEW

docker buildx build --platform=linux/amd64 --build-arg LEGACY_TLS=true --tag=php8-fpm-mssql-mysql:latest --load .

docker tag php8-fpm-mssql-mysql:latest pjabadesco/php8-fpm-mssql-mysql:0.1
docker push pjabadesco/php8-fpm-mssql-mysql:0.1

docker tag pjabadesco/php8-fpm-mssql-mysql:0.1 pjabadesco/php8-fpm-mssql-mysql:latest
docker push pjabadesco/php8-fpm-mssql-mysql:latest

docker tag pjabadesco/php8-fpm-mssql-mysql:latest ghcr.io/pjabadesco/php8-fpm-mssql-mysql:latest
docker push ghcr.io/pjabadesco/php8-fpm-mssql-mysql:latest

# Build normally

docker run -it --rm -p 8080:80 -v ./www:/var/www/html/ php8-fpm-mssql-mysql:latest
docker run --rm -p 8080:80 php8-fpm-mssql-mysql:latest
curl <http://localhost:8080/health>

# If the 2008 R2 server can only do very old TLS, try (temporarily)

docker build --build-arg LEGACY_TLS=true -t my-php-nginx-legacy .

# PDO DSN example for this option

$dsn = "sqlsrv:Server=tcp:$host,1433;Database=$db;Encrypt=Optional;TrustServerCertificate=Yes;LoginTimeout=15";
