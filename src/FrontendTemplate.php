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

use ArrayObject;
use Dotclear\App;
use Dotclear\Database\MetaRecord;
use Dotclear\Database\Statement\SelectStatement;
use Dotclear\Plugin\TemplateHelper\Code;

class FrontendTemplate
{
    /**
     * @param      array<string, mixed>|ArrayObject<string, mixed>  $attr      The attribute
     * @param      string                                            $content   The content
     */
    public static function CatOrderEntryNext(array|ArrayObject $attr, string $content): string
    {
        return Code::getPHPTemplateBlockCode(
            FrontendTemplateCode::CatOrderEntryNext(...),
            [
                1,
                !empty($attr['restrict_to_lang']),
            ],
            $content,
            $attr,
        );
    }

    /**
     * @param      array<string, mixed>|ArrayObject<string, mixed>  $attr      The attribute
     * @param      string                                            $content   The content
     */
    public static function CatOrderEntryPrevious(array|ArrayObject $attr, string $content): string
    {
        return Code::getPHPTemplateBlockCode(
            FrontendTemplateCode::CatOrderEntryPrevious(...),
            [
                -1,
                !empty($attr['restrict_to_lang']),
            ],
            $content,
            $attr,
        );
    }

    public static function adjacentPost(MetaRecord $post, int $dir, bool $restrict_to_lang): ?MetaRecord
    {
        $cat_id = $post->intField('cat_id');
        $order  = My::categoryOrder($cat_id);
        if ($post->strField('post_type') !== 'post' || !in_array($order, ['title-asc', 'title-desc'], true)) {
            return App::blog()->getNextPost($post, $dir, true, $restrict_to_lang);
        }

        $ascending = $dir > 0 ? $order === 'title-asc' : $order === 'title-desc';
        $sign      = $ascending ? '>' : '<';
        $sql       = new SelectStatement();
        $field     = App::db()->con()->lexFields('post_title');
        $title     = App::db()->con()->lexFields($sql->quote($post->strField('post_title')));

        $sql->and($sql->orGroup([
            $field . ' ' . $sign . ' ' . $title,
            $sql->andGroup([
                $field . ' = ' . $title,
                'P.post_id ' . $sign . ' ' . $post->intField('post_id'),
            ]),
        ]));
        $sql->order(My::titleOrder($ascending));

        if ($restrict_to_lang) {
            $lang = $post->strField('post_lang');
            $sql->and($lang === '' ? 'P.post_lang IS NULL' : 'P.post_lang = ' . $sql->quote($lang));
        }

        $rs = App::blog()->getPosts(['cat_id' => $cat_id, 'post_type' => 'post', 'limit' => 1], false, $sql);

        return $rs->isEmpty() ? null : $rs;
    }
}
