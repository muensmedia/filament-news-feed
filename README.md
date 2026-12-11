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

## Features

### News Feed

You can add a dedicated page to Filament that displays all news entries as a list. The first unread entry is expanded by default. A "New!" badge marks entries that the current user has not read yet.

The page itself has a number badge showing the amount of unread news.

<img src="./.github/images/nav.png" alt=""/>

<img src="./.github/images/list.png" alt=""/>

In addition to displaying your news feed as a page and within the navigation area, you may also add a widget to any dashboard that will show a preview of the first unread news entry and link to the news feed. If the user does not have any unread news, the widget will disappear entirely.

<img src="./.github/images/widget.png" alt=""/>

### Creation workflow

The creation of news entries is straight forward and uses default filament components (tables and forms). For each news entry, you may enter a title and content (supports rich text), as well as a news type that controls the icon. You may also give an internal name that is not visible to normal users, to use for internal purposes.

<img src="./.github/images/res-list.png" alt=""/>

<img src="./.github/images/res-form.png" alt=""/>


## Installation

- Require the package
```bash
composer require muensmedia/filament-news-feed
```
- Publish and run migration
```bash
php artisan vendor:publish --tag=filament-news-feed-migrations &&
php artisan migrate
```
- Include the plugin's css in your theme
```css
@import '../../../../vendor/muensmedia/filament-news-feed/resources/css/plugin.css';
```
- *(optional)* Publish Blade views or translations
```bash
php artisan vendor:publish --tag=filament-news-feed-views
php artisan vendor:publish --tag=filament-news-feed-translations
```
- Add traits to User Model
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
- Register Plugin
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
- *(optional)* Configure Page and Resource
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

## Contributions

If you find any issues with this package or have ideas for future developments, please create an issue.
We will also gladly review and accept pull requests to improve this package.

## License

MIT. See [LICENSE](LICENSE).
