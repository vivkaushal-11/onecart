@extends('layouts.admin')

@section('content')
<div class="admin-heading">
    <div>
        <span class="eyebrow">Content</span>
        <h1>Manage Legal Page Contents</h1>
    </div>
</div>
<form class="editor-panel wide ajax-form" data-action="save-legal">
    @csrf
    <label>Page
        <select name="page">
            <option>Privacy Policy</option>
            <option>Terms of Services</option>
            <option>Return Policy</option>
        </select>
    </label>
    <label>Content <textarea name="content" rows="10" required></textarea></label>
    <button class="button primary" type="submit">Save With Ajax</button>
    <p class="ajax-message" role="status"></p>
</form>
@endsection
