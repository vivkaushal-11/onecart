@extends('layouts.admin')

@section('content')
<div class="admin-heading">
    <div>
        <span class="eyebrow">Admin Portal</span>
        <h1>Dashboard</h1>
    </div>
    <button class="button secondary" data-ajax-action="export" data-resource="dashboard">Export</button>
</div>
<section class="metric-grid">
    <article class="metric-card"><span>Total Sales</span><strong>$24,580</strong><small>+12% this week</small></article>
    <article class="metric-card"><span>Orders</span><strong>842</strong><small>38 pending</small></article>
    <article class="metric-card"><span>Customers</span><strong>5,214</strong><small>96 new</small></article>
    <article class="metric-card"><span>Products</span><strong>318</strong><small>12 low stock</small></article>
</section>
@endsection
