<?php

/**
 * @brief catOrder, a plugin for Dotclear 2
 *
 * @package Dotclear
 * @subpackage Plugins
 *
 * @copyright GPL-2.0 https://www.gnu.org/licenses/gpl-2.0.html
 */

declare(strict_types=1);

namespace Dotclear\Plugin\catOrder;

use Dotclear\App;

class FrontendTemplateCode
{
    /**
     * PHP code for tpl:CatOrderEntryNext block
     */
    public static function CatOrderEntryNext(
        int $_dir_,
        bool $_restrict_to_lang_,
        string $_content_HTML,
    ): void {
        if (App::frontend()->context()->posts instanceof \Dotclear\Database\MetaRecord) {
            $adjacent = \Dotclear\Plugin\catOrder\FrontendTemplate::adjacentPost(App::frontend()->context()->posts, $_dir_, $_restrict_to_lang_);
            if ($adjacent instanceof \Dotclear\Database\MetaRecord) :
                App::frontend()->context()->posts = $adjacent;
                unset($adjacent);
                while (App::frontend()->context()->posts->fetch()) : ?>
                    $_content_HTML
                <?php endwhile;
                App::frontend()->context()->posts = null;
            endif;
        }
    }

    /**
     * PHP code for tpl:CatOrderEntryPrevious block
     */
    public static function CatOrderEntryPrevious(
        int $_dir_,
        bool $_restrict_to_lang_,
        string $_content_HTML,
    ): void {
        if (App::frontend()->context()->posts instanceof \Dotclear\Database\MetaRecord) {
            $adjacent = \Dotclear\Plugin\catOrder\FrontendTemplate::adjacentPost(App::frontend()->context()->posts, $_dir_, $_restrict_to_lang_);
            if ($adjacent instanceof \Dotclear\Database\MetaRecord) :
                App::frontend()->context()->posts = $adjacent;
                unset($adjacent);
                while (App::frontend()->context()->posts->fetch()) : ?>
                    $_content_HTML
<?php endwhile;
                App::frontend()->context()->posts = null;
            endif;
        }
    }
}
