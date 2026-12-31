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

if (isset($this) && is_object($this) && method_exists($this, 'registerModule') && isset($this->id) && is_string($this->id)) {
    $this->registerModule(
        'Ordering category entries',
        'Set category entries order',
        'Franck Paul',
        '7.3',
        [
            'date'        => '2026-12-31T12:17:45+0100',
            'requires'    => [
                ['core', '2.39'],
                ['TemplateHelper'],
            ],
            'permissions' => '',
            'type'        => 'plugin',
            'settings'    => [],

            'details'    => 'https://open-time.net/?q=catOrder',
            'support'    => 'https://github.com/franck-paul/catOrder',
            'repository' => 'https://raw.githubusercontent.com/franck-paul/catOrder/main/dcstore.xml',
            'license'    => 'gpl2',
        ]
    );
}
