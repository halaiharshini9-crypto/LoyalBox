@extends('layouts.app') @section('title','My rewards') @section('content')
<div class="page-heading"><div><h1>My rewards</h1><p>Redeem your points for available rewards.</p></div><div class="balance-chip">{{ number_format($balance) }} points available</div></div>
<div class="reward-grid">@forelse($rewards as $reward)<article class="reward-card"><span class="reward-icon">✧</span><h2>{{ $reward->name }}</h2><p>{{ $reward->description }}</p><strong>{{ number_format($reward->points_cost) }} points</strong><form method="POST" action="{{ route('rewards.redeem',$reward) }}">@csrf<button class="btn full" {{ $balance<$reward->points_cost?'disabled':'' }}>Redeem reward</button></form></article>@empty<p class="empty">No active rewards are available right now.</p>@endforelse</div>
@endsection
