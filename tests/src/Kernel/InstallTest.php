<?php

declare(strict_types=1);

namespace Drupal\Tests\webflow_migrate\Kernel;

use Drupal\KernelTests\KernelTestBase;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests that the module installs with valid default configuration.
 */
#[Group('webflow_migrate')]
#[RunTestsInSeparateProcesses]
final class InstallTest extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'migrate',
    'migrate_plus',
    'webflow_migrate',
  ];

  /**
   * Tests the default settings are installed and pass schema validation.
   */
  public function testDefaultConfig(): void {
    $this->installConfig(['webflow_migrate']);

    $config = $this->config('webflow_migrate.settings');
    $this->assertSame('', $config->get('site_id'));
    $this->assertSame('https://api.webflow.com/v2', $config->get('api_base_uri'));
    $this->assertSame('private://webflow_migrate', $config->get('snapshot_directory'));
  }

}
