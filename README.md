# Filament News Feed
**A [MÜNSMEDIA](https://muensmedia.de) project.**

This repo is **not affiliated with, endorsed by, or maintained by Filament.**


## Preview

### Creation Form
<div align="center">
    <img src="./.github/images/creation-form.png" style="max-width: 80%;" alt=""/>
</div>


### News Feed
<div align="center">
    <img src="./.github/images/news-feed.png" style="max-width: 80%;" alt=""/>
</div>

## Requirements

- PHP v8.3 – v8.6
- Laravel v12 - v13
- [`filament/filament`](https://github.com/filamentphp/filament) v4 - v5

## Installation

### Require the package
```bash
composer require muensmedia/filament-news-feed
```

### Publish and run migration

```bash
artisan vendor:publish --tag=filament-news-feed-migrations &&
artisan migrate
```

### (optional) Publish Blade views

```bash
artisan vendor:publish --tag=filament-news-feed-views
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
        ]);
}
```

### (optional) configure Page and Resource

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

## About

Built and maintained by [MÜNSMEDIA](https://muensmedia.de).

An independent, unofficial package.

## License

MIT. See [LICENSE](LICENSE).
<div align="center">
# Filament News Feed
**A [MÜNSMEDIA](https://muensmedia.de) project.**

This repo is **not affiliated with, endorsed by, or maintained by Filament.**
</div>

## Preview

### Creation Form
<div align="center">
    <img src="./.git/images/creation-form.png" style="max-width: 80%;" alt=""/>
</div>


### News Feed
<div align="center">
    <img src="./.git/images/news-feed.png" style="max-width: 80%;" alt=""/>
</div>

## Requirements

- PHP v8.3 – v8.6
- Laravel v12 - v13
- [`filament/filament`](https://github.com/filamentphp/filament) v4 - v5

## Installation

### Require the package
```bash
composer require muensmedia/sentry-http-context
```

### Publish and run migration

```bash
artisan vendor:publish --tag=filament-news-feed-migrations &&
artisan migrate
```

### (optional) Publish Blade views

```bash
artisan vendor:publish --tag=filament-news-feed-views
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
        ]);
}
```

### (optional) configure Page and Resource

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

## About

Built and maintained by [MÜNSMEDIA](https://muensmedia.de).

An independent, unofficial package.

## License

MIT. See [LICENSE](LICENSE).
