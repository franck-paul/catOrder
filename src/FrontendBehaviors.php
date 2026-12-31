<?php

/**
 * @brief catOrder, a plugin for Dotclear 2
 *
 * @package Dotclear
 * @subpackage Plugins
 *
 * @author Franck Paul and contributors
 *
 * @copyright Franck Paul contact@open-time.net
 * @copyright GPL-2.0 https://www.gnu.org/licenses/gpl-2.0.html
 */

declare(strict_types=1);

namespace Dotclear\Plugin\catOrder;

use ArrayObject;
use Dotclear\App;
use Dotclear\Database\MetaRecord;

class FrontendBehaviors
{
    /**
     * @param      ArrayObject<string, mixed>  $arrayObject  The parameters
     */
    public static function coreBlogBeforeGetPosts(ArrayObject $arrayObject): string
    {
        if (App::url()->isType('category')) {
            $settings = My::settings();
            if ($settings->getBool('active', false)) {
                $cat_id = App::frontend()->context()->categories instanceof MetaRecord ? App::frontend()->context()->categories->intField('cat_id') : 0;
                if ($cat_id > 0) {
                    /**
                     * @var array<int, string> key may be numeric string with old registered values, but array_key_exists() is ok with that
                     */
                    $numbers = is_array($numbers = $settings->get('numbers')) ? $numbers : [];

                    $order  = My::categoryOrder($cat_id);
                    $number = array_key_exists($cat_id, $numbers) && is_numeric($number = $numbers[$cat_id]) ? (int) $number : 0;

                    if ($order !== '') {
                        // Do not sort other entry types
                        if ($arrayObject->offsetExists('post_type') && $arrayObject['post_type'] !== 'post') {
                            return '';
                        }

                        // Do not sort if order not present in parameters
                        if ($arrayObject->offsetExists('order')) {
                            $arrayObject->offsetSet('order', match ($order) {
                                'title-asc', 'title-desc' => My::titleOrder($order === 'title-asc'),
                                'asc'                     => 'post_dt asc',
                                default                   => 'post_dt desc',
                            });
                        }
                    }

                    if ($number > 0) {
                        // Specific number of entry per page set for the category
                        App::frontend()->context()->nb_entry_per_page = $number;
                    }
                }
            }
        }

        return '';
    }
}
