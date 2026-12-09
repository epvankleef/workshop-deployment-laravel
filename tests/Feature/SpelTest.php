<?php

namespace Tests\Feature;

use App\Models\Score;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SpelTest extends TestCase
{
    use RefreshDatabase;

    private function spel(array $pogingen = [], bool $geraden = false, bool $opgeslagen = false): array
    {
        return ['spel' => ['geheim' => 42, 'pogingen' => $pogingen, 'geraden' => $geraden, 'opgeslagen' => $opgeslagen]];
    }

    public function test_eerste_bezoek_kiest_geheim_getal(): void
    {
        $this->get('/')->assertOk();

        $geheim = session('spel.geheim');
        $this->assertIsInt($geheim);
        $this->assertGreaterThanOrEqual(1, $geheim);
        $this->assertLessThanOrEqual(100, $geheim);
        $this->assertSame([], session('spel.pogingen'));
    }

    public function test_te_laag_zegt_hoger(): void
    {
        $this->withSession($this->spel())->followingRedirects()
            ->post('/raad', ['getal' => '10'])
            ->assertSee('Hoger!');

        $this->assertSame([10], session('spel.pogingen'));
    }

    public function test_te_hoog_zegt_lager(): void
    {
        $this->withSession($this->spel())->followingRedirects()
            ->post('/raad', ['getal' => '90'])
            ->assertSee('Lager!');

        $this->assertSame([90], session('spel.pogingen'));
    }

    public function test_goed_geraden(): void
    {
        $this->withSession($this->spel([10]))->followingRedirects()
            ->post('/raad', ['getal' => '42'])
            ->assertSee('Geraden in 2 pogingen');

        $this->assertTrue(session('spel.geraden'));

        // na het raden telt een nieuwe gok niet meer
        $this->post('/raad', ['getal' => '50']);
        $this->assertSame([10, 42], session('spel.pogingen'));
    }

    public function test_ongeldige_gok_telt_niet(): void
    {
        foreach (['', 'abc', '5.5', '0', '101', '-3'] as $invoer) {
            $this->withSession($this->spel([10]))
                ->post('/raad', ['getal' => $invoer])
                ->assertSessionHasErrors(['getal' => 'Kies een heel getal van 1 tot en met 100.']);

            $this->assertSame([10], session('spel.pogingen'), "invoer '{$invoer}' mag niet tellen");
        }
    }

    public function test_opslaan_na_winnen(): void
    {
        $this->withSession($this->spel([10, 60, 42], geraden: true))->followingRedirects()
            ->post('/opslaan', ['naam' => '  Sanne '])
            ->assertSee('Opgeslagen!');

        $this->assertDatabaseHas('scores', ['naam' => 'Sanne', 'pogingen' => 3]);
        $this->assertSame('Sanne', session('naam'));
    }

    public function test_opslaan_kan_maar_een_keer(): void
    {
        $this->withSession($this->spel([42], geraden: true));
        $this->post('/opslaan', ['naam' => 'Mo']);
        $this->post('/opslaan', ['naam' => 'Mo']);

        $this->assertSame(1, Score::count());
    }

    public function test_opslaan_zonder_winnen_slaat_niets_op(): void
    {
        $this->post('/opslaan', ['naam' => 'Mo'])->assertRedirect('/');
        $this->withSession($this->spel([10]))->post('/opslaan', ['naam' => 'Mo'])->assertRedirect('/');

        $this->assertSame(0, Score::count());
    }

    public function test_bijnaam_validatie(): void
    {
        foreach (['', '   ', str_repeat('a', 13)] as $naam) {
            $this->withSession($this->spel([42], geraden: true))
                ->post('/opslaan', ['naam' => $naam])
                ->assertSessionHasErrors(['naam' => 'Vul een bijnaam in van maximaal 12 tekens.']);
        }
        $this->assertSame(0, Score::count());

        $this->withSession($this->spel([42], geraden: true))
            ->post('/opslaan', ['naam' => str_repeat('🚀', 12)]);
        $this->assertSame(1, Score::count());
    }

    public function test_opnieuw_start_nieuw_spel(): void
    {
        $this->withSession($this->spel([10, 42], geraden: true, opgeslagen: true))
            ->post('/opnieuw')
            ->assertRedirect('/');

        $this->assertSame([], session('spel.pogingen'));
        $this->assertFalse(session('spel.geraden'));
        $this->assertFalse(session('spel.opgeslagen'));
    }

    public function test_toont_waar_het_getal_nog_kan_liggen(): void
    {
        $this->withSession($this->spel([10, 90, 50]))->get('/')
            ->assertSee('Het getal ligt tussen 11 en 49');

        $this->withSession($this->spel())->get('/')
            ->assertSee('Het getal ligt tussen 1 en 100');
    }

    public function test_pagina_toont_top10_en_hint(): void
    {
        Score::create(['naam' => 'Sanne', 'pogingen' => 5]);

        $this->get('/')
            ->assertSee('Sanne')
            ->assertSee('7 pogingen');
    }
}
