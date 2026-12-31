<?php

/**
 * @brief catOrder, a plugin for Dotclear 2
 *
 * @package Dotclear
 * @subpackage Plugins
 *
 * @author Jean-Christian Denis, Franck Paul and contributors
 *
 * @copyright Jean-Christian Denis, Franck Paul
 * @copyright GPL-2.0 https://www.gnu.org/licenses/gpl-2.0.html
 */

declare(strict_types=1);

namespace Dotclear\Plugin\catOrder;

use Dotclear\App;
use Dotclear\Module\MyPlugin;

/**
 * Plugin definitions
 */
class My extends MyPlugin
{
    public static function categoryOrder(int $cat_id): string
    {
        $orders = self::settings()->get('orders');

        return is_array($orders) && is_string($orders[$cat_id] ?? null) ? $orders[$cat_id] : '';
    }

    // Use the same tie-breaker for the category list and the entry links.
    public static function titleOrder(bool $ascending): string
    {
        $direction = $ascending ? 'asc' : 'desc';

        return App::db()->con()->lexFields('post_title') . ' ' . $direction . ', P.post_id ' . $direction;
    }
}
