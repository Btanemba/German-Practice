<?php

namespace App\Http\Controllers\Admin;

use App\Models\ArticleCategory;
use App\Models\ArticleWord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

class ArticleWordCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;

    public function setup()
    {
        CRUD::setModel(ArticleWord::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/article-word');
        CRUD::setEntityNameStrings('article word', 'article words');
    }

    protected function setupListOperation()
    {
        CRUD::addColumn(['name' => 'word', 'label' => 'German word']);
        CRUD::addColumn(['name' => 'article', 'label' => 'Article']);
        CRUD::addColumn(['name' => 'translation', 'label' => 'Translation']);
        CRUD::addColumn(['name' => 'level', 'label' => 'Level']);
        CRUD::addColumn([
            'name' => 'article_category_id',
            'label' => 'Category',
            'type' => 'closure',
            'function' => fn ($entry) => $entry->category?->name ?? '-',
        ]);
        CRUD::addColumn(['name' => 'is_active', 'label' => 'Active', 'type' => 'boolean']);
    }

    protected function setupCreateOperation()
    {
        CRUD::field('article_category_id')
            ->type('select_from_array')
            ->options(ArticleCategory::where('is_active', true)->orderBy('name')->pluck('name', 'id')->toArray())
            ->label('Category')
            ->validationRules('required|exists:article_categories,id');
        CRUD::field('word')->type('text')->label('German word')->validationRules('required|max:255');
        CRUD::field('article')->type('select_from_array')->options(['der'=>'Der','die'=>'Die','das'=>'Das'])->label('Article')->validationRules('required|in:der,die,das');
        CRUD::field('translation')->type('text')->label('English translation')->validationRules('required|max:255');
        CRUD::field('plural')->type('text')->label('Plural');
        CRUD::field('level')->type('select_from_array')->options(array_combine(['A1','A2','B1','B2','C1','C2'],['A1','A2','B1','B2','C1','C2']))->label('Level')->validationRules('required|in:A1,A2,B1,B2,C1,C2');
        CRUD::field('example_sentence')->type('textarea')->label('Example sentence');
        CRUD::field('explanation')->type('textarea')->label('Explanation');
        CRUD::field('is_active')->type('checkbox')->label('Active')->default(true);
    }

    protected function setupUpdateOperation()
    {
        $this->setupCreateOperation();
    }

    public function importForm()
    {
        return view('admin.article_words.import');
    }

    public function template()
    {
        $headers = ['Content-Type' => 'text/csv; charset=UTF-8'];
        return Response::streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['word','article','translation','plural','level','category','example_sentence','explanation']);
            fputcsv($handle, ['Haus','das','house','Haeuser','A1','Home','Das Haus ist gross.','A common neuter noun.']);
            fclose($handle);
        }, 'article-vocabulary-template.csv', $headers);
    }

    public function export()
    {
        $headers = ['Content-Type' => 'text/csv; charset=UTF-8'];
        return Response::streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['word','article','translation','plural','level','category','example_sentence','explanation']);
            foreach (ArticleWord::with('category')->where('is_active', true)->cursor() as $word) {
                fputcsv($handle, [$word->word,$word->article,$word->translation,$word->plural,$word->level,$word->category?->name,$word->example_sentence,$word->explanation]);
            }
            fclose($handle);
        }, 'article-vocabulary.csv', $headers);
    }

    public function import(Request $request)
    {
        $validated = $request->validate([
            'csv_file' => ['required','file','mimes:csv,txt','max:2048'],
        ]);

        $handle = fopen($validated['csv_file']->getRealPath(), 'r');
        $header = fgetcsv($handle);
        $header = $header ? array_map(fn ($value) => trim((string) $value), $header) : [];
        $required = ['word','article','translation','plural','level','category','example_sentence','explanation'];

        $summary = ['total' => 0, 'imported' => 0, 'duplicates' => 0, 'invalid' => 0];
        $errors = [];

        while (($row = fgetcsv($handle)) !== false) {
            if (count(array_filter($row, fn ($value) => trim((string) $value) !== '')) === 0) continue;
            $summary['total']++;
            $data = array_combine($required, array_pad($row, count($required), ''));

            $word = trim($data['word'] ?? '');
            $article = strtolower(trim($data['article'] ?? ''));
            $translation = trim($data['translation'] ?? '');
            $level = strtoupper(trim($data['level'] ?? ''));
            $categoryName = trim($data['category'] ?? '');

            if ($word === '' || $translation === '' || $categoryName === '' || !in_array($article, ['der','die','das'], true) || !in_array($level, ['A1','A2','B1','B2','C1','C2'], true)) {
                $summary['invalid']++;
                $errors[] = 'Row ' . ($summary['total'] + 1) . ' has missing fields or invalid article/level.';
                continue;
            }

            $category = ArticleCategory::firstOrCreate(['name' => $categoryName], ['is_active' => true]);
            $exists = ArticleWord::where('article_category_id', $category->id)
                ->whereRaw('LOWER(word) = ?', [strtolower($word)])
                ->where('article', $article)
                ->exists();

            if ($exists) {
                $summary['duplicates']++;
                continue;
            }

            ArticleWord::create([
                'article_category_id' => $category->id,
                'word' => $word,
                'article' => $article,
                'translation' => $translation,
                'plural' => trim($data['plural'] ?: '') ?: null,
                'level' => $level,
                'example_sentence' => trim($data['example_sentence'] ?: '') ?: null,
                'explanation' => trim($data['explanation'] ?: '') ?: null,
                'is_active' => true,
            ]);
            $summary['imported']++;
        }

        fclose($handle);

        return back()->with('import_summary', $summary)->with('import_errors', array_slice($errors, 0, 20));
    }
}
