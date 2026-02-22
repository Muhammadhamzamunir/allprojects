#!/bin/bash
set -e

echo "Deployment Started ..."

(php artisan down) || true

git pull origin spa

composer install --optimize-autoloader --no-dev --no-interaction

php artisan cache:clear
php artisan config:clear

php artisan optimize

php artisan migrate --force

php artisan up

echo "Deployment Finished!"

