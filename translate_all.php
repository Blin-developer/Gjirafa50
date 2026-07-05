<?php
/**
 * Comprehensive translation wrapper script.
 * This reads every blade template, finds hardcoded Albanian text,
 * and wraps it in __('...') calls.
 * 
 * Strategy: replace known Albanian phrases with __() wrapped versions.
 */

// ═══════════════════════════════════════════════════
// COMPLETE MAP: Albanian text => wrapped version
// ═══════════════════════════════════════════════════

$replacements = [
    // ─── Navigation & Header ───────────────────────
    '>Të preferuarat<' => '>{{ __(\'Të preferuarat\') }}<',
    '>Shporta<' => '>{{ __(\'Shporta\') }}<',
    '>Tema<' => '>{{ __(\'Tema\') }}<',
    '>Llogaria ime<' => '>{{ __(\'Llogaria ime\') }}<',
    '>Kyçu<' => '>{{ __(\'Kyçu\') }}<',
    '>Regjistrohu<' => '>{{ __(\'Regjistrohu\') }}<',
    '>Të gjitha<' => '>{{ __(\'Të gjitha\') }}<',
    '>I Ri<' => '>{{ __(\'I Ri\') }}<',

    // ─── Admin / Management ────────────────────────
    '>Menaxho Porositë<' => '>{{ __(\'Menaxho Porositë\') }}<',
    '>Menaxho Përdoruesit<' => '>{{ __(\'Menaxho Përdoruesit\') }}<',
    '>Shto Produkt<' => '>{{ __(\'Shto Produkt\') }}<',
    '>Porositë e mia<' => '>{{ __(\'Porositë e mia\') }}<',
    '>Çkyçu<' => '>{{ __(\'Çkyçu\') }}<',
    '>Çkyçuni<' => '>{{ __(\'Çkyçuni\') }}<',
    '>Menaxhimi i Porosive<' => '>{{ __(\'Menaxhimi i Porosive\') }}<',
    '>Menaxhimi i Përdoruesve<' => '>{{ __(\'Menaxhimi i Përdoruesve\') }}<',
    '>Dashboard<' => '>{{ __(\'Dashboard\') }}<',
    '>Administrator<' => '>{{ __(\'Administrator\') }}<',
    '>Klient<' => '>{{ __(\'Klient\') }}<',
    '>Klienti<' => '>{{ __(\'Klienti\') }}<',
    '>Klientë<' => '>{{ __(\'Klientë\') }}<',
    '>Përdoruesit<' => '>{{ __(\'Përdoruesit\') }}<',
    '>Veprime<' => '>{{ __(\'Veprime\') }}<',
    '>Roli<' => '>{{ __(\'Roli\') }}<',

    // ─── Product Related ───────────────────────────
    '>Produkte<' => '>{{ __(\'Produkte\') }}<',
    '>Produkti<' => '>{{ __(\'Produkti\') }}<',
    '>Produkte të ngjashme<' => '>{{ __(\'Produkte të ngjashme\') }}<',
    '>Edito<' => '>{{ __(\'Edito\') }}<',
    '>Edito Produktin<' => '>{{ __(\'Edito Produktin\') }}<',
    '>Edito produktin<' => '>{{ __(\'Edito produktin\') }}<',
    '>Fshi<' => '>{{ __(\'Fshi\') }}<',
    '>Fshij<' => '>{{ __(\'Fshij\') }}<',
    '>Shto Produkt të Ri<' => '>{{ __(\'Shto Produkt të Ri\') }}<',
    '>Shto produkt të ri<' => '>{{ __(\'Shto produkt të ri\') }}<',
    '>Shto produkt<' => '>{{ __(\'Shto produkt\') }}<',
    '>Shto në shportë<' => '>{{ __(\'Shto në shportë\') }}<',
    '>Shto produktet në shportë<' => '>{{ __(\'Shto produktet në shportë\') }}<',
    '>Ruaj Produktin<' => '>{{ __(\'Ruaj Produktin\') }}<',
    '>Ruaj Ndryshimet<' => '>{{ __(\'Ruaj Ndryshimet\') }}<',
    '>Pa foto<' => '>{{ __(\'Pa foto\') }}<',
    '>Nuk u gjet asnjë produkt<' => '>{{ __(\'Nuk u gjet asnjë produkt\') }}<',
    '>Në gjendje<' => '>{{ __(\'Në gjendje\') }}<',
    '>Të rekomanduara<' => '>{{ __(\'Të rekomanduara\') }}<',
    '>Të gjitha produktet<' => '>{{ __(\'Të gjitha produktet\') }}<',
    '>Filtrat aktiv:<' => '>{{ __(\'Filtrat aktiv:\') }}<',
    '>Pastro filtrat<' => '>{{ __(\'Pastro filtrat\') }}<',
    '>Katalogu<' => '>{{ __(\'Katalogu\') }}<',

    // ─── Product Form Fields ───────────────────────
    '>Emri i Produktit<' => '>{{ __(\'Emri i Produktit\') }}<',
    '>Emri i Produktit (AL)<' => '>{{ __(\'Emri i Produktit (AL)\') }}<',
    '>Emri i Produktit (EN)<' => '>{{ __(\'Emri i Produktit (EN)\') }}<',
    '>Çmimi Rregullt (€)<' => '>{{ __(\'Çmimi Rregullt (€)\') }}<',
    '>Zbritja (%)<' => '>{{ __(\'Zbritja (%)\') }}<',
    '>Foto e Produktit<' => '>{{ __(\'Foto e Produktit\') }}<',
    '>Foto e Re (Opsionale)<' => '>{{ __(\'Foto e Re (Opsionale)\') }}<',
    '>Etiketa (Badge)<' => '>{{ __(\'Etiketa (Badge)\') }}<',
    '>ÇMIMI ME ZBRITJE (llogaritet automatikisht)<' => '>{{ __(\'ÇMIMI ME ZBRITJE (llogaritet automatikisht)\') }}<',
    '>Çmimi me zbritje (llogaritet automatikisht)<' => '>{{ __(\'Çmimi me zbritje (llogaritet automatikisht)\') }}<',

    // ─── Cart & Checkout ───────────────────────────
    '>Shporta ime<' => '>{{ __(\'Shporta ime\') }}<',
    '>Shporta e blerjeve<' => '>{{ __(\'Shporta e blerjeve\') }}<',
    '>Shporta është bosh<' => '>{{ __(\'Shporta është bosh\') }}<',
    '>Zbraz shportën<' => '>{{ __(\'Zbraz shportën\') }}<',
    '>Vazhdo Blerjen<' => '>{{ __(\'Vazhdo Blerjen\') }}<',
    '>Vazhdo me pagesën<' => '>{{ __(\'Vazhdo me pagesën\') }}<',
    '>Vazhdoni shfletimin<' => '>{{ __(\'Vazhdoni shfletimin\') }}<',
    '>Shfleto katalogun<' => '>{{ __(\'Shfleto katalogun\') }}<',
    '>Checkout<' => '>{{ __(\'Checkout\') }}<',
    '>Konfirmo Porosinë<' => '>{{ __(\'Konfirmo Porosinë\') }}<',
    '>Paguaj<' => '>{{ __(\'Paguaj\') }}<',
    '>Nëntotali<' => '>{{ __(\'Nëntotali\') }}<',
    '>Nëntotali:<' => '>{{ __(\'Nëntotali:\') }}<',
    '>TOTALI<' => '>{{ __(\'TOTALI\') }}<',
    '>TOTALI:<' => '>{{ __(\'TOTALI:\') }}<',
    '>TVSH (18%)<' => '>{{ __(\'TVSH (18%)\') }}<',
    '>TVSH (18%):<' => '>{{ __(\'TVSH (18%):\') }}<',
    '>Dërgim<' => '>{{ __(\'Dërgim\') }}<',
    '>Dërgim falas<' => '>{{ __(\'Dërgim falas\') }}<',
    '>Transporti:<' => '>{{ __(\'Transporti:\') }}<',
    '>Para në dorë<' => '>{{ __(\'Para në dorë\') }}<',
    '>Pagesa me Para në Dorë<' => '>{{ __(\'Pagesa me Para në Dorë\') }}<',
    '>Pagesa me Kartelë Bankare<' => '>{{ __(\'Pagesa me Kartelë Bankare\') }}<',
    '>Kartelë bankare<' => '>{{ __(\'Kartelë bankare\') }}<',
    '>Kartë<' => '>{{ __(\'Kartë\') }}<',
    '>Bankar<' => '>{{ __(\'Bankar\') }}<',
    '>Transfer<' => '>{{ __(\'Transfer\') }}<',
    '>Përmbledhja e Porosisë<' => '>{{ __(\'Përmbledhja e Porosisë\') }}<',
    '>Përmbledhja e porosisë<' => '>{{ __(\'Përmbledhja e porosisë\') }}<',
    '>Produktet e porositura<' => '>{{ __(\'Produktet e porositura\') }}<',
    '>Informacioni i Klientit<' => '>{{ __(\'Informacioni i Klientit\') }}<',
    '>Plotëso të dhënat<' => '>{{ __(\'Plotëso të dhënat\') }}<',
    '>Zgjidh mënyrën e pagesës<' => '>{{ __(\'Zgjidh mënyrën e pagesës\') }}<',
    '>Mënyra e Pagesës<' => '>{{ __(\'Mënyra e Pagesës\') }}<',
    '>Mënyra e Pagesës:<' => '>{{ __(\'Mënyra e Pagesës:\') }}<',
    '>Mënyra e pagesës:<' => '>{{ __(\'Mënyra e pagesës:\') }}<',
    '>Mënyrat e pagesës<' => '>{{ __(\'Mënyrat e pagesës\') }}<',
    '>Mënyrat e pagesës të pranuara<' => '>{{ __(\'Mënyrat e pagesës të pranuara\') }}<',
    '>Pagesa<' => '>{{ __(\'Pagesa\') }}<',
    '>Pagesa:<' => '>{{ __(\'Pagesa:\') }}<',
    '>Pamja live e kartës<' => '>{{ __(\'Pamja live e kartës\') }}<',

    // ─── Form Fields ───────────────────────────────
    '>Emri<' => '>{{ __(\'Emri\') }}<',
    '>Mbiemri<' => '>{{ __(\'Mbiemri\') }}<',
    '>Email<' => '>{{ __(\'Email\') }}<',
    '>Email:<' => '>{{ __(\'Email:\') }}<',
    '>E-mail Adresa<' => '>{{ __(\'E-mail Adresa\') }}<',
    '>Telefoni<' => '>{{ __(\'Telefoni\') }}<',
    '>Telefoni:<' => '>{{ __(\'Telefoni:\') }}<',
    '>Adresa<' => '>{{ __(\'Adresa\') }}<',
    '>Adresa:<' => '>{{ __(\'Adresa:\') }}<',
    '>Adresa e Dërgesës<' => '>{{ __(\'Adresa e Dërgesës\') }}<',
    '>Qyteti<' => '>{{ __(\'Qyteti\') }}<',
    '>Emri dhe Mbiemri<' => '>{{ __(\'Emri dhe Mbiemri\') }}<',
    '>Emri:<' => '>{{ __(\'Emri:\') }}<',
    '>Fjalëkalimi<' => '>{{ __(\'Fjalëkalimi\') }}<',
    '>Fjalëkalimi i Ri<' => '>{{ __(\'Fjalëkalimi i Ri\') }}<',
    '>Sasia<' => '>{{ __(\'Sasia\') }}<',
    '>Statusi<' => '>{{ __(\'Statusi\') }}<',
    '>Statusi:<' => '>{{ __(\'Statusi:\') }}<',
    '>Data<' => '>{{ __(\'Data\') }}<',
    '>Data:<' => '>{{ __(\'Data:\') }}<',
    '>Data e Porosisë<' => '>{{ __(\'Data e Porosisë\') }}<',
    '>Data e Regjistrimit<' => '>{{ __(\'Data e Regjistrimit\') }}<',
    '>Data e Skadimit<' => '>{{ __(\'Data e Skadimit\') }}<',
    '>Numri i Kartelës (16 shifra)<' => '>{{ __(\'Numri i Kartelës (16 shifra)\') }}<',
    '>Emri i Mbajtësit të Kartelës<' => '>{{ __(\'Emri i Mbajtësit të Kartelës\') }}<',
    '>CVV (3 shifra)<' => '>{{ __(\'CVV (3 shifra)\') }}<',
    '>Nr. Faturës<' => '>{{ __(\'Nr. Faturës\') }}<',
    '>Nr. Faturës:<' => '>{{ __(\'Nr. Faturës:\') }}<',
    '>Nr:<' => '>{{ __(\'Nr:\') }}<',
    '>Kodi i Sigurisë<' => '>{{ __(\'Kodi i Sigurisë\') }}<',
    '>Kodi i Sigurisë 2FA<' => '>{{ __(\'Kodi i Sigurisë 2FA\') }}<',

    // ─── Orders ────────────────────────────────────
    '>Porosia u konfirmua me sukses!<' => '>{{ __(\'Porosia u konfirmua me sukses!\') }}<',
    '>Porosia u konfirmua!<' => '>{{ __(\'Porosia u konfirmua!\') }}<',
    '>Porosia:<' => '>{{ __(\'Porosia:\') }}<',
    '>Porosit<' => '>{{ __(\'Porosit\') }}<',
    '>Porositë<' => '>{{ __(\'Porositë\') }}<',
    '>Porositë e mia<' => '>{{ __(\'Porositë e mia\') }}<',
    '>Detajet e Porosisë<' => '>{{ __(\'Detajet e Porosisë\') }}<',
    '>Konfirmimi i Porosisë<' => '>{{ __(\'Konfirmimi i Porosisë\') }}<',
    '>Shiko Porosinë<' => '>{{ __(\'Shiko Porosinë\') }}<',
    '>Shiko edhe<' => '>{{ __(\'Shiko edhe\') }}<',
    '>Të gjitha porositë<' => '>{{ __(\'Të gjitha porositë\') }}<',
    '>Ndrysho Statusin<' => '>{{ __(\'Ndrysho Statusin\') }}<',
    '>Përditëso Statusin<' => '>{{ __(\'Përditëso Statusin\') }}<',
    '>Ridërgo Email-in<' => '>{{ __(\'Ridërgo Email-in\') }}<',
    '>Printo Faturën<' => '>{{ __(\'Printo Faturën\') }}<',
    '>Faturë<' => '>{{ __(\'Faturë\') }}<',
    '>Shkarko Faturën PDF<' => '>{{ __(\'Shkarko Faturën PDF\') }}<',

    // ─── Order Statuses ────────────────────────────
    '>Në pritje<' => '>{{ __(\'Në pritje\') }}<',
    '>Në procesim<' => '>{{ __(\'Në procesim\') }}<',
    '>Gjatë dërgimit<' => '>{{ __(\'Gjatë dërgimit\') }}<',
    '>Dorëzuar<' => '>{{ __(\'Dorëzuar\') }}<',
    '>Anuluar<' => '>{{ __(\'Anuluar\') }}<',
    '>Rimbursuar<' => '>{{ __(\'Rimbursuar\') }}<',
    '>Dërguar<' => '>{{ __(\'Dërguar\') }}<',
    '>Dështuar<' => '>{{ __(\'Dështuar\') }}<',
    '>Përgatitje<' => '>{{ __(\'Përgatitje\') }}<',
    '>E paguar<' => '>{{ __(\'E paguar\') }}<',
    '>Statusi i Pagesës<' => '>{{ __(\'Statusi i Pagesës\') }}<',
    '>Statusi i Pagesës:<' => '>{{ __(\'Statusi i Pagesës:\') }}<',
    '>Metoda:<' => '>{{ __(\'Metoda:\') }}<',

    // ─── Auth Pages ────────────────────────────────
    '>Mirëseerdhi! Kyçuni në llogarinë tuaj.<' => '>{{ __(\'Mirëseerdhi! Kyçuni në llogarinë tuaj.\') }}<',
    '>Krijoni një llogari të re falas.<' => '>{{ __(\'Krijoni një llogari të re falas.\') }}<',
    '>Më mbaj mend në këtë pajisje<' => '>{{ __(\'Më mbaj mend në këtë pajisje\') }}<',
    '>Kyçu këtu<' => '>{{ __(\'Kyçu këtu\') }}<',
    '>Regjistrohu këtu<' => '>{{ __(\'Regjistrohu këtu\') }}<',
    '>Kërko<' => '>{{ __(\'Kërko\') }}<',
    '>Dërgo<' => '>{{ __(\'Dërgo\') }}<',
    '>Verifiko Kodin<' => '>{{ __(\'Verifiko Kodin\') }}<',
    '>Verifikimi me Dy Faktorë (2FA)<' => '>{{ __(\'Verifikimi me Dy Faktorë (2FA)\') }}<',
    '>Rikupërimi i Fjalëkalimit<' => '>{{ __(\'Rikupërimi i Fjalëkalimit\') }}<',
    '>Dërgo Linkun e Rikuperimit<' => '>{{ __(\'Dërgo Linkun e Rikuperimit\') }}<',
    '>Rishkruani fjalëkalimin<' => '>{{ __(\'Rishkruani fjalëkalimin\') }}<',
    '>Përseritni fjalëkalimin<' => '>{{ __(\'Përseritni fjalëkalimin\') }}<',
    '>Ndrysho Fjalëkalimin<' => '>{{ __(\'Ndrysho Fjalëkalimin\') }}<',
    '>Regjistrohu si Administrator (Admin)<' => '>{{ __(\'Regjistrohu si Administrator (Admin)\') }}<',
    '>Shkruani fjalëkalimin<' => '>{{ __(\'Shkruani fjalëkalimin\') }}<',
    '>Verifikoni E-mail Adresën<' => '>{{ __(\'Verifikoni E-mail Adresën\') }}<',
    '>Anulo<' => '>{{ __(\'Anulo\') }}<',
    '>Konfirmo fshirjen<' => '>{{ __(\'Konfirmo fshirjen\') }}<',
    '>Po, fshij!<' => '>{{ __(\'Po, fshij!\') }}<',
    '>Po, fshije<' => '>{{ __(\'Po, fshije\') }}<',

    // ─── Wishlist ──────────────────────────────────
    '>Lista e dëshirave<' => '>{{ __(\'Lista e dëshirave\') }}<',
    '>Lista e preferencave është bosh<' => '>{{ __(\'Lista e preferencave është bosh\') }}<',
    '>Zbraz listën<' => '>{{ __(\'Zbraz listën\') }}<',
    '>Të preferuarat<' => '>{{ __(\'Të preferuarat\') }}<',

    // ─── Profile ───────────────────────────────────
    '>Anëtar që nga<' => '>{{ __(\'Anëtar që nga\') }}<',
    '>Informacione shtesë<' => '>{{ __(\'Informacione shtesë\') }}<',
    '>Porosi të kryera<' => '>{{ __(\'Porosi të kryera\') }}<',
    '>Mirësevini<' => '>{{ __(\'Mirësevini\') }}<',

    // ─── Footer ────────────────────────────────────
    '>Llogaria<' => '>{{ __(\'Llogaria\') }}<',
    '>Pyetje të shpeshta<' => '>{{ __(\'Pyetje të shpeshta\') }}<',
    '>Për Gjirafa50<' => '>{{ __(\'Për Gjirafa50\') }}<',
    '>Pagesat<' => '>{{ __(\'Pagesat\') }}<',
    '>Çështje teknike<' => '>{{ __(\'Çështje teknike\') }}<',
    '>Ligjore<' => '>{{ __(\'Ligjore\') }}<',
    '>Kushtet e Përdorimit<' => '>{{ __(\'Kushtet e Përdorimit\') }}<',
    '>Çmimi më i mirë<' => '>{{ __(\'Çmimi më i mirë\') }}<',
    '>Politika e Privatësisë<' => '>{{ __(\'Politika e Privatësisë\') }}<',
    '>Kontakti<' => '>{{ __(\'Kontakti\') }}<',
    '>Kujdesi për klientin<' => '>{{ __(\'Kujdesi për klientin\') }}<',

    // ─── Misc UI ───────────────────────────────────
    '>Filtro<' => '>{{ __(\'Filtro\') }}<',
    '>Pastro<' => '>{{ __(\'Pastro\') }}<',
    '>Gjej<' => '>{{ __(\'Gjej\') }}<',
    '>Merr<' => '>{{ __(\'Merr\') }}<',
    '>Përfito<' => '>{{ __(\'Përfito\') }}<',
    '>Zgjidh<' => '>{{ __(\'Zgjidh\') }}<',
    '>Zgjidh foton<' => '>{{ __(\'Zgjidh foton\') }}<',
    '>Kthehu te katalogu<' => '>{{ __(\'Kthehu te katalogu\') }}<',
    '>Kthehu te shporta<' => '>{{ __(\'Kthehu te shporta\') }}<',
    '>Kthehu tek Kyçja<' => '>{{ __(\'Kthehu tek Kyçja\') }}<',
    '>Fshij produktin?<' => '>{{ __(\'Fshij produktin?\') }}<',
    '>1-3 ditë<' => '>{{ __(\'1-3 ditë\') }}<',
    '>Visa / Mastercard<' => '>{{ __(\'Visa / Mastercard\') }}<',

    // ─── Placeholders ──────────────────────────────
    'placeholder="Kërko produkte..."' => 'placeholder="{{ __(\'Kërko produkte...\') }}"',
    'placeholder="Emri, email..."' => 'placeholder="{{ __(\'Emri, email...\') }}"',
    'placeholder="Nr. faturës, emri, email..."' => 'placeholder="{{ __(\'Nr. faturës, emri, email...\') }}"',
    'placeholder="p.sh. Arben"' => 'placeholder="{{ __(\'p.sh. Arben\') }}"',
    'placeholder="p.sh. Krasniqi"' => 'placeholder="{{ __(\'p.sh. Krasniqi\') }}"',
    'placeholder="p.sh. arben@email.com"' => 'placeholder="{{ __(\'p.sh. arben@email.com\') }}"',
    'placeholder="p.sh. +383 44 123 456"' => 'placeholder="{{ __(\'p.sh. +383 44 123 456\') }}"',
    'placeholder="p.sh. Rr. Agim Ramadani, Nr. 50, 10000 Prishtinë, Kosovë"' => 'placeholder="{{ __(\'p.sh. Rr. Agim Ramadani, Nr. 50, 10000 Prishtinë, Kosovë\') }}"',
    'placeholder="p.sh. emri@shembull.com"' => 'placeholder="{{ __(\'p.sh. emri@shembull.com\') }}"',
    'placeholder="p.sh. Filan Fisteku"' => 'placeholder="{{ __(\'p.sh. Filan Fisteku\') }}"',
    'placeholder="Shkruani fjalëkalimin"' => 'placeholder="{{ __(\'Shkruani fjalëkalimin\') }}"',
    'placeholder="Fjalëkalimi i ri (min. 8 karaktere)"' => 'placeholder="{{ __(\'Fjalëkalimi i ri (min. 8 karaktere)\') }}"',
    'placeholder="Së paku 8 karaktere"' => 'placeholder="{{ __(\'Së paku 8 karaktere\') }}"',
    'placeholder="Rishkruani fjalëkalimin"' => 'placeholder="{{ __(\'Rishkruani fjalëkalimin\') }}"',
    'placeholder="p.sh. iPhone 15 Pro Max 256GB"' => 'placeholder="{{ __(\'p.sh. iPhone 15 Pro Max 256GB\') }}"',
    'placeholder="e.g. iPhone 15 Pro Max 256GB"' => 'placeholder="{{ __(\'e.g. iPhone 15 Pro Max 256GB\') }}"',

    // ─── Long content / descriptions ───────────────
    '>Rri i lidhur me Gjirafa50.<' => '>{{ __(\'Rri i lidhur me Gjirafa50.\') }}<',
    '>Dyqani online më i madh në Kosovë.<' => '>{{ __(\'Dyqani online më i madh në Kosovë.\') }}<',
    '>Dyqani online më i madh në Kosovë<' => '>{{ __(\'Dyqani online më i madh në Kosovë\') }}<',
    '>Blerje të sigurta<' => '>{{ __(\'Blerje të sigurta\') }}<',
    '>Dërgim falas<' => '>{{ __(\'Dërgim falas\') }}<',
    '>Produkt origjinal<' => '>{{ __(\'Produkt origjinal\') }}<',
    '>Kthim 14 ditë<' => '>{{ __(\'Kthim 14 ditë\') }}<',

    // ─── Order confirmation page ───────────────────
    '>Kthehu te katalogu<' => '>{{ __(\'Kthehu te katalogu\') }}<',

    // ─── Checkout messages ─────────────────────────
    'Pagesa do të kryhet gjatë dorëzimit.' => '{{ __(\'Pagesa do të kryhet gjatë dorëzimit.\') }}',
    'Pagesa është e simuluar. Porosia do të krijohet automatikisht pas konfirmimit.' => '{{ __(\'Pagesa është e simuluar. Porosia do të krijohet automatikisht pas konfirmimit.\') }}',
    'Pagesa është simuluar për qëllime demonstrimi.' => '{{ __(\'Pagesa është simuluar për qëllime demonstrimi.\') }}',

    // ─── Validation messages (JS in blade) ─────────
    '>Emri është i detyrueshëm.<' => '>{{ __(\'Emri është i detyrueshëm.\') }}<',
    '>Shkruani 16 shifra të vlefshme.<' => '>{{ __(\'Shkruani 16 shifra të vlefshme.\') }}<',
    '>CVV duhet 3 shifra.<' => '>{{ __(\'CVV duhet 3 shifra.\') }}<',
    '>Data nuk është e vlefshme.<' => '>{{ __(\'Data nuk është e vlefshme.\') }}<',

    // ─── Misc descriptive strings ──────────────────
    'Vendos 0 nëse nuk ka zbritje.' => '{{ __(\'Vendos 0 nëse nuk ka zbritje.\') }}',
    'JPG, JPEG, PNG ose WEBP. Maksimumi 2MB.' => '{{ __(\'JPG, JPEG, PNG ose WEBP. Maksimumi 2MB.\') }}',
    'Foto aktuale është ruajtur' => '{{ __(\'Foto aktuale është ruajtur\') }}',
    'janë të detyrueshme.' => '{{ __(\'janë të detyrueshme.\') }}',
    'Pa etiketë (Opsionale)' => '{{ __(\'Pa etiketë (Opsionale)\') }}',

    // ─── Status labels ─────────────────────────────
    '>Statuset e porosisë<' => '>{{ __(\'Statuset e porosisë\') }}<',

    // ─── User management ───────────────────────────
    '>A jeni i sigurt se doni të fshini<' => '>{{ __(\'A jeni i sigurt se doni të fshini\') }}<',
    '>A jeni të sigurt që doni të fshini<' => '>{{ __(\'A jeni të sigurt që doni të fshini\') }}<',
    '>Ky veprim nuk mund të zhbëhet.<' => '>{{ __(\'Ky veprim nuk mund të zhbëhet.\') }}<',
    '>Nuk mund të fshihet<' => '>{{ __(\'Nuk mund të fshihet\') }}<',

    // ─── Descriptive subtitle texts ────────────────
    'Plotëso të dhënat e produktit. Çmimi me zbritje do të llogaritet automatikisht.' => '{{ __(\'Plotëso të dhënat e produktit. Çmimi me zbritje do të llogaritet automatikisht.\') }}',
    'Plotësoni të gjitha fushat e mëposhtme' => '{{ __(\'Plotësoni të gjitha fushat e mëposhtme\') }}',
    'Ndrysho të dhënat e produktit. Fushat me' => '{{ __(\'Ndrysho të dhënat e produktit. Fushat me\') }}',
    'Lëre bosh për të mbajtur foton aktuale. JPG, JPEG, PNG, WEBP. Maks 2MB.' => '{{ __(\'Lëre bosh për të mbajtur foton aktuale. JPG, JPEG, PNG, WEBP. Maks 2MB.\') }}',

    // ─── Info/contact related ──────────────────────
    'ose telefononi' => '{{ __(\'ose telefononi\') }}',
    '>Projekt Universitar (Ambient Lokal):<' => '>{{ __(\'Projekt Universitar (Ambient Lokal):\') }}<',
    '>Projekt Universitar:<' => '>{{ __(\'Projekt Universitar:\') }}<',
    '>Projekt universitar<' => '>{{ __(\'Projekt universitar\') }}<',

    // ─── Product details ───────────────────────────
    '>Ngjyra:<' => '>{{ __(\'Ngjyra:\') }}<',
    '>Kapaciteti:<' => '>{{ __(\'Kapaciteti:\') }}<',
    '>Siguria:<' => '>{{ __(\'Siguria:\') }}<',
    '>Zona e mbulimit:<' => '>{{ __(\'Zona e mbulimit:\') }}<',

    // ─── Order detail descriptors ──────────────────
    'Dërgim ekspres: brenda 24 orësh (në Prishtinë)' => '{{ __(\'Dërgim ekspres: brenda 24 orësh (në Prishtinë)\') }}',
    'Dërgim standard: 1-3 ditë pune' => '{{ __(\'Dërgim standard: 1-3 ditë pune\') }}',
    'Dërgim falas për porosi mbi 50€' => '{{ __(\'Dërgim falas për porosi mbi 50€\') }}',
    'Dërgim i shpejtë në të gjithë Kosovën' => '{{ __(\'Dërgim i shpejtë në të gjithë Kosovën\') }}',
    'Kthim falas brenda 14 ditësh' => '{{ __(\'Kthim falas brenda 14 ditësh\') }}',
    'Produkte 100% origjinale me garanci' => '{{ __(\'Produkte 100% origjinale me garanci\') }}',
    'Mbështetje ndaj klientit 24/7' => '{{ __(\'Mbështetje ndaj klientit 24/7\') }}',
    'Çmime konkurruese dhe oferta të vazhdueshme' => '{{ __(\'Çmime konkurruese dhe oferta të vazhdueshme\') }}',

    // ─── Checkout page specific ────────────────────
    'Pagesa me para në dorë gjatë dërgimit' => '{{ __(\'Pagesa me para në dorë gjatë dërgimit\') }}',
    'Dorëzim brenda 1-3 ditësh pune' => '{{ __(\'Dorëzim brenda 1-3 ditësh pune\') }}',
    'Çmimet janë në Euro (€) dhe përfshijnë TVSH-në' => '{{ __(\'Çmimet janë në Euro (€) dhe përfshijnë TVSH-në\') }}',
    'Dërgim në të gjithë Kosovën' => '{{ __(\'Dërgim në të gjithë Kosovën\') }}',
    'Pagesa e sigurt &amp; e mbrojtur' => '{{ __(\'Pagesa e sigurt & e mbrojtur\') }}',

    // ─── Invoice ───────────────────────────────────
    '>Informata rreth kompanisë<' => '>{{ __(\'Informata rreth kompanisë\') }}<',
    '>Ndihmë dhe mbështetje<' => '>{{ __(\'Ndihmë dhe mbështetje\') }}<',
    '>Bli i sigurt<' => '>{{ __(\'Bli i sigurt\') }}<',

    // ─── Submission spinner text ───────────────────
    "Duke procesuar..." => "{{ __('Duke procesuar...') }}",
];

$dir = new RecursiveDirectoryIterator(__DIR__ . '/resources/views');
$ite = new RecursiveIteratorIterator($dir);
$files = new RegexIterator($ite, '/^.+\.blade\.php$/i', RecursiveRegexIterator::GET_MATCH);

$count = 0;
foreach ($files as $file) {
    $path = $file[0];
    $content = file_get_contents($path);
    $original = $content;
    
    foreach ($replacements as $search => $replace) {
        // Skip if already wrapped in __()
        if (strpos($content, $search) !== false && strpos($content, "__($search)") === false) {
            $content = str_replace($search, $replace, $content);
        }
    }
    
    if ($content !== $original) {
        file_put_contents($path, $content);
        echo "Updated: " . basename($path) . "\n";
        $count++;
    }
}
echo "\nDone. Updated $count files.\n";
