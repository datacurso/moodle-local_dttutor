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
 * Course knowledge pre-loader for the AI chat proxy.
 *
 * Builds a compact, deterministic snapshot of the course and the activities the
 * requesting user can see (structure, dates, time limits, max grades and how far
 * the user has got) and, only when the administrator enables
 * local_dttutor/include_grades, that user's own released grades, so the model can
 * answer course/activity questions from a single, pre-authorised context block.
 * Gathering this in PHP costs zero tokens.
 *
 * @package    local_dttutor
 * @copyright  2026 Datacurso
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace local_dttutor\proxy;

/**
 * Builds the pre-loaded course knowledge block for the system message.
 */
class context_preloader {
    /** @var int Activities listed at most, unless the administrator configures another limit. */
    public const DEFAULT_MAX_ACTIVITIES = 100;

    /** @var int Seconds a block built without the documents of the course is kept before retrying. */
    public const INCOMPLETE_TTL = 300;

    /**
     * Instance fields that represent activity dates, mapped to a short label.
     *
     * Ordered opening dates first so that a reader follows the life of the activity.
     *
     * @var array
     */
    private const DATE_FIELDS = [
        'allowsubmissionsfromdate' => 'opens',
        'timeopen'                 => 'opens',
        'available'                => 'opens',
        'openingtime'              => 'opens',
        'timeavailablefrom'        => 'available from',
        'submissionstart'          => 'submissions open',
        'assessmentstart'          => 'assessment opens',
        'duedate'                  => 'due',
        'timedue'                  => 'due',
        'deadline'                 => 'due',
        'submissionend'            => 'submissions close',
        'assessmentend'            => 'assessment closes',
        'timeclose'                => 'closes',
        'closingtime'              => 'closes',
        'timeavailableto'          => 'available until',
        'timeavailableuntil'       => 'available until',
        'cutoffdate'               => 'cutoff',
    ];

    /**
     * @var array Areas holding the documents the teaching side attached, by activity type.
     *
     * Only areas written by whoever teaches the course are listed. A submission, a forum
     * attachment or anything else a student uploads belongs to that person and is never named.
     */
    private const FILE_AREAS = [
        'resource' => ['mod_resource', 'content'],
        'folder' => ['mod_folder', 'content'],
        'assign' => ['mod_assign', 'introattachment'],
    ];

    /**
     * @var string Said of an activity whose type carries dates when the course set none.
     *
     * Silence would be read as a gap in what the tutor was told, and it would answer that it does
     * not have the dates. This says the opposite and is the truth: there is no date to give.
     */
    private const NO_DATES = 'no dates set';

    /** @var array Instance fields that represent a duration in seconds, mapped to a short label. */
    private const DURATION_FIELDS = [
        'timelimit' => 'time limit',
    ];

    /**
     * Build the pre-loaded course knowledge block.
     *
     * @param int $courseid Course id.
     * @param int $userid User the knowledge is built for.
     * @param array $context Client context (unused for now, kept for future use).
     * @return string The knowledge block, or an empty string when there is nothing to say.
     */
    public static function build(int $courseid, int $userid, array $context = []): string {
        if ($courseid <= 1) {
            return '';
        }

        try {
            $course = get_course($courseid);
        } catch (\Throwable $e) {
            return '';
        }

        $static = self::get_static_block($course, $userid);
        if ($static === '') {
            return '';
        }

        $progress = self::get_progress_block($course, $userid);

        $student = '';
        if (get_config('local_dttutor', 'include_grades')) {
            $student = self::get_student_block($course, $userid);
        }

        return $static . $progress . $student;
    }

    /**
     * Number of activities the block may list.
     *
     * @return int
     */
    private static function max_activities(): int {
        $configured = (int)get_config('local_dttutor', 'max_activities');
        return $configured > 0 ? $configured : self::DEFAULT_MAX_ACTIVITIES;
    }

