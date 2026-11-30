<?php

declare(strict_types=1);

namespace Drupal\Tests\webflow_migrate\Functional;

use Drupal\Tests\BrowserTestBase;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\RunTestsInSeparateProcesses;

/**
 * Tests the Webflow Migrate settings form.
 */
#[Group('webflow_migrate')]
#[RunTestsInSeparateProcesses]
final class SettingsFormTest extends BrowserTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = ['webflow_migrate'];

  /**
   * {@inheritdoc}
   */
  protected $defaultTheme = 'stark';

  /**
   * Tests access control and saving the form.
   */
  public function testSettingsForm(): void {
    $this->drupalGet('admin/config/services/webflow-migrate');
    $this->assertSession()->statusCodeEquals(403);

    $this->drupalLogin($this->drupalCreateUser(['administer webflow migrate']));
    $this->drupalGet('admin/config/services/webflow-migrate');
    $this->assertSession()->statusCodeEquals(200);
    $this->assertSession()->pageTextContains('No API token found.');

    $this->submitForm(['site_id' => 'not-a-valid-id'], 'Save configuration');
    $this->assertSession()->pageTextContains('The Webflow site ID must be a 24-character hexadecimal string.');

    $site_id = '0123456789abcdef01234567';
    $this->submitForm(['site_id' => $site_id], 'Save configuration');
    $this->assertSession()->pageTextContains('The configuration options have been saved.');
    $this->assertSame($site_id, $this->config('webflow_migrate.settings')->get('site_id'));
  }

}
