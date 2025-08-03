FROM php:8.2-fpm

RUN apt-get update && apt-get install -y \
	libpq-dev \
	libzip-dev \
	unzip \
	zip \
	libonig-dev \
	libxml2-dev \
	default-mysql-client \
	curl \
	&& docker-php-ext-install pdo pdo_mysql \
	&& curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
