# Imagen base con PHP + Apache
FROM php:8.2-apache

# Copiar todo el proyecto al servidor web
COPY . /var/www/html/

# Activar permisos correctos
RUN chown -R www-data:www-data /var/www/html

# Habilitar mod_rewrite (opcional pero recomendado)
RUN a2enmod rewrite

# Exponer puerto 80
EXPOSE 80

# Iniciar Apache
CMD ["apache2-foreground"]
