# Imagen base con PHP y Apache
FROM php:8.2-apache

# Copiar archivos al contenedor
COPY . /var/www/html/

# Exponer el puerto
EXPOSE 10000

# Iniciar Apache
CMD ["apache2-foreground"]
