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
 * German language strings for Tutor-IA plugin.
 *
 * @package    local_dttutor
 * @copyright  2025 Datacurso
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['avatar'] = 'KI-Tutor Avatar';
$string['avatar_desc'] = 'Wählen Sie den Avatar, der auf der schwebenden Chat-Schaltfläche des KI-Tutors angezeigt werden soll. Wenn keiner ausgewählt ist oder die Datei nicht existiert, wird standardmäßig Avatar 1 verwendet.';
$string['avatar_position'] = 'Avatar-Position';
$string['avatar_position_desc'] = 'Konfigurieren Sie, wo die schwebende Avatar-Schaltfläche angezeigt werden soll. Wählen Sie eine voreingestellte Eckposition oder passen Sie die genauen X,Y-Koordinaten an. Die Live-Vorschau zeigt, wie es aussehen wird.';
$string['cachedef_course_knowledge'] = 'Cache für vorgeladenes Kurswissen, das vom Chat verwendet wird';
$string['cachedef_sessions'] = 'Cache für die Chat-Sitzungskennungen des KI-Tutors';
$string['char'] = 'Zeichen';
$string['chars'] = 'Zeichen';
$string['check_usage_limit'] = 'Nutzungslimit des KI-Tutors';
$string['check_usage_limit_disabled'] = 'Der KI-Tutor ist ausgeschaltet.';
$string['check_usage_limit_ok'] = 'Ein Anfragelimit des Datacurso-KI-Anbieters begrenzt die Fragen, die eine Person an den KI-Tutor senden kann.';
$string['check_usage_limit_unbounded'] = 'Kein Limit begrenzt die Fragen, die eine Person an den KI-Tutor senden kann.';
$string['check_usage_limit_unknown'] = 'Die Anfragelimits des KI-Tutors können nicht gelesen werden.';
$string['clear_selection'] = 'Auswahl löschen';
$string['close'] = 'KI-Tutor schließen';
$string['content_chars_per_activity'] = 'Zeichen Material je Aktivität';
$string['content_chars_per_activity_desc'] = 'Wie viel einer einzelnen Aktivität mit einer Frage mitreist. Längerer Text wird gekürzt, und der Tutor wird darauf hingewiesen, dass er einen Auszug liest.';
$string['content_chars_total'] = 'Zeichen Material je Frage';
$string['content_chars_total_desc'] = 'Wie viel Material insgesamt mit jeder Frage reist, über alle Aktivitäten hinweg. Es begrenzt, was jede Antwort an Credits kostet.';
$string['credits_left'] = 'Verfügbare Credits der Lizenz';
$string['credits_unknown'] = 'Das Credit-Guthaben konnte derzeit nicht abgefragt werden.';
$string['ctx_loc_activity'] = 'Ort: Aktivität';
$string['ctx_loc_admin'] = 'Ort: Administration';
$string['ctx_loc_calendar'] = 'Ort: Kalender';
$string['ctx_loc_course'] = 'Ort: Kurs';
$string['ctx_loc_dashboard'] = 'Ort: Dashboard';
$string['ctx_loc_files'] = 'Ort: Dateien';
$string['ctx_loc_gradebook'] = 'Ort: Bewertungen';
$string['ctx_loc_messages'] = 'Ort: Mitteilungen';
$string['ctx_loc_profile'] = 'Ort: Profil';
$string['custom_prompt'] = 'Benutzerdefinierter Prompt';
$string['custom_prompt_desc'] = 'Benutzerdefinierte Anweisungen zur Steuerung des Verhaltens des KI-Tutors. Verwenden Sie dieses Feld, um spezifische Richtlinien, Tonfall oder Wissensgrenzen für den Tutor bereitzustellen.';
$string['customavatar'] = 'Benutzerdefinierter Avatar';
$string['customavatar_desc'] = 'Laden Sie Ihr eigenes Benutzerdefiniertes Avatar-Bild hoch. Dies überschreibt den ausgewählten vordefinierten Avatar.';
$string['customavatar_dimensions'] = 'Empfohlene Abmessungen: 200x200 Pixel. Unterstützte Formate: PNG, JPG, JPEG, SVG. Maximale Dateigröße: 512KB.';
$string['drawer_side'] = 'Schubladen-Öffnungsseite';
$string['drawer_side_help'] = 'Wählen Sie, von welcher Seite sich die Chat-Schublade öffnen soll. Dies ist unabhängig von der Position der Avatar-Schaltfläche.';
$string['drawer_side_left'] = 'Von links öffnen';
$string['drawer_side_right'] = 'Von rechts öffnen';
$string['dttutor:use'] = 'KI-Tutor nutzen';
$string['edit_cancel'] = 'Abbrechen';
$string['edit_message'] = 'Nachricht bearbeiten';
$string['edit_save'] = 'Speichern';
$string['enable_tutor_for_course'] = 'KI-Tutor für diesen Kurs aktivieren';
$string['enable_tutor_for_course_help'] = 'Wenn aktiviert, steht der KI-Tutor Studierenden und Lehrenden in diesem Kurs zur Verfügung.';
$string['enabled_by_default'] = 'Tutor in neuen Kursen aktivieren';
$string['enabled_by_default_desc'] = 'Neue Kurse starten mit eingeschaltetem Tutor, sodass die Einführung nicht Kurs für Kurs erfolgen muss. Lehrende können ihn im eigenen Kurs abschalten.';
$string['error_api_not_configured'] = 'API-Konfiguration fehlt. Bitte überprüfen Sie Ihre Einstellungen.';
$string['error_attempt_later'] = 'Ein Fehler ist aufgetreten. Bitte versuchen Sie es später noch einmal.';
$string['error_conversation_counter_unavailable'] = 'Ihr KI-Nutzungslimit konnte gerade nicht geprüft werden, daher wurde die Anfrage nicht gesendet. Bitte versuchen Sie es in einigen Minuten erneut.';
$string['error_conversation_message_limit'] = 'Diese Unterhaltung hat ihr Limit von {$a} Nachrichten erreicht. Starten Sie eine neue Unterhaltung, um weiterzufragen.';
$string['error_conversation_not_started'] = 'Die Unterhaltung konnte nicht gestartet werden, daher wurde die Frage nicht gesendet. Bitte versuchen Sie es erneut.';
$string['error_daily_message_limit'] = 'Sie haben das heutige Limit von {$a} Fragen an den Tutor in diesem Kurs erreicht. Morgen können Sie wieder fragen.';
$string['error_history_unavailable'] = 'Die vorherige Unterhaltung konnte nicht geladen werden. Sie können weiter chatten.';
$string['error_insufficient_tokens'] = 'Es sind nicht genügend KI-Guthaben verfügbar, um Ihre Anfrage zu bearbeiten. Bitte wenden Sie sich an Ihren Administrator, um mehr Guthaben hinzuzufügen.';
$string['error_insufficient_tokens_short'] = 'Unzureichendes Guthaben';
$string['error_internal'] = 'Interner Fehler: {$a}';
$string['error_invalid_coordinates'] = 'Ungültige Koordinaten. Bitte verwenden Sie gültige CSS-Werte (z.B. 10px, 2rem, 50%)';
$string['error_invalid_message'] = 'Bitte geben Sie eine gültige Nachricht ein';
$string['error_invalid_position'] = 'Ungültige Positionsdaten';
$string['error_license_fallback'] = 'Lizenzfehler: {$a}';
$string['error_license_fallback_short'] = 'Lizenzfehler';
$string['error_license_missing'] = 'Der KI-Tutor ist nicht verfügbar, weil für diese Website keine Lizenz für den KI-Dienst eingerichtet ist. Bitte kontaktieren Sie Ihren Administrator.';
$string['error_license_not_allowed'] = 'Ihre Lizenz erlaubt keinen Zugriff auf den KI-Tutor-Dienst. Bitte kontaktieren Sie Ihren Administrator, um Ihren Lizenzstatus zu überprüfen oder Ihren Plan zu aktualisieren.';
$string['error_license_not_allowed_short'] = 'Lizenzfehler';
$string['error_message_too_long'] = '[Fehler] Nachricht ist zu lang. Maximal 4000 Zeichen.';
$string['error_no_credits_fallback'] = 'Unzureichendes Guthaben: {$a}';
$string['error_provider_disabled'] = 'Der KI-Tutor ist nicht verfügbar, da der KI-Anbieter auf dieser Website deaktiviert ist. Bitte wenden Sie sich an Ihre Administration.';
$string['error_quiz_in_progress'] = 'Der KI-Tutor ist nicht verfügbar, solange ein Testversuch offen ist. Geben Sie ihn ab oder warten Sie, bis die Zeit abläuft, dann kommt der Tutor zurück.';
$string['error_ratelimit_exceeded'] = 'Sie haben das KI-Nutzungslimit erreicht. Sie können die KI {$a} wieder nutzen.';
$string['error_ratelimit_exceeded_later'] = 'Sie haben das KI-Nutzungslimit erreicht. Bitte versuchen Sie es später erneut.';
$string['error_request_in_progress'] = 'Sie haben in diesem Kurs bereits eine Frage in Bearbeitung. Warten Sie auf die Antwort, bevor Sie eine weitere stellen.';
$string['error_tutor_not_available'] = 'Der KI-Tutor ist für diesen Kurs nicht verfügbar.';
$string['error_unexpected'] = 'Ein unerwarteter Fehler ist aufgetreten. Bitte versuchen Sie es erneut.';
$string['error_unknown'] = 'Ein unbekannter Fehler ist aufgetreten. Bitte versuchen Sie es erneut.';
$string['event_conversations_purged'] = 'Auf dem KI-Dienst gelöschte Unterhaltungen';
$string['event_service_failed'] = 'Fehler des KI-Dienstes';
$string['event_tutor_used'] = 'KI-Tutor verwendet';
$string['file_chars'] = 'Zeichen je Dokument';
$string['file_chars_desc'] = 'Wie viel eines Dokuments übertragen werden darf. Was wegfällt, wird dem Tutor angekündigt, damit er sagt, dass er mit einem Auszug arbeitet.';
$string['include_content'] = 'Kursmaterial an den KI-Tutor senden';
$string['include_content_desc'] = 'Ausgeschaltet. Einschalten sendet den von der Lehrseite verfassten Text an den Datacurso-KI-Dienst und von dort an den Anbieter des Sprachmodells: die Beschreibung jeder Aktivität, den Text einer Seite, die sichtbaren Kapitel eines Buches, die Anweisungen einer Aufgabe, die Adresse einer URL, die Inhaltsseiten einer Lektion und die Dokumente, die der Kurs austeilt (PDF-, Word-, PowerPoint- und Textdateien bis 10 MB), die vollständig gesendet werden, damit der Dienst sie lesen kann: Alles, was ein Dokument enthält, reist mit, auch Namen oder Noten, die eine Liste enthalten mag. Nie gesendet wird, was die Teilnehmenden geschrieben haben, also keine Forenbeiträge, Glossareinträge, Datenbankeinträge, Wiki-Seiten oder Abgaben, und nie die Fragen eines Tests oder die Fragenseiten einer Lektion. Es reist nur das Material von Aktivitäten, die die Person bereits öffnen kann. Ausgeschaltet lassen hält das Material des Kurses in der Plattform: Der Tutor antwortet dann allein mit der Struktur des Kurses.';
$string['include_files'] = 'Die Dokumente des Kurses lesen';
$string['include_files_desc'] = 'Sendet die an Dateiressourcen, Verzeichnisse und Aufgabenbeschreibungen angehängten Dokumente an den Datacurso-KI-Dienst, der ihren Text liest, damit der Tutor daraus antworten kann. Gelesen werden PDF-, Word- und PowerPoint-Dateien; alles Übrige wird dem Tutor als Dokument genannt, das er nicht öffnen kann. Was eine teilnehmende Person hochlädt, wird nie gesendet. Erfordert „Den Inhalt des Kurses senden".';
$string['include_grades'] = 'Bewertungen der Teilnehmer/innen an den KI-Tutor senden';
$string['include_grades_desc'] = 'Wenn aktiviert, werden die eigenen Kursbewertungen der aktuellen Teilnehmerin bzw. des aktuellen Teilnehmers dem an den Datacurso-AI-Dienst gesendeten Kontext hinzugefügt, damit der Tutor Fragen dazu beantworten kann. Standardmäßig deaktiviert, um die übertragenen personenbezogenen Daten zu minimieren.';
$string['line'] = 'Zeile';
$string['lines'] = 'Zeilen';
$string['loading'] = 'Laden...';
$string['manage_tutor'] = 'KI-Tutor Verwaltung';
$string['max_activities'] = 'Maximale Anzahl an Aktivitäten, die an den Tutor gesendet werden';
$string['max_activities_desc'] = 'Wie viele Aktivitäten des Kurses bei jeder Frage an den KI-Dienst übertragen werden. In einem umfangreichen Kurs verteuert das Senden aller Aktivitäten jede Antwort und verbraucht die Credits schneller. Ausgelassene Aktivitäten werden dem Tutor angekündigt, damit er dies sagen kann, statt ihre Existenz zu verneinen.';
$string['maxconversationmessages_setting'] = 'Nachrichten pro Unterhaltung';
$string['maxconversationmessages_setting_desc'] = 'Nachrichten, die eine Unterhaltung des Tutors akzeptiert, bevor der Benutzer eine neue starten muss. Jede neue Unterhaltung zählt für das Anfragelimit des Datacurso-KI-Providers (standardmäßig 10 Unterhaltungen pro Tag). Standard: 30. Verwenden Sie 0 für keine Begrenzung.';
$string['maxdailymessages_setting'] = 'Fragen pro Nutzer, Kurs und Tag';
$string['maxdailymessages_setting_desc'] = 'Fragen, die ein Nutzer dem Tutor in einem Kurs an einem Tag stellen kann (Kalendertag der Zeitzone der Website). Die Frage wird reserviert, bevor der KI-Dienst kontaktiert wird, und zählt auch, wenn die Antwort fehlschlägt. Standard: 100. Es gibt keinen unbegrenzten Wert: 0 lässt keine Fragen zu, ein leerer oder ungültiger Wert wendet den Standard an.';
$string['new_conversation'] = 'Neue Unterhaltung';
$string['open'] = 'KI-Tutor öffnen';
$string['pluginname'] = 'KI-Tutor';
$string['position_custom'] = 'Benutzerdefinierte Position';
$string['position_left'] = 'Untere linke Ecke';
$string['position_overlap_warning'] = 'Diese Position liegt dort, wo Moodle eigene schwebende Bedienelemente anzeigt, etwa die Mitteilungen. Die Schaltfläche kann sie verdecken oder verdeckt werden.';
$string['position_preset'] = 'Voreingestellte Position';
$string['position_right'] = 'Untere rechte Ecke';
$string['position_x'] = 'Horizontale Position (X)';
$string['position_x_help'] = 'Abstand vom linken Rand. Beispiele: 2rem, 20px, 5%. Verwenden Sie negative Werte, um vom rechten Rand zu positionieren.';
$string['position_y'] = 'Vertikale Position (Y)';
$string['position_y_help'] = 'Abstand vom unteren Rand. Beispiele: 6rem, 80px, 10%. Verwenden Sie negative Werte, um vom oberen Rand zu positionieren.';
$string['positiondisplay_corner'] = 'Position: {$a->preset} Ecke | Schublade: {$a->drawer}';
$string['positiondisplay_custom'] = 'Position: X: {$a->x}, Y: {$a->y} | Schublade: {$a->drawer}';
$string['preview'] = 'Live-Vorschau';
$string['privacy:export:course_config'] = 'Tutor-Konfiguration des Kurses';
$string['privacy:export:dayquota'] = 'Fragen an den Tutor im Kurs {$a->courseid} am {$a->day}: {$a->used}.';
$string['privacy:export:messages_unavailable'] = 'Die Nachrichten dieser Unterhaltung liegen beim Datacurso-KI-Dienst und konnten beim Erstellen dieses Exports nicht vollständig gelesen werden (Grund: {$a}). Fordern Sie den Export erneut an oder wenden Sie sich an die Administration der Website.';
$string['privacy:export:sessions'] = 'Chat-Sitzungen';
$string['privacy:metadata:ai_model'] = 'Der Datacurso-KI-Dienst erzeugt die Antwort nicht selbst: Er übergibt die Unterhaltung und das Wissen des Kurses einem Sprachmodell eines Dritten (derzeit Google Gemini oder, je nach verwendetem Modell, OpenAI), das sich außerhalb der Europäischen Union befinden kann. Zu diesem Anbieter gelangt nur der Text der Anfrage: die Kennung der Person, die der Website und die Zeitzone werden vorher entfernt, sodass er keine Kennung der fragenden Person erhält. Ob dieser Anbieter den Text aufbewahrt oder zum Training seiner Modelle verwendet, richtet sich nach den Bedingungen, die Datacurso mit ihm vereinbart hat, und nicht nach diesem Plugin.';
$string['privacy:metadata:datacurso_ai'] = 'Die Chatnachrichten und der Kurskontext werden an den Datacurso-KI-Dienst gesendet, um die Antworten des Tutors zu erzeugen. Dieser Dienst gibt sie seinerseits an den unten angegebenen Anbieter des Sprachmodells weiter.';
$string['privacy:metadata:datacurso_ai:cmid'] = 'Die ID des Kursmoduls, das die Person beim Schreiben der Nachricht angesehen hat.';
$string['privacy:metadata:datacurso_ai:course_content'] = 'Der von der Lehrseite verfasste Text des Kursmaterials der Aktivitäten, die die Person öffnen kann, nur gesendet, wenn die Administration es erlaubt.';
$string['privacy:metadata:datacurso_ai:course_files'] = 'Der Text der Dokumente, die die Lehrseite dem Kurs angehängt hat, nur gesendet, wenn die Administration das Lesen erlaubt.';
$string['privacy:metadata:datacurso_ai:course_id'] = 'Die ID des Kurses, zu dem die Unterhaltung gehört, und zugleich die Angabe, welche Unterhaltungen ein Löschantrag entfernt.';
$string['privacy:metadata:datacurso_ai:course_structure'] = 'Die für die Person sichtbare Kursstruktur (Aktivitäten, Abschnitte, Termine und Höchstbewertungen).';
$string['privacy:metadata:datacurso_ai:custom_prompt'] = 'Die vom Administrator konfigurierten institutionellen Anweisungen.';
$string['privacy:metadata:datacurso_ai:grades'] = 'Die eigenen Kursbewertungen der Person, nur wenn die Einstellung "Bewertungen der Teilnehmer/innen senden" aktiviert ist.';
$string['privacy:metadata:datacurso_ai:lang'] = 'Die aktuelle Sprache der Person.';
$string['privacy:metadata:datacurso_ai:messages'] = 'Die von der Person geschriebenen Chat-Nachrichten und die vorherigen Antworten des Tutors.';
$string['privacy:metadata:datacurso_ai:page_url'] = 'Die URL der Moodle-Seite, von der die Nachricht gesendet wurde.';
$string['privacy:metadata:datacurso_ai:selected_text'] = 'Auf der Seite markierter Text, zu dem die Person eine Frage stellt.';
$string['privacy:metadata:datacurso_ai:site_id'] = 'Die anonyme Kennung dieser Moodle-Site.';
$string['privacy:metadata:datacurso_ai:site_url'] = 'Die URL dieser Moodle-Site.';
$string['privacy:metadata:datacurso_ai:timezone'] = 'Die Zeitzone der Person.';
$string['privacy:metadata:datacurso_ai:userid'] = 'Ein Pseudonym, das die Person vertritt (eine aus der Moodle-Nutzer-ID mit einem Geheimnis dieser Website abgeleitete Kennung); die Moodle-Nutzer-ID selbst wird nie gesendet.';
$string['privacy:metadata:local_dttutor_course_config'] = 'Kursweise Konfiguration des KI-Tutors.';
$string['privacy:metadata:local_dttutor_course_config:timemodified'] = 'Zeitpunkt der letzten Änderung der Konfiguration.';
$string['privacy:metadata:local_dttutor_course_config:usermodified'] = 'Die ID der Person, die die Konfiguration zuletzt geändert hat.';
$string['privacy:metadata:local_dttutor_session'] = 'Kennungen der Chat-Sitzungen, die eine Person mit dem Datacurso-AI-Tutor eröffnet hat, gespeichert, damit sie remote gelöscht werden können.';
$string['privacy:metadata:local_dttutor_session:cmid'] = 'Die ID des Kursmoduls, zu dem die Sitzung gehört (0 für den gesamten Kurs).';
$string['privacy:metadata:local_dttutor_session:courseid'] = 'Die ID des Kurses, zu dem die Sitzung gehört.';
$string['privacy:metadata:local_dttutor_session:remotesessionid'] = 'Die Kennung der Sitzung im Datacurso-AI-Dienst.';
$string['privacy:metadata:local_dttutor_session:timecreated'] = 'Zeitpunkt der Erstellung der Sitzung.';
$string['privacy:metadata:local_dttutor_session:timemodified'] = 'Zeitpunkt der letzten Erneuerung der Sitzung.';
$string['privacy:metadata:local_dttutor_session:userid'] = 'Die ID der Person, der die Sitzung gehört.';
$string['privacy:metadata:preference:dayquota'] = 'Fragen, die der Nutzer heute dem Tutor in jedem Kurs gestellt hat, gespeichert für das Tageskontingent.';
$string['privacy:metadata:task_adhoc'] = 'Löschungen, die der Datacurso-KI-Dienst noch nicht bestätigt hat, in der Warteschlange der Ad-hoc-Aufgaben von Moodle. Jede wird nur aufbewahrt, bis der Dienst sie bestätigt, und bis dahin erneut angefordert.';
$string['privacy:metadata:task_adhoc:customdata'] = 'Die Kennung der zu löschenden Sitzung im Datacurso-KI-Dienst oder die IDs der Person und des Kurses, deren Unterhaltungen gelöscht werden.';
$string['recent_failures'] = 'Fehler des KI-Dienstes';
$string['recent_failures_desc'] = 'Der Tutor hat am letzten Tag {$a} Fehler des KI-Dienstes aufgezeichnet. Suchen Sie das Ereignis Fehler des KI-Dienstes in den Protokollen der Website.';
$string['ref_bottom'] = 'Unten';
$string['ref_left'] = 'Links';
$string['ref_right'] = 'Rechts';
$string['ref_top'] = 'Oben';
$string['reference_edge_x'] = 'Horizontale Referenzkante';
$string['reference_edge_y'] = 'Vertikale Referenzkante';
$string['response_target_seconds'] = 'Angestrebte Antwortzeit';
$string['response_target_seconds_desc'] = 'Sekunden, die eine Antwort dauern darf, bevor die Website sie als verspätet ansieht. Jede Antwort wird Schritt für Schritt gemessen —die Unterhaltung öffnen, das Wissen des Kurses zusammentragen, den Text erzeugen und die Nachrichten speichern— und die Messung wird ins Entwicklungsprotokoll geschrieben; eine, die dieses Ziel überschreitet, auch ins Fehlerprotokoll, damit eine Website es erfährt, ohne dass es ihr jemand sagt. Null verpflichtet zu keiner Zeit und behält nur die Messung.';
$string['retention_days'] = 'Tage, die Unterhaltungen aufbewahrt werden';
$string['retention_days_desc'] = 'Unterhaltungen, die älter sind als dies, werden gelöscht, in Moodle und im KI-Dienst. Sieben Tage sind die Zeit, die der Dienst selbst sie aufbewahrt, sodass ein längerer Zeitraum etwas verspricht, was Moodle nicht halten kann: Wenn die tägliche Aufgabe nach ihnen sucht, hat der Dienst sie längst verfallen lassen. Eine Website, deren Dienst sie länger aufbewahrt, ändert dies entsprechend. Null behält sie, bis die Person gelöscht wird, der Kurs gelöscht wird oder eine Datenschutzanfrage sie entfernt.';
$string['selected'] = 'ausgewählt';
$string['sendmessage'] = 'Nachricht senden';
$string['service_available'] = 'Der KI-Dienst ist verfügbar.';
$string['service_status'] = 'Dienststatus';
$string['service_unavailable'] = 'Der KI-Dienst ist nicht verfügbar: Der KI-Anbieter ist auf dieser Website deaktiviert.';
$string['student'] = 'Student';
$string['task_purge_old_conversations'] = 'Unterhaltungen nach Ablauf der Aufbewahrungsfrist löschen';
$string['task_retry_pending_deletions'] = 'Vom KI-Dienst nicht bestätigte Löschungen von Unterhaltungen erneut versuchen';
$string['teacher'] = 'Lehrer';
$string['tutor_disabled_notice'] = 'Der KI-Tutor ist derzeit für diesen Kurs deaktiviert. Studierende sehen die Chat-Oberfläche nicht.';
$string['tutor_status'] = 'KI-Tutor Status';
$string['tutorcustomization'] = 'Tutor Anpassung';
$string['tutorname_default'] = 'KI-Tutor';
$string['tutorname_setting'] = 'Tutor Name';
$string['tutorname_setting_desc'] = 'Konfigurieren Sie den Namen, der im Chat-Header angezeigt werden soll. Sie können {teachername} verwenden, um den tatsächlichen Namen des Lehrers anzuzeigen, oder einen benutzerdefinierten Namen eingeben. Beispiele: "{teachername}" zeigt "Max Mustermann", "KI-Assistent" zeigt "KI-Assistent".';
$string['typemessage'] = 'Geben Sie Ihre Nachricht ein...';
$string['usage_in_course'] = '{$a->questions} Fragen in diesem Kurs in den letzten {$a->days} Tagen.';
$string['usage_limit'] = 'Nutzungslimit';
$string['usage_limit_unbounded_cap_off'] = 'Kein Limit begrenzt die Fragen, die eine Person an den Tutor senden kann: Das Nachrichtenlimit des Tutors ist im Datacurso-KI-Anbieter ausgeschaltet und „Nachrichten pro Unterhaltung“ ist 0, sodass jede Unterhaltung beliebig viele Nachrichten annimmt. Jede Frage ist eine Anfrage an den KI-Dienst, die Guthaben verbraucht. Schalten Sie das Nachrichtenlimit in den <a href="{$a}">Einstellungen des Tutors im Anbieter</a> ein oder setzen Sie „Nachrichten pro Unterhaltung“ über 0.';
$string['usage_limit_unbounded_starts_off'] = 'Kein Limit begrenzt die Fragen, die eine Person an den Tutor senden kann: Das Unterhaltungslimit und das Nachrichtenlimit des Tutors sind im Datacurso-KI-Anbieter beide ausgeschaltet. Jede Frage ist eine Anfrage an den KI-Dienst, die Guthaben verbraucht. Schalten Sie mindestens eines davon in den <a href="{$a}">Einstellungen des Tutors im Anbieter</a> ein.';
$string['usage_limit_unknown'] = 'Die Anfragelimits des Tutors können nicht gelesen werden, weil der Datacurso-KI-Anbieter nicht installiert oder älter als 1.10.3 ist. Bis er aktualisiert ist, ist kein Limit bekannt, das die Fragen an den Tutor begrenzt.';
$string['usage_unknown'] = 'Die Nutzung lässt sich nicht zählen: Diese Website führt kein auswertbares Protokoll.';
$string['welcomemessage_default'] = 'Hallo! Ich bin {teachername}, dein KI-Assistent. Wie kann ich dir heute helfen?';
$string['welcomemessage_setting'] = 'Willkommensnachricht';
$string['welcomemessage_setting_desc'] = 'Passen Sie die Willkommensnachricht an, die beim Öffnen des Chats angezeigt wird. Sie können Platzhalter verwenden: {teachername}, {coursename}, {username}, {firstname}';
$string['yesterday'] = 'Gestern';
