# Changelog

All notable changes to the Tutor-IA plugin (local_dttutor) will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [2.0.17-wp] - 2026-12-23

**Compatibility note:** This version is compatible only with **Moodle Workplace 4.5**.

Requires `aiprovider_datacurso` 2026110901. Brings the changes of 2.0.16 and 2.0.17 of the Moodle 4.5 branch to Moodle Workplace and keeps the licence, the switch and the pending deletions of each tenant. The changes are listed under 2.0.17 below; what differs on Workplace is listed here.

### Changed

- **The chat works with the AI provider of Moodle Workplace** (up to 1.10.1-wp), which does not sign the requests: the signature, the words of the refusals and the wording of the time to try again are taken from the provider when it has them (`\local_dttutor\local\provider_support`). Without them the question travels unsigned, the time is written as a date and the refusals use the strings of this plugin. Tests: `tests/proxy/handler_test.php`, `tests/proxy/handler_failures_test.php`
- **A conversation start refused with a plain HTTP 429 is told as the limit** and no longer as a generic error. Test: `tests/proxy/conversation_gate_test.php`
- **The deletion of the conversations of a course is confirmed for each tenant**: each tenant is asked with its own licence, and the ones that do not confirm it stay pending on their own
- Known limitation: the AI service counts the questions of a site whose provider does not sign with a general limit of 10 per user and hour, below the limits of this plugin

## [2.0.17] - 2026-12-23

**Compatibility note:** This version is compatible only with **Moodle 4.5**.

Request limit v2, privacy fixes and clearer messages when the AI usage limit is reached. The AI provider now words the refusals in plain language and tells the moment to try again as "today at 9:03 PM", "tomorrow at 8:00 AM" or "on Monday 21 December at 8:00 AM", in the time zone and language of the user, without the year.

The limit messages of the tutor use the provider helper for the moment to try again (requires the provider 2026121800), and the message for a counter that cannot be checked uses the new wording.

### Privacy

- **DTT-PRIV-006 stays open**: the MindFree finding asks to verify the retention and the location of the downstream model provider, which no code of this plugin can show; it needs the public contract of the Datacurso service. The two entries below do not close it. They are privacy improvements of this plugin, listed here without a finding code.
- **The real Moodle user id no longer leaves the site**: the streamed chat answer is requested through a connection of the tutor itself, outside the AI provider, and it carried the real user id as `userid`; opening a session sent the real id as `user_id` next to the pseudonym. Both now carry only the pseudonym of the AI provider (`ai_client::pseudonymise_userid()`, the same value the provider puts in every other request), and `user_id` is no longer sent. The service reads both fields as opaque text. The privacy declaration of `userid` now says it is a pseudonym. Tests: `tests/proxy/handler_test.php`, `tests/httpclient/tutoria_api_test.php`
- **A deletion at the service is verified and leaves a receipt**: any successful answer to the purge of conversations counted as a completed deletion. It now needs `deleted: true` and the number of conversations and messages removed; otherwise the deletion stays pending and is retried. A confirmed deletion records the event `\local_dttutor\event\conversations_purged` with the scope and the counts, without naming the person. Tests: `tests/purge_conversations_test.php`

### Fixed

- **The floating button closes the chat again**: the open panel covered the button, although it was labelled as the one that closes it. It now steps aside, next to the panel, when the panel would cover it. On a narrow screen, where there is no room beside the panel, it is hidden and the panel is closed with its own button. Test: `tests/behat/tutor_panel.feature`
- **The chat keeps working after a refused question**: when the server refused a question (one already in progress, daily quota, messages of the conversation, limits of the service), the chat showed the notice but stayed waiting for an answer, so sending another question or starting a new conversation did nothing until the page was reloaded. Test: `tests/behat/daily_quota.feature`
- **A change in the course material settings applies to the next question**: the block of course knowledge kept for each user was reused for up to 24 hours after switching off *Include course content*, so the material kept travelling to the AI service. The block is now rebuilt when any setting that decides its content changes.
- The tutor no longer has a fixed English sentence to say that something is not available, which it repeated to students writing in other languages.
- **A conversation start is no longer counted again after the Moodle cache is purged or expires**: the conversation Moodle stored is taken up again when the AI service still has it. Resetting a conversation also deletes the stored one when the cache no longer holds it. Tests: `tests/httpclient/tutoria_api_test.php`
- **The chat shows the message of the AI Provider for the other refusals of the request limit**: a license over its site limit (429 `request_site_limit_reached`), a request counter that could not decide (503 `request_limit_unavailable`) and a signature that was not accepted (401 `request_signature_invalid`) are told to the user with the message of the Provider, in the language of the user, instead of the generic error; a conversation that cannot start for one of these reasons is refused with the same message (`handler_failures_test`, `conversation_gate_test`)
- **The streaming message is signed**: the request of the chat is now signed by the AI Provider (token over the exact bytes of the body, `X-Request-Id`, identity of this plugin), so the service no longer answers 401 `request_signature_invalid` (`handler_test`)
- **The chat shows the notice of the request limit of the service**: a 429 `request_limit_exceeded` shows the time to try again and `request_in_progress` asks to wait for the previous answer, instead of the generic error. The time to try again is shown only when it is within the next 24 hours, and a conversation that cannot start because a request is still running is told apart from a limit reached. The user id sent with each message is now the pseudonym of the AI Provider, not the Moodle user id (`handler_failures_test`, `conversation_gate_test`, `handler_test`)

### Security

- **Daily quota of questions per user and course** (DTT-SEC-006-R1): new setting *Questions per user, course and day* (default 100; `0` accepts no question; an empty or invalid value applies the default; there is no unlimited value). Each question is reserved under a Moodle lock before the AI service is contacted, counts even when its answer fails, and is refused when the counter cannot be checked. The day is the calendar day of the site time zone. Deleting a conversation gives no question back. The counter is a user preference per course, exported and deleted by privacy requests. Tests: `tests/proxy/daily_quota_test.php`, `tests/behat/daily_quota.feature`
- **The per-conversation message cap no longer fails open or resets on a cache purge**: the counter moved from the application cache to a database row (`config_plugins`, read and written directly) updated under a Moodle lock; when the lock or the row cannot be used the message is refused. Tests: `tests/proxy/conversation_gate_test.php`
- **The request limit of the suite also covers the answers of the tutor (DTT-SEC-006-R1)**: the Datacurso AI Provider now counts the start of a conversation (`/chat/start/v2`, 10 per user per day by default), but the answer goes through the chat proxy with its own request, outside the provider, and the proxy went on answering when the start failed. `\local_dttutor\proxy\conversation_gate` now decides, before the answer is requested: a start refused by the limit is refused to the user (HTTP 429 with the message and the time to try again, shown by the chat as before); a question is only answered in the conversation Moodle stored for that user, course and module after an accepted start, and a failed start no longer lets the answer through; and each conversation accepts a bounded number of messages (new setting *Messages per conversation*, 30 by default, `0` for no cap). Nothing errors when the administrator configured nothing. Tests: `tests/proxy/conversation_gate_test.php`

### Changed

- Declared compatibility narrowed to Moodle 4.5 (`$plugin->supported` is now `[405, 405]`): this version requires `aiprovider_datacurso` 2026121800, which is published only for Moodle 4.5

## [2.0.15-wp] - 2026-11-11

**Compatibility note:** This version is compatible only with **Moodle Workplace 4.5**. Requires `aiprovider_datacurso` 2026110901.

### Fixed
- **The management page of a course says that the AI provider is disabled instead of failing**: while the Datacurso provider is switched off in *Site administration → General → AI → AI providers*, `manage.php` threw `error_provider_disabled` and showed the exception with its stack trace. It now shows a warning to the teacher. A site administrator gets the same warning with a link to the AI providers page, where the provider is switched back on (new string `error_provider_disabled_admin`). Nothing about the course is read or sent while the provider is disabled, as before.
- **The management link stays in the course while the AI provider is disabled**: it disappeared with the provider, so teachers had no way to reach the tutor of their course nor to learn why. It now depends only on the switch of the tutor in the Datacurso AI provider and on `moodle/course:update`, and leads to the warning above. The chat, the chat proxy and the external functions still refuse every request while the provider is disabled, each with its own check.

## [2.0.14-wp] - 2026-11-10

**Compatibility note:** This version is compatible only with **Moodle Workplace 4.5**. It brings to the `WORKPLACE_405_STABLE` branch the fixes of `main` from 2.0.12 to 2.0.16 that the branch did not have yet (see those entries below): the deletions kept until the AI service confirms them, the deletions that wait for a licence, the bounded reading of course documents, the replayed answers checked against the session, the export of the messages, the course total that hides hidden grades, the drawer fixes, the refusals shown to the student, one question in flight per user and course, the cached text forgotten on deletion and the management page refused while the AI provider is disabled. Requires `aiprovider_datacurso` 2026110901.

### Changed
- **Declared support** stays `[405, 405]`, and `requires` names Moodle 4.5 (`2024100700`).
- **The switch of the tutor is still moved by the upgrade of the Workplace branch**: the upgrade step of `main` that only deletes `local_dttutor/enabled` (2026110500) is left out, since on this branch the step 2026110902 copies the former value into the provider before deleting it.

### Fixed
- **The page is moved aside once on Edwiser RemUI**: 2.0.14 moved `#page.drawers` with a margin because Boost overrides the padding of the tutor with its own, but RemUI does not pad `#page.drawers`, so the padding and the margin both applied and left a blank band as wide as the chat between the content and the chat. The padding now applies only to a page without the drawers layout (`.tutor-ia-shifted-right:not(.drawers)`), and `#page.drawers` is moved by the margin alone. Boost and its child themes are unchanged.
- **The floating buttons of Edwiser RemUI no longer cover the tutor**: RemUI stacks its floating buttons (help, focus mode, feedback, back to top) in a fixed column, `.floating-buttons-wrapper`, above the button of the tutor and the chat (z-index 1021 against 1015 and 1016). The rules of the tutor only moved the buttons of Boost. A button of the tutor placed from the right edge now keeps clear of that column: it stays where it was set when that is already left of the column, and moves just left of it otherwise (the inline style now also carries `--tutor-ia-toggle-right`). While the chat is open on the right the column moves aside as a whole, next to the chat, and on a screen narrower than 576px it is hidden until the chat closes. Themes without that column are unchanged.
- **A deletion the AI service did not confirm is asked for again with the licence of the tenant it belongs to**: the deletions kept for later (`\local_dttutor\task\delete_remote_conversation`, from 2.0.12) were asked for again with the licence of the site. On a site with tenants each queued deletion now carries its owner (`ownerid`: the user of the session or of the purge, or one user of each tenant for a course), and the task asks with the licence of that tenant (`session_store::api_for()`); a purge of a course with conversations of several tenants keeps one pending deletion per tenant that failed. Without tenants the queued deletions are unchanged and go with the licence of the site.

