@extends('layouts.app')
@section('title', 'Cedarline')
@section('meta_description', 'Open Cedarline when the fleet in Singapore needs Driver Tracker handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Singapore · Transport</p>
<h1>Driver Tracker</h1>
<p>Open Cedarline when the fleet in Singapore needs Driver Tracker handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Cedarline</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Cedarline keeps</h2>
<p class="lede">These six books are the operating record for Driver Tracker. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Driver Tracker</h3><p>Unit, Plate, Delivered, Run note</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Driver Tracker</h3><p>Account, Contact, Credit ok, Account note</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Cedarline</h3><p>Currency, Money note, Method, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Singapore</h3><p>Person, Role title, Shift, Phone</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Driver Tracker</h3><p>Supplier, Item, Supplier SKU, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Cedarline</h3><p>Entry, Happened, Owner, Location</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Cedarline Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@driver-tracker.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@driver-tracker.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
