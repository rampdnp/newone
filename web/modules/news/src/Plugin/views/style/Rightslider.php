<?php

declare(strict_types=1);

namespace Drupal\news\Plugin\views\style;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\views\Attribute\ViewsStyle;
use Drupal\views\Plugin\views\style\StylePluginBase;

/**
 * rightslider style plugin.
 */
#[ViewsStyle(
  id: 'news_rightslider',
  title: new TranslatableMarkup('rightslider'),
  help: new TranslatableMarkup('@todo Add help text here.'),
  theme: 'views_style_news_rightslider',
  display_types: ['normal'],
)]
final class Rightslider extends StylePluginBase {

  /**
   * {@inheritdoc}
   */
  protected $usesRowPlugin = TRUE;

  /**
   * {@inheritdoc}
   */
  protected $usesRowClass = TRUE;

}
