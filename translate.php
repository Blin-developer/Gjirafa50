<?php

$dir = new RecursiveDirectoryIterator(__DIR__ . '/resources/views');
$ite = new RecursiveIteratorIterator($dir);
$files = new RegexIterator($ite, '/^.+\.blade\.php$/i', RecursiveRegexIterator::GET_MATCH);

$replacements = [
    '>Të preferuarat<' => '>{{ __(\'Të preferuarat\') }}<',
    '>Shporta<' => '>{{ __(\'Shporta\') }}<',
    '>Tema<' => '>{{ __(\'Tema\') }}<',
    '>Llogaria ime<' => '>{{ __(\'Llogaria ime\') }}<',
    '>Menaxho Porositë<' => '>{{ __(\'Menaxho Porositë\') }}<',
    '>Menaxho Përdoruesit<' => '>{{ __(\'Menaxho Përdoruesit\') }}<',
    '>Shto Produkt<' => '>{{ __(\'Shto Produkt\') }}<',
    '>Porositë e mia<' => '>{{ __(\'Porositë e mia\') }}<',
    '>Çkyçu<' => '>{{ __(\'Çkyçu\') }}<',
    '>Kyçu<' => '>{{ __(\'Kyçu\') }}<',
    '>Regjistrohu<' => '>{{ __(\'Regjistrohu\') }}<',
    '>Të gjitha<' => '>{{ __(\'Të gjitha\') }}<',
    '>I Ri<' => '>{{ __(\'I Ri\') }}<',
    'placeholder="Kërko produkte..."' => 'placeholder="{{ __(\'Kërko produkte...\') }}"',
    'Mbështetu tek ne. Dërgesa 100% të sigurta, kudo në Kosovë.' => '{{ __(\'Mbështetu tek ne. Dërgesa 100% të sigurta, kudo në Kosovë.\') }}',
    'Mbi 100,000 produkte origjinale.' => '{{ __(\'Mbi 100,000 produkte origjinale.\') }}',
    '>Bli Tani<' => '>{{ __(\'Bli Tani\') }}<',
    '>Në Shportë<' => '>{{ __(\'Në Shportë\') }}<',
    '>Nuk ka produkte<' => '>{{ __(\'Nuk ka produkte\') }}<',
    '>Asnjë produkt nuk u gjet. Provo një kërkim tjetër.<' => '>{{ __(\'Asnjë produkt nuk u gjet. Provo një kërkim tjetër.\') }}<',
    '>Filtro<' => '>{{ __(\'Filtro\') }}<',
    '>Pastro<' => '>{{ __(\'Pastro\') }}<',
    '>Detajet e Produktit<' => '>{{ __(\'Detajet e Produktit\') }}<',
    '>Përshkrimi<' => '>{{ __(\'Përshkrimi\') }}<',
    '>Çmimi<' => '>{{ __(\'Çmimi\') }}<',
    '>Në Stok<' => '>{{ __(\'Në Stok\') }}<',
    '>Jashtë Stokut<' => '>{{ __(\'Jashtë Stokut\') }}<',
    '>Sasia<' => '>{{ __(\'Sasia\') }}<',
    '>Përmbledhja e Porosisë<' => '>{{ __(\'Përmbledhja e Porosisë\') }}<',
    '>Nën-totali<' => '>{{ __(\'Nën-totali\') }}<',
    '>Transporti<' => '>{{ __(\'Transporti\') }}<',
    '>Falas<' => '>{{ __(\'Falas\') }}<',
    '>Totali<' => '>{{ __(\'Totali\') }}<',
    '>Vazhdo në Checkout<' => '>{{ __(\'Vazhdo në Checkout\') }}<',
    '>Shporta juaj është e zbrazët.<' => '>{{ __(\'Shporta juaj është e zbrazët.\') }}<',
    '>Vazhdo blerjen<' => '>{{ __(\'Vazhdo blerjen\') }}<',
    '>Përfundo Porosinë<' => '>{{ __(\'Përfundo Porosinë\') }}<',
    '>Informatat e Kontaktit<' => '>{{ __(\'Informatat e Kontaktit\') }}<',
    '>Emri<' => '>{{ __(\'Emri\') }}<',
    '>Mbiemri<' => '>{{ __(\'Mbiemri\') }}<',
    '>Email<' => '>{{ __(\'Email\') }}<',
    '>Telefoni<' => '>{{ __(\'Telefoni\') }}<',
    '>Adresa e Dërgesës<' => '>{{ __(\'Adresa e Dërgesës\') }}<',
    '>Adresa<' => '>{{ __(\'Adresa\') }}<',
    '>Qyteti<' => '>{{ __(\'Qyteti\') }}<',
    '>Kodi Postar<' => '>{{ __(\'Kodi Postar\') }}<',
    '>Shteti<' => '>{{ __(\'Shteti\') }}<',
    '>Metoda e Pagesës<' => '>{{ __(\'Metoda e Pagesës\') }}<',
    '>Paguaj në Dorëzim (Cash)<' => '>{{ __(\'Paguaj në Dorëzim (Cash)\') }}<',
    '>Karta Bankare<' => '>{{ __(\'Karta Bankare\') }}<',
    '>E hënë - e premte, 08:00 - 18:00<' => '>{{ __(\'E hënë - e premte, 08:00 - 18:00\') }}<',
    '>E shtunë, 09:00 - 16:00<' => '>{{ __(\'E shtunë, 09:00 - 16:00\') }}<',
    '>E diel, e mbyllur<' => '>{{ __(\'E diel, e mbyllur\') }}<',
    '>Rreth Nesh<' => '>{{ __(\'Rreth Nesh\') }}<',
    '>Privatësia<' => '>{{ __(\'Privatësia\') }}<',
    '>Kushtet<' => '>{{ __(\'Kushtet\') }}<',
    '>Bli i Sigurt<' => '>{{ __(\'Bli i Sigurt\') }}<',
    '>Të gjitha të drejtat e rezervuara.<' => '>{{ __(\'Të gjitha të drejtat e rezervuara.\') }}<',
    '>Fjalëkalimi<' => '>{{ __(\'Fjalëkalimi\') }}<',
    '>Konfirmo Fjalëkalimin<' => '>{{ __(\'Konfirmo Fjalëkalimin\') }}<',
    '>Kujtohu<' => '>{{ __(\'Kujtohu\') }}<',
    '>Keni harruar fjalëkalimin?<' => '>{{ __(\'Keni harruar fjalëkalimin?\') }}<',
    '>Nuk keni llogari?<' => '>{{ __(\'Nuk keni llogari?\') }}<',
    '>Keni llogari?<' => '>{{ __(\'Keni llogari?\') }}<',
    '>Llogaria<' => '>{{ __(\'Llogaria\') }}<',
    '>Shporta ime<' => '>{{ __(\'Shporta ime\') }}<',
    '>Porositë<' => '>{{ __(\'Porositë\') }}<',
    '>Lista e dëshirave<' => '>{{ __(\'Lista e dëshirave\') }}<',
    '>Pyetje të shpeshta<' => '>{{ __(\'Pyetje të shpeshta\') }}<',
    '>Për Gjirafa50<' => '>{{ __(\'Për Gjirafa50\') }}<',
    '>Pagesat<' => '>{{ __(\'Pagesat\') }}<',
    '>Çështje teknike<' => '>{{ __(\'Çështje teknike\') }}<',
    '>Transporti<' => '>{{ __(\'Transporti\') }}<',
    '>Ligjore<' => '>{{ __(\'Ligjore\') }}<',
    '>Kushtet e Përdorimit<' => '>{{ __(\'Kushtet e Përdorimit\') }}<',
    '>Çmimi më i mirë<' => '>{{ __(\'Çmimi më i mirë\') }}<',
    '>Politika e Privatësisë<' => '>{{ __(\'Politika e Privatësisë\') }}<',
    '>Kontakti<' => '>{{ __(\'Kontakti\') }}<',
    '>Kujdesi për klientin<' => '>{{ __(\'Kujdesi për klientin\') }}<',
    '>Informata rreth kompanisë<' => '>{{ __(\'Informata rreth kompanisë\') }}<',
    '>Ndihmë dhe mbështetje<' => '>{{ __(\'Ndihmë dhe mbështetje\') }}<',
    '>Bli i sigurt<' => '>{{ __(\'Bli i sigurt\') }}<',
    '>Ofertë e Kufizuar!<' => '>{{ __(\'Ofertë e Kufizuar!\') }}<',
    'title="Facebook"' => 'title="{{ __(\'Facebook\') }}"',
    'title="Instagram"' => 'title="{{ __(\'Instagram\') }}"'
];

foreach ($files as $file) {
    $path = $file[0];
    $content = file_get_contents($path);
    $original = $content;
    foreach ($replacements as $search => $replace) {
        $content = str_replace($search, $replace, $content);
    }
    
    // Also replace standalone strings without brackets in some places like labels or buttons if they missed brackets
    $content = preg_replace('/<label([^>]*)>Emri i Produktit<\/label>/i', '<label$1>{{ __(\'Emri i Produktit\') }}</label>', $content);
    
    if ($content !== $original) {
        file_put_contents($path, $content);
        echo "Updated: $path\n";
    }
}
echo "Done.\n";
