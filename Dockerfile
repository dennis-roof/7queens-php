# base stage with PHP and workdir
FROM php:8.6-cli AS base
WORKDIR /usr/src/myapp

# dev stage for running tests and analysis
FROM base AS dev
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
RUN apt-get update \
    && apt-get install -y --no-install-recommends unzip libonig-dev \
    && docker-php-ext-install mbstring \
    && rm -rf /var/lib/apt/lists/*
COPY composer.json composer.lock ./
RUN composer install --no-autoloader --no-interaction --no-scripts
COPY . ./
RUN composer dump-autoload
RUN composer check && touch /tmp/checks-passed

# production stage for running application
FROM base AS production
# copy file from dev stage to guarantee dev stage will run
COPY --from=dev /tmp/checks-passed /tmp/checks-passed
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-autoloader --no-interaction --no-scripts
COPY Queens/ ./Queens/
COPY index.php ./
RUN composer dump-autoload --optimize --no-dev
USER www-data
CMD [ "php", "./index.php" ]

# Using this docker file, run these commands:
# docker build --progress=plain -t queens-php .
# docker run -it --rm --name running-queens-php queens-php
