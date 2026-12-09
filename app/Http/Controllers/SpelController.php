<?php

namespace App\Http\Controllers;

use App\Models\Score;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use PDOException;

class SpelController extends Controller
{
    // Het spel staat in de sessie, dus alleen op de server.
    // De browser ziet het geheime getal nooit en kan het aantal pogingen niet aanpassen.

    public function index(Request $request)
    {
        $spel = $this->spel($request);

        // Waar kan het getal nog liggen? Elke gok maakt het bereik kleiner (binair zoeken!)
        [$laag, $hoog] = [1, 100];
        foreach ($spel['pogingen'] as $poging) {
            if ($poging < $spel['geheim']) {
                $laag = max($laag, $poging + 1);
            } elseif ($poging > $spel['geheim']) {
                $hoog = min($hoog, $poging - 1);
            }
        }
        if ($spel['geraden']) {
            [$laag, $hoog] = [$spel['geheim'], $spel['geheim']];
        }

        return view('spel', [
            'spel' => $spel,
            'laag' => $laag,
            'hoog' => $hoog,
            'top10' => $this->top10(),
            'naam' => $request->session()->get('naam', ''),
        ]);
    }

    public function raad(Request $request)
    {
        $spel = $this->spel($request);

        if ($spel['geraden']) {
            return to_route('spel');
        }

        $request->validate(
            ['getal' => ['required', 'integer', 'between:1,100']],
            ['getal.*' => 'Kies een heel getal van 1 tot en met 100.'],
        );

        $getal = (int) $request->input('getal');
        $spel['pogingen'][] = $getal;

        if ($getal < $spel['geheim']) {
            $uitkomst = 'hoger';
        } elseif ($getal > $spel['geheim']) {
            $uitkomst = 'lager';
        } else {
            $uitkomst = 'goed';
            $spel['geraden'] = true;
        }

        $request->session()->put('spel', $spel);

        return to_route('spel')->with('uitkomst', $uitkomst);
    }

    public function opslaan(Request $request)
    {
        $spel = $this->spel($request);

        // Alleen na winnen, en maar één keer per spel
        if (! $spel['geraden'] || $spel['opgeslagen']) {
            return to_route('spel');
        }

        $data = $request->validate(
            ['naam' => ['required', 'string', 'max:12']],
            ['naam.*' => 'Vul een bijnaam in van maximaal 12 tekens.'],
        );

        try {
            Score::create(['naam' => $data['naam'], 'pogingen' => count($spel['pogingen'])]);
        } catch (QueryException|PDOException $fout) {
            report($fout);

            return to_route('spel')->with('fout', 'Opslaan lukt niet: de database is niet bereikbaar.');
        }

        $spel['opgeslagen'] = true;
        $request->session()->put(['spel' => $spel, 'naam' => $data['naam']]);

        return to_route('spel')->with('opgeslagen', true);
    }

    public function opnieuw(Request $request)
    {
        $request->session()->put('spel', $this->nieuwSpel());

        return to_route('spel');
    }

    // Alleen de top 10, groot voor op de beamer
    public function beamer(Request $request)
    {
        return view('beamer', ['top10' => $this->top10(), 'adres' => $request->getHost()]);
    }

    private function spel(Request $request): array
    {
        if (! $request->session()->has('spel')) {
            $request->session()->put('spel', $this->nieuwSpel());
        }

        return $request->session()->get('spel');
    }

    private function nieuwSpel(): array
    {
        return ['geheim' => random_int(1, 100), 'pogingen' => [], 'geraden' => false, 'opgeslagen' => false];
    }

    // Lukt de database niet, dan geeft dit null en blijft het spel gewoon speelbaar.
    private function top10()
    {
        try {
            return Score::top10();
        } catch (QueryException|PDOException $fout) {
            report($fout);

            return null;
        }
    }
}
