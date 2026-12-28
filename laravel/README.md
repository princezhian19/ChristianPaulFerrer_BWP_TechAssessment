# Part A API

Reviewers should use the root `README.md`. From this directory the commands are:

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
php artisan test
```

On macOS or Linux, use `cp` instead of `copy`. The API base URL is `http://127.0.0.1:8000`.
