<?php

namespace Dashifen\WP\Plugins\MU\StopAutoUpdates;

use Dashifen\WP\Framework\Handlers\Plugins\AbstractMustUsePluginHandler;

class AutoUpdateStopper extends AbstractMustUsePluginHandler
{
  /**
   * Uses addAction and/or addFilter to attach protected methods of this object
   * to the ecosystem of WordPress action and filter hooks.
   *
   * @return void
   */
  protected function initialization(): void
  {
    add_filter('auto_update_plugin', '__return_false');
    add_filter('auto_update_theme', '__return_false');
  }
}
