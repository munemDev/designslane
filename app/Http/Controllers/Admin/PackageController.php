<?php

namespace App\Http\Controllers\Admin;

use App\Models\Package;
use App\Models\PackageCategory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PackageController extends ResourceController
{
    protected string $model = Package::class;
    protected string $title = 'Packages';
    protected string $singular = 'Package';
    protected string $route = 'packages';
    protected array $searchable = ['name', 'slug'];
    protected array $with = ['category'];

    protected function query(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::query()->join('package_categories as pc', 'pc.id', '=', 'packages.package_category_id')
            ->select('packages.*')->orderBy('pc.sort');
    }

    protected function fields(?Model $record): array
    {
        return [
            'name' => ['label' => 'Name', 'type' => 'text', 'rules' => ['required', 'max:120'], 'col' => 'col-md-6'],
            'slug' => ['label' => 'Slug (sent to checkout)', 'type' => 'text', 'rules' => ['required', 'alpha_dash', 'max:80', Rule::unique('packages', 'slug')->ignore($record?->id)], 'col' => 'col-md-6', 'help' => 'Must match the package identifier in the CRM checkout'],
            'package_category_id' => ['label' => 'Category', 'type' => 'select', 'options' => PackageCategory::query()->orderBy('sort')->pluck('name', 'id')->all(), 'rules' => ['required', 'exists:package_categories,id'], 'col' => 'col-md-4'],
            'price_cents' => ['label' => 'Price', 'type' => 'money', 'rules' => ['required', 'numeric', 'min:0', 'max:1000000'], 'col' => 'col-md-4'],
            'currency' => ['label' => 'Currency', 'type' => 'text', 'rules' => ['required', 'size:3', 'alpha'], 'col' => 'col-md-4'],
            'tagline' => ['label' => 'Tagline', 'type' => 'text', 'rules' => ['nullable', 'max:160']],
            'features_text' => ['label' => 'Features', 'type' => 'textarea', 'virtual' => true, 'value' => $record ? self::featuresText($record) : '', 'rows' => 12, 'rules' => ['nullable', 'string', 'max:6000'], 'help' => 'One per line. End a line with ":" for a sub-heading. Links: Label | https://…'],
            'sort' => ['label' => 'Order', 'type' => 'number', 'rules' => ['nullable', 'integer'], 'col' => 'col-md-4'],
            'is_featured' => ['label' => 'Most popular', 'type' => 'checkbox', 'col' => 'col-md-4'],
            'is_active' => ['label' => 'Available', 'type' => 'checkbox', 'col' => 'col-md-4'],
        ];
    }

    public static function featuresText(Package $p): string
    {
        return $p->features->map(fn ($f) => $f->url ? $f->label.' | '.$f->url : $f->label)->implode("\n");
    }

    protected function columns(): array
    {
        return ['name' => 'Name', 'category.name' => 'Category', 'price' => 'Price', 'slug' => 'Slug', 'is_featured' => 'Popular', 'is_active' => 'Available'];
    }

    protected function filters(): array
    {
        return ['package_category_id' => ['Category', PackageCategory::query()->orderBy('sort')->pluck('name', 'id')->all()], 'is_active' => ['Available', ['1' => 'Yes', '0' => 'No']]];
    }

    protected function cell(Model $record, string $key): mixed
    {
        return $key === 'price' ? $record->formattedPrice() : parent::cell($record, $key);
    }

    protected function afterSave(Model $record, Request $request): void
    {
        $lines = collect(preg_split('/\r?\n/', (string) $request->input('features_text')))->map(fn ($l) => trim($l))->filter()->values();
        $record->features()->delete();
        $record->features()->createMany($lines->map(function ($line, $i) {
            [$label, $url] = array_pad(array_map('trim', explode('|', $line, 2)), 2, null);
            $url = $url && preg_match('#^https?://#', $url) ? $url : null;

            return ['label' => mb_substr($label, 0, 255), 'url' => $url, 'is_heading' => str_ends_with($label, ':'), 'sort' => $i];
        })->all());
    }
}
