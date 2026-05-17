# Deployment Recommendations

Deploying **Elite SaaS Hotel** for production requires careful configuration to ensure security, high availability, and optimal performance.

## Server Requirements

- A dedicated VPS or Cloud Instance (AWS, DigitalOcean, Linode).
- **OS**: Ubuntu 22.04 LTS or 24.04 LTS.
- **Web Server**: Nginx or Apache (Nginx strongly recommended).
- **Database**: Managed RDS/PostgreSQL for high availability.
- **Cache/Queue**: Managed Redis.
- **PHP FPM**: 8.2+.

## Optimization Steps

Before going live, ensure the following commands are run on your production server:

```bash
composer install --optimize-autoloader --no-dev
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
npm run build
```

## Security Checklist

- [ ] Ensure `APP_DEBUG=false` in your `.env`.
- [ ] Set up an SSL/TLS Certificate (e.g., via Let's Encrypt).
- [ ] Ensure the `/public` directory is the only web-accessible folder.
- [ ] Protect sensitive `.env` keys.
- [ ] Run regular database backups.
- [ ] Ensure proper file permissions (storage and bootstrap/cache directories must be writable by the web server).

## Using Laravel Forge / Envoyer

For seamless deployment, we highly recommend utilizing [Laravel Forge](https://forge.laravel.com) to provision your servers and [Envoyer](https://envoyer.io) for zero-downtime deployments.
