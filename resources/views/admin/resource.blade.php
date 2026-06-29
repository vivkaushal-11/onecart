@extends('layouts.admin')

@section('content')
<div class="admin-heading">
    <div>
        <span class="eyebrow">Management</span>
        <h1>{{ $title }}</h1>
    </div>
    <div class="action-bar">
        <button class="button primary" data-open-panel>Add</button>
        <button class="button secondary" data-ajax-action="bulk-delete" data-resource="{{ Str::lower($title) }}">Bulk Delete</button>
        <button class="button secondary" data-ajax-action="export" data-resource="{{ Str::lower($title) }}">Export</button>
    </div>
</div>

<div class="feature-strip">
    @foreach ($features as $feature)
        <span>{{ $feature }}</span>
    @endforeach
</div>

<section class="admin-grid">
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th><input type="checkbox" aria-label="Select all"></th>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Status</th>
                    <th>Updated</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($records as $record)
                    <tr>
                        <td><input type="checkbox" aria-label="Select {{ $record['name'] }}"></td>
                        <td>{{ $record['id'] }}</td>
                        <td>{{ $record['name'] }}</td>
                        <td><span class="status-pill">{{ $record['status'] }}</span></td>
                        <td>{{ $record['updated'] }}</td>
                        <td class="table-actions">
                            <button data-open-panel>Edit</button>
                            <button data-ajax-action="trash-resource" data-resource="{{ $title }}">Trash</button>
                            <button data-ajax-action="ban-resource" data-resource="{{ $title }}">Ban</button>
                            <button data-ajax-action="delete-resource" data-resource="{{ $title }}">Delete</button>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <form class="editor-panel ajax-form" data-action="save-resource">
        @csrf
        <h2>Add / Edit {{ Str::singular($title) }}</h2>
        <input type="hidden" name="resource" value="{{ $title }}">
        <label>Name <input name="name" type="text" required></label>
        <label>Status
            <select name="status">
                <option>Active</option>
                <option>Draft</option>
                <option>Banned</option>
                <option>Trash</option>
            </select>
        </label>
        <button class="button primary" type="submit">Save With Ajax</button>
        <p class="ajax-message" role="status"></p>
    </form>
</section>
@endsection
