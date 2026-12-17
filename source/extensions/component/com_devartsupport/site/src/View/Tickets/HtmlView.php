<?php
/**
 * @package     DevArt Support
 * @subpackage  com_devartsupport
 *
 * @copyright   Copyright (C) 2026 Stathopoulos Kostas - DevArt. All rights reserved.
 * @license     GNU General Public License version 3 or later; see LICENSE.txt
 */

declare(strict_types=1);

namespace Devart\Component\Devartsupport\Site\View\Tickets;

defined('_JEXEC') or die;

use Devart\Component\Devartsupport\Administrator\Helper\RequestInt;
use Devart\Component\Devartsupport\Administrator\Helper\TicketDesk;
use Devart\Component\Devartsupport\Site\Helper\PortalAccess;
use Devart\Component\Devartsupport\Site\Helper\SiteAssets;
use Joomla\CMS\Factory;
use Joomla\CMS\Language\Text;
use Joomla\CMS\MVC\View\HtmlView as BaseHtmlView;
use Joomla\CMS\Pagination\Pagination;

class HtmlView extends BaseHtmlView
{
    /** @var list<object> */
    public array $items = [];

    public int $total = 0;

    public string $search = '';

    public string $status = '';

    public bool $canCreate = false;

    public Pagination $pagination;

    public function display($tpl = null): void
    {
        $user = PortalAccess::requirePortal();
        $this->canCreate = $user->authorise('core.create', 'com_devartsupport');

        $app = Factory::getApplication();
        $previousSearch = (string) $app->getUserState('com_devartsupport.portal.tickets.filter.search', '');
        $previousStatus = (string) $app->getUserState('com_devartsupport.portal.tickets.filter.status', '');

        $searchRaw = $app->getUserStateFromRequest(
            'com_devartsupport.portal.tickets.filter.search',
            'filter_search',
            '',
            'string'
        );
        $statusRaw = $app->getUserStateFromRequest(
            'com_devartsupport.portal.tickets.filter.status',
            'filter_status',
            '',
            'cmd'
        );
        $defaultLimit = (int) $app->get('list_limit', 20);
        $limitRaw = $app->getUserStateFromRequest('global.list.limit', 'limit', $defaultLimit, 'uint');
        $limitstartRaw = $app->getUserStateFromRequest(
            'com_devartsupport.portal.tickets.limitstart',
            'limitstart',
            0,
            'uint'
        );

        // Joomla may return arrays for filter_search[] / limit[] / limitstart[].
        if (is_array($searchRaw)) {
            $searchRaw = '';
            $app->setUserState('com_devartsupport.portal.tickets.filter.search', '');
        }

        if (is_array($statusRaw)) {
            $statusRaw = '';
            $app->setUserState('com_devartsupport.portal.tickets.filter.status', '');
        }

        $this->search = trim((string) $searchRaw);
        $this->status = trim((string) $statusRaw);
        $limit = RequestInt::from($limitRaw, $defaultLimit);
        $limitstart = RequestInt::from($limitstartRaw);

        if (is_array($limitRaw)) {
            $app->setUserState('global.list.limit', $limit);
        }

        if (is_array($limitstartRaw)) {
            $app->setUserState('com_devartsupport.portal.tickets.limitstart', $limitstart);
        }

        if ($this->search !== $previousSearch || $this->status !== $previousStatus) {
            $limitstart = 0;
            $app->setUserState('com_devartsupport.portal.tickets.limitstart', 0);
        }

        $result = TicketDesk::portal()->listForOwner(
            (int) $user->id,
            $this->search,
            $this->status,
            $limit,
            $limitstart
        );
        $this->items = $result['items'];
        $this->total = $result['total'];
        $this->pagination = new Pagination($result['total'], $result['offset'], $result['limit']);

        $this->document->setTitle(Text::_('COM_DEVARTSUPPORT_PORTAL_TICKETS_TITLE'));
        SiteAssets::load();
        parent::display($tpl);
    }
}
