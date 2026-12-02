==> Cloning from https://github.com/Jabi-kyun/Basic-LMS-
==> Checking out commit 1bcff1b5b9bb673dc9d37fefac3bebda66e111a9 in branch main
#1 [internal] load build definition from Dockerfile
#1 transferring dockerfile: 1.30kB done
#1 DONE 0.0s

#2 [internal] load metadata for docker.io/library/php:8.2-apache
#2 DONE 0.3s

#3 [auth] library/php:pull render-prod/docker-mirror-repository/library/php:pull token for us-west1-docker.pkg.dev
#3 DONE 0.0s

#4 [auth] library/composer:pull render-prod/docker-mirror-repository/library/composer:pull token for us-west1-docker.pkg.dev
#4 DONE 0.0s

#5 [internal] load metadata for docker.io/library/composer:2
#5 DONE 0.3s

#6 [internal] load .dockerignore
#6 transferring context: 87B done
#6 DONE 0.0s

#7 [internal] load build context
#7 DONE 0.0s

#8 FROM docker.io/library/composer:2@sha256:5b2137f112f939a92788ceb5e55f54859d9dbf467a44037cf7760bdda949f365
#8 resolve docker.io/library/composer:2@sha256:5b2137f112f939a92788ceb5e55f54859d9dbf467a44037cf7760bdda949f365 done
#8 DONE 0.0s

#9 [stage-0 1/9] FROM docker.io/library/php:8.2-apache@sha256:b984866993ba8189f1df9f4fc4a09be9ad7603fd27b20e42a693c830f751f98d
#9 resolve docker.io/library/php:8.2-apache@sha256:b984866993ba8189f1df9f4fc4a09be9ad7603fd27b20e42a693c830f751f98d done
#9 DONE 0.0s

#10 importing cache manifest
#10 inferred cache manifest type: application/vnd.oci.image.manifest.v1+json done
#10 DONE 0.2s

#7 [internal] load build context
#7 transferring context: 102.57kB done
#7 DONE 0.0s

#11 [stage-0 4/9] RUN printf 'Alias /uploads /var/www/html/uploads\n<Directory /var/www/html/uploads>\n    Options -Indexes\n    AllowOverride All\n    Require all granted\n</Directory>\n' > /etc/apache2/conf-available/lms-uploads.conf     && a2enconf lms-uploads
#11 CACHED

#12 [stage-0 6/9] COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
#12 CACHED

#13 [stage-0 7/9] COPY composer.json composer.lock ./
#13 CACHED

#14 [stage-0 2/9] RUN apt-get update     && apt-get install -y --no-install-recommends git unzip libzip-dev     && docker-php-ext-install zip pdo_mysql     && rm -rf /var/lib/apt/lists/*
#14 CACHED

#15 [stage-0 3/9] RUN a2enmod rewrite
#15 CACHED

#16 [stage-0 8/9] RUN composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader
#16 CACHED

#17 [stage-0 5/9] WORKDIR /var/www/html
#17 CACHED

#18 [stage-0 9/9] COPY . .
#18 CACHED

#19 exporting cache to registry
#19 sending cache export
#19 ...

#20 exporting to image
#20 exporting layers done
#20 pushing layers 0.5s done
#20 DONE 0.6s

#19 exporting cache to registry
#19 sending cache export 1.3s done
#19 DONE 1.3s
==> Deploying...
==> Setting WEB_CONCURRENCY=1 by default, based on available CPUs in the instance
AH00558: apache2: Could not reliably determine the server's fully qualified domain name, using 10.25.230.156. Set the 'ServerName' directive globally to suppress this message
AH00558: apache2: Could not reliably determine the server's fully qualified domain name, using 10.25.230.156. Set the 'ServerName' directive globally to suppress this message
[Wed Dec 02 02:47:41.253976 2026] [mpm_prefork:notice] [pid 1:tid 1] AH00163: Apache/2.4.71 (Debian) PHP/8.2.36 configured -- resuming normal operations
[Wed Dec 02 02:47:41.254009 2026] [core:notice] [pid 1:tid 1] AH00094: Command line: 'apache2 -D FOREGROUND'
[Wed Dec 02 02:47:46.828172 2026] [autoindex:error] [pid 23:tid 23] [client ::1:47284] AH01276: Cannot serve directory /var/www/html/: No matching DirectoryIndex (index.php,index.html) found, and server-generated directory index forbidden by Options directive
::1 - - [02/Dec/2026:02:47:46 +0000] "HEAD / HTTP/1.1" 403 140 "-" "Go-http-client/1.1"
==> Your service is live 🎉
==> 
==> ///////////////////////////////////////////////////////////
==> 
==> Available at your primary URL https://basic-lms-jjjy.onrender.com
==> 
==> ///////////////////////////////////////////////////////////
[Wed Dec 02 02:47:49.207001 2026] [autoindex:error] [pid 25:tid 25] [client ::1:47288] AH01276: Cannot serve directory /var/www/html/: No matching DirectoryIndex (index.php,index.html) found, and server-generated directory index forbidden by Options directive
::1 - - [02/Dec/2026:02:47:49 +0000] "GET / HTTP/1.1" 403 496 "-" "Go-http-client/2.0