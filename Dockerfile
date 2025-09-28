# Usamos la imagen oficial de PHP con Apache
FROM php:8.2-apache

# Habilitamos mod_rewrite (importante para Laravel)
RUN a2enmod rewrite

# Instalamos las dependencias necesarias para Laravel (extensiones PHP, Composer, nano, etc.)
RUN apt-get update && apt-get install -y libpng-dev libjpeg-dev libfreetype6-dev git unzip nano && \
    docker-php-ext-configure gd --with-freetype --with-jpeg && \
    docker-php-ext-install gd pdo pdo_mysql

# Instalar Composer (gestor de dependencias de PHP)
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Establecer el directorio de trabajo
WORKDIR /var/www/html

# Copiar todos los archivos de la aplicación Laravel al contenedor
COPY . /var/www/html

# Modificar la configuración de Apache para usar el directorio 'public'
RUN echo '<VirtualHost *:80>\n\
    DocumentRoot /var/www/html/public\n\
    <Directory /var/www/html/public>\n\
        Options Indexes FollowSymLinks\n\
        AllowOverride All\n\
        Require all granted\n\
    </Directory>\n\
</VirtualHost>' > /etc/apache2/sites-available/000-default.conf

# Establecer los permisos para los directorios de Laravel
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Exponer el puerto 80 para la aplicación web
EXPOSE 80

# Comando para iniciar Apache en el contenedor
CMD ["apache2-foreground"]
