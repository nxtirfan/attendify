#!/bin/bash
# Pasang HTTPS Let's Encrypt untuk Attendify di Amazon Linux 2023.
# Domain: attendify-app.xyz  (A record harus mengarah ke Elastic IP 3.106.72.32)
set -e
export HOME=/root

DOMAIN="attendify-app.xyz"
WWW="www.attendify-app.xyz"
APP_DIR="/var/www/attendify"

dnf install -y certbot python3-certbot-nginx

sed -i "s/server_name [^;]*;/server_name $DOMAIN $WWW;/" /etc/nginx/conf.d/attendify.conf
nginx -t
systemctl reload nginx

certbot --nginx -d "$DOMAIN" -d "$WWW" \
  --non-interactive --agree-tos --register-unsafely-without-email --redirect

cd "$APP_DIR"
sed -i "s|^APP_URL=.*|APP_URL=https://$DOMAIN|" .env
sed -i 's|^SESSION_SECURE_COOKIE=.*|SESSION_SECURE_COOKIE=true|' .env
php artisan config:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

systemctl enable --now certbot-renew.timer
systemctl restart nginx

echo "=== VERIFIKASI ==="
curl -sS -o /dev/null -w 'HTTP %{http_code} -> %{redirect_url}\n' "http://$DOMAIN"
curl -sS -o /dev/null -w 'HTTPS %{http_code}\n' "https://$DOMAIN"
grep -E '^(APP_URL|SESSION_SECURE_COOKIE)=' .env