## [2.0.13-wp] - 2026-11-09

**Compatibility note:** This version is compatible only with **Moodle Workplace 4.5**. It brings the plugin settings centralization of `main` (2.0.15 and 2.0.16) to the `WORKPLACE_405_STABLE` branch. Requires `aiprovider_datacurso` 2026110901 (the Workplace release that keeps the plugin switches per tenant).

### Changed
- **The tutor switch lives only in the Datacurso AI provider, per tenant**: the provider keeps whether the tutor is enabled for each tenant, so disabling it for one tenant hides the chat and refuses the proxy, the management page and the web services only for the users of that tenant; the other tenants keep it. The tutor has no switch of its own, neither at site nor at tenant level, and reads the provider for the tenant of the current user. On upgrade (2026110902) the former site value of `local_dttutor/enabled` is copied into the provider site default, unless the provider already holds one, and then deleted; the tutor never had tenant values to migrate. Tests: `tests/plugin_state_test.php` (`test_tenant_a_disabled_while_tenant_b_enabled`, `test_upgrade_copies_the_former_setting_to_the_provider`, `test_upgrade_does_not_overwrite_the_provider`)
- **Behat**: the features enable or disable the tutor through the Datacurso AI provider (`the tutor is enabled|disabled in the Datacurso AI provider`) instead of the removed `local_dttutor/enabled` setting
- **The tutor follows its state in the Datacurso AI provider**: the site-wide *Enable Chat* setting (`local_dttutor/enabled`) moved to the Datacurso AI provider (Site administration > AI > Datacurso plugins list), which receives its value on upgrade; the plugin's own setting is removed, together with its strings `enabled` and `enabled_desc`. While the plugin is disabled there, the chat is not added to the pages, the course menu has no management link, the custom avatar is not served and the chat proxy refuses every question. The tutor management page (`manage.php`) and the web services `local_dttutor_get_chat_history`, `local_dttutor_delete_chat_session` and `local_dttutor_save_course_config` refuse with the provider's message instead of the plugin's own *The AI Tutor is switched off for this site.* error. The string `error_tutor_disabled_site` is removed, and the help of the course switch (`enable_tutor_for_course_help`) no longer mentions a global plugin setting. Each entry point checks the plugin state once; `request_guard::assert_course_enabled()` now checks only the course switch. The tenant licence and region handling of the Workplace branch is unchanged. Tests: `tests/plugin_state_test.php`, `tests/lib_test.php`, `tests/scope_gaps_test.php`, `tests/course_config_test.php`, `tests/proxy/request_guard_test.php`, `tests/external/get_chat_history_test.php`, `tests/external/delete_chat_session_test.php`, `tests/external/save_course_config_test.php`

### Fixed
- **Deleting a user or a course the tutor never served no longer contacts the AI service**: the observers now ask the service only when `local_dttutor_session` holds a conversation of that user or course (`session_store::has_sessions()`). Tests: `tests/observer_test.php`
- **A tutor deployed before its provider no longer breaks every page**: the footer hook, the course navigation callback and the file serving callback ask `\local_dttutor\local\provider_state`, which reports the tutor as disabled while `aiprovider_datacurso\local\plugin_settings` does not exist, so the upgrade page that reports the missing dependency stays reachable. Tests: `tests/local/provider_state_test.php`

### Tests
- **The tests skip when the AI provider is not installed**: test cases that need `aiprovider_datacurso` use `tests/fixtures/provider_dependency_trait.php` and are skipped with "aiprovider_datacurso is not installed." on a site without it.

## [2.0.12-wp] - 2026-10-07

**Compatibility note:** This version is compatible only with **Moodle Workplace 4.5**. It is the first release of the `WORKPLACE_405_STABLE` branch, created from `main` (2.0.11).

### Fixed
- **The chat is authenticated with the licence of the tenant**: on Workplace each tenant can have its own licence in the tenant configuration of `aiprovider_datacurso`, and the provider already resolves the region with it, but the tutor read the licence of the site for the `License-Key` header of the chat. A tenant with a licence of its own had its chat sent to the region of its licence and charged to the one of the site. The licence is now the one of the tenant of the user, or the one of the site when the tenant has none.
- **Conversations are deleted with the licence of the tenant they belong to**: deleting a user or a course, a privacy request and the retention task asked the service to delete the conversations with the licence of whoever triggered them, usually an administrator of another tenant. They now go with the licence of the tenant of the user the conversations belong to, once per tenant when a course holds conversations of users of several tenants.

### Changed
- **Declared support** is `[405, 405]`: this branch targets Moodle Workplace 4.5 only.
- **The chat request carries no tenant field**: unlike the other requests of the provider, the service hands the chat payload on to the model, which rejects any field it does not know (`Unknown name "tenant_id"`) and leaves the chat without an answer. The tenant reaches the service through the licence the request is authenticated with.

## [2.0.16] - 2026-11-09

### Security
- **One question in flight per user and course (DTT-SEC-006-R1)**: the chat proxy capped the size of each question but not how many a user could send at once; in the Mindfree audit fifteen simultaneous questions of the same user were all answered, each one a call to the AI service. The proxy now takes a lock per user and course (`\local_dttutor\proxy\inflight_lock`, Moodle lock API, taken without waiting) before the request guard records the use of the tutor and before any service is contacted, and keeps it until the answer has been streamed and stored. A second question of the same user in the same course while the first is running is refused with HTTP 429 (`{"error": "request_in_progress", "message": ...}`) and the new string `error_request_in_progress`; other users and other courses hold a different lock. The lock is released on every way out of the proxy, and the database lock factories release it as well when the process dies. The cumulative quota per user stays in the Datacurso AI provider, where the README recommends enabling it.
- **The tutor cannot be managed while the AI provider is disabled**: the chat proxy and the history and session web services already refused while the Datacurso AI provider was disabled in the AI administration, but the course management page (`manage.php`), its link in the course navigation and the web service `local_dttutor_save_course_config` did not check it, so the course switch could still be changed, also by calling the web service directly. They now refuse with `error_provider_disabled` and the link is not offered. Below every entry point, the client of the AI service cannot be built while the provider is disabled, so no path reaches the service then. Tests: `tests/external/save_course_config_test.php`, `tests/lib_test.php`, `tests/plugin_state_test.php`, `tests/provider_availability_test.php`

### Privacy
- **No text of a deleted course or user stays in the cache (DTT-PRIV-005)**: the text read out of the course documents (cache `file_text`, kept a week by content hash) and the course knowledge block built for each user (cache `course_knowledge`, kept a day by course and user, which carries that text) were left to expire on their own when a course or a user was deleted or a privacy request was served. They are now removed by `\local_dttutor\local\cached_text`: a course deletion forgets the text of every file of the course and its activities, from a callback of the hook `\core_course\hook\before_course_deleted` because the files are gone by the time `course_deleted` fires, and purges the knowledge cache; a user deletion purges the knowledge cache, also for users who never stored a conversation; a privacy deletion for a whole course does both, and one for some users of a course removes only their knowledge blocks there. The cache API cannot list keys, so where the other half of the key is unknown the whole knowledge cache is purged: it is rebuilt from Moodle data alone, without contacting any service, while the document texts of other courses are kept so they are not read again. Tests: `tests/local/cached_text_test.php`

### Fixed
- **A tutor deployed before its provider no longer breaks every page**: the footer hook (`chat_hook::add_float_chat()`), the course navigation callback and the file serving callback of `lib.php` asked `aiprovider_datacurso\local\plugin_settings` for the plugin state, a class that only exists from `aiprovider_datacurso` 1.7.0 (2026110400). When the code of the tutor 2.0.15 reached a site before that provider, every page with a footer threw `Class "aiprovider_datacurso\local\plugin_settings" not found`, including the upgrade page that reports the missing dependency, so the administrator could not reach the upgrade. Those callbacks now ask `\local_dttutor\local\provider_state`, which reports the tutor as disabled while the provider class does not exist: the chat, the management link and the custom avatar stay away until the provider is upgraded. Tests: `tests/local/provider_state_test.php`
- **The chat shows why the proxy refused a question**: any refusal of the chat proxy (a non-200 response) ended in "An unexpected error occurred". The chat now shows the localized `message` the proxy sends with the refusal, and keeps the generic message when there is none

## [2.0.15] - 2026-11-06

### Changed
- **The tutor follows its state in the Datacurso AI provider**: the site-wide *Enable Chat* setting (`local_dttutor/enabled`) moved to the Datacurso AI provider (Site administration > AI > Datacurso plugins list), which keeps its value; the plugin's own setting is removed on upgrade, together with its strings `enabled` and `enabled_desc`. While the plugin is disabled there, the chat is not added to the pages, the course menu has no management link, the custom avatar is not served and the chat proxy refuses every question. The tutor management page (`manage.php`) and the web services `local_dttutor_get_chat_history`, `local_dttutor_delete_chat_session` and `local_dttutor_save_course_config` refuse with the provider's message instead of the plugin's own *The AI Tutor is switched off for this site.* error: users are told the plugin is not enabled and to contact the administrator, and site administrators get a link to the provider's plugins list. The string `error_tutor_disabled_site` is removed, and the help of the course switch (`enable_tutor_for_course_help`) no longer mentions a global plugin setting. Each entry point checks the plugin state once; `request_guard::assert_course_enabled()` now checks only the course switch. Requires `aiprovider_datacurso` 2026110400. Tests: `tests/plugin_state_test.php`, `tests/lib_test.php`, `tests/scope_gaps_test.php`, `tests/course_config_test.php`, `tests/proxy/request_guard_test.php`, `tests/external/get_chat_history_test.php`, `tests/external/delete_chat_session_test.php`, `tests/external/save_course_config_test.php`

### Fixed
- **Deleting a user or a course the tutor never served no longer contacts the AI service**: every user and course deletion asked the service to erase their conversations, so with an unconfigured or unreachable provider each deletion logged a failure and queued a purge for people who never used the tutor. The observers now ask the service only when `local_dttutor_session` holds a conversation of that user or course (`session_store::has_sessions()`). Tests: `tests/observer_test.php`

