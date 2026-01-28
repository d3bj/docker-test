# Stage 1: Build Assets
FROM serversideup/php:8.4-fpm-nginx AS asset-builder
WORKDIR /app

USER root
RUN install-php-extensions intl gd exif

# Install Node.js
RUN apt-get update && apt-get install -y curl && \
    curl -fsSL https://deb.nodesource.com/setup_22.x | bash - && \
    apt-get install -y nodejs

# COPY . .
COPY --chown=www-data:www-data . .

# 1. Install Composer dependencies
ENV COMPOSER_ALLOW_SUPERUSER=1
RUN composer install --no-dev --optimize-autoloader --no-scripts

# 2. FIX: Provide dummy env variables so 'php artisan' doesn't crash during 'npm run build'
# We tell Laravel to use the 'array' driver and 'log' to avoid needing Redis/Postgres during build.
ENV APP_ENV=production \
    APP_KEY=base64:u68vJ9TfI97W05XN1+S5M2k2XzY7890123456789012= \
    DB_CONNECTION=sqlite \
    DB_DATABASE=:memory: \
    TELESCOPE_ENABLED=false \
    VITE_WAYFINDER_ENABLED=false

# 3. Build assets (Wayfinder will now be able to run php artisan safely)
RUN npm install && npm run build

# ... Rest of Stage 2 as before ...

# Stage 2: Final Production Image
# ... (Stage 1: asset-builder remains the same) ...

# Stage 2: Final Production Image
FROM serversideup/php:8.4-fpm-nginx
WORKDIR /var/www/html

USER root

# 1. Install required extensions
RUN install-php-extensions intl gd exif

# 2. Copy application code
# COPY . .
COPY --chown=www-data:www-data . .

# 3. Copy built assets from builder stage
COPY --from=asset-builder /app/public/build ./public/build

# 4. CRITICAL: Remove existing symlink if it was copied from local
# and wipe the dev-tainted cache files
RUN rm -rf public/storage bootstrap/cache/*.php

# 5. Fix permissions for the WHOLE directory
# This allows www-data to create the symlink in public/
RUN chown -R www-data:www-data /var/www/html

# 6. Install production dependencies
ENV COMPOSER_ALLOW_SUPERUSER=1
RUN composer install --no-dev --optimize-autoloader --no-scripts

# Switch back to the unprivileged user
USER www-data
