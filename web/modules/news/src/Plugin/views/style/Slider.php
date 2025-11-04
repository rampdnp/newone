<?php

declare(strict_types=1);

namespace Drupal\news\Plugin\views\style;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\views\Attribute\ViewsStyle;
use Drupal\views\Plugin\views\style\StylePluginBase;

/**
 * slider style plugin.
 */
#[ViewsStyle(
  id: 'news_slider',
  title: new TranslatableMarkup('slider'),
  help: new TranslatableMarkup('@todo Add help text here.'),
  theme: 'views_style_news_slider',
  display_types: ['normal'],
)]
final class Slider extends StylePluginBase {

  /**
   * {@inheritdoc}
   */
  protected $usesRowPlugin = TRUE;

  /**
   * {@inheritdoc}
   */
  protected $usesRowClass = TRUE;

}
