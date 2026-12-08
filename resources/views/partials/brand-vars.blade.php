@php
    $hex = fn ($c, $d) => preg_match('/^#[0-9a-fA-F]{6}$/', (string) $c) ? $c : $d;
    $primary = $hex(site('color_primary'), '#196BFF');
    $rgb = implode(', ', sscanf($primary, '#%02x%02x%02x'));
    $darken = function ($c, $pct) { [$r, $g, $b] = sscanf($c, '#%02x%02x%02x'); $f = 1 - $pct; return sprintf('#%02x%02x%02x', $r * $f, $g * $f, $b * $f); };
@endphp
<style>:root{--c-primary:{{ $primary }};--c-primary-rgb:{{ $rgb }};--c-primary-dark:{{ $darken($primary, .18) }};--c-accent:{{ $hex(site('color_accent'), '#FFB400') }};--c-ink:{{ $hex(site('color_ink'), '#0B1220') }}}</style>
