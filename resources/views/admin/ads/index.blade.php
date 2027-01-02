@extends('admin.layout')
@section('title','Advertising')
@section('content')
<div style="display:flex;justify-content:space-between;margin-bottom:20px"><h1>Advertising placements</h1><a class="btn" href="{{ route('admin.ads.create') }}">Create placement</a></div>
<div class="panel"><table class="table"><thead><tr><th>Name</th><th>Location</th><th>Status</th><th>Actions</th></tr></thead><tbody>@foreach($placements as $placement)<tr><td>{{ $placement->name }}</td><td>{{ $placement->location }}</td><td>{{ $placement->is_enabled?'Enabled':'Disabled' }}</td><td><a href="{{ route('admin.ads.edit',$placement) }}">Edit</a></td></tr>@endforeach</tbody></table></div>
@endsection
