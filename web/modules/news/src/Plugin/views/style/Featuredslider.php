<?php

declare(strict_types=1);

namespace Drupal\news\Plugin\views\style;

use Drupal\Core\StringTranslation\TranslatableMarkup;
use Drupal\views\Attribute\ViewsStyle;
use Drupal\views\Plugin\views\style\StylePluginBase;

/**
 * featuredslider style plugin.
 */
#[ViewsStyle(
  id: 'news_featuredslider',
  title: new TranslatableMarkup('featuredslider'),
  help: new TranslatableMarkup('@todo Add help text here.'),
  theme: 'views_style_news_featuredslider',
  display_types: ['normal'],
)]
final class Featuredslider extends StylePluginBase {

  /**
   * {@inheritdoc}
   */
  protected $usesRowPlugin = TRUE;

  /**
   * {@inheritdoc}
   */
  protected $usesRowClass = TRUE;

}
