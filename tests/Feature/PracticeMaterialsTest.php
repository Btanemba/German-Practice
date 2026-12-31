<?php

namespace Tests\Feature;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class PracticeMaterialsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->date('event_date');
        });
        Schema::create('class_schedules', function (Blueprint $table) {
            $table->id();
            $table->string('level');
        });
        Schema::create('practice_materials', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->decimal('cost', 8, 2)->default(0);
            $table->string('link')->nullable();
        });
    }

    public function test_home_shows_eight_ordered_materials_and_links_to_all_materials(): void
    {
        for ($i = 9; $i >= 1; $i--) {
            DB::table('practice_materials')->insert(['title' => 'Material '.sprintf('%02d', $i)]);
        }

        $home = $this->get('/')
            ->assertOk()
            ->assertSeeInOrder(['Material 01', 'Material 08'])
            ->assertDontSee('Material 09')
            ->assertSee(route('practice-materials.index'));

        $this->assertSame(8, substr_count($home->getContent(), 'class="practice-card h-100"'));

        $allMaterials = $this->get(route('practice-materials.index'))
            ->assertOk()
            ->assertSeeInOrder(['Material 01', 'Material 08', 'Material 09']);

        $this->assertSame(9, substr_count($allMaterials->getContent(), 'class="practice-card h-100"'));
    }

    public function test_material_pages_show_an_empty_state(): void
    {
        $this->get('/')->assertOk()->assertSee(__('messages.no_practice_materials'));
        $this->get(route('practice-materials.index'))->assertOk()->assertSee(__('messages.no_practice_materials'));
    }
}
