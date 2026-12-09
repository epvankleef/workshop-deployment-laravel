@extends('layout')

@section('inhoud')
<main class="pagina">
    <header class="kop">
        <h1>Hoger of lager</h1>
        <p>Ik denk aan een getal van 1 tot en met 100. Raad jij het?</p>
    </header>

    <div class="indeling">
        <section class="spel" aria-labelledby="spel-kop">
            <h2 id="spel-kop" class="verborgen">Het spel</h2>

            @php($aantal = count($spel['pogingen']))

            @if ($spel['geraden'])
                <div class="uitkomst uitkomst-goed" role="status">
                    <span class="uitkomst-groot">{{ $spel['geheim'] }}!</span>
                    <span>Geraden in {{ $aantal }} {{ $aantal === 1 ? 'poging' : 'pogingen' }}.</span>
                </div>

                @if (session('opgeslagen'))
                    <p class="melding">Opgeslagen!</p>
                @elseif (! $spel['opgeslagen'])
                    <form class="formulier" method="post" action="{{ route('opslaan', absolute: false) }}">
                        @csrf
                        <label for="naam">Je bijnaam voor de top 10</label>
                        <div class="rij">
                            <input id="naam" name="naam" class="invoer" value="{{ old('naam', $naam) }}"
                                   maxlength="12" autocomplete="nickname" required autofocus>
                            <button class="knop" type="submit">Opslaan</button>
                        </div>
                        @error('naam') <p class="fout">{{ $message }}</p> @enderror
                    </form>
                @endif

                @if (session('fout'))
                    <p class="fout" role="alert">{{ session('fout') }}</p>
                @endif

                <form method="post" action="{{ route('opnieuw', absolute: false) }}">
                    @csrf
                    <button class="knop knop-licht" type="submit">Nog een keer</button>
                </form>
            @else
                @if (session('uitkomst') === 'hoger')
                    <div class="uitkomst uitkomst-hoger" role="status"><span class="uitkomst-groot">Hoger!</span></div>
                @elseif (session('uitkomst') === 'lager')
                    <div class="uitkomst uitkomst-lager" role="status"><span class="uitkomst-groot">Lager!</span></div>
                @else
                    <div class="uitkomst"><span class="uitkomst-groot">?</span></div>
                @endif

                <form class="formulier" method="post" action="{{ route('raad', absolute: false) }}">
                    @csrf
                    <label for="getal">Jouw gok</label>
                    <div class="rij">
                        <input id="getal" name="getal" class="invoer invoer-getal" type="number"
                               inputmode="numeric" min="1" max="100" required autofocus>
                        <button class="knop" type="submit">Raad</button>
                    </div>
                    @error('getal') <p class="fout">{{ $message }}</p> @enderror
                </form>
            @endif

            <div class="bereik">
                <div class="bereik-baan" aria-hidden="true">
                    <div class="bereik-deel" style="left: {{ $laag - 1 }}%; width: {{ $hoog - $laag + 1 }}%"></div>
                </div>
                <div class="bereik-randen" aria-hidden="true"><span>1</span><span>100</span></div>
                @unless ($spel['geraden'])
                    <p class="bereik-tekst">Het getal ligt tussen {{ $laag }} en {{ $hoog }}</p>
                @endunless
            </div>

            @if ($aantal > 0)
                <ol class="pogingen" aria-label="Je pogingen">
                    @foreach ($spel['pogingen'] as $poging)
                        @if ($poging < $spel['geheim'])
                            <li class="poging-hoger">{{ $poging }} <span>hoger</span></li>
                        @elseif ($poging > $spel['geheim'])
                            <li class="poging-lager">{{ $poging }} <span>lager</span></li>
                        @else
                            <li class="poging-goed">{{ $poging }} <span>goed</span></li>
                        @endif
                    @endforeach
                </ol>
            @endif

            <p class="hint">Tip: met slim zoeken heb je nooit meer dan 7 pogingen nodig.</p>
        </section>

        @include('partials.top10', ['top10' => $top10, 'mijnNaam' => $naam])
    </div>
</main>
@endsection
