FROM php:8.2-apache

# Install SQLite3 and PHP extension
RUN apt-get update
RUN apt-get install sqlite3 -y
RUN apt-get install libsqlite3-dev -y

# Enable Apache mod_rewrite (optional, but common for PHP apps)
RUN a2enmod rewrite