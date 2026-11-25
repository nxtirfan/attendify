#!/bin/bash
# Bootstrap EC2 Attendify (Amazon Linux 2023, PHP 8.3 + Nginx + MariaDB)
# Password DB dibuat di server dan tidak dicetak ke log.
set -e
export HOME=/root
export COMPOSER_HOME=/root/.composer
export COMPOSER_ALLOW_SUPERUSER=1

dnf update -y
dnf install -y nginx git unzip
dnf install -y php8.3 php8.3-fpm php8.3-mysqlnd php8.3-gd php8.3-mbstring \
  php8.3-xml php8.3-zip php8.3-intl php8.3-bcmath
dnf install -y mariadb105-server mariadb105

systemctl enable --now mariadb
DBPASS=$(openssl rand -hex 12)
mysql -e "CREATE DATABASE IF NOT EXISTS e_presensi; DROP USER IF EXISTS 'attendify_user'@'localhost'; CREATE USER 'attendify_user'@'localhost' IDENTIFIED BY '$DBPASS'; GRANT ALL PRIVILEGES ON e_presensi.* TO 'attendify_user'@'localhost'; FLUSH PRIVILEGES;"

TOKEN=$(curl -sX PUT "http://169.254.169.254/latest/api/token" -H "X-aws-ec2-metadata-token-ttl-seconds: 21600")
PUBLIC_IP=$(curl -s -H "X-aws-ec2-metadata-token: $TOKEN" http://169.254.169.254/latest/meta-data/public-ipv4 || true)

cd /var/www
if [ ! -d attendify ]; then
  git clone https://github.com/nxtirfan/attendify.git attendify
fi
cd attendify
cp -n .env.production.example .env
sed -i \
  -e "s|^APP_URL=.*|APP_URL=http://$PUBLIC_IP|" \
  -e "s|^DB_HOST=.*|DB_HOST=127.0.0.1|" \
  -e "s|^DB_DATABASE=.*|DB_DATABASE=e_presensi|" \
  -e "s|^DB_USERNAME=.*|DB_USERNAME=attendify_user|" \
  -e "s|^DB_PASSWORD=.*|DB_PASSWORD=$DBPASS|" \
  -e "s|^SESSION_SECURE_COOKIE=.*|SESSION_SECURE_COOKIE=false|" \
  .env

curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
composer install --no-dev --optimize-autoloader

php artisan key:generate
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link
php artisan config:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

chown -R apache:apache storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

cat > /etc/nginx/conf.d/attendify.conf <<NGINX
server {
    listen 80;
    server_name $PUBLIC_IP localhost;
    root /var/www/attendify/public;
    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        include fastcgi_params;
        fastcgi_pass unix:/run/php-fpm/www.sock;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    }

    location ~ ^/storage/.*\.(php|phtml|phar)$ {
        deny all;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
NGINX

systemctl enable --now php-fpm
systemctl enable --now nginx
systemctl restart php-fpm nginx

echo '* * * * * cd /var/www/attendify && php artisan schedule:run >> /dev/null 2>&1' \
  > /etc/cron.d/attendify
