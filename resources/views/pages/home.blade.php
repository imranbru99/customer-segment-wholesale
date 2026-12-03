@extends('layouts.app')
@section('title', 'Quietdock')
@section('meta_description', 'Quietdock\'s Customer Segment Wholesale is the wholesale record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Johannesburg · Wholesale</p>
<h1>Customer Segment Wholesale</h1>
<p>Quietdock\'s Customer Segment Wholesale is the wholesale record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Quietdock</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Quietdock keeps</h2>
<p class="lede">These six books are the operating record for Customer Segment Wholesale. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Customer Segment Wholesale</h3><p>Order number, Account, Channel, Window start</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Customer Segment Wholesale</h3><p>Account, Contact, Location, Quantity</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Quietdock</h3><p>Currency, Late fee, Approved, Issued</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Johannesburg</h3><p>Badge, Language, Shift, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Customer Segment Wholesale</h3><p>Currency, Pack quantity, Last cost, Lead days</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Quietdock</h3><p>Owner, Location, Closed, File reference</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Quietdock Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@customer-segment-wholesale.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@customer-segment-wholesale.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
