# DevArt Support

Professional ticket desk for Joomla 6 with a registered-user site portal and an administrator staff desk. Built for large sites, high traffic, Cloudflare-backed production environments, and simple day-to-day support work.

![Joomla](https://img.shields.io/badge/Joomla-6.x-blue)
![PHP](https://img.shields.io/badge/PHP-8.3%2B-green)
![Release](https://img.shields.io/badge/Version-1.0.2-orange)
![License](https://img.shields.io/badge/License-GPL--3.0--or--later-red)

---

## Overview

DevArt Support is a modern Joomla 6 ticket desk for managing support conversations between registered site users and staff.

The product is intentionally simpler than full helpdesk suites: users open and reply on the **site portal**; staff manage and reply only in the **administrator**. Ticket data is private. Login, ACL, and ownership are enforced before any frontend ticket content is served.

DevArt Support supports:

- Registered-user portal (own tickets: list, create, view, reply, priority, close/reopen)
- Administrator staff desk (tickets, categories, trash, Tools hubs)
- Private attachments (admin + portal) with configurable types and optional retention
- Staff and requester email notifications (Immediate or Queued delivery)
- Needs-reply list badge and load-older message threads
- Privacy, Action Log, and scheduled attachment-purge plugins
- Fifteen packaged locales

Guest tickets, assignment, frontend modules, and live chat are out of scope for this product line.

---

## Version 1.0.2

DevArt Support 1.0.2 is a small audit hardening update after 1.0.1 for Joomla 6 / PHP 8.3+. Packaged plugins stay disabled across updates when an administrator turned them off, malformed portal array parameters no longer cause HTTP 500, and portal login return after SEF works without a sticky “please log in” notice.

### Version 1.0.2 Highlights

- Privacy, Action Log, and task plugins enable on fresh install only
- Portal scalar hardening for `id[]`, attachment ids, message limit, and list filters
- Portal login return keeps SEF menu Itemid after Joomla 6 `isInternal` check
- No sticky “please log in” notice after a successful portal sign-in
- Safe update from 1.0.1

See `CHANGELOG.md` for the full public changelog.

## Version 1.0.1

DevArt Support 1.0.1 is a small update after 1.0.0 for Joomla 6 / PHP 8.3+. It ships GPL-3.0 license text with the package and adds administrator dashboard hubs for GitHub, JED, and Demo.

### Version 1.0.1 Highlights

- Dashboard hubs: GitHub, JED and Demo (open in a new tab)
- Short note inviting JED ratings and a GitHub star
- Full GPL-3.0 license text in the package and every inner extension ZIP
- Safe update from 1.0.0

---

## Version 1.0.0

DevArt Support 1.0.0 is the first public release for Joomla 6 / PHP 8.3+. It delivers the full registered portal and staff desk, private attachments, notifications, and production hardening (atomic ticket version lock, safer ZIP handling, installer column ensure, mail queue, Cloudflare-oriented ops notes).

### Version 1.0.0 Highlights

- Registered portal + administrator staff desk; statuses `open` / `closed` only
- Private attachments with configurable types, folder name, and optional Scheduler purge
- Email: Immediate (default) or Queued via Scheduler; portal-only author-copy
- Atomic admin saves via integer `version` lock; portal concurrency-safe reopen
- ZIP uploads: host MIME tolerance + local-header magic check; safer portal Close confirm
- Privacy / Action Log / task plugins; 15 locales; GitHub update server

See `CHANGELOG.md` for the full public changelog.

---

## Requirements

- Joomla 6.0+
- PHP 8.3+
- Modern MariaDB/MySQL

No Joomla 3/4/5 compatibility. No PHP 7.x or PHP 8.0–8.2 compatibility.

---

## Package Contents

The installable package includes:

- `com_devartsupport` — administrator staff desk and site portal
- `plg_privacy_devartsupport` — Joomla Privacy export/remove
- `plg_actionlog_devartsupport` — Joomla Action Log for ticket mutations
- `plg_task_devartsupport` — scheduled purge of expired private attachments (and mail outbox when Queued)

Always install or update using the full `pkg_devartsupport` package.

Do not install a standalone component ZIP on a clean website.

---

## Site Portal

Registered users (menu Access Level + component ACL) can:

- List and open their own tickets
- Create tickets and replies
- Set priority
- Close or reopen their tickets (Close asks for confirmation)
- Upload and download private attachments when enabled in Options

Guests are redirected to login. Staff do not manage tickets from the frontend.

---

## Administrator Staff Desk

Staff manage tickets only in the administrator:

- Ticket list with needs-reply badge, categories, priorities, trash
- Reply with private attachments
- Tools submenu: Email Settings and Options
- Bulk status and priority actions

---

## Attachments

- Stored outside the web root under a configurable private folder name
- Allowed types are a subset of a safe catalog (including ZIP/RAR with content checks)
- Downloads require authenticated POST + CSRF; `nosniff` and no-store oriented headers
- Optional retention with Scheduler purge (default off)

---

## Email Notifications

- Immediate delivery (default) or Queued via Scheduler task `devartsupport.send_mail`
- Staff notifications for new tickets, replies, and status changes
- Optional requester notifications
- Portal-only author-copy on user replies
- Test mail always sends immediately

---

## Languages

Administrator, site, package, and Action Log language packs:

- English (`en-GB`) — source of truth
- Greek (`el-GR`) — curated
- French, German, Spanish, Italian, Brazilian Portuguese
- Czech, Dutch, Polish, Russian, Ukrainian, Japanese, Turkish, Chinese Simplified

Language keys and format specifiers are never translated.

---

## Cloudflare / Cache

Ticket content is private. Portal and authenticated responses are intended to stay out of shared full-page cache. See `docs/operations.md` for update and Cloudflare operator notes. After ACL or notification changes behind edge cache, purge as needed.

---

## Install / Update

1. Install or update `pkg_devartsupport_v1.0.2.zip` via Joomla Installer (or Joomla Update when advertised).
2. Confirm Components → DevArt Support works in administrator and that a Registered portal menu item exists.
3. Review Options (attachments, portal rate limits) and Email Settings (Immediate vs Queued).

### Package

- Package: `pkg_devartsupport`
- Version: `1.0.2`
- SHA-256: `9d22a95394f3c9351fbbbe897cbeecca1b929fd736b172f4480660f522ffa4e9`
- File: `pkg_devartsupport_v1.0.2.zip`

---

## Links

- Releases: https://github.com/devartgr/devart-support/releases
- Update stream: https://raw.githubusercontent.com/devartgr/devart-support/main/update.xml
- Changelog: https://raw.githubusercontent.com/devartgr/devart-support/main/changelog.xml
- Site: https://devart.gr

---

## License

GNU General Public License version 3 or later.

> DevArt is not affiliated with or endorsed by the Joomla! Project or Open Source Matters, Inc.
> Joomla! is a registered trademark of Open Source Matters, Inc.
