@extends('layouts.app') @section('title','Customers') @section('content')
<div class="page-heading"><div><h1>Customers</h1><p>Registered customer accounts and current point balances.</p></div></div>
<section class="box table-box"><div class="table-scroll"><table><thead><tr><th>NAME</th><th>EMAIL</th><th>POINTS BALANCE</th><th>JOINED</th></tr></thead><tbody>@forelse($customers as $c)<tr><td>{{ $c->name }}</td><td>{{ $c->email }}</td><td>{{ number_format($c->points_balance) }}</td><td>{{ $c->created_at->format('d M Y') }}</td></tr>@empty<tr><td colspan="4" class="empty">No customers registered yet.</td></tr>@endforelse</tbody></table></div>{{ $customers->links() }}</section>
@endsection
