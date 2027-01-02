@extends('admin.layout')
@section('title','Category')
@section('content')
<h1>{{ $category->exists?'Edit category':'Create category' }}</h1>
<form method="POST" action="{{ $category->exists?route('admin.categories.update',$category):route('admin.categories.store') }}" class="card">@csrf @if($category->exists) @method('PUT') @endif<label>Name<br><input name="name" value="{{ old('name',$category->name) }}" required></label><button class="btn" style="margin-top:16px">Save category</button></form>
@endsection
