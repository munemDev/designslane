<?php

namespace App\Http\Controllers\Admin;

use App\Models\SeoMetadata;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;

class SeoController extends ResourceController
{
    protected string $model = SeoMetadata::class;
    protected string $title = 'SEO overrides';
    protected string $singular = 'SEO entry';
    protected string $route = 'seo';
    protected array $searchable = ['path', 'title', 'description'];
    protected string $orderBy = 'path';

    protected function fields(?Model $record): array
    {
        return [
            'path' => ['label' => 'Page path', 'type' => 'text', 'rules' => ['required', 'max:255', 'regex:#^/[A-Za-z0-9\-_/]*$#', Rule::unique('seo_metadata', 'path')->ignore($record?->id)], 'help' => 'e.g. / or /logo-design'],
            'title' => ['label' => 'Meta title', 'type' => 'text', 'rules' => ['nullable', 'max:70'], 'help' => 'Up to ~60 characters'],
            'description' => ['label' => 'Meta description', 'type' => 'textarea', 'rules' => ['nullable', 'max:320'], 'help' => '140–160 characters is ideal'],
            'og_image' => ['label' => 'Social share image', 'type' => 'image', 'rules' => ['nullable', 'max:255']],
            'noindex' => ['label' => 'Hide from search engines (noindex)', 'type' => 'checkbox'],
        ];
    }

    protected function columns(): array
    {
        return ['path' => 'Path', 'title' => 'Title', 'noindex' => 'Noindex'];
    }

    protected function beforeSave(Model $record, Request $request): void
    {
        if ($record->exists) {
            Cache::forget('seo.'.md5((string) $record->getOriginal('path')));
        }
    }

    protected function afterSave(Model $record, Request $request): void
    {
        Cache::forget('seo.'.md5($record->path));
    }

    public function destroy(string $record)
    {
        Cache::forget('seo.'.md5((string) SeoMetadata::query()->whereKey($record)->value('path')));

        return parent::destroy($record);
    }
}
