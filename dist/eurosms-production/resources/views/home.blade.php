@extends('layout')
@section('content')
<main>
<section class="hero"><div class="container hero-grid">
    <div><div class="eyebrow">Free public SMS inbox</div><h1>FREE <span>EUROPEAN</span><br>NUMBERS</h1><p>Receive demonstration SMS online. Select a number, open its inbox, and see verification messages in real time.</p><div class="actions"><a class="button primary" href="{{ route('countries') }}">Browse numbers</a><a class="button secondary" href="#how-it-works">How it works</a></div></div>
    <div class="phone-card"><div class="phone-head"><div><div class="number">+1 (724) 518-7662</div><small class="muted">Messages received · 3</small></div><span class="live">● Live</span></div>
        <div class="message"><div class="avatar">P</div><div><strong>PayPal</strong><small>Your security code is 445836. It expires in 10 minutes.</small></div><span class="code">445836</span></div>
        <div class="message"><div class="avatar">A</div><div><strong>Amazon</strong><small>019336 is your sign-in code. Do not share it.</small></div><span class="code">019336</span></div>
        <div class="message"><div class="avatar">U</div><div><strong>Uber</strong><small>Your Uber code is 734912. Never share this code.</small></div><span class="code">734912</span></div>
    </div>
</div></section>
<section id="how-it-works"><div class="container"><div class="section-title"><h2>European countries</h2><p>Choose a country and open any public demonstration number.</p></div><div class="grid">
@foreach($countries as $country)<a class="country-card" href="{{ route('country', $country) }}"><span class="flag">{{ $country->flag }}</span><div><h3>{{ $country->name }}</h3><small class="muted">{{ $country->dialing_code }} · Public demo</small></div><span class="count">{{ $country->phone_numbers_count }} numbers</span></a>@endforeach
</div></div></section>
<section style="padding-top:0"><div class="container"><div class="section-title"><h2>Featured numbers</h2><p>Ready-to-use demonstration inboxes.</p></div><div class="grid">
@foreach($featuredNumbers as $number)<article class="number-card"><span class="flag">{{ $number->country->flag }}</span><h3>{{ $number->country->name }}</h3><div class="phone">{{ $number->phone_number }}</div><div class="actions"><a class="button primary" href="{{ route('inbox', $number) }}">View inbox</a><button class="button secondary" onclick="navigator.clipboard.writeText('{{ $number->phone_number }}')">Copy</button></div></article>@endforeach
</div></div></section>
<section id="faq" style="background:#fff"><div class="container"><div class="section-title"><h2>Frequently asked questions</h2><p>Quick answers about the demonstration platform.</p></div><div class="faq">
@forelse($faqs as $index => $faq)<details {{ $index===0?'open':'' }}><summary>{{ $faq->question }}</summary><p>{{ $faq->answer }}</p></details>@empty
<details open><summary>How does the platform work?</summary><p>Select a public number and open its inbox. Demonstration messages appear in the database-backed inbox.</p></details>
@endforelse
</div></div></section>
</main>
@endsection
