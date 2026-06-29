@extends('layouts.customer')

@section('content')
<section class="section account-layout">
    @include('customer.partials.dashboard-nav')

    <div class="account-content">
        <div class="section-heading">
            <div>
                <span class="eyebrow">Account control</span>
                <h1>Settings</h1>
            </div>
        </div>

        <div class="settings-grid">
            <article class="editor-panel">
                <h2>Password</h2>
                <label>Current password <input type="password"></label>
                <label>New password <input type="password"></label>
                <button class="button primary" type="button">Update Password</button>
            </article>
            <article class="editor-panel">
                <h2>Notifications</h2>
                <label class="check-row"><input type="checkbox" checked> Email me order updates</label>
                <label class="check-row"><input type="checkbox" checked> Send payment status alerts</label>
                <label class="check-row"><input type="checkbox"> Send deal recommendations</label>
                <button class="button secondary" type="button">Save Settings</button>
            </article>
        </div>
    </div>
</section>
@endsection