## [2.0.14] - 2026-11-04

**Compatibility note:** This version is compatible from **Moodle 4.5** to **Moodle 5.3**.

### Changed
- **Moodle 5.3 is a supported release**: `version.php` declared support up to Moodle 5.2 (`supported = [405, 502]`), so the plugins page of a Moodle 5.3 site warned that the tutor was outside its tested range. It now declares `[405, 503]`, and `requires` names Moodle 4.5 (`2024100700`), the oldest release the plugin supports, instead of Moodle 4.4 (`2024042200`)

### Fixed
- **The templates use the Bootstrap classes of the running Moodle**: the course management page (`manage_course.mustache`) built its switch and icon spacing with Bootstrap 4 classes (`custom-control`, `custom-switch`, `mr-1`, `mr-2`), and the chat drawer (`tutor_ia_drawer.mustache`) hid its screen-reader text with `sr-only`. Moodle 5.0 moved to Bootstrap 5 and keeps those names only through a deprecated compatibility layer, which outlines them in red as deprecated on Behat sites and in theme designer mode and which a later release removes. Moodle 4.5 ships Bootstrap 4, without the Bootstrap 5 names, so neither set works on both. The class names now come from `\local_dttutor\local\bootstrap_classes`, which gives the Bootstrap 4 names on Moodle 4.5 and the Bootstrap 5 names (`form-check form-switch`, `me-1`, `me-2`, `visually-hidden`) on Moodle 5.0 and later. Tests: `tests/local/bootstrap_classes_test.php`
- **The upgrade step that retires the legacy service bot no longer calls a deprecated function on Moodle 5.3**: it suspended the bot with `user_update_user()`, deprecated in Moodle 5.3 (MDL-82650) and due to be removed in Moodle 6.0. It now uses `\core\user::update_user()` when the running Moodle has it, and `user_update_user()` on Moodle 4.5. Tests: `tests/upgrade_bot_removal_test.php`
- **A conversation erased in Moodle is no longer resumed from the session cache**: the chat reused the cached session of the user without checking that Moodle still kept its reference. After a privacy request, or the deletion of a user or a course, the browser kept writing into the conversation that had just been erased, and no local reference was created for it, so the conversation did not come back on reload and a later privacy request could not find it. The cached session is now reused only while it matches the reference stored in `local_dttutor_session`, so any deletion of that reference starts a new conversation. Tests: `tests/httpclient/tutoria_api_test.php`
- **The course total sent to the AI service no longer gives a hidden grade away**: the hidden grades were left out one by one, but the course total that went with them still included them, so a student could work out a hidden mark from the difference. The total now follows the course setting "Hide totals if they contain hidden items" exactly like the user report: it is left out, recalculated without the hidden items, or sent as it is (`\local_dttutor\proxy\course_total`). The recalculation only runs when something is hidden from the user, so the cost of the grades still does not grow with the number of activities. Tests: `tests/proxy/context_preloader_grades_test.php`
- **The page moves aside when the chat opens on Boost**: the chat padded the page with a class that the id selector of Boost (`#page.drawers`) overrode, so the drawer covered the right side of the content. The page is now moved with a margin, as Boost does for its own drawers. On the course page and the standard layout of Moodle 5.3, where Boost anchors the course index and the block drawer to the centre of the screen, those drawers step out of the way while the chat is open and come back as the user left them when it closes. Moodle 4.5 to 5.2 keep those drawers against the edges of the screen, so they stay in place there: the drawer is only told to move them aside when `$CFG->branch` is 503 or later (`data-anchored-drawers`)
- **The chat and the messaging drawer no longer overlap**: the chat listened for and published event names that the messaging drawer does not use (`core_message/drawer_shown`, `core_message/hide`). It now uses the events of `core_message/message_drawer_events`, so opening one closes the other
- **Escape cancels an edit without closing the chat**, and a second Escape closes it
- **A message cannot be edited while an answer arrives**: the edit buttons are disabled until the answer ends
- **The floating button is named after its next action**: its label and title switch between "Open Tutor AI" and "Close Tutor AI"
- **A question left unanswered is not answered with the next one**: when the page was left while an answer arrived, the question came back with the history and was sent again with the following one, so the tutor answered both. A question followed straight by another one is now left out of the request
- **A licence or credits refusal reaches the student as such**: the chat proxy streamed the localized refusal (`error_license_not_allowed`, `error_insufficient_tokens`) as `{"error": "<message>"}`, but the chat only understood an older `{"detail": {...}}` shape and fell back to "An unexpected error occurred". The rejected promise then opened a second, generic modal on top of any error already shown. The chat now shows the message the proxy sends, titled by a new `code` field (`license_not_allowed`, `tokens_not_sufficient`, `license_missing`), and an error already shown is not followed by a generic one. A site without a licence for the AI provider (no key, or on Moodle 5.0+ no enabled provider instance holding one) is now told so with `error_license_missing` instead of the generic error; the check is shared with the deferred deletions in `\local_dttutor\local\licence`. Tests: `tests/proxy/handler_test.php`

### Tests
- **The tests of the course knowledge no longer mistake an identifier for a year**: four assertions looked for a year (`2030`, `2035`) anywhere in the text sent to the AI service, which also holds the identifiers of the course and its activities. On a test database whose course module identifiers start at 203000, `test_a_change_in_the_course_reaches_the_next_question` failed although the date shown was right, and the tests of the reused knowledge and of the dates of a lesson could pass with the date missing. They now match the whole date line as the plugin writes it (`due: …`, `opens: …`), and the reuse test also asserts that the changed date is not shown. `tests/proxy/context_preloader_test.php`, at 653 lines, is split by subject into `context_preloader_test.php` (visibility, reuse and list size), `context_preloader_grades_test.php`, `context_preloader_dates_test.php` and `context_preloader_progress_test.php`, with no other test changed.

## [2.0.13] - 2026-10-29

### Fixed
- **A deletion asked for without a licence waits for one instead of failing over and over**: the course and user deletion observers and the privacy deletions ask the AI service to erase the conversations of every course and user deleted. On a site without a licence key for `aiprovider_datacurso` (on Moodle 5.0+, without an enabled provider instance holding one) the client of the provider cannot be built, so each of those deletions was queued as the ad hoc task `\local_dttutor\task\delete_remote_conversation`. That task then failed in a fraction of a second on every run, without the request ever leaving the site: the task log filled with failures, the wait doubled up to a day, the administrator was warned that the deletion was stuck, and after the last attempt a new task started the same cycle again. A failure with the error codes `invalidlicensekey` (every release), `instance_disabled` or `licensekey_missing` (Moodle 5.0+: no enabled provider instance, or an enabled one without a key) now ends the task without failing it: the log says that the deletion waits for a licence of the AI provider, and a new task carries the deletion on a day later with every attempt left and no failure delay. The deletion is still kept until the service confirms it (DTT-PRIV-004), and goes through on the first run after the licence is configured. Any other failure (the service, the network, a licence the service refuses, a client that cannot be built for another reason) is retried and reported as before. Tests: `tests/task/delete_remote_conversation_licence_test.php`, `tests/local/pending_deletion_test.php`.

## [2.0.12] - 2026-10-08

Two of the three findings left open by the Mindfree re-evaluation of 2026-09-24 (release 2.0.9, report MFR-4U6GLPG2Q3Q3B6YXSFYA5JEQ2XNXNSBEGVTW6KCGAK7NXX4TUWDQ), and the observations of an internal audit of 2.0.11 against that report. Each entry names the finding it closes and the tests that back it. DTT-SEC-006-R1, the local quota on the questions sent to the AI service, is handled in the AI provider (`aiprovider_datacurso`), which owns the usage limits of every plugin of the suite.

### Security
- **The release workflow no longer runs what is typed as a tag** (audit AUD-01, the pattern Mindfree reported as AIP-SEC-004 and CDR-SEC-003 in other plugins of the suite): the `tag` input of `workflow_dispatch` was interpolated into the shell script of the job that holds `MOODLE_ORG_TOKEN`. It is now passed as an environment variable, must look like a release version (`1.2.3`, `v1.2.3` or `1.2.3-suffix`), and is quoted as data. The job declares read-only permissions and runs in the `moodle-org-release` environment, so the token can be moved there and a release made to wait for a reviewer.
- **Reading the documents of a course is bounded** (audit AUD-03): one request carried up to twenty-five documents of ten megabytes each, encoded in memory, which is more than any PHP worker holds; the fatal error left nothing cached, so the next question tried again, and the students who opened the tutor together each sent the same documents. A request now carries at most 16 MB of documents (the first one always fits), the rest are read by the next build a few minutes later, and only one request reads the documents of a course at a time. Tests: `tests/proxy/document_reader_test.php`.
- **A replayed conversation keeps only the answers the tutor gave** (audit AUD-05): when a user edits an earlier message, the conversation is written into a fresh session from what the browser sends, and the browser could send answers the tutor never gave. Answers are now replayed only when they are found in the session being replaced. Tests: `tests/httpclient/tutoria_api_test.php`.

### Privacy
- **DTT-PRIV-001-R1 — The export hands over the conversations**: the privacy export listed the handle and the dates of each conversation and left out what was said, which the AI service holds. Each conversation is now exported with its messages (who wrote them, what they say and when), read page by page from the service. When they cannot all be read, the export still completes and says so for that conversation, with the reason, instead of looking complete. Tests: `tests/privacy/provider_test.php`.
- **DTT-PRIV-004 — A deletion the AI service does not confirm is kept until it does**: the local handle of a conversation was dropped even when the service failed to delete it, leaving nothing to repeat the request with. It happened in the deletion of the chat, in the deletion of a session (`finally`), in the purge of stored sessions and therefore in the privacy deletions, the course and user deletion observers, and the retention task. The local step still always completes, but what the service did not confirm (the session, or the user and course of a deletion by scope) is now queued as the ad hoc task `\local_dttutor\task\delete_remote_conversation`, once per deletion: the plugin adds no table for it. The cron runs it five minutes later and again after each failure, doubling the wait up to a day. A session the service no longer has (HTTP 404) counts as deleted. After eight failed attempts an *AI service failure* event with the operation `remote_deletion` is recorded and the error log says so; on its last attempt the task hands the deletion to a new task, so it is not left failed and keeps being asked for. The queue of ad hoc tasks is declared to the privacy API. A pre-release of this version kept these deletions in a table, `local_dttutor_pending_delete`, and in a scheduled task; the upgrade drops the table if it exists. Tests: `tests/local/pending_deletion_test.php`, `tests/task/delete_remote_conversation_test.php`, and the failure cases of `tests/external/delete_chat_session_test.php`, `tests/purge_conversations_test.php`, `tests/privacy/provider_test.php`, `tests/session_store_test.php` and `tests/task/purge_old_conversations_test.php`, which until now asserted that the handle was dropped.
- **The material setting says that whole documents travel** (audit AUD-04): its help said that the text of the documents was sent; the documents themselves are, whole, so that the service can read them, together with whatever they contain. The help says so in the seven languages of the plugin.

