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
 * French language strings for Tutor-IA plugin.
 *
 * @package    local_dttutor
 * @copyright  2025 Datacurso
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['avatar'] = 'Avatar du tuteur IA';
$string['avatar_desc'] = 'Sélectionnez l\'avatar à afficher sur le bouton de chat flottant du tuteur IA. Si aucun n\'est sélectionné ou si le fichier n\'existe pas, l\'Avatar 1 sera utilisé par défaut.';
$string['avatar_position'] = 'Position de l\'avatar';
$string['avatar_position_desc'] = 'Configurez où le bouton flottant de l\'avatar du tuteur IA sera affiché. Choisissez une position prédéfinie dans un coin ou personnalisez les coordonnées X,Y exactes. L\'aperçu en direct montre comment il apparaîtra.';
$string['cachedef_course_knowledge'] = 'Cache des connaissances de cours préchargées utilisées par le chat';
$string['cachedef_sessions'] = 'Cache des identifiants de session du chat du tuteur IA';
$string['char'] = 'caractère';
$string['chars'] = 'caractères';
$string['check_usage_limit'] = 'Limite d\'utilisation du Tuteur IA';
$string['check_usage_limit_disabled'] = 'Le Tuteur IA est désactivé.';
$string['check_usage_limit_ok'] = 'Une limite de requêtes du fournisseur d\'IA Datacurso borne les questions qu\'un utilisateur peut envoyer au Tuteur IA.';
$string['check_usage_limit_unbounded'] = 'Aucune limite ne borne les questions qu\'un utilisateur peut envoyer au Tuteur IA.';
$string['check_usage_limit_unknown'] = 'Les limites de requêtes du Tuteur IA ne peuvent pas être lues.';
$string['clear_selection'] = 'Effacer la sélection';
$string['close'] = 'Fermer le tuteur IA';
$string['content_chars_per_activity'] = 'Caractères de matériel par activité';
$string['content_chars_per_activity_desc'] = 'Quelle part d\'une même activité circule avec une question. Un texte plus long est coupé et le tuteur est averti qu\'il lit un extrait.';
$string['content_chars_total'] = 'Caractères de matériel par question';
$string['content_chars_total_desc'] = 'Quelle quantité de matériel circule au total avec chaque question, toutes activités confondues. Cela borne le coût de chaque réponse en crédits.';
$string['credits_left'] = 'Crédits restants sur la licence';
$string['credits_unknown'] = 'Le solde de crédits n\'a pas pu être consulté pour le moment.';
$string['ctx_loc_activity'] = 'Emplacement : Activité';
$string['ctx_loc_admin'] = 'Emplacement : Administration';
$string['ctx_loc_calendar'] = 'Emplacement : Calendrier';
$string['ctx_loc_course'] = 'Emplacement : Cours';
$string['ctx_loc_dashboard'] = 'Emplacement : Tableau de bord';
$string['ctx_loc_files'] = 'Emplacement : Fichiers';
$string['ctx_loc_gradebook'] = 'Emplacement : Carnet de notes';
$string['ctx_loc_messages'] = 'Emplacement : Messages';
$string['ctx_loc_profile'] = 'Emplacement : Profil';
$string['custom_prompt'] = 'Prompt personnalisé';
$string['custom_prompt_desc'] = 'Instructions personnalisées pour contrôler le comportement du tuteur IA. Utilisez ce champ pour fournir des directives spécifiques, un ton ou des limites de connaissances pour le tuteur.';
$string['customavatar'] = 'Avatar personnalisé';
$string['customavatar_desc'] = 'Téléchargez votre propre image d\'avatar personnalisée. Cela remplacera l\'avatar prédéfini sélectionné.';
$string['customavatar_dimensions'] = 'Dimensions recommandées : 200x200 pixels. Formats supportés : PNG, JPG, JPEG, SVG. Taille maximale du fichier : 512KB.';
$string['drawer_side'] = 'Côté d\'ouverture du tiroir';
$string['drawer_side_help'] = 'Choisissez de quel côté le tiroir de chat s\'ouvrira. C\'est indépendant de la position du bouton d\'avatar.';
$string['drawer_side_left'] = 'Ouvrir depuis la gauche';
$string['drawer_side_right'] = 'Ouvrir depuis la droite';
$string['dttutor:use'] = 'Utiliser le tuteur IA';
$string['edit_cancel'] = 'Annuler';
$string['edit_message'] = 'Modifier le message';
$string['edit_save'] = 'Enregistrer';
$string['enable_tutor_for_course'] = 'Activer le tuteur IA pour ce cours';
$string['enable_tutor_for_course_help'] = 'Lorsqu\'il est activé, le tuteur IA sera disponible pour les étudiants et les enseignants dans ce cours.';
$string['enabled_by_default'] = 'Activer le tuteur dans les nouveaux cours';
$string['enabled_by_default_desc'] = 'Les nouveaux cours démarrent avec le tuteur activé, afin que le déploiement ne se fasse pas cours par cours. L\'enseignant peut le désactiver dans son cours.';
$string['error_api_not_configured'] = 'La configuration de l\'API est manquante. Veuillez vérifier vos paramètres.';
$string['error_attempt_later'] = 'Une erreur s\'est produite. Veuillez réessayer plus tard.';
$string['error_conversation_counter_unavailable'] = 'Votre limite d’utilisation de l’IA n’a pas pu être vérifiée pour le moment, la demande n’a donc pas été envoyée. Veuillez réessayer dans quelques minutes.';
$string['error_conversation_message_limit'] = 'Cette conversation a atteint sa limite de {$a} messages. Démarrez une nouvelle conversation pour continuer à poser des questions.';
$string['error_conversation_not_started'] = 'La conversation n\'a pas pu être démarrée, la question n\'a donc pas été envoyée. Veuillez réessayer.';
$string['error_daily_message_limit'] = 'Vous avez atteint la limite du jour de {$a} questions au tuteur dans ce cours. Vous pourrez en poser de nouveau demain.';
$string['error_history_unavailable'] = 'La conversation précédente n\'a pas pu être chargée. Vous pouvez continuer à discuter.';
$string['error_insufficient_tokens'] = 'Il n\'y a pas assez de crédits IA disponibles pour traiter votre demande. Veuillez contacter votre administrateur pour ajouter plus de crédits et continuer à utiliser le tuteur IA.';
$string['error_insufficient_tokens_short'] = 'Crédits insuffisants';
$string['error_internal'] = 'Erreur interne : {$a}';
$string['error_invalid_coordinates'] = 'Coordonnées invalides. Veuillez utiliser des valeurs CSS valides (ex. 10px, 2rem, 50%)';
$string['error_invalid_message'] = 'Veuillez entrer un message valide';
$string['error_invalid_position'] = 'Données de position invalides';
$string['error_license_fallback'] = 'Erreur de licence : {$a}';
$string['error_license_fallback_short'] = 'Erreur de licence';
$string['error_license_missing'] = 'Le Tuteur IA n\'est pas disponible, car aucune licence du service d\'IA n\'est configurée sur ce site. Veuillez contacter votre administrateur.';
$string['error_license_not_allowed'] = 'Votre licence ne permet pas l\'accès au service Tuteur IA. Veuillez contacter votre administrateur pour vérifier l\'état de votre licence ou mettre à niveau votre plan.';
$string['error_license_not_allowed_short'] = 'Erreur de licence';
$string['error_message_too_long'] = '[Erreur] Le message est trop long. Maximum 4000 caractères.';
$string['error_no_credits_fallback'] = 'Crédits insuffisants : {$a}';
$string['error_provider_disabled'] = 'Le Tuteur IA n\'est pas disponible car le fournisseur d\'IA est désactivé sur ce site. Veuillez contacter votre administrateur.';
$string['error_quiz_in_progress'] = 'Le Tuteur IA n\'est pas disponible tant qu\'une tentative de test est ouverte. Envoyez-la, ou attendez la fin du délai, et le tuteur revient.';
$string['error_ratelimit_exceeded'] = 'Vous avez atteint la limite d’utilisation de l’IA. Vous pourrez l’utiliser à nouveau {$a}.';
$string['error_ratelimit_exceeded_later'] = 'Vous avez atteint la limite d’utilisation de l’IA. Veuillez réessayer plus tard.';
$string['error_request_in_progress'] = 'Vous avez déjà une question en cours dans ce cours. Attendez sa réponse avant d\'en poser une autre.';
$string['error_tutor_not_available'] = 'Le tuteur IA n\'est pas disponible pour ce cours.';
$string['error_unexpected'] = 'Une erreur inattendue s\'est produite. Veuillez réessayer.';
$string['error_unknown'] = 'Une erreur inconnue s\'est produite. Veuillez réessayer.';
$string['event_conversations_purged'] = 'Conversations supprimées sur le service d\'IA';
$string['event_service_failed'] = 'Échec du service d\'IA';
$string['event_tutor_used'] = 'Tuteur IA utilisé';
$string['file_chars'] = 'Caractères par document';
$string['file_chars_desc'] = 'La part d\'un document qui peut être transmise. Ce qui est laissé de côté est signalé au tuteur, afin qu\'il indique travailler à partir d\'un extrait.';
$string['include_content'] = 'Envoyer le matériel du cours au tuteur IA';
$string['include_content_desc'] = 'Désactivé. L\'activer envoie au service d\'IA de Datacurso, et de là au fournisseur du modèle de langage, le texte rédigé par l\'équipe enseignante: la description de chaque activité, le corps d\'une page, les chapitres visibles d\'un livre, les instructions d\'un devoir, l\'adresse d\'une URL, les pages de contenu d\'une leçon et les documents que le cours distribue (fichiers PDF, Word, PowerPoint et texte jusqu\'à 10 Mo), envoyés en entier pour que le service puisse les lire: tout ce que contient un document voyage avec lui, y compris les noms ou les notes qu\'une liste peut contenir. Il n\'envoie jamais ce qu\'écrivent les personnes inscrites, messages de forum, entrées de glossaire, enregistrements de base de données, pages de wiki ou dépôts, ni les questions d\'un test ou les pages de question d\'une leçon. Seul le matériel des activités que la personne peut déjà ouvrir circule. Le laisser désactivé garde le matériel du cours dans la plateforme: le tuteur répond alors avec la seule structure du cours.';
$string['include_files'] = 'Lire les documents du cours';
$string['include_files_desc'] = 'Envoie au service d\'IA de Datacurso les documents joints aux ressources fichier, aux dossiers et aux descriptions de devoir; le service en lit le texte pour que le tuteur puisse y répondre. Les fichiers PDF, Word et PowerPoint sont lus; le reste est signalé au tuteur comme un document qu\'il ne peut pas ouvrir. Ce que dépose une personne inscrite n\'est jamais envoyé. Nécessite «Envoyer le contenu du cours».';
$string['include_grades'] = 'Envoyer les notes de l\'étudiant au tuteur IA';
$string['include_grades_desc'] = 'Lorsque cette option est activée, les notes de l\'étudiant dans le cours sont ajoutées au contexte envoyé au service Datacurso AI afin que le tuteur puisse répondre aux questions à leur sujet. Désactivée par défaut pour minimiser les données personnelles transférées.';
$string['line'] = 'ligne';
$string['lines'] = 'lignes';
$string['loading'] = 'Chargement...';
$string['manage_tutor'] = 'Gestion du tuteur IA';
$string['max_activities'] = 'Nombre maximal d\'activités envoyées au tuteur';
$string['max_activities_desc'] = 'Combien d\'activités du cours sont transmises au service d\'IA à chaque question. Dans un cours volumineux, les envoyer toutes renchérit chaque réponse et épuise les crédits plus vite. Les activités laissées de côté sont annoncées au tuteur afin qu\'il puisse le dire au lieu de nier leur existence.';
$string['maxconversationmessages_setting'] = 'Messages par conversation';
$string['maxconversationmessages_setting_desc'] = 'Nombre de messages qu\'une conversation du tuteur accepte avant que l\'utilisateur doive en démarrer une nouvelle. Chaque nouvelle conversation compte pour la limite de requêtes du fournisseur d\'IA Datacurso (10 conversations par jour par défaut). Par défaut : 30. Utilisez 0 pour ne pas limiter.';
$string['maxdailymessages_setting'] = 'Questions par utilisateur, cours et jour';
$string['maxdailymessages_setting_desc'] = 'Questions qu\'un utilisateur peut poser au tuteur dans un cours en un jour (jour civil du fuseau horaire du site). La question est réservée avant de contacter le service d\'IA et compte même si la réponse échoue. Valeur par défaut : 100. Il n\'existe pas de valeur illimitée : 0 n\'accepte aucune question, et une valeur vide ou non valide applique la valeur par défaut.';
$string['new_conversation'] = 'Nouvelle conversation';
$string['open'] = 'Ouvrir le tuteur IA';
$string['pluginname'] = 'Tuteur IA';
$string['position_custom'] = 'Position personnalisée';
$string['position_left'] = 'Coin inférieur gauche';
$string['position_overlap_warning'] = 'Cette position se trouve là où Moodle place ses propres contrôles flottants, comme la messagerie. Le bouton peut les masquer ou être masqué par eux.';
$string['position_preset'] = 'Position prédéfinie';
$string['position_right'] = 'Coin inférieur droit';
$string['position_x'] = 'Position horizontale (X)';
$string['position_x_help'] = 'Distance depuis le bord gauche. Exemples : 2rem, 20px, 5%. Utilisez des valeurs négatives pour positionner depuis le bord droit.';
$string['position_y'] = 'Position verticale (Y)';
$string['position_y_help'] = 'Distance depuis le bord inférieur. Exemples : 6rem, 80px, 10%. Utilisez des valeurs négatives pour positionner depuis le bord supérieur.';
$string['positiondisplay_corner'] = 'Position : coin {$a->preset} | Tiroir : {$a->drawer}';
$string['positiondisplay_custom'] = 'Position : X : {$a->x}, Y : {$a->y} | Tiroir : {$a->drawer}';
$string['preview'] = 'Aperçu en direct';
$string['privacy:export:course_config'] = 'Configuration du tuteur pour le cours';
$string['privacy:export:dayquota'] = 'Questions posées au tuteur dans le cours {$a->courseid} le {$a->day} : {$a->used}.';
$string['privacy:export:messages_unavailable'] = 'Les messages de cette conversation sont conservés par le service Datacurso AI et n’ont pas tous pu être lus lors de cet export (motif : {$a}). Demandez à nouveau l’export ou contactez l’administrateur du site.';
$string['privacy:export:sessions'] = 'Sessions de chat';
$string['privacy:metadata:ai_model'] = 'Le service d\'IA de Datacurso ne génère pas la réponse lui-même: il remet la conversation et la connaissance du cours à un modèle de langage d\'un tiers (aujourd\'hui Google Gemini, ou OpenAI selon le modèle utilisé), qui peut se trouver hors de l\'Union européenne. Ce fournisseur ne reçoit que le texte de la requête: l\'identifiant de la personne, celui du site et le fuseau horaire sont retirés avant l\'envoi, de sorte qu\'il ne reçoit aucun identifiant de la personne qui pose la question. Que ce fournisseur conserve le texte ou s\'en serve pour entraîner ses modèles relève des termes convenus par Datacurso avec lui, non de ce plugin.';
$string['privacy:metadata:datacurso_ai'] = 'Les messages du chat et le contexte du cours sont envoyés au service d\'IA de Datacurso pour générer les réponses du tuteur. Ce service les remet à son tour au fournisseur du modèle de langage déclaré ci-dessous.';
$string['privacy:metadata:datacurso_ai:cmid'] = 'L\'identifiant du module de cours consulté par l\'utilisateur lors de la rédaction du message.';
$string['privacy:metadata:datacurso_ai:course_content'] = 'Le texte du matériel du cours rédigé par l\'équipe enseignante, pour les activités que la personne peut ouvrir, envoyé seulement si l\'administration l\'autorise.';
$string['privacy:metadata:datacurso_ai:course_files'] = 'Le texte des documents joints au cours par l\'équipe enseignante, envoyé seulement si l\'administration autorise leur lecture.';
$string['privacy:metadata:datacurso_ai:course_id'] = 'L\'identifiant du cours auquel appartient la conversation, qui désigne aussi les conversations à supprimer lors d\'une demande d\'effacement.';
$string['privacy:metadata:datacurso_ai:course_structure'] = 'La structure du cours visible par l\'utilisateur (activités, sections, dates et notes maximales).';
$string['privacy:metadata:datacurso_ai:custom_prompt'] = 'Les instructions institutionnelles personnalisées configurées par l\'administrateur.';
$string['privacy:metadata:datacurso_ai:grades'] = 'Les notes de l\'utilisateur dans le cours, uniquement lorsque le réglage « Envoyer les notes de l\'étudiant » est activé.';
$string['privacy:metadata:datacurso_ai:lang'] = 'La langue actuelle de l\'utilisateur.';
$string['privacy:metadata:datacurso_ai:messages'] = 'Les messages du chat rédigés par l\'utilisateur et les réponses précédentes du tuteur.';
$string['privacy:metadata:datacurso_ai:page_url'] = 'L\'URL de la page Moodle depuis laquelle le message a été envoyé.';
$string['privacy:metadata:datacurso_ai:selected_text'] = 'Le texte sélectionné par l\'utilisateur sur la page pour poser sa question.';
$string['privacy:metadata:datacurso_ai:site_id'] = 'L\'identifiant anonyme de ce site Moodle.';
$string['privacy:metadata:datacurso_ai:site_url'] = 'L\'URL de ce site Moodle.';
$string['privacy:metadata:datacurso_ai:timezone'] = 'Le fuseau horaire de l\'utilisateur.';
$string['privacy:metadata:datacurso_ai:userid'] = 'Un pseudonyme qui représente l\'utilisateur (un identifiant dérivé de l\'identifiant d\'utilisateur Moodle avec un secret de ce site) ; l\'identifiant d\'utilisateur Moodle lui-même n\'est jamais envoyé.';
$string['privacy:metadata:local_dttutor_course_config'] = 'Configuration du tuteur IA par cours.';
$string['privacy:metadata:local_dttutor_course_config:timemodified'] = 'Date de la dernière modification de la configuration.';
$string['privacy:metadata:local_dttutor_course_config:usermodified'] = 'L\'identifiant de l\'utilisateur ayant modifié la configuration en dernier.';
$string['privacy:metadata:local_dttutor_session'] = 'Identifiants des sessions de chat ouvertes par un utilisateur avec le tuteur Datacurso AI, stockés afin de pouvoir les supprimer à distance.';
$string['privacy:metadata:local_dttutor_session:cmid'] = 'L\'identifiant du module de cours auquel appartient la session (0 pour l\'ensemble du cours).';
$string['privacy:metadata:local_dttutor_session:courseid'] = 'L\'identifiant du cours auquel appartient la session.';
$string['privacy:metadata:local_dttutor_session:remotesessionid'] = 'L\'identifiant de la session dans le service Datacurso AI.';
$string['privacy:metadata:local_dttutor_session:timecreated'] = 'Date de création de la session.';
$string['privacy:metadata:local_dttutor_session:timemodified'] = 'Date du dernier renouvellement de la session.';
$string['privacy:metadata:local_dttutor_session:userid'] = 'L\'identifiant de l\'utilisateur propriétaire de la session.';
$string['privacy:metadata:preference:dayquota'] = 'Questions posées aujourd\'hui au tuteur par l\'utilisateur dans chaque cours, conservées pour appliquer le quota quotidien.';
$string['privacy:metadata:task_adhoc'] = 'Suppressions que le service Datacurso AI n’a pas encore confirmées, placées dans la file des tâches ad hoc de Moodle. Chacune n’est conservée que jusqu’à la confirmation du service, et redemandée jusque-là.';
$string['privacy:metadata:task_adhoc:customdata'] = 'L’identifiant, dans le service Datacurso AI, de la session en cours de suppression, ou les identifiants de l’utilisateur et du cours dont les conversations sont supprimées.';
$string['recent_failures'] = 'Échecs du service d\'IA';
$string['recent_failures_desc'] = 'Le tuteur a enregistré {$a} échecs du service d\'IA au cours du dernier jour. Cherchez l\'événement Échec du service d\'IA dans les journaux du site.';
$string['ref_bottom'] = 'Bas';
$string['ref_left'] = 'Gauche';
$string['ref_right'] = 'Droite';
$string['ref_top'] = 'Haut';
$string['reference_edge_x'] = 'Bord de référence horizontal';
$string['reference_edge_y'] = 'Bord de référence vertical';
$string['response_target_seconds'] = 'Temps de réponse visé';
$string['response_target_seconds_desc'] = 'Secondes qu\'une réponse peut prendre avant que le site ne la considère tardive. Chaque réponse est mesurée étape par étape —ouvrir la conversation, réunir la connaissance du cours, générer le texte et enregistrer les messages— et la mesure est écrite dans le journal de développement; celle qui dépasse cet objectif est écrite aussi dans le journal d\'erreurs, de sorte que le site l\'apprend sans qu\'on le lui dise. Zéro n\'engage aucun temps et seule la mesure est conservée.';
$string['retention_days'] = 'Jours de conservation des conversations';
$string['retention_days_desc'] = 'Les conversations plus anciennes que cela sont supprimées, dans Moodle et dans le service d\'IA. Sept jours est la durée que le service lui-même leur accorde, de sorte qu\'une période plus longue promet ce que Moodle ne peut pas tenir: quand la tâche quotidienne va les chercher, le service les a déjà laissées expirer. Un site dont le service les garde plus longtemps modifie ceci pour que les deux coïncident. Zéro les conserve jusqu\'à la suppression de la personne, celle du cours ou une demande de confidentialité.';
$string['selected'] = 'sélectionné';
$string['sendmessage'] = 'Envoyer le message';
$string['service_available'] = 'Le service d\'IA est disponible.';
$string['service_status'] = 'État du service';
$string['service_unavailable'] = 'Le service d\'IA n\'est pas disponible : le fournisseur d\'IA est désactivé sur ce site.';
$string['student'] = 'Étudiant';
$string['task_purge_old_conversations'] = 'Supprimer les conversations au-delà de la durée de conservation';
$string['task_retry_pending_deletions'] = 'Relancer les suppressions de conversations non confirmées par le service d’IA';
$string['teacher'] = 'Enseignant';
$string['tutor_disabled_notice'] = 'Le tuteur IA est actuellement désactivé pour ce cours. Les étudiants ne verront pas l\'interface de chat.';
$string['tutor_status'] = 'Statut du tuteur IA';
$string['tutorcustomization'] = 'Personnalisation du tuteur';
$string['tutorname_default'] = 'Tuteur IA';
$string['tutorname_setting'] = 'Nom du tuteur';
$string['tutorname_setting_desc'] = 'Configurez le nom à afficher dans l\'en-tête du chat. Vous pouvez utiliser {teachername} pour afficher le vrai nom de l\'enseignant du cours, ou entrer un nom personnalisé. Exemples : "{teachername}" affichera "Jean Dupont", "Assistant IA" affichera "Assistant IA".';
$string['typemessage'] = 'Tapez votre message...';
$string['usage_in_course'] = '{$a->questions} questions posées dans ce cours au cours des {$a->days} derniers jours.';
$string['usage_limit'] = 'Limite d\'utilisation';
$string['usage_limit_unbounded_cap_off'] = 'Aucune limite ne borne les questions qu\'un utilisateur peut envoyer au tuteur : la limite de messages du tuteur est désactivée dans le fournisseur d\'IA Datacurso et « Messages par conversation » vaut 0, donc chaque conversation accepte un nombre illimité de messages. Chaque question est une requête au service d\'IA qui consomme des crédits. Activez la limite de messages dans les <a href="{$a}">paramètres du tuteur dans le fournisseur</a>, ou réglez « Messages par conversation » au-dessus de 0.';
$string['usage_limit_unbounded_starts_off'] = 'Aucune limite ne borne les questions qu\'un utilisateur peut envoyer au tuteur : la limite de conversations et la limite de messages du tuteur sont toutes deux désactivées dans le fournisseur d\'IA Datacurso. Chaque question est une requête au service d\'IA qui consomme des crédits. Activez-en au moins une dans les <a href="{$a}">paramètres du tuteur dans le fournisseur</a>.';
$string['usage_limit_unknown'] = 'Les limites de requêtes du tuteur ne peuvent pas être lues, car le fournisseur d\'IA Datacurso n\'est pas installé ou est antérieur à la 1.10.3. Tant qu\'il n\'est pas mis à jour, aucune limite connue ne borne les questions qu\'un utilisateur peut envoyer au tuteur.';
$string['usage_unknown'] = 'L\'usage du tuteur ne peut pas être compté : ce site ne conserve aucun journal consultable.';
$string['welcomemessage_default'] = 'Bonjour ! Je suis {teachername}, votre assistant IA. Comment puis-je vous aider aujourd\'hui ?';
$string['welcomemessage_setting'] = 'Message de bienvenue';
$string['welcomemessage_setting_desc'] = 'Personnalisez le message de bienvenue affiché à l\'ouverture du chat. Vous pouvez utiliser des marqueurs : {teachername}, {coursename}, {username}, {firstname}';
$string['yesterday'] = 'Hier';
