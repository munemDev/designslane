@extends('layouts.admin')
@section('title', 'Settings')
@section('content')
@include('admin.partials.page-head', ['heading' => 'Site settings', 'sub' => 'Brand, contact details, social links and integrations. Empty fields fall back to the defaults in config/site.php.'])

@php $groupLabels = ['brand' => 'Brand', 'contact' => 'Contact', 'social' => 'Social', 'integrations' => 'Integrations', 'seo' => 'SEO defaults']; @endphp
<form method="post" action="{{ route('admin.settings.update') }}" novalidate>
    @csrf @method('put')
    <ul class="nav admin-tabs mb-3" role="tablist">
        @foreach ($schema as $group => $_)
            <li class="nav-item" role="presentation">
                <button type="button" @class(['nav-link', 'active' => $loop->first]) data-bs-toggle="tab" data-bs-target="#tab-{{ $group }}" role="tab" aria-controls="tab-{{ $group }}" @if ($loop->first) aria-selected="true" @else aria-selected="false" @endif>{{ $groupLabels[$group] ?? ucfirst($group) }}</button>
            </li>
        @endforeach
    </ul>
    <div class="tab-content">
        @foreach ($schema as $group => $items)
            <div @class(['tab-pane admin-card p-3 p-md-4', 'show active' => $loop->first]) id="tab-{{ $group }}" role="tabpanel" tabindex="0">
                <div class="row g-3">
                    @foreach ($items as $key => $def)
                        @php [$label, $type] = $def; $help = $def[2] ?? null; $val = old($key, is_scalar($values[$key] ?? null) ? $values[$key] : ''); @endphp
                        <div class="{{ $type === 'textarea' ? 'col-12' : 'col-md-6' }}">
                            <label class="form-label" for="s_{{ $key }}">{{ $label }}</label>
                            @if ($type === 'textarea')
                                <textarea id="s_{{ $key }}" name="{{ $key }}" rows="3" @class(['form-control', 'is-invalid' => $errors->has($key)])>{{ $val }}</textarea>
                            @elseif ($type === 'color')
                                <div class="d-flex gap-2">
                                    <input type="color" class="form-control form-control-color" value="{{ $val ?: '#000000' }}" aria-label="{{ $label }} picker" oninput="this.nextElementSibling.value=this.value">
                                    <input type="text" id="s_{{ $key }}" name="{{ $key }}" value="{{ $val }}" @class(['form-control', 'is-invalid' => $errors->has($key)]) pattern="#[0-9a-fA-F]{6}" oninput="if(/^#[0-9a-f]{6}$/i.test(this.value))this.previousElementSibling.value=this.value">
                                </div>
                            @else
                                <input type="{{ in_array($type, ['email', 'url']) ? $type : 'text' }}" id="s_{{ $key }}" name="{{ $key }}" value="{{ $val }}" @class(['form-control', 'is-invalid' => $errors->has($key)])>
                            @endif
                            @error($key)<div class="invalid-feedback">{{ $message }}</div>@enderror
                            @if ($help)<div class="form-text">{{ $help }}</div>@endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
    <div class="admin-form-actions"><button class="btn btn-primary"><i class="bi bi-check-lg"></i> Save settings</button></div>
</form>
@endsection
