<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Field-schema driven CRUD used by the admin content modules.
 *
 * Field types: text, textarea, number, money, email, url, select, checkbox, color,
 * image (path + optional upload), lines (array of strings), pairs ("Title | Text" lines → [{title,text}]),
 * html (sanitised rich text), password.
 */
abstract class ResourceController extends Controller
{
    /** @var class-string<Model> */
    protected string $model;

    protected string $title;

    protected string $singular;

    protected string $route;           // e.g. "services" → admin.services.*

    protected array $searchable = [];

    protected array $with = [];

    protected string $orderBy = 'sort';

    protected string $orderDir = 'asc';

    /** @return array<string, array{label:string,type:string,rules?:array,options?:array,help?:string,col?:string}> */
    abstract protected function fields(?Model $record): array;

    /** Index columns: key => label. Key may use dot notation or a closure-friendly accessor in cell(). */
    abstract protected function columns(): array;

    /** Index filters: field => [label, options]. */
    protected function filters(): array
    {
        return [];
    }

    protected function cell(Model $record, string $key): mixed
    {
        return data_get($record, $key);
    }

    protected function beforeSave(Model $record, Request $request): void {}

    protected function afterSave(Model $record, Request $request): void {}

    protected function query(): Builder
    {
        return $this->model::query()->with($this->with);
    }

    public function index(Request $request)
    {
        $q = $this->query();

        if ($term = trim((string) $request->query('q'))) {
            $q->where(function ($w) use ($term) {
                foreach ($this->searchable as $col) {
                    $w->orWhere($w->getModel()->qualifyColumn($col), 'like', '%'.str_replace(['%', '_'], ['\%', '\_'], $term).'%');
                }
            });
        }
        foreach ($this->filters() as $field => $_) {
            $value = $request->query($field);
            if ($value !== null && $value !== '') {
                $q->where($q->getModel()->qualifyColumn($field), $value);
            }
        }

        $records = $q->orderBy($q->getModel()->qualifyColumn($this->orderBy), $this->orderDir)->orderBy($q->getModel()->qualifyColumn('id'), 'desc')->paginate(25)->withQueryString();

        return view('admin.resource.index', [
            'records' => $records,
            'columns' => $this->columns(),
            'filters' => $this->filters(),
            'ctl' => $this,
        ] + $this->meta());
    }

    public function create()
    {
        return view('admin.resource.form', ['record' => new $this->model, 'fields' => $this->fields(null)] + $this->meta());
    }

    public function store(Request $request)
    {
        $record = new $this->model;
        $this->persist($record, $request);

        return redirect()->route("admin.{$this->route}.edit", $record)->with('status', "{$this->singular} created.");
    }

    public function edit(string $record)
    {
        $model = $this->model::query()->findOrFail($record);

        return view('admin.resource.form', ['record' => $model, 'fields' => $this->fields($model)] + $this->meta());
    }

    public function update(Request $request, string $record)
    {
        $model = $this->model::query()->findOrFail($record);
        $this->persist($model, $request);

        return redirect()->route("admin.{$this->route}.edit", $model)->with('status', "{$this->singular} saved.");
    }

    public function destroy(string $record)
    {
        $model = $this->model::query()->findOrFail($record);
        $model->delete();
        $this->flushCaches();

        return redirect()->route("admin.{$this->route}.index")->with('status', "{$this->singular} deleted.");
    }

    public function renderCell(Model $record, string $key): string
    {
        $value = $this->cell($record, $key);

        return match (true) {
            is_bool($value) => $value ? '<span class="badge text-bg-success">Yes</span>' : '<span class="badge text-bg-light">No</span>',
            is_array($value) => e(Str::limit(implode(', ', array_map(fn ($v) => is_array($v) ? ($v['title'] ?? '') : $v, $value)), 60)),
            $value instanceof \Illuminate\Support\HtmlString => (string) $value,
            default => e(Str::limit((string) $value, 70)),
        };
    }

    protected function meta(): array
    {
        return ['title' => $this->title, 'singular' => $this->singular, 'route' => $this->route];
    }

    private function persist(Model $record, Request $request): void
    {
        $fields = $this->fields($record->exists ? $record : null);
        $rules = [];
        foreach ($fields as $name => $f) {
            $rules[$name] = $f['rules'] ?? ['nullable'];
            if ($f['type'] === 'image') {
                $rules[$name.'_upload'] = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:8192'];
            }
        }
        $data = $request->validate($rules);

        DB::transaction(function () use ($record, $fields, $data, $request) {
            foreach ($fields as $name => $f) {
                if (! empty($f['virtual'])) {
                    continue;
                }
                $value = $data[$name] ?? null;
                $value = match ($f['type']) {
                    'checkbox' => $request->boolean($name),
                    'money' => (int) round(((float) $value) * 100),
                    'lines' => collect(preg_split('/\r?\n/', (string) $value))->map(fn ($l) => trim($l))->filter()->values()->all(),
                    'pairs' => collect(preg_split('/\r?\n/', (string) $value))->map(fn ($l) => trim($l))->filter()->map(function ($l) {
                        $parts = array_map('trim', explode('|', $l));

                        return array_filter(['title' => $parts[0] ?? '', 'text' => $parts[1] ?? '', 'icon' => $parts[2] ?? null, 'image' => $parts[3] ?? null]);
                    })->values()->all(),
                    'html' => self::sanitizeHtml((string) $value),
                    'password' => $value ?: null,
                    'image' => $request->hasFile($name.'_upload')
                        ? '/storage/'.$request->file($name.'_upload')->store('uploads/'.$this->route, 'public')
                        : $value,
                    default => is_string($value) ? trim($value) : $value,
                };
                if ($f['type'] === 'password' && $value === null) {
                    continue; // keep existing password
                }
                $record->{$f['column'] ?? $name} = $value;
            }
            $this->beforeSave($record, $request);
            $record->save();
            $this->afterSave($record, $request);
        });

        $this->flushCaches();
    }

    protected function flushCaches(): void
    {
        Cache::forget('nav.services');
    }

    /** Allow-list sanitiser for admin-edited rich text (legal pages etc.). */
    public static function sanitizeHtml(string $html): string
    {
        $html = strip_tags($html, '<h2><h3><h4><p><ul><ol><li><strong><em><b><i><a><br><blockquote>');
        // Drop every attribute except safe http(s)/mailto/tel hrefs on links.
        $html = preg_replace_callback('/<(\w+)(\s[^>]*)?>/', function ($m) {
            if (strtolower($m[1]) === 'a' && preg_match('/href\s*=\s*"((?:https?:|mailto:|tel:|\/)[^"]*)"/i', $m[2] ?? '', $h)) {
                return '<a href="'.e($h[1]).'">';
            }

            return '<'.$m[1].'>';
        }, $html);

        return trim($html);
    }
}
