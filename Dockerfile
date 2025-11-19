FROM php:8.2-apache

# Bật mod_rewrite Apache
RUN a2enmod rewrite

# Cài các extension PHP cần thiết
RUN apt-get update && apt-get install -y \
    libicu-dev libmariadb-dev unzip zip zlib1g-dev \
    libpng-dev libfreetype6-dev libjpeg62-turbo-dev git curl \
    && docker-php-ext-install intl pdo_mysql gd gettext

# Cài Composer trực tiếp
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/bin --filename=composer

# Thư mục làm việc
WORKDIR /var/www/html

# Copy toàn bộ code Laravel vào container
COPY . ./

# Fix permissions cho Apache (www-data)
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

# Bật AllowOverride All để Laravel .htaccess hoạt động
RUN sed -i '/<Directory \/var\/www\/>/,/<\/Directory>/ s/AllowOverride None/AllowOverride All/' /etc/apache2/apache2.conf

# **Sửa DocumentRoot Apache sang thư mục public của Laravel**
RUN sed -i 's|/var/www/html|/var/www/html/public|g' /etc/apache2/sites-available/000-default.conf

# Expose port 80
EXPOSE 80
