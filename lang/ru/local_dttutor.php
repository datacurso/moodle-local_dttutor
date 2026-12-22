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
 * Russian language strings for Tutor-IA plugin.
 *
 * @package    local_dttutor
 * @copyright  2025 Datacurso
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['avatar'] = 'Аватар ИИ-тьютора';
$string['avatar_desc'] = 'Выберите аватар для отображения на плавающей кнопке чата ИИ-тьютора. Если ничего не выбрано или файл не существует, по умолчанию будет использоваться Аватар 1.';
$string['avatar_position'] = 'Позиция аватара';
$string['avatar_position_desc'] = 'Настройте, где будет отображаться плавающая кнопка аватара ИИ-тьютора. Выберите предустановленную позицию в углу или настройте точные координаты X,Y. Предварительный просмотр показывает, как это будет выглядеть.';
$string['cachedef_course_knowledge'] = 'Кэш предварительно загруженных знаний о курсе, используемых чатом';
$string['cachedef_sessions'] = 'Кэш идентификаторов сессий чата ИИ-тьютора';
$string['char'] = 'символ';
$string['chars'] = 'символов';
$string['clear_selection'] = 'Очистить выделение';
$string['close'] = 'Закрыть ИИ-тьютор';
$string['content_chars_per_activity'] = 'Символов материала на занятие';
$string['content_chars_per_activity_desc'] = 'Сколько от одного занятия передаётся вместе с вопросом. Более длинный текст обрезается, и репетитор получает предупреждение, что читает выдержку.';
$string['content_chars_total'] = 'Символов материала на вопрос';
$string['content_chars_total_desc'] = 'Сколько материала передаётся с каждым вопросом суммарно по всем занятиям. Это ограничивает стоимость каждого ответа в кредитах.';
$string['credits_left'] = 'Остаток кредитов по лицензии';
$string['credits_unknown'] = 'Сейчас не удалось получить остаток кредитов.';
$string['ctx_loc_activity'] = 'Местоположение: Элемент курса';
$string['ctx_loc_admin'] = 'Местоположение: Администрирование';
$string['ctx_loc_calendar'] = 'Местоположение: Календарь';
$string['ctx_loc_course'] = 'Местоположение: Курс';
$string['ctx_loc_dashboard'] = 'Местоположение: Личный кабинет';
$string['ctx_loc_files'] = 'Местоположение: Файлы';
$string['ctx_loc_gradebook'] = 'Местоположение: Журнал оценок';
$string['ctx_loc_messages'] = 'Местоположение: Сообщения';
$string['ctx_loc_profile'] = 'Местоположение: Профиль';
$string['custom_prompt'] = 'Пользовательский промпт';
$string['custom_prompt_desc'] = 'Пользовательские инструкции для управления поведением ИИ-тьютора. Используйте это поле, чтобы предоставить конкретные рекомендации, тон или границы знаний для тьютора.';
$string['customavatar'] = 'Пользовательский аватар';
$string['customavatar_desc'] = 'Загрузите собственное изображение аватара. Это переопределит выбранный предустановленный аватар.';
$string['customavatar_dimensions'] = 'Рекомендуемые размеры: 200x200 пикселей. Поддерживаемые форматы: PNG, JPG, JPEG, SVG. Максимальный размер файла: 512КБ.';
$string['drawer_side'] = 'Сторона открытия панели';
$string['drawer_side_help'] = 'Выберите, с какой стороны будет открываться панель чата. Это не зависит от положения кнопки аватара.';
$string['drawer_side_left'] = 'Открыть слева';
$string['drawer_side_right'] = 'Открыть справа';
$string['dttutor:use'] = 'Использовать ИИ-тьютор';
$string['edit_cancel'] = 'Отмена';
$string['edit_message'] = 'Редактировать сообщение';
$string['edit_save'] = 'Сохранить';
$string['enable_tutor_for_course'] = 'Включить ИИ-тьютор для этого курса';
$string['enable_tutor_for_course_help'] = 'Если включено, ИИ-тьютор будет доступен для студентов и преподавателей в этом курсе.';
$string['enabled_by_default'] = 'Включать репетитора в новых курсах';
$string['enabled_by_default_desc'] = 'Новые курсы начинаются с включённым репетитором, поэтому развёртывание не требует обхода каждого курса. Преподаватель может отключить его в своём курсе.';
$string['error_api_not_configured'] = 'Конфигурация API отсутствует. Пожалуйста, проверьте настройки.';
$string['error_attempt_later'] = 'Произошла ошибка. Пожалуйста, попробуйте позже.';
$string['error_conversation_counter_unavailable'] = 'Сейчас не удалось проверить ваш лимит использования ИИ, поэтому запрос не был отправлен. Повторите попытку через несколько минут.';
$string['error_conversation_message_limit'] = 'Этот разговор достиг лимита в {$a} сообщений. Начните новый разговор, чтобы продолжить.';
$string['error_conversation_not_started'] = 'Не удалось начать разговор, поэтому вопрос не был отправлен. Повторите попытку.';
$string['error_daily_message_limit'] = 'Вы достигли сегодняшнего лимита в {$a} вопросов тьютору в этом курсе. Задать вопрос снова можно будет завтра.';
$string['error_history_unavailable'] = 'Не удалось загрузить предыдущий разговор. Вы можете продолжить общение.';
$string['error_insufficient_tokens'] = 'Недостаточно кредитов ИИ для обработки вашего запроса. Пожалуйста, свяжитесь с администратором для добавления кредитов и продолжения использования ИИ-тьютора.';
$string['error_insufficient_tokens_short'] = 'Недостаточно кредитов';
$string['error_internal'] = 'Внутренняя ошибка: {$a}';
$string['error_invalid_coordinates'] = 'Неверные координаты. Пожалуйста, используйте допустимые значения CSS (например, 10px, 2rem, 50%)';
$string['error_invalid_message'] = 'Пожалуйста, введите корректное сообщение';
$string['error_invalid_position'] = 'Неверные данные позиции';
$string['error_license_fallback'] = 'Ошибка лицензии: {$a}';
$string['error_license_fallback_short'] = 'Ошибка лицензии';
$string['error_license_missing'] = 'ИИ-тьютор недоступен, потому что на этом сайте не настроена лицензия сервиса ИИ. Пожалуйста, свяжитесь с администратором.';
$string['error_license_not_allowed'] = 'Ваша лицензия не позволяет доступ к сервису ИИ-тьютор. Пожалуйста, свяжитесь с администратором для проверки статуса лицензии или обновления плана.';
$string['error_license_not_allowed_short'] = 'Ошибка лицензии';
$string['error_message_too_long'] = '[Ошибка] Сообщение слишком длинное. Максимум 4000 символов.';
$string['error_no_credits_fallback'] = 'Недостаточно кредитов: {$a}';
$string['error_provider_disabled'] = 'ИИ-репетитор недоступен, так как поставщик ИИ отключён на этом сайте. Обратитесь к администратору.';
$string['error_quiz_in_progress'] = 'ИИ-репетитор недоступен, пока открыта попытка теста. Отправьте её или дождитесь окончания времени — и репетитор вернётся.';
$string['error_ratelimit_exceeded'] = 'Вы достигли лимита использования ИИ. Вы сможете снова пользоваться им {$a}.';
$string['error_ratelimit_exceeded_later'] = 'Вы достигли лимита использования ИИ. Повторите попытку позже.';
$string['error_request_in_progress'] = 'У вас уже есть вопрос в обработке в этом курсе. Дождитесь ответа, прежде чем задать следующий.';
$string['error_tutor_not_available'] = 'ИИ-тьютор недоступен для этого курса.';
$string['error_unexpected'] = 'Произошла непредвиденная ошибка. Пожалуйста, попробуйте снова.';
$string['error_unknown'] = 'Произошла неизвестная ошибка. Пожалуйста, попробуйте снова.';
$string['event_conversations_purged'] = 'Беседы, удалённые в сервисе ИИ';
$string['event_service_failed'] = 'Сбой сервиса ИИ';
$string['event_tutor_used'] = 'ИИ-репетитор использован';
$string['file_chars'] = 'Символов на документ';
$string['file_chars_desc'] = 'Какая часть документа может передаваться. Об оставшемся наставнику сообщается, чтобы он указывал, что работает с выдержкой.';
$string['include_content'] = 'Отправлять материалы курса ИИ-репетитору';
$string['include_content_desc'] = 'Выключено. Включение отправляет в сервис ИИ Datacurso, а оттуда поставщику языковой модели, текст, написанный преподавателями: описание каждого элемента курса, текст страницы, видимые главы книги, указания задания, адрес URL, страницы содержания лекции и документы, которые раздаёт курс (файлы PDF, Word, PowerPoint и текстовые файлы до 10 МБ), отправляемые целиком, чтобы сервис мог их прочитать: всё, что содержит документ, передаётся вместе с ним, включая имена или оценки, которые может содержать список. Никогда не отправляется написанное обучающимися — сообщения форумов, статьи глоссария, записи баз данных, страницы вики или ответы на задания, — и никогда вопросы теста или страницы вопросов лекции. Передаётся только материал тех элементов, которые пользователь уже может открыть. Оставленное выключенным сохраняет материалы курса внутри платформы: тогда наставник отвечает лишь по структуре курса.';
$string['include_files'] = 'Читать документы курса';
$string['include_files_desc'] = 'Отправляет в сервис ИИ Datacurso документы, прикреплённые к файловым ресурсам, папкам и описаниям заданий; сервис читает их текст, чтобы наставник мог отвечать по нему. Читаются PDF, Word и PowerPoint; остальное называется наставнику как документ, который он не может открыть. Загруженное студентом не передаётся никогда. Требует «Передавать содержимое курса».';
$string['include_grades'] = 'Отправлять оценки студента ИИ-тьютору';
$string['include_grades_desc'] = 'Если включено, собственные оценки текущего студента по курсу добавляются в контекст, отправляемый в сервис Datacurso AI, чтобы тьютор мог отвечать на вопросы о них. По умолчанию отключено для минимизации передаваемых персональных данных.';
$string['line'] = 'строка';
$string['lines'] = 'строк';
$string['loading'] = 'Загрузка...';
$string['manage_tutor'] = 'Управление ИИ-тьютором';
$string['max_activities'] = 'Максимум занятий, отправляемых репетитору';
$string['max_activities_desc'] = 'Сколько занятий курса передаётся сервису ИИ с каждым вопросом. В большом курсе отправка всех занятий удорожает каждый ответ и быстрее расходует кредиты. О невключённых занятиях репетитор получает уведомление, чтобы он мог сказать об этом, а не отрицать их существование.';
$string['maxconversationmessages_setting'] = 'Сообщений в разговоре';
$string['maxconversationmessages_setting_desc'] = 'Количество сообщений, которое принимает один разговор с тьютором, прежде чем пользователю придётся начать новый. Каждый новый разговор учитывается в лимите запросов ИИ-провайдера Datacurso (по умолчанию 10 разговоров в день). По умолчанию: 30. Используйте 0, чтобы не ограничивать.';
$string['maxdailymessages_setting'] = 'Вопросов на пользователя, курс и день';
$string['maxdailymessages_setting_desc'] = 'Сколько вопросов один пользователь может задать тьютору в одном курсе за день (календарный день часового пояса сайта). Вопрос резервируется до обращения к службе ИИ и засчитывается, даже если ответ не получен. По умолчанию: 100. Неограниченного значения нет: 0 не допускает вопросов, а пустое или неверное значение применяет значение по умолчанию.';
$string['new_conversation'] = 'Новый диалог';
$string['open'] = 'Открыть ИИ-тьютор';
$string['pluginname'] = 'ИИ-тьютор';
$string['position_custom'] = 'Пользовательская позиция';
$string['position_left'] = 'Нижний левый угол';
$string['position_overlap_warning'] = 'Эта позиция совпадает с местом, где Moodle размещает свои плавающие элементы, например сообщения. Кнопка может перекрыть их или оказаться под ними.';
$string['position_preset'] = 'Предустановленная позиция';
$string['position_right'] = 'Нижний правый угол';
$string['position_x'] = 'Горизонтальная позиция (X)';
$string['position_x_help'] = 'Расстояние от левого края. Примеры: 2rem, 20px, 5%. Используйте отрицательные значения для позиционирования от правого края.';
$string['position_y'] = 'Вертикальная позиция (Y)';
$string['position_y_help'] = 'Расстояние от нижнего края. Примеры: 6rem, 80px, 10%. Используйте отрицательные значения для позиционирования от верхнего края.';
$string['positiondisplay_corner'] = 'Позиция: угол {$a->preset} | Панель: {$a->drawer}';
$string['positiondisplay_custom'] = 'Позиция: X: {$a->x}, Y: {$a->y} | Панель: {$a->drawer}';
$string['preview'] = 'Предварительный просмотр';
$string['privacy:export:course_config'] = 'Настройки тьютора в курсе';
$string['privacy:export:messages_unavailable'] = 'Сообщения этой беседы хранятся в сервисе Datacurso AI, и при создании этого экспорта не все из них удалось прочитать (причина: {$a}). Запросите экспорт повторно или обратитесь к администратору сайта.';
$string['privacy:export:sessions'] = 'Сессии чата';
$string['privacy:metadata:ai_model'] = 'Сервис ИИ Datacurso не создаёт ответ сам: он передаёт беседу и сведения о курсе языковой модели стороннего поставщика (сегодня Google Gemini либо OpenAI в зависимости от модели), который может находиться за пределами Европейского союза. К этому поставщику попадает только текст запроса: идентификатор пользователя, идентификатор сайта и часовой пояс удаляются до отправки, поэтому он не получает никакого идентификатора спрашивающего. Хранит ли поставщик этот текст и использует ли его для обучения своих моделей, определяется условиями, согласованными с ним Datacurso, а не этим плагином.';
$string['privacy:metadata:config_plugins'] = 'Вопросы, заданные сегодня каждым пользователем тьютору в каждом курсе; хранятся для применения дневной квоты.';
$string['privacy:metadata:config_plugins:name'] = 'Идентификатор счётчика, содержащий ID пользователя и ID курса.';
$string['privacy:metadata:config_plugins:value'] = 'День и число вопросов, заданных в этот день.';
$string['privacy:metadata:datacurso_ai'] = 'Сообщения чата и контекст курса передаются в сервис ИИ Datacurso для создания ответов наставника. Этот сервис, в свою очередь, передаёт их поставщику языковой модели, указанному ниже.';
$string['privacy:metadata:datacurso_ai:cmid'] = 'ID модуля курса, который пользователь просматривал при написании сообщения.';
$string['privacy:metadata:datacurso_ai:course_content'] = 'Текст материалов курса, написанный преподавателями, по занятиям, которые пользователь может открыть; передаётся только если администратор это разрешил.';
$string['privacy:metadata:datacurso_ai:course_files'] = 'Текст документов, прикреплённых к курсу преподавателями; передаётся только если администратор разрешил их чтение.';
$string['privacy:metadata:datacurso_ai:course_id'] = 'ID курса, к которому относится беседа; по нему же определяются беседы, удаляемые по запросу об удалении данных.';
$string['privacy:metadata:datacurso_ai:course_structure'] = 'Структура курса, видимая пользователю (элементы, разделы, даты и максимальные оценки).';
$string['privacy:metadata:datacurso_ai:custom_prompt'] = 'Пользовательские инструкции организации, настроенные администратором.';
$string['privacy:metadata:datacurso_ai:grades'] = 'Собственные оценки пользователя по курсу, только если включена настройка «Отправлять оценки студента».';
$string['privacy:metadata:datacurso_ai:lang'] = 'Текущий язык пользователя.';
$string['privacy:metadata:datacurso_ai:messages'] = 'Сообщения чата, написанные пользователем, и предыдущие ответы тьютора.';
$string['privacy:metadata:datacurso_ai:page_url'] = 'URL страницы Moodle, с которой было отправлено сообщение.';
$string['privacy:metadata:datacurso_ai:selected_text'] = 'Текст, выделенный пользователем на странице для вопроса.';
$string['privacy:metadata:datacurso_ai:site_id'] = 'Анонимный идентификатор этого сайта Moodle.';
$string['privacy:metadata:datacurso_ai:site_url'] = 'URL этого сайта Moodle.';
$string['privacy:metadata:datacurso_ai:timezone'] = 'Часовой пояс пользователя.';
$string['privacy:metadata:datacurso_ai:userid'] = 'Псевдоним, представляющий пользователя (идентификатор, полученный из ID пользователя Moodle с помощью секрета этого сайта); сам ID пользователя Moodle никогда не отправляется.';
$string['privacy:metadata:local_dttutor_course_config'] = 'Настройки ИИ-тьютора для каждого курса.';
$string['privacy:metadata:local_dttutor_course_config:timemodified'] = 'Время последнего изменения настроек.';
$string['privacy:metadata:local_dttutor_course_config:usermodified'] = 'ID пользователя, последним изменившего настройки.';
$string['privacy:metadata:local_dttutor_session'] = 'Идентификаторы сессий чата, открытых пользователем с тьютором Datacurso AI, сохраняемые для их удаленного удаления.';
$string['privacy:metadata:local_dttutor_session:cmid'] = 'ID модуля курса, к которому относится сессия (0 для всего курса).';
$string['privacy:metadata:local_dttutor_session:courseid'] = 'ID курса, к которому относится сессия.';
$string['privacy:metadata:local_dttutor_session:remotesessionid'] = 'Идентификатор сессии в сервисе Datacurso AI.';
$string['privacy:metadata:local_dttutor_session:timecreated'] = 'Время создания сессии.';
$string['privacy:metadata:local_dttutor_session:timemodified'] = 'Время последнего обновления сессии.';
$string['privacy:metadata:local_dttutor_session:userid'] = 'ID пользователя, которому принадлежит сессия.';
$string['privacy:metadata:task_adhoc'] = 'Удаления, которые сервис Datacurso AI ещё не подтвердил, в очереди разовых задач Moodle. Каждое хранится только до подтверждения сервисом и до тех пор запрашивается повторно.';
$string['privacy:metadata:task_adhoc:customdata'] = 'Идентификатор удаляемой сессии в сервисе Datacurso AI или ID пользователя и курса, беседы которых удаляются.';
$string['recent_failures'] = 'Сбои сервиса ИИ';
$string['recent_failures_desc'] = 'За последние сутки репетитор зафиксировал сбоев сервиса ИИ: {$a}. Найдите событие «Сбой сервиса ИИ» в журналах сайта.';
$string['ref_bottom'] = 'Низ';
$string['ref_left'] = 'Лево';
$string['ref_right'] = 'Право';
$string['ref_top'] = 'Верх';
$string['reference_edge_x'] = 'Горизонтальный край отсчета';
$string['reference_edge_y'] = 'Вертикальный край отсчета';
$string['response_target_seconds'] = 'Целевое время ответа';
$string['response_target_seconds_desc'] = 'Сколько секунд может занять ответ, прежде чем сайт сочтёт его запоздавшим. Каждый ответ измеряется по шагам — открытие беседы, сбор сведений о курсе, создание текста и сохранение сообщений, — и измерение пишется в журнал разработчика; превысивший эту цель пишется ещё и в журнал ошибок, чтобы сайт узнал об этом сам. Ноль не обязывает ни к какому времени и оставляет только измерение.';
$string['retention_days'] = 'Дней хранения диалогов';
$string['retention_days_desc'] = 'Беседы старше этого срока удаляются, в Moodle и в сервисе ИИ. Семь дней — это срок, который им отводит сам сервис, поэтому больший период обещает то, чего Moodle выполнить не может: когда ежедневная задача за ними приходит, сервис уже дал им истечь. Сайт, чей сервис хранит их дольше, меняет это значение, чтобы они совпадали. Ноль хранит их до удаления пользователя, удаления курса или запроса о конфиденциальности.';
$string['selected'] = 'выбрано';
$string['sendmessage'] = 'Отправить сообщение';
$string['service_available'] = 'Сервис ИИ доступен.';
$string['service_status'] = 'Состояние сервиса';
$string['service_unavailable'] = 'Сервис ИИ недоступен: поставщик ИИ отключён на этом сайте.';
$string['student'] = 'Студент';
$string['task_purge_old_conversations'] = 'Удалять диалоги по истечении срока хранения';
$string['task_retry_pending_deletions'] = 'Повторить удаления бесед, не подтверждённые сервисом ИИ';
$string['teacher'] = 'Преподаватель';
$string['tutor_disabled_notice'] = 'ИИ-тьютор в настоящее время отключен для этого курса. Студенты не увидят интерфейс чата.';
$string['tutor_status'] = 'Статус ИИ-тьютора';
$string['tutorcustomization'] = 'Настройка тьютора';
$string['tutorname_default'] = 'ИИ-тьютор';
$string['tutorname_setting'] = 'Имя тьютора';
$string['tutorname_setting_desc'] = 'Настройте имя для отображения в заголовке чата. Вы можете использовать {teachername}, чтобы показать настоящее имя преподавателя курса, или ввести собственное имя. Примеры: "{teachername}" покажет "Иван Петров", "ИИ-ассистент" покажет "ИИ-ассистент".';
$string['typemessage'] = 'Введите ваше сообщение...';
$string['usage_in_course'] = 'Задано вопросов в этом курсе за последние {$a->days} дн.: {$a->questions}.';
$string['usage_unknown'] = 'Использование репетитора подсчитать нельзя: сайт не ведёт доступный журнал.';
$string['welcomemessage_default'] = 'Привет! Я {teachername}, ваш ИИ-ассистент. Чем я могу помочь вам сегодня?';
$string['welcomemessage_setting'] = 'Приветственное сообщение';
$string['welcomemessage_setting_desc'] = 'Настройте приветственное сообщение, отображаемое при открытии чата. Вы можете использовать заполнители: {teachername}, {coursename}, {username}, {firstname}';
$string['yesterday'] = 'Вчера';
