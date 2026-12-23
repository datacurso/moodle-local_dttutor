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
 * Indonesian language strings for Tutor-IA plugin.
 *
 * @package    local_dttutor
 * @copyright  2025 Datacurso
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die();

$string['avatar'] = 'Avatar Tutor AI';
$string['avatar_desc'] = 'Pilih avatar untuk ditampilkan pada tombol obrolan mengambang Tutor AI. Jika tidak ada yang dipilih atau file tidak ada, Avatar 1 akan digunakan secara default.';
$string['avatar_position'] = 'Posisi avatar';
$string['avatar_position_desc'] = 'Konfigurasikan di mana tombol avatar mengambang Tutor AI akan ditampilkan. Pilih posisi sudut prasetel atau sesuaikan koordinat X,Y yang tepat. Pratinjau langsung menunjukkan bagaimana itu akan terlihat.';
$string['cachedef_course_knowledge'] = 'Cache pengetahuan kursus yang dimuat sebelumnya yang digunakan oleh obrolan';
$string['cachedef_sessions'] = 'Cache untuk pengenal sesi obrolan Tutor AI';
$string['char'] = 'karakter';
$string['chars'] = 'karakter';
$string['check_usage_limit'] = 'Batas penggunaan Tutor AI';
$string['check_usage_limit_disabled'] = 'Tutor AI dinonaktifkan.';
$string['check_usage_limit_ok'] = 'Batas permintaan penyedia AI Datacurso membatasi pertanyaan yang dapat dikirim pengguna ke Tutor AI.';
$string['check_usage_limit_unbounded'] = 'Tidak ada batas untuk pertanyaan yang dapat dikirim pengguna ke Tutor AI.';
$string['check_usage_limit_unknown'] = 'Batas permintaan Tutor AI tidak dapat dibaca.';
$string['clear_selection'] = 'Hapus pilihan';
$string['close'] = 'Tutup Tutor AI';
$string['content_chars_per_activity'] = 'Karakter materi per aktivitas';
$string['content_chars_per_activity_desc'] = 'Berapa banyak dari satu aktivitas yang dikirim bersama sebuah pertanyaan. Teks yang lebih panjang dipotong dan tutor diberi tahu bahwa ia membaca kutipan.';
$string['content_chars_total'] = 'Karakter materi per pertanyaan';
$string['content_chars_total_desc'] = 'Berapa banyak materi yang dikirim secara keseluruhan pada setiap pertanyaan, dari semua aktivitas. Ini membatasi biaya kredit setiap jawaban.';
$string['credits_left'] = 'Sisa kredit pada lisensi';
$string['credits_unknown'] = 'Saldo kredit tidak dapat dibaca saat ini.';
$string['ctx_loc_activity'] = 'Lokasi: Aktivitas';
$string['ctx_loc_admin'] = 'Lokasi: Administrasi';
$string['ctx_loc_calendar'] = 'Lokasi: Kalender';
$string['ctx_loc_course'] = 'Lokasi: Kursus';
$string['ctx_loc_dashboard'] = 'Lokasi: Dasbor';
$string['ctx_loc_files'] = 'Lokasi: Berkas';
$string['ctx_loc_gradebook'] = 'Lokasi: Buku Nilai';
$string['ctx_loc_messages'] = 'Lokasi: Pesan';
$string['ctx_loc_profile'] = 'Lokasi: Profil';
$string['custom_prompt'] = 'Prompt kustom';
$string['custom_prompt_desc'] = 'Instruksi kustom untuk mengontrol perilaku tutor AI. Gunakan bidang ini untuk memberikan panduan khusus, nada, atau batasan pengetahuan untuk tutor.';
$string['customavatar'] = 'Avatar kustom';
$string['customavatar_desc'] = 'Unggah gambar avatar kustom Anda sendiri. Ini akan menimpa avatar prasetel yang dipilih.';
$string['customavatar_dimensions'] = 'Dimensi yang disarankan: 200x200 piksel. Format yang didukung: PNG, JPG, JPEG, SVG. Ukuran file maksimal: 512KB.';
$string['drawer_side'] = 'Sisi pembukaan laci';
$string['drawer_side_help'] = 'Pilih dari sisi mana laci obrolan akan terbuka. Ini tidak tergantung pada posisi tombol avatar.';
$string['drawer_side_left'] = 'Buka dari kiri';
$string['drawer_side_right'] = 'Buka dari kanan';
$string['dttutor:use'] = 'Gunakan Tutor AI';
$string['edit_cancel'] = 'Batal';
$string['edit_message'] = 'Edit pesan';
$string['edit_save'] = 'Simpan';
$string['enable_tutor_for_course'] = 'Aktifkan Tutor AI untuk kursus ini';
$string['enable_tutor_for_course_help'] = 'Saat diaktifkan, Tutor AI akan tersedia untuk siswa dan guru di kursus ini.';
$string['enabled_by_default'] = 'Aktifkan tutor di kursus baru';
$string['enabled_by_default_desc'] = 'Kursus baru dimulai dengan tutor aktif, sehingga penerapan tidak perlu dilakukan satu per satu. Pengajar tetap dapat menonaktifkannya di kursusnya.';
$string['error_api_not_configured'] = 'Konfigurasi API hilang. Silakan periksa pengaturan Anda.';
$string['error_attempt_later'] = 'Terjadi kesalahan. Silakan coba lagi nanti.';
$string['error_conversation_counter_unavailable'] = 'Batas penggunaan AI Anda tidak dapat diperiksa saat ini, sehingga permintaan tidak dikirim. Silakan coba lagi dalam beberapa menit.';
$string['error_conversation_message_limit'] = 'Percakapan ini telah mencapai batas {$a} pesan. Mulai percakapan baru untuk terus bertanya.';
$string['error_conversation_not_started'] = 'Percakapan tidak dapat dimulai, sehingga pertanyaan tidak dikirim. Silakan coba lagi.';
$string['error_daily_message_limit'] = 'Anda telah mencapai batas hari ini sebanyak {$a} pertanyaan kepada tutor di kursus ini. Anda dapat bertanya lagi besok.';
$string['error_history_unavailable'] = 'Percakapan sebelumnya tidak dapat dimuat. Anda dapat terus mengobrol.';
$string['error_insufficient_tokens'] = 'Tidak ada cukup kredit AI yang tersedia untuk memproses permintaan Anda. Silakan hubungi administrator Anda untuk menambahkan lebih banyak kredit untuk terus menggunakan Tutor AI.';
$string['error_insufficient_tokens_short'] = 'Kredit Tidak Cukup';
$string['error_internal'] = 'Kesalahan internal: {$a}';
$string['error_invalid_coordinates'] = 'Koordinat tidak valid. Silakan gunakan nilai CSS yang valid (misalnya, 10px, 2rem, 50%)';
$string['error_invalid_message'] = 'Silakan masukkan pesan yang valid';
$string['error_invalid_position'] = 'Data posisi tidak valid';
$string['error_license_fallback'] = 'Kesalahan lisensi: {$a}';
$string['error_license_fallback_short'] = 'Kesalahan Lisensi';
$string['error_license_missing'] = 'Tutor AI tidak tersedia karena situs ini belum memiliki lisensi layanan AI yang dikonfigurasi. Silakan hubungi administrator Anda.';
$string['error_license_not_allowed'] = 'Lisensi Anda tidak mengizinkan akses ke layanan Tutor AI. Silakan hubungi administrator Anda untuk memverifikasi status lisensi Anda atau tingkatkan paket Anda.';
$string['error_license_not_allowed_short'] = 'Kesalahan Lisensi';
$string['error_message_too_long'] = '[Kesalahan] Pesan terlalu panjang. Maksimal 4000 karakter.';
$string['error_no_credits_fallback'] = 'Kredit tidak cukup: {$a}';
$string['error_provider_disabled'] = 'Tutor AI tidak tersedia karena penyedia AI dinonaktifkan di situs ini. Silakan hubungi administrator Anda.';
$string['error_quiz_in_progress'] = 'Tutor AI tidak tersedia selama percobaan kuis Anda masih terbuka. Kirimkan, atau tunggu waktunya habis, dan tutor akan kembali.';
$string['error_ratelimit_exceeded'] = 'Anda telah mencapai batas penggunaan AI. Anda dapat menggunakannya lagi {$a}.';
$string['error_ratelimit_exceeded_later'] = 'Anda telah mencapai batas penggunaan AI. Silakan coba lagi nanti.';
$string['error_request_in_progress'] = 'Anda sudah memiliki pertanyaan yang sedang diproses di kursus ini. Tunggu jawabannya sebelum mengajukan pertanyaan lain.';
$string['error_tutor_not_available'] = 'Tutor AI tidak tersedia untuk kursus ini.';
$string['error_unexpected'] = 'Terjadi kesalahan yang tidak terduga. Silakan coba lagi.';
$string['error_unknown'] = 'Terjadi kesalahan yang tidak diketahui. Silakan coba lagi.';
$string['event_conversations_purged'] = 'Percakapan yang dihapus di layanan AI';
$string['event_service_failed'] = 'Kegagalan layanan AI';
$string['event_tutor_used'] = 'Tutor AI digunakan';
$string['file_chars'] = 'Karakter per dokumen';
$string['file_chars_desc'] = 'Seberapa banyak isi satu dokumen boleh dikirim. Sisanya diberitahukan kepada tutor, sehingga ia menyatakan bekerja dari kutipan.';
$string['include_content'] = 'Kirim materi kursus ke tutor AI';
$string['include_content_desc'] = 'Nonaktif. Mengaktifkannya mengirim ke layanan AI Datacurso, dan dari sana ke penyedia model bahasa, teks yang ditulis pihak pengajar: deskripsi setiap aktivitas, isi sebuah halaman, bab-bab buku yang terlihat, instruksi sebuah tugas, alamat URL, halaman isi sebuah pelajaran, dan dokumen yang dibagikan kursus (berkas PDF, Word, PowerPoint, dan teks hingga 10 MB), yang dikirim utuh agar layanan dapat membacanya: apa pun isi sebuah dokumen ikut terkirim, termasuk nama atau nilai yang mungkin ada dalam sebuah daftar. Tidak pernah dikirim apa pun yang ditulis peserta kursus, seperti kiriman forum, entri glosarium, rekaman basis data, halaman wiki, atau unggahan tugas, dan tidak pernah soal kuis atau halaman pertanyaan sebuah pelajaran. Hanya materi aktivitas yang sudah dapat dibuka pengguna yang dikirim. Membiarkannya nonaktif menjaga materi kursus tetap di dalam platform: tutor lalu menjawab hanya dengan struktur kursus.';
$string['include_files'] = 'Baca dokumen kursus';
$string['include_files_desc'] = 'Mengirim dokumen yang dilampirkan pada sumber berkas, folder, dan deskripsi tugas ke layanan AI Datacurso, yang membaca teksnya agar tutor dapat menjawab berdasarkan isinya. Berkas PDF, Word, dan PowerPoint dibaca; selebihnya disebutkan kepada tutor sebagai dokumen yang tidak dapat dibukanya. Apa yang diunggah pengguna tidak pernah dikirim. Memerlukan "Kirim konten kursus".';
$string['include_grades'] = 'Kirim nilai siswa ke tutor AI';
$string['include_grades_desc'] = 'Jika diaktifkan, nilai siswa yang bersangkutan dalam kursus ditambahkan ke konteks yang dikirim ke layanan Datacurso AI agar tutor dapat menjawab pertanyaan tentangnya. Dinonaktifkan secara bawaan untuk meminimalkan data pribadi yang ditransfer.';
$string['line'] = 'baris';
$string['lines'] = 'baris';
$string['loading'] = 'Memuat...';
$string['manage_tutor'] = 'Manajemen Tutor AI';
$string['max_activities'] = 'Jumlah maksimum aktivitas yang dikirim ke tutor';
$string['max_activities_desc'] = 'Berapa banyak aktivitas kursus yang dikirim ke layanan AI pada setiap pertanyaan. Pada kursus yang besar, mengirim semuanya membuat setiap jawaban lebih mahal dan menghabiskan kredit lebih cepat. Aktivitas yang tidak disertakan diberitahukan kepada tutor agar ia dapat mengatakannya alih-alih menyangkal keberadaannya.';
$string['maxconversationmessages_setting'] = 'Pesan per percakapan';
$string['maxconversationmessages_setting_desc'] = 'Jumlah pesan yang diterima satu percakapan tutor sebelum pengguna harus memulai yang baru. Setiap percakapan baru dihitung dalam batas permintaan penyedia AI Datacurso (10 percakapan per hari secara default). Default: 30. Gunakan 0 untuk tanpa batas.';
$string['maxdailymessages_setting'] = 'Pertanyaan per pengguna, kursus, dan hari';
$string['maxdailymessages_setting_desc'] = 'Pertanyaan yang dapat diajukan seorang pengguna kepada tutor di satu kursus dalam satu hari (hari kalender zona waktu situs). Pertanyaan dicadangkan sebelum layanan AI dihubungi dan tetap dihitung meskipun jawabannya gagal. Bawaan: 100. Tidak ada nilai tanpa batas: 0 tidak menerima pertanyaan, dan nilai kosong atau tidak valid memakai nilai bawaan.';
$string['new_conversation'] = 'Percakapan baru';
$string['open'] = 'Buka Tutor AI';
$string['pluginname'] = 'Tutor AI';
$string['position_custom'] = 'Posisi kustom';
$string['position_left'] = 'Sudut kiri bawah';
$string['position_overlap_warning'] = 'Posisi ini berada di tempat Moodle menaruh kontrol mengambangnya sendiri, seperti pesan. Tombol dapat menutupinya atau tertutup olehnya.';
$string['position_preset'] = 'Posisi prasetel';
$string['position_right'] = 'Sudut kanan bawah';
$string['position_x'] = 'Posisi horizontal (X)';
$string['position_x_help'] = 'Jarak dari tepi kiri. Contoh: 2rem, 20px, 5%. Gunakan nilai negatif untuk memposisikan dari tepi kanan.';
$string['position_y'] = 'Posisi vertikal (Y)';
$string['position_y_help'] = 'Jarak dari tepi bawah. Contoh: 6rem, 80px, 10%. Gunakan nilai negatif untuk memposisikan dari tepi atas.';
$string['positiondisplay_corner'] = 'Posisi: sudut {$a->preset} | Laci: {$a->drawer}';
$string['positiondisplay_custom'] = 'Posisi: X: {$a->x}, Y: {$a->y} | Laci: {$a->drawer}';
$string['preview'] = 'Pratinjau Langsung';
$string['privacy:export:course_config'] = 'Konfigurasi tutor kursus';
$string['privacy:export:dayquota'] = 'Pertanyaan kepada tutor di kursus {$a->courseid} pada {$a->day}: {$a->used}.';
$string['privacy:export:messages_unavailable'] = 'Pesan dalam percakapan ini disimpan oleh layanan Datacurso AI dan tidak semuanya dapat dibaca saat ekspor ini dibuat (alasan: {$a}). Minta ekspor kembali, atau hubungi administrator situs.';
$string['privacy:export:sessions'] = 'Sesi obrolan';
$string['privacy:metadata:ai_model'] = 'Layanan AI Datacurso tidak membuat jawaban sendiri: ia menyerahkan percakapan dan pengetahuan kursus kepada model bahasa milik pihak ketiga (saat ini Google Gemini, atau OpenAI tergantung model yang dipakai), yang bisa berada di luar Uni Eropa. Yang sampai ke penyedia itu hanyalah teks permintaan: identitas pengguna, identitas situs, dan zona waktu dihapus sebelum dikirim, sehingga penyedia tidak menerima identitas orang yang bertanya. Apakah penyedia itu menyimpan teks tersebut atau memakainya untuk melatih modelnya diatur oleh ketentuan yang disepakati Datacurso dengannya, bukan oleh plugin ini.';
$string['privacy:metadata:datacurso_ai'] = 'Pesan obrolan dan konteks kursus dikirim ke layanan AI Datacurso untuk menghasilkan jawaban tutor. Layanan itu selanjutnya menyerahkannya kepada penyedia model bahasa yang dinyatakan di bawah ini.';
$string['privacy:metadata:datacurso_ai:cmid'] = 'ID modul kursus yang dilihat pengguna saat menulis pesan.';
$string['privacy:metadata:datacurso_ai:course_content'] = 'Teks materi kursus yang ditulis pihak pengajar, dari aktivitas yang dapat dibuka pengguna, dikirim hanya jika administrator mengaktifkannya.';
$string['privacy:metadata:datacurso_ai:course_files'] = 'Teks dokumen yang dilampirkan pihak pengajar ke kursus, dikirim hanya jika administrator mengaktifkan pembacaannya.';
$string['privacy:metadata:datacurso_ai:course_id'] = 'ID kursus tempat percakapan berada, yang juga menentukan percakapan mana yang dihapus pada permintaan penghapusan data.';
$string['privacy:metadata:datacurso_ai:course_structure'] = 'Struktur kursus yang terlihat oleh pengguna (aktivitas, bagian, tanggal, dan nilai maksimum).';
$string['privacy:metadata:datacurso_ai:custom_prompt'] = 'Instruksi khusus institusi yang dikonfigurasi oleh administrator.';
$string['privacy:metadata:datacurso_ai:grades'] = 'Nilai pengguna dalam kursus, hanya jika pengaturan "Kirim nilai siswa" diaktifkan.';
$string['privacy:metadata:datacurso_ai:lang'] = 'Bahasa pengguna saat ini.';
$string['privacy:metadata:datacurso_ai:messages'] = 'Pesan obrolan yang ditulis pengguna dan jawaban tutor sebelumnya.';
$string['privacy:metadata:datacurso_ai:page_url'] = 'URL halaman Moodle tempat pesan dikirim.';
$string['privacy:metadata:datacurso_ai:selected_text'] = 'Teks yang dipilih pengguna di halaman untuk ditanyakan.';
$string['privacy:metadata:datacurso_ai:site_id'] = 'Pengenal anonim situs Moodle ini.';
$string['privacy:metadata:datacurso_ai:site_url'] = 'URL situs Moodle ini.';
$string['privacy:metadata:datacurso_ai:timezone'] = 'Zona waktu pengguna.';
$string['privacy:metadata:datacurso_ai:userid'] = 'Pseudonim yang mewakili pengguna (pengenal yang diturunkan dari ID pengguna Moodle dengan rahasia situs ini); ID pengguna Moodle itu sendiri tidak pernah dikirim.';
$string['privacy:metadata:local_dttutor_course_config'] = 'Konfigurasi tutor AI per kursus.';
$string['privacy:metadata:local_dttutor_course_config:timemodified'] = 'Waktu terakhir konfigurasi diubah.';
$string['privacy:metadata:local_dttutor_course_config:usermodified'] = 'ID pengguna yang terakhir mengubah konfigurasi.';
$string['privacy:metadata:local_dttutor_session'] = 'Pengenal sesi obrolan yang dibuka pengguna dengan tutor Datacurso AI, disimpan agar dapat dihapus dari jarak jauh.';
$string['privacy:metadata:local_dttutor_session:cmid'] = 'ID modul kursus tempat sesi berada (0 untuk seluruh kursus).';
$string['privacy:metadata:local_dttutor_session:courseid'] = 'ID kursus tempat sesi berada.';
$string['privacy:metadata:local_dttutor_session:remotesessionid'] = 'Pengenal sesi di layanan Datacurso AI.';
$string['privacy:metadata:local_dttutor_session:timecreated'] = 'Waktu sesi dibuat.';
$string['privacy:metadata:local_dttutor_session:timemodified'] = 'Waktu terakhir sesi diperbarui.';
$string['privacy:metadata:local_dttutor_session:userid'] = 'ID pengguna pemilik sesi.';
$string['privacy:metadata:preference:dayquota'] = 'Pertanyaan yang diajukan pengguna kepada tutor hari ini di setiap kursus, disimpan untuk menerapkan kuota harian.';
$string['privacy:metadata:task_adhoc'] = 'Penghapusan yang belum dikonfirmasi oleh layanan Datacurso AI, dalam antrean tugas ad hoc Moodle. Masing-masing hanya disimpan sampai layanan mengonfirmasinya, dan diminta kembali sampai saat itu.';
$string['privacy:metadata:task_adhoc:customdata'] = 'Pengenal sesi yang sedang dihapus di layanan Datacurso AI, atau ID pengguna dan kursus yang percakapannya sedang dihapus.';
$string['recent_failures'] = 'Kegagalan layanan AI';
$string['recent_failures_desc'] = 'Tutor mencatat {$a} kegagalan layanan AI dalam sehari terakhir. Cari peristiwa Kegagalan layanan AI di log situs.';
$string['ref_bottom'] = 'Bawah';
$string['ref_left'] = 'Kiri';
$string['ref_right'] = 'Kanan';
$string['ref_top'] = 'Atas';
$string['reference_edge_x'] = 'Tepi referensi horizontal';
$string['reference_edge_y'] = 'Tepi referensi vertikal';
$string['response_target_seconds'] = 'Target waktu respons';
$string['response_target_seconds_desc'] = 'Detik yang boleh ditempuh sebuah jawaban sebelum situs menganggapnya terlambat. Setiap jawaban diukur langkah demi langkah —membuka percakapan, mengumpulkan pengetahuan kursus, membuat teks, dan menyimpan pesan— dan hasilnya ditulis ke log pengembang; yang melewati target ini ditulis juga ke log kesalahan, sehingga situs mengetahuinya tanpa diberi tahu. Nol tidak menjanjikan waktu apa pun dan hanya menyimpan pengukurannya.';
$string['retention_days'] = 'Jumlah hari percakapan disimpan';
$string['retention_days_desc'] = 'Percakapan yang lebih lama dari ini dihapus, di Moodle dan di layanan AI. Tujuh hari adalah lama layanan itu sendiri menyimpannya, sehingga periode yang lebih panjang menjanjikan hal yang tidak dapat dipenuhi Moodle: saat tugas harian mencarinya, layanan sudah membiarkannya kedaluwarsa. Situs yang layanannya menyimpan lebih lama mengubah nilai ini agar keduanya sama. Nol menyimpannya sampai pengguna dihapus, kursus dihapus, atau permintaan privasi menghapusnya.';
$string['selected'] = 'dipilih';
$string['sendmessage'] = 'Kirim pesan';
$string['service_available'] = 'Layanan AI tersedia.';
$string['service_status'] = 'Status layanan';
$string['service_unavailable'] = 'Layanan AI tidak tersedia: penyedia AI dinonaktifkan di situs ini.';
$string['student'] = 'Siswa';
$string['task_purge_old_conversations'] = 'Hapus percakapan yang melewati periode penyimpanan';
$string['task_retry_pending_deletions'] = 'Ulangi penghapusan percakapan yang belum dikonfirmasi layanan AI';
$string['teacher'] = 'Guru';
$string['tutor_disabled_notice'] = 'Tutor AI saat ini dinonaktifkan untuk kursus ini. Siswa tidak akan melihat antarmuka obrolan.';
$string['tutor_status'] = 'Status Tutor AI';
$string['tutorcustomization'] = 'Kustomisasi Tutor';
$string['tutorname_default'] = 'Tutor AI';
$string['tutorname_setting'] = 'Nama tutor';
$string['tutorname_setting_desc'] = 'Konfigurasikan nama yang akan ditampilkan di header obrolan. Anda dapat menggunakan {teachername} untuk menampilkan nama guru yang sebenarnya dari kursus, atau memasukkan nama kustom. Contoh: "{teachername}" akan menampilkan "John Doe", "Asisten AI" akan menampilkan "Asisten AI".';
$string['typemessage'] = 'Ketik pesan Anda...';
$string['usage_in_course'] = '{$a->questions} pertanyaan diajukan di kursus ini dalam {$a->days} hari terakhir.';
$string['usage_limit'] = 'Batas penggunaan';
$string['usage_limit_unbounded_cap_off'] = 'Tidak ada batas untuk pertanyaan yang dapat dikirim pengguna ke tutor: batas pesan tutor dinonaktifkan di penyedia AI Datacurso dan "Pesan per percakapan" bernilai 0, sehingga setiap percakapan menerima pesan dalam jumlah berapa pun. Setiap pertanyaan adalah permintaan ke layanan AI yang memakai kredit. Aktifkan batas pesan di <a href="{$a}">pengaturan tutor di penyedia</a>, atau atur "Pesan per percakapan" di atas 0.';
$string['usage_limit_unbounded_starts_off'] = 'Tidak ada batas untuk pertanyaan yang dapat dikirim pengguna ke tutor: batas percakapan dan batas pesan tutor sama-sama dinonaktifkan di penyedia AI Datacurso. Setiap pertanyaan adalah permintaan ke layanan AI yang memakai kredit. Aktifkan setidaknya salah satunya di <a href="{$a}">pengaturan tutor di penyedia</a>.';
$string['usage_limit_unknown'] = 'Batas permintaan tutor tidak dapat dibaca, karena penyedia AI Datacurso tidak terpasang atau lebih lama dari 1.10.3. Sampai diperbarui, tidak diketahui ada batas untuk pertanyaan yang dapat dikirim pengguna ke tutor.';
$string['usage_unknown'] = 'Penggunaan tutor tidak dapat dihitung: situs ini tidak menyimpan log yang dapat dibaca.';
$string['welcomemessage_default'] = 'Halo! Saya {teachername}, asisten AI Anda. Bagaimana saya bisa membantu Anda hari ini?';
$string['welcomemessage_setting'] = 'Pesan sambutan';
$string['welcomemessage_setting_desc'] = 'Sesuaikan pesan sambutan yang ditampilkan saat obrolan dibuka. Anda dapat menggunakan penampung: {teachername}, {coursename}, {username}, {firstname}';
$string['yesterday'] = 'Kemarin';
