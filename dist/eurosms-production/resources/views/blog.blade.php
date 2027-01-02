@extends('layout')
@section('title','Blog - GearSMS')
@section('content')
<div class="page-head"><div class="container"><h1>Blog</h1><p>Product updates and SMS testing guidance.</p></div></div>
<section><div class="container"><div class="grid">@foreach($articles as $article)<article class="country-card" style="display:block"><h3>{{ $article->title }}</h3><p class="muted">{{ $article->category?->name }}</p><a href="{{ route('article',$article) }}" style="color:#2563eb;font-weight:700">Read article</a></article>@endforeach</div><div class="pagination">{{ $articles->links() }}</div></div></section>
@endsection
