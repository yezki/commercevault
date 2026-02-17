
# CommerceVault

## Table of contents
* [What is CommerceVault?](#what-is-commercevault)
* [Stack used](#stack-used)
* [Get Started](#get-started)
	* [Installation](#installation)
	* [Usage](#usage)
    * [License](#license)

## What is CommerceVault?
CommerceVault is an E-commerce Management Platform for anyone who wants to manage their own products, categories, and even payments data.

## Stack used
- [Laravel](https://laravel.com) - The PHP Framework for web artisans.
- [Livewire](https://livewire.laravel.com) - Powerful, dynamic, front-end UIs without leaving PHP.
- [Alpine.js](https://alpinejs.dev) - Your new, lightweight, JavaScript framework.
- [Tailwind CSS](https://tailwindcss.com) - Utility-first CSS Framework.

## Get Started
- [Node.js](https://nodejs.org) ``v22.x``.
- [PHP](https://php.net) ``v8.4.x`` .
- [Laravel](https://laravel.com) ``v12.x``.
- [Livewire](https://livewire.laravel.com) ``v3.x``.
- Setup with [Bun](https://bun.sh) ``v1.x`` and [Composer](https://getcomposer.org) ``v2.9.x`` is recommended.

### Installation
Clone this repository:
```bash
git clone https://github.com/yezki/commercevault.git
```

Change into the directory:
```bash
cd commercevault
```

Install the dependencies:
```bash
# composer dependencies
composer install
```
```bash
# node.js dependencies
bun install
```

### Usage
Copy and rename `.env.example` file to `.env`:
```bash
cp .env.example .env
```
Change database environment variables in `.env` file:
```env
# you can use your preferred database configuration
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=commercevault
DB_USERNAME=root
DB_PASSWORD=
```

Migrating database and seeding tables:
```bash
# migrating database with tables
php artisan migrate

# seeding tables in the database
php artisan db:seed
```


Local development server:
```env
# change environment variables in `.env` file
APP_ENV=local
APP_DEBUG=true
```

```bash
# run development server
composer run dev
```

Serve production build:
```env
# change environment variables in `.env` file
APP_ENV=production
APP_DEBUG=false
```

```bash
# optimize composer autoloader
composer install --optimize-autoloader --no-dev
```

```bash
# cache configuration, route, and view
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

```bash
# build frontend assets (vite)
npm run build
```


## License
This source code is under [MIT License](LICENSE).
