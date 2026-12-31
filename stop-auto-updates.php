<?php
/**
 * Plugin Name: Stop Auto Updates
 * Description: A must-use plugin that prevents auto updates.
 * Author URI: mailto:dashifen@dashifen.com
 * Author: David Dashifen Kees
 * Version: 3.0.0
 */

namespace Dashifen\WP\Plugins\MU;

use Dashifen\WP\Plugins\MU\StopAutoUpdates\AutoUpdateStopper;

new AutoUpdateStopper()->initialize();
