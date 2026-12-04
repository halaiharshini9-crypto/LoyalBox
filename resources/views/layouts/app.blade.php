<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>@yield('title','LoyalBox') · LoyalBox</title><link rel="stylesheet" href="{{ asset('css/app.css') }}"></head><body>
<div class="app"><aside class="sidebar"><a class="brand" href="{{ route('dashboard') }}"><span class="brand-icon">✦</span> LoyalBox</a><div class="nav-caption">WORKSPACE</div>
<a class="nav-link" href="{{ route('dashboard') }}">▦ &nbsp; Dashboard</a>
<a class="nav-link" href="{{ route('scan') }}">▧ &nbsp; Scan product QR</a>
<a class="nav-link" href="{{ route('rewards') }}">✧ &nbsp; My rewards</a>
<a class="nav-link" href="{{ route('history') }}">◷ &nbsp; Activity history</a>
@if(auth()->user()->role==='admin')<div class="nav-caption">MANAGEMENT</div><a class="nav-link" href="{{ route('admin.products') }}">▣ &nbsp; Products</a><a class="nav-link" href="{{ route('admin.codes') }}">▦ &nbsp; QR code manager</a><a class="nav-link" href="{{ route('admin.customers') }}">♙ &nbsp; Customers</a>@endif
<div class="sidebar-bottom"><div class="user-mini"><span class="avatar">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</span><div><b>{{ auth()->user()->name }}</b><small>{{ ucfirst(auth()->user()->role) }}</small></div></div><form method="POST" action="{{ route('logout') }}">@csrf<button class="logout">↪ Sign out</button></form></div></aside>
<main class="main"><header class="topbar"><button class="mobile-menu" onclick="document.body.classList.toggle('menu-open')">☰</button><span class="muted">LoyalBox / @yield('title','Dashboard')</span><span class="top-user">{{ auth()->user()->name }}</span></header>
@if(session('success'))<div class="alert success">{{ session('success') }}</div>@endif
@if(session('error'))<div class="alert error">{{ session('error') }}</div>@endif
@if($errors->any())<div class="alert error">@foreach($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div>@endif
@yield('content')</main></div></body></html>
