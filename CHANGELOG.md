# Changelog

All notable changes to this project will be documented in this file.

## [0.3.0] - 2026-12-26

### 🐛 Bug Fixes

- *(shop)* Cast the product id to an integer

### 💼 Other

- *(shop)* Declare dependencies and the library type
- *(shop)* Declare the packages Shop uses directly
- *(shop)* Declare spatie/laravel-permission, which the seeders import (bootstrap Task 2, follow-up)
- Require the new majors of the Laraplate modules

### 🚜 Refactor

- [**breaking**] Move the module namespace to Laraplate\Shop

### 📚 Documentation

- *(shop)* Drop the module installer instructions
- *(shop)* Document installing into an application
- *(shop)* Name the modules the install enables with the Shop (bootstrap Task 18, follow-up G)
- Say the install enables the module in the modules table too (bootstrap global review, DOCS-I7)

## [0.2.2] - 2026-12-14

### ⚙️ Miscellaneous Tasks

- *(shop)* Declare the return type of the product attribute setter

## [0.2.1] - 2026-12-10

### 🐛 Bug Fixes

- *(shop)* Flush memoized item labels before each job and escape company search wildcards

### ⚡ Performance

- *(shop)* Searched company select and memoized composition item labels

### 🧪 Testing

- *(shop)* A product save indexes its content once
- *(shop)* Cover create and aborted saves for the content index
- *(shop)* Create indexing does not depend on scout after_commit

## [0.2.0] - 2026-12-03

### 🚀 Features

- *(db2)* Db2 arms in Shop

### 🐛 Bug Fixes

- *(migrations)* Wrap both columns of the product id check

### 📚 Documentation

- *(db2)* Describe the Db2 for i support and its limits

### 🧪 Testing

- *(db2)* Tag the Db2 group
- *(shop)* Read the item select options off the component, not the markup
- *(migrations)* Read the wrapped product id check and its Db2 branch

## [0.1.3] - 2026-12-01

### 🚀 Features

- *(database)* Guard product id equal to content id on Oracle

## [0.1.2] - 2026-11-25

### 🐛 Bug Fixes

- *(shop)* Read a product's content attributes through its merged content

## [0.1.1] - 2026-11-25

### 🐛 Bug Fixes

- *(phpstan)* Type the product's identity checks

### 📚 Documentation

- *(shop)* The validity window works on Typesense too
- *(models)* Every model declares its columns as @property tags
- *(models)* Declare the json and array columns too

### 🧪 Testing

- *(shop)* Read the product preset through a whole presettable row

## [0.1.0] - 2026-11-18

### 🚀 Features

- *(shop)* Shop table + product-kind enums and product content entity seed
- *(shop)* Product anchor extending a CMS content via the seam
- *(shop)* Product variants
- *(shop)* Variant-to-item composition pivot
- *(shop)* Cascade product soft-delete to variants and items, guard variant-item restore
- *(shop)* Mark the variants and variant items for related-record authorization
- *(products)* Serialize the merged content at the root of the product
- *(products)* Mount the content attributes for CRUD filters
- *(shop)* Product write actions and backing-content resolver
- *(shop)* Product resource with a create wizard
- *(shop)* Product edit, table and permissions
- *(shop)* A product shares the primary key of its content
- *(shop)* Products in the Core extension registry, with company and publication indexed
- *(shop)* Presets of the product entity refuse a field named like a product column
- *(shop)* The public sees online products only

### 🐛 Bug Fixes

- *(shop)* Persist merged translatable content fields through the product root
- *(shop)* Demote sibling default variants only after a successful save
- *(shop)* Guard default-variant demotion on dirty state, not wasRecentlyCreated
- *(shop)* Resolve variant-item soft-delete semantics and cover composition integrity
- *(shop)* Refuse restoring a catalog child under a trashed parent; document the soft-delete lifecycle
- *(module)* Update priority to 30 for improved module ranking
- *(shop)* Harden product update action and widen the content-write allowlist
- *(shop)* Stop the product wizard from creating phantom variants; phpstan-clean the resource
- *(shop)* Resolve discontinued-item edit block and route the table edit through the page
- *(shop)* Surface model write refusals on the create wizard, share the remap
- *(shop)* Cast company_id to integer, as its extension mapping declares

### 🚜 Refactor

- ShopServiceProvider extends Core's ModuleServiceProvider
- *(shop)* Type the seeder's body-field lookup for static analysis

### 📚 Documentation

- *(shop)* Document the catalog foundation
- *(shop)* Correct catalog MODULE.md inaccuracies
- Verbatim AGPL-3.0 licence text, copyright in the README
- Point the links to the getlaraplate organization
- Fix a typo in the work in progress notice
- Use the Laraplate brand logo in the README
- *(shop)* Document the product admin write-surface
- Require Laravel 13
- *(shop)* What is_published_in_shop gates
- *(shop)* Extended entity search and list

### 🧪 Testing

- *(shop)* Cover field reuse and class resolution; harden the catalog seeder
- *(shop)* Variant items hydrate with the variant's select
- *(products)* Filter products and variants by the title of their extended content
- *(products)* The overlay reaches the product relation of a variant
- *(products)* Variant detail carries the composition rows with their ERP item

### ⚙️ Miscellaneous Tasks

- Align module config and composer.json with the other modules
- Update module description for clarity and accuracy
- Align module files and configuration with the other modules
- Update README with PHP version badge and adjust logo size
- *(shop)* Module priority 20, second tier after CMS, ERP and SAO
- *(shop)* Final catalog-foundation polish (overrides, content_id rule, cascade test, doc caveats)
- *(shop)* Remove the unused nwidart module scaffold
- *(shop)* Phpstan-clean factory/model typing and refresh module docs
- *(shop)* Module colour bright-magenta (was shared with AI)
- Point repository links to the getlaraplate organization
- Rename the Composer package to the getlaraplate vendor
- Align the package description with the repository description
- Align the module description with the repository description
- Call the organization CLA workflow
- Rename the repository and package from laraplate-<module> to lara<module>
- *(seeders)* Report each seeding step with one summary line
- Drop the license-compliance-checker repository
- *(deps)* Require Laravel 13

<!-- generated by git-cliff -->
