# Laravel Inbox

[![Latest Version on Packagist](https://img.shields.io/packagist/v/fr3on/laravel-inbox.svg?style=flat-square)](https://packagist.org/packages/fr3on/laravel-inbox)
[![GitHub Tests Action Status](https://img.shields.io/github/actions/workflow/status/fr3on/laravel-inbox/tests.yml?branch=main&label=tests&style=flat-square)](https://github.com/fr3on/laravel-inbox/actions/workflows/tests.yml)
[![Total Downloads](https://img.shields.io/packagist/dt/fr3on/laravel-inbox.svg?style=flat-square)](https://packagist.org/packages/fr3on/laravel-inbox)
[![PHP Version Support](https://img.shields.io/badge/php-^8.2-8892bf.svg?style=flat-square)](https://www.php.net/)
[![Laravel Version Support](https://img.shields.io/badge/laravel-^10|^11|^12|^13-ff2d20.svg?style=flat-square)](https://laravel.com/)
[![License](https://img.shields.io/github/license/fr3on/laravel-inbox.svg?style=flat-square)](LICENSE)

[![Latest Version on Packagist](https://img.shields.io/packagist/v/fr3on/laravel-inbox.svg?style=flat-square)](https://packagist.org/packages/fr3on/laravel-inbox)
[![GitHub Tests Action Status](https://img.shields.io/github/actions/workflow/status/fr3on/laravel-inbox/tests.yml?branch=main&label=tests&style=flat-square)](https://github.com/fr3on/laravel-inbox/actions?query=workflow%3Atests)
[![Total Downloads](https://img.shields.io/packagist/dt/fr3on/laravel-inbox.svg?style=flat-square)](https://packagist.org/packages/fr3on/laravel-inbox)

**Laravel Inbox** is a premium local notification intercept dashboard for Laravel. It allows you to catch, inspect, and simulate notifications across all major channels in a beautiful, real-time interface.

---

## ✨ Features

- **Multi-Channel Interception**: Automatically catches notifications for Mail, Slack, SMS (Twilio/Vonage), Discord, Telegram, Push, WhatsApp, and Database.
- **Premium Simulations**: High-fidelity UI mockups for mobile devices and chat apps.
- **Notifiable Inspector**: Inspect the state of the Eloquent model associated with every notification.
- **Timeline Tracking**: Correlate notifications to see a sequence of events for specific targets.
- **Resend Utility**: Re-dispatch any captured notification with a single click.
- **Advanced Filtering**: Instant, real-time search and channel filtering.
- **PWA Style UI**: A fully responsive, mobile-optimized dashboard.

## 🚀 Installation

You can install the package via composer:

```bash
composer require fr3on/laravel-inbox --dev
```

The package will automatically register its service provider. To customize the installation, you can publish the config file:

```bash
php artisan vendor:publish --tag="inbox-config"
```

## ⚙️ Configuration

By default, Laravel Inbox is only enabled when `APP_DEBUG` is true and `APP_ENV` is `local`.

```php
// config/inbox.php

return [
    'enabled' => env('INBOX_ENABLED', env('APP_ENV') === 'local'),
    
    'path' => 'inbox', // The URL path for the dashboard
    
    'middleware' => ['web'], // Add your own auth middleware here if needed
    
    'gate' => null, // Optional Laravel Gate name for access control
];
```

## 🔐 Security

If you plan to use Laravel Inbox in a shared staging environment, we highly recommend protecting the route with a Gate:

```php
// app/Providers/AuthServiceProvider.php

Gate::define('view-inbox', function ($user) {
    return str_ends_with($user->email, '@yourcompany.com');
});
```

Then update your config: `'gate' => 'view-inbox'`.

## 🧪 Testing

```bash
composer test
```

## 📄 License

The MIT License (MIT). Please see [License File](LICENSE.md) for more information.
