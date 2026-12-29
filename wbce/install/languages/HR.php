<?php
/**
 * @file    HR.php
 * @brief   Croatian language strings for the WBCE CMS Installation Wizard
 */

$INFO['language_code'] = 'HR';
$INFO['language_name'] = 'Hrvatski';

// ─── UI Text ──────────────────────────────────────────────────────────────────
$TXT['page_title']           = 'WBCE CMS – čarobnjak za instalaciju';
$TXT['welcome_heading']      = 'Čarobnjak za instalaciju';
$TXT['welcome_sub']          = 'Dovršite sve korake u nastavku kako biste završili instalaciju';

$TXT['step1_heading']        = '1. korak — Zahtjevi sustava';
$TXT['step1_desc']           = 'Provjera ispunjava li vaš poslužitelj sve preduvjete';
$TXT['step2_heading']        = '2. korak — Postavke web-stranice';
$TXT['step2_desc']           = 'Podesite osnovne parametre stranice i regionalne postavke';
$TXT['step3_heading']        = '3. korak — Baza podataka';
$TXT['step3_desc']           = 'Unesite podatke za povezivanje s bazom podataka';
$TXT['step4_heading']        = '4. korak — Administratorski račun';
$TXT['step4_desc']           = 'Izradite podatke za prijavu u administracijsko sučelje';
$TXT['step5_heading']        = '5. korak — Instalacija WBCE CMS-a';
$TXT['step5_desc']           = 'Pročitajte licencu i pokrenite instalaciju';

$TXT['req_php_version']      = 'PHP verzija >=';
$TXT['req_php_sessions']     = 'Podrška za PHP sesije';
$TXT['req_server_charset']   = 'Zadani skup znakova poslužitelja';
$TXT['files_and_dirs_perms'] = 'Dozvole za datoteke i mape';
$TXT['file_perm_descr']      = 'Web-poslužitelj mora moći pisati u sljedeće putanje';
$TXT['hint_not_empty']       = 'Nije prazno!';
$TXT['wbce_already_installed'] = 'Je li WBCE već instaliran?';

$TXT['lbl_website_title']    = 'Naslov web-stranice';
$TXT['lbl_absolute_url']     = 'Apsolutni URL';
$TXT['lbl_timezone']         = 'Zadana vremenska zona';
$TXT['lbl_language']         = 'Zadani jezik';
$TXT['lbl_server_os']        = 'Operacijski sustav poslužitelja';
$TXT['lbl_linux']            = 'Linux / Unix';
$TXT['lbl_windows']          = 'Windows';
$TXT['lbl_world_writeable']  = 'Dozvole za pisanje za sve korisnike (777)';

$TXT['lbl_db_type']          = 'Vrsta baze podataka';
$TXT['lbl_db_type_mysql']    = 'MySQL / MariaDB';
$TXT['lbl_db_type_sqlite']   = 'SQLite';
$TXT['lbl_db_host']          = 'Naziv poslužitelja (host)';
$TXT['lbl_db_name']          = 'Naziv baze podataka';
$TXT['lbl_db_prefix']        = 'Prefiks tablica';
$TXT['lbl_db_user']          = 'Korisničko ime';
$TXT['lbl_db_pass']          = 'Lozinka';
$TXT['lbl_db_path']          = 'Putanja do datoteke baze podataka';
$TXT['db_path_hint']         = 'Relativno u odnosu na korijensku mapu WBCE-a — ostavite zadanu vrijednost ako vam ne treba druga lokacija.';
$TXT['btn_test_db']          = 'Testiraj vezu';
$TXT['db_testing']           = 'Povezivanje…';
$TXT['db_retest']            = 'Testiraj ponovno';

$TXT['lbl_admin_login']      = 'Korisničko ime za prijavu';
$TXT['lbl_admin_email']      = 'Adresa e-pošte';
$TXT['lbl_admin_pass']       = 'Lozinka';
$TXT['lbl_admin_repass']     = 'Ponovite lozinku';
$TXT['btn_gen_password']     = '⚙ Generiraj';
$TXT['pw_copy_hint']         = 'Kopiraj lozinku';

$TXT['btn_install']          = '▶  Instaliraj WBCE CMS';
$TXT['btn_check_settings']   = 'Čini se da je WBCE CMS već instaliran.';