    /**
     * The cached static block for this course and user, rebuilt when the course changes.
     *
     * @param \stdClass $course
     * @param int $userid
     * @return string
     */
    private static function get_static_block(\stdClass $course, int $userid): string {
        $cache    = \cache::make('local_dttutor', 'course_knowledge');
        $cachekey = \local_dttutor\local\cached_text::knowledge_key((int)$course->id, $userid);
        $stamp    = self::content_stamp((int)$course->id);
        $settings = self::settings_stamp();

        $now = \core\di::get(\core\clock::class)->time();

        $cached = $cache->get($cachekey);
        if (
            is_array($cached)
            && (int)($cached['cacherev'] ?? -1) === (int)$course->cacherev
            && (int)($cached['contentstamp'] ?? -1) === $stamp
            && ($cached['settings'] ?? '') === $settings
            && ((int)($cached['expires'] ?? 0) === 0 || (int)$cached['expires'] > $now)
        ) {
            return (string)$cached['text'];
        }

        $text = self::build_static_block($course, $userid, $complete);
        $cache->set($cachekey, [
            'cacherev' => (int)$course->cacherev,
            'contentstamp' => $stamp,
            'settings' => $settings,
            'text' => $text,
            // The documents could not be read. Kept for a day, the block would leave them out long
            // after the service is back; not kept at all, every question would send them again
            // only to fail. It is kept for a few minutes and then built again.
            'expires' => $complete ? 0 : $now + self::INCOMPLETE_TTL,
        ]);
        return $text;
    }

    /**
     * A stamp of the settings that decide what the block carries.
     *
     * A site that stops sending the course material expects it to stop with the next question, not
     * when the block kept for each user expires.
     *
     * @return string
     */
    private static function settings_stamp(): string {
        return implode('|', [
            (int)activity_content::is_enabled(),
            activity_content::chars_per_activity(),
            activity_content::chars_total(),
            (int)file_content::is_enabled(),
            file_content::chars_per_file(),
            self::max_activities(),
        ]);
    }

    /**
     * A stamp that changes when course material changes outside the form of an activity.
     *
     * Editing an activity rebuilds the cache of the course, so its text can never go stale. The
     * chapters of a book are edited by their own pages, which do not, and a corrected chapter
     * would otherwise keep travelling for a day. Only worked out when material is being sent.
     *
     * @param int $courseid
     * @return int Latest modification of the material, or 0 when there is none to watch.
     */
    private static function content_stamp(int $courseid): int {
        global $DB;

        if (!activity_content::is_enabled()) {
            return 0;
        }

        $sql = "SELECT MAX(bc.timemodified)
                  FROM {book_chapters} bc
                  JOIN {book} b ON b.id = bc.bookid
                 WHERE b.course = :courseid";

        try {
            return (int)$DB->get_field_sql($sql, ['courseid' => $courseid]);
        } catch (\Throwable $e) {
            return 0;
        }
    }

