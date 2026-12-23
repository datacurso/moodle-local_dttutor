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
 * Settings for the Tutor-IA plugin.
 *
 * @package    local_dttutor
 * @copyright  2025 Datacurso
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

// Load custom admin settings.
require_once($CFG->dirroot . '/local/dttutor/classes/admin_settings/admin_setting_avatar_selector.php');
require_once($CFG->dirroot . '/local/dttutor/classes/admin_settings/admin_setting_custom_avatar.php');
require_once($CFG->dirroot . '/local/dttutor/classes/admin_settings/admin_setting_position_preview.php');

if ($hassiteconfig) {
    $settings = new admin_settingpage('local_dttutor', get_string('pluginname', 'local_dttutor'));
    $ADMIN->add('localplugins', $settings);

    // Recent failures of the AI service.
    $failures = \local_dttutor\local\service_status::get_recent_failures();
    if (!empty($failures)) {
        $settings->add(new admin_setting_description(
            'local_dttutor/recentfailures',
            get_string('recent_failures', 'local_dttutor'),
            html_writer::div(
                get_string('recent_failures_desc', 'local_dttutor', $failures),
                'alert alert-warning'
            )
        ));
    }

    // Nothing bounds the questions of a user when the request limits of the tutor are off (DTT-SEC-006-R1).
    $usagelimitwarning = \local_dttutor\local\usage_limit_status::warning();
    if ($usagelimitwarning !== null) {
        $settings->add(new admin_setting_description(
            'local_dttutor/usagelimitwarning',
            get_string('usage_limit', 'local_dttutor'),
            html_writer::div($usagelimitwarning, 'alert alert-warning')
        ));
    }

    // Avatar Selection.
    $settings->add(
        new admin_setting_configcheckbox(
            'local_dttutor/enabled_by_default',
            get_string('enabled_by_default', 'local_dttutor'),
            get_string('enabled_by_default_desc', 'local_dttutor'),
            '0'
        )
    );

    $settings->add(
        new admin_setting_configtext(
            'local_dttutor/retention_days',
            get_string('retention_days', 'local_dttutor'),
            get_string('retention_days_desc', 'local_dttutor'),
            \local_dttutor\task\purge_old_conversations::SERVICE_RETENTION_DAYS,
            PARAM_INT
        )
    );

    $settings->add(new admin_setting_heading(
        'local_dttutor/avatarsettings',
        get_string('avatar', 'local_dttutor'),
        ''
    ));

    // Visual avatar selector with previews.
    $settings->add(
        new \local_dttutor\admin_settings\admin_setting_avatar_selector(
            'local_dttutor/avatar',
            get_string('avatar', 'local_dttutor'),
            get_string('avatar_desc', 'local_dttutor'),
            '01'
        )
    );

    // Custom avatar upload.
    $settings->add(
        new \local_dttutor\admin_settings\admin_setting_custom_avatar(
            'local_dttutor/customavatar',
            get_string('customavatar', 'local_dttutor'),
            get_string('customavatar_desc', 'local_dttutor')
        )
    );

    // Avatar Position with Preview.
    $settings->add(
        new \local_dttutor\admin_settings\admin_setting_position_preview(
            'local_dttutor/avatar_position_data',
            get_string('avatar_position', 'local_dttutor'),
            get_string('avatar_position_desc', 'local_dttutor'),
            '{"preset":"right","x":"2rem","y":"6rem","drawerside":"right","xref":"right","yref":"bottom"}'
        )
    );

    // Tutor Customization Section.
    $settings->add(new admin_setting_heading(
        'local_dttutor/tutorcustomization',
        get_string('tutorcustomization', 'local_dttutor'),
        ''
    ));

    // Welcome Message with Placeholder Support.
    $settings->add(
        new admin_setting_configtextarea(
            'local_dttutor/welcomemessage',
            get_string('welcomemessage_setting', 'local_dttutor'),
            get_string('welcomemessage_setting_desc', 'local_dttutor'),
            get_string('welcomemessage_default', 'local_dttutor'),
            PARAM_TEXT
        )
    );

    // Tutor Name Display.
    $settings->add(
        new admin_setting_configtext(
            'local_dttutor/tutorname',
            get_string('tutorname_setting', 'local_dttutor'),
            get_string('tutorname_setting_desc', 'local_dttutor'),
            get_string('tutorname_default', 'local_dttutor'),
            PARAM_TEXT
        )
    );

    // Custom Prompt for AI Tutor.
    $settings->add(
        new admin_setting_configtextarea(
            'local_dttutor/custom_prompt',
            get_string('custom_prompt', 'local_dttutor'),
            get_string('custom_prompt_desc', 'local_dttutor'),
            '',
            PARAM_TEXT
        )
    );

    // How much of a course travels, and how many documents, is no longer asked of the
    // administrator: the values in the code are the ones in force. Whether the material travels
    // at all stays on the page, because that one is not a matter of tuning: it decides whether the
    // text of a course leaves the platform, and whoever answers for the data of a site has to be
    // able to say no without editing code.
    $settings->add(
        new admin_setting_configcheckbox(
            'local_dttutor/include_content',
            get_string('include_content', 'local_dttutor'),
            get_string('include_content_desc', 'local_dttutor'),
            '0'
        )
    );

    $settings->add(
        new admin_setting_configtext(
            'local_dttutor/response_target_seconds',
            get_string('response_target_seconds', 'local_dttutor'),
            get_string('response_target_seconds_desc', 'local_dttutor'),
            \local_dttutor\local\response_time::DEFAULT_TARGET_SECONDS,
            PARAM_INT
        )
    );

    // Messages one conversation accepts: the answers do not pass through the provider, which counts
    // only the start of a conversation, so each conversation is bounded here (DTT-SEC-006-R1).
    $settings->add(
        new admin_setting_configtext(
            'local_dttutor/maxconversationmessages',
            get_string('maxconversationmessages_setting', 'local_dttutor'),
            get_string('maxconversationmessages_setting_desc', 'local_dttutor'),
            \local_dttutor\proxy\conversation_gate::DEFAULT_MAX_MESSAGES,
            PARAM_INT
        )
    );

    // Cumulative quota per user, course and day, reserved before the service is contacted (DTT-SEC-006-R1).
    $settings->add(
        new admin_setting_configtext(
            'local_dttutor/maxdailymessages',
            get_string('maxdailymessages_setting', 'local_dttutor'),
            get_string('maxdailymessages_setting_desc', 'local_dttutor'),
            \local_dttutor\proxy\daily_quota::DEFAULT_MAX_MESSAGES,
            PARAM_INT
        )
    );

    // Send the student's own grades to the AI service (opt-in, data minimisation).
    $settings->add(
        new admin_setting_configcheckbox(
            'local_dttutor/include_grades',
            get_string('include_grades', 'local_dttutor'),
            get_string('include_grades_desc', 'local_dttutor'),
            '0'
        )
    );
}
