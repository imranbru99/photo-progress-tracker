@extends('layouts.app')
@section('title', 'Photo Progress Tracker')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Photo Progress Tracker at Ridgeforge is how a Dublin site opens the day: who is booked, what is owed, and what is running low.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Photo Progress Tracker</h3><p>Job code, Site, Percent done, Amount</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Photo Progress Tracker</h3><p>Account, Contact, City, Window end</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Ridgeforge</h3><p>Payer, Net, Paid, Reference</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Dublin</h3><p>Role title, Phone, Skill, Badge</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Photo Progress Tracker</h3><p>Item, Lead days, Preferred, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Ridgeforge</h3><p>Witness, Visible to the team, Next step, Happened</p></div></a></div>
</div></section>
@endsection
