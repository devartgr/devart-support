<?php
/**
 * @package     DevArt Support
 * @subpackage  com_devartsupport
 *
 * @copyright   Copyright (C) 2026 Stathopoulos Kostas - DevArt. All rights reserved.
 * @license     GNU General Public License version 3 or later; see LICENSE.txt
 */

declare(strict_types=1);

namespace Devart\Component\Devartsupport\Site\Helper;

defined('_JEXEC') or die;

use Devart\Component\Devartsupport\Administrator\Helper\RequestInt;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Router\Route;
use Joomla\CMS\Uri\Uri;
use Joomla\CMS\User\User;

final class PortalAccess
{
    public static function requireLogin(): User
    {
        $app = Factory::getApplication();
        $user = $app->getIdentity();

        if ($user === null || (int) $user->id < 1 || $user->guest) {
            // Joomla 6 Uri::isInternal() accepts relative returns only when they
            // start with index.php — SEF paths like /tickets are rejected and
            // must not be used as the post-login return target.
            $return = self::portalReturnUrl();

            $loginData           = $app->getUserState('users.login.form.data', []);
            $loginData['return'] = $return;
            $app->setUserState('users.login.form.data', $loginData);

            // Append return after Route::_ — SEF building can drop query params
            // that are not part of the com_users login view signature.
            $loginUrl = Route::_('index.php?option=com_users&view=login', false);
            $loginUrl .= (str_contains($loginUrl, '?') ? '&' : '?')
                . 'return=' . rawurlencode(base64_encode($return));

            // Do not enqueue a notice here: Joomla keeps the message queue across
            // login and it would still show on the portal after a successful sign-in.
            $app->redirect($loginUrl);
        }

        return $user;
    }

    /**
     * Any portal screen: login plus create or edit ACL (narrow groups via Joomla ACL).
     */
    public static function requirePortal(): User
    {
        $user = self::requireLogin();

        if (
            !$user->authorise('core.create', 'com_devartsupport')
            && !$user->authorise('core.edit', 'com_devartsupport')
        ) {
            throw new \RuntimeException(Text::_('JERROR_ALERTNOAUTHOR'), 403);
        }

        return $user;
    }

    public static function requirePermission(string $action): User
    {
        $user = self::requireLogin();

        if (!$user->authorise($action, 'com_devartsupport')) {
            throw new \RuntimeException(Text::_('JERROR_ALERTNOAUTHOR'), 403);
        }

        return $user;
    }

    /**
     * Build an index.php return URL that keeps view / id / Itemid and passes
     * Joomla's isInternal() check after SEF portal requests.
     */
    private static function portalReturnUrl(): string
    {
        $app    = Factory::getApplication();
        $input  = $app->getInput();
        $view   = $input->getCmd('view', 'tickets');
        $layout = $input->getCmd('layout', '');
        $id     = RequestInt::get($input, 'id');
        $itemId = PortalRoute::itemId();

        if ($view === '') {
            $view = 'tickets';
        }

        // Tickets list: Itemid alone keeps SEF clean (no leftover ?view=tickets)
        // and is accepted by Joomla login as an internal return.
        if ($view === 'tickets' && $layout === '' && $id < 1 && $itemId > 0) {
            return 'index.php?Itemid=' . $itemId;
        }

        $return = 'index.php?option=com_devartsupport&view=' . $view;

        if ($layout !== '') {
            $return .= '&layout=' . $layout;
        }

        if ($id > 0) {
            $return .= '&id=' . $id;
        }

        if ($itemId > 0) {
            $return .= '&Itemid=' . $itemId;
        }

        if (!Uri::isInternal($return)) {
            return $itemId > 0
                ? 'index.php?Itemid=' . $itemId
                : 'index.php?option=com_devartsupport&view=tickets';
        }

        return $return;
    }
}
