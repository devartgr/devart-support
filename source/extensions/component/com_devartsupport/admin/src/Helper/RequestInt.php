<?php
/**
 * @package     DevArt Support
 * @subpackage  com_devartsupport
 *
 * @copyright   Copyright (C) 2026 Stathopoulos Kostas - DevArt. All rights reserved.
 * @license     GNU General Public License version 3 or later; see LICENSE.txt
 */

declare(strict_types=1);

namespace Devart\Component\Devartsupport\Administrator\Helper;

defined('_JEXEC') or die;

use Joomla\Input\Input;

/**
 * Reads request values that must remain scalar integers.
 *
 * Joomla InputFilter recurses into arrays, so getInt('id') can return an array
 * for id[]=1 and break typed service calls.
 */
final class RequestInt
{
    public static function get(Input $input, string $name, int $default = 0): int
    {
        $raw = $input->get($name, null);

        return self::from($raw, $default);
    }

    public static function from(mixed $raw, int $default = 0): int
    {
        if ($raw === null || is_array($raw)) {
            return $default;
        }

        return (int) $raw;
    }
}
