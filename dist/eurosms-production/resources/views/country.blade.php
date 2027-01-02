@extends('layout')
@section('title',$country->name.' Numbers - GearSMS')
@section('content')
<div class="page-head"><div class="container"><div class="eyebrow">{{ $country->iso_code }} · {{ $country->dialing_code }}</div><h1>{{ $country->flag }} {{ $country->name }}</h1><p>{{ $country->description }}</p></div></div>
<section><div class="container"><div class="grid">
@foreach($numbers as $number)<article class="number-card"><h3>{{ $number->phone_number }}</h3><div class="muted">Public demonstration number</div><div class="actions"><a class="button primary" href="{{ route('inbox', $number) }}">View inbox</a><button class="button secondary" onclick="navigator.clipboard.writeText('{{ $number->phone_number }}')">Copy</button></div></article>@endforeach
</div><div class="pagination">{{ $numbers->links() }}</div></div></section>
@endsection