$TXT['error_prefix']         = 'Pogreška';
$TXT['version_prefix']       = 'WBCE verzija';
$TXT['wizard_badge']             = 'Čarobnjak za instalaciju';
$TXT['status_enabled']           = 'Omogućeno';
$TXT['status_disabled']          = 'Onemogućeno';
$TXT['status_writeable']         = 'Zapisivo';
$TXT['status_not_writeable']     = 'Nije zapisivo';
$TXT['status_not_found']         = 'Mapa nije pronađena';
$TXT['status_missing']           = 'Nedostaje!';
$TXT['footer_license']           = '%s objavljen je pod licencom %s';
$TXT['progress_title_done']      = 'WBCE CMS je instaliran';
$TXT['progress_title_failed']    = 'Instalacija nije uspjela';
$TXT['license_link_text']    = 'GNU General Public License';
$TXT['gmt']                  = 'GMT';

// ─── Messages / Warnings ──────────────────────────────────────────────────────
$MSG['session_cookie_warning'] = 'Podrška za PHP sesije može se prikazati kao onemogućena ako vaš preglednik ne podržava kolačiće.';

$MSG['charset_warning'] =
    'Vaš je web-poslužitelj postavljen tako da isporučuje samo skup znakova <b>%1$s</b>. '
    . 'Za ispravan prikaz posebnih nacionalnih znakova isključite tu zadanu postavku '
    . '(ili se obratite svom pružatelju hostinga). Skup <b>%1$s</b> možete odabrati i u postavkama '
    . 'WBCE-a, no to može utjecati na ispis nekih modula.';

$MSG['world_writeable_warning'] =
    'Preporučuje se samo za testna okruženja. '
    . 'Ovu postavku možete kasnije promijeniti u administracijskom sučelju.';

$MSG['license_notice'] =
    'WBCE CMS objavljen je pod licencom <a href="http://www.gnu.org/licenses/gpl.html" '
    . 'target="_blank">%s</a>. Klikom na gumb za instalaciju u nastavku potvrđujete '
    . 'da ste pročitali i prihvaćate uvjete licence.';

// JS validation messages
$MSG['val_required']       = 'Ovo je polje obavezno.';
$MSG['val_url']            = 'Unesite ispravan URL (koji počinje s http:// ili https://).';
$MSG['val_email']          = 'Unesite ispravnu adresu e-pošte.';
$MSG['val_pw_mismatch']    = 'Lozinke se ne podudaraju.';
$MSG['val_pw_short']       = 'Lozinka mora imati najmanje 12 znakova.';
$MSG['val_db_untested']    = 'Prije instalacije uspješno testirajte vezu s bazom podataka.';

// ─── Database Connection Test Messages ───────────────────────────────────────
$MSG['db_fill_required']      = 'Najprije unesite poslužitelj, naziv baze podataka i korisničko ime.';
$MSG['db_pdo_missing']        = 'Proširenje PDO nije dostupno na ovom poslužitelju.';
$MSG['db_success']            = 'Veza je uspješna: MySQL / MariaDB %s';
$MSG['db_access_denied']      = 'Pristup je odbijen. Provjerite korisničko ime i lozinku.';
$MSG['db_unknown_db']         = 'Baza podataka ne postoji. Najprije je izradite ili provjerite naziv.';
$MSG['db_connection_refused'] = 'Povezivanje s poslužiteljem nije uspjelo. Provjerite naziv poslužitelja i port.';
$MSG['db_connection_failed']  = 'Veza nije uspjela: %s';

// ─── Table Prefix Collision Check ────────────────────────────────────────────
$MSG['db_prefix_in_use']      = 'Oprez: prefiks <b>%1$s</b> već se koristi u ovoj bazi podataka (broj tablica: %2$d)';
$MSG['db_prefix_more']        = ' … i još %d';
$MSG['db_prefix_warning']     = 'Instalacija s ovim prefiksom <b>izbrisat će te tablice i sav njihov sadržaj</b> — uključujući postojeću WBCE stranicu. Odaberite drugi prefiks ili potvrdite u nastavku.';
$MSG['db_prefix_confirm']     = 'Da, prepiši postojeće tablice. Znam da će njihovi podaci biti izgubljeni.';
$MSG['db_prefix_unconfirmed'] = 'Prefiks tablica već se koristi u ovoj bazi podataka. Odaberite drugi prefiks ili označite potvrdni okvir kako biste prepisali postojeće tablice.';

// ─── SQLite Connection Test Messages (only shown when SQLite is allowed) ────
$MSG['db_sqlite_disallowed']  = 'SQLite nije omogućen u ovom instalacijskom programu.';
$MSG['db_sqlite_pdo_missing'] = 'PHP proširenje pdo_sqlite nije dostupno na ovom poslužitelju.';
$MSG['db_sqlite_path_unsafe'] = 'Putanja do datoteke baze podataka nije ispravna ili vodi izvan dopuštene mape.';
$MSG['db_sqlite_dir_missing'] = 'Ciljnu mapu nije bilo moguće izraditi: %s';
$MSG['db_sqlite_not_writable']= 'U ciljnu mapu nije moguće pisati: %s';
$MSG['db_sqlite_success']     = 'SQLite je spreman: %s';
$MSG['db_sqlite_failed']      = 'Provjera SQLitea nije uspjela: %s';

