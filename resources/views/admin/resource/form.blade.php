@extends('layouts.admin')
@section('title', ($record->exists ? 'Edit ' : 'New ').strtolower($singular))
@section('content')
@component('admin.partials.page-head', ['heading' => $record->exists ? 'Edit '.strtolower($singular) : 'New '.strtolower($singular)])
    @slot('actions')
        <a href="{{ route("admin.$route.index") }}" class="btn btn-light"><i class="bi bi-arrow-left"></i> {{ $title }}</a>
    @endslot
@endcomponent

<form method="post" enctype="multipart/form-data" action="{{ $record->exists ? route("admin.$route.update", $record->getKey()) : route("admin.$route.store") }}" class="admin-card p-3 p-md-4" novalidate>
    @csrf
    @if ($record->exists) @method('put') @endif
    <div class="row g-3">
        @foreach ($fields as $name => $f)
            @php
                $attr = $f['column'] ?? $name;
                $raw = array_key_exists('value', $f) ? $f['value'] : $record->getAttribute($attr);
                $display = match ($f['type']) {
                    'money' => $raw !== null ? number_format($raw / 100, 2, '.', '') : '',
                    'lines' => implode("\n", (array) $raw),
                    'pairs' => collect((array) $raw)->map(fn ($p) => rtrim(implode(' | ', [$p['title'] ?? '', $p['text'] ?? '', $p['icon'] ?? '', $p['image'] ?? '']), ' |'))->implode("\n"),
                    'password' => '',
                    default => $raw,
                };
                $value = $f['type'] === 'password' ? '' : old($name, $display);
                $required = in_array('required', $f['rules'] ?? [], true);
                $invalid = $errors->has($name) || $errors->has($name.'_upload');
                $id = 'f_'.$name;
            @endphp
            <div class="{{ $f['col'] ?? 'col-12' }}">
                @if ($f['type'] === 'checkbox')
                    @php $checked = old('_token') ? old($name) : ($record->exists ? (bool) $raw : in_array($name, ['is_active', 'show_in_nav'], true)); @endphp
                    <div class="form-check form-switch mt-md-4 pt-md-2">
                        <input type="hidden" name="{{ $name }}" value="0">
                        <input class="form-check-input" type="checkbox" role="switch" id="{{ $id }}" name="{{ $name }}" value="1" @checked($checked)>
                        <label class="form-check-label" for="{{ $id }}">{{ $f['label'] }}</label>
                    </div>
                @else
                    <label class="form-label" for="{{ $id }}">{{ $f['label'] }} @if ($required)<span class="text-danger" aria-hidden="true">*</span>@endif</label>
                    @switch($f['type'])
                        @case('textarea') @case('lines') @case('pairs') @case('html')
                            <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ $f['rows'] ?? (in_array($f['type'], ['pairs', 'lines']) ? 6 : 3) }}" @class(['form-control', 'font-monospace small' => in_array($f['type'], ['pairs', 'lines', 'html']), 'is-invalid' => $invalid]) @required($required)>{{ $value }}</textarea>
                            @break
                        @case('select')
                            <select id="{{ $id }}" name="{{ $name }}" @class(['form-select', 'is-invalid' => $invalid]) @required($required)>
                                @unless ($required)<option value="">—</option>@endunless
                                @foreach ($f['options'] as $optValue => $optLabel)
                                    <option value="{{ $optValue }}" @selected((string) $value === (string) $optValue)>{{ $optLabel }}</option>
                                @endforeach
                            </select>
                            @break
                        @case('image')
                            <div class="admin-image-field">
                                <img id="{{ $id }}_preview" src="{{ $value ? site_asset($value) : '' }}" alt="" @class(['d-none' => ! $value])>
                                <div class="flex-grow-1">
                                    <input type="text" id="{{ $id }}" name="{{ $name }}" value="{{ $value }}" @class(['form-control mb-2', 'is-invalid' => $invalid]) placeholder="/assets/images/… or upload below" data-preview-input="{{ $id }}_preview">
                                    <input type="file" name="{{ $name }}_upload" accept="image/*" class="form-control form-control-sm" aria-label="Upload {{ strtolower($f['label']) }}">
                                </div>
                            </div>
                            @break
                        @case('money')
                            <div class="input-group">
                                <span class="input-group-text">$</span>
                                <input type="number" step="0.01" min="0" id="{{ $id }}" name="{{ $name }}" value="{{ $value }}" @class(['form-control', 'is-invalid' => $invalid]) @required($required)>
                            </div>
                            @break
                        @default
                            <input type="{{ in_array($f['type'], ['email', 'url', 'number', 'password', 'color']) ? $f['type'] : 'text' }}" id="{{ $id }}" name="{{ $name }}" value="{{ $value }}"
                                @class(['form-control', 'form-control-color' => $f['type'] === 'color', 'is-invalid' => $invalid]) @required($required)
                                @if ($f['type'] === 'password') autocomplete="new-password" @endif>
                    @endswitch
                    @foreach ([$name, $name.'_upload'] as $errKey)
                        @error($errKey)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    @endforeach
                    @isset($f['help'])<div class="form-text">{{ $f['help'] }}</div>@endisset
                @endif
            </div>
        @endforeach
    </div>
    <div class="admin-form-actions">
        <button class="btn btn-primary"><i class="bi bi-check-lg"></i> {{ $record->exists ? 'Save changes' : 'Create '.strtolower($singular) }}</button>
        <a href="{{ route("admin.$route.index") }}" class="btn btn-light">Cancel</a>
    </div>
</form>

@if ($record->exists)
    <form method="post" action="{{ route("admin.$route.destroy", $record->getKey()) }}" class="mt-3 text-end" data-confirm="Delete this {{ strtolower($singular) }}? This cannot be undone.">
        @csrf @method('delete')
        <button class="btn btn-link text-danger btn-sm"><i class="bi bi-trash"></i> Delete {{ strtolower($singular) }}</button>
    </form>
@endif
@endsection
