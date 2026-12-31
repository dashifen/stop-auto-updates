<?php
/**
 * Plugin Name: Stop Auto Updates
 * Description: A must-use plugin that prevents auto updates.
 * Author URI: mailto:dashifen@dashifen.com
 * Author: David Dashifen Kees
 * Version: 3.0.0
 */

namespace Dashifen\WP\Plugins\MU;

use Dashifen\WP\Framework\Handlers\HandlerException;
use Dashifen\WP\Plugins\MU\StopAutoUpdates\AutoUpdateStopper;

use function Dashifen\WP\Framework\getPluginFilename;

(function() {
  try {
    new AutoUpdateStopper(getPluginFilename(__FILE__))->initialize();
  } catch (HandlerException $e) {
    AutoUpdateStopper::catcher($e);
  }
})();


