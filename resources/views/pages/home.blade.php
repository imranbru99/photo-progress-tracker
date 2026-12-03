@extends('layouts.app')
@section('title', 'Ridgeforge')
@section('meta_description', 'Photo Progress Tracker at Ridgeforge is how a Dublin site opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Dublin · Construction</p>
<h1>Photo Progress Tracker</h1>
<p>Photo Progress Tracker at Ridgeforge is how a Dublin site opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Ridgeforge</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Ridgeforge keeps</h2>
<p class="lede">These six books are the operating record for Photo Progress Tracker. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Photo Progress Tracker</h3><p>Job code, Site, Percent done, Amount</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Photo Progress Tracker</h3><p>Account, Contact, City, Window end</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Ridgeforge</h3><p>Payer, Net, Paid, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Dublin</h3><p>Role title, Phone, Skill, Badge</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Photo Progress Tracker</h3><p>Item, Lead days, Preferred, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Ridgeforge</h3><p>Witness, Visible to the team, Next step, Happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Ridgeforge Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@photo-progress-tracker.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@photo-progress-tracker.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
