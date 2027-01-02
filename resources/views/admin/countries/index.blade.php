@extends('admin.layout')
@section('title','Countries')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px"><h1>Countries</h1><a class="btn" href="{{ route('admin.countries.create') }}">Add country</a></div>
@if(session('success'))<div class="card" style="margin-bottom:16px;color:#067647">{{ session('success') }}</div>@endif
<form method="GET" style="margin-bottom:16px"><input name="search" value="{{ request('search') }}" placeholder="Search countries" style="padding:10px;border:1px solid #d0d5dd;border-radius:8px"></form>
<div class="panel"><table class="table"><thead><tr><th>Flag</th><th>Name</th><th>Code</th><th>Numbers</th><th>Status</th><th>Actions</th></tr></thead><tbody>
@forelse($countries as $country)<tr><td>{{ $country->flag }}</td><td>{{ $country->name }}</td><td>{{ $country->iso_code }} {{ $country->dialing_code }}</td><td>{{ $country->phone_numbers_count }}</td><td>{{ $country->is_active ? 'Active' : 'Inactive' }}</td><td><a href="{{ route('admin.countries.edit',$country) }}">Edit</a> <form method="POST" action="{{ route('admin.countries.destroy',$country) }}" style="display:inline" onsubmit="return confirm('Delete country and its numbers?')">@csrf @method('DELETE')<button class="logout">Delete</button></form></td></tr>@empty<tr><td colspan="6" class="empty">No countries found.</td></tr>@endforelse
</tbody></table></div><div style="margin-top:16px">{{ $countries->links() }}</div>
@endsection
