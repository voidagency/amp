<?php

namespace Drupal\Tests\amp\Kernel;

use Drupal\amp\Asset\AmpCssCollectionRenderer;
use Drupal\amp\Form\AmpSettingsForm;
use Drupal\amp\Render\AmpHtmlResponseAttachmentsProcessor;
use Drupal\Core\Form\FormState;
use Drupal\KernelTests\KernelTestBase;

/**
 * Builds the services and the form that AMP decorates or extends from core.
 *
 * Their parent constructors changed between Drupal 10 and 11: a wrong call
 * breaks every HTML page as soon as the module is enabled.
 *
 * @group amp
 */
class AmpServicesTest extends KernelTestBase {

  /**
   * {@inheritdoc}
   */
  protected static $modules = [
    'system',
    'user',
    'field',
    'file',
    'image',
    'text',
    'filter',
    'node',
    'token',
    'metatag',
    'schema_metatag',
    'amp',
  ];

  /**
   * {@inheritdoc}
   */
  protected function setUp(): void {
    parent::setUp();
    $this->installConfig(['system', 'amp']);
  }

  /**
   * The CSS collection renderer decorator renders through its parent.
   */
  public function testCssCollectionRenderer(): void {
    $renderer = $this->container->get('asset.css.collection_renderer');
    $this->assertInstanceOf(AmpCssCollectionRenderer::class, $renderer);

    // Not an AMP route: the parent rendering is returned as is, which reads
    // the asset query string set by the parent constructor.
    $elements = $renderer->render([
      'https://fonts.googleapis.com/css?family=Roboto' => [
        'type' => 'external',
        'data' => 'https://fonts.googleapis.com/css?family=Roboto',
        'media' => 'all',
        'preprocess' => FALSE,
        'browsers' => [],
      ],
    ]);
    $this->assertCount(1, $elements);
    $this->assertSame('https://fonts.googleapis.com/css?family=Roboto', $elements[0]['#attributes']['href']);
  }

  /**
   * The HTML response attachments processor decorator is built.
   */
  public function testHtmlResponseAttachmentsProcessor(): void {
    $processor = $this->container->get('html_response.attachments_processor');
    $this->assertInstanceOf(AmpHtmlResponseAttachmentsProcessor::class, $processor);
  }

  /**
   * The settings form is built.
   */
  public function testSettingsForm(): void {
    $form_object = AmpSettingsForm::create($this->container);
    $form = $form_object->buildForm([], new FormState());
    $this->assertNotEmpty($form);
  }

}