    /**
     * Build the course and activity part of the block.
     *
     * @param \stdClass $course
     * @param int $userid
     * @param bool|null $complete Set to false when the documents of the course could not be read.
     * @return string
     */
    private static function build_static_block(\stdClass $course, int $userid, ?bool &$complete = null): string {
        global $DB, $CFG;
        require_once($CFG->libdir . '/gradelib.php');

        $modinfo = get_fast_modinfo($course, $userid);
        $gradeitems = self::get_grade_items((int)$course->id);

        $lines = [];
        $lines[] = 'COURSE KNOWLEDGE (already retrieved for you — use it to answer directly '
            . 'whenever it contains the answer):';
        $lines[] = '- Course: ' . format_string($course->fullname) . ' (id ' . (int)$course->id . ')';

        $summary = trim(html_to_text((string)$course->summary, 0, false));
        if ($summary !== '') {
            $lines[] = '- Summary: ' . $summary;
        }

        $max = self::max_activities();
        $withcontent = activity_content::is_enabled();
        $budget = $withcontent ? activity_content::chars_total() : 0;

        $activitylines = [];
        $omitted = 0;
        $activitycount = 0;
        $contentcut = false;

        $withdocuments = self::activities_with_documents($modinfo);
        $complete = file_content::prefetch($modinfo, $withdocuments);

        // Half of the budget is kept for the documents and shared out between the activities
        // holding them. Handed out in order, the descriptions before a document, or the first
        // folder of a course, would take it all and leave the rest unread.
        $documentholders = 0;
        foreach ($withdocuments as $cmid) {
            if (file_content::has_text($modinfo, $cmid)) {
                $documentholders++;
            }
        }
        $documentbudget = $documentholders > 0 ? intdiv($budget, 2) : 0;
        $budget -= $documentbudget;

        foreach ($modinfo->get_cms() as $cm) {
            if ($cm->deletioninprogress || $cm->modname === 'label') {
                continue;
            }

            // An activity the user cannot open yet is announced with its condition and nothing else:
            // the student sees it greyed out on the course page and asks about it.
            $locked = !$cm->uservisible;
            if ($locked && !self::is_announced_as_locked($cm)) {
                continue;
            }

            if ($activitycount >= $max) {
                $omitted++;
                continue;
            }
            $activitycount++;

            $record = self::get_instance_record($DB, $cm->modname, (int)$cm->instance);

            // The material of an activity the user cannot open yet never travels: what is announced
            // about it is its name and the condition that releases it.
            $content = '';
            $documents = [];
            if ($withcontent && !$locked) {
                $content = activity_content::extract($cm, $record, $budget);
                $budget -= \core_text::strlen($content);
                if ($documentholders > 0 && file_content::has_text($modinfo, (int)$cm->id)) {
                    $share = intdiv($documentbudget, $documentholders--);
                    $documents = file_content::documents_of($modinfo, (int)$cm->id, $share);
                }
                if ($documents !== []) {
                    $documenttext = implode("\n", $documents);
                    $documentbudget -= \core_text::strlen($documenttext);
                    $content = $content === '' ? $documenttext : $content . "\n" . $documenttext;
                }
            }

            $activitylines[] = '  - ' . implode(' | ', self::describe_activity(
                $course,
                $modinfo,
                $cm,
                $locked,
                $gradeitems,
                $record,
                array_keys($documents)
            ));

            if ($content === '') {
                continue;
            }

            $contentcut = $contentcut || str_ends_with($content, activity_content::TRUNCATION_MARK);
            foreach (explode("\n", $content) as $contentline) {
                $activitylines[] = '      ' . $contentline;
            }
        }

        if (!empty($activitylines)) {
            $lines[] = '- Activities (' . $activitycount . '):';
            $lines   = array_merge($lines, $activitylines);
        }
        if ($omitted > 0) {
            $lines[] = '- ' . $omitted . ' further activities are not listed here. Say so if the answer '
                . 'might be among them, and point the student at the course page.';
        }
        if ($withcontent && ($contentcut || $budget + $documentbudget <= 0)) {
            $lines[] = '- The material above is abridged. Answer from what is here, and say that you '
                . 'are working from an extract when the question needs more of it.';
        }

        return implode("\n", $lines) . "\n";
    }

    /**
     * The activities of a course that keep documents, in the order they are listed.
     *
     * @param \course_modinfo $modinfo
     * @return int[] Course module ids.
     */
    private static function activities_with_documents(\course_modinfo $modinfo): array {
        $cmids = [];
        foreach ($modinfo->get_cms() as $cm) {
            [$component] = self::file_area_of($cm->modname);
            if ($component !== null && $cm->uservisible && !$cm->deletioninprogress) {
                $cmids[] = (int)$cm->id;
            }
        }
        return $cmids;
    }

    /**
     * Whether an activity the user cannot open is still shown to them on the course page.
     *
     * @param \cm_info $cm
     * @return bool
     */
    private static function is_announced_as_locked(\cm_info $cm): bool {
        return $cm->is_visible_on_course_page() && trim((string)$cm->availableinfo) !== '';
    }

