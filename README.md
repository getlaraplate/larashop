<p>&nbsp;</p>
<p align="center">
	<a href="https://github.com/getlaraplate" target="_blank">
		<img src="https://raw.githubusercontent.com/getlaraplate/brand/main/logos/blueprint/shop.svg" width="160" alt="LaraShop" />
    </a>
</p>
<p>&nbsp;</p>
<p align="center">
    <img src="https://img.shields.io/badge/Laravel-13.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 13">
    <img src="https://img.shields.io/badge/PHP-8.5+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.2+">
    <img src="https://img.shields.io/badge/License-GNU_AGPL_v3-green?style=for-the-badge" alt="GNU AGPL v3 License">
</p>
<p>&nbsp;</p>

# Laraplate E-Shop Module

> ⚠️ **Caution**: This package is a **work in progress**. **Don't use this in production or use at your own risk**—no guarantees are provided... or better yet, collaborate with me to create the definitive Laravel boilerplate; that's the right place to introduce your ideas. Let me know your ideas...

## Table of Contents

-   [Description](#description)
-   [Installation](#installation)
-   [Configuration](#configuration)
-   [Current Status](#current-status)
-   [Roadmap](#roadmap)
-   [Scripts](#scripts)
-   [Contributing](#contributing)
-   [License](#license)

## Description

The Shop Module provides the online sales channel for Laraplate.
It orchestrates CMS content, ERP items and SAO support into a storefront.

The catalog foundation ships: a `Product` that extends a CMS `Content` through the content-extension seam (with a transparent content merge), `ProductVariant`s, and a `VariantItem` composition from ERP items. Storefront browsing, cart, checkout, payments, digital fulfilment and reviews are not built yet and arrive in later plans.

## Installation

The module is the Composer package `getlaraplate/larashop`. It requires `getlaraplate/laracore`, `getlaraplate/laracms`, `getlaraplate/laraerp` and `getlaraplate/larasao`, and through the ERP `getlaraplate/laracrm`, which Composer installs with it. In a Laravel 13 application that requires Core, install it through Core's installer:

```bash
php artisan laraplate:install --modules=shop
```

The command runs `composer require getlaraplate/larashop` after a yes (without interaction, naming the module is the consent), enables the module and the modules it requires in `modules_statuses.json` and, once it exists, in the `modules` table, and runs the migrations after a yes or under `--migrate`. When you require the package yourself, `php artisan laraplate:install` preselects it in its module prompt; without interaction, name it in `--modules`. The command enables Core, CMS, ERP, SAO and CRM with it.

Before the first `composer require`, read Core's installation guide, `docs/INSTALLING_LARAPLATE.md` in `getlaraplate/laracore`: the two Composer plugins to allow or deny, the global helper functions, and the configuration the command leaves to the application.

In the `laraplate` development host the module is a submodule under `Modules/`; that repository is not an install path.

## Configuration

The module configuration is automatically mapped as `shop.*` when the module is active.
Configuration file: `Modules/Shop/config/config.php`.

> The module defines no environment variables yet. They will be added as domain features are introduced.

## Current Status

-   Module metadata (`module.json`) configured with provider registration; requires Core, CMS, ERP, SAO
-   Service providers extend Core's `ModuleServiceProvider` (`ShopServiceProvider`, `RouteServiceProvider`, `EventServiceProvider`)
-   Catalog foundation shipped: `Product` (content-extension seam consumer with transparent merge), `ProductVariant` (single default per product), `VariantItem` composition from ERP items, `ProductKind`, and the Shop-owned product content-entity seed
-   Independent git repository registered as the `Modules/Shop` submodule
-   Enabled with `php artisan module:enable Shop` or the backoffice, which set the `modules` table once it exists (`modules_statuses.json` before); no HTTP surface yet (the generic scaffold controller was removed)

## Roadmap

Planned next steps for Shop domain design and implementation:

-   Catalog exposure of ERP items enriched with CMS content
-   Cart and checkout workflows
-   Order handoff to ERP sales orders
-   Customer support integration through SAO

## Scripts

```bash
# Local formatting (dirty files only from project root)
vendor/bin/pint --dirty
```

## Contributing

If you want to contribute to this project, follow these steps:

1. Fork the repository.
2. Create a new branch for your feature or correction.
3. Send a pull request.

## License

Shop Module is open-sourced software licensed under the [GNU AGPL v3](https://www.gnu.org/licenses/agpl-3.0.html).

Copyright (c) 2025 Marco P. The full licence text is in [LICENSE](LICENSE).
