@extends('layouts.app')
@section('title', 'Kindredmill')
@section('meta_description', 'For hospitality in Istanbul, Kindredmill uses Staff Performance Hotel instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Istanbul · Hospitality</p>
<h1>Staff Performance Hotel</h1>
<p>For hospitality in Istanbul, Kindredmill uses Staff Performance Hotel instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Kindredmill</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Kindredmill keeps</h2>
<p class="lede">These six books are the operating record for Staff Performance Hotel. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Staff Performance Hotel</h3><p>Folio, Room, Checked in, Priority</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Staff Performance Hotel</h3><p>Guest, Folio, Nights, Priority</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Kindredmill</h3><p>Money record, Due, Paid, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Istanbul</h3><p>Person, Hourly rate, Station, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Staff Performance Hotel</h3><p>Supplier, Last cost, Lead days, Supplier contact</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Kindredmill</h3><p>Entry, Location, What happened, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Kindredmill Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@staff-performance-hotel.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@staff-performance-hotel.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
