# Project
DevArt Support — Joomla 6 ticket desk with registered-user site portal and administrator staff desk.

# Current Version
`1.0.2`

# Package
`pkg_devartsupport`

# Extension Inventory
- `com_devartsupport`
- `plg_privacy_devartsupport`
- `plg_actionlog_devartsupport`
- `plg_task_devartsupport`

# Repository Status
Registered-user site portal and administrator staff desk are in place: tickets, categories, trash, Frontend Options (including portal rate limits), private attachments (admin + portal), Privacy / Action Log / task plugins, staff/requester emails with Immediate (default) or Queued delivery, portal-only author-copy, needs-reply list badge, load-older message threads, and portal/admin staff message styling. Configurable private folder name and optional attachment retention (Scheduler purge, default off). Pre-public hardening includes schema safety, indexes, concurrency guards, MIME/purge/throttle, createQuery, installer SQL purge, optional Scheduler mail outbox, atomic ticket `version` lock, UTF-8 mail-queue truncation, failed-queue purge, ZIP package upload fix, portal TicketDesk fallback, safer portal Close (quiet + confirm), ZIP local-header content check, and per-ALTER installer column ensure with logging. Administrator dashboard includes external hubs for GitHub, JED and Demo plus a support/rating note. First-party code ships under GPL-3.0-or-later with full license text in the package. Joomla 6+ and PHP 8.3+ only. Live chat remains out of scope. Staff manage and reply only in the administrator; the portal is ownership-scoped. Package update server points at GitHub `devart-support` root `update.xml`. Portal owners set priority and may close/reopen. Ticket statuses are open/closed only. Site + Action Log language packs covered for all 15 locales. Guest tickets are not implemented; prerequisites are documented. 1.0.2 closes audit findings SU-01/SU-02/SU-03, portal login return after SEF (`index.php` / Itemid), and removes the sticky post-login “please log in” notice.

# Verified Package
`builds/pkg_devartsupport_v1.0.2.zip`
SHA-256 `9d22a95394f3c9351fbbbe897cbeecca1b929fd736b172f4480660f522ffa4e9`

# Verified Creation Date
`2026-12-17`

# Last Completed
1.0.2: audit SU-01/SU-02/SU-03; portal login return after SEF; no sticky login notice after sign-in. Local Herd + harness QA; VPS confirmed.

# Current Milestone
`1.0.2` released and verified.

# Next Milestone
Guest tickets after approving `docs/guest-tickets-prerequisites.md`, or the next patch when needed. Assignment, modules and live chat remain out of scope for now.

# Pending
- Guest tickets only after prerequisite confirmation
- Optional later: clean SEF leftover `?view=tickets` on the portal menu URL
