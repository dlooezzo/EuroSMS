@extends('layout')
@section('title',$page->meta_title ?: $page->title)
@section('content')
<div class="page-head"><div class="container"><h1>{{ $page->title }}</h1></div></div>
<section><div class="container" style="max-width:900px">{!! app(\HTMLPurifier::class)->purify($page->content) !!}</div></section>
@endsection
