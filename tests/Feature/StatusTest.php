<?php

namespace Tests\Feature;

use App\Models\Score;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class StatusTest extends TestCase
{
    use RefreshDatabase;

    // Zet tijdelijk een andere databaseconfig, en daarna altijd terug.
    private function metDatabaseConfig(array $config, callable $test): void
    {
        $origineel = config('database.connections.mysql');
        config(['database.connections.mysql' => array_merge($origineel, $config)]);
        DB::purge('mysql');

        try {
            $test();
        } finally {
            config(['database.connections.mysql' => $origineel]);
            DB::purge('mysql');
        }
    }

    public function test_statusbalk_toont_versie_en_database_ok(): void
    {
        $this->get('/')
            ->assertSee('1.0.0')
            ->assertSee(PHP_VERSION)
            ->assertSee('database verbonden');
    }

    public function test_spel_werkt_als_database_stuk_is(): void
    {
        $this->metDatabaseConfig(['database' => 'bestaat_niet'], function () {
            $this->get('/')
                ->assertOk()
                ->assertSee('database niet bereikbaar')
                ->assertSee('name="getal"', false);

            $this->withSession(['spel' => ['geheim' => 42, 'pogingen' => [], 'geraden' => false, 'opgeslagen' => false]])
                ->post('/raad', ['getal' => '10']);
            $this->assertSame([10], session('spel.pogingen'));
        });
    }

    public function test_tabel_ontbreekt_geeft_migrate_hint(): void
    {
        $this->metDatabaseConfig(['prefix' => 'bestaat_niet_'], function () {
            $this->get('/')
                ->assertOk()
                ->assertSee('php artisan migrate');
        });
    }

    public function test_opslaan_bij_kapotte_database_geeft_melding(): void
    {
        $this->metDatabaseConfig(['database' => 'bestaat_niet'], function () {
            $this->withSession(['spel' => ['geheim' => 42, 'pogingen' => [42], 'geraden' => true, 'opgeslagen' => false]])
                ->followingRedirects()
                ->post('/opslaan', ['naam' => 'Mo'])
                ->assertOk()
                ->assertSee('Opslaan lukt niet: de database is niet bereikbaar.');
        });
    }

    public function test_beamer_toont_top10_en_ververst(): void
    {
        Score::create(['naam' => 'Sanne', 'pogingen' => 5]);

        $this->get('/beamer')
            ->assertOk()
            ->assertSee('<meta http-equiv="refresh" content="5">', false)
            ->assertSee('Sanne');
    }
}
