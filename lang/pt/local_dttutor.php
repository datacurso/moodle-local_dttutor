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
 * Portuguese language strings for Tutor-IA plugin.
 *
 * @package    local_dttutor
 * @copyright  2025 Datacurso
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['avatar'] = 'Avatar do Tutor IA';
$string['avatar_desc'] = 'Selecione o avatar para exibir no botão de chat flutuante do Tutor IA. Se nenhum for selecionado ou o arquivo não existir, o Avatar 1 será usado por padrão.';
$string['avatar_position'] = 'Posição do avatar';
$string['avatar_position_desc'] = 'Configure onde o botão flutuante do avatar do Tutor IA será exibido. Escolha uma posição predefinida em um canto ou personalize as coordenadas X,Y exatas. A visualização ao vivo mostra como aparecerá.';
$string['cachedef_course_knowledge'] = 'Cache do conhecimento do curso pré-carregado usado pelo chat';
$string['cachedef_sessions'] = 'Cache dos identificadores de sessão do chat do Tutor IA';
$string['char'] = 'caractere';
$string['chars'] = 'caracteres';
$string['check_usage_limit'] = 'Limite de uso do Tutor IA';
$string['check_usage_limit_disabled'] = 'O Tutor IA está desativado.';
$string['check_usage_limit_ok'] = 'Um limite de solicitações do provedor de IA da Datacurso limita as perguntas que um usuário pode enviar ao Tutor IA.';
$string['check_usage_limit_unbounded'] = 'Nenhum limite restringe as perguntas que um usuário pode enviar ao Tutor IA.';
$string['check_usage_limit_unknown'] = 'Não é possível ler os limites de solicitações do Tutor IA.';
$string['clear_selection'] = 'Limpar seleção';
$string['close'] = 'Fechar Tutor IA';
$string['content_chars_per_activity'] = 'Caracteres de material por atividade';
$string['content_chars_per_activity_desc'] = 'Quanto viaja de uma mesma atividade com cada pergunta. Um texto maior é cortado e o tutor é avisado de que está lendo um trecho.';
$string['content_chars_total'] = 'Caracteres de material por pergunta';
$string['content_chars_total_desc'] = 'Quanto material viaja no total com cada pergunta, somando todas as atividades. Limita o custo de cada resposta em créditos.';
$string['credits_left'] = 'Créditos disponíveis na licença';
$string['credits_unknown'] = 'Não foi possível consultar o saldo de créditos neste momento.';
$string['ctx_loc_activity'] = 'Localização: Atividade';
$string['ctx_loc_admin'] = 'Localização: Administração';
$string['ctx_loc_calendar'] = 'Localização: Calendário';
$string['ctx_loc_course'] = 'Localização: Curso';
$string['ctx_loc_dashboard'] = 'Localização: Painel';
$string['ctx_loc_files'] = 'Localização: Arquivos';
$string['ctx_loc_gradebook'] = 'Localização: Notas';
$string['ctx_loc_messages'] = 'Localização: Mensagens';
$string['ctx_loc_profile'] = 'Localização: Perfil';
$string['custom_prompt'] = 'Prompt personalizado';
$string['custom_prompt_desc'] = 'Instruções personalizadas para controlar o comportamento do tutor IA. Use este campo para fornecer diretrizes específicas, tom ou limites de conhecimento para o tutor.';
$string['customavatar'] = 'Avatar personalizado';
$string['customavatar_desc'] = 'Envie sua própria imagem de avatar personalizada. Isso substituirá o avatar predefinido selecionado.';
$string['customavatar_dimensions'] = 'Dimensões recomendadas: 200x200 pixels. Formatos suportados: PNG, JPG, JPEG, SVG. Tamanho máximo do arquivo: 512KB.';
$string['drawer_side'] = 'Lado de abertura da gaveta';
$string['drawer_side_help'] = 'Escolha de que lado a gaveta de chat abrirá. Isso é independente da posição do botão de avatar.';
$string['drawer_side_left'] = 'Abrir da esquerda';
$string['drawer_side_right'] = 'Abrir da direita';
$string['dttutor:use'] = 'Usar Tutor IA';
$string['edit_cancel'] = 'Cancelar';
$string['edit_message'] = 'Editar mensagem';
$string['edit_save'] = 'Salvar';
$string['enable_tutor_for_course'] = 'Ativar Tutor IA para este curso';
$string['enable_tutor_for_course_help'] = 'Quando ativado, o Tutor IA estará disponível para estudantes e professores neste curso.';
$string['enabled_by_default'] = 'Ativar o tutor em cursos novos';
$string['enabled_by_default_desc'] = 'Cursos novos começam com o tutor ativado, para que a implantação não precise ser feita curso a curso. O professor pode desativá-lo no seu curso.';
$string['error_api_not_configured'] = 'A configuração da API está ausente. Por favor, verifique suas configurações.';
$string['error_attempt_later'] = 'Ocorreu um erro. Por favor, tente novamente mais tarde.';
$string['error_conversation_counter_unavailable'] = 'Não foi possível verificar o seu limite de uso de IA neste momento, por isso o pedido não foi enviado. Tente novamente dentro de alguns minutos.';
$string['error_conversation_message_limit'] = 'Esta conversa atingiu o limite de {$a} mensagens. Inicie uma nova conversa para continuar perguntando.';
$string['error_conversation_not_started'] = 'Não foi possível iniciar a conversa, por isso a pergunta não foi enviada. Tente novamente.';
$string['error_daily_message_limit'] = 'Você atingiu o limite de hoje de {$a} perguntas ao tutor neste curso. Poderá perguntar novamente amanhã.';
$string['error_history_unavailable'] = 'Não foi possível carregar a conversa anterior. Você pode continuar conversando.';
$string['error_insufficient_tokens'] = 'Não há créditos de IA suficientes disponíveis para processar sua solicitação. Por favor, entre em contato com seu administrador para adicionar mais créditos e continuar usando o Tutor IA.';
$string['error_insufficient_tokens_short'] = 'Créditos insuficientes';
$string['error_internal'] = 'Erro interno: {$a}';
$string['error_invalid_coordinates'] = 'Coordenadas inválidas. Por favor, use valores CSS válidos (ex. 10px, 2rem, 50%)';
$string['error_invalid_message'] = 'Por favor, digite uma mensagem válida';
$string['error_invalid_position'] = 'Dados de posição inválidos';
$string['error_license_fallback'] = 'Erro de licença: {$a}';
$string['error_license_fallback_short'] = 'Erro de licença';
$string['error_license_missing'] = 'O Tutor IA não está disponível porque este site não tem uma licença do serviço de IA configurada. Por favor, entre em contato com seu administrador.';
$string['error_license_not_allowed'] = 'Sua licença não permite acesso ao serviço Tutor IA. Por favor, entre em contato com seu administrador para verificar o status de sua licença ou atualizar seu plano.';
$string['error_license_not_allowed_short'] = 'Erro de licença';
$string['error_message_too_long'] = '[Erro] A mensagem é muito longa. Máximo 4000 caracteres.';
$string['error_no_credits_fallback'] = 'Créditos insuficientes: {$a}';
$string['error_provider_disabled'] = 'O Tutor IA não está disponível porque o provedor de IA está desativado neste site. Entre em contato com o administrador.';
$string['error_quiz_in_progress'] = 'O Tutor IA não está disponível enquanto você tiver uma tentativa de questionário aberta. Envie-a, ou espere o prazo acabar, e o tutor volta.';
$string['error_ratelimit_exceeded'] = 'Você atingiu o limite de uso de IA. Você poderá usá-la novamente {$a}.';
$string['error_ratelimit_exceeded_later'] = 'Você atingiu o limite de uso de IA. Tente novamente mais tarde.';
$string['error_request_in_progress'] = 'Você já tem uma pergunta em andamento neste curso. Aguarde a resposta antes de fazer outra.';
$string['error_tutor_not_available'] = 'O Tutor IA não está disponível para este curso.';
$string['error_unexpected'] = 'Ocorreu um erro inesperado. Por favor, tente novamente.';
$string['error_unknown'] = 'Ocorreu um erro desconhecido. Por favor, tente novamente.';
$string['event_conversations_purged'] = 'Conversas excluídas no serviço de IA';
$string['event_service_failed'] = 'Falha do serviço de IA';
$string['event_tutor_used'] = 'Tutor IA utilizado';
$string['file_chars'] = 'Caracteres por documento';
$string['file_chars_desc'] = 'Quanto de um documento pode ser transmitido. O que fica de fora é anunciado ao tutor, para que ele indique que trabalha com um extrato.';
$string['include_content'] = 'Enviar o material do curso ao tutor IA';
$string['include_content_desc'] = 'Desativado. Ativá-lo envia ao serviço de IA da Datacurso, e de lá ao fornecedor do modelo de linguagem, o texto escrito pela equipe docente: a descrição de cada atividade, o corpo de uma página, os capítulos visíveis de um livro, as instruções de uma tarefa, o endereço de uma URL, as páginas de conteúdo de uma lição e os documentos que o curso distribui (arquivos PDF, Word, PowerPoint e de texto de até 10 MB), enviados inteiros para que o serviço possa lê-los: tudo o que um documento contém viaja com ele, incluindo nomes ou notas que uma lista possa ter. Nunca envia nada escrito pelas pessoas que fazem o curso, como publicações em fóruns, entradas de glossário, registros de bases de dados, páginas wiki ou envios, nem as perguntas de um questionário ou as páginas de pergunta de uma lição. Só viaja o material das atividades que o usuário já pode abrir. Deixá-lo desativado mantém o material do curso dentro da plataforma: o tutor responde então apenas com a estrutura do curso.';
$string['include_files'] = 'Ler os documentos do curso';
$string['include_files_desc'] = 'Envia ao serviço de IA da Datacurso os documentos anexados a recursos de arquivo, pastas e descrições de tarefa, que lê o texto deles para que o tutor possa responder a partir do seu conteúdo. São lidos PDF, Word e PowerPoint; o restante é indicado ao tutor como documento que ele não pode abrir. O que o estudante envia nunca é transmitido. Requer «Enviar o conteúdo do curso».';
$string['include_grades'] = 'Enviar as notas do estudante ao tutor IA';
$string['include_grades_desc'] = 'Quando ativado, as notas do próprio estudante no curso são adicionadas ao contexto enviado ao serviço Datacurso AI para que o tutor possa responder a perguntas sobre elas. Desativado por padrão para minimizar os dados pessoais transferidos.';
$string['line'] = 'linha';
$string['lines'] = 'linhas';
$string['loading'] = 'Carregando...';
$string['manage_tutor'] = 'Gerenciamento do Tutor IA';
$string['max_activities'] = 'Máximo de atividades enviadas ao tutor';
$string['max_activities_desc'] = 'Quantas atividades do curso são enviadas ao serviço de IA em cada pergunta. Em um curso extenso, enviar todas encarece cada resposta e esgota os créditos mais cedo. As atividades que ficam de fora são anunciadas ao tutor para que ele possa dizê-lo em vez de negar que existam.';
$string['maxconversationmessages_setting'] = 'Mensagens por conversa';
$string['maxconversationmessages_setting_desc'] = 'Mensagens que uma conversa do tutor aceita antes de o usuário precisar iniciar uma nova. Cada nova conversa conta para o limite de solicitações do provedor de IA da Datacurso (10 conversas por dia por padrão). Padrão: 30. Use 0 para não limitar.';
$string['maxdailymessages_setting'] = 'Perguntas por usuário, curso e dia';
$string['maxdailymessages_setting_desc'] = 'Perguntas que um usuário pode fazer ao tutor em um curso em um dia (dia civil do fuso horário do site). A pergunta é reservada antes de contatar o serviço de IA e conta mesmo que a resposta falhe. Padrão: 100. Não existe valor ilimitado: 0 não aceita perguntas, e um valor vazio ou inválido aplica o padrão.';
$string['new_conversation'] = 'Nova conversa';
$string['open'] = 'Abrir Tutor IA';
$string['pluginname'] = 'Tutor IA';
$string['position_custom'] = 'Posição personalizada';
$string['position_left'] = 'Canto inferior esquerdo';
$string['position_overlap_warning'] = 'Esta posição fica onde o Moodle coloca seus próprios controles flutuantes, como as mensagens. O botão pode cobri-los ou ficar coberto por eles.';
$string['position_preset'] = 'Posição predefinida';
$string['position_right'] = 'Canto inferior direito';
$string['position_x'] = 'Posição horizontal (X)';
$string['position_x_help'] = 'Distância da borda esquerda. Exemplos: 2rem, 20px, 5%. Use valores negativos para posicionar a partir da borda direita.';
$string['position_y'] = 'Posição vertical (Y)';
$string['position_y_help'] = 'Distância da borda inferior. Exemplos: 6rem, 80px, 10%. Use valores negativos para posicionar a partir da borda superior.';
$string['positiondisplay_corner'] = 'Posição: canto {$a->preset} | Gaveta: {$a->drawer}';
$string['positiondisplay_custom'] = 'Posição: X: {$a->x}, Y: {$a->y} | Gaveta: {$a->drawer}';
$string['preview'] = 'Visualização ao vivo';
$string['privacy:export:course_config'] = 'Configuração do tutor no curso';
$string['privacy:export:dayquota'] = 'Perguntas feitas ao tutor no curso {$a->courseid} em {$a->day}: {$a->used}.';
$string['privacy:export:messages_unavailable'] = 'As mensagens desta conversa são mantidas pelo serviço Datacurso AI e não puderam ser todas lidas ao gerar esta exportação (motivo: {$a}). Solicite a exportação novamente ou contate o administrador do site.';
$string['privacy:export:sessions'] = 'Sessões de chat';
$string['privacy:metadata:ai_model'] = 'O serviço de IA da Datacurso não gera a resposta por si: entrega a conversa e o conhecimento do curso a um modelo de linguagem de terceiros (hoje Google Gemini, ou OpenAI conforme o modelo em uso), que pode estar fora da União Europeia. A esse fornecedor chega apenas o texto do pedido: o identificador do usuário, o do site e o fuso horário são removidos antes do envio, de modo que ele não recebe nenhum identificador da pessoa que pergunta. Se esse fornecedor conserva o texto ou o usa para treinar seus modelos depende dos termos que a Datacurso acordou com ele, não deste plugin.';
$string['privacy:metadata:datacurso_ai'] = 'As mensagens do chat e o contexto do curso são enviados ao serviço de IA da Datacurso para gerar as respostas do tutor. Esse serviço os entrega por sua vez ao fornecedor do modelo de linguagem declarado abaixo.';
$string['privacy:metadata:datacurso_ai:cmid'] = 'O ID do módulo do curso que o usuário estava visualizando ao escrever a mensagem.';
$string['privacy:metadata:datacurso_ai:course_content'] = 'O texto do material do curso escrito pela equipe docente, das atividades que o usuário pode abrir, enviado apenas se o administrador habilitar.';
$string['privacy:metadata:datacurso_ai:course_files'] = 'O texto dos documentos que a equipe docente anexou ao curso, enviado apenas se o administrador habilitar sua leitura.';
$string['privacy:metadata:datacurso_ai:course_id'] = 'O ID do curso a que a conversa pertence, que também identifica as conversas a excluir em uma solicitação de eliminação.';
$string['privacy:metadata:datacurso_ai:course_structure'] = 'A estrutura do curso visível para o usuário (atividades, seções, datas e notas máximas).';
$string['privacy:metadata:datacurso_ai:custom_prompt'] = 'As instruções personalizadas institucionais configuradas pelo administrador.';
$string['privacy:metadata:datacurso_ai:grades'] = 'As notas do próprio usuário no curso, apenas quando a configuração "Enviar as notas do estudante" está ativada.';
$string['privacy:metadata:datacurso_ai:lang'] = 'O idioma atual do usuário.';
$string['privacy:metadata:datacurso_ai:messages'] = 'As mensagens do chat escritas pelo usuário e as respostas anteriores do tutor.';
$string['privacy:metadata:datacurso_ai:page_url'] = 'A URL da página do Moodle a partir da qual a mensagem foi enviada.';
$string['privacy:metadata:datacurso_ai:selected_text'] = 'O texto que o usuário selecionou na página para perguntar sobre ele.';
$string['privacy:metadata:datacurso_ai:site_id'] = 'O identificador anônimo deste site Moodle.';
$string['privacy:metadata:datacurso_ai:site_url'] = 'A URL deste site Moodle.';
$string['privacy:metadata:datacurso_ai:timezone'] = 'O fuso horário do usuário.';
$string['privacy:metadata:datacurso_ai:userid'] = 'Um pseudônimo que representa o usuário (um identificador derivado do ID de usuário do Moodle com um segredo deste site); o ID de usuário do Moodle nunca é enviado.';
$string['privacy:metadata:local_dttutor_course_config'] = 'Configuração do tutor IA por curso.';
$string['privacy:metadata:local_dttutor_course_config:timemodified'] = 'Quando a configuração foi modificada pela última vez.';
$string['privacy:metadata:local_dttutor_course_config:usermodified'] = 'O ID do usuário que modificou a configuração pela última vez.';
$string['privacy:metadata:local_dttutor_session'] = 'Identificadores das sessões de chat que um usuário abriu com o tutor Datacurso AI, armazenados para que possam ser excluídas remotamente.';
$string['privacy:metadata:local_dttutor_session:cmid'] = 'O ID do módulo do curso ao qual a sessão pertence (0 para todo o curso).';
$string['privacy:metadata:local_dttutor_session:courseid'] = 'O ID do curso ao qual a sessão pertence.';
$string['privacy:metadata:local_dttutor_session:remotesessionid'] = 'O identificador da sessão no serviço Datacurso AI.';
$string['privacy:metadata:local_dttutor_session:timecreated'] = 'Quando a sessão foi criada.';
$string['privacy:metadata:local_dttutor_session:timemodified'] = 'Quando a sessão foi renovada pela última vez.';
$string['privacy:metadata:local_dttutor_session:userid'] = 'O ID do usuário proprietário da sessão.';
$string['privacy:metadata:preference:dayquota'] = 'Perguntas que o usuário fez hoje ao tutor em cada curso, guardadas para aplicar a cota diária.';
$string['privacy:metadata:task_adhoc'] = 'Exclusões que o serviço Datacurso AI ainda não confirmou, na fila de tarefas ad hoc do Moodle. Cada uma é mantida apenas até o serviço confirmá-la e, até lá, é solicitada novamente.';
$string['privacy:metadata:task_adhoc:customdata'] = 'O identificador, no serviço Datacurso AI, da sessão que está sendo excluída, ou os IDs do usuário e do curso cujas conversas estão sendo excluídas.';
$string['recent_failures'] = 'Falhas do serviço de IA';
$string['recent_failures_desc'] = 'O tutor registrou {$a} falhas do serviço de IA no último dia. Procure o evento Falha do serviço de IA nos registros do site.';
$string['ref_bottom'] = 'Inferior';
$string['ref_left'] = 'Esquerda';
$string['ref_right'] = 'Direita';
$string['ref_top'] = 'Superior';
$string['reference_edge_x'] = 'Borda de referência horizontal';
$string['reference_edge_y'] = 'Borda de referência vertical';
$string['response_target_seconds'] = 'Tempo alvo de resposta';
$string['response_target_seconds_desc'] = 'Segundos que uma resposta pode demorar antes de o site a considerar tardia. Cada resposta é medida passo a passo —abrir a conversa, reunir o conhecimento do curso, gerar o texto e guardar as mensagens— e a medição é escrita no registro de desenvolvimento; a que ultrapassa este alvo é escrita também no registro de erros, de modo que o site fica sabendo sem que ninguém avise. Zero não compromete tempo algum e apenas a medição é mantida.';
$string['retention_days'] = 'Dias que as conversas são mantidas';
$string['retention_days_desc'] = 'As conversas mais antigas que isto são excluídas, no Moodle e no serviço de IA. Sete dias é o que o próprio serviço as conserva, de modo que um período maior promete algo que o Moodle não pode cumprir: quando a tarefa diária vai buscá-las, o serviço já as deixou expirar. Um site cujo serviço as conserve por mais tempo altera isto para que coincidam. Zero as mantém até que o usuário seja excluído, o curso seja excluído ou uma solicitação de privacidade as remova.';
$string['selected'] = 'selecionado';
$string['sendmessage'] = 'Enviar mensagem';
$string['service_available'] = 'O serviço de IA está disponível.';
$string['service_status'] = 'Estado do serviço';
$string['service_unavailable'] = 'O serviço de IA não está disponível: o provedor de IA está desativado neste site.';
$string['student'] = 'Estudante';
$string['task_purge_old_conversations'] = 'Excluir conversas que ultrapassam o período de retenção';
$string['task_retry_pending_deletions'] = 'Repetir as exclusões de conversas que o serviço de IA não confirmou';
$string['teacher'] = 'Professor';
$string['tutor_disabled_notice'] = 'O Tutor IA está desativado para este curso. Os estudantes não verão a interface de chat.';
$string['tutor_status'] = 'Status do Tutor IA';
$string['tutorcustomization'] = 'Personalização do Tutor';
$string['tutorname_default'] = 'Tutor IA';
$string['tutorname_setting'] = 'Nome do tutor';
$string['tutorname_setting_desc'] = 'Configure o nome a ser exibido no cabeçalho do chat. Você pode usar {teachername} para exibir o nome real do professor do curso ou inserir um nome personalizado. Exemplos: "{teachername}" exibirá "João Silva", "Assistente IA" exibirá "Assistente IA".';
$string['typemessage'] = 'Digite sua mensagem...';
$string['usage_in_course'] = '{$a->questions} perguntas feitas neste curso nos últimos {$a->days} dias.';
$string['usage_limit'] = 'Limite de uso';
$string['usage_limit_unbounded_cap_off'] = 'Nenhum limite restringe as perguntas que um usuário pode enviar ao tutor: o limite de mensagens do tutor está desativado no provedor de IA da Datacurso e "Mensagens por conversa" é 0, então cada conversa aceita qualquer número de mensagens. Cada pergunta é uma solicitação ao serviço de IA que consome créditos. Ative o limite de mensagens nas <a href="{$a}">configurações do tutor no provedor</a>, ou defina "Mensagens por conversa" acima de 0.';
$string['usage_limit_unbounded_starts_off'] = 'Nenhum limite restringe as perguntas que um usuário pode enviar ao tutor: o limite de conversas e o limite de mensagens do tutor estão desativados no provedor de IA da Datacurso. Cada pergunta é uma solicitação ao serviço de IA que consome créditos. Ative pelo menos um deles nas <a href="{$a}">configurações do tutor no provedor</a>.';
$string['usage_limit_unknown'] = 'Não é possível ler os limites de solicitações do tutor, porque o provedor de IA da Datacurso não está instalado ou é anterior à 1.10.3. Até que seja atualizado, não se conhece nenhum limite que restrinja as perguntas que um usuário pode enviar ao tutor.';
$string['usage_unknown'] = 'O uso do tutor não pode ser contado: este site não mantém um registro consultável.';
$string['welcomemessage_default'] = 'Olá! Eu sou {teachername}, seu assistente de IA. Como posso ajudar você hoje?';
$string['welcomemessage_setting'] = 'Mensagem de boas-vindas';
$string['welcomemessage_setting_desc'] = 'Personalize a mensagem de boas-vindas exibida quando o chat é aberto. Você pode usar marcadores de posição: {teachername}, {coursename}, {username}, {firstname}';
$string['yesterday'] = 'Ontem';
