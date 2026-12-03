@extends('layouts.app')
@section('title', 'Orchardpost')
@section('meta_description', 'Open Orchardpost when the farm in Osaka needs Farm Forecasting handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Osaka · Agriculture</p>
<h1>Farm Forecasting</h1>
<p>Open Orchardpost when the farm in Osaka needs Farm Forecasting handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Orchardpost</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Orchardpost keeps</h2>
<p class="lede">These six books are the operating record for Farm Forecasting. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Farm Forecasting</h3><p>Field, Crop or herd, Field note, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Farm Forecasting</h3><p>Account, Contact, Account note, Opened</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Orchardpost</h3><p>Money record, Issued, Tax, Method</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Osaka</h3><p>Person, Shift, Hours this week, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Farm Forecasting</h3><p>Supplier, Supplier SKU, Minimum order, Quality ok</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Orchardpost</h3><p>Entry, Owner, Location, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Orchardpost Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@farm-forecasting.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@farm-forecasting.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
