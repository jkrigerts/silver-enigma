<?php

namespace Database\Seeders;

use App\Models\Item;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Starter data for a local copy. The live copy holds different, real data.
     */
    public function run(): void
    {
        $items = [
            ['Šalle, zila ar baltām svītrām', 'Adīta, apmēram metru gara.', 'clothing', 'Garderobe', '2026-01-13'],
            ['Melni cimdi', 'Ādas, vīriešu, izmērs L.', 'clothing', 'Sporta zāle', '2026-01-14'],
            ['Atslēgu saišķis ar sarkanu piekariņu', 'Trīs atslēgas un piekariņš zemenes formā.', 'keys', 'Ēdnīca', '2026-01-15'],
            ['Matemātikas burtnīca', '9.b klase, vārds uz vāka nav salasāms.', 'school', '214. kabinets', '2026-01-15'],
            ['Bezvadu austiņas', 'Baltas, uzlādes kastītē.', 'electronics', 'Bibliotēka', '2026-01-16'],
            ['Skolēna apliecība', 'Izdota 2025. gadā.', 'documents', 'Gaitenis pie 105. kabineta', '2026-01-19'],
            ['Ūdens pudele', 'Metāla, zaļa, ar uzlīmēm.', 'other', 'Sporta zāle', '2026-01-20'],
            ['Cepure ar bumbuli', 'Pelēka, adīta.', 'clothing', 'Garderobe', '2026-01-21'],
            ['Kalkulators', 'Zinātniskais, ar saules bateriju.', 'school', '310. kabinets', '2026-01-22'],
            ['Velosipēda atslēga', 'Maza, sudraba krāsā, ar numuru 4471.', 'keys', 'Velosipēdu novietne', '2026-01-23'],
            ['Šorti un sporta krekls maisiņā', 'Zils auduma maisiņš ar auklu.', 'clothing', 'Ģērbtuve', '2026-01-26'],
            ['Telefona lādētājs', 'USB-C, balts, garš vads.', 'electronics', '118. kabinets', '2026-01-27'],
            ['Zīmuļu penālis', 'Sarkans, ar rāvējslēdzēju.', 'school', 'Ēdnīca', '2026-01-28'],
            ['Brilles futrālī', 'Melns ciets futrālis.', 'other', 'Aktu zāle', '2026-01-29'],
            ['Jaka, tumši zaļa', 'Ar kapuci, kabatā autobusa biļete.', 'clothing', 'Garderobe', '2026-01-30'],
            ['austinas_JBL_melnas_ar_uzlimi_10b_klase_atrastas_sporta_zale_uz_sola', null, 'electronics', 'Sporta zāle', '2026-02-02'],
            ['Šaha figūra — baltais zirdziņš', 'Koka.', 'other', 'Bibliotēka', '2026-02-03'],
            ['Atslēga ar zilu lenti', 'Viena, liela.', 'keys', 'Skolas pagalms', '2026-02-04'],
            ['Latviešu valodas mācību grāmata', '8. klasei, bibliotēkas zīmogs.', 'school', '207. kabinets', '2026-02-05'],
            ['Lietussargs', 'Melns, saliekams.', 'other', 'Ieejas vestibils', '2026-02-06'],
            ['Pulkstenis', 'Sporta, ar gumijas siksniņu.', 'electronics', 'Ģērbtuve', '2026-02-09'],
            ['Čības', 'Pelēkas, 38. izmērs.', 'clothing', 'Garderobe', '2026-02-10'],
            ['Zibatmiņa', '32 GB, ar atslēgu riņķi.', 'electronics', 'Datorklase', '2026-02-11'],
            ['Bankas karte', 'Nodota skolas lietvedībā.', 'documents', 'Ēdnīca', '2026-02-12'],
            ['Šņorējami sporta apavi', 'Balti, 41. izmērs.', 'clothing', 'Sporta zāle', '2026-02-13'],
            ['Piezīmju klade', 'Melna, ar gumiju.', 'school', 'Aktu zāle', '2026-02-16'],
            ['Auskars', 'Sudraba, viens.', 'other', 'Gaitenis pie ēdnīcas', '2026-02-17'],
        ];

        foreach ($items as [$title, $description, $category, $location, $foundOn]) {
            Item::create([
                'title' => $title,
                'description' => $description,
                'category' => $category,
                'location' => $location,
                'found_on' => $foundOn,
            ]);
        }
    }
}
