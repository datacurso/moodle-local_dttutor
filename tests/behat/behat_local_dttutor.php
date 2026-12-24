<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Page resolvers for local_dttutor.
 *
 * @package    local_dttutor
 * @category   test
 * @copyright  2026 Datacurso
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class behat_local_dttutor extends behat_base {
    /**
     * Convert page names to URLs for steps like "I am on the "C1" "local_dttutor > course management" page".
     *
     * Recognised page types:
     *  - "course management": the per-course tutor page. Identifier: the course shortname.
     *
     * @param string $type Identifies the page type.
     * @param string $identifier Identifies the particular page.
     * @return moodle_url The page URL.
     */
    protected function resolve_page_instance_url(string $type, string $identifier): moodle_url {
        global $DB;

        switch (strtolower($type)) {
            case 'course management':
                $courseid = $DB->get_field('course', 'id', ['shortname' => $identifier], MUST_EXIST);
                return new moodle_url('/local/dttutor/manage.php', ['id' => $courseid]);

            default:
                throw new Exception('Unrecognised local_dttutor page type "' . $type . '".');
        }
    }

    /**
     * Sets the state of the tutor kept by the Datacurso AI provider, for the site or for one tenant.
     *
     * The tutor has no switch of its own: the provider keeps whether it is enabled, per tenant. Without a tenant
     * the site default is set, which applies to every user that does not belong to a tenant.
     *
     * @Given /^the tutor is (enabled|disabled) in the Datacurso AI provider$/
     * @param string $state Either "enabled" or "disabled".
     */
    public function the_tutor_is_in_the_datacurso_ai_provider(string $state): void {
        \aiprovider_datacurso\local\plugin_settings::set_enabled('local_dttutor', $state === 'enabled', null);
    }

    /**
     * Point the AI provider at the local stub of the AI service, so that nothing leaves the test site.
     *
     * The region of the licence is recorded as already known: otherwise the provider asks the shop for
     * it, at its public address, before the first request. Run it after the AI provider is configured.
     *
     * @Given /^the tutor is served by the local AI service stub$/
     */
    public function the_tutor_is_served_by_the_local_ai_service_stub(): void {
        global $CFG;

        // The test site is served over HTTP, which the provider only allows for development.
        set_config('aiprovider_datacurso_allow_insecure_transport', 1);
        $url = $CFG->wwwroot . '/local/dttutor/tests/behat/fixtures/ai_service_stub.php';
        set_config('devservicesurl', $url, 'aiprovider_datacurso');
        set_config('devservicesurleu', $url, 'aiprovider_datacurso');
        set_config('licenseregion', '0', 'aiprovider_datacurso');
        set_config('licenseregion_key', \aiprovider_datacurso\local\license_region::fingerprint(), 'aiprovider_datacurso');
        set_config('licenseregion_checked', time(), 'aiprovider_datacurso');
    }
}