// ─── Streaming Progress Log (reduced & multilingual) ─────────────────────────
$TXT['log_writing_config']      = 'Zapisivanje datoteke config.php';
$TXT['log_connecting_db']       = 'Povezivanje s bazom podataka';
$TXT['log_importing_sql']       = 'Uvoz SQL strukture i podataka';
$TXT['log_writing_settings']    = 'Zapisivanje postavki sustava';
$TXT['log_creating_admin']      = 'Izrada administratorskog računa';
$TXT['log_booting_framework']   = 'Pokretanje sustava WBCE CMS';
$TXT['log_installing_modules']  = 'Instalacija modula';
$TXT['log_installing_templates']= 'Instalacija predložaka';
$TXT['log_installing_languages']= 'Instalacija jezika';
$TXT['log_required_mod_missing']= 'Nedostaju obavezni moduli: ';
$TXT['log_finalizing']          = 'Dovršavanje instalacije';
$TXT['log_export_snapshot']     = 'Izvoz snimke `var/sys_constants.php`';

$TXT['btn_download_log']     = 'Preuzmi zapisnik';
$TXT['log_done']                = 'Gotovo';
$TXT['log_not_found']           = 'nije pronađeno';
$TXT['log_cannot_remove']       = 'nije bilo moguće ukloniti';
$TXT['log_complete']            = '━━━ Instalacija je dovršena ━━━';
$TXT['log_failed']              = 'Instalacija nije uspjela – pogledajte pogreške iznad';

// ─── Keys for install_stream.js  ─────────────────────────────────────────────
$TXT['language']                = 'Jezik';
$TXT['module']                  = 'Modul';
$TXT['template']                = 'Predložak';
$TXT['progress_title']          = 'Instalacija WBCE CMS-a';
$TXT['progress_starting']       = 'Pokretanje instalacije…';
$TXT['progress_done']           = 'Instalacija je dovršena';
$TXT['progress_btn_installing'] = 'Instaliranje…';
$TXT['progress_success']        = 'Instalacija je uspješno dovršena!';
$TXT['progress_failed']         = 'Instalacija nije uspjela — pogledajte pogreške iznad.';
$TXT['progress_go_frontend']    = 'Idi na web-stranicu';
$TXT['progress_go_admin']       = 'Idi na prijavu za administratore ›';
$TXT['progress_try_again']      = '↻ Pokušaj ponovno';

