# PHP 8.2 with Full Database Support (MySQL, MSSQL, PostgreSQL, Redis)
FROM php:8.2-fpm-bookworm

# System packages (Nginx, Supervisor, build deps)
RUN set -eux; \
    apt-get update -yqq; \
    apt-get install -y --no-install-recommends \
    nginx supervisor \
    gnupg wget ca-certificates locales apt-transport-https \
    libcurl4-openssl-dev libssl-dev libxml2-dev zlib1g-dev \
    libpng-dev libjpeg62-turbo-dev libfreetype6-dev \
    libzip-dev zip unzip \
    # MSSQL ODBC dependencies
    unixodbc unixodbc-dev libgss3 odbcinst \
    libpq-dev \
    redis-tools postgresql-client default-mysql-client \
    # SOAP extension dependencies
    libxml2-dev \
    # Additional XML support
    libxslt1-dev \
    # mbstring extension dependencies
    libonig-dev \
    ; rm -rf /var/lib/apt/lists/*

# Microsoft ODBC 17 (legacy-friendly for SQL Server 2008 R2)
RUN set -eux; \
    wget -qO- https://packages.microsoft.com/keys/microsoft.asc | gpg --dearmor > /usr/share/keyrings/ms.gpg; \
    echo "deb [signed-by=/usr/share/keyrings/ms.gpg] https://packages.microsoft.com/debian/12/prod bookworm main" \
    > /etc/apt/sources.list.d/mssql-release.list; \
    apt-get update -yqq; \
    ACCEPT_EULA=Y apt-get install -y msodbcsql17 mssql-tools; \
    rm -rf /var/lib/apt/lists/*

ENV PATH="/opt/mssql-tools/bin:${PATH}"

# Optional legacy TLS relax (ONLY if strictly necessary for SQL Server 2008)
# Enable at build: --build-arg LEGACY_TLS=true
ARG LEGACY_TLS="false"
RUN if [ "$LEGACY_TLS" = "true" ]; then \
    sed -i 's/MinProtocol = TLSv1.2/MinProtocol = TLSv1/g' /etc/ssl/openssl.cnf && \
    sed -i 's/DEFAULT@SECLEVEL=2/DEFAULT@SECLEVEL=1/g' /etc/ssl/openssl.cnf ; \
    fi

# PECL extensions: sqlsrv/pdo_sqlsrv (MSSQL), redis
RUN pecl install -f sqlsrv pdo_sqlsrv redis \
    && docker-php-ext-enable sqlsrv pdo_sqlsrv redis

# Core PHP extensions
RUN docker-php-ext-configure gd --with-jpeg --with-freetype \
    && docker-php-ext-install -j"$(nproc)" \
    gd curl mysqli pdo_mysql pdo_pgsql zip opcache \
    # Add SOAP, XML, and mbstring extensions
    soap xml mbstring xsl

# Locales
RUN echo "en_US.UTF-8 UTF-8" > /etc/locale.gen && locale-gen

# PHP-FPM health endpoints
RUN { \
    echo "ping.path = /ping"; \
    echo "pm.status_path = /status"; \
    } > /usr/local/etc/php-fpm.d/zz-healthcheck.conf

# OPcache settings
RUN set -eux; mkdir -p /usr/local/etc/php/conf.d; \
    { \
    echo "opcache.enable=1"; \
    echo "opcache.enable_cli=0"; \
    echo "opcache.memory_consumption=256"; \
    echo "opcache.interned_strings_buffer=16"; \
    echo "opcache.max_accelerated_files=20000"; \
    echo "opcache.validate_timestamps=0"; \
    echo "opcache.save_comments=1"; \
    echo "opcache.fast_shutdown=1"; \
    } > /usr/local/etc/php/conf.d/10-opcache.ini

# Nginx config
RUN set -eux; \
    sed -i 's/include \/etc\/nginx\/sites-enabled\/\*;//g' /etc/nginx/nginx.conf || true; \
    rm -rf /etc/nginx/sites-enabled /etc/nginx/sites-available || true

RUN set -eux; mkdir -p /etc/nginx/conf.d; \
    cat > /etc/nginx/conf.d/default.conf <<'NGINX'
server {
  listen 80 default_server;
  listen [::]:80 default_server;
  server_name _;

  root /var/www/html;
  index index.php index.html index.htm;

  location = /health { 
    access_log off;
    return 200 "ok\n"; 
    add_header Content-Type text/plain; 
  }

  location ~ \.php$ {
    try_files $uri =404;
    fastcgi_split_path_info ^(.+\.php)(/.+)$;
    fastcgi_pass 127.0.0.1:9000;
    fastcgi_index index.php;
    include fastcgi_params;
    fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    fastcgi_param PATH_INFO $fastcgi_path_info;
    fastcgi_read_timeout 300;
    fastcgi_buffer_size 128k;
    fastcgi_buffers 256 16k;
    fastcgi_busy_buffers_size 256k;
  }

  location ~* \.(css|js|png|jpe?g|gif|ico|svg|webp|woff2?|ttf|eot)$ {
    access_log off;
    expires 7d;
    add_header Cache-Control "public, immutable";
  }

  location / {
    try_files $uri $uri/ /index.php?$query_string;
  }

  location ~ /\. {
    deny all;
    access_log off;
    log_not_found off;
  }

  client_max_body_size 50m;
  sendfile on;
  tcp_nopush on;
  tcp_nodelay on;
  keepalive_timeout 65;
  types_hash_max_size 2048;
}
NGINX

# Log to stdout/stderr
RUN ln -sf /dev/stdout /var/log/nginx/access.log \
    && ln -sf /dev/stderr /var/log/nginx/error.log

# Supervisor config
RUN set -eux; mkdir -p /etc/supervisor/conf.d; \
    cat > /etc/supervisor/conf.d/supervisord.conf <<'SUP'
[supervisord]
nodaemon=true
user=root
logfile=/dev/null
pidfile=/run/supervisord.pid

[program:php-fpm]
command=/usr/local/sbin/php-fpm -F
autostart=true
autorestart=true
stdout_logfile=/dev/stdout
stdout_logfile_maxbytes=0
stderr_logfile=/dev/stderr
stderr_logfile_maxbytes=0
priority=10

[program:nginx]
command=/usr/sbin/nginx -g "daemon off;"
autostart=true
autorestart=true
stdout_logfile=/dev/stdout
stdout_logfile_maxbytes=0
stderr_logfile=/dev/stderr
stderr_logfile_maxbytes=0
priority=20
SUP

# Default PHP settings (can be overridden by mounting custom php.ini)
RUN { \
    echo "display_errors=Off"; \
    echo "log_errors=On"; \
    echo "error_log=/proc/self/fd/2"; \
    echo "memory_limit=512M"; \
    echo "upload_max_filesize=50M"; \
    echo "post_max_size=50M"; \
    echo "date.timezone=Asia/Manila"; \
    } > /usr/local/etc/php/php.ini-default \
    && cp /usr/local/etc/php/php.ini-default /usr/local/etc/php/php.ini

# Copy custom configs if they exist (can be overridden at runtime with volumes)
# Users can mount their own configs to:
# - /usr/local/etc/php/php.ini for PHP configuration
# - /etc/nginx/conf.d/ for Nginx site configurations
# - /usr/local/etc/php/conf.d/ for additional PHP ini files

WORKDIR /var/www/html
RUN chown -R www-data:www-data /var/www/html && chmod -R 755 /var/www/html

EXPOSE 80

HEALTHCHECK --interval=30s --timeout=5s --retries=3 CMD \
    wget -qO- http://localhost/health || exit 1

CMD ["/usr/bin/supervisord","-n","-c","/etc/supervisor/conf.d/supervisord.conf"]