### Changed
- **The continuous integration is documented where it runs** (audit AUD-02, the pattern Mindfree reported as CDR-SEC-007): `plugin-ci.yml` stays manual on purpose and now says why: the ruleset of `main` requires a pull request, a review by the code owners and the Jenkins status check `continuous-integration/jenkins/branch`.
- **The README describes export, deletion and the usage limits as they are** (audit AUD-06): it still said that the bulk deletion by user was a pending dependency handled by support.
- **The comment of `sanitizeString()` says what it does** (audit AUD-08): it claimed to remove angle brackets and returns the text unchanged; the text is escaped where it is displayed.

## [2.0.11] - 2026-10-02

### Fixed
- **The tutor works on Moodle 5.0 again, without breaking Moodle 4.5**: Moodle 5.0 moved the configuration of AI providers out of the plugin settings and into instances (the `ai_providers` table), each one switched on and off on its own and carrying its own licence key, and `aiprovider_datacurso` followed. The tutor still read the 4.5 model, which broke it in three ways:
  - Every page with the tutor on ended in a fatal error, and so did every chat request and the course management page: the check that follows the AI provider being switched off (MDL-INT-038) called `\core\plugininfo\aiprovider::is_plugin_enabled()`, which Moodle 5.0 removed. On Moodle 5.0+ the provider now counts as enabled when one of its instances is, and on Moodle 4.5 when its plugin is.
  - The chat request went out without its `License-Key` header and was rejected, because the key was read from `get_config('aiprovider_datacurso', 'licensekey')`, empty on Moodle 5.0. It is now read from the enabled instance.
  - The answer never arrived: the provider rate limiter was built with `new ratelimiter()`, whose constructor now requires the provider instance, and the resulting `ArgumentCountError` ended the stream with no frame at all. The rate limiter is now built for whichever provider release is installed, and a rate limit that cannot be resolved only omits the headers instead of failing the request.
- **Moodle 4.5 to 5.2 are declared as supported** (`$plugin->supported = [405, 502]`): the full PHPUnit suite of the plugin passes on Moodle 4.5, 5.0 and 5.2.
- **A single place knows where the provider keeps its configuration**: `provider_config` recognises the release by the API the AI subsystem offers rather than by its version number, so the rest of the plugin never has to know which one is running.
- **The tests configure the provider on either release**: they go through the generator of the plugin, which creates an instance on Moodle 5.0+ and switches the plugin on Moodle 4.5. The Behat scenarios that expect the tutor to show now configure the provider too; without it the button could not appear on either release.
- **Every document of the course reaches the tutor**: the text read out of the documents spent the material budget in the order the activities are listed, so a folder of several PDFs took almost all of it and every activity after it travelled with no material, documents included. Half of the budget is now kept for the documents and shared between the activities holding them, and between the files of each one. A document whose text is left out is named again among the files the tutor cannot read, instead of disappearing from what it knows about the course.
- **A course whose documents could not be read is retried a few minutes later, not a day later**: when the AI service could not be asked or did not answer, the course knowledge was cached for a day without the documents, and the tutor kept answering without them long after the service was back. That block is now kept for five minutes and then built again, so the documents are read as soon as the service answers, without sending them again with every question while it does not.
- **A failure to read the documents of a course is recorded with its reason**: the tutor answers without the documents when the AI service cannot read them, and until now nothing said why. A refused licence, credits that ran out, a rate limit and a service that is down all looked the same from the platform. Each failure is now recorded as a `service_failed` event against the course, with the reason in the same words the chat uses for its own failures (`license_not_allowed`, `tokens_not_sufficient`, `rate_limit_exceeded`, `transport`, `http_<status>`) and the operation `document_read`, so it shows in the log report of the course and in the failures of the last day counted on the settings page of the plugin. Failures of the chat now carry the operation `chat`.

## [2.0.10] - 2026-09-28

Thirty-five of the thirty-seven gaps the scope listed as pending, plus the test suite that checks them.

### Security
- **A suppression request no longer needs support** (API-CTR-005): erasing the data of a person, of a course, or of a list of people now asks the AI service for the conversations of that person and that course, instead of only the ones this plugin holds a handle for. Conversations opened before the handles began to be stored have no row here, so until now the platform could not even list them, and the request had to be carried out by hand.
  - The endpoint belongs to the AI service; what this release adds is the half that calls it, from the three privacy deletions and from the course and user deletion observers.
  - When the service cannot be reached, the plugin falls back to deleting the conversations it does know about. The local rows go either way, so a privacy request always completes.
  - The identifier of the course is now declared to the privacy API as transferred to the AI service, in the seven languages of the plugin. It always travelled; the declaration had missed it.

- **The tutor steps aside while a quiz is being sat** (MDL-E2E-025): hiding the button inside the quiz was never enough, because the course page is one tab away and, with the material of the course travelling, the tutor could explain the very subject being examined. Every entry point now refuses while the user is sitting a quiz of that course, and the button is not offered either.
  - An attempt that is merely open does not count. A quiz with no time limit keeps its attempt open until somebody submits it, and a practice attempt forgotten weeks ago must not cost a student the tutor for the rest of the course. What counts is an attempt still running: within the time limit and its grace period, before the closing date, or with activity in the last hours when the quiz sets no deadline at all.
  - A preview by whoever teaches the course is not a sitting, and an attempt in one course says nothing about another.

- **The tutor follows the state of the AI provider** (MDL-INT-038): with the provider disabled in the AI administration of Moodle, the tutor kept answering as long as a licence key existed. Every entry point that reaches the service now refuses first, and the floating button is no longer shown.
- **Hidden grades stay hidden** (MDL-INT-009): grades hidden by the teacher, hidden for one student or held until a date no longer travel to the AI service, so the chat can no longer reveal a mark that is not in the gradebook yet.
- **The privacy declaration matches the behaviour** (MDL-INT-034): the selected text was declared as transferred and never was. It travels now, so the declaration is true.

### Added
- **The course material can reach the tutor** (MDL-INT-016): a new setting, off by default, lets the tutor read the text written by the teaching side, so it can explain or summarise what the course says instead of only naming its activities. It receives the description of every activity, the body of a page, the visible chapters of a book, the instructions of an assignment and the address of a URL.
  - Nothing written by the people taking the course ever travels: forum posts, glossary entries, database records, wiki pages and submissions live in tables the extractor never opens. Material under assessment is left out too, so the questions of a quiz and the pages of a lesson never reach the model.
  - Only the material of activities the user can already open travels. An activity that is hidden, or that a restriction has not released yet, gives up its name and the condition and nothing else.
  - The content pages of a lesson travel too, in the order a student walks them. Its question pages do not: a statement is worth little without the answers it is graded against, and those answers must never travel.
  - The documents attached to a file resource, a folder or the description of an assignment are named with their size, and the tutor is told it cannot read them. Nothing here reads a PDF, and a named document the tutor admits it cannot open beats an answer guessed from the description. What a student uploaded is never named.
  - The documents the course hands out are read as well, when a second setting says so: a file resource, a folder or the description of an assignment sends its PDF, Word or PowerPoint files to the service, which reads their text. The text is kept against the content hash of the file, so a document is read once and a document that never changes is never sent twice. What a student uploads is never sent, and neither is anything the service could not read anyway.
  - Two settings bound what each question costs: characters per activity and characters in total. What is left out is announced to the tutor, so it says it is working from an extract instead of answering as if it had the whole text.
  - The material is declared to the privacy API as transferred to the AI service, in the seven languages of the plugin.

- **What the tutor knows**: dates of every activity type the scope names, including lesson, workshop, videoconference and the closing date of a database, which was read from a field that does not exist; the time a student has once they start; activities the student sees greyed out, with the condition that releases them; and how far the user has got, what they submitted and what they completed (MDL-INT-013 to MDL-INT-016, MDL-INT-022).
- **A trail in the platform**: every accepted question triggers an event with who asked, when and where, never what was asked, and failures of the service are recorded as an event of their own (MDL-INT-040, MDL-INT-044).
- **A retention period** for conversations, off until a number of days is agreed, applied daily here and in the AI service (MDL-INT-037).
- **New courses can start with the tutor on**, so a rollout does not have to go course by course (MDL-INT-042).
- **The switch of the course travels with the backup**, so restoring or duplicating no longer loses it. Conversations are deliberately left out (MDL-INT-041).
- **The course page reports the state of the service**, the credits left and the questions asked in the course over the last thirty days (MDL-E2E-026).
- **A new conversation action** in the chat, which empties it here and in the AI service (MDL-E2E-020). Its button is bound on the drawer, not on the body of the panel: the header where it sits is a sibling of that body, so the first wiring never reached it and the button did nothing when clicked. A Behat scenario now clicks it.
- **A bound on the course knowledge** sent with each question, a hundred activities by default, with the omission announced to the tutor (MDL-INT-012).
- **The privacy declaration names the whole chain** (MDL-INT-033): it said the messages and the course context reach the Datacurso AI service and stopped there, although that service does not generate the answer itself: it hands the request on to a large language model of a third party, today Google Gemini or OpenAI depending on the model, which may sit outside the European Union. That second recipient is now declared on its own, with what it receives and with what it does not: the identifier of the user, the identifier of the site and the timezone are stripped before the request leaves.
- **The retention period says what the AI service actually does**: it defaulted to zero, keep everything, while the service lets a conversation expire after seven days on its own. A longer period was a promise Moodle could not keep, because by the time the daily task went looking the conversations were gone already. The default is now those seven days, written as a constant next to the task so the two are read together, and the setting says that a site whose service keeps them longer changes it to match.
- **A response time target, and every answer measured against it** (SYS-E2E-005): an answer is made of steps that belong to different owners —opening the conversation, gathering the knowledge of the course, generating the text and storing the messages— and none of them had a committed time, so there was no criterion to accept or reject the performance of the tutor. A new setting holds the time a site commits to, twenty seconds by default, and every answer is now timed step by step and written to the developer log; one that goes over the target is written to the error log as well, so a site finds out without being told. Zero commits to no time and keeps only the measurement. Nothing but durations is recorded.

