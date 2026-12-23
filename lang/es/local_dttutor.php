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
 * Spanish language strings for Tutor-IA plugin.
 *
 * @package    local_dttutor
 * @copyright  2025 Datacurso
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['avatar'] = 'Avatar del Tutor IA';
$string['avatar_desc'] = 'Seleccione el avatar que se mostrará en el botón de chat flotante del Tutor IA. Si no se selecciona ninguno o el archivo no existe, se utilizará el Avatar 1 por defecto.';
$string['avatar_position'] = 'Posición del avatar';
$string['avatar_position_desc'] = 'Configure dónde se mostrará el botón flotante del avatar del Tutor IA. Elija una posición predefinida en una esquina o personalice las coordenadas X,Y exactas. La vista previa en vivo muestra cómo aparecerá.';
$string['cachedef_course_knowledge'] = 'Caché del conocimiento del curso precargado utilizado por el chat';
$string['cachedef_sessions'] = 'Caché de los identificadores de sesión del chat del Tutor IA';
$string['char'] = 'carácter';
$string['chars'] = 'caracteres';
$string['check_usage_limit'] = 'Límite de uso del Tutor IA';
$string['check_usage_limit_disabled'] = 'El Tutor IA está desactivado.';
$string['check_usage_limit_ok'] = 'Un límite de solicitudes del proveedor de IA de Datacurso acota las preguntas que un usuario puede enviar al Tutor IA.';
$string['check_usage_limit_unbounded'] = 'Ningún límite acota las preguntas que un usuario puede enviar al Tutor IA.';
$string['check_usage_limit_unknown'] = 'No se pueden leer los límites de solicitudes del Tutor IA.';
$string['clear_selection'] = 'Borrar selección';
$string['close'] = 'Cerrar Tutor IA';
$string['content_chars_per_activity'] = 'Caracteres de material por actividad';
$string['content_chars_per_activity_desc'] = 'Cuánto viaja de una misma actividad con cada pregunta. Un texto más largo se recorta y se avisa al tutor de que está leyendo un extracto.';
$string['content_chars_total'] = 'Caracteres de material por pregunta';
$string['content_chars_total_desc'] = 'Cuánto material viaja en total con cada pregunta, sumando todas las actividades. Acota lo que cuesta cada respuesta en créditos.';
$string['credits_left'] = 'Créditos disponibles en la licencia';
$string['credits_unknown'] = 'No se pudo consultar el saldo de créditos en este momento.';
$string['ctx_loc_activity'] = 'Ubicación: Actividad';
$string['ctx_loc_admin'] = 'Ubicación: Administración';
$string['ctx_loc_calendar'] = 'Ubicación: Calendario';
$string['ctx_loc_course'] = 'Ubicación: Curso';
$string['ctx_loc_dashboard'] = 'Ubicación: Tablero';
$string['ctx_loc_files'] = 'Ubicación: Archivos';
$string['ctx_loc_gradebook'] = 'Ubicación: Calificaciones';
$string['ctx_loc_messages'] = 'Ubicación: Mensajes';
$string['ctx_loc_profile'] = 'Ubicación: Perfil';
$string['custom_prompt'] = 'Prompt personalizado';
$string['custom_prompt_desc'] = 'Instrucciones personalizadas para controlar el comportamiento del tutor IA. Utilice este campo para proporcionar directrices específicas, tono o límites de conocimiento para el tutor.';
$string['customavatar'] = 'Avatar personalizado';
$string['customavatar_desc'] = 'Suba su propia imagen de avatar personalizada. Esto anulará el avatar predefinido seleccionado.';
$string['customavatar_dimensions'] = 'Dimensiones recomendadas: 200x200 píxeles. Formatos soportados: PNG, JPG, JPEG, SVG. Tamaño máximo de archivo: 512KB.';
$string['drawer_side'] = 'Lado de apertura del cajón';
$string['drawer_side_help'] = 'Elija desde qué lado se abrirá el cajón de chat. Esto es independiente de la posición del botón de avatar.';
$string['drawer_side_left'] = 'Abrir desde la izquierda';
$string['drawer_side_right'] = 'Abrir desde la derecha';
$string['dttutor:use'] = 'Usar Tutor IA';
$string['edit_cancel'] = 'Cancelar';
$string['edit_message'] = 'Editar mensaje';
$string['edit_save'] = 'Guardar';
$string['enable_tutor_for_course'] = 'Habilitar Tutor IA para este curso';
$string['enable_tutor_for_course_help'] = 'Cuando está habilitado, el Tutor IA estará disponible para estudiantes y profesores en este curso.';
$string['enabled_by_default'] = 'Activar el tutor en los cursos nuevos';
$string['enabled_by_default_desc'] = 'Los cursos nuevos empiezan con el tutor activado, de modo que la puesta en marcha en todo el sitio no obliga a entrar curso por curso. El docente puede desactivarlo en su curso.';
$string['error_api_not_configured'] = 'Falta la configuración de la API. Por favor, revise su configuración.';
$string['error_attempt_later'] = 'Ocurrió un error. Por favor, inténtelo de nuevo más tarde.';
$string['error_conversation_counter_unavailable'] = 'No se pudo comprobar su límite de uso de IA en este momento, así que la solicitud no se envió. Inténtelo de nuevo en unos minutos.';
$string['error_conversation_message_limit'] = 'Esta conversación alcanzó su límite de {$a} mensajes. Inicie una conversación nueva para seguir preguntando.';
$string['error_conversation_not_started'] = 'No se pudo iniciar la conversación, por lo que la pregunta no se envió. Inténtelo de nuevo.';
$string['error_daily_message_limit'] = 'Alcanzó el límite de hoy de {$a} preguntas al tutor en este curso. Podrá volver a preguntar mañana.';
$string['error_history_unavailable'] = 'No se pudo cargar la conversación anterior. Puede seguir conversando.';
$string['error_insufficient_tokens'] = 'No hay suficientes créditos de IA disponibles para procesar su solicitud. Por favor, contacte a su administrador para añadir más créditos y continuar usando el Tutor IA.';
$string['error_insufficient_tokens_short'] = 'Créditos insuficientes';
$string['error_internal'] = 'Error interno: {$a}';
$string['error_invalid_coordinates'] = 'Coordenadas inválidas. Por favor use valores CSS válidos (ej., 10px, 2rem, 50%)';
$string['error_invalid_message'] = 'Por favor introduzca un mensaje válido';
$string['error_invalid_position'] = 'Datos de posición inválidos';
$string['error_license_fallback'] = 'Error de licencia: {$a}';
$string['error_license_fallback_short'] = 'Error de licencia';
$string['error_license_missing'] = 'El Tutor IA no está disponible porque este sitio no tiene configurada una licencia del servicio de IA. Por favor, contacte a su administrador.';
$string['error_license_not_allowed'] = 'Su licencia no permite el acceso al servicio Tutor IA. Por favor, contacte a su administrador para verificar el estado de su licencia o actualizar su plan.';
$string['error_license_not_allowed_short'] = 'Error de licencia';
$string['error_message_too_long'] = '[Error] El mensaje es demasiado largo. Máximo 4000 caracteres.';
$string['error_no_credits_fallback'] = 'Créditos insuficientes: {$a}';
$string['error_provider_disabled'] = 'El Tutor IA no está disponible porque el proveedor de IA está desactivado en este sitio. Por favor, contacte a su administrador.';
$string['error_quiz_in_progress'] = 'El Tutor IA no está disponible mientras tienes un intento de cuestionario abierto. Envíalo, o espera a que se agote su plazo, y el tutor vuelve.';
$string['error_ratelimit_exceeded'] = 'Alcanzó el límite de uso de IA. Podrá volver a usarla {$a}';
$string['error_ratelimit_exceeded_later'] = 'Alcanzó el límite de uso de IA. Inténtelo de nuevo más tarde.';
$string['error_request_in_progress'] = 'Ya tienes una pregunta en curso en este curso. Espera su respuesta antes de hacer otra.';
$string['error_tutor_not_available'] = 'El Tutor IA no está disponible para este curso.';
$string['error_unexpected'] = 'Ocurrió un error inesperado. Por favor, inténtelo de nuevo.';
$string['error_unknown'] = 'Ocurrió un error desconocido. Por favor, inténtelo de nuevo.';
$string['event_conversations_purged'] = 'Conversaciones borradas en el servicio de IA';
$string['event_service_failed'] = 'Fallo del servicio de IA';
$string['event_tutor_used'] = 'Tutor IA utilizado';
$string['file_chars'] = 'Caracteres por documento';
$string['file_chars_desc'] = 'Cuánto de un documento puede viajar. Lo que queda fuera se le anuncia al tutor, de modo que indique que trabaja con un extracto.';
$string['include_content'] = 'Enviar el material del curso al tutor IA';
$string['include_content_desc'] = 'Desactivado. Activarlo envía al servicio de IA de Datacurso, y desde ahí al proveedor del modelo de lenguaje, el texto escrito por la parte docente: la descripción de cada actividad, el cuerpo de una página, los capítulos visibles de un libro, las instrucciones de una tarea, la dirección de una URL, las páginas de contenido de una lección y los documentos que reparte el curso (archivos PDF, Word, PowerPoint y de texto de hasta 10 MB), que se envían completos para que el servicio los lea: todo lo que contenga un documento viaja con él, incluidos los nombres o calificaciones que pueda tener una lista. Nunca envía nada escrito por las personas que toman el curso, como publicaciones en foros, entradas de glosario, registros de bases de datos, páginas wiki o envíos, ni las preguntas de un cuestionario o las páginas de pregunta de una lección. Solo viaja el material de las actividades que el usuario ya puede abrir. Dejarlo desactivado mantiene el material del curso dentro de la plataforma: el tutor responde entonces solo con la estructura del curso.';
$string['include_files'] = 'Leer los documentos del curso';
$string['include_files_desc'] = 'Envía al servicio de IA de Datacurso los documentos adjuntos a recursos de archivo, carpetas y descripciones de tarea, que lee su texto para que el tutor pueda responder a partir de ellos. Se leen PDF, Word y PowerPoint; lo demás se le nombra al tutor como documento que no puede abrir. Lo que sube el estudiante no se envía nunca. Requiere «Enviar el contenido del curso».';
$string['include_grades'] = 'Enviar las calificaciones del estudiante al tutor IA';
$string['include_grades_desc'] = 'Cuando está habilitado, las calificaciones del propio estudiante en el curso se añaden al contexto enviado al servicio Datacurso AI para que el tutor pueda responder preguntas sobre ellas. Deshabilitado por defecto para minimizar los datos personales transferidos.';
$string['line'] = 'línea';
$string['lines'] = 'líneas';
$string['loading'] = 'Cargando...';
$string['manage_tutor'] = 'Gestión del Tutor IA';
$string['max_activities'] = 'Máximo de actividades enviadas al tutor';
$string['max_activities_desc'] = 'Cuántas actividades del curso viajan al servicio de IA con cada pregunta. En un curso extenso, enviarlas todas encarece cada respuesta y agota antes los créditos. Las actividades que quedan fuera se anuncian al tutor para que pueda decirlo en lugar de negar que existan.';
$string['maxconversationmessages_setting'] = 'Mensajes por conversación';
$string['maxconversationmessages_setting_desc'] = 'Mensajes que acepta una conversación del tutor antes de que el usuario deba iniciar una nueva. Cada conversación nueva cuenta para el límite de solicitudes del proveedor de IA de Datacurso (10 conversaciones por día por defecto). Valor por defecto: 30. Use 0 para no limitar.';
$string['maxdailymessages_setting'] = 'Preguntas por usuario, curso y día';
$string['maxdailymessages_setting_desc'] = 'Preguntas que un usuario puede hacer al tutor en un curso en un día (día natural de la zona horaria del sitio). La pregunta se reserva antes de contactar con el servicio de IA y cuenta aunque su respuesta falle. Valor por defecto: 100. No existe un valor ilimitado: 0 no admite ninguna pregunta, y un valor vacío o no válido aplica el valor por defecto.';
$string['new_conversation'] = 'Nueva conversación';
$string['open'] = 'Abrir Tutor IA';
$string['pluginname'] = 'Tutor IA';
$string['position_custom'] = 'Posición personalizada';
$string['position_left'] = 'Esquina inferior izquierda';
$string['position_overlap_warning'] = 'Esta posición coincide con la zona donde Moodle coloca sus propios controles flotantes, como el cajón de mensajería. El botón puede taparlos o quedar tapado por ellos.';
$string['position_preset'] = 'Posición predefinida';
$string['position_right'] = 'Esquina inferior derecha';
$string['position_x'] = 'Posición horizontal (X)';
$string['position_x_help'] = 'Distancia desde el borde izquierdo. Ejemplos: 2rem, 20px, 5%. Use valores negativos para posicionar desde el borde derecho.';
$string['position_y'] = 'Posición vertical (Y)';
$string['position_y_help'] = 'Distancia desde el borde inferior. Ejemplos: 6rem, 80px, 10%. Use valores negativos para posicionar desde el borde superior.';
$string['positiondisplay_corner'] = 'Posición: esquina {$a->preset} | Cajón: {$a->drawer}';
$string['positiondisplay_custom'] = 'Posición: X: {$a->x}, Y: {$a->y} | Cajón: {$a->drawer}';
$string['preview'] = 'Vista previa en vivo';
$string['privacy:export:course_config'] = 'Configuración del tutor en el curso';
$string['privacy:export:dayquota'] = 'Preguntas hechas al tutor en el curso {$a->courseid} el {$a->day}: {$a->used}.';
$string['privacy:export:messages_unavailable'] = 'Los mensajes de esta conversación los guarda el servicio Datacurso AI y no se pudieron leer todos al generar esta exportación (motivo: {$a}). Solicite la exportación de nuevo o contacte con el administrador del sitio.';
$string['privacy:export:sessions'] = 'Sesiones de chat';
$string['privacy:metadata:ai_model'] = 'El servicio de IA de Datacurso no genera la respuesta por sí mismo: entrega la conversación y el conocimiento del curso a un modelo de lenguaje de un tercero (hoy Google Gemini, u OpenAI según el modelo en uso), que puede estar fuera de la Unión Europea. A ese proveedor llega solo el texto de la petición: el identificador del usuario, el del sitio y la zona horaria se eliminan antes de enviarla, de modo que no recibe ningún identificador de la persona que pregunta. Que ese proveedor conserve el texto o lo use para entrenar sus modelos depende de los términos que Datacurso haya acordado con él, no de este plugin.';
$string['privacy:metadata:datacurso_ai'] = 'Los mensajes del chat y el contexto del curso se envían al servicio de IA de Datacurso para generar las respuestas del tutor. Ese servicio los entrega a su vez al proveedor del modelo de lenguaje declarado más abajo.';
$string['privacy:metadata:datacurso_ai:cmid'] = 'El ID del módulo del curso que el usuario estaba viendo al escribir el mensaje.';
$string['privacy:metadata:datacurso_ai:course_content'] = 'El texto del material del curso redactado por el profesorado, de las actividades que el usuario puede abrir, enviado solo si el administrador lo habilita.';
$string['privacy:metadata:datacurso_ai:course_files'] = 'El texto de los documentos que el profesorado adjuntó al curso, enviado solo si el administrador habilita su lectura.';
$string['privacy:metadata:datacurso_ai:course_id'] = 'El ID del curso al que pertenece la conversación, que además identifica las conversaciones a eliminar en una solicitud de supresión.';
$string['privacy:metadata:datacurso_ai:course_structure'] = 'La estructura del curso visible para el usuario (actividades, secciones, fechas y calificaciones máximas).';
$string['privacy:metadata:datacurso_ai:custom_prompt'] = 'Las instrucciones personalizadas institucionales configuradas por el administrador.';
$string['privacy:metadata:datacurso_ai:grades'] = 'Las calificaciones del propio usuario en el curso, solo cuando el ajuste "Enviar las calificaciones del estudiante" está habilitado.';
$string['privacy:metadata:datacurso_ai:lang'] = 'El idioma actual del usuario.';
$string['privacy:metadata:datacurso_ai:messages'] = 'Los mensajes del chat escritos por el usuario y las respuestas anteriores del tutor.';
$string['privacy:metadata:datacurso_ai:page_url'] = 'La URL de la página de Moodle desde la que se envió el mensaje.';
$string['privacy:metadata:datacurso_ai:selected_text'] = 'El texto que el usuario seleccionó en la página para preguntar sobre él.';
$string['privacy:metadata:datacurso_ai:site_id'] = 'El identificador anónimo de este sitio Moodle.';
$string['privacy:metadata:datacurso_ai:site_url'] = 'La URL de este sitio Moodle.';
$string['privacy:metadata:datacurso_ai:timezone'] = 'La zona horaria del usuario.';
$string['privacy:metadata:datacurso_ai:userid'] = 'Un seudónimo que representa al usuario (un identificador derivado del ID de usuario de Moodle con un secreto de este sitio); el ID de usuario de Moodle nunca se envía.';
$string['privacy:metadata:local_dttutor_course_config'] = 'Configuración del tutor IA por curso.';
$string['privacy:metadata:local_dttutor_course_config:timemodified'] = 'Cuándo se modificó la configuración por última vez.';
$string['privacy:metadata:local_dttutor_course_config:usermodified'] = 'El ID del usuario que modificó la configuración por última vez.';
$string['privacy:metadata:local_dttutor_session'] = 'Identificadores de las sesiones de chat que un usuario abrió con el tutor Datacurso AI, almacenados para poder eliminarlas de forma remota.';
$string['privacy:metadata:local_dttutor_session:cmid'] = 'El ID del módulo del curso al que pertenece la sesión (0 para todo el curso).';
$string['privacy:metadata:local_dttutor_session:courseid'] = 'El ID del curso al que pertenece la sesión.';
$string['privacy:metadata:local_dttutor_session:remotesessionid'] = 'El identificador de la sesión en el servicio Datacurso AI.';
$string['privacy:metadata:local_dttutor_session:timecreated'] = 'Cuándo se creó la sesión.';
$string['privacy:metadata:local_dttutor_session:timemodified'] = 'Cuándo se renovó la sesión por última vez.';
$string['privacy:metadata:local_dttutor_session:userid'] = 'El ID del usuario propietario de la sesión.';
$string['privacy:metadata:preference:dayquota'] = 'Preguntas que el usuario hizo hoy al tutor en cada curso, guardadas para aplicar la cuota diaria.';
$string['privacy:metadata:task_adhoc'] = 'Eliminaciones que el servicio Datacurso AI aún no ha confirmado, en la cola de tareas ad hoc de Moodle. Cada una se conserva solo hasta que el servicio la confirma, y hasta entonces se vuelve a solicitar.';
$string['privacy:metadata:task_adhoc:customdata'] = 'El identificador en el servicio Datacurso AI de la sesión que se está eliminando, o los ID del usuario y del curso cuyas conversaciones se están eliminando.';
$string['recent_failures'] = 'Fallos del servicio de IA';
$string['recent_failures_desc'] = 'El tutor registró {$a} fallos del servicio de IA en el último día. Busque el evento Fallo del servicio de IA en los registros del sitio para ver cuáles fueron.';
$string['ref_bottom'] = 'Abajo';
$string['ref_left'] = 'Izquierda';
$string['ref_right'] = 'Derecha';
$string['ref_top'] = 'Arriba';
$string['reference_edge_x'] = 'Borde de referencia horizontal';
$string['reference_edge_y'] = 'Borde de referencia vertical';
$string['response_target_seconds'] = 'Tiempo objetivo de respuesta';
$string['response_target_seconds_desc'] = 'Segundos que puede tardar una respuesta antes de que el sitio la considere tardía. Cada respuesta se mide paso a paso —abrir la conversación, reunir el conocimiento del curso, generar el texto y guardar los mensajes— y la medición se escribe en el registro de desarrollo; la que supera este objetivo se escribe además en el registro de errores, de modo que el sitio se entera sin que nadie se lo diga. Cero no compromete ningún tiempo y solo se conserva la medición.';
$string['retention_days'] = 'Días que se conservan las conversaciones';
$string['retention_days_desc'] = 'Las conversaciones más antiguas que esto se eliminan, en Moodle y en el servicio de IA. Siete días es lo que el propio servicio las conserva, de modo que un periodo mayor promete algo que Moodle no puede cumplir: cuando la tarea diaria va a buscarlas, el servicio ya las ha dejado caducar. Un sitio cuyo servicio las conserve más tiempo cambia esto para que coincidan. Cero las mantiene hasta que se elimine el usuario, se elimine el curso o una solicitud de privacidad las retire.';
$string['selected'] = 'seleccionado';
$string['sendmessage'] = 'Enviar mensaje';
$string['service_available'] = 'El servicio de IA está disponible.';
$string['service_status'] = 'Estado del servicio';
$string['service_unavailable'] = 'El servicio de IA no está disponible: el proveedor de IA está desactivado en este sitio.';
$string['student'] = 'Estudiante';
$string['task_purge_old_conversations'] = 'Eliminar las conversaciones que superan el periodo de retención';
$string['task_retry_pending_deletions'] = 'Reintentar las eliminaciones de conversaciones que el servicio de IA no ha confirmado';
$string['teacher'] = 'Profesor';
$string['tutor_disabled_notice'] = 'El Tutor IA está actualmente deshabilitado para este curso. Los estudiantes no verán la interfaz de chat.';
$string['tutor_status'] = 'Estado del Tutor IA';
$string['tutorcustomization'] = 'Personalización del Tutor';
$string['tutorname_default'] = 'Tutor IA';
$string['tutorname_setting'] = 'Nombre del tutor';
$string['tutorname_setting_desc'] = 'Configure el nombre que se mostrará en el encabezado del chat. Puede usar {teachername} para mostrar el nombre real del profesor del curso, o introducir un nombre personalizado. Ejemplos: "{teachername}" mostrará "Juan Pérez", "Asistente IA" mostrará "Asistente IA".';
$string['typemessage'] = 'Escriba su mensaje...';
$string['usage_in_course'] = '{$a->questions} preguntas realizadas en este curso en los últimos {$a->days} días.';
$string['usage_limit'] = 'Límite de uso';
$string['usage_limit_unbounded_cap_off'] = 'Ningún límite acota las preguntas que un usuario puede enviar al tutor: el límite de mensajes del tutor está desactivado en el proveedor de IA de Datacurso y "Mensajes por conversación" es 0, así que cada conversación acepta cualquier número de mensajes. Cada pregunta es una solicitud al servicio de IA que consume créditos. Active el límite de mensajes en los <a href="{$a}">ajustes del tutor en el proveedor</a>, o ponga "Mensajes por conversación" por encima de 0.';
$string['usage_limit_unbounded_starts_off'] = 'Ningún límite acota las preguntas que un usuario puede enviar al tutor: el límite de conversaciones y el límite de mensajes del tutor están desactivados en el proveedor de IA de Datacurso. Cada pregunta es una solicitud al servicio de IA que consume créditos. Active al menos uno de ellos en los <a href="{$a}">ajustes del tutor en el proveedor</a>.';
$string['usage_limit_unknown'] = 'No se pueden leer los límites de solicitudes del tutor, porque el proveedor de IA de Datacurso no está instalado o es anterior a la 1.10.3. Mientras no se actualice, no se sabe de ningún límite que acote las preguntas que un usuario puede enviar al tutor.';
$string['usage_unknown'] = 'No se puede contar el uso del tutor: este sitio no conserva un registro consultable.';
$string['welcomemessage_default'] = '¡Hola! Soy {teachername}, tu asistente de IA. ¿Cómo puedo ayudarte hoy?';
$string['welcomemessage_setting'] = 'Mensaje de bienvenida';
$string['welcomemessage_setting_desc'] = 'Personalice el mensaje de bienvenida que se muestra cuando se abre el chat. Puede usar marcadores de posición: {teachername}, {coursename}, {username}, {firstname}';
$string['yesterday'] = 'Ayer';
