<?php

/**
 * @file
 * Post update functions for the Droopler profile.
 */

declare(strict_types=1);

use Drupal\Core\StringTranslation\TranslatableMarkup;

/**
 * Enable search_node, which holds the node search page since core 11.4.
 */
function droopler_post_update_enable_search_node(): TranslatableMarkup {
  $module_handler = \Drupal::moduleHandler();
  if (!$module_handler->moduleExists('search') || $module_handler->moduleExists('search_node')) {
    return new TranslatableMarkup('Node search is already set up.');
  }
  \Drupal::service('module_installer')->install(['search_node']);
  return new TranslatableMarkup('Enabled the search_node module.');
}
