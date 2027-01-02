@extends('layout')
@section('title','European Countries - GearSMS')
@section('content')
<div class="page-head"><div class="container"><div class="eyebrow">Directory</div><h1>European countries</h1><p>Explore public demonstration numbers by country.</p></div></div>
<section><div class="container"><div class="grid">
@foreach($countries as $country)<a class="country-card" href="{{ route('country', $country) }}"><span class="flag">{{ $country->flag }}</span><div><h3>{{ $country->name }}</h3><small class="muted">{{ $country->dialing_code }}</small></div><span class="count">{{ $country->phone_numbers_count }}</span></a>@endforeach
</div><div class="pagination">{{ $countries->links() }}</div></div></section>
@endsection