    /**
     * The parts describing one activity.
     *
     * @param \stdClass $course
     * @param \course_modinfo $modinfo
     * @param \cm_info $cm
     * @param bool $locked Whether the user cannot open the activity yet.
     * @param array $gradeitems Grade items of the course indexed by module and instance.
     * @param \stdClass|null $record The instance record of the activity, or null when unreadable.
     * @param string[] $readfiles Names of the documents whose text travels with the activity.
     * @return string[]
     */
    private static function describe_activity(
        \stdClass $course,
        \course_modinfo $modinfo,
        \cm_info $cm,
        bool $locked,
        array $gradeitems,
        ?\stdClass $record,
        array $readfiles = []
    ): array {
        $parts = [];
        $parts[] = '[' . $cm->modname . ']';
        $parts[] = format_string($cm->name);
        $parts[] = '(cmid ' . (int)$cm->id . ', instance ' . (int)$cm->instance . ')';

        $sectionname = trim((string)$modinfo->get_section_info($cm->sectionnum)->name);
        if ($sectionname === '') {
            $sectionname = get_section_name($course, $cm->sectionnum);
        }
        if ($sectionname !== '') {
            $parts[] = "section '" . $sectionname . "'";
        }

        if ($locked) {
            // Nothing else is disclosed about an activity the user cannot open.
            $parts[] = 'not available yet: ' . trim(html_to_text((string)$cm->availableinfo, 0, false));
            return $parts;
        }

        $dates = self::extract_dates($record);
        if ($dates !== '') {
            $parts[] = $dates;
        }

        $durations = self::extract_durations($record);
        if ($durations !== '') {
            $parts[] = $durations;
        }

        $item = $gradeitems[$cm->modname . '|' . (int)$cm->instance] ?? null;
        if ($item !== null && (float)$item->grademax > 0) {
            $parts[] = 'max grade ' . format_float((float)$item->grademax, (int)$item->get_decimals());
        }

        $files = self::describe_files($cm, $readfiles);
        if ($files !== '') {
            $parts[] = $files;
        }

        return $parts;
    }

    /**
     * Where an activity keeps the documents the teaching side attached.
     *
     * @param string $modname Activity type.
     * @return array{0: string|null, 1: string|null} Component and file area, or nulls when the
     *                                               type keeps no documents of its own.
     */
    public static function file_area_of(string $modname): array {
        return self::FILE_AREAS[$modname] ?? [null, null];
    }

    /**
     * The documents attached to an activity whose text does not travel, named but not read.
     *
     * Naming them is what lets the tutor answer that a question is about a document it cannot
     * open, instead of guessing from the description of the activity. A document that was read
     * but left out for want of budget is named too: keeping quiet about it would hide it.
     *
     * @param \cm_info $cm
     * @param string[] $readfiles Names of the documents whose text travels with the activity.
     * @return string
     */
    private static function describe_files(\cm_info $cm, array $readfiles): string {
        [$component, $filearea] = self::file_area_of($cm->modname);
        if ($component === null) {
            return '';
        }

        try {
            $files = get_file_storage()->get_area_files(
                \context_module::instance((int)$cm->id)->id,
                $component,
                $filearea,
                false,
                'filename',
                false
            );
        } catch (\Throwable $e) {
            return '';
        }

        $names = [];
        foreach ($files as $file) {
            if (in_array($file->get_filename(), $readfiles, true)) {
                // Its text travels further down, so naming it here as unreadable would lie.
                continue;
            }
            $names[] = $file->get_filename() . ' (' . display_size($file->get_filesize()) . ')';
        }

        return empty($names) ? '' : 'files not readable by you: ' . implode(', ', $names);
    }

    /**
     * The instance record of an activity, or null when it cannot be read.
     *
     * @param \moodle_database $db
     * @param string $modname
     * @param int $instance
     * @return \stdClass|null
     */
    private static function get_instance_record(\moodle_database $db, string $modname, int $instance): ?\stdClass {
        try {
            $record = $db->get_record($modname, ['id' => $instance]);
        } catch (\Throwable $e) {
            return null;
        }
        return $record ?: null;
    }

    /**
     * The dates configured for an activity, or the fact that it has none.
     *
     * An activity whose type has no date fields at all, a page or a folder, says nothing. One that
     * could have dates and has none says so, because the tutor cannot otherwise tell a course that
     * set no deadline from a question it was given no data to answer.
     *
     * @param \stdClass|null $record
     * @return string
     */
    private static function extract_dates(?\stdClass $record): string {
        if ($record === null) {
            return '';
        }

        $found = [];
        $carriesdates = false;
        foreach (self::DATE_FIELDS as $field => $label) {
            if (!property_exists($record, $field)) {
                continue;
            }
            $carriesdates = true;
            if ((int)$record->$field > 0) {
                $found[] = $label . ': ' . userdate((int)$record->$field);
            }
        }

        if ($found !== []) {
            return implode(', ', $found);
        }
        return $carriesdates ? self::NO_DATES : '';
    }