### Changed
- **The answer is streamed as the model produces it** instead of being awaited whole and replayed at about six hundred characters a second (MDL-E2E-021).
- **The grades of the user are read once for the whole course** rather than once per gradable activity and message (MDL-INT-011).
- **The panel adapts to the screen** and shifting the page aside no longer depends on the classes of the Boost theme (MDL-E2E-023, MDL-E2E-024).
- **The position configurator answers to touch and to the keyboard**, and warns when the chosen corner is where the platform keeps its own floating controls (MDL-E2E-013).

### Removed
- **The tuning of what the tutor reads is no longer asked of the administrator**: five of the six settings that governed it —how many activities travel, the two character limits of the material, whether the documents are read and their limit— are gone from the settings page, and the values in the code are the ones in force. They remain configuration, so a site that needs to depart from them can still set them, but nothing in the interface offers it. **Whether the material travels at all stays on the page and stays off**, because that one is not a matter of tuning: it decides whether the text of a course leaves the platform for a third party, and whoever answers for the data of a site has to be able to see it and say no.
- **The identity of the tutor is no longer set per course** (MDL-INT-043): the section that let a course give the tutor its own name and welcome message is gone from the management page, and so are the two columns that held them. The tutor introduces itself the same way everywhere, with what the site configures. Upgrading drops the columns, so a course that had written its own is back to the values of the site.

### Fixed
- **No failure ends in silence** (MDL-E2E-017): a provider that cannot be built used to leave the user with neither an answer nor an error.
- **Licence and credit refusals carry their own message** (MDL-E2E-018) instead of a generic error.
- **The refusal with the chat off site wide names that situation** (MDL-E2E-010) instead of blaming a missing API configuration.
- **The selected fragment reaches the tutor** (MDL-E2E-008); the indicator in the interface stops being decoration.
- **The question reaches the service whole** (MDL-UNIT-012): the less than and greater than signs are no longer stripped.
- **A message of a single dot is treated like any other** single character (MDL-UNIT-013).
- **Validation warnings appear next to the field** instead of as a bubble of the conversation (MDL-E2E-022).
- **The tutor knows that the material it holds is material** (MDL-INT-016): the text of an activity travelled glued to its description, with nothing to tell one from the other, and the prompt listed everything the knowledge block carries except the material. Asked what it could read, the tutor answered that it only had descriptions and metadata while it was holding the chapters of a book. The description and the material are now labelled apart, and the prompt says that the material is the text of the activity and is there to be answered from.
- **An activity with no dates says so** (MDL-INT-013): a course that set no deadline used to be indistinguishable from data the tutor had not been given, and the answer was that the information was not available. An activity whose type can carry dates and has none is now announced as having none, and the tutor says that the course has not set one. Activities that never have dates, a page or a folder, stay silent as before.
- **The notice for a history that cannot be loaded reaches the screen** (MDL-E2E-019).
- **Paging back never shows a message twice** (MDL-INT-022).
- **A welcome message with quotes no longer breaks the chat** (MDL-E2E-015).

### Known Issues
- The licence region is resolved once in `aiprovider_datacurso` 1.5.2 (MDL-INT-039). Until a site runs that version, every call still asks the shop for it first and a shop that does not answer takes the tutor down with it.
- The response time target is set here and every answer is measured against it (SYS-E2E-005), but the number itself is the site's to agree. The baseline measured on the pilot is in the milestone documents: about nine seconds for an answer, of which some seven and a half belong to the model.
- The bulk deletion of conversations needs the matching endpoint deployed in the AI service. Until it is, the deletion falls back to the conversations this plugin has a handle for, which is what it did before.

## [2.0.9] - 2026-09-08

Remediation of the MindFree security assessment of 2.0.7 (findings SEC-001 to SEC-005) plus the defects it left out.

### Security

#### SEC-001 — Web service bridge executed as the service bot / admin
- **Web service bridge removed**: The AI model can no longer call Moodle web services. The `ws_search`, `ws_describe` and `call_webservice` tools, the tool loop, the `external_functions` indexer and the `schema_cache` cache are gone; the tutor answers only from the pre-loaded course knowledge.
- **Service bot retired**: The `tutoriabot_datacurso` user is no longer created or enrolled. The upgrade step unenrols it from every course, suspends it and removes the `serviceuserid` setting (the account is kept so that existing logs still resolve; an administrator may delete it).
- **System-level grants revoked**: The upgrade step removes `moodle/course:view` from the teacher archetypes at system context and the system-level `local/dttutor:use` assignment that previous upgrades had added; the capability is now checked only in the course context.

#### SEC-002 — Chat proxy trusted the client-supplied course
- **Course-level authorisation in `chatproxy.php`**: The requested course is resolved server-side (`request_guard`): login and enrolment in that course, `local/dttutor:use` in the course context, the site and per-course enablement toggles, and a course module that belongs to the course and is visible to the user. Any mismatch is refused before anything is pre-loaded or persisted.
- **Prompt input hardening**: Only `user`/`assistant` messages with string content are accepted, with limits on message count, message length and request body size; the client can no longer inject `system` or `tool` messages.
- **Course knowledge filtered per user**: The pre-loaded structure honours `uservisible` and is cached per course and user.
- **Widget only for authorised users**: The floating chat is rendered only for users holding `local/dttutor:use` in the course, the same check the proxy enforces; visitors without a course role no longer see a widget whose requests would be refused.

#### SEC-003 — No Privacy API
- **Privacy API implemented**: Metadata for `local_dttutor_course_config`, `local_dttutor_session` and every field transferred to the Datacurso AI service; per-user export and deletion; user and course deletion observers.

#### SEC-004 — Debug logging of conversation content
- **Metadata-only logging**: Log lines carry event names, counts, lengths, HTTP status and cURL error codes only. Message previews, provider response bodies and answer previews are no longer logged, and exception messages are logged by class name only.
- **No debug output in the SSE stream**: `chatproxy.php` declares `NO_DEBUG_DISPLAY`.

#### SEC-005 — Default HMAC secret
- **SPT validator removed**: The unused `spt_validator` class and its default `dttutor-spt-secret` are deleted.

### Added

- **Privacy API provider** (`classes/privacy/provider.php`) with `privacy:metadata:*` strings in the seven language packs.
- **Session table** `local_dttutor_session`: one handle per user, course and module of the remote chat session, so that sessions can be enumerated and deleted from Moodle.
- **Event observers** (`db/events.php`): `course_deleted` removes the course configuration and its sessions; `user_deleted` removes the user's sessions locally and remotely.
- **Setting `include_grades`** (disabled by default): the student's own grades are sent to the AI tutor only when the administrator opts in.
- **Cache `sessions`** declared in `db/caches.php`.
- **PHPUnit suite** (`tests/`): request guard, context pre-loader, system message, handler payload and logging, HTTP client session bookkeeping, privacy provider, observers, upgrade steps and `delete_chat_session`.

### Changed

- **System prompt**: Instructs the model to answer only from the COURSE KNOWLEDGE block, to admit when information is not available, and no longer describes web service tools.
- **Client metadata**: the user's full name is no longer sent by the client nor placed in the prompt; the chat proxy builds the context server-side.
- **HTTP client**: `tutoria_api` accepts an injected AI client and is resolved through `\core\di`; `delete_chat_session` now extends `core_external\external_api`.
- **Provider integration isolated**: the AI provider is reached only through the `ai_client` port and the `datacurso_ai_client` adapter (`client_factory` resolves the DI binding or the adapter); the test suite no longer requires `aiprovider_datacurso` to be installed. The rate limit notice now uses the plugin's own `error_ratelimit_exceeded` string.
- **README**: New *Data processed and transferred* section.
- **Legacy external API include removed**: `save_course_config` no longer `require_once`s the legacy `externallib` (it already extended `core_external\external_api`) and is now covered by PHPUnit tests.
- **Chat proxy testable seams**: `handler::build_request_headers()` and `handler::classify_response()` are extracted from `call_ai_api_buffer()` (pure extraction, the outgoing request is unchanged) so that the request headers and the rate-limit notice / error / SSE-text classification of the AI response are covered by PHPUnit without a network call.

### Fixed

- **`$role` clobbered** in `chatproxy.php` while replaying messages after a session reset.
- **`delete_chat_session`** opened a new remote session (`/chat/start`) before deleting it and never cleared the cache key; it now deletes the stored session only, or returns `deleted: false` without any network call; when the provider client cannot be built (unconfigured or unreachable) it also returns `deleted: false` and drops the stored handle instead of throwing.
- **`sessions` cache** was used but never declared, so a new remote session was created on every request.
- **Exception messages** (including SQL from DML errors) are no longer sent to the browser or to the model.
- **SSE error framing**: a provider failure is now streamed as an explicit `event: error` frame; the previous bare `data:` line was ignored by the chat client, so the student saw nothing.
- **Provider failures are logged in production**: `AI_API_ERROR`, `AI_API_RATE_LIMITED`, `AI_API_RESPONSE_EMPTY`, session persistence and remote-deletion failures are written (metadata only) to the PHP error log in addition to `debugging()`, which is silent on production sites.
- **Per-course gate on the AJAX functions**: `get_chat_history` and `delete_chat_session` now apply the same checks as the chat proxy (tutor enabled for the course, course module belonging to the course and visible to the user). `get_chat_history` extends `core_external\external_api`, reads only sessions already stored (no remote session is opened by a read) and returns an empty history with a `notice` when the service is unavailable.
- **`course_materials.js`** read an `enrol_status` field that `save_course_config` no longer returns; the dead branch is removed and the AMD build regenerated.
- **`session_store::upsert()`** could throw a `dml_write_exception` when two concurrent requests opened the first session for the same user, course and module; the loser of the unique-index race now updates the winner's row (last writer wins).
- **Enablement toggle wiped the stored per-course prompt** (`course_materials.js` sent `custom_prompt: ''` on every toggle, so any prompt saved through the web service was silently erased). Resolved by removing the per-course prompt altogether (see *Removed*); the site-level prompt is the only custom prompt.
- **Location hint never reached the model**: the chat client sends the Moodle `pagetype` while the system message read a `location` key nobody set, so the "Location: …" hint (the `ctx_loc_*` strings) was unreachable. The chat proxy now derives the location server-side from the sanitised page type (`request_guard::location_from_pagetype()`); a client-supplied `location` is ignored.
- **Double initialisation on the course management page**: `manage.php` called `js_call_amd('local_dttutor/course_materials')` while `manage_course.mustache` also required the module, so each toggle triggered two `save_course_config` calls and two notifications. The template's `{{#js}}` block is now the only initialiser.
- **Error modal title**: `ErrorModal.showGeneralError()` accepted a single argument, so the short title passed by the chat (license and credit errors) was silently dropped; it now accepts an optional title.

