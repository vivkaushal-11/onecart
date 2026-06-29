@extends('layouts.admin')

@section('content')
<div class="admin-heading">
    <div>
        <span class="eyebrow">Admin Portal</span>
        <h1>{{ $title }}</h1>
    </div>
    <button class="button secondary" data-ajax-action="export" data-resource="{{ Str::lower($title) }}">Export</button>
</div>
<section class="tile-grid admin-tiles">
    @foreach ($items as $item)
        <article class="tile">{{ $item }}</article>
    @endforeach
</section>
<form class="editor-panel wide ajax-form" data-action="save-settings">
    @csrf
    <h2>Ajax Update</h2>
    <label>Title <input name="title" type="text" value="{{ $title }}"></label>
    <label>Notes <textarea name="notes" rows="5"></textarea></label>
    <button class="button primary" type="submit">Save With Ajax</button>
    <p class="ajax-message" role="status"></p>
</form>
@endsection