    /**
     * The time the user has to complete an activity once started.
     *
     * @param \stdClass|null $record
     * @return string
     */
    private static function extract_durations(?\stdClass $record): string {
        if ($record === null) {
            return '';
        }

        $found = [];
        foreach (self::DURATION_FIELDS as $field => $label) {
            if (!empty($record->$field) && (int)$record->$field > 0) {
                $found[] = $label . ': ' . format_time((int)$record->$field);
            }
        }
        return empty($found) ? '' : implode(', ', $found);
    }

    /**
     * How far the user has got with the course: what they submitted and what they completed.
     *
     * Never cached: unlike the structure of the course, this changes with every submission the
     * user makes, and an answer about what is left to hand in has to be current.
     *
     * @param \stdClass $course
     * @param int $userid
     * @return string
     */
    private static function get_progress_block(\stdClass $course, int $userid): string {
        global $DB;

        if ($userid <= 0) {
            return '';
        }

        try {
            $modinfo = get_fast_modinfo($course, $userid);
        } catch (\Throwable $e) {
            return '';
        }
        $completion = new \completion_info($course);

        $lines = [];
        foreach ($modinfo->get_cms() as $cm) {
            if (!$cm->uservisible || $cm->deletioninprogress || $cm->modname === 'label') {
                continue;
            }
            $states = self::extract_progress($DB, $cm, $completion, $userid);
            if ($states !== '') {
                $lines[] = '  - ' . format_string($cm->name) . ': ' . $states;
            }
        }

        if (empty($lines)) {
            return '';
        }

        return "\nYOUR PROGRESS (current user):\n" . implode("\n", $lines) . "\n";
    }

    /**
     * How far the user has got with one activity: submitted, completed, or nothing worth saying.
     *
     * @param \moodle_database $db
     * @param \cm_info $cm
     * @param \completion_info $completion
     * @param int $userid
     * @return string
     */
    private static function extract_progress(
        \moodle_database $db,
        \cm_info $cm,
        \completion_info $completion,
        int $userid
    ): string {
        $states = [];

        if ($cm->modname === 'assign') {
            $submitted = $db->record_exists('assign_submission', [
                'assignment' => (int)$cm->instance,
                'userid' => $userid,
                'status' => 'submitted',
                'latest' => 1,
            ]);
            $states[] = $submitted ? 'submitted' : 'not submitted';
        }

        if ($completion->is_enabled($cm) != COMPLETION_TRACKING_NONE) {
            try {
                $data = $completion->get_data($cm, false, $userid);
                $states[] = in_array((int)$data->completionstate, [COMPLETION_COMPLETE, COMPLETION_COMPLETE_PASS], true)
                    ? 'completed'
                    : 'not completed';
            } catch (\Throwable $e) {
                unset($e);
            }
        }

        return empty($states) ? '' : implode(', ', $states);
    }

    /**
     * Grade items of the course, indexed by module name and instance.
     *
     * Read once for the whole course instead of once per activity and message.
     *
     * @param int $courseid
     * @return array
     */
    private static function get_grade_items(int $courseid): array {
        $items = [];
        try {
            $all = \grade_item::fetch_all(['courseid' => $courseid, 'itemtype' => 'mod']);
        } catch (\Throwable $e) {
            return [];
        }
        foreach ($all ?: [] as $item) {
            $items[$item->itemmodule . '|' . (int)$item->iteminstance] = $item;
        }
        return $items;
    }

