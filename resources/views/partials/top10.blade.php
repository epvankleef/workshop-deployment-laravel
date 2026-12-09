<section class="top10" aria-labelledby="top10-kop">
    <h2 id="top10-kop">Top 10</h2>

    @if ($top10 === null)
        <p class="fout">De top 10 kan nu niet worden geladen.</p>
    @elseif ($top10->isEmpty())
        <p class="melding">Nog niemand heeft het geraden. Word jij de eerste?</p>
    @else
        <ol>
            @foreach ($top10 as $score)
                <li @class(['ik' => $mijnNaam !== '' && mb_strtolower($score->naam) === mb_strtolower($mijnNaam)])>
                    <span class="plek">{{ $loop->iteration }}</span>
                    <span class="naam">{{ $score->naam }}</span>
                    <span class="score">{{ $score->pogingen }} <small>{{ (int) $score->pogingen === 1 ? 'poging' : 'pogingen' }}</small></span>
                </li>
            @endforeach
        </ol>
    @endif
</section>
