<footer class="statusbalk">
    <div class="statusbalk-inhoud">
        <span>versie <b>{{ $versie }}</b></span>
        <span>server <b>{{ $server }}</b></span>
        <span>php <b>{{ $php }}</b></span>
        <span>laravel <b>{{ $laravel }}</b></span>
        @if ($databaseOk)
            <span class="db db-ok"><i aria-hidden="true"></i>database verbonden</span>
        @else
            <span class="db db-fout"><i aria-hidden="true"></i>database niet bereikbaar: {{ $hint }}</span>
        @endif
    </div>
</footer>
