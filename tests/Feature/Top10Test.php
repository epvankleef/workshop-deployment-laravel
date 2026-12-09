<?php

namespace Tests\Feature;

use App\Models\Score;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Top10Test extends TestCase
{
    use RefreshDatabase;

    private function lijst(): array
    {
        return Score::top10()
            ->map(fn ($score) => [$score->naam, (int) $score->pogingen])
            ->all();
    }

    public function test_top10_toont_beste_score_per_naam(): void
    {
        Score::create(['naam' => 'Sanne', 'pogingen' => 7]);
        Score::create(['naam' => 'Sanne', 'pogingen' => 5]);
        Score::create(['naam' => 'Mo', 'pogingen' => 6]);

        $this->assertSame([['Sanne', 5], ['Mo', 6]], $this->lijst());
    }

    public function test_gelijke_score_eerste_inzender_eerst(): void
    {
        Score::create(['naam' => 'Jip', 'pogingen' => 4]);
        Score::create(['naam' => 'Mo', 'pogingen' => 4]);

        $this->assertSame([['Jip', 4], ['Mo', 4]], $this->lijst());
    }

    public function test_top10_heeft_maximaal_tien_namen(): void
    {
        foreach (range(1, 12) as $i) {
            Score::create(['naam' => "Speler{$i}", 'pogingen' => $i]);
        }

        $lijst = $this->lijst();

        $this->assertCount(10, $lijst);
        $this->assertSame(['Speler1', 1], $lijst[0]);
        $this->assertSame(['Speler10', 10], $lijst[9]);
    }
}
