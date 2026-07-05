<?php
/**
 * Phase 2: Handle remaining hardcoded text that has spaces/icons before/after.
 * Also handles inline text after icons like <i class="bi bi-xxx"></i> Text
 */

$dir = new RecursiveDirectoryIterator(__DIR__ . '/resources/views');
$ite = new RecursiveIteratorIterator($dir);
$files = new RegexIterator($ite, '/^.+\.blade\.php$/i', RecursiveRegexIterator::GET_MATCH);

// Strings that appear AFTER icons (pattern: </i> Text</span> or </i> Text</a>)
$iconTextReplacements = [
    '</i> Në gjendje</span>' => '</i> {{ __(\'Në gjendje\') }}</span>',
    '</i> Dërgim falas</span>' => '</i> {{ __(\'Dërgim falas\') }}</span>',
    '</i> Kthim 14 ditë</span>' => '</i> {{ __(\'Kthim 14 ditë\') }}</span>',
    '</i> Produkt origjinal</span>' => '</i> {{ __(\'Produkt origjinal\') }}</span>',
    '</i>Shto në shportë' => '</i>{{ __(\'Shto në shportë\') }}',
    '</i> Edito produktin' => '</i> {{ __(\'Edito produktin\') }}',
    '</i> Fshij' => '</i> {{ __(\'Fshij\') }}',
    '</i> Fshi' => '</i> {{ __(\'Fshi\') }}',
    '</i>Edito' => '</i>{{ __(\'Edito\') }}',
    '</i> Edito' => '</i> {{ __(\'Edito\') }}',
    '</i>Produkte të ngjashme' => '</i>{{ __(\'Produkte të ngjashme\') }}',
    '</i> Të gjitha' => '</i> {{ __(\'Të gjitha\') }}',
    '</i> I Ri' => '</i> {{ __(\'I Ri\') }}',
    '</i> Hot' => '</i> Hot',
    '</i> 24H' => '</i> 24H',
    '</i> Sale' => '</i> Sale',
    '</i> Porositë' => '</i> {{ __(\'Porositë\') }}',
    '</i> Përdoruesit' => '</i> {{ __(\'Përdoruesit\') }}',
    '</i> Çkyçu' => '</i> {{ __(\'Çkyçu\') }}',
    '</i>Menaxho Porositë' => '</i>{{ __(\'Menaxho Porositë\') }}',
    '</i>Menaxho Përdoruesit' => '</i>{{ __(\'Menaxho Përdoruesit\') }}',
    '</i>Shto Produkt' => '</i>{{ __(\'Shto Produkt\') }}',
    '</i>Porositë e mia' => '</i>{{ __(\'Porositë e mia\') }}',
    '</i>Çkyçu' => '</i>{{ __(\'Çkyçu\') }}',
    '</i>Kyçu' => '</i>{{ __(\'Kyçu\') }}',
    '</i>Regjistrohu' => '</i>{{ __(\'Regjistrohu\') }}',
    '</i>Shporta ime' => '</i>{{ __(\'Shporta ime\') }}',
    '</i>Lista e dëshirave' => '</i>{{ __(\'Lista e dëshirave\') }}',
    '</i>Llogaria ime' => '</i>{{ __(\'Llogaria ime\') }}',
    '</i>Porositë' => '</i>{{ __(\'Porositë\') }}',
    '</i>Për Gjirafa50' => '</i>{{ __(\'Për Gjirafa50\') }}',
    
    // Subnav links
    'Të preferuarat' => '{{ __(\'Të preferuarat\') }}',
    
    // Footer text  
    '>Shporta ime' => '>{{ __(\'Shporta ime\') }}',
    
    // Breadcrumb
    '>Të gjitha produktet<' => '>{{ __(\'Të gjitha produktet\') }}<',
    
    // Inline text
    'Ngjyra: ' => '{{ __(\'Ngjyra:\') }} ',
    'Kapaciteti: ' => '{{ __(\'Kapaciteti:\') }} ',
    '— Zgjidh' => '— {{ __(\'Zgjidh\') }}',
    'Kurseni ' => '{{ __(\'Kurseni\') }} ',
    
    // Product grid
    'Shiko' => '{{ __(\'Shiko\') }}',
    
    // Page headings & descriptions from info pages
    '>Pse Gjirafa50?<' => '>{{ __(\'Pse Gjirafa50?\') }}<',
    '>Kush jemi ne<' => '>{{ __(\'Kush jemi ne\') }}<',
    '>Misioni ynë<' => '>{{ __(\'Misioni ynë\') }}<',
    '>Angazhimi ynë:<' => '>{{ __(\'Angazhimi ynë:\') }}<',
    '>Garancia e çmimit më të mirë<' => '>{{ __(\'Garancia e çmimit më të mirë\') }}<',
    '>Garancia jonë e çmimit<' => '>{{ __(\'Garancia jonë e çmimit\') }}<',
    '>Gjeni produktin me çmim më të ulët<' => '>{{ __(\'Gjeni produktin me çmim më të ulët\') }}<',
    '>Merrni çmimin më të mirë<' => '>{{ __(\'Merrni çmimin më të mirë\') }}<',
    '>Premtimi ynë:<' => '>{{ __(\'Premtimi ynë:\') }}<',
    '>Dërgesa dhe afate<' => '>{{ __(\'Dërgesa dhe afate\') }}<',
    '>Gjithçka rreth porosive tuaja<' => '>{{ __(\'Gjithçka rreth porosive tuaja\') }}<',
    '>Pyetje të shpeshta për pagesat<' => '>{{ __(\'Pyetje të shpeshta për pagesat\') }}<',
    '>Mënyrat e pagesës të pranuara<' => '>{{ __(\'Mënyrat e pagesës të pranuara\') }}<',
    '>Ndihm dhe zgjidhje<' => '>{{ __(\'Ndihm dhe zgjidhje\') }}<',
    '>Problemet më të shpeshta<' => '>{{ __(\'Problemet më të shpeshta\') }}<',
    '>Zgjidhje të shpejta<' => '>{{ __(\'Zgjidhje të shpejta\') }}<',
    '>Porositë — Pyetje të shpeshta<' => '>{{ __(\'Porositë — Pyetje të shpeshta\') }}<',
    '>Procesimi dhe dërgimi i porosive<' => '>{{ __(\'Procesimi dhe dërgimi i porosive\') }}<',
    '>Statuset e porosisë<' => '>{{ __(\'Statuset e porosisë\') }}<',
    '>Si të porosit?<' => '>{{ __(\'Si të porosit?\') }}<',
    '>Dërgim i shpejtë në të gjithë Kosovën<' => '>{{ __(\'Dërgim i shpejtë në të gjithë Kosovën\') }}<',
    '>Dërgim falas për porosi mbi 50€<' => '>{{ __(\'Dërgim falas për porosi mbi 50€\') }}<',
    '>Kthim falas brenda 14 ditësh<' => '>{{ __(\'Kthim falas brenda 14 ditësh\') }}<',
    '>Produkte 100% origjinale me garanci<' => '>{{ __(\'Produkte 100% origjinale me garanci\') }}<',
    '>Mbështetje ndaj klientit 24/7<' => '>{{ __(\'Mbështetje ndaj klientit 24/7\') }}<',
    '>Çmime konkurruese dhe oferta të vazhdueshme<' => '>{{ __(\'Çmime konkurruese dhe oferta të vazhdueshme\') }}<',
    '>Gjurmim i porosisë në kohë reale<' => '>{{ __(\'Gjurmim i porosisë në kohë reale\') }}<',
    
    // Privacy & terms headings
    '>1. Të dhënat që mbledhim<' => '>{{ __(\'1. Të dhënat që mbledhim\') }}<',
    '>2. Si i përdorim të dhënat<' => '>{{ __(\'2. Si i përdorim të dhënat\') }}<',
    '>3. Mbrojtja e të dhënave<' => '>{{ __(\'3. Mbrojtja e të dhënave\') }}<',
    '>4. Cookies<' => '>{{ __(\'4. Cookies\') }}<',
    '>5. Të drejtat tuaja<' => '>{{ __(\'5. Të drejtat tuaja\') }}<',
    '>1. Pranueshm ria<' => '>{{ __(\'1. Pranueshm ria\') }}<',
    '>1. Pranueshm&euml;ria<' => '>{{ __(\'1. Pranueshm&euml;ria\') }}<',
    '>2. Llogaritë e përdoruesve<' => '>{{ __(\'2. Llogaritë e përdoruesve\') }}<',
    '>3. Porositë dhe çmimet<' => '>{{ __(\'3. Porositë dhe çmimet\') }}<',
    '>4. Kthimet dhe rimbursimet<' => '>{{ __(\'4. Kthimet dhe rimbursimet\') }}<',
    '>5. Pronësia intelektuale<' => '>{{ __(\'5. Pronësia intelektuale\') }}<',
    '>Përditësuar: Janar 2025<' => '>{{ __(\'Përditësuar: Janar 2025\') }}<',
    
    // Profile & account
    '>Anëtar që nga<' => '>{{ __(\'Anëtar që nga\') }}<',
    '>Informacione shtesë<' => '>{{ __(\'Informacione shtesë\') }}<',
    '>Porosi të kryera<' => '>{{ __(\'Porosi të kryera\') }}<',
    
    // Auth pages
    '>Mirëseerdhi! Kyçuni në llogarinë tuaj.<' => '>{{ __(\'Mirëseerdhi! Kyçuni në llogarinë tuaj.\') }}<',
    'Mirëseerdhi! Kyçuni në llogarinë tuaj.' => '{{ __(\'Mirëseerdhi! Kyçuni në llogarinë tuaj.\') }}',
    '>Krijoni një llogari të re falas.<' => '>{{ __(\'Krijoni një llogari të re falas.\') }}<',
    'Krijoni një llogari të re falas.' => '{{ __(\'Krijoni një llogari të re falas.\') }}',
    '>Më mbaj mend në këtë pajisje<' => '>{{ __(\'Më mbaj mend në këtë pajisje\') }}<',
    'Më mbaj mend në këtë pajisje' => '{{ __(\'Më mbaj mend në këtë pajisje\') }}',
    
    // Login/Register links
    '>Kyçu këtu<' => '>{{ __(\'Kyçu këtu\') }}<',
    'Kyçu këtu' => '{{ __(\'Kyçu këtu\') }}',
    '>Regjistrohu këtu<' => '>{{ __(\'Regjistrohu këtu\') }}<',
    'Regjistrohu këtu' => '{{ __(\'Regjistrohu këtu\') }}',
    'Nuk keni llogari?' => '{{ __(\'Nuk keni llogari?\') }}',
    'Keni llogari?' => '{{ __(\'Keni llogari?\') }}',
    'Keni harruar fjalëkalimin?' => '{{ __(\'Keni harruar fjalëkalimin?\') }}',
    
    // 2FA page
    '>Kodi 6-shifror u dërgua në e-mailin tuaj. Ai skadon pas 15 minutave.<' => '>{{ __(\'Kodi 6-shifror u dërgua në e-mailin tuaj. Ai skadon pas 15 minutave.\') }}<',
    'Kodi 6-shifror u dërgua në e-mailin tuaj. Ai skadon pas 15 minutave.' => '{{ __(\'Kodi 6-shifror u dërgua në e-mailin tuaj. Ai skadon pas 15 minutave.\') }}',
    '>Verifikimi me Dy Faktorë (2FA)<' => '>{{ __(\'Verifikimi me Dy Faktorë (2FA)\') }}<',
    'Verifikimi me Dy Faktorë (2FA)' => '{{ __(\'Verifikimi me Dy Faktorë (2FA)\') }}',
    '>Rikupërimi i Fjalëkalimit<' => '>{{ __(\'Rikupërimi i Fjalëkalimit\') }}<',
    'Rikupërimi i Fjalëkalimit' => '{{ __(\'Rikupërimi i Fjalëkalimit\') }}',
    
    // Forgot password
    'Shkruani e-mail adresën tuaj dhe do t\'ju dërgojmë një link për rikuperimin e fjalëkalimit.' => '{{ __(\'Shkruani e-mail adresën tuaj dhe do t\\\'ju dërgojmë një link për rikuperimin e fjalëkalimit.\') }}',
    'Vendosni fjalëkalimin tuaj të ri.' => '{{ __(\'Vendosni fjalëkalimin tuaj të ri.\') }}',
    
    // Reset password
    '>Përseritni fjalëkalimin<' => '>{{ __(\'Përseritni fjalëkalimin\') }}<',
    
    // Checkout specific
    '>Plotëso të dhënat<' => '>{{ __(\'Plotëso të dhënat\') }}<',
    '>Plotësoni të gjitha fushat e mëposhtme<' => '>{{ __(\'Plotësoni të gjitha fushat e mëposhtme\') }}<',
    
    // Confirmation page
    '>Porosia u konfirmua me sukses!<' => '>{{ __(\'Porosia u konfirmua me sukses!\') }}<',
    '>Porosia u konfirmua!<' => '>{{ __(\'Porosia u konfirmua!\') }}<',
    '>Kthehu te katalogu<' => '>{{ __(\'Kthehu te katalogu\') }}<',
    '>Kthehu te shporta<' => '>{{ __(\'Kthehu te shporta\') }}<',
    
    // Order pages
    '>Nuk u gjetën porosi<' => '>{{ __(\'Nuk u gjetën porosi\') }}<',
    'Nuk u gjetën porosi' => '{{ __(\'Nuk u gjetën porosi\') }}',
    '>Nuk u gjetën përdorues<' => '>{{ __(\'Nuk u gjetën përdorues\') }}<',
    'Nuk u gjetën përdorues' => '{{ __(\'Nuk u gjetën përdorues\') }}',
    '>Nuk ka porosi që përputhen me filtrat tuaj.<' => '>{{ __(\'Nuk ka porosi që përputhen me filtrat tuaj.\') }}<',
    'Nuk ka porosi që përputhen me filtrat tuaj.' => '{{ __(\'Nuk ka porosi që përputhen me filtrat tuaj.\') }}',
    '>Nuk ka përdorues që përputhen me kriteret tuaja.<' => '>{{ __(\'Nuk ka përdorues që përputhen me kriteret tuaja.\') }}<',
    'Nuk ka përdorues që përputhen me kriteret tuaja.' => '{{ __(\'Nuk ka përdorues që përputhen me kriteret tuaja.\') }}',
    '>Nuk keni asnjë porosi<' => '>{{ __(\'Nuk keni asnjë porosi\') }}<',
    'Nuk keni asnjë porosi' => '{{ __(\'Nuk keni asnjë porosi\') }}',
    'Ende nuk keni bërë asnjë porosi. Shfletoni katalogun tonë dhe bëni blerjen tuaj të parë!' => '{{ __(\'Ende nuk keni bërë asnjë porosi. Shfletoni katalogun tonë dhe bëni blerjen tuaj të parë!\') }}',
    
    // Cart messages
    'Nuk ke shtuar asnjë produkt akoma. Shfleto katalogun dhe gjej produktet që të pëlqejnë.' => '{{ __(\'Nuk ke shtuar asnjë produkt akoma. Shfleto katalogun dhe gjej produktet që të pëlqejnë.\') }}',
    'Nuk ke shtuar asnjë produkt ende. Shfleto katalogun dhe shtyp zemrën për të ruajtur produktet e preferuara.' => '{{ __(\'Nuk ke shtuar asnjë produkt ende. Shfleto katalogun dhe shtyp zemrën për të ruajtur produktet e preferuara.\') }}',
    
    // Delete modals
    'Ky veprim nuk mund të zhbëhet.' => '{{ __(\'Ky veprim nuk mund të zhbëhet.\') }}',
    'A jeni i sigurt se doni të fshini' => '{{ __(\'A jeni i sigurt se doni të fshini\') }}',
    
    // Footer bottom 
    '&mdash; Të gjitha të drejtat e rezervuara' => '&mdash; {{ __(\'Të gjitha të drejtat e rezervuara\') }}',
    
    // Email related
    '>Faleminderit për blerjen tuaj! 🧡<' => '>{{ __(\'Faleminderit për blerjen tuaj! 🧡\') }}<',
    'Faleminderit për blerjen tuaj! 🧡' => '{{ __(\'Faleminderit për blerjen tuaj! 🧡\') }}',
    '>Faleminderit që bëni blerje me ne! 🧡<' => '>{{ __(\'Faleminderit që bëni blerje me ne! 🧡\') }}<',
    'Faleminderit që bëni blerje me ne! 🧡' => '{{ __(\'Faleminderit që bëni blerje me ne! 🧡\') }}',
    'Një email konfirmimi me faturën PDF u dërgua te' => '{{ __(\'Një email konfirmimi me faturën PDF u dërgua te\') }}',
    'Fatura është gjithashtu e bashkangjitur si PDF në këtë email.' => '{{ __(\'Fatura është gjithashtu e bashkangjitur si PDF në këtë email.\') }}',
    
    // Checkout confirmation text
    '>Shiko Porosinë<' => '>{{ __(\'Shiko Porosinë\') }}<',
    
    // Order detail labels
    '>Të gjitha porositë<' => '>{{ __(\'Të gjitha porositë\') }}<',
    
    // Invoice specific
    'Mirë se keni ardhur,' => '{{ __(\'Mirë se keni ardhur,\') }}',
    
    // Misc
    'Faqja e plotë e këtij seksioni do të shtohet së shpejti.' => '{{ __(\'Faqja e plotë e këtij seksioni do të shtohet së shpejti.\') }}',
    '>Mbështetje teknike:<' => '>{{ __(\'Mbështetje teknike:\') }}<',
    
    // Wishlist
    '>Lista e preferencave është bosh<' => '>{{ __(\'Lista e preferencave është bosh\') }}<',
    '>Zbraz listën<' => '>{{ __(\'Zbraz listën\') }}<',
    '>Zbraz shportën<' => '>{{ __(\'Zbraz shportën\') }}<',
    
    // Verify email
    'Nuk ju erdhi emaili? Kliko këtu për ta ridërguar verifikimin' => '{{ __(\'Nuk ju erdhi emaili? Kliko këtu për ta ridërguar verifikimin\') }}',
    'Meqenëse jemi në ambient lokal dhe dërgimi i emaileve SMTP mund të ketë vonesa ose të bllokohet nga Google, mund ta verifikoni llogarinë direkt duke klikuar butonin e mëposhtëm:' => '{{ __(\'Meqenëse jemi në ambient lokal dhe dërgimi i emaileve SMTP mund të ketë vonesa ose të bllokohet nga Google, mund ta verifikoni llogarinë direkt duke klikuar butonin e mëposhtëm:\') }}',
    '>✓ Verifiko E-mail Adresën<' => '>{{ __(\'✓ Verifiko E-mail Adresën\') }}<',
    '>✓ Verifiko Llogarinë Tani<' => '>{{ __(\'✓ Verifiko Llogarinë Tani\') }}<',
    
    // Order status pills
    '>— Porosia juaj po verifikohet<' => '>{{ __(\'— Porosia juaj po verifikohet\') }}<',
    '— Porosia juaj po verifikohet' => '{{ __(\'— Porosia juaj po verifikohet\') }}',
    '>— Porosia po përgatitet<' => '>{{ __(\'— Porosia po përgatitet\') }}<',
    '— Porosia po përgatitet' => '{{ __(\'— Porosia po përgatitet\') }}',
    '>— Paketa është nisur<' => '>{{ __(\'— Paketa është nisur\') }}<',
    '— Paketa është nisur' => '{{ __(\'— Paketa është nisur\') }}',
    '>— Porosia u dorëzua me sukses<' => '>{{ __(\'— Porosia u dorëzua me sukses\') }}<',
    '— Porosia u dorëzua me sukses' => '{{ __(\'— Porosia u dorëzua me sukses\') }}',
    
    // Checkout page labels
    '>Pagesa me para në dorë gjatë dërgimit<' => '>{{ __(\'Pagesa me para në dorë gjatë dërgimit\') }}<',
    '>Pagesa do të kryhet gjatë dorëzimit.<' => '>{{ __(\'Pagesa do të kryhet gjatë dorëzimit.\') }}<',
    '>Pagesa është e simuluar. Porosia do të krijohet automatikisht pas konfirmimit.<' => '>{{ __(\'Pagesa është e simuluar. Porosia do të krijohet automatikisht pas konfirmimit.\') }}<',
    
    // Profile
    '>📄 Shkarko Faturën PDF<' => '>{{ __(\'📄 Shkarko Faturën PDF\') }}<',
    '>📦 Adresa e Dërgesës<' => '>{{ __(\'📦 Adresa e Dërgesës\') }}<',
    '>🔐 Ndrysho Fjalëkalimin<' => '>{{ __(\'🔐 Ndrysho Fjalëkalimin\') }}<',
    
    // Admin
    '>Regjistrohu si Administrator (Admin)<' => '>{{ __(\'Regjistrohu si Administrator (Admin)\') }}<',
    'Regjistrohu si Administrator (Admin)' => '{{ __(\'Regjistrohu si Administrator (Admin)\') }}',
    
    // Checkout form labels
    '>Emri dhe Mbiemri<' => '>{{ __(\'Emri dhe Mbiemri\') }}<',
    '>E-mail Adresa<' => '>{{ __(\'E-mail Adresa\') }}<',
    '>Numri i Kartelës (16 shifra)<' => '>{{ __(\'Numri i Kartelës (16 shifra)\') }}<',
    '>Emri i Mbajtësit të Kartelës<' => '>{{ __(\'Emri i Mbajtësit të Kartelës\') }}<',
    '>Data e Skadimit<' => '>{{ __(\'Data e Skadimit\') }}<',
    '>CVV (3 shifra)<' => '>{{ __(\'CVV (3 shifra)\') }}<',
    '>Pamja live e kartës<' => '>{{ __(\'Pamja live e kartës\') }}<',
    
    // Order/Invoice
    '>Porosia:<' => '>{{ __(\'Porosia:\') }}<',
    '>Metoda:<' => '>{{ __(\'Metoda:\') }}<',
    '>Data:<' => '>{{ __(\'Data:\') }}<',
    '>Pagesa:<' => '>{{ __(\'Pagesa:\') }}<',
    
    // Dërgim labels
    '>Dërgim ekspres: brenda 24 orësh (në Prishtinë)<' => '>{{ __(\'Dërgim ekspres: brenda 24 orësh (në Prishtinë)\') }}<',
    'Dërgim ekspres: brenda 24 orësh (në Prishtinë)' => '{{ __(\'Dërgim ekspres: brenda 24 orësh (në Prishtinë)\') }}',
    '>Dërgim standard: 1-3 ditë pune<' => '>{{ __(\'Dërgim standard: 1-3 ditë pune\') }}<',
    'Dërgim standard: 1-3 ditë pune' => '{{ __(\'Dërgim standard: 1-3 ditë pune\') }}',
    
    // Order statuses (value= style)
    'Në pritje' => '{{ __(\'Në pritje\') }}',
    'Në procesim' => '{{ __(\'Në procesim\') }}',
    'Gjatë dërgimit' => '{{ __(\'Gjatë dërgimit\') }}',
    'Dorëzuar' => '{{ __(\'Dorëzuar\') }}',
    'Anuluar' => '{{ __(\'Anuluar\') }}',
    'Rimbursuar' => '{{ __(\'Rimbursuar\') }}',
    'E paguar' => '{{ __(\'E paguar\') }}',
    
    // Confirmation page cards
    '>Porosia paketohet brenda 24 orësh<' => '>{{ __(\'Porosia paketohet brenda 24 orësh\') }}<',
    'Porosia paketohet brenda 24 orësh' => '{{ __(\'Porosia paketohet brenda 24 orësh\') }}',
    'Prit dërgimin 1-3 ditë' => '{{ __(\'Prit dërgimin 1-3 ditë\') }}',
    '>Porosia konsiderohet e konfirmuar pasi të merrni email konfirmimi<' => '>{{ __(\'Porosia konsiderohet e konfirmuar pasi të merrni email konfirmimi\') }}<',
    'Porosia konsiderohet e konfirmuar pasi të merrni email konfirmimi' => '{{ __(\'Porosia konsiderohet e konfirmuar pasi të merrni email konfirmimi\') }}',
    'Anulimi i porosisë është i mundur brenda 2 orësh' => '{{ __(\'Anulimi i porosisë është i mundur brenda 2 orësh\') }}',
    
    // Misc
    'Shiko' => '{{ __(\'Shiko\') }}',
];

$count = 0;
foreach ($files as $file) {
    $path = $file[0];
    $content = file_get_contents($path);
    $original = $content;
    
    foreach ($iconTextReplacements as $search => $replace) {
        // IMPORTANT: Don't double-wrap things already in __()
        if (strpos($replace, "__(") !== false && strpos($content, $replace) !== false) {
            continue; // Already replaced
        }
        if (strpos($content, $search) !== false) {
            $content = str_replace($search, $replace, $content);
        }
    }
    
    if ($content !== $original) {
        file_put_contents($path, $content);
        echo "Updated: " . basename($path) . "\n";
        $count++;
    }
}
echo "\nDone phase 2. Updated $count files.\n";
