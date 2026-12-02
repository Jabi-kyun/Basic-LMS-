FROM php:8.2-apache

# Copy all your project files into the web server's public folder
COPY . /var/www/html/

# Ensure Apache has permission to read/write uploads if needed
RUN chown -R www-data:www-data /var/www/html/uploads
RUN chmod -R 755 /var/www/html/uploads

# Expose port 80 for HTTP traffic
EXPOSE 80