### Removed

- `classes/agent/tool/*`, `classes/agent/tool_executor.php`, `classes/schema/ws_indexer.php`, `classes/proxy/spt_validator.php`, `db/install.php`.
- `local_dttutor_get_tool_definitions()`, `local_dttutor_resolve_ws_classname()` and `local_dttutor_get_page_context()` from `lib.php`.
- The `tool_*` and `servicebot_*` language strings.
- **Course materials feature** (dead since the removal of the indexing backend): the `local_dttutor_upload_course_material`, `local_dttutor_delete_course_material` and `local_dttutor_get_course_materials` web services, the `course_materials` file area served by `local_dttutor_pluginfile()`, its privacy `core_files` link and the `course_materials`, `material_uploaded`, `material_deleted` strings. The tutor uses only the pre-loaded course knowledge.
- **`local_dttutor_create_chat_message` web service**: the chat posts to `chatproxy.php`; the v1 `/chat/start` and `/chat/message` client methods (`start_session()`, `send_message()`, `get_stream_url()`), the legacy session cache key and the `error_empty_message`, `error_metadata_too_large`, `error_selected_text_too_large`, `sessionnotready` strings go with it.
- **Off-topic detection settings** (`off_topic_detection_enabled`, `off_topic_strictness`): their only reader was `create_chat_message`, so they had no effect on the chat.
- **Dead schema columns** `last_indexed_at`, `indexing_status`, `indexing_task_id`, `indexing_error` and the `indexing_status` index of `local_dttutor_course_config` (upgrade step 2026090900). `indexing_enabled` remains as the per-course enablement flag.
- **Per-course `custom_prompt`**: the `local_dttutor_course_config.custom_prompt` column, the `custom_prompt` parameter of `local_dttutor_save_course_config`, `course_config::get_custom_prompt()` and the course section of the system message. No UI exposed it and the enablement toggle wiped it; the prompt is configured site-wide only.
- **Legacy EventSource path and unused client code** in `tutor_ia_chat.js`: `startSSE()`, `currentEventSource`, the `message_completed` event and `payload.content` fallback (the proxy only emits `token`, `done` and `error` with `{"t": …}`), `showNoCreditsWarning()`, `isNoCreditsError()`, `destroy()`, `getModelName()` and the client-side `model` payload key (the proxy decides the model), the unused `core/notification` dependency, the `userId` constructor argument, the forum/quiz/assign/wiki URL parameters that were detected but never sent, and the `data-courseid`/`data-cmid`/`data-userid` attributes of the drawer (the module receives course and module ids as init arguments).
- `js/avatar_selector_admin.js` (non-AMD duplicate of `amd/src/avatar_selector.js`, never loaded).
- Dead CSS: `.tutor-ia-warning-message`, `.tutor-ia-no-credits-warning` and `.tutor-ia-debug-*` blocks in `styles.css`.
- The legacy `avatar_position` setting fallback in `chat_hook::get_position_data()` (only `avatar_position_data` exists).
- Orphan language strings (all seven packs): `configuration_error`, `connection_interrupted`, `editing_message`, `error_establish_sse_connection`, `error_no_credits`, `error_no_credits_short`, `welcomemessage`.

## [2.0.4] - 2026-02-02

### Changed

#### Individual Chat History Implementation
- **User-specific sessions**: Chat sessions are now tied to individual users instead of being course-wide.
- **Session cache keys**: Changed from `session_{courseid}` to `session_{courseid}_{userid}` for proper isolation.
- **API enhancement**: Added `user_id` parameter to `/chat/start` API endpoint.
- **Data privacy**: Each user now has their own private chat history that cannot be accessed by other users.
- **Breaking change**: Sessions created before this update will be invalidated and new sessions will be created per user.
- **Files modified**:
    - `classes/httpclient/tutoria_api.php` - Enhanced `start_session()` with userid parameter.
    - `classes/external/create_chat_message.php` - Pass current user ID to session creation.
    - `classes/external/get_chat_history.php` - Pass current user ID to history retrieval.

### Security Improvements
- **Session isolation**: Users can only access their own chat sessions.
- **Privacy enhancement**: Chat history is now private per user, not shared at course level.

## [2.0.3] - 2026-02-02

### Added

#### Course Synchronization Validation
- **Validation before enabling tutor**: Users cannot enable the AI Tutor until course content synchronization is completed
- **Frontend validation**: Toggle switch is disabled when `indexing_status !== 'completed'`
- **Backend validation**: `save_course_config` web service throws `moodle_exception` if enabling tutor without completed synchronization
- **User feedback**: Alert message shown explaining synchronization requirement
- **Files modified**:
  - `classes/external/save_course_config.php` - Added validation logic
  - `manage.php` - Added `can_enable_tutor` template variable
  - `templates/manage_course.mustache` - Added disabled state and info alert
  - `lang/en/local_dttutor.php` - Added new error string

### Technical Details
- Validation checks `indexing_status === 'completed'` before allowing `indexing_enabled = 1`
- Exception type: `moodle_exception('tutor_enable_requires_indexing', 'local_dttutor')`
- UI state: Toggle disabled with `{{^can_enable_tutor}}disabled{{/can_enable_tutor}}`

## [2.0.3] - 2026-02-02 (Continued)

### Changed

#### API Compatibility Improvements - Metadata String Conversion
- **Metadata string conversion**: All metadata values are now converted to strings for API compatibility
- **Boolean to string conversion**: Boolean values (`off_topic_detection_enabled`) are now sent as "true"/"false" strings instead of native booleans
- **Type safety**: Added `array_map()` function to ensure all metadata values are strings before sending to API
- **User ID conversion**: `userid` metadata is now explicitly cast to string
- **Module context support**: Added optional `cmid` parameter to session management for module-specific chat contexts
- **Session cache enhancement**: Session cache keys now include `cmid` when in module context (`session_{courseid}_{cmid}`)
- **API request structure**: `cmid` is sent as `module_id` string in API requests when present
- **Files modified**:
  - `classes/external/create_chat_message.php` - Added metadata string conversion and cmid support
  - `classes/httpclient/tutoria_api.php` - Enhanced session caching with cmid parameter

### Technical Details

**Metadata String Conversion:**
- Previous: Mixed types (bool, int, string) sent directly
- Now: All values converted to strings using `array_map()` before API call
- Boolean conversion: `value ? 'true' : 'false'`
- Numeric conversion: `(string)$value`

**Session Caching Enhancement:**
- Previous cache key: `session_{courseid}`
- New cache key: `session_{courseid}_{cmid}` (when cmid present)
- Allows separate chat sessions for course-level and module-level contexts
- Improves context isolation and relevance of AI responses

**API Compatibility:**
- `userid` → sent as string instead of integer
- `cmid` → sent as `module_id` string in API requests
- `off_topic_detection_enabled` → sent as "true"/"false" instead of boolean
- All other metadata values → explicitly converted to strings

**Version:**
- Plugin version: `2026012900`
- Release: `2.0.3`
- Maturity: `MATURITY_STABLE`

### Migration Notes

**Upgrading from v2.0.2:**
- No database changes required
- No configuration changes needed
- Simply replace plugin files
- Existing sessions will be regenerated with new cache key format
- All functionality remains backward compatible

## [2.0.2] - 2026-01-23

### Changed

#### Code Cleanup - Removed Redundant Permission Checks
- **Removed redundant capability checks**: Eliminated unnecessary `require_capability('moodle/course:view')` checks from external web services
- **Reason**: The `local/dttutor:use` capability check already validates course access in course context
- **Impact**: Cleaner, more maintainable code without functional changes
- **Files modified**:
  - `classes/external/create_chat_message.php` - Removed redundant `moodle/course:view` check
  - `classes/external/delete_chat_session.php` - Removed redundant `moodle/course:view` check
  - `classes/external/get_chat_history.php` - Removed redundant `moodle/course:view` check
  - `classes/external/get_course_materials.php` - Removed redundant `moodle/course:view` check

### Technical Details

**Permission Check Logic:**
- Previous: `require_capability('local/dttutor:use', $context)` + `require_capability('moodle/course:view', $context)`
- Now: `require_capability('local/dttutor:use', $context)` only
- Rationale: Having `local/dttutor:use` capability in a course context already implies course access

**Security:**
- No security reduction - permission validation remains robust
- All web services still validate:
  1. User authentication via `require_login()`
  2. Context validation via `self::validate_context()`
  3. Plugin permission via `require_capability('local/dttutor:use')`

**Version:**
- Plugin version: `2026012300`
- Release: `2.0.2`
- Maturity: `MATURITY_STABLE`

### Migration Notes

**Upgrading from v2.0.1:**
- No database changes required
- No configuration changes needed
- Simply replace plugin files
- Code refactoring only - no functional changes

## [2.0.1] - 2026-01-22

### Fixed

#### Security Vulnerability - Missing Authentication and Context Validation
- **Critical fix**: Added missing security validations in `create_chat_message` web service
- **Issue**: Users were receiving permission denied errors because security checks were incomplete
- **Root cause**: The web service was missing three critical validation steps:
  1. `require_login()` - User authentication check
  2. `self::validate_context($context)` - Course context validation
  3. `require_capability('local/dttutor:use', $context)` - Plugin permission check
- **Solution**: Added all three missing validations following Moodle's external service security checklist
- **Impact**: Fixes "Lo sentimos, pero no tiene los permisos para hacer esto (Ver cursos sin participación)" error
- **Files modified**: `classes/external/create_chat_message.php`

### Changed

#### Permission System - Extended to All Authenticated Users
- **Extended access**: Added 'user' archetype to `local/dttutor:use` capability
- **Reason**: Allow all authenticated users to use the tutor, not just enrolled students
- **Previous behavior**: Only students, teachers, editing teachers, and managers could use the chat
- **New behavior**: All authenticated users with `moodle/course:view` permission can use the chat
- **Automatic upgrade**: Added upgrade script (`db/upgrade.php`) to automatically assign capability to 'user' role when updating from v2.0.0
- **Files modified**:
  - `db/access.php` - Added 'user' archetype to capability definition
  - `db/upgrade.php` - Added version 2026012201 upgrade step to assign capability

