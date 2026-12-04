@extends('layouts.app') @section('title','Activity history') @section('content')
<div class="page-heading"><div><h1>Activity history</h1><p>Track your earned and redeemed points.</p></div></div>
<section class="box table-box"><div class="table-scroll"><table><thead><tr><th>DESCRIPTION</th><th>TYPE</th><th>POINTS</th><th>DATE</th></tr></thead><tbody>@forelse($transactions as $t)<tr><td>{{ $t->description }}</td><td>{{ ucfirst($t->type) }}</td><td class="{{ $t->points>0?'positive':'negative' }}">{{ $t->points>0?'+':'' }}{{ $t->points }}</td><td>{{ $t->created_at->format('d M Y, h:i A') }}</td></tr>@empty<tr><td colspan="4" class="empty">No transactions yet.</td></tr>@endforelse</tbody></table></div>{{ $transactions->links() }}</section>
@endsection
