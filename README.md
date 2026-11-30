# Webflow Migrate

Webflow Migrate moves a Webflow site into Drupal. It reads the site through
the Webflow Data API, recommends a matching Drupal content model, and generates
Migrate API definitions that import content, media, relationships, and URL
aliases.

For a full description of the module, visit the
[project page](https://github.com/rositis/webflow_migrate).

Submit bug reports and feature suggestions, or track changes in the
[issue queue](https://github.com/rositis/webflow_migrate/issues).


## Table of contents

- Requirements
- Installation
- Configuration
- Migration workflow
- Development
- Maintainers


## Requirements

This module requires Drupal 11.2 or later (Drupal 12 is supported) and the
following modules:

- Migrate (Drupal core)
- [Migrate Plus](https://www.drupal.org/project/migrate_plus)

[Migrate Tools](https://www.drupal.org/project/migrate_tools) is recommended
for running and rolling back migrations with Drush.


## Installation

Install as you would normally install a contributed Drupal module. For further
information, see
[Installing Drupal Modules](https://www.drupal.org/docs/extending-drupal/installing-drupal-modules).

```
composer require drupal/webflow_migrate
drush en webflow_migrate
```


## Configuration

1. Create a Webflow API token with read access to CMS, pages, assets, and
   sites.
2. Add the token to `settings.php` (or `settings.local.php`). It is
   deliberately kept out of exportable configuration:

   ```php
   $settings['webflow_migrate_api_token'] = 'YOUR_TOKEN';
   ```

3. Go to *Administration » Configuration » Web services » Webflow Migrate*
   (`/admin/config/services/webflow-migrate`) and enter the Webflow site ID.
4. Grant the *Administer Webflow Migrate* permission only to trusted roles.


## Migration workflow

The module is under active development. The planned workflow is:

1. **Connect to Webflow** – authenticate with the site's API token.
2. **Discover source architecture** – inventory Collections, fields,
   references, pages, and assets.
3. **Generate mapping recommendations** – propose Drupal content types,
   fields, media types, and taxonomy.
4. **Extract and normalize** – write local JSON snapshots and download all
   media.
5. **Generate migration definitions** – produce Migrate API YAML and
   dependency mappings.
6. **Execute the migration** – import entities, media, relationships, and URL
   aliases.
7. **Validate and report** – compare entity counts, URLs, links, and missing
   assets.


## Development

Code follows the Drupal coding standards. From a Drupal project that includes
this module:

```
vendor/bin/phpcs -p web/modules/custom/webflow_migrate
vendor/bin/phpstan analyse \
  -c web/modules/custom/webflow_migrate/phpstan.neon.dist \
  web/modules/custom/webflow_migrate
vendor/bin/phpunit -c web/core web/modules/custom/webflow_migrate
```


## Maintainers

- [rositis](https://github.com/rositis)
