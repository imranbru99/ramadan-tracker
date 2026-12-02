@extends('layouts.app')

@section('title', 'Suhurlog')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Islam</p>
        <h1>Suhurlog</h1>
        <p>Suhurlog records a fasting day, the suhur time, the iftar time, and whether the fast was kept or owed as qada.</p>
        <p>3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Ramadan</a></div>
        <ul><li><strong>Day</strong> — recorded on each ramadan row.</li><li><strong>Date</strong> — recorded on each ramadan row.</li><li><strong>Suhur</strong> — recorded on each ramadan row.</li><li><strong>Iftar</strong> — recorded on each ramadan row.</li><li><strong>Fast kept</strong> — recorded on each ramadan row.</li><li><strong>Owed as qada</strong> — recorded on each ramadan row.</li><li><strong>Household note</strong> — recorded on each ramadan row.</li></ul>
    </div>
</section>
@endsection
