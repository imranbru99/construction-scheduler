@extends('layouts.app')
@section('title', 'Kindredforge')
@section('meta_description', 'In Bangkok, Kindredforge runs Construction Scheduler as the daily book of the site, from the first quote to the paid invoice.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Bangkok · Construction</p>
<h1>Construction Scheduler</h1>
<p>In Bangkok, Kindredforge runs Construction Scheduler as the daily book of the site, from the first quote to the paid invoice.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Kindredforge</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Kindredforge keeps</h2>
<p class="lede">These six books are the operating record for Construction Scheduler. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Construction Scheduler</h3><p>Job code, Site, Percent done, Priority</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Construction Scheduler</h3><p>Account, Contact, City, Channel</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Kindredforge</h3><p>Payer, Due, Method, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Bangkok</h3><p>Role title, Phone, Hired, Hours this week</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Construction Scheduler</h3><p>Item, Last cost, Next delivery, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Kindredforge</h3><p>Location, Severity, Witness, Minutes</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Kindredforge Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@construction-scheduler.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@construction-scheduler.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