### Technical Details

**Security Validation Order** (now properly implemented):
1. Parameter validation via `self::validate_parameters()`
2. Authentication check via `require_login()`
3. Plugin state check via `get_config()`
4. Webservice configuration check
5. Course context validation via `self::validate_context()`
6. Plugin capability check via `require_capability('local/dttutor:use')`
7. Course view capability check via `require_capability('moodle/course:view')`

**Permission Archetypes** (updated):
- `user` → CAP_ALLOW (NEW - authenticated users)
- `student` → CAP_ALLOW
- `teacher` → CAP_ALLOW
- `editingteacher` → CAP_ALLOW
- `manager` → CAP_ALLOW

**Upgrade Script**:
- Version check: `if ($oldversion < 2026012201)`
- Uses `get_archetype_roles()` to find all 'user' roles
- Uses `assign_capability()` to grant permission at system context
- Checks for existing capability to avoid duplicate assignments
- Idempotent - safe to run multiple times

### Migration Notes

**Upgrading from v2.0.0**:
1. Replace plugin files with new version
2. Access your Moodle site
3. Click "Update database" when prompted
4. Upgrade script will automatically assign capability to 'user' role
5. No manual configuration required

**New Installations**:
- 'user' archetype automatically included in capability definition
- No additional setup needed

## [2.0.0] - 2025-12-30

### Changed

#### User Interface Terminology
- **Indexing → Synchronization**: Changed all user-facing terminology from "indexing/indexed" to "synchronization/synchronized" across all 7 supported languages
- **Language updates**: Updated 19 strings per language × 7 languages = 133 total string changes
- **Terminology mapping**:
  - "Course Indexing" → "Course Synchronization"
  - "Indexed" → "Synchronized"
  - "Indexing in progress" → "Synchronization in progress"
  - "Start Indexing" → "Start Synchronization"
  - "Re-index Course" → "Re-synchronize Course"
  - "Last indexed" → "Last synchronized"
  - "Indexing failed" → "Synchronization failed"
  - "Not indexed" → "Not synchronized"
- **Code preservation**: Internal code (variable names, functions, classes) maintains "indexing" terminology to avoid breaking changes
- **All languages updated**:
  - English: Indexing → Synchronization
  - Spanish: Indexación → Sincronización
  - German: Indexierung → Synchronisierung
  - French: Indexation → Synchronisation
  - Portuguese: Indexação → Sincronização
  - Russian: Индексация → Синхронизация
  - Indonesian: Pengindeksan → Sinkronisasi

### Removed

#### Markdown Formatting Feature
- **Removed markdown rendering**: Eliminated markdown-to-HTML conversion feature that was causing display issues
- **Simplified message display**: Chat messages now display as plain text without formatting
- **Code cleanup**:
  - Removed `markdownToHtml()` function from `tutor_ia_chat.js`
  - Reverted `appendToAIMessage()` to use `textContent` instead of `innerHTML`
  - Reverted `addMessage()` to use `.text()` for all messages
  - Reverted `createMessageElement()` to use `.text()` for history messages
  - Removed CSS styles for markdown formatting (lists, bold, italic)
- **Reason**: Markdown rendering was not working reliably and causing inconsistent message display

#### Debug Mode
- **Removed debug mode feature**: Completely removed debug mode and force reindex functionality
- **Removed from settings**: Deleted debug mode checkbox from admin settings page
- **Removed from UI**: Deleted debug controls section from chat drawer template
- **Removed from hook**: Cleaned up debug-related variables from chat_hook.php
- **Language cleanup**: Removed debug-related strings from all 7 language files
  - Removed: `debug_mode`, `debug_mode_desc`, `debug_force_reindex`

### Technical Details

**Terminology Change Impact**:
- User-facing strings only (no code changes)
- No database migrations required
- No breaking changes to API or functionality
- Maintains backwards compatibility

**Files Modified**:
- `lang/en/local_dttutor.php` (English)
- `lang/es/local_dttutor.php` (Spanish)
- `lang/de/local_dttutor.php` (German)
- `lang/fr/local_dttutor.php` (French)
- `lang/pt/local_dttutor.php` (Portuguese)
- `lang/ru/local_dttutor.php` (Russian)
- `lang/id/local_dttutor.php` (Indonesian)
- `amd/src/tutor_ia_chat.js` (Markdown removal)
- `styles.css` (Markdown styles removal)
- `settings.php` (Debug mode removal)
- `templates/tutor_ia_drawer.mustache` (Debug controls removal)
- `classes/hook/chat_hook.php` (Debug variables removal)

## [1.9.0] - 2025-12-01

### Added

#### Debug Mode Feature
- **Debug mode setting**: New admin setting to enable debug options in the chat interface
- **Force reindex checkbox**: When debug mode is enabled, shows a checkbox to force context reindexing (only visible to site administrators)
- **Admin-only access**: Debug controls require both debug mode enabled AND site:config capability
- **Metadata transmission**: Checkbox state sent as `force_reindex=true` in message metadata
- **Visual design**: Debug controls styled with warning colors (yellow background) to clearly indicate debug functionality
- **Language support**: Debug strings added to all 7 supported languages

#### Error Handling Improvements
- **Stream error detection**: Enhanced SSE stream error handling to detect and parse JSON error responses
- **License error modal**: User-friendly modal for license validation errors with clear explanation
- **Insufficient credits modal**: User-friendly modal for insufficient AI tokens/credits errors
- **Language support**: Added error strings for license and credits errors in all 7 languages

#### Technical Details

**Debug Mode**:
- Admin setting: `local_dttutor/debug_mode` (default: disabled)
- Template variables: `debug_mode` and `is_debug_admin` passed to drawer template
- Capability check: Requires `moodle/site:config` capability to see debug controls
- Visibility: Debug checkbox only shown when BOTH conditions are met (debug_mode=true AND user is admin)
- JavaScript: Checks checkbox state and includes in metadata when checked
- CSS: Warning-styled debug controls with yellow background and amber border

**Error Handling**:
- Enhanced EventSource error listener to parse JSON error data from SSE stream
- Added `handleStreamError()` method to detect and categorize API errors
- Detects errors with structure: `{detail: {status: "error", detail: "message"}}`
- Shows appropriate error modal based on error type (license vs. credits)
- Graceful fallback for unexpected error structures

## [1.8.2] - 2025-12-01

### Changed

#### Code Quality Improvements
- **JavaScript code cleanup**: Reduced tutor_ia_chat.js from 1387 to 1330 lines by removing redundant comments and consolidating documentation
- **Improved JSDoc**: Added proper class and constructor documentation with @class and @param tags
- **Comment standardization**: Replaced verbose inline comments with concise, meaningful ones following Moodle coding standards
- **Removed unused variable**: Eliminated `highlightedRange` variable that was no longer used

#### CSS Cleanup
- **Removed unused styles**: Eliminated `.tutor-ia-text-highlight` CSS rules (19 lines) that were no longer used after text selection refactoring

### Fixed

#### Avatar Position Default
- **Fixed xref default value**: Changed default `xref` from 'left' to 'right' in position preview admin setting to match actual behavior
- **Updated settings default**: Added complete position object with `drawerside`, `xref`, and `yref` to default JSON value

### Technical Details

**Code Reduction**:
- JavaScript: 57 lines removed (4.1% reduction)
- CSS: 19 lines removed (unused text highlight styles)
- Focus on removing redundant comments while preserving essential documentation
- Improved code readability through better comment organization
- All functionality remains unchanged

## [1.8.1] - 2025-11-28

### Changed

#### Text Selection Performance Optimization
- **Lazy loading of event listeners**: Text selection event listeners are now only attached when the chat drawer is open, eliminating performance overhead when the chat is closed
- **Event listener cleanup**: Listeners are automatically removed when the drawer is closed, ensuring zero performance impact on page interactions outside of the chat
- **Debounced text selection handling**: Added 150ms debouncing to the `debouncedHandleTextSelection()` method to prevent excessive DOM operations during rapid text selection
- **DOM element caching**: Selection indicator DOM elements are now cached instead of being queried repeatedly, improving selection handling performance
- **New JavaScript methods**:
  - `attachTextSelectionListeners()`: Attaches mouseup and keyup event listeners when drawer opens
  - `detachTextSelectionListeners()`: Removes event listeners when drawer closes
  - `debouncedHandleTextSelection()`: Debounced version of text selection handler
  - `cacheSelectionIndicatorElements()`: Caches references to selection indicator DOM elements on first use

### Technical Details

**Performance Improvements**:
- Reduced memory footprint by eliminating constant DOM queries during text selection
- Prevented redundant event handling through debouncing (150ms threshold)
- Event listeners only active when user is actively using the chat drawer
- Zero performance impact when chat is not in use

**Implementation**:
- Lazy attachment in `openDrawer()` method calls `attachTextSelectionListeners()`
- Cleanup in `closeDrawer()` method calls `detachTextSelectionListeners()`
- Debouncing threshold configurable via class constant
- Compatible with all existing text selection functionality from version 1.8.0

### Performance Metrics

- **Memory**: Reduced by removing inactive event listeners from DOM
- **CPU**: Reduced through debouncing and element caching
- **Responsiveness**: Improved for pages with heavy DOM manipulation
- **User impact**: No change in user-facing functionality or visual behavior

## [1.8.0] - 2025-11-17

### Added

#### Text Selection Context Feature
- **Text selection detection**: Automatically captures text selected by the user on course pages and activities
- **Selection metadata**: Selected text is sent as context with chat messages to provide more relevant AI responses
- **Persistent visual highlighting**: Selected text remains visually highlighted with yellow background and subtle outline even after clicking chat input
- **Selection indicator badge**: Shows line count and character count in chat footer with clear button
- **Backend validation**: Robust validation and sanitization of selected text (100KB metadata limit, 50KB text limit)
- **Security**: XSS prevention through clean_param() sanitization and PARAM_TEXT filtering
- **Language support**: Translations for text selection feature added to all 7 supported languages (en, es, de, fr, pt, ru, id)
- **Error handling**: User-friendly error messages for oversized metadata or selected text
- **Documentation**: Complete backend specification document (BACKEND_TEXT_SELECTION_SPEC.md) with API integration guidelines

