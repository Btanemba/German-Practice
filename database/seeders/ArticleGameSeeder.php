<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ArticleGameSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            'Everyday life' => 'Common words used in daily routines.',
            'Family' => 'People and relationships in a family.',
            'Food and drinks' => 'Food, meals, and beverages.',
            'Shopping' => 'Words used while shopping and paying.',
            'Transport' => 'Travel and public transport vocabulary.',
            'Health' => 'Health, the body, and medical situations.',
            'Work' => 'Workplaces, careers, and professional life.',
            'Education' => 'School, university, and learning.',
            'Home' => 'Rooms, furniture, and household items.',
        ];

        foreach ($categories as $name => $description) {
            \App\Models\ArticleCategory::firstOrCreate(
                ['name' => $name],
                ['description' => $description, 'is_active' => true]
            );
        }

        $words = [
            ['Mann','der','man','Männer','A1','Family','Der Mann arbeitet in der Stadt.','der + vowel ending becomes dem in the dative.'],
            ['Frau','die','woman','Frauen','A1','Family','Die Frau liest ein Buch.','Die is used for feminine nouns.'],
            ['Kind','das','child','Kinder','A1','Family','Das Kind spielt im Garten.','Most diminutive and neuter words use das.'],
            ['Tisch','der','table','Tische','A1','Home','Der Tisch steht im Wohnzimmer.','Many household nouns ending in -t are masculine.'],
            ['Lampe','die','lamp','Lampen','A1','Home','Die Lampe ist hell.','Nouns ending in -e are often feminine.'],
            ['Fenster','das','window','Fenster','A1','Home','Das Fenster ist offen.','Many basic neuter nouns do not add an ending in the plural.'],
            ['Apfel','der','apple','Äpfel','A1','Food and drinks','Ich esse einen Apfel.','Fruits with the -el ending are often masculine.'],
            ['Milch','die','milk','-','A1','Food and drinks','Die Milch steht im Kühlschrank.','Most liquids use die, though this is a noun without a simple gender rule.'],
            ['Brot','das','bread','Brote','A1','Food and drinks','Das Brot ist frisch.','Many staple food words are neuter.'],
            ['Bahnhof','der','train station','Bahnhöfe','A1','Transport','Der Zug fährt am Bahnhof ab.','Compound nouns use the article of the final noun: der Hof.'],
            ['Straße','die','street','Straßen','A1','Transport','Die Straße ist lang.','Nouns ending in -straße are feminine.'],
            ['Auto','das','car','Autos','A1','Transport','Das Auto steht vor dem Haus.','Many short nouns ending in -o are neuter.'],
            ['Lehrer','der','teacher','Lehrer','A2','Education','Der Lehrer erklärt die Aufgabe.','Masculine people often end in -er.'],
            ['Schule','die','school','Schulen','A2','Education','Die Schule beginnt um acht Uhr.','Nouns ending in -e are often feminine.'],
            ['Buch','das','book','Bücher','A1','Education','Das Buch liegt auf dem Tisch.','Many medium-sized noun compounds use das.'],
            ['Arzt','der','doctor','Ärzte','A2','Health','Der Arzt untersucht mich.','Masculine occupational titles often use der.'],
            ['Apotheke','die','pharmacy','Apotheken','A2','Health','Die Apotheke ist gleich um die Ecke.','Nouns ending in -e are often feminine.'],
            ['Medikament','das','medicine','Medikamente','A2','Health','Das Medikament hilft schnell.','Nouns ending in -ment are commonly neuter.'],
            ['Chef','der','boss','Chefs','A2','Work','Der Chef führt das Team.','Masculine work roles use der.'],
            ['Firma','die','company','Firmen','A2','Work','Die Firma sucht neue Mitarbeiter.','Nouns ending in -a are often feminine.'],
            ['Büro','das','office','Büros','A2','Work','Das Büro ist modern.','Many loanwords ending in -o are neuter.'],
            ['Markt','der','market','Märkte','A2','Shopping','Der Markt hat jeden Samstag geöffnet.','Many one-syllable nouns ending in -kt are masculine.'],
            ['Kasse','die','checkout','Kassen','A1','Shopping','Die Kasse ist am Ausgang.','Nouns ending in -e are often feminine.'],
            ['Leben','das','life','-','B1','Everyday life','Das Leben ist voller Möglichkeiten.','Many infinitive-derived nouns are neuter.'],
            ['Termin','der','appointment','Termine','A2','Everyday life','Der Termin beginnt um neun Uhr.','Many nouns ending in -in are feminine, but this ending is masculine.'],
            ['Zeitung','die','newspaper','Zeitungen','A2','Everyday life','Die Zeitung liegt auf dem Tisch.','Nouns ending in -ung are feminine.'],
        ];

        foreach ($words as [$word, $article, $translation, $plural, $level, $categoryName, $sentence, $explanation]) {
            $category = \App\Models\ArticleCategory::where('name', $categoryName)->firstOrFail();
            \App\Models\ArticleWord::updateOrCreate(
                [
                    'article_category_id' => $category->id,
                    'word' => $word,
                    'article' => $article,
                ],
                [
                    'translation' => $translation,
                    'plural' => $plural === '-' ? null : $plural,
                    'level' => $level,
                    'example_sentence' => $sentence,
                    'explanation' => $explanation,
                    'is_active' => true,
                ]
            );
        }
    }
}
