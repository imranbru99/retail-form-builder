@extends('layouts.app')
@section('title', 'Kindredworks')
@section('meta_description', 'Retail Form Builder at Kindredworks is how a Nairobi shop opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Nairobi · Retail</p>
<h1>Retail Form Builder</h1>
<p>Retail Form Builder at Kindredworks is how a Nairobi shop opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Kindredworks</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Kindredworks keeps</h2>
<p class="lede">These six books are the operating record for Retail Form Builder. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Retail Form Builder</h3><p>Counter, SKU, Aisle, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Retail Form Builder</h3><p>Shopper, Loyalty code, Visits, Opted in</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Kindredworks</h3><p>Money record, Issued, Paid, Money state</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Nairobi</h3><p>Person, Shift, Station, Review</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Retail Form Builder</h3><p>Supplier, Pack quantity, Last cost, Preferred</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Kindredworks</h3><p>Entry, Owner, Follow up, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Kindredworks Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@retail-form-builder.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@retail-form-builder.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