    /**
     * Build the part of the block with the grades of the user.
     *
     * @param \stdClass $course
     * @param int $userid
     * @return string
     */
    private static function get_student_block(\stdClass $course, int $userid): string {
        global $CFG;

        if ($userid <= 0) {
            return '';
        }
        require_once($CFG->libdir . '/gradelib.php');

        try {
            $modinfo = get_fast_modinfo($course, $userid);
        } catch (\Throwable $e) {
            return '';
        }

        $gradeitems = self::get_grade_items((int)$course->id);
        $usergrades = self::get_user_grades((int)$course->id, $userid);
        $seehidden = has_capability('moodle/grade:viewhidden', \context_course::instance((int)$course->id), $userid);

        $gradelines = [];
        foreach ($modinfo->get_cms() as $cm) {
            if (!$cm->uservisible || $cm->deletioninprogress || $cm->modname === 'label') {
                continue;
            }
            $item = $gradeitems[$cm->modname . '|' . (int)$cm->instance] ?? null;
            if ($item === null) {
                continue;
            }
            $grade = self::describe_grade($item, $usergrades[(int)$item->id] ?? null, $seehidden);
            if ($grade !== '') {
                $gradelines[] = '  - ' . format_string($cm->name) . ': ' . $grade;
            }
        }

        if (empty($gradelines)) {
            return '';
        }

        $coursegrade = self::extract_course_grade((int)$course->id, $userid, $usergrades, $seehidden);
        $header = "\nYOUR GRADES (current student, user id {$userid}):";
        if ($coursegrade !== '') {
            $header .= "\n  - Course total: " . $coursegrade;
        }

        return $header . "\n" . implode("\n", $gradelines) . "\n";
    }

    /**
     * Every grade of the user in the course, indexed by grade item id.
     *
     * Read in one go instead of once per activity and message.
     *
     * @param int $courseid
     * @param int $userid
     * @return array
     */
    private static function get_user_grades(int $courseid, int $userid): array {
        global $DB;

        $sql = "SELECT gg.*
                  FROM {grade_grades} gg
                  JOIN {grade_items} gi ON gi.id = gg.itemid
                 WHERE gi.courseid = :courseid
                   AND gg.userid = :userid";

        $grades = [];
        try {
            $records = $DB->get_records_sql($sql, ['courseid' => $courseid, 'userid' => $userid]);
        } catch (\Throwable $e) {
            return [];
        }
        foreach ($records as $record) {
            $grades[(int)$record->itemid] = new \grade_grade($record, false);
        }
        return $grades;
    }

    /**
     * Describe one grade of the user, or nothing when the user is not meant to see it yet.
     *
     * A grade hidden by the teacher, or one still held by the marking workflow, never leaves the
     * site: the student would learn through the chat a mark that is not in their gradebook.
     *
     * @param \grade_item $item
     * @param \grade_grade|null $grade
     * @param bool $seehidden Whether the user may see hidden grades.
     * @return string
     */
    private static function describe_grade(\grade_item $item, ?\grade_grade $grade, bool $seehidden): string {
        if ($grade === null) {
            return '';
        }

        // Handing over the item that is already in memory: left to itself, a grade fetches its own
        // item from the database, which would be one query per gradable activity and per message.
        $grade->grade_item = $item;

        if (!$seehidden && $grade->is_hidden()) {
            return '';
        }
        if ($grade->finalgrade === null) {
            return 'not graded yet';
        }

        $decimals = (int)$item->get_decimals();
        $value    = format_float((float)$grade->finalgrade, $decimals);
        if ((float)$item->grademax > 0) {
            return $value . ' / ' . format_float((float)$item->grademax, $decimals);
        }
        return $value;
    }

    /**
     * The course total of the user, as their own gradebook shows it ({@see course_total}).
     *
     * @param int $courseid
     * @param int $userid
     * @param array $usergrades Grades of the user indexed by grade item id.
     * @param bool $seehidden
     * @return string
     */
    private static function extract_course_grade(
        int $courseid,
        int $userid,
        array $usergrades,
        bool $seehidden
    ): string {
        try {
            $item = \grade_item::fetch_course_item($courseid);
        } catch (\Throwable $e) {
            return '';
        }
        if (!$item) {
            return '';
        }

        $total = course_total::as_seen_by($item, $userid, $usergrades, $seehidden);
        if ($total === null) {
            return '';
        }

        $decimals = (int)$item->get_decimals();
        $value    = format_float($total['grade'], $decimals);
        if ($total['grademax'] > 0) {
            return $value . ' / ' . format_float($total['grademax'], $decimals);
        }
        return $value;
    }
}
