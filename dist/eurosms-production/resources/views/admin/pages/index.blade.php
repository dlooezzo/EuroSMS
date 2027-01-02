@extends('admin.layout')
@section('title','Pages')
@section('content')
<div style="display:flex;justify-content:space-between;margin-bottom:20px"><h1>CMS pages</h1><a class="btn" href="{{ route('admin.pages.create') }}">Create page</a></div>
<div class="panel"><table class="table"><thead><tr><th>Title</th><th>Slug</th><th>Status</th><th>Actions</th></tr></thead><tbody>@foreach($pages as $page)<tr><td>{{ $page->title }}</td><td>{{ $page->slug }}</td><td>{{ $page->is_published?'Published':'Draft' }}</td><td><a href="{{ route('admin.pages.edit',$page) }}">Edit</a></td></tr>@endforeach</tbody></table></div>
@endsection
