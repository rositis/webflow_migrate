<?php

declare(strict_types=1);

namespace Drupal\webflow_migrate\Form;

use Drupal\Core\Form\ConfigFormBase;
use Drupal\Core\Form\FormStateInterface;
use Drupal\Core\Form\RedundantEditableConfigNamesTrait;
use Drupal\Core\Site\Settings;

/**
 * Configures the connection to a Webflow site.
 *
 * The Webflow API token is a secret, so it is never stored in configuration
 * (which can be exported and committed). It is read from settings.php instead.
 */
final class SettingsForm extends ConfigFormBase {

  use RedundantEditableConfigNamesTrait;

  /**
   * The settings.php key that holds the Webflow API token.
   */
  public const TOKEN_SETTING = 'webflow_migrate_api_token';

  /**
   * {@inheritdoc}
   */
  public function getFormId(): string {
    return 'webflow_migrate_settings';
  }

  /**
   * {@inheritdoc}
   */
  public function buildForm(array $form, FormStateInterface $form_state): array {
    $has_token = !empty(Settings::get(self::TOKEN_SETTING));

    $form['token_status'] = [
      '#type' => 'item',
      '#title' => $this->t('API token'),
      '#markup' => $has_token
        ? $this->t('An API token is configured in settings.php.')
        : $this->t('No API token found. Add <code>@code</code> to settings.php (or settings.local.php).', [
          '@code' => sprintf("\$settings['%s'] = 'YOUR_TOKEN';", self::TOKEN_SETTING),
        ]),
    ];

    $form['site_id'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Webflow site ID'),
      '#description' => $this->t('The 24-character ID of the Webflow site to migrate.'),
      '#config_target' => 'webflow_migrate.settings:site_id',
      '#maxlength' => 24,
    ];

    $form['advanced'] = [
      '#type' => 'details',
      '#title' => $this->t('Advanced'),
    ];

    $form['advanced']['api_base_uri'] = [
      '#type' => 'url',
      '#title' => $this->t('Webflow API base URI'),
      '#config_target' => 'webflow_migrate.settings:api_base_uri',
      '#required' => TRUE,
    ];

    $form['advanced']['snapshot_directory'] = [
      '#type' => 'textfield',
      '#title' => $this->t('Snapshot directory'),
      '#description' => $this->t('Stream wrapper path where JSON snapshots and downloaded assets are stored. A private directory is recommended.'),
      '#config_target' => 'webflow_migrate.settings:snapshot_directory',
      '#required' => TRUE,
    ];

    return parent::buildForm($form, $form_state);
  }

}
