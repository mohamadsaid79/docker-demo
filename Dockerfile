# 1. Start with PHP and Apache ready
FROM php:8.2-apache

# 2. Set the app folder
WORKDIR /var/www/html

# 3. Install MySQL support for PHP
RUN docker-php-ext-install pdo_mysql

# 4. Copy my project files inside
COPY . .

# 5. Open port 80 for the web
EXPOSE 8080