#### Backend Improvements
- Enhanced metadata validation in `create_chat_message.php` with size limits and type checking
- Server-side sanitization of user-selected content
- Improved debugging output for metadata validation errors

#### Frontend Enhancements
- Real-time text selection handling with mouseup and keyboard event listeners
- Internal state management for selected text, line count, and character count
- Persistent highlighting using DOM manipulation (wraps selected text in styled span element)
- Smart selection persistence - only updates on new selection, never auto-clears when clicking elsewhere
- Automatic selection clearing after message is sent or when clear button clicked
- Visual indicator badge with line count, character count, and clear button
- Smooth animations for badge appearance and highlight transitions
- Interactive highlight with hover effect

#### UX Improvements
- **Context clarity**: Users can clearly see what text they're asking about while typing their question
- **Selection persistence**: Text selection doesn't disappear when clicking chat input to type
- **Visual feedback**: Highlighted text uses soft yellow background with subtle outline shadow
- **Graceful cleanup**: Highlight properly removed when selection cleared or message sent

### Technical Details
- Backend validation: 100KB max metadata, 50KB max selected text
- UTF-8 safe byte counting using `strlen()`
- Defense-in-depth security approach
- Compatible with Moodle 4.5+
- DOM manipulation: Uses Range.extractContents() and insertNode() for highlight wrapping
- Proper cleanup: Unwraps highlight span and normalizes parent nodes on removal
- Error handling: Try-catch blocks prevent failures in non-editable areas

## [1.0.0] - 2025-10-07

### Added

#### Core Functionality
- **Floating chat drawer**: Fixed drawer that redistributes page space (based on aiplacement_courseassist pattern)
- **Floating toggle button**: Avatar button in bottom corner (right/left configurable)
- **Real-time streaming**: Server-Sent Events (SSE) for token-by-token AI responses
- **Session management**: Intelligent caching with TTL validation
- **Role detection**: Automatically detects user role (Teacher/Student) in course context
- **Course context filtering**: Only shows in course and module pages (not frontpage)

#### Web Services
- `local_dttutor_create_chat_message`: Create chat message and get stream URL
- `local_dttutor_delete_chat_session`: Delete chat session

#### HTTP Client
- `tutoria_api` class for external API communication
- Session caching with configurable TTL
- Automatic session validation and refresh
- cURL-based HTTP requests with error handling

#### Hook System
- `before_footer_html_generation` hook for injecting drawer and toggle HTML
- Context-aware rendering (course/module only)
- Integration with Moodle's message drawer (auto-close on conflict)

#### User Interface
- **Drawer**: Header with avatar and close button, scrollable messages area, input footer
- **Messages**: User messages (blue bubbles, right-aligned), AI messages (white bubbles, left-aligned)
- **Typing indicator**: Animated dots while AI is processing
- **Auto-scroll**: Automatic scroll to bottom as tokens arrive
- **Keyboard shortcuts**: Enter to send, Shift+Enter for newline, Escape to close
- **Responsive**: Adapts to different screen sizes

#### Configuration
- **Enable/Disable**: Global toggle for chat functionality
- **Avatar selection**: 10 predefined avatars to choose from
- **Avatar position**: Right or left corner placement

#### Assets
- 9 avatar images (avatar_profesor_01.png through avatar_profesor_10.png)
- Complete CSS styling (~250 lines)
- AMD JavaScript module with full drawer management

#### Documentation
- Comprehensive README.md with installation, configuration, usage, API docs
- CLAUDE.md for Claude Code integration with development workflows
- CHANGELOG.md (this file)
- Inline code documentation (PHPDoc, JSDoc)

#### Developer Tools
- Migration script (`cli/migrate_from_datacurso.php`) for upgrading from local_datacurso
- Settings page with all configuration options
- Cache definitions for session storage
- Capability system (`local/dttutor:use`)

#### Internationalization
- English language strings (lang/en/local_dttutor.php)
- Spanish language strings (lang/es/local_dttutor.php)
- All UI elements translatable

#### Accessibility
- ARIA labels on all interactive elements
- Keyboard navigation support
- Screen reader compatible
- Focus management (jump-to functionality)
- Tab index management for drawer

### Fixed

#### SSE Stream Handling
- **Issue**: "[Conexión interrumpida]" message appearing after every completed message
- **Cause**: EventSource 'error' event fires on normal connection close
- **Solution**: Implemented `messageCompleted` flag that tracks 'done' event before showing errors
- **Result**: Error message only shows on actual connection interruptions, not normal completions

#### Footer Popover Positioning
- **Issue**: Moodle's footer-popover buttons (message drawer, communication) not moving when Tutor-IA drawer opens
- **Cause**: Moodle uses fixed width (315px) in compiled SCSS, Tutor-IA drawer is 380px
- **Solution**: Added body class (`tutor-ia-drawer-open-right/left`) and CSS overrides with !important
- **Result**: Footer buttons now move correctly with drawer width (calc(380px + 2rem))

#### Drawer Width Consistency
- **Issue**: Drawer width mismatch between drawer element and footer-popover repositioning
- **Cause**: Hard-coded values in different places
- **Solution**: Standardized to 380px with clear documentation in CSS comments
- **Result**: Consistent spacing and movement across all elements

### Changed

#### Namespace Migration
- **From**: `local_datacurso` (embedded Tutor-IA)
- **To**: `local_dttutor` (standalone plugin)
- **Reason**: Separation of concerns - decouple Tutor-IA from course/activity AI generation
- **Impact**: All PHP namespaces, web services, config keys, and string keys updated

#### Config Key Simplification
- `enablechat` → `enabled` (standard naming)
- `tutoria_avatar` → `avatar` (no ambiguity in dedicated plugin)
- `tutoria_avatar_position` → `avatar_position` (simpler)

#### String Key Simplification
- `tutoruia` → `pluginname` (Moodle standard)
- `opentutoria` → `open` (simpler)
- `closetutoria` → `close` (simpler)
- Added error strings with proper formatting placeholders

#### Hook Implementation
- **Removed**: AI course/activity button injection (belongs in local_datacurso)
- **Removed**: Course session checking (belongs in local_datacurso)
- **Kept**: Only Tutor-IA chat functionality
- **Result**: Cleaner, focused hook with single responsibility

### Removed

- **Dependencies on datacurso classes**: No longer uses ai_course, streaming_helper, or other datacurso-specific classes
- **Activity/Course AI buttons**: Not part of Tutor-IA functionality
- **Legacy code**: Removed unused tutor_ia_drawer.js and tutor_ia_trigger.mustache references

### Security

- **Input sanitization**: All user input sanitized before sending to API (sanitizeString method)
- **Message length limits**: 4000 characters per user message, 10000 characters per AI response
- **Capability checks**: `local/dttutor:use` capability required for all web services
- **Token authentication**: Bearer token authentication for all API requests
- **XSS prevention**: Using .textContent instead of .innerHTML for message display
- **HTTPS enforcement**: PARAM_URL validation for API URL configuration

### Performance

- **Session caching**: Reduces API calls by caching sessions with intelligent TTL
- **Lazy loading**: Drawer only rendered on course pages, not globally
- **Efficient streaming**: EventSource reuses single connection for entire message
- **CSS animations**: Hardware-accelerated transforms for smooth drawer animations
- **Minimal DOM manipulation**: Efficient token appending using textContent

### Known Issues

- **Browser compatibility**: EventSource not supported in IE11 (use polyfill if needed)
- **Session persistence**: Sessions stored in application cache, cleared on cache purge
- **Conflict with datacurso**: Cannot run both Tutor-IA implementations simultaneously (disable one)

### Migration Notes

When upgrading from local_datacurso's embedded Tutor-IA:

1. **Disable old chat**: Set `local_datacurso/enablechat` to '0'
2. **Install plugin**: Extract to `local/dttutor/` and run upgrade
3. **Migrate settings**: Run `php local/dttutor/cli/migrate_from_datacurso.php`
4. **Purge caches**: Run `php admin/cli/purge_caches.php`
5. **Test**: Verify drawer opens and chat works in a course

### Dependencies

- **Moodle**: >= 4.5 (2024042200)
- **PHP**: >= 7.4
- **External API**: Tutor-IA API (Datacurso) with SSE streaming support
- **JavaScript**: ES6 EventSource API
- **Moodle Core Modules**: jquery, core/ajax, core/notification, core/pubsub

### Upgrade Path

**From local_datacurso embedded Tutor-IA**:
- Database: No migration needed (no custom tables)
- Files: Copy avatars, update references
- Settings: Use migration script
- Templates: Already migrated
- JavaScript: Already migrated
- Hooks: New hook registration, remove old one

**Future versions**:
- Version numbers follow YYYYMMDDXX format (Moodle standard)
- Minor updates: XX increment (e.g., 2025100701)
- Major updates: Date increment (e.g., 2025100800)

---

## Version History Summary

| Version | Date       | Description                                                |
|---------|------------|--------------------------------------------------------|
| 2.0.3   | 2026-02-02 | Course synchronization validation & API metadata fixes |
| 2.0.2   | 2026-01-23 | Code cleanup - removed redundant permission checks     |
| 2.0.1   | 2026-01-22 | Security fix and extended permissions to all users     |
| 2.0.0   | 2025-12-30 | Terminology change (indexing → synchronization), removed markdown & debug |
| 1.9.0   | 2025-12-01 | Debug mode and enhanced error handling for license/credits |
| 1.8.2   | 2025-12-01 | Code cleanup - reduced redundant comments in JS        |
| 1.8.1   | 2025-11-28 | Text selection performance optimization                |
| 1.8.0   | 2025-11-17 | Text selection context feature                         |
| 1.0.0   | 2025-10-07 | Initial release - migrated from local_datacurso        |

---

## Contributing

When adding entries to this changelog:

1. Follow the format: `### [Type]` where Type is Added/Changed/Deprecated/Removed/Fixed/Security
2. Use present tense ("Add feature" not "Added feature")
3. Include issue/PR numbers where applicable: `- Fixed drawer width (#123)`
4. Keep descriptions clear and concise
5. Add breaking changes to a `### Breaking Changes` section
6. Document upgrade notes under `### Migration Notes`

---

**Legend**:
- **Added**: New features
- **Changed**: Changes in existing functionality
- **Deprecated**: Soon-to-be removed features
- **Removed**: Removed features
- **Fixed**: Bug fixes
- **Security**: Vulnerability fixes
