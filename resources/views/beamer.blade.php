@extends('layout')

{{-- Ververst zichzelf elke 5 seconden, zonder JavaScript --}}
@section('head')
    <meta http-equiv="refresh" content="5">
@endsection

@section('body-class', 'beamer')

@section('inhoud')
<main class="pagina">
    <header class="kop">
        <h1>Hoger of lager</h1>
        <p>Doe mee op <strong>{{ $adres }}</strong></p>
    </header>

    @include('partials.top10', ['top10' => $top10, 'mijnNaam' => ''])
</main>
@endsection
