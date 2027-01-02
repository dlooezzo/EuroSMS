@extends('admin.layout')
@section('title','Analytics')
@section('content')
<h1>Analytics</h1>
<form method="GET" class="card" style="display:flex;gap:12px;margin-bottom:20px"><label>From<br><input type="date" name="from" value="{{ $start->toDateString() }}"></label><label>To<br><input type="date" name="to" value="{{ $end->toDateString() }}"></label><button class="btn" style="align-self:end">Filter</button></form>
<div class="cards"><div class="card"><div class="label">Page views</div><div class="stat">{{ $summary['views'] }}</div></div><div class="card"><div class="label">Active days</div><div class="stat">{{ $summary['days'] }}</div></div></div>
<div class="panel"><h2>Traffic trend</h2><canvas id="trafficChart" height="120"></canvas><script src="https://cdn.jsdelivr.net/npm/chart.js"></script><script>new Chart(document.getElementById('trafficChart'),{type:'line',data:{labels:@json($daily->keys()),datasets:[{label:'Views',data:@json($daily->values()),borderColor:'#2563eb',tension:.25}]}})</script></div>
<div class="panel"><h2>Popular paths</h2><table class="table"><thead><tr><th>Path</th><th>Views</th></tr></thead><tbody>@foreach($summary['popular'] as $path=>$count)<tr><td>{{ $path }}</td><td>{{ $count }}</td></tr>@endforeach</tbody></table></div>
@endsection
