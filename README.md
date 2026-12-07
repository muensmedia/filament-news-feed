<div align="center">

# Filament News Feed

**A [MÜNSMEDIA](https://muensmedia.de) project.**

This repo is **not affiliated with, endorsed by, or maintained by Filament.**
</div>

This package adds a **news feed** to any Filament dashboard, allowing you to inform your users of recent updates, upcoming maintenance or other interesting things they should know about.

The plugin comes with a *news list*, *editing UI* and a *latest news* widget. Each news feed entry can individually be marked as "read" by the users. 

## Requirements

- PHP v8.3 – v8.6
- Laravel v12 - v13
- [`filament/filament`](https://github.com/filamentphp/filament) v4 - v5

## Preview

### Creation Form
<div align="center">
    <img src="./.github/images/creation-form.png" style="max-width: 80%;" alt=""/>
</div>


### News Feed
<div align="center">
    <img src="./.github/images/news-feed.png" style="max-width: 80%;" alt=""/>
</div>

## Installation

### Require the package
```bash
composer require muensmedia/filament-news-feed
```

### Publish and run migration

```bash
php artisan vendor:publish --tag=filament-news-feed-migrations &&
php artisan migrate
```

### Include the plugin's css in your theme
```css
@import '../../../../vendor/muensmedia/filament-news-feed/resources/css/plugin.css';
```

### (optional) Publish Blade views

```bash
php artisan vendor:publish --tag=filament-news-feed-views
```

### Add traits to User Model

```php
//In your User model
use ReadsFilamentNews, MaintainsFilamentNews;

function getNewsMaintainerName(): string
{
    //Replace with property that should be used as the maintainers name
    return $this->email; 
}

public function canMaintainFilamentNews(): bool
{
    //Implement logic that determines if user is allowed to maintain News
    return false;
}
```

### Register Plugin

```php
//In your PanelProvider
public function panel(Panel $panel): Panel
{
    return $panel
        //...
        ->plugins([
            FilamentNewsFeedPlugin::make()
        ])
        // Optionally add the widget as well, if you want to use it
        ->widgets([
            NewestFilamentNewsWidget::class,
        ])
}
```

### (optional) Configure Page and Resource

```php
// You can extend both FilamentNewsPage and FilamentNewsResource
// and provide them to the plugin.
FilamentNewsFeedPlugin::make()
    ->withPage(CustomFilamentNewsFeedPage::class)
    ->withResource(CustomFilamentNewsResource::class);

//Alternatively, you can disable the page and resource
FilamentNewsFeedPlugin::make()
    ->withPage(false)
    ->withResource(false);
```

If you have multiple panels (for example, a user panel and an admin panel), you can add the plugin to multiple panels with different configurations. For example, use `withResource(false)` on the user panel to disable the UI to manage news entries, and `withPage(false)` on the admin panel to disable the "What is new" page.

## About

Built and maintained by [MÜNSMEDIA](https://muensmedia.de).

## Contributions

If you find any issues with this package or have ideas for future developments, please create an issue.
We will also gladly review and accept pull requests to improve this package.

## License

MIT. See [LICENSE](LICENSE).
