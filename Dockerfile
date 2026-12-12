FROM php:8.2-apache

# Install system dependencies & PHP MongoDB extension (with SSL/TLS for MongoDB Atlas SRV)
RUN apt-get update && apt-get install -y --no-install-recommends \
        ca-certificates \
        libssl-dev \
        pkg-config \
    && pecl install mongodb-1.20.1 \
    && docker-php-ext-enable mongodb \
    && apt-get purge -y --auto-remove libssl-dev pkg-config \
    && rm -rf /var/lib/apt/lists/*

# Enable Apache rewrite, security headers & production php.ini (output_buffering = 4096)
RUN a2enmod rewrite headers \
    && cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && printf "output_buffering = 4096\nupload_max_filesize = 16M\npost_max_size = 16M\n" > "$PHP_INI_DIR/conf.d/syrina.ini"

# Copy website application files into Apache web root
COPY www/ /var/www/html/

# Remove any non-runtime files if present & set permissions for uploads and logs
RUN rm -rf \
        /var/www/html/init.php \
        /var/www/html/upload.py \
        /var/www/html/upload-expect.sh \
        /var/www/html/upload-now.sh \
        /var/www/html/deploy-router.sh \
        /var/www/html/start.sh \
        /var/www/html/config/database.local.php \
        /var/www/html/vendor/mongodb/mongodb/tests \
        /var/www/html/vendor/mongodb/mongodb/docs \
        /var/www/html/vendor/mongodb/mongodb/.evergreen \
        /var/www/html/vendor/mongodb/mongodb/.github \
        /var/www/html/vendor/mongodb/mongodb/mongo-orchestration \
    && mkdir -p /var/www/html/uploads/products /var/www/html/uploads/categories /var/www/html/logs \
    && chown -R www-data:www-data /var/www/html/uploads /var/www/html/logs

# Harden Apache: block web access to internal PHP directories & serve custom 404.php
RUN printf '%s\n' \
    'ServerName localhost' \
    'ServerTokens Prod' \
    'ServerSignature Off' \
    'ErrorDocument 404 /404.php' \
    '<Directory /var/www/html>' \
    '    Options -Indexes +FollowSymLinks' \
    '    AllowOverride All' \
    '    Require all granted' \
    '</Directory>' \
    '<DirectoryMatch "^/var/www/html/(config|includes|logs|vendor)">' \
    '    Require all denied' \
    '</DirectoryMatch>' \
    '<FilesMatch "^(composer\.(json|lock)|router\.php|README\.md|\..*)$">' \
    '    Require all denied' \
    '</FilesMatch>' \
    > /etc/apache2/conf-available/syrina-security.conf \
    && a2enconf syrina-security

EXPOSE 8080

# Dynamically bind Apache to $PORT (works automatically on Render, Koyeb, Railway, and local Docker)
CMD ["sh", "-c", "PORT=${PORT:-8080}; sed -i \"s/Listen 80/Listen ${PORT}/\" /etc/apache2/ports.conf && sed -i \"s/<VirtualHost \\*:80>/<VirtualHost *:${PORT}>/\" /etc/apache2/sites-available/000-default.conf && exec apache2-foreground"]
