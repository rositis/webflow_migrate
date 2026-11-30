<?php

declare(strict_types=1);

namespace Drupal\webflow_migrate\Hook;

use Drupal\Core\Hook\Attribute\Hook;
use Drupal\Core\Routing\RouteMatchInterface;
use Drupal\Core\StringTranslation\StringTranslationTrait;
use Drupal\Core\Url;

/**
 * Hook implementations for the Webflow Migrate module.
 */
final class WebflowMigrateHooks {

  use StringTranslationTrait;

  /**
   * Implements hook_help().
   */
  #[Hook('help')]
  public function help(string $route_name, RouteMatchInterface $route_match): ?string {
    if ($route_name !== 'help.page.webflow_migrate') {
      return NULL;
    }

    $output = '<h2>' . $this->t('About') . '</h2>';
    $output .= '<p>' . $this->t('Webflow Migrate moves a Webflow site into Drupal. It inventories Webflow Collections, fields, pages, and assets; recommends Drupal content types, fields, media, and taxonomy; and generates Migrate API definitions to import the content.') . '</p>';
    $output .= '<p>' . $this->t('Start on the <a href=":url">settings page</a> by connecting your Webflow site.', [
      ':url' => Url::fromRoute('webflow_migrate.settings')->toString(),
    ]) . '</p>';
    return $output;
  }

}
