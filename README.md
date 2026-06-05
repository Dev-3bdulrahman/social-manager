# Fanzly Social Manager

Laravel package for AI-powered multi-platform social media management.

## Install

```bash
composer require fanzly/social-manager:*
php artisan vendor:publish --tag=fanzly-social-manager-config
php artisan migrate
php artisan social-manager:install
```

## UI

The package uses your app layout:

```blade
resources/views/layouts/app.blade.php
```

Add sidebar links to routes under:

```txt
/social/admin
/social/admin/providers
/social/admin/ai-providers
/social/admin/prompts
/social/admin/brand-voices
/social/admin/knowledge
/social/admin/competitors
/social/admin/trends
/social/admin/workflows
/social/admin/security
```

## Production notes

Add platform app credentials from UI. External platforms still require valid apps, scopes, quotas, and approved permissions where required by each platform.
