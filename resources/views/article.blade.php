@extends('layout')
@section('title',$article->meta_title ?: $article->title)
@section('content')
<div class="page-head"><div class="container"><div class="eyebrow">{{ $article->category?->name }}</div><h1>{{ $article->title }}</h1></div></div>
<section><div class="container" style="max-width:900px">{!! app(\HTMLPurifier::class)->purify($article->content) !!}</div></section>
@endsection
