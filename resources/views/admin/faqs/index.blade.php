@extends('admin.layout')
@section('title','FAQs')
@section('content')
<div style="display:flex;justify-content:space-between;margin-bottom:20px"><h1>FAQs</h1><a class="btn" href="{{ route('admin.faqs.create') }}">Create FAQ</a></div>
<div class="panel"><table class="table"><thead><tr><th>Question</th><th>Category</th><th>Order</th><th>Status</th><th>Actions</th></tr></thead><tbody>@foreach($faqs as $faq)<tr><td>{{ $faq->question }}</td><td>{{ $faq->category }}</td><td>{{ $faq->display_order }}</td><td>{{ $faq->is_active?'Active':'Inactive' }}</td><td><a href="{{ route('admin.faqs.edit',$faq) }}">Edit</a></td></tr>@endforeach</tbody></table></div>
@endsection