// ─── Upgrade Script specific ─────────────────────────────────────────────────
$TXT['upgrade_heading']         = 'Migracija baze podataka i dodataka';
$TXT['upgrade_subheading']      = 'Ova skripta mijenja bazu podataka i zamjenjuje datoteke.';
$TXT['current_version']         = 'Trenutačna verzija';
$TXT['target_version']          = 'Ciljna verzija';
$TXT['upgrade_warning']         = 'Skripta za ažuriranje mijenja postojeću bazu podataka i strukturu datoteka. <strong>Izričito se preporučuje</strong> prije nastavka napraviti potpunu sigurnosnu kopiju datoteka i cijele baze podataka.';
$TXT['upgrade_confirm']         = 'Potvrđujem da imam potpunu sigurnosnu kopiju datoteka i baze podataka.';
$TXT['proceed_upgrade']         = 'Nastavi s ažuriranjem';
// modules that do not work with this version (update.php, moduleGate())
$TXT['gate_heading']            = 'Moduli kojima treba nova verzija';
$TXT['gate_subheading']         = 'Ovi instalirani moduli u sadašnjem obliku ne rade s ovom verzijom WBCE-a.';
$TXT['gate_intro']              = 'Ažuriranje se može pokrenuti, ali nakon njega ovim modulima treba novija verzija. Najbolje je da je pripremite već sada — poveznice vode u repozitorij dodataka.';
$TXT['gate_site_note']          = 'Dok je ova verzija aktivna, web-stranica ili administracijsko sučelje ne rade.';
$TXT['gate_failed']             = 'Modul „%s” nije bilo moguće učitati:';
$TXT['gate_failed_hint']        = 'Koristi nešto što ova verzija WBCE-a više nema. Potražite noviju verziju modula.';
$TXT['gate_deactivate']         = 'Deaktiviraj %s dok se ne instalira novija verzija (preporučeno) — njezinom instalacijom modul se ponovno aktivira.';
$TXT['gate_confirm']            = 'Nastavi — znam što treba učiniti nakon ažuriranja.';
$TXT['gate_not_confirmed']      = 'Ažuriranje nije pokrenuto: najprije potvrdite napomene o modulima (ponovno učitajte stranicu).';
$TXT['gate_deactivated']        = 'Modul „%s” deaktiviran je dok se ne instalira novija verzija';
$TXT['kept_deactivated']        = 'Modul „%s” ostaje deaktiviran, kao i prije ažuriranja';
$TXT['elfinder_removed']        = 'elFinder više nije dio WBCE-a; zamjenjuje ga medijska biblioteka. Može se ponovno instalirati kao dodatak.';
$TXT['rec_heading']             = 'Preporučena ažuriranja modula';
$TXT['rec_subheading']          = 'Ne sprječavaju ažuriranje — ipak je preporučljivo ažurirati ove module.';
$TXT['db_table_is_ready']       = 'Tablica `%s` je spremna';
$TXT['db_field_added_to_table'] = ' Polje `%s` dodano je u tablicu `%s`';
$TXT['db_field_table_error']    = 'Polje `%s` u tablici `%s`: ';
$TXT['db_field_already_in_table']= 'Polje `%s`.`%s` već postoji — preskočeno';
$TXT['module_already_configured']= 'Modul `%s` već je konfiguriran — preskočeno';
$TXT['update_in_progress']      = 'Ažuriranje je u tijeku…';
$TXT['starting_update']         = 'Pokretanje ažuriranja…';
$TXT['update_complete']         = 'Ažuriranje je dovršeno!';
$TXT['update_failed']           = 'Pri ažuriranju je došlo do pogrešaka — pogledajte zapisnik iznad.';
$TXT['run_again']               = '↻ Pokreni ponovno';
$TXT['wbce_seems_installed']    = "Čini se da je WBCE CMS već instaliran.";
$TXT['ask_wbce_upgrade']        = "Želite li nadograditi WBCE CMS?";
$TXT['goto_upgradescript']      = "Idi na skriptu za nadogradnju";
$TXT['disclaimer']              = "<b>ODRICANJE OD ODGOVORNOSTI:</b> WBCE skripta za ažuriranje distribuira se u nadi da će biti korisna, ali BEZ IKAKVOG JAMSTVA; čak i bez podrazumijevanog jamstva o PRIKLADNOSTI ZA PRODAJU ili PRIKLADNOSTI ZA ODREĐENU SVRHU. Prije nastavka morate potvrditi da ste ručno izradili sigurnosnu kopiju mape /pages (uključujući sve datoteke i podmape u njoj) i sigurnosnu kopiju cijele WBCE baze podataka.";
$TXT['paths_removed']           = 'UKLONJENO: datoteke: %d | mape: %d';
$TXT['failed_to_remove']        = ' | Neuspjelo: %d';

// class AddonManager — Minimal Precheck/Install Signal Strings
// (the first %s is $TXT['module'|'template'|'language'], all masculine in Croatian)

$SIGNAL['ADDON_PRECHECK_OK']       = '%s „%s”: preduvjet je ispunjen.';
$SIGNAL['ADDON_PRECHECK_FAILED']   = '%s „%s”: preduvjet nije ispunjen — instalacija je prekinuta.';
$SIGNAL['ADDON_INSERTED_OK']       = '%s „%s” uspješno je instaliran.';
$SIGNAL['ADDON_UPDATED_OK']        = '%s „%s” uspješno je ažuriran.';
$SIGNAL['ADDON_ALREADY_CURRENT']   = '%s „%s” već je u trenutačnoj verziji.';
$SIGNAL['ADDON_SCRIPT_OK']         = '%s „%s”: skripta je uspješno izvršena.';
$SIGNAL['ADDON_SCRIPT_NOT_FOUND']  = '%s „%s”: skripta nije pronađena (preskočeno).';
$SIGNAL['ADDON_SCRIPT_ERROR']      = '%s „%s”: skripta je prijavila pogrešku.';
$SIGNAL['ADDON_DB_ERROR']          = '%s „%s”: došlo je do pogreške u bazi podataka.';
$SIGNAL['ADDON_INFO_INVALID']      = '%s „%s”: datoteka info.php nedostaje ili nije ispravna.';
$SIGNAL['ADDON_PATH_NOT_FOUND']    = '%s „%s” nije pronađen.';
